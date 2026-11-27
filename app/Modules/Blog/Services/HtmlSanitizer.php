<?php

namespace App\Modules\Blog\Services;

class HtmlSanitizer
{
    public function clean(string $html): string
    {
        $cleaned = trim((string) clean($html, 'yahoo360'));

        return $cleaned;
    }

    public function excerpt(string $html, int $limit = 220): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', strip_tags($html)) ?? '');
        if (mb_strlen($text) <= $limit) {
            return $text;
        }

        return mb_substr($text, 0, $limit - 1).'…';
    }
}
