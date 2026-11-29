<?php

use App\Modules\Blog\Models\Post;
use App\Modules\Blog\Services\HtmlSanitizer;
use App\Modules\Blog\Services\PostServiceInterface;
use App\Modules\Blog\Services\VideoEmbed;
use App\Modules\BlogPortal\Models\MediaAsset;
use App\Modules\BlogPortal\Services\BlogPortalService;
use App\Modules\Friends\Models\Friendship;
use App\Modules\Home\Services\NotificationService;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->me = User::factory()->create(['username' => 'chu_nha']);
    $this->pal = User::factory()->create(['username' => 'ban_be']);
    $this->other = User::factory()->create(['username' => 'nguoi_la']);
    Friendship::query()->create(['requester_id' => $this->pal->id, 'addressee_id' => $this->me->id, 'status' => Friendship::STATUS_ACCEPTED]);
    $this->makePost = fn (User $by, array $data) => app(PostServiceInterface::class)
        ->createPost($by, ['visibility' => 'public', 'content_html' => '<p>x</p>', ...$data]);
});

it('turns only a lone YouTube link into a video frame it builds itself', function () {
    $frame = 'youtube-nocookie.com/embed/dQw4w9WgXcQ';
    foreach (['<p>https://www.youtube.com/watch?v=dQw4w9WgXcQ</p>', '<p><a href="https://youtu.be/dQw4w9WgXcQ">https://youtu.be/dQw4w9WgXcQ</a></p>',
        '<p>chào<br />https://youtube.com/shorts/dQw4w9WgXcQ?si=1</p>'] as $html) {
        expect(VideoEmbed::apply($html))->toContain($frame);
    }
    foreach (['<p>xem https://youtu.be/dQw4w9WgXcQ nhé</p>', '<p>https://evil.test/watch?v=dQw4w9WgXcQ</p>',
        '<p>https://youtu.be/ngan</p>', '<p>https://youtu.be/dQw4w9WgXcQthua</p>'] as $html) {
        expect(VideoEmbed::apply($html))->not->toContain('<iframe');
    }
    $sanitizer = app(HtmlSanitizer::class);
    expect($sanitizer->clean('<iframe src="https://evil.test"></iframe><p>a</p>'))->not->toContain('iframe')
        ->and(VideoEmbed::apply($sanitizer->clean('lời mở<div>https://youtu.be/dQw4w9WgXcQ</div>')))->toContain($frame)
        ->and($sanitizer->excerpt('<p>Nghe nè</p><p>https://youtu.be/dQw4w9WgXcQ</p>'))->toBe('Nghe nè');

    $post = ($this->makePost)($this->me, ['title' => 'Có phim', 'content_html' => '<p>https://youtu.be/dQw4w9WgXcQ</p>']);
    $this->get($post->url())->assertOk()->assertSee($frame, false);
});

it('shows a profile video only for a YouTube link', function () {
    $save = fn (string $url) => $this->actingAs($this->me)->put('/cai-dat', ['display_name' => 'Chủ Nhà', 'theme' => 'classic', 'intro_video' => $url]);
    $save('https://evil.test/x')->assertSessionHasErrors('intro_video');
    $save('https://youtu.be/dQw4w9WgXcQ')->assertSessionHasNoErrors();
    $this->get('/chu_nha/profile')->assertOk()->assertSee('youtube-nocookie.com/embed/dQw4w9WgXcQ', false);
});

it('quotes only public posts of others and keeps the credit honest', function () {
    $source = ($this->makePost)($this->me, ['title' => 'Bài Gốc', 'content_html' => '<p>Câu hay để trích</p>']);
    $secret = ($this->makePost)($this->me, ['title' => 'Chuyện Kín', 'content_html' => '<p>không được lộ</p>', 'visibility' => 'friends']);

    $this->actingAs($this->pal)->get('/viet-bai?trich='.$source->id)->assertOk()->assertSee('Câu hay để trích');
    $this->get('/viet-bai?trich='.$secret->id)->assertOk()->assertDontSee('không được lộ');
    $store = fn (int $id, string $title) => $this->post('/blog', ['title' => $title, 'content_html' => '<p>cảm nghĩ</p>', 'editor_mode' => 'html', 'visibility' => 'public', 'quoted_post_id' => $id]);
    $store($source->id, 'Trích Hay')->assertRedirect();
    $store($secret->id, 'Trích Lậu')->assertRedirect();
    $quote = Post::query()->where('title', 'Trích Hay')->first();
    expect($quote->quoted_post_id)->toBe($source->id)
        ->and(Post::query()->where('title', 'Trích Lậu')->value('quoted_post_id'))->toBeNull()
        ->and(array_column(app(NotificationService::class)->recent($this->me, 10, true), 'action'))->toContain('trích dẫn bài của bạn');

    $this->get($quote->url())->assertOk()->assertSee('Bài Gốc');
    $source->update(['visibility' => 'private']);
    $this->getJson($quote->url())->assertOk()->assertJsonPath('data.quoted.title', '');
});

it('applies album permission to the album, the photo page, the blog module and community search', function () {
    Storage::fake('public');
    $this->actingAs($this->me)->post('/cai-dat-blog/album', ['photos' => [UploadedFile::fake()->image('a.jpg')], 'album' => 'Gia đình tôi', 'caption' => 'Ảnh kín'])->assertRedirect();
    $photo = MediaAsset::query()->where('caption', 'Ảnh kín')->first();
    $page = "/chu_nha/album/{$photo->id}";
    $seen = fn () => count($this->getJson('/chu_nha/album')->json('data.photos'));
    $search = fn () => count($this->getJson('/cong-dong?type=image&q='.rawurlencode('kín'))->json('data.results'));

    $this->actingAs($this->other)->get($page)->assertOk();
    expect($search())->toBe(1);
    $this->actingAs($this->me)->put('/cai-dat-blog/album-quyen', ['album' => 'Gia đình tôi', 'visibility' => 'friends'])->assertRedirect();
    $this->actingAs($this->other)->get($page)->assertNotFound();
    $this->post($page.'/binh-luan', ['content' => 'lén'])->assertNotFound();
    expect($seen())->toBe(0)->and($search())->toBe(0)
        ->and($this->getJson('/chu_nha')->json('data.photos'))->toBe([]);
    $this->actingAs($this->pal)->get($page)->assertOk();
    expect($seen())->toBe(1);
    $this->actingAs($this->me)->put('/cai-dat-blog/album-quyen', ['album' => 'Gia đình tôi', 'visibility' => 'family']);
    $this->actingAs($this->pal)->get($page)->assertNotFound();
});

it('takes comments on a photo, tells the owner and lets them delete', function () {
    Storage::fake('public');
    $this->actingAs($this->me)->post('/cai-dat-blog/album', ['photos' => [UploadedFile::fake()->image('b.jpg')]]);
    $photo = MediaAsset::query()->where('kind', 'photo')->first();
    $this->actingAs($this->pal)->post("/chu_nha/album/{$photo->id}/binh-luan", ['content' => 'Ảnh đẹp 😍'])->assertRedirect();
    $this->get("/chu_nha/album/{$photo->id}")->assertOk()->assertSee('Ảnh đẹp 😍');
    expect(array_column(app(NotificationService::class)->recent($this->me->fresh()), 'action'))->toContain('bình luận ảnh của bạn');
    $id = $photo->comments()->value('id');
    $this->actingAs($this->other)->delete("/anh-binh-luan/{$id}")->assertForbidden();
    $this->actingAs($this->me)->delete("/anh-binh-luan/{$id}")->assertRedirect();
    expect($photo->comments()->count())->toBe(0);
});

it('counts blog views per day, once per session', function () {
    $portal = app(BlogPortalService::class);
    $stats = fn () => array_column($this->actingAs($this->pal)->getJson('/chu_nha')->assertOk()->json('data.blog.stats'), 'value', 'key');
    expect($stats()['today'])->toBe(1)->and($stats()['today'])->toBe(1);
    $this->travel(1)->days();
    $now = $stats();
    expect($now['today'])->toBe(1)->and($now['yesterday'])->toBe(1)
        ->and($portal->resolveBySlugOrUsername('chu_nha')->pageview_count)->toBe(2);
});
