<?php

namespace App\Modules\BlogPortal\Services;

use App\Modules\BlogPortal\Models\Blog;
use App\Modules\BlogPortal\Models\MediaAsset;
use App\Modules\User\Models\User;
use App\Support\Images;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MediaAssetService
{
    private const IMAGE_MIMES = [
        'image/png',
        'image/jpeg',
        'image/gif',
        'image/webp',
    ];

    private const AUDIO_MIMES = [
        'audio/mpeg',
        'audio/mp3',
        'audio/ogg',
        'application/ogg',
        'audio/wav',
        'audio/x-wav',
        'audio/mp4',
        'audio/x-m4a',
    ];

    /**
     * Xác thực tệp bằng magic bytes (chữ ký nhị phân) thay vì phần mở rộng, ghi kích thước ảnh vào media_assets.
     */
    public function storeUploadedMedia(User $user, ?Blog $blog, UploadedFile $file, string $kind = 'image'): MediaAsset
    {
        $realPath = $file->getRealPath();
        if (! $realPath || ! is_readable($realPath)) {
            throw ValidationException::withMessages(['file' => ['Không thể đọc nội dung tệp tải lên.']]);
        }

        $detectedMime = $this->detectMimeByMagicBytes($realPath);
        $width = null;
        $height = null;

        if ($kind === 'audio') {
            if (! in_array($detectedMime, self::AUDIO_MIMES, true)) {
                throw ValidationException::withMessages([
                    'file' => ['Tệp âm thanh không hợp lệ theo chữ ký nhị phân (hỗ trợ MP3, OGG, WAV, M4A).'],
                ]);
            }
            $ext = match ($detectedMime) {
                'audio/ogg', 'application/ogg' => 'ogg',
                'audio/wav', 'audio/x-wav' => 'wav',
                'audio/mp4', 'audio/x-m4a' => 'm4a',
                default => 'mp3',
            };
        } else {
            if (! in_array($detectedMime, self::IMAGE_MIMES, true)) {
                throw ValidationException::withMessages([
                    'file' => ['Tệp ảnh không hợp lệ theo chữ ký nhị phân (chỉ hỗ trợ PNG, JPEG, GIF, WebP).'],
                ]);
            }

            $info = @getimagesize($realPath);
            if (! is_array($info) || ($info[0] ?? 0) <= 0 || ($info[1] ?? 0) <= 0) {
                throw ValidationException::withMessages([
                    'file' => ['Không đọc được kích thước ảnh thực tế (width/height).'],
                ]);
            }

            $width = (int) $info[0];
            $height = (int) $info[1];

            if ($kind === 'cursor' && ($width > 32 || $height > 32)) {
                throw ValidationException::withMessages([
                    'file' => ['Ảnh con trỏ chuột tùy biến không được vượt quá 32×32 pixel.'],
                ]);
            }

            $ext = match ($detectedMime) {
                'image/png' => 'png',
                'image/gif' => 'gif',
                'image/webp' => 'webp',
                default => 'jpg',
            };
        }

        $subDir = 'y360/media/'.$user->getKey();
        // Con trỏ chuột giữ nguyên tệp: trình duyệt không nhận mọi định dạng cho con trỏ.
        if ($kind !== 'audio' && $kind !== 'cursor') {
            $image = Images::store($file, $subDir);

            return $this->record($user, $blog, $file, $kind, $image['path'], $image['mime'], $image['size'], $image['width'], $image['height'], $image['sha256']);
        }
        $filename = Str::random(24).'.'.$ext;
        $storedPath = $file->storeAs($subDir, $filename, 'public');
        $bytes = @file_get_contents($realPath);
        $sha256 = is_string($bytes) ? hash('sha256', $bytes) : null;

        return $this->record($user, $blog, $file, $kind, $storedPath, $detectedMime, (int) ($file->getSize() ?? 0), $width, $height, $sha256);
    }

    private function record(User $user, ?Blog $blog, UploadedFile $file, string $kind, string $path, string $mime, int $size, ?int $width, ?int $height, ?string $sha256): MediaAsset
    {
        /** @var MediaAsset */
        return MediaAsset::query()->create([
            'user_id' => $user->getKey(),
            'blog_id' => $blog?->getKey(),
            'kind' => $kind,
            'disk' => 'public',
            'path' => $path,
            'original_name' => substr((string) $file->getClientOriginalName(), 0, 250),
            'mime_type' => $mime,
            'size_bytes' => $size,
            'width' => $width,
            'height' => $height,
            'sha256' => $sha256,
        ]);
    }

    public function detectMimeByMagicBytes(string $path): string
    {
        $handle = @fopen($path, 'rb');
        if ($handle === false) {
            return 'application/octet-stream';
        }
        $head = (string) fread($handle, 64);
        fclose($handle);

        if (str_starts_with($head, "\x89PNG\r\n\x1a\n")) {
            return 'image/png';
        }
        if (str_starts_with($head, "\xFF\xD8\xFF")) {
            return 'image/jpeg';
        }
        if (str_starts_with($head, 'GIF87a') || str_starts_with($head, 'GIF89a')) {
            return 'image/gif';
        }
        if (strlen($head) >= 12 && str_starts_with($head, 'RIFF') && substr($head, 8, 4) === 'WEBP') {
            return 'image/webp';
        }
        if (strlen($head) >= 12 && str_starts_with($head, 'RIFF') && substr($head, 8, 4) === 'WAVE') {
            return 'audio/wav';
        }
        if (str_starts_with($head, 'OggS')) {
            return 'audio/ogg';
        }
        if (str_starts_with($head, 'ID3') || (strlen($head) >= 2 && ord($head[0]) === 0xFF && (ord($head[1]) & 0xE0) === 0xE0)) {
            return 'audio/mpeg';
        }
        if (strlen($head) >= 12 && substr($head, 4, 4) === 'ftyp') {
            return 'audio/mp4';
        }

        if (class_exists(\finfo::class)) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $finfoMime = (string) $finfo->file($path);
            if ($finfoMime !== '') {
                return $finfoMime;
            }
        }

        return 'application/octet-stream';
    }

    public function deleteAsset(MediaAsset $asset): void
    {
        if ($asset->path) {
            Storage::disk($asset->disk ?: 'public')->delete($asset->path);
        }
        $asset->delete();
    }
}
