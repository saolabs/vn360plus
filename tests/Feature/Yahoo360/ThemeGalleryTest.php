<?php

use App\Modules\BlogPortal\Models\Blog;
use App\Modules\BlogPortal\Services\CssAstSanitizer;
use App\Modules\BlogPortal\Services\ThemeGalleryService;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('ships gallery themes that pass the sanitizer without losing anything', function () {
    $themes = app(ThemeGalleryService::class)->all();
    expect(count($themes))->toBeGreaterThanOrEqual(12);
    foreach ($themes as $theme) {
        $result = app(CssAstSanitizer::class)->sanitize($theme['css'], 7);
        expect($result['warnings'])->toBe([], $theme['slug'])->and($result['rule_count'])->toBeGreaterThan(15);
        expect($theme['name'])->not->toBe($theme['slug'])->and($theme['colors'])->toHaveCount(3);
        preg_match_all('~url\("(/static/[^"]+)"\)~', $theme['css'], $m);
        foreach ($m[1] as $path) {
            expect(file_exists(public_path(ltrim($path, '/'))))->toBeTrue($path);
        }
    }
});

it('keeps every example in the guide valid and lists every allowed property', function () {
    $guide = file_get_contents(resource_path('docs/huong-dan-css.md'));
    preg_match_all('/```css\n(.*?)```/s', $guide, $blocks);
    expect(count($blocks[1]))->toBeGreaterThanOrEqual(5);
    foreach ($blocks[1] as $css) {
        expect(app(CssAstSanitizer::class)->sanitize($css, 1)['warnings'])->toBe([], $css);
    }
    $allowed = (new ReflectionClass(CssAstSanitizer::class))->getConstant('ALLOWED_PROPERTIES');
    foreach ($allowed as $property) {
        expect($guide)->toContain("`{$property}`");
    }
    preg_match_all('~`(/static/saola/[^`]+\.svg)`~', $guide, $files);
    foreach ($files[1] as $path) {
        expect(file_exists(public_path(ltrim($path, '/'))))->toBeTrue($path);
    }

    $this->get('/huong-dan-css')->assertOk()->assertSee('Tải tệp .md')->assertSee('<table>', false);
    $download = $this->get('/huong-dan-css/tai-ve')->assertOk();
    expect($download->headers->get('content-disposition'))->toContain('huong-dan-css-blog.md');
});

it('previews a gallery theme or pasted CSS without saving anything', function () {
    $user = User::factory()->create(['username' => 'chu_blog']);
    $other = User::factory()->create(['username' => 'khach_xem']);
    $this->get('/chu_blog'); // tạo blog
    $blog = Blog::query()->where('user_id', $user->id)->firstOrFail();
    $saved = $this->get('/chu_blog/theme.css')->getContent();

    $this->get('/kho-giao-dien')->assertOk()->assertSee('Đêm đầy sao')->assertSee('/chu_blog?mode=preview', false)->assertDontSee('Thử trên blog của tôi</a>', false);
    $this->get('/chu_blog?mode=preview&theme=neon')->assertOk()->assertSee('Đang xem thử:')->assertSee('Neon')->assertSee('theme.css?mode=preview&theme=neon');
    $css = $this->get('/chu_blog/theme.css?mode=preview&theme=neon')->assertOk();
    expect($css->getContent())->toContain('#111821')->toContain("data-blog-id=\"{$blog->id}\"")
        ->and($css->headers->get('cache-control'))->toContain('no-store');
    $this->get('/chu_blog?mode=preview&theme=khong-co')->assertOk()->assertDontSee('Đang xem thử');
    $this->get('/chu_blog?theme=neon')->assertOk()->assertDontSee('Đang xem thử'); // thiếu mode=preview thì xem bình thường

    $this->post('/kho-giao-dien/xem-thu', ['css' => 'a { color: red; }'])->assertRedirect('/dang-nhap');
    $this->actingAs($user)->post('/kho-giao-dien/xem-thu', ['css' => ".ycntmod { background: #123456; position: fixed; }\n@import url(https://evil.test/a.css);"])
        ->assertRedirectContains('/chu_blog?mode=preview&theme=draft');
    $this->get('/chu_blog?mode=preview&theme=draft')->assertOk()->assertSee('Đang xem thử:')->assertSee('CSS của bạn')->assertSee('position');
    $draft = $this->get('/chu_blog/theme.css?mode=preview&theme=draft')->getContent();
    expect($draft)->toContain('#123456')->not->toContain('evil.test')->not->toContain('position: fixed');

    // Người khác không thấy bản nháp, và blog không đổi.
    $this->flushSession();
    $this->actingAs($other)->get('/chu_blog/theme.css?mode=preview&theme=draft')->assertOk()->assertDontSee('#123456');
    expect($this->get('/chu_blog/theme.css')->getContent())->toBe($saved)->and($blog->fresh()->activeTheme?->raw_custom_css)->not->toContain('#123456');
});

it('lets body backgrounds cover the whole page but nothing else outside the blog', function () {
    $css = app(CssAstSanitizer::class)->sanitize('body { background-color: #123456; background-image: url("/static/saola/decor/ngoi-sao.svg"); color: red; padding: 40px; animation: x 2s; } .ycntmod { background: #fff; } body .y360-btn { background: #000; }', 9)['css'];
    $outside = substr($css, 0, strpos($css, '@scope'));
    expect($outside)->toContain('.y360-shell:has(#blog-canvas[data-blog-id="9"]) { background-color: #123456;')->toContain('ngoi-sao.svg')
        ->not->toContain('color: red')->not->toContain('padding')->not->toContain('animation')->not->toContain('#000')->not->toContain('#fff;');
    // Chỉ chọn đúng body mới phủ trang.
    expect(app(CssAstSanitizer::class)->sanitize('.ycntmod { background: #000; }', 9)['css'])->not->toContain('.y360-shell');
});
