<?php

declare(strict_types=1);

namespace App\Actions;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Przygotowuje zdjęcie z panelu do pokazania na stronie: obraca je według danych aparatu, zmniejsza
 * i zapisuje jako WebP. Nowy plik nie ma danych z oryginału, w tym miejsca zrobienia zdjęcia.
 */
class StorePhoto
{
    public const int MAX_SIDE = 2000;

    private const int QUALITY = 82;

    /**
     * @return array{path: string, width: int, height: int}
     */
    public function handle(UploadedFile $file, string $disk, string $directory): array
    {
        $image = $this->read($file) ?? throw new RuntimeException('Nie udało się odczytać zdjęcia.');
        $image = $this->orient($this->shrink($image), $file);
        $path = $directory.'/'.Str::ulid().'.webp';

        // Dysk nie zgłasza błędu sam, a po cichej porażce zniknęłoby też stare zdjęcie.
        if (! Storage::disk($disk)->put($path, $this->toWebp($image))) {
            throw new RuntimeException("Nie udało się zapisać zdjęcia na dysku {$disk}.");
        }

        return ['path' => $path, 'width' => imagesx($image), 'height' => imagesy($image)];
    }

    /**
     * @return ?GdImage null, gdy pliku nie da się odczytać jako zdjęcia
     */
    public function read(UploadedFile $file): ?GdImage
    {
        // O złym pliku mówi wynik, więc ostrzeżenie PHP jest zbędne.
        return @imagecreatefromstring($file->getContent()) ?: null;
    }

    /**
     * Telefon zapisuje pionowe zdjęcie bokiem i dopisuje, jak je obrócić.
     */
    private function orient(GdImage $image, UploadedFile $file): GdImage
    {
        $exif = $file->getMimeType() === 'image/jpeg' ? @exif_read_data($file->getRealPath()) : false;
        $orientation = $exif['Orientation'] ?? 1;

        $angle = match ($orientation) {
            3, 4 => 180,
            5, 6 => 270,
            7, 8 => 90,
            default => 0,
        };

        if ($angle !== 0) {
            $image = imagerotate($image, $angle, 0) ?: $image;
        }

        // Te wartości oznaczają dodatkowo odbicie lustrzane, np. z przedniego aparatu.
        if (in_array($orientation, [2, 4, 5, 7], strict: true)) {
            imageflip($image, IMG_FLIP_HORIZONTAL);
        }

        return $image;
    }

    private function shrink(GdImage $image): GdImage
    {
        $scale = self::MAX_SIDE / max(imagesx($image), imagesy($image));

        if ($scale >= 1) {
            return $image;
        }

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
