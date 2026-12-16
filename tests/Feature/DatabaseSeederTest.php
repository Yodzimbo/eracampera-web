<?php

declare(strict_types=1);

use App\Models\CompanySettings;
use App\Models\RentalTerms;
use App\Models\Season;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

it('tworzy dane lokalne i można go uruchomić ponownie', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(Season::query()->ordered()->pluck('name')->all())->toBe(['Sezon niski', 'Sezon średni', 'Sezon wysoki'])
        ->and(User::query()->sole()->is_staff)->toBeTrue()
        ->and(CompanySettings::current()->email)->toBe('kontakt@example.com')
        ->and(RentalTerms::current()->deposit_grosze)->toBe(5000_00);
});

it('nie nadpisuje danych wpisanych w panelu', function () {
    CompanySettings::current()->update(['phone' => '600 100 200']);
    RentalTerms::current()->update(['min_driver_age' => 21]);

    $this->seed(DatabaseSeeder::class);

    expect(CompanySettings::current()->phone)->toBe('600 100 200')
        ->and(CompanySettings::current()->email)->toBeNull()
        ->and(RentalTerms::current()->min_driver_age)->toBe(21)
        ->and(RentalTerms::current()->deposit_grosze)->toBeNull();
});

it('nie tworzy konta ze znanym hasłem poza środowiskiem lokalnym', function () {
    $this->app['env'] = 'production';

    app(DatabaseSeeder::class)->run();

    expect(User::query()->count())->toBe(0);
});
