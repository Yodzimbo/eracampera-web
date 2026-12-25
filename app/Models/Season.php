<?php

declare(strict_types=1);

namespace App\Models;

use App\Data\Easter;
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
 * @property list<array{from: string, to: string, name?: string, min_days?: int}> $periods dni „MM-DD”, co rok te same; okres może mieć nazwę i własne minimum, np. majówka
 * @property bool $includes_easter Wielkanoc należy do tego sezonu, także gdy jej dni leżą w terminach innego
 * @property int $price_per_day_grosze
 * @property int $min_days
 * @property int $position
 */
#[Fillable(['name', 'periods', 'includes_easter', 'price_per_day_grosze', 'min_days', 'position'])]
class Season extends Model
{
    /** @use HasFactory<SeasonFactory> */
    use HasFactory, HasPosition;

    /** @var array<string, mixed> */
    protected $attributes = ['periods' => '[]', 'includes_easter' => false];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'periods' => 'array',
            'includes_easter' => 'boolean',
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
        $seasons = self::query()->ordered()->get();
        $easter = Easter::contains($date) ? $seasons->firstWhere('includes_easter', true) : null;

        return $easter ?? $seasons->first(
            fn (self $season): bool => array_any($season->yearPeriods(), fn (YearPeriod $period): bool => $period->contains($day)),
        );
    }

    /** @return list<YearPeriod> */
    public function yearPeriods(): array
    {
        return array_map(fn (array $period): YearPeriod => new YearPeriod($period['from'], $period['to']), $this->periods);
    }

    /** Najkrótszy najem przy odbiorze w tym dniu. Okres z własnym minimum ma pierwszeństwo. */
    public function minDaysOn(CarbonInterface $date): int
    {
        $day = YearPeriod::dayOf($date);
        $period = array_find($this->periods, fn (array $period): bool => new YearPeriod($period['from'], $period['to'])->contains($day));

        return $period['min_days'] ?? $this->min_days;
    }

    /** Terminy dla klienta, np. „15 czerwca – 31 sierpnia, majówka 29 kwietnia – 5 maja”. */
    public function dates(): string
    {
        $labels = array_map(
            fn (array $period): string => trim(($period['name'] ?? '').' '.new YearPeriod($period['from'], $period['to'])->label()),
            $this->periods,
        );

        return implode(', ', $this->includes_easter ? [...$labels, __('pricing.easter')] : $labels);
    }

    /** „7 dób” albo „7 dób, majówka 4 doby”. */
    public function minimum(): string
    {
        $exceptions = array_filter($this->periods, fn (array $period): bool => isset($period['name'], $period['min_days']));

        return implode(', ', [
            trans_choice('units.days', $this->min_days),
            ...array_map(fn (array $period): string => $period['name'].' '.trans_choice('units.days', $period['min_days']), $exceptions),
        ]);
    }

    protected static function booted(): void
    {
        // Puste pola okresu z panelu nic nie znaczą, więc ich nie zapisujemy.
        static::saving(function (self $season): void {
            $season->periods = array_map(fn (array $period): array => array_filter($period, filled(...)), $season->periods);
        });
    }
}
