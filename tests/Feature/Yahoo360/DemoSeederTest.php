<?php

use App\Modules\Blog\Models\Post;
use App\Modules\BlogPortal\Models\GuestbookEntry;
use App\Modules\BlogPortal\Models\MediaAsset;
use App\Modules\Home\Models\CommunityPick;
use App\Modules\Home\Services\CommunityService;
use Database\Seeders\CommunityDemoSeeder;
use Database\Seeders\DemoContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('demo seeder builds a decorated blog and can run twice', function () {
    Storage::fake('public');
    $this->seed();
    $counts = [Post::count(), MediaAsset::query()->where('kind', 'photo')->count(), CommunityPick::count(), GuestbookEntry::count()];
    $this->seed(DemoContentSeeder::class);
    $this->seed(CommunityDemoSeeder::class);

    expect([Post::count(), MediaAsset::query()->where('kind', 'photo')->count(), CommunityPick::count(), GuestbookEntry::count()])->toBe($counts)
        ->and(MediaAsset::query()->where('kind', 'photo')->whereHas('blog', fn ($q) => $q->where('slug', 'demo'))->count())->toBe(6);

    // Trang Cộng đồng: đủ chỗ blogger nổi bật, khác người, mỗi người một ảnh đại diện riêng.
    $featured = app(CommunityService::class)->pageData()['featuredBloggers'];
    expect($featured)->toHaveCount(8)
        ->and(array_unique(array_column($featured, 'url')))->toHaveCount(8)
        ->and(array_unique(array_column($featured, 'image')))->toHaveCount(8);
    expect(Post::query()->where('content_html', 'like', '%<img%')->count())->toBeGreaterThan(0);
    $this->get('/demo')->assertOk()->assertSee('Vũng Tàu hai ngày một đêm');
    $this->get('/demo/theme.css')->assertOk()->assertSee('hoa-roi', false)->assertSee('banner-hoa.svg', false);
});
