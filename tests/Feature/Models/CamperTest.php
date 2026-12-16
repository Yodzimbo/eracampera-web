<?php

declare(strict_types=1);

use App\Models\Camper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * @return array{path: string, alt: string, width: int, height: int}
 */
function storedPhoto(string $name): array
{
    Storage::disk('public')->put("campers/{$name}.webp", 'plik');

    return ['path' => "campers/{$name}.webp", 'alt' => "Opis {$name}", 'width' => 100, 'height' => 50];
}

beforeEach(fn () => Storage::fake('public'));

it('migrację da się cofnąć i uruchomić ponownie', function () {
    $migration = require database_path('migrations/2026_12_16_200000_create_campers_table.php');

    $migration->down();
    expect(Schema::hasTable('campers'))->toBeFalse();

    $migration->up();
    expect(Schema::hasTable('campers'))->toBeTrue();
});

it('baza nie przyjmuje powtórzonego adresu ani klucza klasy', function (string $column) {
    Camper::factory()->create([$column => 'baron-573']);

    Camper::factory()->create([$column => 'baron-573']);
})->with(['slug', 'class_key'])->throws(UniqueConstraintViolationException::class);

it('szkic nie należy do opublikowanych, a kolejność ustala obsługa', function () {
    Camper::factory()->create();
    $second = Camper::factory()->published()->create(['position' => 2]);
    $first = Camper::factory()->published()->create(['position' => 1]);

    expect(Camper::query()->published()->ordered()->pluck('id')->all())->toBe([$first->id, $second->id]);
});

it('nowy kamper trafia na koniec listy', function () {
    $first = Camper::factory()->create(['position' => 7]);
    $second = Camper::factory()->create(['position' => null]);

    expect(Camper::query()->ordered()->pluck('id')->all())->toBe([$first->id, $second->id])
        ->and($second->position)->toBe(8);
});

it('zmiana kampera wczytanego bez zdjęć ich nie kasuje', function () {
    $photo = storedPhoto('glowne');
    $camper = Camper::factory()->create(['main_photo' => $photo]);

    Model::preventAccessingMissingAttributes(false);
    Camper::query()->select('id', 'position')->find($camper->id)->update(['position' => 5]);
    Model::preventAccessingMissingAttributes();

    expect($camper->refresh()->main_photo)->toEqual($photo);
    Storage::disk('public')->assertExists($photo['path']);
});

it('usunięcie kampera czyści odwołanie do niego razem z pytaniem', function () {
    $alternative = Camper::factory()->create();
    $camper = Camper::factory()->create(['alternative_question' => 'Potrzebujesz 5 miejsc?', 'alternative_id' => $alternative->id]);

    $alternative->delete();

    expect($camper->refresh())->alternative_id->toBeNull()->alternative_question->toBeNull();
});

it('usuwa z dysku tylko pliki zdjęć, których kamper już nie używa', function () {
    $other = Camper::factory()->create(['main_photo' => storedPhoto('inny')]);
    $camper = Camper::factory()->create([
        'main_photo' => storedPhoto('glowne'),
        'floor_plan' => storedPhoto('rzut'),
        'gallery' => [storedPhoto('kuchnia'), storedPhoto('lazienka')],
    ]);

    $camper->update(['main_photo' => storedPhoto('nowe'), 'gallery' => [$camper->gallery[1]]]);

    Storage::disk('public')->assertMissing(['campers/glowne.webp', 'campers/kuchnia.webp']);
    Storage::disk('public')->assertExists(['campers/nowe.webp', 'campers/rzut.webp', 'campers/lazienka.webp']);

    $camper->delete();

    expect(Storage::disk('public')->allFiles())->toBe($other->photoPaths());
});

it('nie usuwa plików, gdy zmiana w bazie została wycofana', function () {
    $camper = Camper::factory()->create(['main_photo' => storedPhoto('glowne')]);

    DB::beginTransaction();
    $camper->delete();
    DB::rollBack();

    Storage::disk('public')->assertExists('campers/glowne.webp');
});
