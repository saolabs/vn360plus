<?php

namespace App\Providers;

use App\Modules\User\Models\User;
use App\Support\Staff;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Gate;
use Saola\Core\Routing\Permission;
use Saola\Core\System;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Saola\Admin\Settings\SettingsGroup;
use Saola\Admin\Settings\SettingsRegistry;
use Saola\Core\Engines\ViewContextManager;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        require_once app_path('Support/site-helpers.php');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // {username} đứng ngay gốc URL: không được nuốt các đường dẫn hệ thống.
        $reserved = implode('|', array_map(fn (string $name) => preg_quote($name, '#'), config('yahoo360.reserved_usernames', [])));
        \Illuminate\Support\Facades\Route::pattern('username', '(?!(?:'.$reserved.')(?:/|$))[A-Za-z0-9_.\-]+');

        $this->configureDefaults();
        $this->configurePasswordMail();
        $this->configureStaffAccess();
        // Mã nhúng được in nguyên văn ra trang web: chỉ người có quyền thiết lập hệ thống mới sửa được.
        $this->app->afterResolving(SettingsRegistry::class, function (SettingsRegistry $registry): void {
            $field = fn (string $key) => ['labelKey' => 'admin.embed_code.'.$key, 'placeholderKey' => 'admin.embed_code.placeholder', 'type' => 'textarea', 'default' => '', 'maxLength' => 16384];
            $registry->register(new SettingsGroup('embed-code', 'admin.embed_code.title', 'view-system-settings', 'update-system-settings',
                ['head' => $field('head'), 'top' => $field('top'), 'bottom' => $field('bottom')],
                category: 'system', categoryTitleKey: 'admin.settings.categories.system'));
        });

        // Chạy trong booted() chứ không thẳng trong boot(): thứ tự boot phụ
        // thuộc bootstrap/providers.php, đảo một dòng là core merge đè lên khai
        // báo của app mà không lỗi gì. booted() luôn chạy sau MỌI provider.
        $this->app->booted(fn () => $this->configureViews());
    }

    /**
     * View context của ỨNG DỤNG — đè lên mặc định hệ thống của core.
     *
     * Thứ tự ưu tiên, thấp đến cao:
     *
     *   1. core  — ViewContextServiceProvider, base = slug context
     *   2. app   — chỗ này, cấp worker, đè bằng registerContext() (merge theo khoá)
     *   3. theme — ThemeService::apply() mỗi request, đè cao nhất
     *
     * Khai `base` là đủ: sáu thư mục con suy ra theo nó. Muốn tách riêng thì
     * thêm khoá — vd `'components' => '_shared.components'` để dùng chung giữa
     * các bản giao diện; khoá nào không khai vẫn bám theo base.
     */
    public function configureViews(): void
    {
        app(ViewContextManager::class)->registerContext('web', [
            'base' => 'web.themes.default.views',
        ]);

        // The admin package selects its theme base and projects it for each request.
    }

    /** Gate của khu quản trị đọc từ ô quyền saola/permission; không có đường tắt "siêu quản trị". */
    protected function configureStaffAccess(): void
    {
        Gate::define('access-admin', fn (User $user) => $user->hasPermissionTo('admin', [], Permission::ACCESS));

        foreach (Staff::MODULES as $module => $operations) {
            System::addPermission('admin', [$module], ...$operations);
            foreach (Staff::abilities($module) as $ability => $operation) {
                Gate::define($ability, fn (User $user) => $user->hasPermissionTo('admin', [$module], $operation));
            }
        }
    }

    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(app()->isProduction());

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }

    /** Thư đặt lại mật khẩu tiếng Việt. Liên kết dựng từ APP_URL, không theo Host của request. */
    private function configurePasswordMail(): void
    {
        ResetPassword::toMailUsing(fn (User $user, string $token) => (new MailMessage)
            ->subject('Đặt lại mật khẩu '.config('app.name'))
            ->greeting('Chào '.$user->effectiveDisplayName().',')
            ->line('Có yêu cầu đặt lại mật khẩu cho tài khoản '.$user->username.'.')
            ->action('Đặt mật khẩu mới', rtrim((string) config('app.url'), '/').'/dat-lai-mat-khau?'.http_build_query(['token' => $token, 'email' => $user->email]))
            ->line('Liên kết dùng được trong 60 phút. Nếu bạn không yêu cầu, hãy bỏ qua thư này.')
            ->salutation('Thân mến'));
    }
}
