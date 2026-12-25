<?php

declare(strict_types=1);

namespace App\Data;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/**
 * Wielkanoc w cenniku: od Wielkiego Piątku do Poniedziałku Wielkanocnego. Co roku wypada w innych dniach.
 */
readonly class Easter
{
    public static function contains(CarbonInterface $date): bool
    {
        $sunday = self::sunday($date->year);
        $day = $date->toDateString();

        return $day >= $sunday->subDays(2)->toDateString() && $day <= $sunday->addDay()->toDateString();
    }

    /** Algorytm Meeusa dla kalendarza gregoriańskiego. */
    private static function sunday(int $year): CarbonImmutable
    {
        $century = intdiv($year, 100);
        $yearOfCentury = $year % 100;
        $golden = $year % 19;
        $epact = (19 * $golden + $century - intdiv($century, 4) - intdiv($century - intdiv($century + 8, 25) + 1, 3) + 15) % 30;
        $weekday = (32 + 2 * ($century % 4) + 2 * intdiv($yearOfCentury, 4) - $epact - $yearOfCentury % 4) % 7;
        $correction = intdiv($golden + 11 * $epact + 22 * $weekday, 451);
        $days = $epact + $weekday - 7 * $correction + 114;

        return CarbonImmutable::createStrict($year, intdiv($days, 31), $days % 31 + 1);
    }
}
