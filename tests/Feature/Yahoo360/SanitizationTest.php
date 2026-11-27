<?php

use App\Modules\Blog\Models\Post;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('blog html sanitization strips script tags and onerror handlers while preserving safe formatting', function () {
    $user = User::factory()->create(['username' => 'sanitizer']);
    $this->actingAs($user);

    $dirty = '<p><strong>Chữ đậm</strong> <span style="color:#ff0000">Đỏ</span></p>'
        .'<script>alert("xss")</script>'
        .'<img src="https://example.com/pic.jpg" alt="anh" onerror="alert(1)">'
        .'<a href="https://example.com">link</a>';

    $this->post('/blog', [
        'title' => 'Kiểm tra XSS',
        'content_html' => $dirty,
        'visibility' => Post::VISIBILITY_PUBLIC,
        'allow_comments' => '1',
    ])->assertRedirect();

    $post = Post::query()->firstOrFail();
    expect($post->content_html)->not->toContain('<script');
    expect($post->content_html)->not->toContain('onerror');
    expect($post->content_html)->toContain('<strong>Chữ đậm</strong>');
    expect($post->content_html)->toContain('https://example.com/pic.jpg');
});
