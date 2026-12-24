<?php

declare(strict_types=1);

use App\Models\Camper;
use App\Models\User;
use Database\Seeders\CamperSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    // Osobny adres plików: testy nie ruszają zdjęć z lokalnej bazy i nie potrzebują `storage:link`.
    Storage::fake('public', ['url' => '/pliki-testowe']);
    Route::get('/pliki-testowe/{path}', fn (string $path) => Storage::disk('public')->response($path))->where('path', '.*');

    // Dysk, na który Livewire w testach odkłada wysyłane pliki.
    Storage::fake('tmp-for-tests');

    $this->seed(CamperSeeder::class);
    actingAs(User::factory()->staff()->create());
});

// Scenariusz: .ai/qa/panel/panel-005-duze-zdjecie-z-telefonu.md
it('obsługa dodaje do kampera duże zdjęcie z telefonu', function () {
    $camper = Camper::factory()->create();
    // Panel rozpoznaje typ po rozszerzeniu, a plik tymczasowy go nie ma.
    $photo = UploadedFile::fake()->image('telefon.jpg', 2400, 1800)->move(storage_path('framework/testing'), 'telefon.jpg');

    visit("/admin/campers/{$camper->id}/edit")->resize(1440, 900)
        ->assertSee("Edytuj {$camper->model_name}")
        ->attach(panelFileInput('main_photo.path'), $photo->getPathname())
        ->assertSee('Przesłano')
        ->fill('[id="form.main_photo.alt"]', 'Kamper na łące')
        ->press('Zapisz')
        ->assertSee('Zapisano zmiany');

    expect($camper->refresh()->main_photo)->toMatchArray(['alt' => 'Kamper na łące', 'width' => 2000, 'height' => 1500]);
    Storage::disk('public')->assertExists($camper->photoPaths());
});

it('obsługa usuwa rzut razem z opisem', function () {
    $camper = Camper::query()->where('slug', 'baron-573')->sole();

    visit("/admin/campers/{$camper->id}/edit")->resize(1440, 900)
        ->assertSee('baron573-rzut.svg')
        ->click('[wire\\:key*="floor_plan.path"] .filepond--action-remove-item')
        ->assertDontSee('baron573-rzut.svg')
        ->fill('[id="form.floor_plan.alt"]', '')
        ->press('Zapisz')
        ->assertSee('Zapisano zmiany');

    expect($camper->refresh()->floor_plan)->toBeNull();
});

it('panel kamperów działa na telefonie i komputerze bez przewijania w bok i bez błędów', function (int $width) {
    $id = Camper::query()->where('slug', 'baron-573')->value('id');

    foreach (['/admin/campers' => 'Elnagh Baron 65', "/admin/campers/{$id}/edit" => 'Wyposażenie w cenie'] as $url => $text) {
        $page = visit($url)->resize($width, 900);

        $page->assertSee($text)->assertNoSmoke();
        expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width);
    }
})->with([390, 1440]);
