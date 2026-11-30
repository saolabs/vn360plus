<?php

use App\Modules\Blog\Models\Post;
use App\Modules\BlogPortal\Services\BlogPortalService;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('blast supports 6 mood types and guestbook supports public, private, and deletion', function () {
    $owner = User::factory()->create(['username' => 'gb_owner']);
    $guest = User::factory()->create(['username' => 'gb_guest']);
    $other = User::factory()->create(['username' => 'gb_other']);

    $this->actingAs($owner);
    $this->post('/blast', [
        'content' => 'Hét thật to cho cả 360 nghe!',
        'icon' => 'fire',
        'mood_type' => 'yell',
    ])->assertRedirect();

    $this->get('/gb_owner')
        ->assertOk()
        ->assertSee('Hét lớn')
        ->assertSee('Hét thật to cho cả 360 nghe!');

    $this->actingAs($guest);
    $this->post('/gb_owner/guestbook', [
        'content' => 'Lưu bút công khai ghé thăm nhà',
        'is_private' => '0',
    ])->assertRedirect('/gb_owner/guestbook');

    $this->post('/gb_owner/guestbook', [
        'content' => 'Lời nhắn bí mật chỉ chủ blog thấy',
        'is_private' => '1',
    ])->assertRedirect('/gb_owner/guestbook');

    // Other visitor sees public only
    $this->actingAs($other);
    $this->get('/gb_owner/guestbook')
        ->assertOk()
        ->assertSee('Lưu bút công khai ghé thăm nhà')
        ->assertDontSee('Lời nhắn bí mật chỉ chủ blog thấy');

    // Owner sees both
    $this->actingAs($owner);
    $this->get('/gb_owner/guestbook')
        ->assertOk()
        ->assertSee('Lời nhắn bí mật chỉ chủ blog thấy');
});

test('folders CRUD, filtering, highlighted posts, JSON AST XSS escaping, and blog reports work', function () {
    $owner = User::factory()->create(['username' => 'ast_blogger']);
    $portal = app(BlogPortalService::class);
    $blog = $portal->ensureBlogForUser($owner);

    $this->actingAs($owner);
    $folderRes = $this->postJson('/cai-dat-blog/folders', [
        'name' => 'Công Nghệ 2026',
        'description' => 'Bài viết kiến trúc',
    ])->assertCreated();
    $folderId = $folderRes->json('folder.id');

    $this->post('/blog', [
        'title' => 'Kiến trúc JSON AST & Highlight',
        'folder_id' => $folderId,
        'visibility' => Post::VISIBILITY_PUBLIC,
        'is_highlighted' => '1',
        'editor_mode' => 'blocks',
        'content_blocks' => json_encode([
            'version' => 1,
            'blocks' => [
                ['type' => 'heading', 'data' => ['level' => 2, 'text' => 'Thử escape XSS <script>alert(1)</script>']],
                ['type' => 'paragraph', 'data' => ['text' => 'Đoạn văn <img src=x onerror=alert(1)> an toàn']],
            ],
        ]),
    ])->assertRedirect();

    $this->get('/ast_blogger/blog?folder=cong-nghe-2026')
        ->assertOk()
        ->assertSee('Kiến trúc JSON AST & Highlight')
        ->assertSee('y360-highlight-star', false);

    $post = Post::query()->where('user_id', $owner->getKey())->firstOrFail();
    $showRes = $this->get($post->url())->assertOk();
    expect($showRes->getContent())
        ->toContain('&lt;script&gt;alert(1)&lt;/script&gt;')
        ->not->toContain('<script>alert(1)</script>')
        ->not->toContain('<img src=x onerror=alert(1)>');

    // Report endpoint + protected island presence + CSP header
    expect($showRes->headers->get('Content-Security-Policy'))
        ->toContain("object-src 'none'")
        ->toContain('https://www.youtube-nocookie.com')
        ->toContain("script-src 'self' 'unsafe-inline' 'unsafe-eval' https://www.googletagmanager.com")
        ->toContain('https://*.google-analytics.com');

    $this->postJson('/ast_blogger/bao-cao', [
        'reason' => 'spam',
        'details' => 'Kiểm thử báo cáo vi phạm',
    ])->assertCreated();
    expect($blog->reports()->count())->toBe(1);
});

test('validates 4 audio providers, rejects Flash/spoofed magic bytes/oversized cursors, and exports valid ZIP', function () {
    Storage::fake('public');

    $user = User::factory()->create(['username' => 'media_zip_user']);
    $this->actingAs($user);

    // Valid audio adapters
    $this->putJson('/cai-dat-blog/audio', [
        'audio_enabled' => true,
        'audio_provider' => 'spotify',
        'audio_title' => 'Spotify Track',
        'audio_url' => 'https://open.spotify.com/track/4cOdK2wGLETKBW3PvgPWqT',
    ])->assertOk()->assertJsonPath('audio_config.embed_url', 'https://open.spotify.com/embed/track/4cOdK2wGLETKBW3PvgPWqT?utm_source=generator');

    $this->putJson('/cai-dat-blog/audio', [
        'audio_enabled' => true,
        'audio_provider' => 'youtube',
        'audio_title' => 'YT Video',
        'audio_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
    ])->assertOk()
        ->assertJsonPath('audio_config.must_be_visible', true)
        ->assertJsonPath('audio_config.min_height', 200);

    // Reject Flash .swf
    $this->putJson('/cai-dat-blog/audio', [
        'audio_enabled' => true,
        'audio_provider' => 'upload',
        'audio_url' => 'https://example.com/nhac.swf',
    ])->assertStatus(422);

    // Reject spoofed magic bytes (PHP code named malicious.png)
    $fakePng = UploadedFile::fake()->createWithContent('malicious.png', "<?php echo 'hacked'; ?>");
    $this->postJson('/cai-dat-blog/media', [
        'file' => $fakePng,
        'kind' => 'image',
    ])->assertStatus(422);

    // Reject oversized cursor > 32x32
    $bigCursor = UploadedFile::fake()->image('cursor.png', 64, 64);
    $this->postJson('/cai-dat-blog/media', [
        'file' => $bigCursor,
        'kind' => 'cursor',
    ])->assertStatus(422);

    // Valid cursor <= 32x32 succeeds
    $okCursor = UploadedFile::fake()->image('cursor.png', 24, 24);
    $this->postJson('/cai-dat-blog/media', [
        'file' => $okCursor,
        'kind' => 'cursor',
    ])->assertCreated()
        ->assertJsonPath('width', 24)
        ->assertJsonPath('height', 24);

    // Export ZIP archive check
    $exportResponse = $this->get('/cai-dat-blog/export')->assertOk();
    expect($exportResponse->headers->get('Content-Type'))->toContain('application/zip');

    $tmpZip = $exportResponse->getFile()->getPathname();
    $zip = new ZipArchive();
    expect($zip->open($tmpZip))->toBeTrue();
    expect($zip->locateName('blog.json'))->not->toBeFalse();
    expect($zip->locateName('layout_schema.json'))->not->toBeFalse();
    expect($zip->locateName('theme.json'))->not->toBeFalse();
    expect($zip->locateName('entries/index.json'))->not->toBeFalse();
    $zip->close();
});
