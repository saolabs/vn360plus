<?php

namespace App\Support;

/**
 * Âm thanh vui (audible) gửi trong chat. Tệp chỉ có một bản ở public/static/saola/sounds/{id}.mp3; tin nhắn chỉ lưu mã.
 * Thêm âm thanh = thêm tệp mp3 và một dòng trong bảng mã (dùng chung với trình duyệt).
 */
final class Audibles
{
    private const MANIFEST = 'saola/web/app/services/audibles.json';

    /** @return array<string, string> mã => tên hiển thị */
    public static function all(): array
    {
        static $all = null;

        return $all ??= array_column(json_decode((string) file_get_contents(resource_path(self::MANIFEST)), true, 8, JSON_THROW_ON_ERROR), 'name', 'id');
    }

    /** @return array{id: string, name: string, url: string} */
    public static function find(string $id): array
    {
        // Mã đã gỡ khỏi bảng vẫn hiện được trong lịch sử.
        return ['id' => $id, 'name' => self::all()[$id] ?? $id, 'url' => url('/static/saola/sounds/'.rawurlencode($id).'.mp3')];
    }
}
