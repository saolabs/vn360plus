<?php

use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('settings updates theme, lists, avatar and enforces Plus theme gate', function () {
    Storage::fake('public');

    $user = User::factory()->create(['username' => 'setting_user', 'is_plus' => false]);
    $this->actingAs($user);

    // Standard theme works
    $this->put('/cai-dat', [
        'display_name' => 'Tên Mới 360',
        'tagline' => 'Khẩu hiệu mới',
        'theme' => 'hong',
        'avatar' => UploadedFile::fake()->image('avatar.png', 100, 100),
        'lists' => [
            'books' => ['title' => 'Sách hay', 'items_text' => "Đắc Nhân Tâm\nNhà Giả Kim"],
        ],
    ])->assertRedirect('/cai-dat');

    $user->refresh();
    expect($user->theme)->toBe('hong');
    expect($user->display_name)->toBe('Tên Mới 360');
    expect($user->avatar_path)->not->toBeNull();
    Storage::disk('public')->assertExists($user->avatar_path);

    // Plus theme rejected for non-Plus user
    $this->put('/cai-dat', [
        'display_name' => 'Tên Mới 360',
        'theme' => 'hoang-hon',
    ])->assertSessionHasErrors('theme');

    // Enable Plus via Artisan CLI
    $this->artisan('y360:plus', ['username' => 'setting_user', 'state' => 'on'])
        ->assertExitCode(0);

    $this->put('/cai-dat', [
        'display_name' => 'Tên Mới 360',
        'theme' => 'hoang-hon',
    ])->assertRedirect('/cai-dat');

    expect($user->fresh()->theme)->toBe('hoang-hon');
    $this->get('/u/setting_user')->assertOk()->assertSee('theme-hoang-hon');
});

test('unknown username returns 404', function () {
    $this->get('/u/khongtontai')->assertNotFound();
    $this->get('/u/khongtontai/blog')->assertNotFound();
    $this->get('/u/khongtontai/rss')->assertNotFound();
});
