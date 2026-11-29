<?php

namespace App\Modules\Blog\Services;

class HtmlSanitizer
{
    public function clean(string $html): string
    {
        // Trình soạn trên trình duyệt xuống dòng bằng <div>: đổi thành đoạn để các dòng không dính vào nhau.
        $html = preg_replace(['~<div\b[^>]*>~i', '~</div>~i'], ['<p>', '</p>'], $html) ?? $html;
        $cleaned = trim((string) clean($html, 'yahoo360'));

        return $cleaned;
    }

    public function excerpt(string $html, int $limit = 220): string
    {
        // Chen khoảng trắng ở biên thẻ khối để hai đoạn không dính chữ vào nhau.
        $html = preg_replace('#<(/?(?:p|div|h[1-6]|li|ul|ol|blockquote|pre|tr|td|br)\b)#i', ' <$1', $html) ?? $html;
        // Đoạn trích là chữ thuần (view tự thoát khi in): giải mã thực thể để không bị thoát hai lần.
        $plain = VideoEmbed::strip(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $text = trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $plain) ?? '');
        if (mb_strlen($text) <= $limit) {
            return $text;
        }

        return mb_substr($text, 0, $limit - 1).'…';
    }
}
