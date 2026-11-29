<?php

use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(fn () => config(['services.google.client_id' => 'ma-thu', 'services.google.client_secret' => 'bi-mat-thu']));

// Đi trọn vòng: bấm nút (lấy state) rồi Google gọi lại.
function googleCallback($test, array $profile)
{
    Http::fake([
        'oauth2.googleapis.com/*' => Http::response(['access_token' => 'tok']),
        'openidconnect.googleapis.com/*' => Http::response($profile + ['sub' => 'g-1', 'email' => 'Lan.Anh@gmail.com', 'email_verified' => true, 'name' => 'Lan Anh']),
    ]);
    $location = $test->get('/auth/google')->assertRedirect()->headers->get('Location');
    parse_str(parse_url($location, PHP_URL_QUERY), $q);

    return $test->get('/auth/google/callback?code=abc&state='.$q['state']);
}

it('hides google login until it is configured', function () {
    config(['services.google.client_secret' => null]);
    $this->get('/auth/google')->assertNotFound();
    $this->get('/dang-nhap')->assertOk()->assertDontSee('/auth/google', false);
});

it('creates an account on first login and reuses it afterwards', function () {
    User::factory()->create(['username' => 'lan.anh', 'email' => 'khac@example.com']);
    $this->get('/dang-nhap')->assertOk()->assertSee('href="/auth/google"', false);

    googleCallback($this, [])->assertRedirect('/lan.anh2');
    $this->assertAuthenticatedAs($user = User::where('google_id', 'g-1')->sole());
    expect($user->email)->toBe('lan.anh@gmail.com')->and($user->email_verified_at)->not->toBeNull();

    auth()->logout();
    googleCallback($this, [])->assertRedirect('/');
    $this->assertAuthenticatedAs($user);
    expect(User::count())->toBe(2);
});

it('never takes over an unverified password account, but its owner can link it', function () {
    $user = User::factory()->unverified()->create(['email' => 'lan.anh@gmail.com']);

    googleCallback($this, [])->assertRedirect('/dang-nhap')->assertSessionHasErrors('google');
    $this->assertGuest();

    $this->actingAs($user);
    googleCallback($this, [])->assertRedirect('/cai-dat');
    expect($user->fresh()->google_id)->toBe('g-1');
});

it('rejects a forged state and an unverified google email', function () {
    Http::fake();
    $this->get('/auth/google');
    $this->get('/auth/google/callback?code=abc&state=gia')->assertSessionHasErrors('google');
    Http::assertNothingSent();

    googleCallback($this, ['email_verified' => false])->assertSessionHasErrors('google');
    $this->assertGuest();
    expect(User::count())->toBe(0);
});
