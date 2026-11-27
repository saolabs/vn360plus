<?php

use App\Modules\Blog\Services\PostServiceInterface;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('guest cannot access /cai-dat-blog and authenticated user sees blog settings page', function () {
    $this->get('/cai-dat-blog')->assertRedirect('/dang-nhap');

    $user = User::factory()->create(['username' => 'blog_cfg_user']);
    $this->actingAs($user);

    $this->get('/cai-dat-blog')
        ->assertOk()
        ->assertSee('Cài đặt trang Blog');

    $this->withHeaders(['X-Sao-Response' => 'json'])
        ->get('/cai-dat-blog')
        ->assertOk()
        ->assertJsonPath('view', 'web.themes.default.views.modules.profile.blog-settings');
});

test('user can customize blog settings, enable Plus theme, toggle modules, and upload/remove header image', function () {
    Storage::fake('public');

    $user = User::factory()->create([
        'username' => 'custom_blogger',
        'display_name' => 'Custom Blogger',
        'is_plus' => false,
    ]);
    $this->actingAs($user);

    $this->put('/cai-dat-blog', [
        'blog_title' => 'Nhật Ký Mưa Sài Gòn',
        'blog_description' => 'Viết cho những ngày nắng nhẹ và cà phê sáng.',
        'blog_signature' => '— Ký tên: Custom Blogger —',
        'theme' => 'hoang-hon',
        'is_plus' => '1',
        'blog_layout' => 'three-column',
        'blog_font' => 'georgia',
        'blog_bg_pattern' => 'dots',
        'posts_per_page' => 5,
        'default_visibility' => 'friends',
        'default_allow_comments' => '0',
        'show_blast' => '1',
        'show_about' => '1',
        'show_friends' => '1',
        'show_visitors' => '0',
        'show_lists' => '1',
        'show_tags' => '1',
        'show_custom_box' => '1',
        'custom_box_title' => 'Tâm sự mỏng',
        'custom_box_content' => 'Chào mừng bạn ghé nhà mới của mình!',
        'music_title' => 'Nhạc Trịnh Acoustic',
        'music_url' => 'https://example.com/music/acoustic',
        'header_image' => UploadedFile::fake()->image('banner.png', 1200, 320),
    ])->assertRedirect('/cai-dat-blog');

    $user->refresh();
    expect($user->is_plus)->toBeTrue();
    expect($user->theme)->toBe('hoang-hon');
    expect($user->blog_title)->toBe('Nhật Ký Mưa Sài Gòn');
    expect($user->blog_description)->toBe('Viết cho những ngày nắng nhẹ và cà phê sáng.');
    expect($user->blog_signature)->toBe('— Ký tên: Custom Blogger —');
    expect($user->blog_layout)->toBe('three-column');
    expect($user->blog_font)->toBe('georgia');
    expect($user->blog_bg_pattern)->toBe('dots');
    expect($user->posts_per_page)->toBe(5);
    expect($user->default_visibility)->toBe('friends');
    expect($user->default_allow_comments)->toBeFalse();
    expect($user->header_image_path)->not->toBeNull();
    Storage::disk('public')->assertExists($user->header_image_path);

    $oldPath = $user->header_image_path;

    // Remove header image
    $this->put('/cai-dat-blog', [
        'blog_title' => 'Nhật Ký Mưa Sài Gòn',
        'theme' => 'hoang-hon',
        'is_plus' => '1',
        'blog_layout' => 'three-column',
        'blog_font' => 'georgia',
        'blog_bg_pattern' => 'dots',
        'posts_per_page' => 5,
        'default_visibility' => 'friends',
        'remove_header_image' => '1',
    ])->assertRedirect('/cai-dat-blog');

    expect($user->fresh()->header_image_path)->toBeNull();
    Storage::disk('public')->assertMissing($oldPath);
});

test('customized blog settings render on profile and blog list pages and hide disabled modules', function () {
    $user = User::factory()->create([
        'username' => 'styled_user',
        'display_name' => 'Styled User',
        'is_plus' => true,
        'theme' => 'hoang-hon',
        'blog_title' => 'Không Gian Riêng',
        'blog_description' => 'Ghi lại từng khoảnh khắc đáng nhớ.',
        'blog_layout' => 'three-column',
        'blog_font' => 'georgia',
        'blog_bg_pattern' => 'dots',
        'blog_modules' => [
            'show_blast' => true,
            'show_about' => true,
            'show_friends' => true,
            'show_visitors' => false,
            'show_lists' => true,
            'show_tags' => true,
            'show_custom_box' => true,
            'custom_box_title' => 'Ghi chú nhanh',
            'custom_box_content' => 'Nội dung module tùy biến độc quyền.',
            'music_title' => 'Khúc Thụy Du',
            'music_url' => 'https://example.com/music/khuc-thuy-du',
        ],
    ]);

    $this->get('/u/styled_user')
        ->assertOk()
        ->assertSee('Không Gian Riêng')
        ->assertSee('Ghi lại từng khoảnh khắc đáng nhớ.')
        ->assertSee('y360-layout-three-column')
        ->assertSee('y360-font-georgia')
        ->assertSee('y360-pattern-dots')
        ->assertSee('Ghi chú nhanh')
        ->assertSee('Nội dung module tùy biến độc quyền.')
        ->assertSee('Khúc Thụy Du')
        ->assertDontSee('Ai vừa ghé thăm');

    $this->get('/u/styled_user/blog')
        ->assertOk()
        ->assertSee('Không Gian Riêng')
        ->assertSee('y360-layout-three-column')
        ->assertSee('y360-font-georgia')
        ->assertSee('y360-pattern-dots')
        ->assertSee('Ghi chú nhanh')
        ->assertDontSee('Ai vừa ghé thăm');
});

test('blog editor uses user defaults and post detail renders blog signature', function () {
    $user = User::factory()->create([
        'username' => 'writer_cfg',
        'display_name' => 'Writer Cfg',
        'blog_title' => 'Trang Viết Riêng',
        'blog_signature' => 'Chữ ký cuối bài của Writer Cfg',
        'default_visibility' => 'friends',
        'default_allow_comments' => false,
    ]);

    /** @var PostServiceInterface $posts */
    $posts = app(PostServiceInterface::class);
    $post = $posts->createPost($user, [
        'title' => 'Bài viết kiểm tra chữ ký',
        'content_html' => '<p>Nội dung thử nghiệm chữ ký blog.</p>',
        'visibility' => 'public',
        'allow_comments' => true,
    ]);

    $this->actingAs($user);

    $this->get('/viet-bai')
        ->assertOk()
        ->assertSee('value="friends" selected', false);

    $this->get('/u/writer_cfg/blog/'.$post->id.'-'.$post->slug)
        ->assertOk()
        ->assertSee('Trang Viết Riêng')
        ->assertSee('Chữ ký cuối bài của Writer Cfg');
});
