<?php

use App\Support\Images;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

beforeEach(fn () => Storage::fake('public'));

/** Ảnh nhiễu (khó nén) kích thước cho trước. */
function noisyImage(string $name, int $w, int $h): UploadedFile
{
    $im = imagecreatetruecolor($w, $h);
    for ($i = 0; $i < 400; $i++) {
        imagefilledellipse($im, random_int(0, $w), random_int(0, $h), random_int(5, 200), random_int(5, 200), random_int(0, 0xFFFFFF));
    }
    ob_start();
    str_ends_with($name, '.png') ? imagepng($im) : imagejpeg($im, null, 95);

    return UploadedFile::fake()->createWithContent($name, ob_get_clean());
}

it('shrinks photos and stores them as webp', function () {
    $file = noisyImage('a.jpg', 3000, 1500);
    $image = Images::store($file, 'x');
    expect($image['mime'])->toBe('image/webp')->and([$image['width'], $image['height']])->toBe([1920, 960])
        ->and($image['size'])->toBeLessThan($file->getSize())->and($image['path'])->toEndWith('.webp');
    expect(getimagesizefromstring(Storage::disk('public')->get($image['path']))['mime'])->toBe('image/webp');
    expect(Images::store(noisyImage('b.png', 1000, 800), 'x', Images::AVATAR_SIDE)['width'])->toBe(512);
});

it('turns phone photos upright and drops their metadata', function () {
    $jpeg = noisyImage('c.jpg', 40, 20)->getContent();
    // Khối EXIF nhỏ nhất: Orientation = 6 (cần xoay 90° theo chiều kim đồng hồ).
    $tiff = "MM\0*\0\0\0\x08\0\x01\x01\x12\0\x03\0\0\0\x01\0\x06\0\0\0\0\0\0";
    $exif = "Exif\0\0".$tiff;
    $file = UploadedFile::fake()->createWithContent('c.jpg', "\xFF\xD8\xFF\xE1".pack('n', strlen($exif) + 2).$exif.substr($jpeg, 2));
    $image = Images::store($file, 'x');
    expect([$image['width'], $image['height']])->toBe([20, 40])
        ->and(Storage::disk('public')->get($image['path']))->not->toContain('Exif');
});

it('keeps transparency and animated gifs', function () {
    $im = imagecreatetruecolor(600, 600);
    imagesavealpha($im, true);
    imagefill($im, 0, 0, imagecolorallocatealpha($im, 0, 0, 0, 127));
    ob_start();
    imagepng($im, null, 0);
    $image = Images::store(UploadedFile::fake()->createWithContent('t.png', ob_get_clean()), 'x');
    $back = imagecreatefromstring(Storage::disk('public')->get($image['path']));
    expect($image['mime'])->toBe('image/webp')->and((imagecolorat($back, 5, 5) >> 24) & 127)->toBe(127);

    $gif = UploadedFile::fake()->image('d.gif', 20, 20);
    $stored = Images::store($gif, 'x');
    expect($stored['mime'])->toBe('image/gif')->and(Storage::disk('public')->get($stored['path']))->toBe($gif->getContent());
});

it('rejects oversized, bomb-sized and fake images', function () {
    $bad = fn (string $name, string $bytes) => expect(fn () => Images::store(UploadedFile::fake()->createWithContent($name, $bytes), 'x'))->toThrow(ValidationException::class);
    $png = UploadedFile::fake()->image('e.png', 10, 10)->getContent();
    $gif = UploadedFile::fake()->image('e.gif', 10, 10)->getContent();
    $bad('big.png', $png.str_repeat("\0", Images::MAX_KB * 1024));
    $bad('big.gif', $gif.str_repeat("\0", Images::MAX_ANIMATED_KB * 1024));
    $bad('bomb.png', substr_replace($png, pack('NN', 30000, 30000), 16, 8));
    $bad('fake.png', '<?php echo 1;');
    $bad('broken.png', substr($png, 0, 40));
    expect(Storage::disk('public')->allFiles())->toBe([]);
});
