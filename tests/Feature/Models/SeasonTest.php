<?php

declare(strict_types=1);

use App\Models\Season;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

it('s03-2: dla dnia odbioru wskazuje sezon, a dla dnia bez sezonu nic', function (string $date, ?string $name) {
    Season::factory()->create(['name' => 'Sezon niski', 'periods' => [['from' => '11-01', 'to' => '03-31']]]);
    Season::factory()->create(['name' => 'Sezon wysoki', 'periods' => [['from' => '06-15', 'to' => '08-31'], ['from' => '05-01', 'to' => '05-03']]]);

    expect(Season::forDate(CarbonImmutable::parse($date))?->name)->toBe($name);
})->with([
    ['2026-12-31', 'Sezon niski'],
    ['2027-03-31', 'Sezon niski'],
    ['2027-05-02', 'Sezon wysoki'],
    ['2028-08-31', 'Sezon wysoki'],
    ['2027-04-01', null],
]);

it('Wielkanoc należy do sezonu, który ją obejmuje, także w terminach innego sezonu', function (string $date, string $name) {
    Season::factory()->create(['name' => 'Sezon niski', 'periods' => [['from' => '11-01', 'to' => '03-31']]]);
    Season::factory()->create(['name' => 'Sezon wysoki', 'periods' => [['from' => '04-01', 'to' => '10-31']]]);
    Season::factory()->create(['name' => 'Sezon średni', 'includes_easter' => true]);

    expect(Season::forDate(CarbonImmutable::parse($date))?->name)->toBe($name);
})->with([
    'czwartek 2027' => ['2027-03-25', 'Sezon niski'],
    'Wielki Piątek 2027' => ['2027-03-26', 'Sezon średni'],
    'poniedziałek 2027' => ['2027-03-29', 'Sezon średni'],
    'wtorek 2027' => ['2027-03-30', 'Sezon niski'],
    'niedziela 2026' => ['2026-04-05', 'Sezon średni'],
    'niedziela 2028' => ['2028-04-16', 'Sezon średni'],
    'niedziela 2038, najpóźniejsza' => ['2038-04-25', 'Sezon średni'],
    'niedziela 2049' => ['2049-04-18', 'Sezon średni'],
]);

it('bez sezonu z Wielkanocą święta liczą się według terminów', function () {
    Season::factory()->create(['name' => 'Sezon niski', 'periods' => [['from' => '11-01', 'to' => '03-31']]]);

    expect(Season::forDate(CarbonImmutable::parse('2027-03-28'))?->name)->toBe('Sezon niski');
});

it('nowy sezon trafia na koniec listy', function () {
    Season::factory()->create(['name' => 'Pierwszy', 'position' => 3]);
    Season::factory()->create(['name' => 'Drugi']);

    expect(Season::query()->ordered()->pluck('name')->all())->toBe(['Pierwszy', 'Drugi']);
});

it('kolumny z tekstem terminów już nie ma, a jej usunięcie da się cofnąć', function () {
    Season::factory()->create();
    $migration = require database_path('migrations/2026_12_18_081558_drop_dates_label_from_seasons_table.php');

    expect(Schema::hasColumn('seasons', 'dates_label'))->toBeFalse();

    $migration->down();
    expect(DB::table('seasons')->value('dates_label'))->toBeNull();

    $migration->up();
    expect(Schema::hasColumn('seasons', 'dates_label'))->toBeFalse()
        ->and(Season::query()->count())->toBe(1);
});

it('migrację okresów da się cofnąć, gdy sezon nie ma już tekstu z terminami', function () {
    Season::factory()->create();
    $dropLabel = require database_path('migrations/2026_12_18_081558_drop_dates_label_from_seasons_table.php');
    $periods = require database_path('migrations/2026_12_16_220000_add_periods_to_seasons_table.php');

    $dropLabel->down();
    $periods->down();
    expect(Schema::hasColumn('seasons', 'periods'))->toBeFalse()
        ->and(DB::table('seasons')->value('dates_label'))->toBe('');

    $periods->up();
    $dropLabel->up();
    expect(Season::query()->sole()->periods)->toBe([]);
});
