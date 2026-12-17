<?php

declare(strict_types=1);

namespace App\Models\Contracts;

/**
 * Rekord ze zdjęciami z panelu.
 */
interface HasPhotos
{
    public const string PHOTO_DISK = 'public';

    /** @return list<string> pliki wszystkich zdjęć rekordu na dysku PHOTO_DISK */
    public function photoPaths(): array;
}
