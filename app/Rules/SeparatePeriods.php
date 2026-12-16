<?php

declare(strict_types=1);

namespace App\Rules;

use App\Data\YearPeriod;
use App\Models\Season;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Eloquent\Builder;

/**
 * Okresy z formularza sezonu nie nachodzą na siebie ani na inne sezony, więc każdy dzień ma najwyżej jedną cenę.
 */
readonly class SeparatePeriods implements ValidationRule
{
    public function __construct(private ?Season $season = null) {}

    /**
     * @param  array<array{from: string|float|null, to: string|float|null}>  $value
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $otherSeasons = Season::query()
            ->when($this->season, fn (Builder $query, Season $season) => $query->whereKeyNot($season->id))
            ->ordered()
            ->get();

        $taken = [];
        foreach ($otherSeasons as $season) {
            foreach ($season->yearPeriods() as $period) {
                $taken[] = [$period, $season->name];
            }
        }

        foreach ($value as $row) {
            $from = YearPeriod::parseDay((string) $row['from']);
            $to = YearPeriod::parseDay((string) $row['to']);

            // Błędny dzień zgłasza samo pole.
            if ($from === null || $to === null) {
                continue;
            }

            $period = new YearPeriod($from, $to);
            foreach ($taken as [$other, $name]) {
                if ($period->overlaps($other)) {
                    $fail("Okres „{$period->label()}” nachodzi na „{$other->label()}” ({$name}).");

                    return;
                }
            }
            $taken[] = [$period, 'ten sezon'];
        }
    }
}
