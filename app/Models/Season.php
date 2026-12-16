<?php

declare(strict_types=1);

namespace App\Models;

use App\Data\YearPeriod;
use App\Models\Concerns\HasPosition;
use Carbon\CarbonInterface;
use Database\Factories\SeasonFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Sezon cennika. Cena jest brutto, w groszach i taka sama dla wszystkich kamperów.
 *
 * @property int $id
 * @property string $name
 * @property list<array{from: string, to: string}> $periods dni „MM-DD”, co rok te same
 * @property int $price_per_day_grosze
 * @property int $min_days
 * @property int $position
 */
#[Fillable(['name', 'periods', 'price_per_day_grosze', 'min_days', 'position'])]
class Season extends Model
{
    /** @use HasFactory<SeasonFactory> */
    use HasFactory, HasPosition;

    /** @var array<string, mixed> */
    protected $attributes = ['periods' => '[]'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'periods' => 'array',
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
     * Sezon, do którego należy dzień odbioru. Null, gdy żaden sezon go nie obejmuje.
     */
    public static function forDate(CarbonInterface $date): ?self
    {
        $day = YearPeriod::dayOf($date);

        return self::query()->ordered()->get()->first(
            fn (self $season): bool => array_any($season->yearPeriods(), fn (YearPeriod $period): bool => $period->contains($day)),
        );
    }

    /** @return list<YearPeriod> */
    public function yearPeriods(): array
    {
        return array_map(fn (array $period): YearPeriod => new YearPeriod($period['from'], $period['to']), $this->periods);
    }

    /** Terminy dla klienta, np. „kwiecień, 4 maja – 14 czerwca”. */
    public function dates(): string
    {
        return implode(', ', array_map(fn (YearPeriod $period): string => $period->label(), $this->yearPeriods()));
    }
}
