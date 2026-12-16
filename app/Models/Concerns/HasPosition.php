<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Kolejność ustawiana w panelu przeciąganiem. Nowy rekord trafia na koniec listy.
 *
 * @phpstan-require-extends Model
 */
trait HasPosition
{
    protected static function bootHasPosition(): void
    {
        static::creating(function (self $model): void {
            $model->position ??= (int) self::query()->max('position') + 1;
        });
    }

    /**
     * @param  Builder<static>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('position')->orderBy('id');
    }
}
