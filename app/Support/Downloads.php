<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Bản sao bộ cài trên máy chủ: downloads/{app}/{tag}/{tệp}, kèm release.json (cho trang web)
 * và SHA256SUMS (cho script cài). Chỉ giữ bản mới nhất; bản cũ hơn vẫn ở GitHub.
 */
class Downloads
{
    public static function sync(string $slug): string
    {
        $app = config("downloads.apps.{$slug}");
        $disk = Storage::disk('public');
        $release = Http::withUserAgent('vn360plus-downloads')->timeout(30)
            ->get("https://api.github.com/repos/{$app['repo']}/releases/latest")->throw()->json();
        $tag = (string) ($release['tag_name'] ?? '');
        if (! preg_match('/^[A-Za-z0-9][A-Za-z0-9._-]*$/', $tag)) {
            throw new RuntimeException('Tên phiên bản không hợp lệ.');
        }

        $files = [];
        foreach ($app['files'] as $suffix => $label) {
            $asset = collect($release['assets'] ?? [])->first(fn (array $a) => str_ends_with($a['name'], $suffix));
            if (! $asset) {
                continue;
            }
            $name = basename($asset['name']);
            $sha = str_replace('sha256:', '', (string) ($asset['digest'] ?? ''));
            if (! preg_match('/^[A-Za-z0-9][A-Za-z0-9._-]*$/', $name) || ! preg_match('/^[a-f0-9]{64}$/', $sha)) {
                throw new RuntimeException("Tệp {$name}: tên hoặc mã SHA-256 không hợp lệ.");
            }
            $path = "downloads/{$slug}/{$tag}/{$name}";
            if (! $disk->exists($path) || hash_file('sha256', $disk->path($path)) !== $sha) {
                $disk->makeDirectory(dirname($path));
                $part = $disk->path($path).'.part';
                Http::withUserAgent('vn360plus-downloads')->timeout(900)->sink($part)
                    ->get($asset['browser_download_url'])->throw();
                if (hash_file('sha256', $part) !== $sha) {
                    @unlink($part);
                    throw new RuntimeException("Tệp {$name} tải về không khớp mã SHA-256.");
                }
                rename($part, $disk->path($path));
            }
            $files[] = ['name' => $name, 'label' => $label, 'size' => (int) $asset['size'], 'sha256' => $sha];
        }
        if ($files === []) {
            throw new RuntimeException('Bản phát hành không có tệp nào dùng được.');
        }

        $disk->put("downloads/{$slug}/SHA256SUMS", implode('', array_map(fn (array $f) => "{$f['sha256']}  {$tag}/{$f['name']}\n", $files)));
        $disk->put("downloads/{$slug}/release.json", json_encode(['tag' => $tag, 'files' => $files], JSON_PRETTY_PRINT));
        foreach ($disk->directories("downloads/{$slug}") as $dir) {
            if (basename($dir) !== $tag) {
                $disk->deleteDirectory($dir);
            }
        }

        return $tag;
    }

    /** Dữ liệu cho trang /tai-ve. Chưa đồng bộ thì chỉ còn liên kết GitHub. */
    public static function page(): array
    {
        $apps = [];
        foreach (config('downloads.apps') as $slug => $app) {
            $release = json_decode((string) Storage::disk('public')->get("downloads/{$slug}/release.json"), true) ?: [];
            $apps[] = [
                'slug' => $slug,
                'name' => $app['name'],
                'description' => $app['description'],
                'github' => "https://github.com/{$app['repo']}",
                'releases' => "https://github.com/{$app['repo']}/releases",
                'version' => (string) ($release['tag'] ?? ''),
                'files' => array_map(fn (array $f) => [
                    'name' => $f['name'],
                    'label' => $f['label'],
                    'size' => number_format($f['size'] / 1048576, 1, ',', '.').' MB',
                    'url' => "/storage/downloads/{$slug}/{$release['tag']}/{$f['name']}",
                ], $release['files'] ?? []),
                'shellCommand' => 'curl -fsSL '.url('/install.sh')." | sh -s {$slug}",
                'powershellCommand' => "\$env:VN360_APP='{$slug}'; irm ".url('/install.ps1').' | iex',
            ];
        }

        return $apps;
    }
}
