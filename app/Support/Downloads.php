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

    /** Hệ điều hành của người xem; rỗng nếu là điện thoại, máy tính bảng hoặc không rõ. */
    public static function os(string $userAgent): string
    {
        return match (true) {
            (bool) preg_match('/Android|iPhone|iPad|iPod/i', $userAgent) => '',
            str_contains($userAgent, 'Windows') => 'windows',
            str_contains($userAgent, 'Mac OS X') => 'mac',
            str_contains($userAgent, 'Linux') => 'linux',
            default => '',
        };
    }

    /** Dữ liệu cho trang /tai-ve và trang chi tiết. Chưa đồng bộ thì chỉ còn liên kết GitHub. */
    public static function page(string $os = ''): array
    {
        return array_map(fn (string $slug) => self::app($slug, $os), array_keys(config('downloads.apps')));
    }

    public static function app(string $slug, string $os = ''): array
    {
        $app = config("downloads.apps.{$slug}");
        $release = json_decode((string) Storage::disk('public')->get("downloads/{$slug}/release.json"), true) ?: [];
        $files = array_map(fn (array $f) => [
            'name' => $f['name'],
            'label' => $f['label'],
            'os' => str_starts_with($f['label'], 'macOS') ? 'mac' : (str_starts_with($f['label'], 'Windows') ? 'windows' : 'linux'),
            'size' => number_format($f['size'] / 1048576, 1, ',', '.').' MB',
            'sha256' => $f['sha256'],
            'url' => "/storage/downloads/{$slug}/{$release['tag']}/{$f['name']}",
        ], $release['files'] ?? []);
        $shell = 'curl -fsSL '.url('/install.sh')." | sh -s {$slug}";
        $powershell = "\$env:VN360_APP='{$slug}'; irm ".url('/install.ps1').' | iex';

        // Hệ điều hành của người xem đứng đầu.
        $platforms = collect(config('downloads.platforms'))->map(fn (array $p, string $key) => [
            ...$p,
            'os' => $key,
            'current' => $key === $os,
            'files' => array_values(array_filter($files, fn (array $f) => $f['os'] === $key)),
            'command' => $key === 'windows' ? $powershell : $shell,
            'terminal' => $key === 'windows' ? 'PowerShell' : 'Terminal',
        ])->sortByDesc('current')->values()->all();

        return [
            'slug' => $slug,
            'name' => $app['name'],
            'description' => $app['description'],
            'icon' => $app['icon'],
            'features' => $app['features'],
            'screenshots' => $app['screenshots'],
            'usage' => $app['usage'],
            'notes' => $app['notes'],
            'url' => "/tai-ve/{$slug}",
            'github' => "https://github.com/{$app['repo']}",
            'releases' => "https://github.com/{$app['repo']}/releases",
            'version' => (string) ($release['tag'] ?? ''),
            'files' => $files,
            'platforms' => $platforms,
            // Nút tải nhanh: một nút đúng máy; không nhận ra máy thì mỗi hệ điều hành một nút.
            'quick' => array_values(array_map(
                fn (array $p) => [...$p['files'][0], 'platform' => $p['name']],
                array_filter($platforms, fn (array $p) => $p['files'] !== [] && ($os === '' || $p['current'])),
            )),
        ];
    }
}
