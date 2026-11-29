<?php

use App\Modules\BlogPortal\Services\BlogPortalService;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create(['username' => 'chu_nha']);
    $this->portal = app(BlogPortalService::class);
    $this->blog = $this->portal->ensureBlogForUser($this->user);
    $this->actingAs($this->user);
    $this->module = fn (string $key) => $this->blog->modules()->where('module_key', $key)->first();
});

test('saving profile or blog info keeps modules, layout and custom boxes', function () {
    $this->post('/cai-dat-blog/modules', ['title' => 'Hộp riêng', 'content_text' => 'xin chào', 'zone' => 'col_left', 'return' => 'blog'])
        ->assertRedirect('/chu_nha?edit_layout=1');
    $this->put('/cai-dat-blog/layout', ['layout_preset' => '3col_narrow_narrow_wide', 'modules' => ['mod_friends' => ['is_visible' => false]]]);

    $this->put('/cai-dat', ['display_name' => 'Chủ Nhà', 'theme' => 'classic'])->assertSessionHasNoErrors();
    $this->put('/cai-dat-blog', [
        'blog_title' => 'Tên mới', 'theme' => 'classic', 'blog_font' => 'tahoma', 'blog_bg_pattern' => 'none',
        'posts_per_page' => 10, 'default_visibility' => 'public',
    ])->assertSessionHasNoErrors();

    $custom = ($this->module)('custom_1');
    expect($this->blog->fresh()->layout_preset)->toBe('3col_narrow_narrow_wide')
        ->and(($this->module)('mod_friends')->is_visible)->toBeFalse()
        ->and($custom->is_visible)->toBeTrue()
        ->and($custom->config['rendered_html'])->toContain('xin chào')
        ->and($this->blog->fresh()->title)->toBe('Tên mới');
});

test('studio checkboxes can be unchecked and custom module deleted from the blog page', function () {
    $this->put('/cai-dat-blog/modules/mod_tags', ['title' => 'Thẻ', 'is_visible' => '0', 'hide_title' => '0']);
    expect(($this->module)('mod_tags')->is_visible)->toBeFalse();

    $this->post('/cai-dat-blog/modules', ['title' => 'Tạm', 'content_text' => 'x']);
    $this->delete('/cai-dat-blog/modules/custom_1', ['return' => 'blog'])->assertRedirect('/chu_nha?edit_layout=1');
    expect(($this->module)('custom_1'))->toBeNull()
        ->and(json_encode($this->blog->fresh()->layout_schema))->not->toContain('custom_1');
});

test('picking another preset applies its colors and user css is published', function () {
    $form = ['base_preset_id' => 'hong', 'blog_title_color' => null, 'module_title_color' => '#ffffff', 'blog_link_color' => '#0000bb'];
    $this->put('/cai-dat-blog/theme', $form)->assertSessionHasNoErrors();
    expect($this->blog->fresh()->activeTheme->design_tokens['blog_link_color'])->toBe(config('yahoo360.themes.hong.tokens.blog_link_color'));

    // Giữ nguyên theme thì màu tự chỉnh được áp dụng
    $this->put('/cai-dat-blog/theme', [...$form, 'blog_link_color' => '#123456']);
    expect($this->blog->fresh()->activeTheme->design_tokens['blog_link_color'])->toBe('#123456');

    $this->put('/cai-dat-blog/theme', ['base_preset_id' => 'hong', 'raw_custom_css' => '.ycntmod { border-color: #abcdef; }']);
    $this->get('/chu_nha/theme.css')->assertOk()->assertSee('#abcdef', false);
});
