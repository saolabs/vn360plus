<?php

namespace App\Modules\BlogPortal\Services;

use App\Modules\BlogPortal\Models\Blog;
use Illuminate\Http\Request;

/**
 * Kho giao diện (resources/themes-gallery/*.css) và chế độ xem thử: `?mode=preview&theme=<mã>` dùng mẫu trong kho,
 * `theme=draft` dùng CSS người xem vừa dán (giữ trong session của họ). Xem thử không ghi gì vào blog.
 */
class ThemeGalleryService
{
    public const DRAFT = 'draft';

    public const SESSION_KEY = 'y360_css_draft';

    public function __construct(private CssAstSanitizer $sanitizer) {}

    /** Chuỗi truy vấn bật xem thử một mẫu, dùng cho cả trang blog lẫn theme.css. */
    public static function query(string $theme): string
    {
        return http_build_query(['mode' => 'preview', 'theme' => $theme]);
    }

    /** @return list<array{slug: string, name: string, desc: string, colors: list<string>, css: string}> */
    public function all(): array
    {
        $themes = [];
        foreach (glob(resource_path('themes-gallery/*.css')) ?: [] as $file) {
            $raw = (string) file_get_contents($file);
            preg_match('~^/\*\s*name:\s*(.+?)\s*\n\s*desc:\s*(.+?)\s*\n\s*colors:\s*(.+?)\s*\*/~', $raw, $m);
            $slug = basename($file, '.css');
            $themes[] = [
                'slug' => $slug,
                'name' => $m[1] ?? $slug,
                'desc' => $m[2] ?? '',
                'colors' => array_map('trim', explode(',', $m[3] ?? '#ffffff,#dddddd,#0000bb')),
                'css' => $raw,
            ];
        }

        return $themes;
    }

    /** Mẫu đang được xem thử ở request này; null nếu không có hoặc mã lạ. */
    public function previewing(Request $request): ?array
    {
        $key = $request->query('theme');
        if ($request->query('mode') !== 'preview' || ! is_string($key) || $key === '') {
            return null;
        }
        if ($key === self::DRAFT) {
            $css = $request->hasSession() ? (string) $request->session()->get(self::SESSION_KEY, '') : '';

            return $css === '' ? null : ['slug' => self::DRAFT, 'name' => 'CSS của bạn', 'css' => $css];
        }

        return collect($this->all())->firstWhere('slug', $key);
    }

    /** CSS đã kiểm duyệt và khóa vào đúng blog, kèm cảnh báo của bộ lọc. */
    public function compile(array $preview, Blog $blog): array
    {
        return $this->sanitizer->sanitize($preview['css'], (int) $blog->getKey());
    }
}
