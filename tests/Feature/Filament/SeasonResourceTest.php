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
            ->fillForm(['name' => 'Sezon średni', 'dates_label' => 'kwiecień–maj', 'price_per_day_grosze' => '19.99', 'min_days' => 5])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('seasons', ['name' => 'Sezon średni', 'price_per_day_grosze' => 1999, 'min_days' => 5]);
    });

    it('zapis bez zmian nie rusza ceny', function () {
        $season = Season::factory()->create(['price_per_day_grosze' => 695_00]);

        livewire(EditSeason::class, ['record' => $season->id])
            ->assertFormSet(['price_per_day_grosze' => 695])
            ->call('save')
            ->assertHasNoFormErrors();

        expect($season->refresh()->price_per_day_grosze)->toBe(695_00);
    });

    it('zmiana ceny w panelu od razu zmienia cennik na stronie', function () {
        $season = Season::factory()->create(['price_per_day_grosze' => 400_00]);

        livewire(EditSeason::class, ['record' => $season->id])
            ->fillForm(['price_per_day_grosze' => '450'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/cennik')->assertSeeText("450\u{00A0}zł")->assertDontSeeText("400\u{00A0}zł");
    });

    it('odrzuca błędne dane po polsku', function (array $data, string $field, string $message) {
        Season::factory()->create(['name' => 'Sezon zajęty']);

        livewire(CreateSeason::class)
            ->fillForm([...['name' => 'Nowy', 'dates_label' => 'maj', 'price_per_day_grosze' => '400', 'min_days' => 3], ...$data])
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
    ]);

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
