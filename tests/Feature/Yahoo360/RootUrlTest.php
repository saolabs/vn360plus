<?php

use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;

uses(RefreshDatabase::class);

test('every system path is reserved so a blog name can never shadow it', function () {
    $reserved = config('yahoo360.reserved_usernames');
    $segments = collect(Route::getRoutes()->getRoutes())
        ->map(fn ($route) => explode('/', ltrim($route->uri(), '/'))[0])
        ->merge(array_map('basename', glob(public_path('*'))))
        ->reject(fn (string $s) => $s === '' || str_starts_with($s, '{'))
        ->unique()->values()->all();

    expect(array_values(array_diff($segments, $reserved)))->toBe([]);
});

test('blogs live at the root, system pages still win and old links redirect', function () {
    User::factory()->create(['username' => 'bloga']);
    // Tên bắt đầu giống đường dẫn hệ thống vẫn là một blog hợp lệ
    User::factory()->create(['username' => 'blogger']);

    $this->get('/bloga')->assertOk()->assertSee('/bloga/guestbook');
    $this->get('/blogger')->assertOk();
    $this->get('/dang-nhap')->assertOk()->assertSee('Đăng nhập');
    $this->get('/khong-co-ai')->assertNotFound();
    $this->get('/u/bloga/blog?tag=x')->assertStatus(301)->assertRedirect('/bloga/blog?tag=x');
    $this->post('/dang-ky', ['name' => 'x', 'username' => 'storage', 'email' => 'x@example.com', 'password' => 'matkhau123', 'password_confirmation' => 'matkhau123'])
        ->assertSessionHasErrors('username');
});

test('root blog routes are registered after every system page, which the client router relies on', function () {
    // Router phía client lấy route khớp đầu tiên và không đọc ràng buộc regex của server.
    $uris = collect(Route::getRoutes()->getRoutes())->filter(fn ($r) => in_array('GET', $r->methods(), true))->map->uri()->values();
    $firstBlog = $uris->search('{username}');

    foreach (['cai-dat', 'cai-dat-blog', 'ban-be', 'viet-bai', 'dang-nhap', 'dang-ky'] as $page) {
        expect($uris->search($page))->toBeLessThan($firstBlog);
    }
});
