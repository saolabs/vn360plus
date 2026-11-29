<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Saola\Admin\Settings\SettingsRegistry;
use Saola\Admin\Settings\SettingsStore;

/** Thiết lập không công khai mà website cần ở server (mã nhúng, bảo trì). Phần công khai đã có sẵn ở `$__site`. */
final class SiteSettings
{
    public static function name(): string
    {
        return (string) (viewContextManager()->site()['general']['website_name'] ?? config('app.name'));
    }

    /** Ngày (giờ) theo Thiết lập → Định dạng và phân trang; chưa đặt thì kiểu Việt Nam. Dữ liệu trong DB không đổi múi giờ. */
    public static function date(?CarbonInterface $at, bool $withTime = false): string
    {
        if (! $at) {
            return '';
        }
        $display = self::display();
        $format = ($display['date_format'] ?? 'd/m/Y').($withTime ? ' '.($display['time_format'] ?? 'H:i') : '');

        return $at->copy()->setTimezone($display['timezone'] ?? config('app.timezone'))->format($format);
    }

    public static function itemsPerPage(int $default): int
    {
        return (int) (self::display()['items_per_page'] ?? $default);
    }

    /** Chỉ những ô quản trị đã thật sự lưu (khác mặc định của gói), đọc một lần mỗi request. */
    private static function display(): array
    {
        $memo = request()->attributes;
        if (! $memo->has('site.display')) {
            try {
                $group = app(SettingsRegistry::class)->get('system-display');
                $memo->set('site.display', (array) (app(SettingsStore::class)->read($group)['values'] ?? []));
            } catch (\Throwable) {
                $memo->set('site.display', []);
            }
        }

        return $memo->get('site.display');
    }

    /** Trả mảng rỗng khi bảng chưa có (cài mới, CLI trước migrate): website vẫn phải chạy. */
    public static function values(string $group): array
    {
        try {
            return app(SettingsStore::class)->values(app(SettingsRegistry::class)->get($group));
        } catch (\Throwable) {
            return [];
        }
    }
}
