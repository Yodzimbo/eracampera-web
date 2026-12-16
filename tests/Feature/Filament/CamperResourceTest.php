<?php

declare(strict_types=1);

use App\Enums\BodyType;
use App\Enums\Gearbox;
use App\Enums\PublicationStatus;
use App\Filament\Resources\Campers\Pages\CreateCamper;
use App\Filament\Resources\Campers\Pages\EditCamper;
use App\Filament\Resources\Campers\Pages\ListCampers;
use App\Models\Camper;
use App\Models\User;
use Database\Seeders\CamperSeeder;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

/**
 * Pola wymagane w szkicu.
 *
 * @return array<string, mixed>
 */
function draftData(): array
{
    return [
        'brand' => 'Elnagh', 'model_name' => 'Baron 573', 'slug' => 'baron-573', 'class_key' => 'baron-573',
        'body_type' => BodyType::SemiIntegrated, 'units_count' => 2, 'status' => PublicationStatus::Draft,
    ];
}

/**
 * Pola wymagane do publikacji.
 *
 * @return array<string, mixed>
 */
function publishedData(): array
{
    return [
        ...draftData(),
        'status' => PublicationStatus::Published,
        'main_photo' => ['path' => UploadedFile::fake()->image('kamper.jpg', 3000, 1500), 'alt' => 'Kamper na łące'],
        'seats' => 4, 'sleeps' => 4, 'length_cm' => '7.41',
        'best_for' => ['rodzina z dziećmi'], 'beds_summary' => 'Dwa łóżka z tyłu.',
    ];
}

beforeEach(fn () => Storage::fake('public'));

describe('dostęp', function () {
    it('wysyła niezalogowanych do logowania', function () {
        $this->get('/admin/campers')->assertRedirect('/admin/login');
    });

    it('nie wpuszcza konta spoza obsługi', function () {
        $camper = Camper::factory()->create();
        actingAs(User::factory()->create());

        foreach (['/admin/campers', '/admin/campers/create', "/admin/campers/{$camper->id}/edit"] as $url) {
            $this->get($url)->assertForbidden();
        }
    });

    it('nie pozwala kontu spoza obsługi na żadną operację na kamperach', function () {
        $user = User::factory()->create();
        $camper = Camper::factory()->create();

        foreach (['viewAny', 'create', 'deleteAny', 'reorder'] as $ability) {
            expect($user->can($ability, Camper::class))->toBeFalse();
        }
        foreach (['view', 'update', 'delete'] as $ability) {
            expect($user->can($ability, $camper))->toBeFalse();
        }
    });
});

describe('obsługa', function () {
    beforeEach(function () {
        $this->restoreRepeaterKeys = Repeater::fake();
        actingAs(User::factory()->staff()->create());
    });

    it('widzi kampery z typem, liczbą aut i statusem', function () {
        $camper = Camper::factory()->published()->create([...draftData(), 'status' => PublicationStatus::Published]);

        $this->get('/admin/campers')->assertOk()->assertSeeText('Elnagh Baron 573');
        livewire(ListCampers::class)
            ->assertCanSeeTableRecords([$camper])
            ->assertTableColumnStateSet('units_count', 2, $camper)
            ->assertTableColumnFormattedStateSet('body_type', 'półintegra', $camper)
            ->assertTableColumnFormattedStateSet('status', 'Opublikowany', $camper);
    });

    it('zapisuje szkic z samymi podstawowymi danymi', function () {
        livewire(CreateCamper::class)->fillForm(draftData())->call('create')->assertHasNoFormErrors();

        expect(Camper::query()->sole())
            ->name->toBe('Elnagh Baron 573')
            ->units_count->toBe(2)
            ->status->toBe(PublicationStatus::Draft)
            ->main_photo->toBeNull()
            ->gallery->toBe([])
            ->floor_plan->toBeNull()
            ->living_area->toBeNull()
            ->equipment_inside->toBe([]);
    });

    it('s02-8: nowy kamper z panelu ma wszystkie dane karty', function () {
        $other = Camper::factory()->create();

        livewire(CreateCamper::class)
            ->fillForm([
                ...publishedData(),
                'gallery' => [['path' => [UploadedFile::fake()->image('kuchnia.png', 800, 600)], 'alt' => 'Kuchnia']],
                'floor_plan' => ['path' => UploadedFile::fake()->image('rzut.webp', 475, 250), 'alt' => 'Rzut'],
                'gearbox' => Gearbox::Automatic, 'production_year' => 2024,
                'alternative_question' => 'Potrzebujesz 5 miejsc?', 'alternative_id' => $other->id,
                'living_area' => '<p><strong>stół</strong> z ławką</p>',
                'equipment_inside' => ['garnki, zastawa stołowa i sztućce', 'ogrzewanie'],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $camper = Camper::query()->published()->sole();

        expect($camper)
            ->length_cm->toBe(741)
            ->gearbox->toBe(Gearbox::Automatic)
            ->alternative_id->toBe($other->id)
            ->living_area->toBe('<p><strong>stół</strong> z ławką</p>')
            ->equipment_inside->toBe(['garnki, zastawa stołowa i sztućce', 'ogrzewanie'])
            ->and($camper->main_photo)->toMatchArray(['alt' => 'Kamper na łące', 'width' => 2000, 'height' => 1000])
            ->and($camper->gallery)->toHaveCount(1)
            ->and($camper->gallery[0])->toMatchArray(['alt' => 'Kuchnia', 'width' => 800, 'height' => 600])
            ->and($camper->floor_plan)->toMatchArray(['alt' => 'Rzut', 'width' => 475, 'height' => 250]);
        expect(Storage::disk('public')->allFiles())->toEqualCanonicalizing($camper->photoPaths());
    });

    it('publikacja wymaga danych, bez których karta nie ma sensu', function () {
        livewire(CreateCamper::class)
            ->fillForm([...draftData(), 'status' => PublicationStatus::Published])
            ->call('create')
            ->assertHasFormErrors(['main_photo.path', 'seats', 'sleeps', 'length_cm', 'best_for', 'beds_summary'])
            ->assertHasNoFormErrors(['gearbox', 'production_year', 'floor_plan.path', 'gallery']);

        $this->assertDatabaseCount('campers', 0);
    });

    it('odrzuca błędne dane po polsku', function (array $data, string $field, string $message) {
        Camper::factory()->create(['slug' => 'zajety', 'class_key' => 'zajety']);

        livewire(CreateCamper::class)
            ->fillForm([...draftData(), ...$data])
            ->call('create')
            ->assertHasFormErrors([$field])
            ->assertSee($message);

        $this->assertDatabaseCount('campers', 1);
    })->with([
        'brak modelu' => [['model_name' => ''], 'model_name', 'Uzupełnij pole'],
        'brak klucza klasy' => [['class_key' => ''], 'class_key', 'Uzupełnij pole'],
        'powtórzony klucz klasy' => [['class_key' => 'zajety'], 'class_key', 'już istnieje'],
        'powtórzony adres' => [['slug' => 'zajety'], 'slug', 'już istnieje'],
        'adres z wielką literą i spacją' => [['slug' => 'Baron 573'], 'slug', 'Użyj małych liter'],
        'adres porównania' => [['slug' => 'porownaj'], 'slug', 'zajęty przez inną stronę'],
        'zero aut' => [['units_count' => 0], 'units_count', 'co najmniej 1'],
        'długość w centymetrach' => [['length_cm' => '741'], 'length_cm', 'większe niż 12'],
        'długość co do milimetra' => [['length_cm' => '7.415'], 'length_cm', 'z dokładnością do centymetra'],
        'nieistniejący inny model' => [['alternative_question' => 'A?', 'alternative_id' => 999_999], 'alternative_id', 'z listy'],
        'opis bez zdjęcia' => [['floor_plan' => ['alt' => 'Rzut']], 'floor_plan.path', 'usuń też jego opis'],
        'pytanie bez modelu' => [['alternative_question' => 'Potrzebujesz 5 miejsc?'], 'alternative_id', 'Uzupełnij pole'],
        'zdjęcie bez opisu' => [
            fn () => ['main_photo' => ['path' => UploadedFile::fake()->image('a.jpg'), 'alt' => '']], 'main_photo.alt', 'Uzupełnij pole',
        ],
        'zdjęcie w galerii bez opisu' => [
            fn () => ['gallery' => [['path' => [UploadedFile::fake()->image('a.jpg')], 'alt' => '']]], 'gallery.0.alt', 'Uzupełnij pole',
        ],
        'niedozwolony typ pliku' => [
            fn () => ['main_photo' => ['path' => UploadedFile::fake()->createWithContent('a.svg', '<svg xmlns="http://www.w3.org/2000/svg"/>'), 'alt' => 'Opis']],
            'main_photo.path', 'JPEG, PNG albo WebP.',
        ],
        'za duży plik' => [
            fn () => ['main_photo' => ['path' => UploadedFile::fake()->image('a.jpg')->size(10 * 1024 + 1), 'alt' => 'Opis']],
            'main_photo.path', 'najwyżej 10 MB',
        ],
        'za dużo pikseli' => [
            fn () => ['main_photo' => ['path' => UploadedFile::fake()->image('a.png', 6001, 10), 'alt' => 'Opis']],
            'main_photo.path', '6000 pikseli',
        ],
    ]);

    it('po błędzie jednego zdjęcia pozwala je usunąć i zapisać resztę', function () {
        // Poprawny nagłówek z rozmiarem, a dalej brak obrazu.
        $broken = substr((string) UploadedFile::fake()->image('a.png', 20, 20)->getContent(), 0, 40);

        $form = livewire(CreateCamper::class)
            ->fillForm([...publishedData(), 'floor_plan' => ['path' => UploadedFile::fake()->createWithContent('a.png', $broken), 'alt' => 'Rzut']])
            ->call('create')
            ->assertHasFormErrors(['floor_plan.path'])
            ->assertSee('Nie udało się odczytać zdjęcia');

        $this->assertDatabaseCount('campers', 0);
        expect(Storage::disk('public')->allFiles())->toBe([]);

        $form->fillForm(['floor_plan' => ['path' => null, 'alt' => null]])->call('create')->assertHasNoFormErrors();

        expect(Storage::disk('public')->allFiles())->toBe(Camper::query()->sole()->photoPaths());
    });

    it('nie zapisuje kampera, gdy zdjęcie zniknęło, a opis został', function () {
        $this->seed(CamperSeeder::class);
        $camper = Camper::query()->where('slug', 'baron-65')->sole();

        livewire(EditCamper::class, ['record' => $camper->id])
            ->fillForm(['floor_plan' => ['path' => null]])
            ->call('save')
            ->assertHasFormErrors(['floor_plan.path']);

        expect($camper->refresh()->floor_plan)->not->toBeNull();
        Storage::disk('public')->assertExists($camper->photoPaths());
    });

    it('zapis bez zmian nie rusza danych ani plików', function (string $slug) {
        $this->seed(CamperSeeder::class);
        $camper = Camper::query()->where('slug', $slug)->sole();
        $before = $camper->attributesToArray();

        livewire(EditCamper::class, ['record' => $camper->id])
            ->assertFormSet(['length_cm' => $camper->length_cm / 100])
            ->call('save')
            ->assertHasNoFormErrors();

        expect($camper->refresh()->attributesToArray())->toEqual([...$before, 'updated_at' => $camper->attributesToArray()['updated_at']]);
        Storage::disk('public')->assertExists($camper->photoPaths());
    })->with(['baron-573', 'baron-65']);

    it('podmienione zdjęcie dostaje nowy rozmiar, a stary plik znika', function () {
        $this->seed(CamperSeeder::class);
        $camper = Camper::query()->where('slug', 'baron-65')->sole();
        $path = $camper->main_photo['path'];

        livewire(EditCamper::class, ['record' => $camper->id])
            ->fillForm(['main_photo' => ['path' => null]])
            ->fillForm(['main_photo' => ['path' => [UploadedFile::fake()->image('nowe.jpg', 640, 480)]]])
            ->call('save')
            ->assertHasNoFormErrors();

        expect($camper->refresh()->main_photo)->toMatchArray(['alt' => 'Kamper Elnagh Baron 65 (alkowa) z zewnątrz, na placu', 'width' => 640, 'height' => 480]);
        Storage::disk('public')->assertMissing($path);
        Storage::disk('public')->assertExists($camper->photoPaths());
    });

    it('usunięte zdjęcie i opis znikają razem z plikiem', function () {
        $this->seed(CamperSeeder::class);
        $camper = Camper::query()->where('slug', 'baron-65')->sole();
        $path = $camper->floor_plan['path'];

        livewire(EditCamper::class, ['record' => $camper->id])
            ->fillForm(['floor_plan' => ['path' => null, 'alt' => null]])
            ->call('save')
            ->assertHasNoFormErrors();

        expect($camper->refresh()->floor_plan)->toBeNull();
        Storage::disk('public')->assertMissing($path);
    });

    it('zmienia kolejność galerii i usuwa z niej zdjęcie, także przy drugim zapisie', function () {
        $this->seed(CamperSeeder::class);
        $camper = Camper::query()->where('slug', 'baron-65')->sole();
        $before = $camper->gallery;

        // Prawdziwe klucze pozycji: to po nich panel rozpoznaje zdjęcia.
        ($this->restoreRepeaterKeys)();
        $form = livewire(EditCamper::class, ['record' => $camper->id]);
        $items = $form->get('data.gallery');
        expect(array_is_list($items))->toBeFalse();
        $form->set('data.gallery', array_reverse($items, preserve_keys: true))->call('save')->assertHasNoFormErrors();
        expect($camper->refresh()->gallery)->toEqual(array_reverse($before));

        $form->set('data.gallery', array_slice($items, 1, preserve_keys: true))->call('save')->assertHasNoFormErrors();
        expect($camper->refresh()->gallery)->toEqual(array_slice($before, 1));
        Storage::disk('public')->assertMissing($before[0]['path']);
        Storage::disk('public')->assertExists($camper->photoPaths());
    });

    it('nie przyjmuje ścieżki do pliku innego kampera', function () {
        $other = Camper::factory()->published()->create();
        $camper = Camper::factory()->create();
        Storage::disk('public')->put($other->main_photo['path'], 'plik');

        livewire(EditCamper::class, ['record' => $camper->id])
            ->set('data.main_photo', ['path' => ['x' => $other->main_photo['path']], 'alt' => 'Cudze', 'width' => 1, 'height' => 1])
            ->call('save')
            ->assertHasFormErrors(['main_photo.path']);

        expect($camper->refresh()->main_photo)->toBeNull();
    });

    it('podpowiada wyposażenie z innych kamperów bez powtórzeń', function () {
        Camper::factory()->create(['equipment_outside' => ['markiza', 'kliny']]);
        Camper::factory()->create(['equipment_outside' => ['markiza']]);

        livewire(CreateCamper::class)->assertFormFieldExists(
            'equipment_outside',
            fn (TagsInput $field): bool => $field->getSuggestions() === ['kliny', 'markiza'],
        );
    });

    it('zmienia kolejność kamperów', function () {
        [$first, $second] = Camper::factory()->count(2)->sequence(['position' => 1], ['position' => 2])->create();

        livewire(ListCampers::class)->call('reorderTable', [$second->id, $first->id]);

        expect(Camper::query()->ordered()->pluck('id')->all())->toBe([$second->id, $first->id]);
    });

    it('usuwa kamper', function () {
        $camper = Camper::factory()->create();

        livewire(EditCamper::class, ['record' => $camper->id])->callAction(DeleteAction::class);

        $this->assertModelMissing($camper);
    });
});
