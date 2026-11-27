<?php

use App\Modules\Blog\Models\Post;
use App\Modules\Blog\Services\PostServiceInterface;
use App\Modules\Friends\Models\Friendship;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('post visibility matrix holds across show, blog list, profile, and rss', function () {
    $owner = User::factory()->create(['username' => 'chu_blog', 'display_name' => 'Chủ Blog']);
    $friend = User::factory()->create(['username' => 'ban_than']);
    $stranger = User::factory()->create(['username' => 'nguoi_la']);

    Friendship::create([
        'requester_id' => $owner->getKey(),
        'addressee_id' => $friend->getKey(),
        'status' => Friendship::STATUS_ACCEPTED,
    ]);

    $posts = app(PostServiceInterface::class);
    $pub = $posts->createPost($owner, [
        'title' => 'Bài Công Khai 360',
        'content_html' => '<p>Nội dung công khai</p>',
        'visibility' => Post::VISIBILITY_PUBLIC,
        'tags' => 'du-lich',
    ]);
    $fri = $posts->createPost($owner, [
        'title' => 'Bài Bạn Bè 360',
        'content_html' => '<p>Nội dung bạn bè</p>',
        'visibility' => Post::VISIBILITY_FRIENDS,
        'tags' => 'tam-su',
    ]);
    $pri = $posts->createPost($owner, [
        'title' => 'Bài Riêng Tư 360',
        'content_html' => '<p>Nội dung riêng tư</p>',
        'visibility' => Post::VISIBILITY_PRIVATE,
        'tags' => 'bi-mat',
    ]);

    // Guest
    $this->get($pub->url())->assertOk()->assertSee('Bài Công Khai 360');
    $this->get($fri->url())->assertNotFound();
    $this->get($pri->url())->assertNotFound();
    $this->get('/u/chu_blog/blog')
        ->assertOk()
        ->assertSee('Bài Công Khai 360')
        ->assertDontSee('Bài Bạn Bè 360')
        ->assertDontSee('Bài Riêng Tư 360');

    // Stranger
    $this->actingAs($stranger);
    $this->get($pub->url())->assertOk();
    $this->get($fri->url())->assertNotFound();
    $this->get($pri->url())->assertNotFound();
    $this->get('/u/chu_blog/blog')
        ->assertOk()
        ->assertSee('Bài Công Khai 360')
        ->assertDontSee('Bài Bạn Bè 360')
        ->assertDontSee('Bài Riêng Tư 360');

    // Friend
    $this->actingAs($friend);
    $this->get($pub->url())->assertOk();
    $this->get($fri->url())->assertOk()->assertSee('Bài Bạn Bè 360');
    $this->get($pri->url())->assertNotFound();
    $this->get('/u/chu_blog/blog')
        ->assertOk()
        ->assertSee('Bài Công Khai 360')
        ->assertSee('Bài Bạn Bè 360')
        ->assertDontSee('Bài Riêng Tư 360');

    // Owner
    $this->actingAs($owner);
    $this->get($pub->url())->assertOk();
    $this->get($fri->url())->assertOk();
    $this->get($pri->url())->assertOk()->assertSee('Bài Riêng Tư 360');
    $this->get('/u/chu_blog/blog')
        ->assertOk()
        ->assertSee('Bài Công Khai 360')
        ->assertSee('Bài Bạn Bè 360')
        ->assertSee('Bài Riêng Tư 360');

    // RSS always emits public posts only, even when owner is authenticated
    $rss = $this->get('/u/chu_blog/rss')->assertOk();
    expect($rss->headers->get('Content-Type'))->toContain('application/rss+xml');
    $xml = simplexml_load_string($rss->getContent());
    expect($xml)->not->toBeFalse();
    $rss->assertSee('Bài Công Khai 360')
        ->assertDontSee('Bài Bạn Bè 360')
        ->assertDontSee('Bài Riêng Tư 360');
});

test('blog tag filter shows only matching visible posts', function () {
    $owner = User::factory()->create(['username' => 'tag_owner']);
    $posts = app(PostServiceInterface::class);
    $posts->createPost($owner, [
        'title' => 'Bài Du Lịch 360',
        'content_html' => '<p>Du lịch</p>',
        'visibility' => Post::VISIBILITY_PUBLIC,
        'tags' => 'du-lich',
    ]);
    $posts->createPost($owner, [
        'title' => 'Bài Tâm Sự 360',
        'content_html' => '<p>Tâm sự</p>',
        'visibility' => Post::VISIBILITY_FRIENDS,
        'tags' => 'tam-su',
    ]);

    $this->actingAs($owner)
        ->get('/u/tag_owner/blog?tag=du-lich')
        ->assertOk()
        ->assertSee('Bài Du Lịch 360')
        ->assertDontSee('Bài Tâm Sự 360');
});

test('post view count increments once per session', function () {
    $owner = User::factory()->create(['username' => 'viewer_test']);
    $post = app(PostServiceInterface::class)->createPost($owner, [
        'title' => 'Đếm lượt xem',
        'content_html' => '<p>Xin chào</p>',
        'visibility' => Post::VISIBILITY_PUBLIC,
    ]);

    expect($post->view_count)->toBe(0);
    $this->get($post->url())->assertOk();
    $this->get($post->url())->assertOk();
    expect($post->fresh()->view_count)->toBe(1);
});

test('parameterized profile and blog show routes return valid SPA JSON component keys', function () {
    $owner = User::factory()->create(['username' => 'spa_user']);
    $post = app(PostServiceInterface::class)->createPost($owner, [
        'title' => 'SPA Route Test',
        'content_html' => '<p>SPA</p>',
        'visibility' => Post::VISIBILITY_PUBLIC,
    ]);

    $this->get('/u/spa_user', ['X-Sao-Response' => 'json'])
        ->assertOk()
        ->assertJsonPath('view', 'web.themes.default.views.modules.profile.show');

    $this->get($post->url(), ['X-Sao-Response' => 'json'])
        ->assertOk()
        ->assertJsonPath('view', 'web.themes.default.views.modules.blog.show');
});
