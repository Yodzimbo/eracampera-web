<?php

declare(strict_types=1);

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

dataset('tabele z jednym rekordem', [
    'dane firmy' => ['company_settings', '2026_12_16_180000_create_company_settings_table'],
    'warunki najmu' => ['rental_terms', '2026_12_16_180001_create_rental_terms_table'],
]);

it('baza nie przyjmuje drugiego rekordu', function (string $table) {
    expect(DB::table($table)->count())->toBe(1)
        ->and(fn () => DB::table($table)->insert(['id' => 2]))->toThrow(QueryException::class);
})->with('tabele z jednym rekordem');

it('migrację da się cofnąć i uruchomić ponownie', function (string $table, string $file) {
    $migration = require database_path("migrations/{$file}.php");

    $migration->down();
    expect(Schema::hasTable($table))->toBeFalse();

    $migration->up();
    expect(DB::table($table)->pluck('id')->all())->toBe([1]);
})->with('tabele z jednym rekordem');
