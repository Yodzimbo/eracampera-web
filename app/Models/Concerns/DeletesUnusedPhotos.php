<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\Contracts\HasPhotos;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Usuwa z dysku zdjęcia, których rekord już nie używa.
 *
 * @phpstan-require-extends Model
 *
 * @phpstan-require-implements HasPhotos
 */
trait DeletesUnusedPhotos
{
    protected static function bootDeletesUnusedPhotos(): void
    {
        static::updated(function (self $model): void {
            $before = $model->newInstance()->setRawAttributes($model->getRawOriginal());

            self::deletePhotos(array_diff($before->photoPaths(), $model->photoPaths()));
        });

        static::deleted(fn (self $model) => self::deletePhotos($model->photoPaths()));
    }

    /**
     * Pliki znikają dopiero po zatwierdzeniu zmiany w bazie: inaczej po wycofaniu rekord wskazywałby na nic.
     *
     * @param  array<string>  $paths
     */
    private static function deletePhotos(array $paths): void
    {
        DB::afterCommit(fn () => Storage::disk(HasPhotos::PHOTO_DISK)->delete($paths));
    }
}
