<?php

declare(strict_types=1);

use App\Data\YearPeriod;
use App\Enums\PageKey;
use App\Enums\PublicationStatus;
use App\Models\Addon;
use App\Models\Camper;
use App\Models\CompanySettings;
use App\Models\IncludedItem;
use App\Models\Page;
use App\Models\RentalTerms;
use App\Models\Season;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PageSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public'));

it('tworzy dane lokalne i można go uruchomić ponownie', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(Season::query()->ordered()->pluck('name')->all())->toBe(['Sezon niski', 'Sezon średni', 'Sezon wysoki'])
        ->and(YearPeriod::gaps(Season::query()->get()->flatMap(fn (Season $season): array => $season->yearPeriods())->all()))->toBe([])
        ->and(IncludedItem::query()->count())->toBe(9)
        ->and(Addon::query()->published()->ordered()->pluck('name')->all())->toBe(['Pościel i ręczniki', 'Rowery'])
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

it('strona główna dostaje obrazki zastępcze, ale nie nadpisują one zdjęć z panelu', function () {
    $this->seed(PageSeeder::class);
    $page = Page::for(PageKey::Home);

    expect($page->photoPaths())->toHaveCount(4);
    Storage::disk('public')->assertExists($page->photoPaths());

    $page->update(['content' => [...$page->content, 'hero_photo' => null]]);
    $this->seed(PageSeeder::class);

    expect(Page::for(PageKey::Home)->photo('hero_photo'))->toBeNull();
});

it('nie nadpisuje danych wpisanych w panelu', function () {
    CompanySettings::current()->update(['phone' => '600 100 200']);
    RentalTerms::current()->update(['min_driver_age' => 21]);
    Season::factory()->create(['name' => 'Sezon niski', 'periods' => [['from' => '12-01', 'to' => '01-31']]]);
    Season::factory()->create(['name' => 'Sezon wysoki']);
    Camper::factory()->create(['slug' => 'baron-65', 'class_key' => 'baron-65', 'units_count' => 4]);

    $this->seed(DatabaseSeeder::class);

    expect(CompanySettings::current()->phone)->toBe('600 100 200')
        ->and(CompanySettings::current()->email)->toBeNull()
        ->and(Season::query()->firstWhere('name', 'Sezon niski')->dates())->toBe('grudzień–styczeń')
        ->and(Season::query()->firstWhere('name', 'Sezon wysoki')->dates())->toBe('15 czerwca – 31 sierpnia, majówka 29 kwietnia – 5 maja')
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
