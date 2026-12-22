<?php

declare(strict_types=1);

namespace App\Filament\AvatarProviders;

use Filament\AvatarProviders\Contracts\AvatarProvider;
use Filament\Facades\Filament;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

/**
 * Awatar obsługi rysowany na miejscu: inicjały w obrazku SVG zapisanym w adresie `data:`.
 * Domyślny dostawca Filament pobierał obrazek z ui-avatars.com, a ta usługa dostawała
 * inicjał i adres IP przy każdym wejściu do panelu (#113).
 *
 * Kolory to tokeny `orzech-900` i `krem-100` (para `action-secondary`, 14,25:1) wpisane ręcznie,
 * bo kod w `app/` nie czyta zmiennych CSS (docs/design/tokeny.md § „Sprawdzanie w CI”).
 */
class LocalAvatarProvider implements AvatarProvider
{
    private const string BACKGROUND = '#2B1F17';

    private const string FOREGROUND = '#F6F1EA';

    public function get(Model|Authenticatable $record): string
    {
        $initials = htmlspecialchars($this->initials(Filament::getNameForDefaultAvatar($record)), ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64">'
            .'<rect width="64" height="64" fill="'.self::BACKGROUND.'"/>'
            .'<text x="32" y="32" dy="0.35em" text-anchor="middle" fill="'.self::FOREGROUND.'"'
            .' font-family="system-ui, sans-serif" font-size="26" font-weight="600">'.$initials.'</text>'
            .'</svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }

    /**
     * Pierwsze litery dwóch pierwszych słów, jak w domyślnym dostawcy Filament: znaki przed
     * pierwszą literą lub cyfrą słowa (np. „[SYSTEM]”) pomija.
     */
    private function initials(string $name): string
    {
        return str($name)
            ->trim()
            ->explode(' ')
            ->map(fn (string $segment): string => mb_substr((string) preg_replace('/^[^\p{L}\p{N}]+/u', '', $segment), 0, 1))
            ->reject(fn (string $letter): bool => $letter === '')
            ->take(2)
            ->map(fn (string $letter): string => mb_strtoupper($letter))
            ->join('');
    }
}
