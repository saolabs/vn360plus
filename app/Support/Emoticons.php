<?php

namespace App\Support;

/**
 * Mã gõ của Yahoo! Messenger (":)", "=))"…) thành ảnh khi hiển thị; dữ liệu lưu vẫn là chữ.
 * Bảng mã dùng chung với thanh chọn ở trình duyệt.
 */
final class Emoticons
{
    private const MANIFEST = 'saola/web/app/services/emoticons.json';

    /** Chữ thường người dùng nhập → HTML đã thoát, kèm ảnh mặt cười. */
    public static function text(?string $raw): string
    {
        $raw = (string) $raw;
        [$pattern, $codes] = self::table();
        $parts = preg_split($pattern, $raw, -1, PREG_SPLIT_DELIM_CAPTURE);
        if ($parts === false) {
            return e($raw);
        }
        $html = '';
        foreach ($parts as $i => $part) {
            // Phần lẻ là chỗ khớp: mã mặt cười, hoặc địa chỉ web (giữ nguyên để ":/" trong đó không bị đổi).
            [$id, $title] = $i % 2 ? ($codes[$part] ?? [null, null]) : [null, null];
            $html .= $id === null ? e($part)
                : '<img class="y360-smiley" src="/static/saola/emoticons/'.$id.'.gif" alt="'.e($part).'" title="'.e($title.' '.$part).'">';
        }

        return $html;
    }

    /** $html phải là HTML đã lọc; chỉ đổi mã nằm trong phần chữ, không đụng vào thẻ. */
    public static function html(string $html): string
    {
        [$pattern] = self::table();
        $parts = preg_split('~(<[^>]*>)~', $html, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$html];
        foreach ($parts as $i => $part) {
            if ($i % 2 === 0 && $part !== '') {
                $plain = html_entity_decode($part, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                if (preg_match($pattern, $plain)) {
                    $parts[$i] = self::text($plain);
                }
            }
        }

        return implode('', $parts);
    }

    /** @return array{0: string, 1: array<string, array{0: int, 1: string}>} */
    private static function table(): array
    {
        static $table = null;
        if ($table !== null) {
            return $table;
        }
        $codes = [];
        foreach (json_decode((string) file_get_contents(resource_path(self::MANIFEST)), true) ?: [] as $face) {
            foreach ($face['codes'] as $code) {
                $codes[$code] ??= [(int) $face['id'], (string) $face['title']];
            }
        }
        // Mã dài đứng trước (":))" thắng ":)"). Mã bắt đầu hay kết thúc bằng chữ số, chữ cái phải tách khỏi từ bên cạnh.
        $ordered = array_keys($codes);
        usort($ordered, fn (string $a, string $b) => strlen($b) <=> strlen($a));
        $alternatives = array_map(function (string $code): string {
            $before = preg_match('~^[A-Za-z0-9]~', $code) ? '(?<![\p{L}\p{N}])' : (preg_match('~[A-Za-z0-9]$~', $code) ? '(?<!\p{N})' : '');
            $after = preg_match('~[A-Za-z0-9]$~', $code) ? '(?![\p{L}\p{N}])' : '';

            return $before.preg_quote($code, '~').$after;
        }, $ordered);

        return $table = ['~((?:https?://|www\.)\S+|'.implode('|', $alternatives).')~u', $codes];
    }
}
