<?php

declare(strict_types=1);

namespace App\Data;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/**
 * Okres, który powtarza się co rok: dni w zapisie „MM-DD”, oba włącznie. Może przechodzić przez Nowy Rok.
 * Rok ma tu zawsze 365 dni, a 29 lutego liczy się jak 28 lutego.
 */
readonly class YearPeriod
{
    public function __construct(
        public string $from,
        public string $to,
    ) {}

    /** Dzień wpisany w panelu, np. „1.11”, w zapisie „11-01”. Null, gdy takiego dnia nie ma. */
    public static function parseDay(?string $text): ?string
    {
        if (preg_match('/^(\d{1,2})\.(\d{1,2})$/', trim((string) $text), $match) !== 1) {
            return null;
        }

        [, $day, $month] = array_map(intval(...), $match);

        return checkdate($month, $day, 2028) ? self::dayOf(CarbonImmutable::create(2028, $month, $day)) : null;
    }

    /** Odwrotność parseDay(): „11-01” jako „1.11”. */
    public static function displayDay(string $day): string
    {
        return self::date($day)->format('j.m');
    }

    public static function dayOf(CarbonInterface $date): string
    {
        $day = $date->format('m-d');

        return $day === '02-29' ? '02-28' : $day;
    }

    public function contains(string $day): bool
    {
        return $this->from <= $this->to
            ? $this->from <= $day && $day <= $this->to
            : $this->from <= $day || $day <= $this->to;
    }

    public function overlaps(self $other): bool
    {
        return $this->contains($other->from) || $other->contains($this->from);
    }

    /** „listopad–marzec”, „1–3 maja” albo „15 czerwca – 31 sierpnia”. */
    public function label(): string
    {
        $from = self::date($this->from);
        $to = self::date($this->to);
        $oneMonth = $from->month === $to->month && $this->from <= $this->to;

        return match (true) {
            self::shift($this->to, 1) === $this->from => (string) __('pricing.whole_year'),
            $from->day === 1 && $to->isLastOfMonth() => $oneMonth ? $from->isoFormat('MMMM') : "{$from->isoFormat('MMMM')}–{$to->isoFormat('MMMM')}",
            $this->from === $this->to => $from->isoFormat('D MMMM'),
            $oneMonth => "{$from->day}–{$to->isoFormat('D MMMM')}",
            default => "{$from->isoFormat('D MMMM')} – {$to->isoFormat('D MMMM')}",
        };
    }

    /**
     * Części roku, których nie obejmuje żaden z okresów. Okresy nie mogą na siebie nachodzić.
     *
     * @param  list<self>  $periods
     * @return list<self>
     */
    public static function gaps(array $periods): array
    {
        if ($periods === []) {
            return [new self('01-01', '12-31')];
        }

        usort($periods, fn (self $a, self $b): int => $a->from <=> $b->from);

        $gaps = [];
        foreach ($periods as $index => $period) {
            $next = $periods[$index + 1] ?? $periods[0];
            $start = self::shift($period->to, 1);

            if ($start !== $next->from) {
                $gaps[] = new self($start, self::shift($next->from, -1));
            }
        }

        return $gaps;
    }

    private static function shift(string $day, int $days): string
    {
        return self::date($day)->addDays($days)->format('m-d');
    }

    private static function date(string $day): CarbonImmutable
    {
        return CarbonImmutable::parse("2027-{$day}");
    }
}
