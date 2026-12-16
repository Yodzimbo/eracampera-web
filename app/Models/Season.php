<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\SeasonFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Sezon cennika. Cena jest brutto, w groszach i taka sama dla wszystkich kamperów.
 *
 * @property int $id
 * @property string $name
 * @property string $dates_label
 * @property int $price_per_day_grosze
 * @property int $min_days
 * @property int $position
 */
#[Fillable(['name', 'dates_label', 'price_per_day_grosze', 'min_days', 'position'])]
class Season extends Model
{
    /** @use HasFactory<SeasonFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price_per_day_grosze' => 'integer',
            'min_days' => 'integer',
            'position' => 'integer',
        ];
    }

    /**
     * Kwota do „od X zł”. Bez sezonów nie ma ceny do pokazania.
     */
    public static function lowestPrice(): ?int
    {
        return self::query()->orderBy('price_per_day_grosze')->first()?->price_per_day_grosze;
    }

    /**
     * Kolejność ustawiona w panelu.
     *
     * @param  Builder<Season>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('position')->orderBy('id');
    }
}
