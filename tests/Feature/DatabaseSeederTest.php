<?php

declare(strict_types=1);

use App\Enums\PublicationStatus;
use App\Models\Camper;
use App\Models\CompanySettings;
use App\Models\RentalTerms;
use App\Models\Season;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public'));

it('tworzy dane lokalne i można go uruchomić ponownie', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(Season::query()->ordered()->pluck('name')->all())->toBe(['Sezon niski', 'Sezon średni', 'Sezon wysoki'])
        ->and(User::query()->sole()->is_staff)->toBeTrue()
        ->and(CompanySettings::current()->email)->toBe('kontakt@example.com')
        ->and(RentalTerms::current()->deposit_grosze)->toBe(5000_00)
        ->and(Camper::query()->published()->ordered()->get()->pluck('name')->all())->toBe(['Elnagh Baron 573', 'Elnagh Baron 65']);
});

it('dwa jednakowe auta wpisuje jako jeden kamper, a każde zdjęcie ma plik', function () {
    $this->seed(DatabaseSeeder::class);

    $camper = Camper::query()->with('alternative')->where('class_key', 'baron-573')->sole();

    expect($camper->units_count)->toBe(2)
        ->and($camper->alternative->name)->toBe('Elnagh Baron 65')
        ->and($camper->photoPaths())->toHaveCount(7);
    Storage::disk('public')->assertExists($camper->photoPaths());
});

it('nie nadpisuje danych wpisanych w panelu', function () {
    CompanySettings::current()->update(['phone' => '600 100 200']);
    RentalTerms::current()->update(['min_driver_age' => 21]);
    Camper::factory()->create(['slug' => 'baron-65', 'class_key' => 'baron-65', 'units_count' => 4]);

    $this->seed(DatabaseSeeder::class);

    expect(CompanySettings::current()->phone)->toBe('600 100 200')
        ->and(CompanySettings::current()->email)->toBeNull()
        ->and(RentalTerms::current()->min_driver_age)->toBe(21)
        ->and(RentalTerms::current()->deposit_grosze)->toBeNull()
        ->and(Camper::query()->where('slug', 'baron-65')->sole())
        ->units_count->toBe(4)
        ->status->toBe(PublicationStatus::Draft);
});

it('nie tworzy konta ze znanym hasłem poza środowiskiem lokalnym', function () {
    $this->app['env'] = 'production';

    app(DatabaseSeeder::class)->run();

    expect(User::query()->count())->toBe(0);
});
