<?php

declare(strict_types=1);

use App\Filament\Resources\Seasons\Pages\CreateSeason;
use App\Filament\Resources\Seasons\Pages\EditSeason;
use App\Filament\Resources\Seasons\Pages\ListSeasons;
use App\Models\Season;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Illuminate\Database\Eloquent\MassAssignmentException;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

describe('dostęp', function () {
    it('wysyła niezalogowanych do logowania', function () {
        $this->get('/admin/seasons')->assertRedirect('/admin/login');
    });

    it('nie wpuszcza konta spoza obsługi', function () {
        actingAs(User::factory()->create())->get('/admin/seasons')->assertForbidden();
    });

    it('nie pozwala kontu spoza obsługi na żadną operację na sezonach', function () {
        $user = User::factory()->create();
        $season = Season::factory()->create();

        foreach (['viewAny', 'create', 'deleteAny', 'reorder'] as $ability) {
            expect($user->can($ability, Season::class))->toBeFalse();
        }
        foreach (['view', 'update', 'delete'] as $ability) {
            expect($user->can($ability, $season))->toBeFalse();
        }
    });

    it('nie nadaje dostępu przez masowe przypisanie pól', function () {
        expect(fn () => new User(['name' => 'Ktoś', 'is_staff' => true]))
            ->toThrow(MassAssignmentException::class);
    });
});

describe('obsługa', function () {
    beforeEach(function () {
        actingAs(User::factory()->staff()->create());
    });

    it('widzi sezony z ceną w złotych', function () {
        $season = Season::factory()->create(['price_per_day_grosze' => 549_99]);

        $this->get('/admin/seasons')->assertOk();
        livewire(ListSeasons::class)
            ->assertCanSeeTableRecords([$season])
            ->assertTableColumnFormattedStateSet('price_per_day_grosze', "549,99\u{00A0}zł", $season);
    });

    it('dodaje sezon, a cena wpisana w złotych trafia do bazy w groszach', function () {
        livewire(CreateSeason::class)
            ->fillForm(['name' => 'Sezon średni', 'periods' => [['from' => '1.04', 'to' => ' 14.6 ']], 'price_per_day_grosze' => '19.99', 'min_days' => 5])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('seasons', ['name' => 'Sezon średni', 'price_per_day_grosze' => 1999, 'min_days' => 5]);
        expect(Season::query()->sole()->periods)->toEqual([['from' => '04-01', 'to' => '06-14']]);
    });

    it('zapisuje okres z nazwą i własnym minimum oraz Wielkanoc', function () {
        livewire(CreateSeason::class)
            ->fillForm(['name' => 'Sezon wysoki', 'periods' => [['from' => '29.04', 'to' => '5.05', 'name' => 'majówka', 'min_days' => 4]], 'includes_easter' => true, 'price_per_day_grosze' => '695', 'min_days' => 7])
            ->call('create')
            ->assertHasNoFormErrors();

        expect(Season::query()->sole())->includes_easter->toBeTrue()
            ->periods->toEqual([['from' => '04-29', 'to' => '05-05', 'name' => 'majówka', 'min_days' => 4]]);
    });

    it('zapis bez zmian nie rusza ceny ani terminów', function () {
        $season = Season::factory()->create(['price_per_day_grosze' => 695_00, 'periods' => [['from' => '11-01', 'to' => '03-31']]]);

        livewire(EditSeason::class, ['record' => $season->id])
            ->assertFormSet(['price_per_day_grosze' => 695])
            ->call('save')
            ->assertHasNoFormErrors();

        expect($season->refresh()->price_per_day_grosze)->toBe(695_00)
            ->and($season->periods)->toEqual([['from' => '11-01', 'to' => '03-31']]);
    });

    it('zmiana ceny w panelu od razu zmienia cennik na stronie', function () {
        $season = Season::factory()->create(['price_per_day_grosze' => 400_00, 'periods' => [['from' => '11-01', 'to' => '03-31']]]);

        livewire(EditSeason::class, ['record' => $season->id])
            ->fillForm(['price_per_day_grosze' => '450'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/cennik')->assertSeeText("450\u{00A0}zł")->assertDontSeeText("400\u{00A0}zł");
    });

    it('odrzuca błędne dane po polsku', function (array $data, string $field, string $message) {
        Season::factory()->create(['name' => 'Sezon zajęty', 'periods' => [['from' => '11-01', 'to' => '03-31']]]);

        livewire(CreateSeason::class)
            ->fillForm([...['name' => 'Nowy', 'periods' => [['from' => '1.05', 'to' => '31.05']], 'price_per_day_grosze' => '400', 'min_days' => 3], ...$data])
            ->call('create')
            ->assertHasFormErrors([$field])
            ->assertSee($message);

        $this->assertDatabaseCount('seasons', 1);
    })->with([
        'brak nazwy' => [['name' => ''], 'name', 'Uzupełnij pole'],
        'powtórzona nazwa' => [['name' => 'Sezon zajęty'], 'name', 'już istnieje'],
        'cena zero' => [['price_per_day_grosze' => '0'], 'price_per_day_grosze', 'co najmniej 1'],
        'ułamek grosza' => [['price_per_day_grosze' => '1.999'], 'price_per_day_grosze', 'miejsc po przecinku'],
        'minimum zero' => [['min_days' => 0], 'min_days', 'co najmniej 1'],
        'własne minimum bez nazwy' => [['periods' => [['from' => '1.05', 'to' => '3.05', 'min_days' => 4]]], 'periods.0.name', 'Uzupełnij pole'],
        'brak terminów' => [['periods' => []], 'periods', 'Uzupełnij pole'],
        'dzień, którego nie ma' => [['periods' => [['from' => '31.04', 'to' => '1.05']]], 'periods.0.from', 'Wpisz dzień i miesiąc'],
        'termin słowem' => [['periods' => [['from' => '1.05', 'to' => 'czerwiec']]], 'periods.0.to', 'Wpisz dzień i miesiąc'],
        'termin innego sezonu' => [['periods' => [['from' => '31.03', 'to' => '30.04']]], 'periods', 'Okres „31 marca – 30 kwietnia” nachodzi na „listopad–marzec” (Sezon zajęty).'],
        'termin innego sezonu jako liczba' => [['periods' => [['from' => 1.11, 'to' => '2.11']]], 'periods', 'nachodzi na „listopad–marzec”'],
        'dwa razy ten sam dzień' => [['periods' => [['from' => '1.05', 'to' => '31.05'], ['from' => '31.05', 'to' => '1.06']]], 'periods', 'nachodzi na „maj” (ten sezon)'],
    ]);

    it('podaje dni, dla których nie ma sezonu', function () {
        livewire(ListSeasons::class)->assertDontSee('Dni bez sezonu');

        $season = Season::factory()->create(['periods' => [['from' => '11-01', 'to' => '03-31'], ['from' => '05-04', 'to' => '10-31']]]);
        livewire(ListSeasons::class)->assertSee('Dni bez sezonu: 1 kwietnia – 3 maja.')->assertSee('listopad–marzec, 4 maja – 31 października');

        $season->update(['periods' => [['from' => '01-01', 'to' => '12-31']]]);
        livewire(ListSeasons::class)->assertDontSee('Dni bez sezonu')->assertSee('cały rok');
    });

    it('zmienia kolejność sezonów', function () {
        [$first, $second] = Season::factory()->count(2)->sequence(['position' => 1], ['position' => 2])->create();

        livewire(ListSeasons::class)->call('reorderTable', [$second->id, $first->id]);

        expect(Season::query()->ordered()->pluck('id')->all())->toBe([$second->id, $first->id]);
    });

    it('usuwa sezon', function () {
        $season = Season::factory()->create();

        livewire(EditSeason::class, ['record' => $season->id])->callAction(DeleteAction::class);

        $this->assertModelMissing($season);
    });
});
