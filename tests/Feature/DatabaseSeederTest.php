<?php

declare(strict_types=1);

use App\Models\Season;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

it('tworzy dane lokalne i można go uruchomić ponownie', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(Season::query()->ordered()->pluck('name')->all())->toBe(['Sezon niski', 'Sezon średni', 'Sezon wysoki'])
        ->and(User::query()->sole()->is_staff)->toBeTrue();
});

it('nie tworzy konta ze znanym hasłem poza środowiskiem lokalnym', function () {
    $this->app['env'] = 'production';

    app(DatabaseSeeder::class)->run();

    expect(User::query()->count())->toBe(0);
});
