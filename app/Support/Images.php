<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Chỗ duy nhất quy định và lưu ảnh thành viên tải lên: giới hạn chung, thu nhỏ và nén sang WebP.
 * Trình duyệt thu nhỏ trước khi gửi (services/ImageShrink.ts); máy chủ vẫn luôn làm lại vì không tin phía gửi.
 */
final class Images
{
    /** Một ảnh tối đa 5 MB khi tới máy chủ. */
    public const MAX_KB = 5120;

    /** Ảnh động không nén lại được (GD làm mất chuyển động) nên giữ nguyên, chỉ nhận tệp nhỏ. */
    public const MAX_ANIMATED_KB = 2048;

    /** Chặn ảnh giải nén ra quá lớn: 24 triệu điểm ảnh ≈ 96 MB bộ nhớ. */
    public const MAX_PIXELS = 24_000_000;

    /** Cạnh dài nhất sau khi lưu. */
    public const SIDE = 1920;

    public const AVATAR_SIDE = 512;

    private const QUALITY = 82;

    private const EXTENSIONS = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];

    /** @return list<string> luật kiểm tra dùng cho mọi ô tải ảnh */
    public static function rules(): array
    {
        return ['file', 'mimetypes:'.implode(',', array_keys(self::EXTENSIONS)), 'max:'.self::MAX_KB];
    }

    /**
     * @return array{path: string, mime: string, size: int, width: int, height: int, sha256: string}
     */
    public static function store(UploadedFile $file, string $dir, int $side = self::SIDE, string $field = 'file', string $disk = 'public'): array
    {
        $raw = (string) @file_get_contents((string) $file->getRealPath());
        $info = @getimagesizefromstring($raw);
        $mime = (string) ($info['mime'] ?? '');
        if (! $info || ! isset(self::EXTENSIONS[$mime]) || $info[0] < 1 || $info[1] < 1) {
            self::fail($field, 'Tệp ảnh không hợp lệ (chỉ hỗ trợ PNG, JPEG, GIF, WebP).');
        }
        if (strlen($raw) > self::MAX_KB * 1024) {
            self::fail($field, 'Ảnh tối đa '.(self::MAX_KB / 1024).' MB.');
        }
        [$width, $height] = $info;
        if ($width * $height > self::MAX_PIXELS) {
            self::fail($field, 'Ảnh quá lớn, tối đa '.(self::MAX_PIXELS / 1_000_000).' triệu điểm ảnh.');
        }

        if (self::animated($raw, $mime)) {
            if (strlen($raw) > self::MAX_ANIMATED_KB * 1024) {
                self::fail($field, 'Ảnh động tối đa '.(self::MAX_ANIMATED_KB / 1024).' MB.');
            }
        } elseif ($mime !== 'image/gif' && function_exists('imagewebp')) {
            [$raw, $mime, $width, $height] = self::toWebp($raw, $mime, $width, $height, $side, $field);
        }

        $path = $dir.'/'.Str::random(24).'.'.self::EXTENSIONS[$mime];
        Storage::disk($disk)->put($path, $raw) ?: self::fail($field, 'Không lưu được ảnh, thử lại nhé.');

        return ['path' => $path, 'mime' => $mime, 'size' => strlen($raw), 'width' => $width, 'height' => $height, 'sha256' => hash('sha256', $raw)];
    }

    /** @return array{0: string, 1: string, 2: int, 3: int} */
    private static function toWebp(string $raw, string $mime, int $width, int $height, int $side, string $field): array
    {
        $memory = ini_get('memory_limit');
        if (ini_parse_quantity($memory) > 0 && ini_parse_quantity($memory) < 256 * 1024 * 1024) {
            ini_set('memory_limit', '256M');
        }
        try {
            $source = @imagecreatefromstring($raw) ?: self::fail($field, 'Không đọc được nội dung ảnh.');
            $scale = min(1, $side / max($width, $height));
            $w = max(1, (int) round($width * $scale));
            $h = max(1, (int) round($height * $scale));
            // Vẽ lên nền trong suốt cỡ mới: giữ kênh trong suốt và đổi cả ảnh bảng màu sang màu đầy đủ.
            $image = imagecreatetruecolor($w, $h);
            imagealphablending($image, false);
            imagesavealpha($image, true);
            imagecopyresampled($image, $source, 0, 0, 0, 0, $w, $h, $width, $height);
            unset($source);

            $orientation = self::orientation($raw, $mime);
            if (in_array($orientation, [2, 4, 5, 7], true)) {
                imageflip($image, $orientation === 4 ? IMG_FLIP_VERTICAL : IMG_FLIP_HORIZONTAL);
            }
            $angle = [3 => 180, 5 => 90, 6 => 270, 7 => 270, 8 => 90][$orientation] ?? 0;
            if ($angle) {
                $image = imagerotate($image, $angle, 0);
                imagesavealpha($image, true);
            }

            ob_start();
            $ok = imagewebp($image, null, self::QUALITY);
            $webp = (string) ob_get_clean();
            // Ảnh vốn đã nhỏ gọn (biểu tượng, ảnh ít màu, WebP) thì giữ bản gốc. Ảnh JPEG luôn nén lại để bỏ thông tin vị trí.
            if (! $ok || $webp === '' || ($mime !== 'image/jpeg' && $scale === 1 && strlen($webp) >= strlen($raw))) {
                return [$raw, $mime, $width, $height];
            }

            return [$webp, 'image/webp', imagesx($image), imagesy($image)];
        } finally {
            unset($source, $image);
            ini_set('memory_limit', $memory);
        }
    }

    private static function animated(string $raw, string $mime): bool
    {
        return match ($mime) {
            'image/gif' => true, // ponytail: GIF tĩnh cũng giữ nguyên, muốn nén thì đếm khung hình
            'image/webp' => substr($raw, 12, 4) === 'VP8X' && (ord($raw[20] ?? "\0") & 2) !== 0,
            'image/png' => str_contains((string) strstr($raw, 'IDAT', true), 'acTL'),
            default => false,
        };
    }

    /** Điện thoại ghi chiều ảnh trong EXIF; nén lại làm mất EXIF nên phải xoay thật. */
    private static function orientation(string $raw, string $mime): int
    {
        if ($mime !== 'image/jpeg' || ! function_exists('exif_read_data')) {
            return 1;
        }
        $stream = fopen('php://memory', 'r+b');
        fwrite($stream, $raw);
        rewind($stream);
        $exif = @exif_read_data($stream);
        fclose($stream);

        return (int) ($exif['Orientation'] ?? 1);
    }

    private static function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => [$message]]);
    }
}
