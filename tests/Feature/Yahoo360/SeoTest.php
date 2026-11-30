<?php

use App\Modules\Blog\Models\Post;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('gives public pages their own SEO and falls back to the admin defaults', function () {
    $user = User::factory()->create(['username' => 'tac_gia']);
    $post = Post::query()->create([
        'user_id' => $user->id, 'title' => 'Mưa & nắng', 'slug' => 'mua-nang', 'excerpt' => 'Trích đoạn về mưa',
        'content_html' => '<p><img src="/static/saola/brand/anh-bai.png"></p>', 'visibility' => 'public', 'published_at' => now()->subHour(),
    ]);
    $origin = rtrim(config('app.url'), '/');

    $this->get('/')->assertOk()
        ->assertSee('<title>VN 360plus — Cộng đồng blog cá nhân', false)
        ->assertSee('Tạo blog cá nhân miễn phí', false)
        ->assertSee('content="'.$origin.'/static/saola/brand/og-image.png"', false)
        ->assertDontSee('noindex', false);

    $this->get($post->url())->assertOk()
        ->assertSee('content="Trích đoạn về mưa"', false)
        ->assertSee('property="og:type" content="article"', false)
        ->assertSee('content="'.$origin.'/static/saola/brand/anh-bai.png"', false)
        ->assertSee('Mưa &amp; nắng', false)->assertDontSee('&amp;amp;', false);

    // Blog chưa viết mô tả: không được để thẻ mô tả rỗng.
    $this->get('/tac_gia/guestbook')->assertOk()->assertDontSee('name="description" content=""', false);

    $this->get('/quen-mat-khau')->assertOk()->assertSee('noindex,nofollow', false);
});

it('shows a logo uploaded in the admin to guests', function () {
    Illuminate\Support\Facades\Storage::fake('local');
    $boss = User::factory()->create(['username' => 'sep']);
    $this->artisan('y360:role', ['username' => 'sep', 'role' => 'admin'])->assertSuccessful();

    $url = $this->actingAs($boss)->post('/admin/_api/media', ['file' => Illuminate\Http\UploadedFile::fake()->image('logo.png', 200, 36)])
        ->assertCreated()->json('item.url');
    $revision = $this->getJson('/admin/settings/branding')->json('data.revision');
    $this->putJson('/admin/settings/branding', ['revision' => $revision, 'patch' => ['values' => ['logo_dark_url' => $url]]])->assertOk();
    auth()->logout();

    $this->get('/cong-dong')->assertOk()->assertSee('src="'.$url.'"', false);
    $this->get($url)->assertOk()->assertHeader('Content-Type', 'image/png');
});

it('publishes the terms and privacy pages and links them from the footer', function () {
    $this->get('/cong-dong')->assertSee('href="/dieu-khoan"', false)->assertSee('href="/chinh-sach-bao-mat"', false);
    $this->get('/gioi-thieu')->assertOk()->assertSee('Có gì ở VN 360plus')->assertSee('href="/gioi-thieu"', false);
    $this->get('/dieu-khoan')->assertOk()->assertSee('Những điều không được làm');
    $this->get('/chinh-sach-bao-mat')->assertOk()->assertSee('Đăng nhập bằng Google')->assertDontSee('noindex', false);
});
