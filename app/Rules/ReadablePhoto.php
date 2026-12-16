<?php

declare(strict_types=1);

namespace App\Rules;

use App\Actions\StorePhoto;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

/**
 * Sprawdza zdjęcie, zanim panel zapisze którykolwiek plik. Błąd w trakcie zapisu zostawiłby w formularzu
 * ścieżki, których nie ma w rekordzie, i kolejny zapis by ich nie przyjął.
 */
class ReadablePhoto implements ValidationRule
{
    private const int MAX_SIDE = 6000;

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Rozmiar z nagłówka: ogromnego obrazu nie wczytujemy do pamięci.
        [$width, $height] = ($value instanceof UploadedFile ? @getimagesizefromstring($value->getContent()) : false) ?: [0, 0];

        if (max($width, $height) > self::MAX_SIDE) {
            $fail('Zdjęcie może mieć najwyżej '.self::MAX_SIDE.' pikseli w każdą stronę.');
        } elseif ($width === 0 || app(StorePhoto::class)->read($value) === null) {
            $fail('Nie udało się odczytać zdjęcia. Zapisz je ponownie jako JPEG i spróbuj jeszcze raz.');
        }
    }
}
