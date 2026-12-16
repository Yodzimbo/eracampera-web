<?php

declare(strict_types=1);

use App\Data\YearPeriod;
use Carbon\CarbonImmutable;

it('czyta dzień wpisany w panelu', function (?string $text, ?string $day) {
    expect(YearPeriod::parseDay($text))->toBe($day);
})->with([
    ['1.11', '11-01'],
    [' 01.11 ', '11-01'],
    ['31.12', '12-31'],
    '29 lutego jak 28' => ['29.02', '02-28'],
    '30 lutego' => ['30.02', null],
    '31 kwietnia' => ['31.04', null],
    'z rokiem' => ['1.11.2027', null],
    'słowo' => ['listopad', null],
    'puste' => [null, null],
]);

it('nazywa okres tak, jak powiedziałby to człowiek', function (string $from, string $to, string $label) {
    expect((new YearPeriod($from, $to))->label())->toBe($label);
})->with([
    ['11-01', '03-31', 'listopad–marzec'],
    ['07-01', '08-31', 'lipiec–sierpień'],
    ['12-01', '02-28', 'grudzień–luty'],
    ['04-01', '04-30', 'kwiecień'],
    ['05-01', '05-03', '1–3 maja'],
    ['05-01', '05-01', '1 maja'],
    ['06-15', '08-31', '15 czerwca – 31 sierpnia'],
    ['05-20', '05-10', '20 maja – 10 maja'],
    ['01-01', '12-31', 'cały rok'],
    ['04-01', '03-31', 'cały rok'],
]);

it('wie, czy zawiera dzień, także przez Nowy Rok i w roku przestępnym', function (string $date, bool $inside) {
    expect((new YearPeriod('11-01', '02-28'))->contains(YearPeriod::dayOf(CarbonImmutable::parse($date))))->toBe($inside);
})->with([
    ['2026-10-31', false],
    ['2026-11-01', true],
    ['2027-01-01', true],
    ['2028-02-29', true],
    ['2028-03-01', false],
]);

it('wykrywa wspólne dni dwóch okresów', function (array $first, array $second, bool $overlap) {
    $first = new YearPeriod(...$first);
    $second = new YearPeriod(...$second);

    expect($first->overlaps($second))->toBe($overlap)
        ->and($second->overlaps($first))->toBe($overlap);
})->with([
    'stykają się' => [['04-01', '04-30'], ['05-01', '05-31'], false],
    'jeden wspólny dzień' => [['04-01', '05-01'], ['05-01', '05-31'], true],
    'jeden w drugim' => [['04-01', '10-31'], ['07-01', '08-31'], true],
    'oba przez Nowy Rok' => [['11-01', '01-15'], ['12-24', '03-31'], true],
    'przez Nowy Rok i obok' => [['11-01', '03-31'], ['04-01', '10-31'], false],
]);

it('znajduje dni bez sezonu', function (array $periods, array $labels) {
    $periods = array_map(fn (array $days): YearPeriod => new YearPeriod(...$days), $periods);

    expect(array_map(fn (YearPeriod $gap): string => $gap->label(), YearPeriod::gaps($periods)))->toBe($labels);
})->with([
    'bez okresów' => [[], ['cały rok']],
    'pełny rok w dwóch częściach' => [[['04-01', '10-31'], ['11-01', '03-31']], []],
    'jeden okres' => [[['04-01', '10-31']], ['listopad–marzec']],
    'luka w środku i na przełomie roku' => [[['07-01', '12-30'], ['01-02', '06-29']], ['30 czerwca', '31 grudnia – 1 stycznia']],
]);
