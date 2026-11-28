<?php

namespace App\Modules\BlogPortal\Services;

use Illuminate\Validation\ValidationException;

class AudioProviderService
{
    public function normalizeAndValidate(array $input): array
    {
        $enabled = (bool) ($input['enabled'] ?? false);
        $provider = strtolower(trim((string) ($input['provider'] ?? 'none')));
        $title = trim((string) ($input['title'] ?? ''));
        $artist = trim((string) ($input['artist'] ?? ''));
        $rawUrl = trim((string) ($input['url'] ?? ''));
        $autoplayOptIn = (bool) ($input['autoplay_opt_in'] ?? false);
        $coverUrl = trim((string) ($input['cover_url'] ?? ''));

        if (! $enabled || $provider === '' || $provider === 'none') {
            return [
                'enabled' => false,
                'provider' => 'none',
                'title' => $title,
                'artist' => $artist,
                'source_url' => '',
                'embed_url' => '',
                'cover_url' => $this->sanitizeCoverUrl($coverUrl),
                'autoplay_opt_in' => false,
                'must_be_visible' => false,
                'min_width' => 0,
                'min_height' => 0,
            ];
        }

        if ($rawUrl === '' && $provider !== 'upload') {
            throw ValidationException::withMessages(['music_url' => ['Vui lòng nhập liên kết phát nhạc hợp lệ.']]);
        }

        // Chặn tuyệt đối Flash (.swf)
        if ($rawUrl !== '' && preg_match('/\.swf(?:$|\?|#)/i', $rawUrl)) {
            throw ValidationException::withMessages(['music_url' => ['Không hỗ trợ định dạng Adobe Flash (.swf). Vui lòng dùng HTML5 Audio, Spotify, SoundCloud hoặc YouTube.']]);
        }

        $parsed = match ($provider) {
            'upload' => $this->resolveUploadSource($rawUrl),
            'spotify' => $this->resolveSpotifySource($rawUrl),
            'soundcloud' => $this->resolveSoundCloudSource($rawUrl),
            'youtube' => $this->resolveYouTubeSource($rawUrl),
            default => throw ValidationException::withMessages(['audio_provider' => ['Nguồn phát nhạc không được hỗ trợ.']]),
        };

        return [
            'enabled' => $parsed['source_url'] !== '' || $parsed['embed_url'] !== '',
            'provider' => $provider,
            'title' => $title !== '' ? substr($title, 0, 120) : $parsed['default_title'],
            'artist' => substr($artist, 0, 80),
            'source_url' => $parsed['source_url'],
            'embed_url' => $parsed['embed_url'],
            'cover_url' => $this->sanitizeCoverUrl($coverUrl),
            'autoplay_opt_in' => $autoplayOptIn && $provider === 'upload',
            'must_be_visible' => $parsed['must_be_visible'],
            'min_width' => $parsed['min_width'],
            'min_height' => $parsed['min_height'],
        ];
    }

    /**
     * Khởi tạo cấu hình mặc định sạch cho blog chưa bật nhạc.
     */
    public function emptyConfig(): array
    {
        return [
            'enabled' => false,
            'provider' => 'none',
            'title' => '',
            'artist' => '',
            'source_url' => '',
            'embed_url' => '',
            'cover_url' => '',
            'autoplay_opt_in' => false,
            'must_be_visible' => false,
            'min_width' => 0,
            'min_height' => 0,
        ];
    }

    /**
     * Suy luận adapter từ legacy music_url trong form /cai-dat-blog cũ (tương thích ngược).
     */
    public function inferFromLegacy(string $title, string $url): array
    {
        $url = trim($url);
        if ($url === '') {
            if ($title !== '') {
                return [
                    'enabled' => false,
                    'provider' => 'none',
                    'title' => $title,
                    'artist' => '',
                    'source_url' => '',
                    'embed_url' => '',
                    'cover_url' => '',
                    'autoplay_opt_in' => false,
                    'must_be_visible' => false,
                    'min_width' => 0,
                    'min_height' => 0,
                ];
            }

            return $this->emptyConfig();
        }

        if (str_contains($url, 'open.spotify.com')) {
            return $this->normalizeAndValidate(['enabled' => true, 'provider' => 'spotify', 'title' => $title, 'url' => $url]);
        }
        if (str_contains($url, 'soundcloud.com')) {
            return $this->normalizeAndValidate(['enabled' => true, 'provider' => 'soundcloud', 'title' => $title, 'url' => $url]);
        }
        if (str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be')) {
            return $this->normalizeAndValidate(['enabled' => true, 'provider' => 'youtube', 'title' => $title, 'url' => $url]);
        }

        // Legacy link ngoại tuyến được giữ làm liên kết tham khảo an toàn thay vì embed iframe lạ
        return [
            'enabled' => true,
            'provider' => 'upload',
            'title' => $title ?: 'Nhạc chủ nhà chọn',
            'artist' => '',
            'source_url' => str_starts_with($url, '/storage/') ? $url : '',
            'embed_url' => '',
            'reference_url' => preg_match('/^https?:\/\//i', $url) ? $url : '',
            'cover_url' => '',
            'autoplay_opt_in' => false,
            'must_be_visible' => false,
            'min_width' => 0,
            'min_height' => 56,
        ];
    }

    private function resolveUploadSource(string $url): array
    {
        if ($url !== '' && ! str_starts_with($url, '/storage/')) {
            throw ValidationException::withMessages(['music_url' => ['Tệp nhạc tải lên phải nằm trong kho lưu trữ nội bộ (/storage/...).']]);
        }

        return [
            'default_title' => 'Nhạc nền HTML5 Audio',
            'source_url' => $url,
            'embed_url' => '',
            'must_be_visible' => false,
            'min_width' => 0,
            'min_height' => 56,
        ];
    }

    private function resolveSpotifySource(string $url): array
    {
        if (! preg_match('~^https://open\.spotify\.com/(?:intl-[a-z-]+/)?(track|album|playlist)/([a-zA-Z0-9]+)~i', $url, $m)) {
            throw ValidationException::withMessages(['music_url' => ['Liên kết Spotify không hợp lệ (ví dụ: https://open.spotify.com/track/...).']]);
        }

        $type = strtolower($m[1]);
        $id = $m[2];

        return [
            'default_title' => 'Spotify Embed',
            'source_url' => "https://open.spotify.com/{$type}/{$id}",
            'embed_url' => "https://open.spotify.com/embed/{$type}/{$id}?utm_source=generator",
            'must_be_visible' => true,
            'min_width' => 240,
            'min_height' => $type === 'track' ? 152 : 352,
        ];
    }

    private function resolveSoundCloudSource(string $url): array
    {
        $parsed = parse_url($url);
        $host = strtolower((string) ($parsed['host'] ?? ''));
        $scheme = strtolower((string) ($parsed['scheme'] ?? ''));
        if ($scheme !== 'https' || ! in_array($host, ['soundcloud.com', 'www.soundcloud.com', 'm.soundcloud.com'], true)) {
            throw ValidationException::withMessages(['music_url' => ['Liên kết SoundCloud phải dùng https://soundcloud.com/...']]);
        }

        $isSet = str_contains((string) ($parsed['path'] ?? ''), '/sets/');
        $embedUrl = 'https://w.soundcloud.com/player/?url='.rawurlencode($url)
            .'&color=%235b21b6&auto_play=false&hide_related=true&show_comments=false&show_user=true&show_reposts=false&show_teaser=false';

        return [
            'default_title' => 'SoundCloud Widget',
            'source_url' => $url,
            'embed_url' => $embedUrl,
            'must_be_visible' => true,
            'min_width' => 240,
            'min_height' => $isSet ? 300 : 166,
        ];
    }

    private function resolveYouTubeSource(string $url): array
    {
        $videoId = null;
        $parsed = parse_url($url);
        $host = strtolower((string) ($parsed['host'] ?? ''));
        $scheme = strtolower((string) ($parsed['scheme'] ?? ''));

        if ($scheme !== 'https') {
            throw ValidationException::withMessages(['music_url' => ['Liên kết YouTube phải sử dụng giao thức https://']]);
        }

        if ($host === 'youtu.be') {
            $path = trim((string) ($parsed['path'] ?? ''), '/');
            if (preg_match('/^[a-zA-Z0-9_-]{6,20}$/', $path)) {
                $videoId = $path;
            }
        } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'www.youtube-nocookie.com'], true)) {
            $path = (string) ($parsed['path'] ?? '');
            if (preg_match('~^/embed/([a-zA-Z0-9_-]{6,20})~', $path, $m)) {
                $videoId = $m[1];
            } else {
                parse_str((string) ($parsed['query'] ?? ''), $q);
                if (is_string($q['v'] ?? null) && preg_match('/^[a-zA-Z0-9_-]{6,20}$/', $q['v'])) {
                    $videoId = $q['v'];
                }
            }
        }

        if ($videoId === null) {
            throw ValidationException::withMessages(['music_url' => ['Không trích xuất được ID video YouTube hợp lệ.']]);
        }

        return [
            'default_title' => 'YouTube Music Module',
            'source_url' => "https://www.youtube.com/watch?v={$videoId}",
            'embed_url' => "https://www.youtube-nocookie.com/embed/{$videoId}?enablejsapi=1&rel=0",
            'must_be_visible' => true,
            'min_width' => 220,
            'min_height' => 200,
        ];
    }

    private function sanitizeCoverUrl(string $url): string
    {
        if ($url === '') {
            return '';
        }
        if (str_starts_with($url, '/storage/') || str_starts_with($url, '/static/saola/')) {
            return $url;
        }

        return '';
    }
}
