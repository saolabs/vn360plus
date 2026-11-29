<?php

use App\Modules\Blog\Models\Post;
use App\Modules\Blog\Services\PostServiceInterface;
use App\Modules\BlogPortal\Models\MediaAsset;
use App\Modules\Comments\Services\CommentServiceInterface;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('scheduled post stays hidden from others until its publish time', function () {
    $owner = User::factory()->create(['username' => 'chu_hen']);
    $post = app(PostServiceInterface::class)->createPost($owner, [
        'title' => 'Bài Hẹn Giờ',
        'content_html' => '<p>sau này</p>',
        'visibility' => Post::VISIBILITY_PUBLIC,
        'published_at' => now()->addDay()->format('Y-m-d\TH:i'),
    ]);

    $this->get($post->url())->assertNotFound();
    $this->get('/chu_hen/blog')->assertDontSee('Bài Hẹn Giờ');
    $this->get('/chu_hen/rss')->assertDontSee('Bài Hẹn Giờ');
    $this->actingAs($owner)->get($post->url())->assertOk();

    auth()->logout();
    $this->travel(2)->days();
    $this->get($post->url())->assertOk();
});

test('replies nest one level and ignore parents from other posts', function () {
    $owner = User::factory()->create(['username' => 'chu_cm']);
    $posts = app(PostServiceInterface::class);
    $data = ['content_html' => '<p>x</p>', 'visibility' => Post::VISIBILITY_PUBLIC];
    $a = $posts->createPost($owner, ['title' => 'A', ...$data]);
    $b = $posts->createPost($owner, ['title' => 'B', ...$data]);
    $comments = app(CommentServiceInterface::class);

    $root = $comments->addComment($a, $owner, 'goc-1');
    $comments->addComment($a, $owner, 'goc-2');
    $reply = $comments->addComment($a, $owner, 'tra-loi', $root->id);
    $deeper = $comments->addComment($a, $owner, 'tra-loi-sau', $reply->id);
    $foreign = $comments->addComment($b, $owner, 'khac-bai', $root->id);

    expect($reply->parent_id)->toBe($root->id)
        ->and($deeper->parent_id)->toBe($root->id)
        ->and($foreign->parent_id)->toBeNull();
    $this->get($a->url())->assertOk()->assertSeeInOrder(['goc-1', 'tra-loi', 'tra-loi-sau', 'goc-2']);
});

test('album upload, listing and owner-only delete', function () {
    Storage::fake('public');
    $owner = User::factory()->create(['username' => 'chu_anh']);
    $other = User::factory()->create(['username' => 'nguoi_khac']);
    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

    $this->actingAs($owner)->post('/cai-dat-blog/album', [
        'photos' => [UploadedFile::fake()->createWithContent('a.png', $png)],
        'album' => 'Đà Lạt 2009',
        'caption' => 'Đồi thông',
    ])->assertRedirect('/chu_anh/album');

    $photo = MediaAsset::query()->where('kind', 'photo')->firstOrFail();
    $this->get('/chu_anh/album')->assertOk()->assertSee('Đồi thông')->assertSee('Đà Lạt 2009');
    $this->get('/chu_anh')->assertOk()->assertSee('Hình ảnh trong blog');

    $this->actingAs($other)->delete('/cai-dat-blog/album/'.$photo->id)->assertNotFound();
    $this->actingAs($owner)->delete('/cai-dat-blog/album/'.$photo->id)->assertRedirect();
    Storage::disk('public')->assertMissing($photo->path);

    $this->actingAs($owner)->post('/cai-dat-blog/album', [
        'photos' => [UploadedFile::fake()->createWithContent('x.png', '<?php echo 1;')],
    ])->assertSessionHasErrors();
});
