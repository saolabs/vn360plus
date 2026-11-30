<?php

use App\Modules\Blog\Models\Post;
use App\Modules\BlogPortal\Models\Blog;
use App\Modules\BlogPortal\Models\BlogReport;
use App\Modules\Comments\Models\Comment;
use App\Modules\Home\Models\CommunityPick;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->boss = User::factory()->create(['username' => 'sep']);
    $this->editor = User::factory()->create(['username' => 'bien_tap']);
    $this->member = User::factory()->create(['username' => 'thanh_vien']);
    $this->artisan('y360:role', ['username' => 'sep', 'role' => 'admin'])->assertSuccessful();
    $this->artisan('y360:role', ['username' => 'bien_tap', 'role' => 'editor'])->assertSuccessful();

    $make = fn (string $title, string $visibility) => Post::query()->create([
        'user_id' => $this->member->id, 'title' => $title, 'slug' => Str::slug($title), 'content_html' => '<p>x</p>',
        'excerpt' => 'x', 'visibility' => $visibility, 'published_at' => now()->subHour(),
    ]);
    $this->public = $make('Bài Công Khai', 'public');
    $this->private = $make('Nhật Ký Riêng', 'private');
});

// Một dòng trong danh sách quản trị, kèm revision để gọi thao tác ghi.
function adminRow($test, string $url, int $id): array
{
    return collect($test->getJson($url)->assertOk()->json('data.management.rows'))->first(fn ($r) => (string) $r['id'] === (string) $id) ?? [];
}

it('keeps guests and members out and limits editors to content', function () {
    // Trang gốc và các trang của gói dùng cấu hình login_route riêng, không qua session.auth.
    foreach (['/admin', '/admin/settings/editor', '/admin/posts'] as $url) {
        $this->get($url)->assertRedirect('/dang-nhap');
    }
    $this->actingAs($this->member)->get('/admin/posts')->assertForbidden();

    $this->actingAs($this->editor);
    foreach (['posts', 'comments', 'reports', 'community'] as $screen) {
        $this->get("/admin/{$screen}")->assertOk();
    }
    $this->get('/admin/users')->assertForbidden();

    $this->actingAs($this->boss)->get('/admin/users')->assertOk();
    $this->get('/admin')->assertRedirect('/admin/users');
    $this->artisan('y360:role', ['username' => 'sep', 'role' => 'none'])->assertSuccessful();
    $this->actingAs($this->boss->fresh())->get('/admin/users')->assertForbidden();
});

it('moderates posts and comments without exposing private writing', function () {
    $comment = Comment::query()->create(['post_id' => $this->public->id, 'user_id' => $this->member->id, 'content' => 'Bình luận rác']);
    $this->actingAs($this->editor);
    $this->get('/admin/posts')->assertSee('Bài Công Khai')->assertDontSee('Nhật Ký Riêng');
    $this->postJson("/admin/posts/_api/{$this->private->id}/trash", ['revision' => str_repeat('0', 64)])->assertNotFound();

    foreach (['comments' => $comment, 'posts' => $this->public] as $screen => $record) {
        $row = adminRow($this, "/admin/{$screen}", $record->id);
        $this->postJson("/admin/{$screen}/_api/{$record->id}/trash", ['revision' => $row['revision']])->assertOk();
        expect($record->fresh()->trashed())->toBeTrue();
        $row = adminRow($this, "/admin/{$screen}?status=trash", $record->id);
        $this->postJson("/admin/{$screen}/_api/{$record->id}/restore", ['revision' => $row['revision']])->assertOk();
        expect($record->fresh()->trashed())->toBeFalse();
    }
});

it('lets editors handle reports and the community page', function () {
    $this->get('/thanh_vien'); // tạo blog
    $report = BlogReport::query()->create(['blog_id' => Blog::query()->where('user_id', $this->member->id)->value('id'), 'reason' => 'Spam', 'status' => 'open']);
    $this->actingAs($this->editor);

    $revision = $this->getJson("/admin/reports/{$report->id}/edit")->assertOk()->json('data.management.revision');
    $this->putJson("/admin/reports/_api/{$report->id}", ['revision' => $revision, 'values' => ['status' => 'resolved']])->assertOk();
    expect($report->fresh()->status)->toBe('resolved');
    $this->postJson('/admin/reports/_api', ['requestId' => (string) Str::uuid(), 'values' => ['status' => 'open']])->assertForbidden();

    $create = fn (array $values) => $this->postJson('/admin/community/_api', ['requestId' => (string) Str::uuid(), 'values' => $values]);
    $create(['kind' => 'notice', 'title' => 'Xấu', 'url' => 'javascript:alert(1)'])->assertStatus(422);
    $create(['kind' => 'featured', 'user_id' => ''])->assertStatus(422);
    $create(['kind' => 'notice', 'title' => 'Tin từ biên tập', 'url' => '/cong-dong'])->assertCreated();
    $this->get('/cong-dong')->assertSee('Tin từ biên tập');

    $pick = CommunityPick::query()->where('title', 'Tin từ biên tập')->firstOrFail();
    $row = adminRow($this, '/admin/community', $pick->id);
    $this->postJson("/admin/community/_api/{$pick->id}/trash", ['revision' => $row['revision']])->assertOk();
    // Hỏi JSON: HTML của lượt trước còn nằm trong bộ gom SSR của cùng tiến trình test.
    $this->getJson('/cong-dong')->assertOk()->assertJsonPath('data.notices', []);
});

it('offers the package settings screens to administrators only', function () {
    $groups = ['general', 'company', 'contact', 'branding', 'seo', 'pwa', 'system', 'admin-appearance', 'system-display', 'embed-code', 'mail'];
    $this->actingAs($this->boss);
    foreach ($groups as $group) {
        $this->getJson("/admin/settings/{$group}")->assertOk()->assertJsonPath('canUpdate', true);
    }
    $this->get('/admin/languages')->assertOk();
    $this->get('/admin/media')->assertOk();
    $this->get('/admin/settings?group=mail')->assertOk()->assertSee('id="mail-test-recipient"', false);
    $this->getJson('/admin/settings?group=admin-appearance')->assertOk()
        ->assertJsonPath('data.editor.fields.0.media', true)
        ->assertJsonPath('data.editor.fields.1.media', true)
        ->assertJsonPath('data.editor.fields.2.media', true);

    $this->actingAs($this->editor);
    $this->getJson('/admin/settings/seo')->assertForbidden();
    $this->getJson('/admin/settings/embed-code')->assertForbidden();
    $this->getJson('/admin/settings/mail')->assertForbidden();
    $this->postJson('/admin/settings/mail/test', ['recipient' => 'receiver@example.org'])->assertForbidden();
});

it('applies saved settings to the website', function () {
    $save = function (string $group, array $patch) {
        $revision = $this->actingAs($this->boss)->getJson("/admin/settings/{$group}")->json('data.revision');
        $this->putJson("/admin/settings/{$group}", ['revision' => $revision, 'patch' => $patch])->assertOk();
    };
    $save('general', ['localized' => ['vi' => ['website_name' => 'VN360 Thử', 'copyright' => '<p>Bản quyền thử</p><script>x()</script>']]]);
    $save('branding', ['values' => ['logo_url' => '/static/saola/brand/logo-thu.png', 'favicon_url' => '/static/saola/brand/icon-thu.png']]);
    $save('seo', ['values' => ['indexable' => false], 'localized' => ['vi' => ['meta_keywords' => 'blog, hoài niệm']]]);
    $save('embed-code', ['values' => ['head' => '<meta name="nhung-dau" content="1">', 'top' => '<!--nhung-tren-->', 'bottom' => '<!--nhung-duoi-->']]);
    auth()->logout();

    $this->get('/cong-dong')->assertOk()
        ->assertSee('content="VN360 Thử"', false)->assertSee('logo-thu.png', false)->assertSee('href="/static/saola/brand/icon-thu.png"', false)
        ->assertSee('Bản quyền thử')->assertDontSee('<script>x()', false)
        ->assertSee('blog, hoài niệm')->assertSee('noindex,nofollow', false)
        ->assertSee('nhung-dau', false)->assertSee('<!--nhung-tren-->', false)->assertSee('<!--nhung-duoi-->', false);
    $this->actingAs($this->boss)->get('/admin/posts')->assertDontSee('nhung-dau', false);

    $save('system', ['values' => ['maintenance_mode' => true, 'maintenance_message' => 'Đang nâng cấp']]);
    $this->get('/cong-dong')->assertOk(); // quản trị vẫn vào được
    auth()->logout();
    $this->get('/cong-dong')->assertStatus(503)->assertSee('Đang nâng cấp');
    $this->get('/dang-nhap')->assertOk();
    $this->actingAs($this->member)->getJson('/cong-dong')->assertStatus(503);
});

it('shows company, contact and links, and formats dates the saved way', function () {
    $this->get('/cong-dong')->assertOk()->assertSee(now()->subHour()->format('d/m/Y'))->assertDontSee('Mã số thuế');
    $save = function (string $group, array $patch) {
        $revision = $this->actingAs($this->boss)->getJson("/admin/settings/{$group}")->json('data.revision');
        $this->putJson("/admin/settings/{$group}", ['revision' => $revision, 'patch' => $patch])->assertOk();
    };
    $save('general', ['values' => ['privacy_policy_url' => '/chinh-sach']]);
    $save('company', ['values' => ['tax_code' => '0101234567']]);
    $save('contact', ['values' => ['contact_email' => 'lienhe@vn360.test', 'facebook_url' => 'https://facebook.com/vn360thu']]);
    $save('system-display', ['values' => ['date_format' => 'Y-m-d', 'items_per_page' => 1]]);
    auth()->logout();

    $this->getJson('/cong-dong')->assertOk()->assertJsonPath('data.latestPosts.0.time_label', now()->subHour()->format('Y-m-d'));
    $this->get('/cong-dong')->assertSee('Mã số thuế: 0101234567')->assertSee('mailto:lienhe@vn360.test', false)
        ->assertSee('href="/chinh-sach"', false)->assertSee('facebook.com/vn360thu', false);
    $this->actingAs($this->member)->getJson('/')->assertJsonCount(1, 'data.feedItems');
});
