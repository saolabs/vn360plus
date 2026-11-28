<?php

use App\Modules\BlogPortal\Services\BlogPortalService;
use App\Modules\BlogPortal\Services\LayoutSchemaService;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('supports all 5 portal presets and converts between 3-col and 2-col without losing modules', function () {
    $service = app(LayoutSchemaService::class);
    $defs = $service->defaultModulesDefinition();
    $allKeys = array_column($defs, 'module_key');
    $schema = $service->defaultSchema('3col_narrow_wide_narrow', $allKeys);

    foreach (['2col_narrow_wide', '2col_wide_narrow', '3col_narrow_narrow_wide', '3col_wide_narrow_narrow', '3col_narrow_wide_narrow'] as $preset) {
        $switched = $service->switchPreset($schema, $preset, $allKeys);
        expect($switched['preset'])->toBe($preset);

        $flattened = array_merge(
            $switched['zones']['top'],
            $switched['zones']['col_left'],
            $switched['zones']['col_main'],
            $switched['zones']['col_right'],
            $switched['zones']['bottom']
        );
        sort($flattened);
        $expected = $allKeys;
        sort($expected);
        expect($flattened)->toBe($expected);
        $schema = $switched;
    }
});

test('portal layout save, undo, cache invalidation, hide_title, and custom slug work end-to-end', function () {
    $user = User::factory()->create(['username' => 'portal_owner', 'blog_layout' => 'three-column']);
    $portal = app(BlogPortalService::class);
    $blog = $portal->ensureBlogForUser($user);
    $initialVersion = $portal->cacheVersion($blog);

    $this->actingAs($user);

    // Save layout reordering + hide_title + preset switch
    $this->putJson('/cai-dat-blog/layout', [
        'layout_preset' => '2col_wide_narrow',
        'zones' => [
            'top' => ['mod_banner_top'],
            'col_left' => [],
            'col_main' => ['mod_entries', 'mod_blast'],
            'col_right' => ['mod_profile', 'mod_counter'],
            'bottom' => ['mod_banner_bottom'],
        ],
        'modules' => [
            'mod_counter' => ['hide_title' => true, 'is_visible' => true],
        ],
    ])->assertOk()->assertJsonPath('layout_preset', '2col_wide_narrow');

    $blog->refresh();
    expect($blog->layout_preset)->toBe('2col_wide_narrow');
    expect($portal->cacheVersion($blog))->toBeGreaterThan($initialVersion);

    $this->get('/u/portal_owner')
        ->assertOk()
        ->assertSee('y360-preset-2col_wide_narrow')
        ->assertSee('data-hide-title="1"', false);

    // Undo layout restores previous preset
    $this->postJson('/cai-dat-blog/layout/undo')->assertOk()->assertJsonPath('ok', true);
    expect($blog->fresh()->layout_preset)->toBe('3col_narrow_wide_narrow');

    // Custom blog URL slug
    $this->put('/cai-dat-blog', [
        'blog_slug' => 'goc-nho-cua-to',
        'blog_title' => 'Góc Nhỏ Mới',
        'theme' => 'classic',
        'blog_layout' => 'three-column',
        'blog_font' => 'tahoma',
        'blog_bg_pattern' => 'none',
        'posts_per_page' => 10,
        'default_visibility' => 'public',
    ])->assertRedirect('/cai-dat-blog');

    $this->get('/u/goc-nho-cua-to')
        ->assertOk()
        ->assertSee('Góc Nhỏ Mới');
});

test('custom modules allow up to 10 blocks per blog and enforce cap cleanly', function () {
    $user = User::factory()->create(['username' => 'mod_cap_user']);
    $this->actingAs($user);

    for ($i = 1; $i <= 10; $i++) {
        $this->postJson('/cai-dat-blog/modules', [
            'title' => "Khối tự thiết kế #{$i}",
            'content_text' => "Nội dung {$i}",
            'hide_title' => $i === 1,
            'zone' => 'col_right',
        ])->assertCreated();
    }

    // 11th must be rejected with 422 validation error
    $this->postJson('/cai-dat-blog/modules', [
        'title' => 'Khối vượt hạn mức',
        'content_text' => 'Fail',
    ])->assertStatus(422);

    // Deleting 1 frees slot
    $this->deleteJson('/cai-dat-blog/modules/custom_1')->assertOk();

    $this->postJson('/cai-dat-blog/modules', [
        'title' => 'Khối thay thế hợp lệ',
        'content_text' => 'OK',
    ])->assertCreated();
});
