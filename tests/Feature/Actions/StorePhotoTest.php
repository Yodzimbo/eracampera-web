<?php

declare(strict_types=1);

use App\Actions\StorePhoto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public'));

/**
 * Zdjęcie 40 × 20 px: lewa połowa czerwona, prawa niebieska. Z podanym obrotem w danych aparatu.
 */
function jpegWithOrientation(int $orientation): UploadedFile
{
    $image = imagecreatetruecolor(40, 20);
    imagefilledrectangle($image, 0, 0, 19, 19, imagecolorallocate($image, 255, 0, 0));
    imagefilledrectangle($image, 20, 0, 39, 19, imagecolorallocate($image, 0, 0, 255));
    ob_start();
    imagejpeg($image, null, 100);
    $jpeg = (string) ob_get_clean();

    // Nagłówek EXIF z jednym polem: 0x0112, czyli obrót.
    $exif = "Exif\0\0MM\0*".pack('N', 8).pack('n', 1).pack('nnNnn', 0x0112, 3, 1, $orientation, 0).pack('N', 0);

    return UploadedFile::fake()->createWithContent(
        'zdjecie.jpg',
        substr($jpeg, 0, 2)."\xFF\xE1".pack('n', strlen($exif) + 2).$exif.substr($jpeg, 2),
    );
}

function storedImage(string $path): GdImage
{
    return imagecreatefromstring(Storage::disk('public')->get($path));
}

it('zmniejsza duże zdjęcie, zachowuje proporcje i zapisuje WebP', function () {
    $photo = app(StorePhoto::class)->handle(UploadedFile::fake()->image('duze.jpg', 3000, 1500), 'public', 'campers');

    expect($photo['path'])->toStartWith('campers/')->toEndWith('.webp')
        ->and([$photo['width'], $photo['height']])->toBe([2000, 1000])
        ->and(Storage::disk('public')->mimeType($photo['path']))->toBe('image/webp')
        ->and(imagesx(storedImage($photo['path'])))->toBe(2000);
});

it('nie powiększa małego zdjęcia', function () {
    $photo = app(StorePhoto::class)->handle(UploadedFile::fake()->image('male.png', 300, 200), 'public', 'campers');

    expect([$photo['width'], $photo['height']])->toBe([300, 200]);
});

it('obraca zdjęcie według danych aparatu i nie zapisuje tych danych', function (int $orientation, array $size, array $redPixel) {
    $photo = app(StorePhoto::class)->handle(jpegWithOrientation($orientation), 'public', 'campers');
    $image = storedImage($photo['path']);
    $color = imagecolorsforindex($image, imagecolorat($image, ...$redPixel));

    expect([$photo['width'], $photo['height']])->toBe($size)
        ->and($color['red'])->toBeGreaterThan(200)
        ->and($color['blue'])->toBeLessThan(60)
        ->and(Storage::disk('public')->get($photo['path']))->not->toContain('Exif');
})->with([
    'prosto' => [1, [40, 20], [5, 10]],
    'do góry nogami' => [3, [40, 20], [35, 10]],
    'obrót w prawo' => [6, [20, 40], [10, 5]],
    'obrót w lewo' => [8, [20, 40], [10, 35]],
    'odbicie' => [2, [40, 20], [35, 10]],
    'odbicie w pionie' => [4, [40, 20], [5, 10]],
    'odbicie i obrót w prawo' => [5, [20, 40], [10, 5]],
    'odbicie i obrót w lewo' => [7, [20, 40], [10, 35]],
]);

it('zachowuje przezroczystość obrazka z paletą kolorów', function () {
    $image = imagecreate(10, 10);
    imagecolortransparent($image, imagecolorallocate($image, 255, 255, 255));
    ob_start();
    imagepng($image);

    $photo = app(StorePhoto::class)->handle(UploadedFile::fake()->createWithContent('rzut.png', (string) ob_get_clean()), 'public', 'campers');
    $stored = storedImage($photo['path']);

    expect(imagecolorsforindex($stored, imagecolorat($stored, 5, 5))['alpha'])->toBe(127);
});

it('nie zapisuje pliku, którego nie da się odczytać', function () {
    $file = UploadedFile::fake()->createWithContent('zdjecie.jpg', "\xFF\xD8\xFF\xE0uszkodzony plik");

    expect(fn () => app(StorePhoto::class)->handle($file, 'public', 'campers'))->toThrow(RuntimeException::class, 'odczytać')
        ->and(Storage::disk('public')->allFiles())->toBe([]);
});

it('zgłasza błąd, gdy dysk nie przyjął pliku', function () {
    Storage::shouldReceive('disk->put')->andReturnFalse();

    app(StorePhoto::class)->handle(UploadedFile::fake()->image('a.jpg'), 'public', 'campers');
})->throws(RuntimeException::class, 'zapisać');
