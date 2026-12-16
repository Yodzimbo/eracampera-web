<?php

declare(strict_types=1);

namespace App\Actions;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Przygotowuje zdjęcie z panelu do pokazania na stronie: obraca je według danych aparatu, zmniejsza
 * i zapisuje jako WebP. Nowy plik nie ma danych z oryginału, w tym miejsca zrobienia zdjęcia.
 */
class StorePhoto
{
    public const int MAX_SIDE = 2000;

    private const int QUALITY = 82;

    /**
     * @return ?array{path: string, width: int, height: int} null, gdy pliku nie da się odczytać jako zdjęcia
     */
    public function handle(UploadedFile $file, string $disk, string $directory): ?array
    {
        // O uszkodzonym pliku mówi wynik, więc ostrzeżenie PHP jest zbędne.
        $image = @imagecreatefromstring($file->getContent());

        if ($image === false) {
            return null;
        }

        $image = $this->shrink($this->orient($image, $file));
        $path = $directory.'/'.Str::ulid().'.webp';

        Storage::disk($disk)->put($path, $this->toWebp($image));

        return ['path' => $path, 'width' => imagesx($image), 'height' => imagesy($image)];
    }

    /**
     * Telefon zapisuje pionowe zdjęcie bokiem i dopisuje, jak je obrócić.
     */
    private function orient(GdImage $image, UploadedFile $file): GdImage
    {
        $exif = $file->getMimeType() === 'image/jpeg' ? @exif_read_data($file->getRealPath()) : false;

        $angle = match ($exif['Orientation'] ?? 1) {
            3 => 180,
            6 => 270,
            8 => 90,
            default => 0,
        };

        return imagerotate($image, $angle, 0) ?: $image;
    }

    private function shrink(GdImage $image): GdImage
    {
        $scale = min(1, self::MAX_SIDE / max(imagesx($image), imagesy($image)));
        $width = max(1, (int) round(imagesx($image) * $scale));
        $height = max(1, (int) round(imagesy($image) * $scale));

        return imagescale($image, $width, $height, IMG_BICUBIC) ?: $image;
    }

    private function toWebp(GdImage $image): string
    {
        // WebP przyjmuje tylko obraz w pełnych kolorach, a PNG może mieć paletę.
        imagepalettetotruecolor($image);
        imagesavealpha($image, true);

        ob_start();
        imagewebp($image, null, self::QUALITY);

        return (string) ob_get_clean();
    }
}
