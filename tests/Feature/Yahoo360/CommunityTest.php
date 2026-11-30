<?php

use App\Modules\Blog\Models\Post;
use App\Modules\Blog\Services\PostServiceInterface;
use App\Modules\Home\Models\CommunityPick;
use App\Modules\Home\Services\CommunityService;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->author = User::factory()->create(['username' => 'tac_gia', 'display_name' => 'Tác Giả']);
    $make = fn (string $title, array $extra = []) => app(PostServiceInterface::class)->createPost($this->author, [
        'title' => $title, 'content_html' => '<p>noi dung</p>', 'visibility' => Post::VISIBILITY_PUBLIC, 'tags' => 'chung', ...$extra,
    ]);
    $make('Bài Mở Cho Mọi Người');
    $make('Bài Kín Đáo', ['visibility' => Post::VISIBILITY_PRIVATE]);
    $make('Bài Cho Bạn', ['visibility' => Post::VISIBILITY_FRIENDS]);
    $make('Bài Tương Lai', ['published_at' => now()->addDay()->toDateTimeString()]);
});

test('community page only ever shows public published posts, even to their author', function () {
    foreach ([null, $this->author] as $viewer) {
        if ($viewer) {
            $this->actingAs($viewer);
        }
        $this->get('/cong-dong')->assertOk()->assertSee('Bài Mở Cho Mọi Người')
            ->assertDontSee('Bài Kín Đáo')->assertDontSee('Bài Cho Bạn')->assertDontSee('Bài Tương Lai');
        $this->get('/cong-dong?q=Bài&type=post')->assertOk()->assertDontSee('Bài Kín Đáo')->assertDontSee('Bài Tương Lai');
    }
});

test('search covers blogs and nicknames and treats wildcards literally', function () {
    $service = app(CommunityService::class);
    $this->get('/tac_gia'); // tạo blog

    expect($service->search('tac_gia', 'nickname'))->toHaveCount(1)
        ->and($service->search('tac_gia', 'blog'))->toHaveCount(1)
        ->and($service->search('%', 'nickname'))->toBe([])
        ->and($service->search('%', 'post'))->toBe([])
        ->and($service->search('TÁC GIẢ', 'nickname'))->toHaveCount(1);
    $this->get('/cong-dong?q=tac&type=khong-co')->assertOk();
});

test('editor commands pick featured bloggers and post notices', function () {
    $quiet = User::factory()->create(['username' => 'lang_le', 'display_name' => 'Người Lặng Lẽ']);

    $this->artisan('y360:featured', ['username' => 'lang_le'])->assertSuccessful();
    $this->artisan('y360:notice', ['title' => 'Họp mặt blogger', '--url' => '/cong-dong'])->assertSuccessful();
    $this->artisan('y360:notice', ['title' => 'Xấu', '--url' => 'javascript:alert(1)'])->assertFailed();
    $this->get('/cong-dong')->assertOk()->assertSee('Họp mặt blogger')->assertSee('Người Lặng Lẽ')->assertDontSee('javascript:alert');

    $this->artisan('y360:featured', ['username' => 'lang_le', 'state' => 'off'])->assertSuccessful();
    expect(CommunityPick::query()->where('user_id', $quiet->id)->exists())->toBeFalse();
});

// Router phía client chọn view theo URL: "/" phải dùng cùng một view cho khách lẫn người đã đăng nhập.
it('renders the same view on / for guests and members', function () {
    $component = '"component":"web.themes.default.views.modules.home.community"';

    $this->get('/')->assertOk()->assertSee($component, false)->assertSee('y360-linkhub', false)->assertSee('Blog mỗi ngày')->assertSee('y360-homesearch', false)->assertDontSee('y360-subtabs', false);
    $this->get('/cong-dong')->assertSee('y360-subtabs', false)->assertDontSee('y360-linkhub', false);
    $this->actingAs(\App\Modules\User\Models\User::factory()->create())
        ->get('/')->assertOk()->assertSee($component, false)->assertSee('action="/blast"', false);
});

it('features only bloggers who meet every criterion, plus the editor picks', function () {
    Post::query()->forceDelete();
    $readers = User::factory()->count(3)->create();
    $comments = app(\App\Modules\Comments\Services\CommentServiceInterface::class);
    $blogger = function (string $name, int $postCount, int $views, int $commenters, bool $profile = true) use ($readers, $comments) {
        $user = User::factory()->create(['username' => $name, 'tagline' => $profile ? 'Xin chào' : null, 'avatar_path' => $profile ? 'a.png' : null]);
        for ($i = 0; $i < $postCount; $i++) {
            $post = app(PostServiceInterface::class)->createPost($user, ['title' => "{$name} {$i}", 'content_html' => '<p>x</p>', 'visibility' => Post::VISIBILITY_PUBLIC]);
            $post->forceFill(['view_count' => $views])->save();
            if ($i === 0) {
                $readers->take($commenters)->each(fn ($r) => $comments->addComment($post, $r, 'hay'));
                $comments->addComment($post, $user, 'tác giả không tính');
            }
        }

        return $user;
    };
    $blogger('du_chuan', 2, 60, 3);
    $blogger('mot_bai', 1, 100, 3);
    $blogger('it_binh_luan', 2, 60, 2);
    $blogger('it_xem', 2, 10, 3);
    $blogger('thieu_ho_so', 2, 60, 3, false);
    $featured = fn () => array_column(app(CommunityService::class)->pageData()['featuredBloggers'], 'url');

    expect($featured())->toBe(['/du_chuan']);
    $this->artisan('y360:featured', ['username' => 'it_xem'])->assertSuccessful();
    expect($featured())->toBe(['/it_xem', '/du_chuan']);

    // Tác giả tự xem bài không làm tăng lượt xem.
    $author = User::query()->where('username', 'du_chuan')->first();
    $post = Post::query()->where('user_id', $author->id)->first();
    $this->actingAs($author)->get($post->url())->assertOk();
    expect($post->fresh()->view_count)->toBe(60);
});

it('never lets the browser keep page JSON to show as a page on Back', function () {
    $response = $this->getJson('/cong-dong', ['X-Sao-Response' => 'json'])->assertOk();
    expect($response->headers->get('Cache-Control'))->toContain('no-store')
        ->and(implode(',', $response->baseResponse->getVary()))->toContain('X-Sao-Response');
});

// Compiler .sao dịch { a, b } thành mảng trong @extends/@include: layout không nhận dữ liệu, giữ màu của blog trước.
it('passes layout data with explicit keys in every view', function () {
    foreach (\Illuminate\Support\Facades\File::allFiles(resource_path('saola/web')) as $file) {
        if (str_ends_with($file->getFilename(), '.sao')) {
            expect(preg_match('/@(extends|include)\([^\n]*\{\s*(?:[^{}\n]*,\s*)?[A-Za-z_]\w*\s*[,}]/', $file->getContents()))->toBe(0, $file->getRelativePathname());
        }
    }
});

it('uses the two original-style default avatars where Yahoo used them', function () {
    $user = User::factory()->create(['avatar_path' => null]);
    expect($user->avatarUrl())->toEndWith('/default-avatar.svg')->and($user->smallAvatarUrl())->toEndWith('/default-avatar-small.svg');
    $user->avatar_path = 'y360/a.png';
    expect($user->smallAvatarUrl())->toBe($user->avatarUrl());
    foreach (['default-avatar.svg', 'default-avatar-small.svg'] as $file) {
        expect(simplexml_load_file(public_path("static/saola/brand/{$file}")))->not->toBeFalse();
    }
});

it('shows members their own numbers, news on their blog and people to meet', function () {
    $me = User::factory()->create(['username' => 'toi']);
    $post = app(PostServiceInterface::class)->createPost($me, ['title' => 'Bài Của Tôi', 'content_html' => '<p>x</p>', 'visibility' => Post::VISIBILITY_PRIVATE]);
    $comments = app(\App\Modules\Comments\Services\CommentServiceInterface::class);
    $comments->addComment($post, $this->author, 'Ghé đọc nè');
    $comments->addComment($post, $me, 'Tự trả lời');
    $other = app(PostServiceInterface::class)->createPost($this->author, ['title' => 'Bài Khác', 'content_html' => '<p>x</p>', 'visibility' => Post::VISIBILITY_PUBLIC]);
    $comments->addComment($other, $me, 'Không phải blog của tôi');

    $data = app(\App\Modules\Home\Services\DashboardService::class)->forMember($me);
    expect(array_column($data['activity'], 'text'))->toBe(['Ghé đọc nè'])
        ->and(array_column($data['myStats'], 'value', 'key')['posts'])->toBe(1)
        ->and(array_column($data['myPosts'], 'title'))->toBe(['Bài Của Tôi'])
        ->and(array_column($data['latestPosts'], 'title'))->not->toContain('Bài Của Tôi');

    $this->actingAs($me)->get('/')->assertOk()->assertSee('Mới trên blog của bạn')->assertSee('Ghé đọc nè')->assertSee('y360-linkhub', false)->assertSee('href="/tin-nhan"', false);
});
