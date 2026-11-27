<?php

namespace Tests\Feature;

use App\Modules\User\Models\User;
use App\Modules\User\Services\UserServiceInterface;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

class UserAccessTest extends TestCase
{
    use RefreshDatabase;

    private function grant(array $abilities): User
    {
        $actor = User::factory()->create();
        $this->actingAs($actor, 'web');
        foreach ($abilities as $ability) {
            Gate::define($ability, fn (User $user, mixed $target = null) => $user->is($actor));
        }

        return $actor;
    }

    private function input(): array
    {
        return ['name' => 'New user', 'email' => 'new@example.com', 'password' => 'secure-password', 'password_confirmation' => 'secure-password'];
    }

    public function test_guests_cannot_read_or_mutate_users_and_html_has_no_missing_login_route(): void
    {
        $user = User::factory()->create();
        $this->getJson('/api/users')->assertUnauthorized();
        $this->getJson('/api/users/'.$user->id)->assertUnauthorized();
        $this->postJson('/api/users', $this->input())->assertUnauthorized();
        $this->putJson('/api/users/'.$user->id, ['name' => 'Changed'])->assertUnauthorized();
        $this->deleteJson('/api/users/'.$user->id)->assertUnauthorized();
        $this->get('/users/profile')->assertUnauthorized();
        $this->get('/admin/users')->assertUnauthorized();
        $this->get('/users/profile', ['X-Sao-Response' => 'json'])->assertUnauthorized()->assertJsonPath('statusCode', 401);
        $this->assertSame($user->name, $user->fresh()->name);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_authenticated_users_are_denied_by_default_for_every_management_action(): void
    {
        $actor = $this->grant([]);
        $target = User::factory()->create();
        $this->getJson('/api/users')->assertForbidden();
        $this->getJson('/api/users/'.$target->id)->assertForbidden();
        $this->postJson('/api/users', $this->input())->assertForbidden();
        $this->putJson('/api/users/'.$target->id, ['name' => 'Changed'])->assertForbidden();
        $this->deleteJson('/api/users/'.$target->id)->assertForbidden();
        $this->getJson('/admin/users')->assertForbidden();
        $this->getJson('/api/users/'.$actor->id)->assertForbidden();
        $this->assertDatabaseCount('users', 2);
    }

    public function test_view_permission_and_panel_access_do_not_grant_write_permissions(): void
    {
        $this->grant(['access-admin', 'users.viewAny', 'users.view']);
        $target = User::factory()->create();
        $this->getJson('/api/users')->assertOk();
        $this->getJson('/api/users/'.$target->id)->assertOk();
        $this->getJson('/admin/users')->assertOk()->assertJsonPath('data.management.createUrl', '');
        $editor = $this->getJson('/admin/users/'.$target->id.'/edit')->assertOk()
            ->assertJsonPath('data.management.canSave', false);
        $this->assertNotContains('password', array_column($editor->json('data.management.fields'), 'key'));
        $this->get('/admin/users/create')->assertForbidden();
        $this->postJson('/admin/users/_api', ['requestId' => (string) Str::uuid(), 'values' => $this->input()])->assertForbidden();
        $this->putJson('/admin/users/_api/'.$target->id, ['revision' => $editor->json('data.management.revision'), 'values' => ['name' => 'Changed']])->assertForbidden();
        $this->deleteJson('/api/users/'.$target->id)->assertForbidden();
        $this->assertSame($target->name, $target->fresh()->name);
    }

    public function test_authorization_receives_the_actual_target_user(): void
    {
        $actor = $this->grant([]);
        $target = User::factory()->create();
        Gate::define('users.update', fn (User $user, User $subject) => $user->is($actor) && $subject->is($target));
        $this->putJson('/api/users/'.$target->id, ['name' => 'Allowed'])->assertOk();
        $this->putJson('/api/users/'.$actor->id, ['name' => 'Denied'])->assertForbidden();
        $this->assertSame('Allowed', $target->fresh()->name);
    }

    public function test_profile_only_updates_actor_and_password_has_a_separate_verified_flow(): void
    {
        $actor = $this->grant([]);
        $target = User::factory()->create();
        $oldHash = $actor->password;
        $this->putJson('/users/profile', ['name' => 'My name', 'id' => $target->id, 'is_admin' => true, 'password' => 'injected-password'])->assertOk();
        $this->assertSame('My name', $actor->fresh()->name);
        $this->assertSame($oldHash, $actor->fresh()->password);
        $this->assertSame($target->name, $target->fresh()->name);
        $this->putJson('/users/profile', ['email' => $target->email])->assertUnprocessable();
        $this->putJson('/users/profile', ['email' => $actor->email])->assertOk();
        $this->putJson('/users/password', ['current_password' => 'wrong', 'password' => 'another-password', 'password_confirmation' => 'another-password'])->assertUnprocessable();
        $this->putJson('/users/password', ['current_password' => 'password', 'password' => 'another-password', 'password_confirmation' => 'mismatch'])->assertUnprocessable();
        $this->putJson('/users/password', ['current_password' => 'password', 'password' => 'another-password', 'password_confirmation' => 'another-password'])->assertOk();
        $this->assertTrue(Hash::check('another-password', $actor->fresh()->password));
    }

    public function test_profile_renders_ssr_and_json_view_with_credential_whitelist(): void
    {
        $actor = $this->grant([]);
        $this->get('/users/profile')->assertOk()->assertSee(trans('site.profile.heading'))->assertSee($actor->email)->assertSee('name="_token"', false);
        $response = $this->get('/users/profile', ['X-Sao-Response' => 'json'])->assertOk();
        $response->assertJsonPath('view', 'web.themes.default.views.modules.users.profile')
            ->assertJsonPath('data.user.email', $actor->email);
        $this->assertSame(['id', 'name', 'email'], array_keys($response->json('data.user')));
        $this->put('/users/profile', ['name' => 'HTML save'])->assertRedirect(route('web.users.profile'));
    }

    public function test_spa_route_components_match_the_rendered_module_views(): void
    {
        $this->grant(['access-admin', 'users.viewAny', 'users.create']);
        foreach (['/users/profile', '/admin/users'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertSame(1, preg_match('/window\.APP_CONFIGS=(\{[^\n]*\})<\/script>/', $html, $match));
            $routes = collect(json_decode($match[1], true, 512, JSON_THROW_ON_ERROR)['router']['routes'])->keyBy('name');
            if ($url === '/users/profile') {
                $this->assertSame('web.themes.default.views.modules.users.profile', $routes['web.users.profile']['component']);
            } else {
                $this->assertSame('admin.themes.classic.pages.resource', $routes['admin.users.index']['component']);
                $this->assertSame('admin.themes.classic.pages.resource', $routes['admin.users.create']['component']);
                $this->assertSame('admin.themes.classic.pages.resource', $routes['admin.users.edit']['component']);
                $this->assertFalse($routes->has('admin.users.show'));
            }
        }
    }

    public function test_shared_admin_creates_replays_and_updates_with_revision_and_audit(): void
    {
        $this->grant(['access-admin', 'users.viewAny', 'users.view', 'users.create', 'users.update', 'users.delete']);
        $this->getJson('/admin/users/create')->assertOk()->assertJsonPath('data.management.mode', 'create');
        $payload = ['requestId' => (string) Str::uuid(), 'values' => $this->input()];
        $created = $this->postJson('/admin/users/_api', $payload)->assertCreated()->assertJsonPath('replayed', false);
        $target = User::findOrFail($created->json('id'));
        $this->assertTrue(Hash::check($this->input()['password'], $target->password));
        $this->postJson('/admin/users/_api', $payload)->assertCreated()->assertJsonPath('replayed', true);
        $this->assertDatabaseCount('users', 2);
        $this->get('/admin/users')->assertOk()->assertSee($target->email);
        $editor = $this->getJson('/admin/users/'.$target->id.'/edit')->assertOk()
            ->assertJsonPath('view', 'admin.themes.classic.pages.resource');
        $revision = $editor->json('data.management.revision');
        $fields = collect($editor->json('data.management.fields'))->keyBy('key');
        $this->assertSame('', $fields['password']['value']);
        $oldHash = $target->password;
        $update = ['revision' => $revision, 'values' => ['name' => 'Changed', 'email' => $target->email, 'password' => '', 'password_confirmation' => '']];
        $this->putJson('/admin/users/_api/'.$target->id, $update)->assertOk();
        $this->assertSame($oldHash, $target->fresh()->password);
        $this->assertSame('Changed', $target->fresh()->name);
        $this->putJson('/admin/users/_api/'.$target->id, $update)->assertConflict();
        $this->assertDatabaseCount('saola_resource_events', 2);
        $this->getJson('/admin/users/'.$target->id.'/edit')->assertJsonMissingPath('data.management.password');
        // This model has no soft delete: the shared manager must not offer destructive state actions.
        $this->postJson('/admin/users/_api/'.$target->id.'/trash', ['revision' => $revision])->assertNotFound();
        $this->putJson('/api/users/'.$target->id, ['email' => $target->email, 'password' => null])->assertOk();
        $this->assertSame($oldHash, $target->fresh()->password);
        $this->getJson('/api/users/999999')->assertNotFound();
        $this->putJson('/api/users/999999', ['name' => 'Missing'])->assertNotFound();
        $this->deleteJson('/api/users/'.$target->id)->assertOk();
        $this->assertDatabaseMissing('users', ['id' => $target->id]);
    }

    public function test_api_list_is_paginated_filtered_sorted_and_whitelisted(): void
    {
        $this->grant(['users.viewAny', 'users.view', 'users.create']);
        User::factory()->create(['name' => 'Zebra match']);
        User::factory()->create(['name' => 'Alpha match']);
        $response = $this->getJson('/api/users?search=match&per_page=1&sort=name&direction=asc')
            ->assertOk()->assertJsonCount(1, 'data.users')->assertJsonPath('data.users.0.name', 'Alpha match')
            ->assertJsonPath('data.pagination.total', 2)->assertJsonPath('data.pagination.last_page', 2);
        $this->assertSame(['id', 'name', 'email'], array_keys($response->json('data.users.0')));
        $this->getJson('/api/users?per_page=101')->assertUnprocessable();
        $this->getJson('/api/users?sort=password')->assertUnprocessable();
        $this->getJson('/api/users?page=0')->assertUnprocessable();
        $this->getJson('/api/api/users')->assertNotFound();
        $this->assertSame('/api/users', route('api.users.index', [], false));
        $this->postJson('/api/users', [...$this->input(), 'is_admin' => true])->assertCreated()
            ->assertJsonMissingPath('data.password')->assertJsonMissingPath('data.is_admin');
    }

    public function test_real_csrf_middleware_rejects_missing_and_invalid_tokens_and_accepts_session_token(): void
    {
        $this->grant(['access-admin', 'users.viewAny', 'users.create']);
        // Use the real middleware, overriding only its automatic test bypass.
        $this->app->bind(PreventRequestForgery::class, fn ($app) => new class($app, $app['encrypter']) extends PreventRequestForgery
        {
            protected function runningUnitTests()
            {
                return false;
            }
        });
        $this->withSession(['_token' => 'session-csrf-token']);
        $this->postJson('/api/users', $this->input())->assertStatus(419);
        $this->postJson('/api/users', [...$this->input(), '_token' => 'wrong'])->assertStatus(419);
        $admin = ['requestId' => (string) Str::uuid(), 'values' => $this->input()];
        $this->postJson('/admin/users/_api', $admin)->assertStatus(419);
        $this->withHeader('X-CSRF-TOKEN', 'wrong')->postJson('/admin/users/_api', $admin)->assertStatus(419);
        $this->flushHeaders();
        $this->assertDatabaseCount('users', 1);
        $this->postJson('/api/users', [...$this->input(), '_token' => 'session-csrf-token'])->assertCreated();
    }

    public function test_shared_admin_validates_fields_and_rejects_unknown_privileged_input(): void
    {
        $this->grant(['access-admin', 'users.viewAny', 'users.create']);
        $this->postJson('/admin/users/_api', ['requestId' => (string) Str::uuid(),
            'values' => [...$this->input(), 'email' => 'invalid-email'],
        ])->assertUnprocessable()->assertJsonValidationErrors('email');
        $this->postJson('/admin/users/_api', ['requestId' => (string) Str::uuid(),
            'values' => [...$this->input(), 'is_admin' => true],
        ])->assertUnprocessable();
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('saola_resource_events', 0);
    }

    public function test_host_admin_routes_stay_closed_when_panel_is_disabled(): void
    {
        $this->grant(['access-admin', 'users.viewAny', 'users.create']);
        config(['saola-admin.panel.enabled' => false]);
        $this->getJson('/admin/users')->assertNotFound();
        $this->postJson('/admin/users/_api', ['requestId' => (string) Str::uuid(), 'values' => $this->input()])->assertNotFound();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_guest_html_redirects_only_when_host_supplies_a_login_route(): void
    {
        Route::get('/host-login', fn () => 'Login')->name('login');
        $this->app['router']->getRoutes()->refreshNameLookups();
        $this->get('/users/profile')->assertRedirect('/host-login');
        $this->getJson('/users/profile')->assertUnauthorized();
    }

    public function test_verified_host_model_resets_verification_only_when_profile_email_changes(): void
    {
        $user = new class extends User implements MustVerifyEmail
        {
            public bool $verificationSent = false;

            public function sendEmailVerificationNotification()
            {
                $this->verificationSent = true;
            }
        };
        $user->forceFill(['name' => 'Verified', 'email' => 'verified@example.com', 'password' => 'original-password', 'email_verified_at' => now()])->save();
        $service = app(UserServiceInterface::class);
        $service->updateProfile($user, ['name' => 'Unchanged email', 'email' => $user->email]);
        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertFalse($user->verificationSent);
        $service->updateProfile($user, ['email' => 'changed@example.com', 'password' => 'injected-password']);
        $this->assertNull($user->fresh()->email_verified_at);
        $this->assertTrue($user->verificationSent);
        $this->assertTrue(Hash::check('original-password', $user->fresh()->password));
    }
}
