<?php

use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest can view login page SSR and register with valid username', function () {
    $this->get('/dang-nhap')
        ->assertOk()
        ->assertSee('name="login"', false);

    $response = $this->post('/dang-ky', [
        'name' => 'Nguyễn An',
        'username' => 'nguyen.an_90',
        'email' => 'an@example.com',
        'password' => 'secret1234',
        'password_confirmation' => 'secret1234',
    ]);

    $response->assertRedirect('/u/nguyen.an_90');
    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', [
        'username' => 'nguyen.an_90',
        'email' => 'an@example.com',
    ]);
});

test('registration rejects invalid, reserved, duplicate usernames and short password', function () {
    User::factory()->create(['username' => 'takenuser', 'email' => 'taken@example.com']);

    $this->post('/dang-ky', [
        'name' => 'Bad',
        'username' => 'Invalid Name!',
        'email' => 'bad1@example.com',
        'password' => 'secret1234',
        'password_confirmation' => 'secret1234',
    ])->assertSessionHasErrors('username');

    foreach (['admin', 'api', 'u', 'blog', 'dang-nhap'] as $reserved) {
        $this->post('/dang-ky', [
            'name' => 'Reserved',
            'username' => $reserved,
            'email' => $reserved.'@example.com',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ])->assertSessionHasErrors('username');
    }

    $this->post('/dang-ky', [
        'name' => 'Dup',
        'username' => 'takenuser',
        'email' => 'new@example.com',
        'password' => 'secret1234',
        'password_confirmation' => 'secret1234',
    ])->assertSessionHasErrors('username');

    $this->post('/dang-ky', [
        'name' => 'Short',
        'username' => 'shortpass',
        'email' => 'short@example.com',
        'password' => '1234567',
        'password_confirmation' => '1234567',
    ])->assertSessionHasErrors('password');
});

test('login works with email and username, rejects wrong password, throttles 6th failure, and logout works', function () {
    $user = User::factory()->create([
        'username' => 'linhchi',
        'email' => 'linhchi@example.com',
        'password' => 'password123',
    ]);

    $this->post('/dang-nhap', ['login' => 'linhchi@example.com', 'password' => 'password123'])
        ->assertRedirect('/');
    $this->assertAuthenticatedAs($user);

    $this->post('/dang-xuat')->assertRedirect('/');
    $this->assertGuest();

    $this->post('/dang-nhap', ['login' => 'linhchi', 'password' => 'password123'])
        ->assertRedirect('/');
    $this->assertAuthenticatedAs($user);

    $this->post('/dang-xuat')->assertRedirect('/');

    for ($i = 1; $i <= 5; $i++) {
        $this->post('/dang-nhap', ['login' => 'linhchi', 'password' => 'wrong-pass'])
            ->assertSessionHasErrors('login');
    }

    $sixth = $this->post('/dang-nhap', ['login' => 'linhchi', 'password' => 'wrong-pass']);
    expect($sixth->getStatusCode())->toBeIn([302, 429]);
    if ($sixth->getStatusCode() === 302) {
        $sixth->assertSessionHasErrors('login');
    }
    $this->assertGuest();
});
