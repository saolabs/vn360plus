<?php

namespace Tests\Feature;

use App\Modules\User\Models\User;
use App\Modules\User\Repositories\UserRepository;
use App\Modules\User\Repositories\UserRepositoryInterface;
use App\Modules\User\Services\UserService;
use App\Modules\User\Services\UserServiceInterface;
use Database\Factories\UserFactory;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Saola\Core\Database\Repositories\BaseRepository;
use Saola\Core\Models\Authenticatable;
use Tests\TestCase;

class UserModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_exposes_system_capabilities_and_uses_the_core_repository(): void
    {
        $user = new User;
        $this->assertInstanceOf(Authenticatable::class, $user);
        $this->assertSame('default', $user->__getModelType__());
        $this->assertSame('users', $user->__get_table());
        $this->assertContains('email', $user->fields);
        $this->assertSame('default', $user->model_type);
        $this->assertFalse($user->useUuid);
        $this->assertFalse($user->isSoftDeleteMode());
        $this->assertTrue($user->canUpdate());
        $this->assertTrue($user->canMoveToTrash());
        $this->assertSame([], $user->getDefaultValues());
        $this->assertSame([], $user->getIgnoreParse());
        $this->assertStringEndsWith('/users/avatar', $user->getSecretPath('users/avatar'));

        $repository = app(UserRepositoryInterface::class);
        $this->assertInstanceOf(BaseRepository::class, $repository);
        User::factory()->create(['email' => 'first@example.com']);
        User::factory()->create(['email' => 'second@example.com']);
        $this->assertCount(1, $repository->get(['email' => 'first@example.com']));
        $this->assertCount(2, $repository->all());
    }

    public function test_service_creates_the_authentication_model_without_exposing_credentials(): void
    {
        $this->assertInstanceOf(UserRepository::class, app(UserRepositoryInterface::class));
        $service = app(UserServiceInterface::class);
        $this->assertInstanceOf(UserService::class, $service);
        $this->assertSame(User::class, config('auth.providers.users.model'));

        $user = $service->create([
            'name' => 'Module User',
            'email' => 'module@example.com',
            'password' => 'module-password',
        ]);
        $user->forceFill(['remember_token' => 'private-token'])->save();

        $this->assertInstanceOf(User::class, $user);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'email' => 'module@example.com']);
        $this->assertTrue(Hash::check('module-password', $user->fresh()->password));
        $this->assertArrayNotHasKey('password', $user->toArray());
        $this->assertArrayNotHasKey('remember_token', $user->toArray());

        $this->assertTrue(Auth::guard('web')->attempt([
            'email' => 'module@example.com',
            'password' => 'module-password',
        ]));
        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_factories_and_seeder_resolve_the_module_user_in_both_directions(): void
    {
        $fromModel = User::factory()->create();
        $fromFactory = UserFactory::new()->unverified()->create();

        $this->assertInstanceOf(User::class, $fromModel);
        $this->assertInstanceOf(User::class, $fromFactory);
        $this->assertInstanceOf(\DateTimeInterface::class, $fromModel->email_verified_at);
        $this->assertNull($fromFactory->email_verified_at);
        $this->assertTrue(Hash::check('password', $fromModel->password));

        $this->seed(DatabaseSeeder::class);
        $this->assertInstanceOf(User::class, User::where('email', 'test@example.com')->firstOrFail());
    }

    public function test_service_updates_and_deletes_by_id_without_creating_missing_users(): void
    {
        $user = User::factory()->create();
        $service = app(UserServiceInterface::class);
        $repository = app(UserRepositoryInterface::class);

        $updated = $service->update($user->id, [
            'name' => 'Updated User',
            'password' => 'updated-password',
        ]);

        $this->assertSame($user->id, $updated->id);
        $this->assertTrue(Hash::check('updated-password', $updated->fresh()->password));
        $this->assertSame($user->id, $repository->findByEmail($user->email)->id);
        $this->assertCount(1, $repository->all(['name' => 'Updated User']));
        $this->assertCount(1, $service->getAll());
        $this->assertNull($service->update($user->id + 100, ['name' => 'Missing']));
        $this->assertTrue($service->delete($user->id));
        $this->assertNull($service->find($user->id));
        $this->assertFalse($service->delete($user->id));
        $this->assertDatabaseCount('users', 0);
    }

    public function test_an_existing_password_hash_is_not_hashed_again(): void
    {
        $hash = Hash::make('existing-password');
        $user = app(UserServiceInterface::class)->create([
            'name' => 'Existing Hash',
            'email' => 'hash@example.com',
            'password' => $hash,
        ]);

        $this->assertSame($hash, $user->fresh()->password);
    }

    public function test_api_creates_and_updates_users_through_the_module_service(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (['create', 'update', 'delete'] as $ability) {
            Gate::define('users.'.$ability, fn (User $actor, ?User $target = null) => true);
        }
        $response = $this->postJson(route('api.users.store', [], false), [
            'name' => 'API User',
            'email' => 'api@example.com',
            'password' => 'api-password',
            'password_confirmation' => 'api-password',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.email', 'api@example.com')
            ->assertJsonMissingPath('data.password')
            ->assertJsonMissingPath('data.remember_token');
        $user = User::where('email', 'api@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('api-password', $user->password));

        $this->putJson(route('api.users.update', ['user' => $user->id], false), [
            'email' => 'api@example.com',
            'password' => 'changed-password',
            'password_confirmation' => 'changed-password',
        ])->assertOk()->assertJsonMissingPath('data.password');

        $this->assertTrue(Hash::check('changed-password', $user->fresh()->password));
        $this->deleteJson(route('api.users.destroy', ['user' => $user->id], false))->assertOk();
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_api_rejects_invalid_user_input_without_writing_to_the_database(): void
    {
        $this->actingAs(User::factory()->create());
        Gate::define('users.create', fn (User $actor) => true);
        $this->postJson(route('api.users.store', [], false), [
            'name' => 'Invalid User',
            'email' => 'invalid@example.com',
            'password' => 'short',
            'password_confirmation' => 'different',
        ])->assertUnprocessable();

        $this->assertDatabaseCount('users', 1);
    }

    public function test_profile_runs_repository_events_on_the_loaded_model(): void
    {
        $user = User::factory()->create();
        $repo = app(UserRepositoryInterface::class);
        $events = [];
        $before = function ($repository, $data, $id, $model) use (&$events, $user) {
            $this->assertSame($user, $model);
            $events[] = 'before';
        };
        $after = function ($repository, $model) use (&$events, $user) {
            $this->assertSame($user, $model);
            $events[] = 'after';
        };
        $repo->on('beforeupdate', $before);
        $repo->on('updated', $after);
        try {
            (new UserService($repo))->updateProfile($user, ['name' => 'Through repository', 'password' => 'ignored']);
            $this->assertSame(['before', 'after'], $events);
            $this->assertSame('Through repository', $user->fresh()->name);
            $this->assertTrue(Hash::check('password', $user->fresh()->password));
        } finally {
            $repo->off('beforeupdate', $before);
            $repo->off('updated', $after);
        }
    }

    public function test_profile_rolls_back_when_repository_hook_fails_and_sends_no_notification(): void
    {
        $user = new class extends User implements MustVerifyEmail
        {
            public bool $verificationSent = false;

            public function sendEmailVerificationNotification()
            {
                $this->verificationSent = true;
            }
        };
        $user->forceFill(['name' => 'Verified', 'email' => 'before@example.com', 'password' => 'original-password', 'email_verified_at' => now()])->save();
        $repo = app(UserRepositoryInterface::class);
        $fail = function () {
            throw new \RuntimeException('Host hook rejected change');
        };
        $repo->on('updated', $fail);
        try {
            try {
                (new UserService($repo))->updateProfile($user, ['email' => 'after@example.com']);
                $this->fail('Expected host hook failure');
            } catch (\RuntimeException $error) {
                $this->assertSame('Host hook rejected change', $error->getMessage());
            }
            $this->assertSame('before@example.com', $user->fresh()->email);
            $this->assertNotNull($user->fresh()->email_verified_at);
            $this->assertFalse($user->verificationSent);
        } finally {
            $repo->off('updated', $fail);
        }
    }

    public function test_profile_keeps_the_loaded_models_connection(): void
    {
        $default = User::factory()->create(['name' => 'Default database']);
        config(['database.connections.user_profile_test' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '', 'foreign_key_constraints' => true]]);
        $schema = Schema::connection('user_profile_test');
        $schema->create('users', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamps();
        });
        try {
            $user = new User;
            $user->setConnection('user_profile_test');
            // Cùng id với bản ghi bên kết nối mặc định (sequence PostgreSQL không đặt lại giữa các test).
            $user->forceFill(['id' => $default->id])->fill(['name' => 'Other database', 'email' => 'other@example.com', 'password' => 'other-password'])->save();
            $this->assertSame($default->id, $user->id);
            $updated = app(UserServiceInterface::class)->updateProfile($user, ['name' => 'Other updated']);
            $this->assertSame($user, $updated);
            $this->assertSame('user_profile_test', $updated->getConnectionName());
            $this->assertSame('Other updated', $user->fresh()->name);
            $this->assertSame('Default database', $default->fresh()->name);
        } finally {
            DB::purge('user_profile_test');
        }
    }
}
