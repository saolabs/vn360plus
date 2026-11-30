<?php

use App\Support\Downloads;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function fakeRelease(string $tag, string $body, ?string $digest = null): void
{
    Http::swap(new \Illuminate\Http\Client\Factory);
    Http::fake([
        'api.github.com/*' => Http::response(['tag_name' => $tag, 'assets' => [[
            'name' => "Retro-Browser_{$tag}_aarch64.dmg", 'size' => strlen($body),
            'digest' => 'sha256:'.($digest ?? hash('sha256', $body)),
            'browser_download_url' => "https://github.com/dl/{$tag}",
        ]]]),
        'github.com/*' => Http::response($body),
    ]);
}

beforeEach(fn () => Storage::fake('public'));

it('mirrors the latest release and drops the previous one', function () {
    fakeRelease('v1', 'one');
    Downloads::sync('retro-browser');
    fakeRelease('v2', 'two');
    expect(Downloads::sync('retro-browser'))->toBe('v2');

    $disk = Storage::disk('public');
    expect($disk->get('downloads/retro-browser/v2/Retro-Browser_v2_aarch64.dmg'))->toBe('two')
        ->and($disk->get('downloads/retro-browser/SHA256SUMS'))->toBe(hash('sha256', 'two')."  v2/Retro-Browser_v2_aarch64.dmg\n")
        ->and($disk->directories('downloads/retro-browser'))->toBe(['downloads/retro-browser/v2']);
});

it('keeps the previous release when a file fails its checksum', function () {
    fakeRelease('v1', 'one');
    Downloads::sync('retro-browser');
    fakeRelease('v2', 'two', str_repeat('0', 64));

    expect(fn () => Downloads::sync('retro-browser'))->toThrow(RuntimeException::class);
    expect(Storage::disk('public')->get('downloads/retro-browser/SHA256SUMS'))->toContain('v1/')
        ->and(Storage::disk('public')->allFiles('downloads/retro-browser/v2'))->toBe([]);
});

it('shows GitHub links before any sync and file links after it', function () {
    $page = fn () => collect($this->getJson('/tai-ve')->assertOk()->json('data.apps'))->keyBy('slug');
    expect($page()['buzz-messenger']['github'])->toBe('https://github.com/saolabs/buzz-messenger')
        ->and($page()['retro-browser']['files'])->toBe([]);

    fakeRelease('v1', 'one');
    Downloads::sync('retro-browser');
    expect($page()['retro-browser']['files'][0]['url'])->toBe('/storage/downloads/retro-browser/v1/Retro-Browser_v1_aarch64.dmg');
    $this->get('/tai-ve/retro-browser')->assertOk()->assertSee('install.sh | sh -s retro-browser', false);
});

it('offers the quick download matching the visitor and 404s unknown apps', function () {
    fakeRelease('v1', 'one');
    Downloads::sync('retro-browser');
    $quick = fn (string $ua) => $this->getJson('/tai-ve/retro-browser', ['User-Agent' => $ua])->assertOk()->json('data.item.quick');

    expect($quick('Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)')[0]['platform'])->toBe('macOS')
        ->and($quick('Mozilla/5.0 (Windows NT 10.0)'))->toBe([])
        ->and($quick('Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X)'))->toHaveCount(1);
    $this->get('/tai-ve/khong-co')->assertNotFound();
});
