<?php

namespace App\Modules\BlogPortal\Services;

class LayoutSchemaService
{
    public const PRESET_DEFAULT = '3col_narrow_wide_narrow';

    /**
     * Danh sách module mặc định được khởi tạo cho mỗi Blog 360° Plus mới.
     *
     * @return list<array{module_key: string, module_type: string, title: string, hide_title: bool, is_visible: bool, zone: string, config: array<string, mixed>}>
     */
    public function defaultModulesDefinition(): array
    {
        return [
            ['module_key' => 'mod_banner_top', 'module_type' => 'banner_top', 'title' => 'Ảnh bìa đầu trang', 'hide_title' => true, 'is_visible' => false, 'zone' => 'top', 'config' => []],
            ['module_key' => 'mod_profile', 'module_type' => 'profile', 'title' => 'Hồ sơ 360°', 'hide_title' => true, 'is_visible' => true, 'zone' => 'col_left', 'config' => []],
            ['module_key' => 'mod_latest', 'module_type' => 'latest', 'title' => 'Bài mới nhất', 'hide_title' => false, 'is_visible' => true, 'zone' => 'col_left', 'config' => []],
            ['module_key' => 'mod_folders', 'module_type' => 'folders', 'title' => 'Thư mục riêng', 'hide_title' => false, 'is_visible' => true, 'zone' => 'col_left', 'config' => []],
            ['module_key' => 'mod_calendar', 'module_type' => 'calendar', 'title' => 'Lịch', 'hide_title' => false, 'is_visible' => true, 'zone' => 'col_left', 'config' => []],
            ['module_key' => 'mod_search', 'module_type' => 'search', 'title' => 'Tìm trong Blog', 'hide_title' => false, 'is_visible' => true, 'zone' => 'col_left', 'config' => []],
            ['module_key' => 'mod_counter', 'module_type' => 'counter', 'title' => 'Thống kê', 'hide_title' => false, 'is_visible' => true, 'zone' => 'col_left', 'config' => []],
            ['module_key' => 'mod_about_blog', 'module_type' => 'about_blog', 'title' => 'Blog về tôi', 'hide_title' => false, 'is_visible' => true, 'zone' => 'col_left', 'config' => []],
            ['module_key' => 'mod_tags', 'module_type' => 'tags', 'title' => 'Mây thẻ (Tag Cloud)', 'hide_title' => false, 'is_visible' => true, 'zone' => 'col_left', 'config' => []],
            ['module_key' => 'mod_lists', 'module_type' => 'lists', 'title' => 'Sở thích (Lists)', 'hide_title' => false, 'is_visible' => true, 'zone' => 'col_left', 'config' => []],
            ['module_key' => 'mod_blast', 'module_type' => 'blast', 'title' => 'Blast', 'hide_title' => true, 'is_visible' => true, 'zone' => 'col_main', 'config' => []],
            ['module_key' => 'mod_moods', 'module_type' => 'moods', 'title' => 'Tâm trạng', 'hide_title' => false, 'is_visible' => true, 'zone' => 'col_main', 'config' => []],
            ['module_key' => 'mod_entries', 'module_type' => 'entries', 'title' => 'Bài viết', 'hide_title' => false, 'is_visible' => true, 'zone' => 'col_main', 'config' => []],
            ['module_key' => 'mod_photos', 'module_type' => 'photos', 'title' => 'Hình ảnh trong blog', 'hide_title' => false, 'is_visible' => true, 'zone' => 'col_main', 'config' => []],
            ['module_key' => 'mod_comment_new', 'module_type' => 'recent_comments', 'title' => 'Bình luận mới nhất', 'hide_title' => false, 'is_visible' => true, 'zone' => 'col_right', 'config' => []],
            ['module_key' => 'mod_favorite_blogs', 'module_type' => 'favorite_blogs', 'title' => 'Blog yêu thích', 'hide_title' => false, 'is_visible' => true, 'zone' => 'col_right', 'config' => []],
            ['module_key' => 'mod_friends', 'module_type' => 'friends', 'title' => 'Bạn bè Blog', 'hide_title' => false, 'is_visible' => true, 'zone' => 'col_right', 'config' => []],
            ['module_key' => 'mod_visitors', 'module_type' => 'visitors', 'title' => 'Khách ghé thăm', 'hide_title' => false, 'is_visible' => true, 'zone' => 'col_right', 'config' => []],
            ['module_key' => 'mod_music', 'module_type' => 'music', 'title' => 'Góc Nhạc Nền', 'hide_title' => false, 'is_visible' => true, 'zone' => 'col_right', 'config' => []],
            ['module_key' => 'mod_clock', 'module_type' => 'clock', 'title' => 'Đồng hồ', 'hide_title' => false, 'is_visible' => false, 'zone' => 'col_right', 'config' => []],
            ['module_key' => 'mod_guestbook_recent', 'module_type' => 'guestbook', 'title' => 'Bình luận nhanh', 'hide_title' => false, 'is_visible' => true, 'zone' => 'bottom', 'config' => []],
            ['module_key' => 'mod_banner_bottom', 'module_type' => 'banner_bottom', 'title' => 'Ảnh chân trang', 'hide_title' => true, 'is_visible' => false, 'zone' => 'bottom', 'config' => []],
        ];
    }

    public function resolvePreset(string $preset): string
    {
        $legacyMap = config('yahoo360.blog_layout_map', []);
        if (isset($legacyMap[$preset])) {
            $preset = (string) $legacyMap[$preset];
        }

        $presets = config('yahoo360.portal_layouts', []);

        return isset($presets[$preset]) ? $preset : self::PRESET_DEFAULT;
    }

    /**
     * Ánh xạ ngược 5 preset hiện đại về 3 class legacy (backward compatibility cho view & test cũ).
     */
    public function legacyLayoutKey(string $preset): string
    {
        $resolved = $this->resolvePreset($preset);

        return match ($resolved) {
            '2col_narrow_wide' => 'left-sidebar',
            '2col_wide_narrow' => 'right-sidebar',
            default => 'three-column',
        };
    }

    public function defaultSchema(string $preset = self::PRESET_DEFAULT, ?array $validModuleKeys = null): array
    {
        $preset = $this->resolvePreset($preset);
        $zones = [
            'top' => [],
            'col_left' => [],
            'col_main' => [],
            'col_right' => [],
            'bottom' => [],
        ];

        foreach ($this->defaultModulesDefinition() as $def) {
            $zones[$def['zone']][] = $def['module_key'];
        }

        $schema = [
            'version' => 1,
            'preset' => $preset,
            'columnWidths' => $this->widthsFor($preset),
            'zones' => $zones,
            'mobileOrder' => ['top', 'col_main', 'col_left', 'col_right', 'bottom'],
        ];

        return $this->normalizeSchema(
            $schema,
            $preset,
            $validModuleKeys ?? array_column($this->defaultModulesDefinition(), 'module_key')
        );
    }

    /**
     * Chuyển đổi giữa 5 mẫu bố cục 2–3 cột nhưng bảo toàn 100% module (không thất lạc module khi đổi từ 3 cột <-> 2 cột).
     *
     * @param  list<string>  $validModuleKeys
     */
    public function switchPreset(array $schema, string $newPreset, array $validModuleKeys): array
    {
        $newPreset = $this->resolvePreset($newPreset);

        return $this->normalizeSchema($schema, $newPreset, $validModuleKeys);
    }

    /**
     * Chuẩn hóa zones theo preset: giữ toàn bộ danh sách moduleKey chuẩn (tránh mất module),
     * phân bổ các module từ cột không active vào cột sidebar active nếu đang dùng preset 2 cột.
     *
     * @param  list<string>  $validModuleKeys
     */
    public function normalizeSchema(array $schema, string $preset, array $validModuleKeys): array
    {
        $preset = $this->resolvePreset($preset);
        $presetMeta = config('yahoo360.portal_layouts.'.$preset, []);
        $activeCols = (array) ($presetMeta['columns'] ?? ['col_left', 'col_main', 'col_right']);

        $rawZones = is_array($schema['zones'] ?? null) ? $schema['zones'] : [];
        $allZoneNames = ['top', 'col_left', 'col_main', 'col_right', 'bottom'];
        $zones = [];
        $seen = [];
        $validSet = array_flip($validModuleKeys);

        foreach ($allZoneNames as $zoneName) {
            $items = is_array($rawZones[$zoneName] ?? null) ? $rawZones[$zoneName] : [];
            $clean = [];
            foreach ($items as $key) {
                if (! is_string($key) || ! isset($validSet[$key]) || isset($seen[$key])) {
                    continue;
                }
                $seen[$key] = true;
                $clean[] = $key;
            }
            $zones[$zoneName] = $clean;
        }

        // Default target zones for missing keys
        $defaultZoneMap = [];
        foreach ($this->defaultModulesDefinition() as $def) {
            $defaultZoneMap[$def['module_key']] = $def['zone'];
        }

        foreach ($validModuleKeys as $key) {
            if (! isset($seen[$key])) {
                $targetZone = $defaultZoneMap[$key] ?? 'col_right';
                $zones[$targetZone][] = $key;
                $seen[$key] = true;
            }
        }

        // If 2-column preset, fold modules from hidden sidebar into active sidebar while preserving zones for future 3-col switch
        if (! in_array('col_right', $activeCols, true) && $zones['col_right'] !== []) {
            $zones['col_left'] = array_values(array_merge($zones['col_left'], $zones['col_right']));
            $zones['col_right'] = [];
        }
        if (! in_array('col_left', $activeCols, true) && $zones['col_left'] !== []) {
            $zones['col_right'] = array_values(array_merge($zones['col_right'], $zones['col_left']));
            $zones['col_left'] = [];
        }

        return [
            'version' => 1,
            'preset' => $preset,
            'activeColumns' => array_values($activeCols),
            'columnWidths' => $this->widthsFor($preset),
            'zones' => $zones,
            'mobileOrder' => ['top', 'col_main', 'col_left', 'col_right', 'bottom'],
        ];
    }

    /**
     * @return list<string>
     */
    public function widthsFor(string $preset): array
    {
        $preset = $this->resolvePreset($preset);

        return (array) (config('yahoo360.portal_layouts.'.$preset.'.widths') ?? ['150px', '1fr', '150px']);
    }
}
