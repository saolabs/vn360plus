<?php

namespace App\Modules\Blog\Services;

/**
 * Link YouTube đứng một mình trên một dòng thành khung video. Chỉ lấy mã 11 ký tự rồi tự dựng thẻ:
 * người dùng không bao giờ đưa được iframe của họ vào trang.
 */
class VideoEmbed
{
    private const URL = 'https?://(?:www\\.|m\\.)?(?:youtube\\.com/(?:watch\\?(?:[^\\s<"]*?&(?:amp;)?)?v=|shorts/|embed/)|youtu\\.be/)([A-Za-z0-9_-]{11})(?![A-Za-z0-9_-])[^\\s<"]*';

    public static function id(?string $url): string
    {
        return preg_match('~^'.self::URL.'$~', trim((string) $url), $m) ? $m[1] : '';
    }

    /** $html phải là HTML đã lọc. */
    public static function apply(string $html): string
    {
        $space = '(?:\\s|&nbsp;|\\x{00A0})*';

        return preg_replace_callback(
            '~(^|<p\\b[^>]*>|<br\\s*/?>)'.$space.'(?:<a\\b[^>]*>)?'.$space.self::URL.$space.'(?:</a>)?(?='.$space.'(?:$|</p>|<br\\s*/?>))~u',
            fn (array $m) => $m[1].'<span class="y360-video"><iframe src="https://www.youtube-nocookie.com/embed/'.$m[2].'" title="Video YouTube"'
                .' allow="encrypted-media; picture-in-picture; fullscreen" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe></span>',
            $html
        ) ?? $html;
    }

    /** Bỏ địa chỉ video khỏi đoạn trích. */
    public static function strip(string $text): string
    {
        return preg_replace('~'.self::URL.'~', ' ', $text) ?? $text;
    }
}
