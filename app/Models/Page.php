<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PageKey;
use App\Models\Concerns\DeletesUnusedPhotos;
use App\Models\Contracts\HasPhotos;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Teksty i zdjęcia jednej strony. Rekordy i teksty początkowe tworzy migracja, a układ jest w widoku.
 *
 * @property int $id
 * @property PageKey $key
 * @property array<string, mixed> $content pola zależą od strony, patrz PageForm
 * @property ?string $seo_title
 * @property ?string $seo_description
 * @property ?CarbonImmutable $updated_at
 */
#[Fillable(['content', 'seo_title', 'seo_description'])]
class Page extends Model implements HasPhotos
{
    use DeletesUnusedPhotos;

    public const string PHOTO_DIRECTORY = 'pages';

    public static function for(PageKey $key): self
    {
        return self::query()->where('key', $key)->sole();
    }

    public function text(string $field): ?string
    {
        return $this->content[$field] ?? null;
    }

    /** @return list<mixed> */
    public function items(string $field): array
    {
        return $this->content[$field] ?? [];
    }

    /** @return ?array{path: string, alt: string, width: int, height: int} */
    public function photo(string $field): ?array
    {
        return $this->content[$field] ?? null;
    }

    public function isOn(string $field): bool
    {
        return (bool) ($this->content[$field] ?? false);
    }

    public function photoPaths(): array
    {
        return array_column(array_filter($this->content, is_array(...)), 'path');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'key' => PageKey::class,
            'content' => 'array',
        ];
    }

    protected static function booted(): void
    {
        // Formularz oddaje pusty opis i rozmiar także wtedy, gdy zdjęcia nie ma.
        static::saving(function (Page $page): void {
            $page->content = array_map(
                fn (mixed $value): mixed => is_array($value) && array_key_exists('path', $value) && blank($value['path']) ? null : $value,
                $page->content,
            );
        });
    }
}
