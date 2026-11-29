<?php

use App\Modules\BlogPortal\Services\BlogPortalService;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('chủ blog đổi theme và CSS từ hộp thoại, quay về blog; khách không có hộp thoại', function () {
    $user = User::factory()->create(['username' => 'theme_toi', 'theme' => 'classic']);
    app(BlogPortalService::class)->ensureBlogForUser($user);

    $this->actingAs($user)->get('/theme_toi?edit_layout=1')->assertOk()->assertSee('y360-dlg-theme-preset', false)->assertSee('name="raw_custom_css"', false);

    $this->actingAs($user)->put('/cai-dat-blog/theme', ['return' => 'blog', 'base_preset_id' => 'hong', 'apply_preset_tokens' => '1'])->assertRedirect('/theme_toi');
    expect($user->fresh()->theme)->toBe('hong');

    $this->actingAs($user)->put('/cai-dat-blog/theme', ['return' => 'blog', 'base_preset_id' => 'hong', 'blog_link_color' => '#123456', 'raw_custom_css' => '.ycntmod { color: red; }'])->assertRedirect('/theme_toi');
    $theme = $user->fresh()->blog->activeTheme;
    expect($theme->design_tokens['blog_link_color'])->toBe('#123456')->and($theme->raw_custom_css)->toContain('.ycntmod');

    // Nút "Xem trước CSS" gửi cùng biểu mẫu, chỉ đổi phương thức và địa chỉ.
    $this->actingAs($user)->post('/kho-giao-dien/xem-thu', ['raw_custom_css' => '.ycntmod { color: blue; }'])->assertRedirectContains('/theme_toi?mode=preview');

    auth()->logout();
    $this->get('/theme_toi')->assertOk()->assertDontSee('y360-dlg-theme', false);
});
