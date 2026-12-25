<?php

declare(strict_types=1);

use App\Enums\PetPolicy;
use App\Filament\Resources\RentalTerms\Pages\EditRentalTerms;
use App\Models\RentalTerms;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

describe('dostęp', function () {
    it('wysyła niezalogowanych do logowania', function () {
        $this->get('/admin/rental-terms')->assertRedirect('/admin/login');
    });

    it('nie wpuszcza konta spoza obsługi', function () {
        actingAs(User::factory()->create())->get('/admin/rental-terms')->assertForbidden();
        livewire(EditRentalTerms::class)->assertForbidden();
    });

    it('obsługa tylko ogląda i zmienia, a konto spoza obsługi nie może nic', function () {
        $terms = RentalTerms::current();
        $staff = User::factory()->staff()->create();
        $user = User::factory()->create();

        foreach (['viewAny' => RentalTerms::class, 'view' => $terms, 'update' => $terms] as $ability => $subject) {
            expect($staff->can($ability, $subject))->toBeTrue()
                ->and($user->can($ability, $subject))->toBeFalse();
        }
        foreach (['create' => RentalTerms::class, 'delete' => $terms, 'deleteAny' => RentalTerms::class, 'reorder' => RentalTerms::class] as $ability => $subject) {
            expect($staff->can($ability, $subject))->toBeFalse()
                ->and($user->can($ability, $subject))->toBeFalse();
        }
    });
});

describe('obsługa', function () {
    beforeEach(function () {
        actingAs(User::factory()->staff()->create());
    });

    it('otwiera formularz prosto z menu panelu', function () {
        $this->get('/admin/rental-terms')->assertOk()->assertSeeText('Warunki najmu')->assertSeeText('Minimalny wiek');
    });

    it('zapisuje warunki, a kwoty w złotych trafiają do bazy w groszach', function () {
        livewire(EditRentalTerms::class)
            ->fillForm([
                'min_driver_age' => 25, 'min_license_years' => 3,
                'deposit_grosze' => '5000', 'deposit_method' => 'przelew', 'deposit_return_days' => 7, 'deposit_settlement_days' => 14,
                'damage_excess_grosze' => '4999.99', 'advance_percent' => 30, 'advance_due_days' => 3, 'balance_due_days' => 14,
                'service_fee_grosze' => '0', 'custom_quote_after_days' => 21, 'mileage_limit' => 'bez limitu',
                'excluded_countries' => ['Ukraina', 'Białoruś'],
                'cancellation_tiers' => [['days_before' => 30, 'retained_percent' => 0], ['days_before' => 0, 'retained_percent' => 100]],
                'extra_charges' => [['name' => 'Spóźnienie', 'amount_grosze' => '150.50', 'unit' => 'za godzinę', 'action' => 'Oddajesz kampera na czas']],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $terms = RentalTerms::current();

        expect($terms->min_driver_age)->toBe(25)
            ->and($terms->deposit_grosze)->toBe(5000_00)
            ->and($terms->damage_excess_grosze)->toBe(4999_99)
            ->and($terms->balance_due_days)->toBe(14)
            ->and($terms->service_fee_grosze)->toBe(0)
            ->and($terms->custom_quote_after_days)->toBe(21)
            ->and($terms->pet_policy)->toBeNull()
            ->and($terms->excluded_countries)->toBe(['Ukraina', 'Białoruś'])
            ->and($terms->cancellation_tiers)->toEqual([['days_before' => 30, 'retained_percent' => 0], ['days_before' => 0, 'retained_percent' => 100]])
            ->and($terms->extra_charges)->toEqual([['name' => 'Spóźnienie', 'amount_grosze' => 150_50, 'unit' => 'za godzinę', 'action' => 'Oddajesz kampera na czas']]);
    });

    it('zapis bez zmian nie rusza danych', function () {
        RentalTerms::current()->update([
            'deposit_grosze' => 5000_00, 'pet_policy' => PetPolicy::WithConsent, 'pet_fee_grosze' => 100_00,
            'extra_charges' => [['name' => 'Spóźnienie', 'amount_grosze' => 150_00, 'unit' => null, 'action' => null]],
        ]);
        $before = RentalTerms::current()->attributesToArray();

        livewire(EditRentalTerms::class)->assertFormSet(['deposit_grosze' => 5000])->call('save')->assertHasNoFormErrors();

        expect(collect(RentalTerms::current()->attributesToArray())->except('updated_at')->all())
            ->toEqual(collect($before)->except('updated_at')->all());
    });

    it('opłata za zwierzę jest tylko przy zgodzie i znika razem z nią', function (?PetPolicy $newPolicy) {
        livewire(EditRentalTerms::class)
            ->assertFormFieldHidden('pet_fee_grosze')
            ->fillForm(['pet_policy' => PetPolicy::WithConsent])
            ->assertFormFieldVisible('pet_fee_grosze')
            ->fillForm(['pet_fee_grosze' => '100'])
            ->call('save')
            ->assertHasNoFormErrors();

        expect(RentalTerms::current()->pet_policy)->toBe(PetPolicy::WithConsent)
            ->and(RentalTerms::current()->pet_fee_grosze)->toBe(100_00);

        livewire(EditRentalTerms::class)->fillForm(['pet_policy' => $newPolicy])->call('save')->assertHasNoFormErrors();

        expect(RentalTerms::current()->pet_policy)->toBe($newPolicy)
            ->and(RentalTerms::current()->pet_fee_grosze)->toBeNull();
    })->with(['bez zwierząt' => PetPolicy::NotAllowed, 'jeszcze nie ustalone' => null]);

    it('odrzuca błędne dane po polsku', function (array $data, string $field, string $message) {
        livewire(EditRentalTerms::class)
            ->fillForm($data)
            ->call('save')
            ->assertHasFormErrors([$field])
            ->assertSee($message);

        expect(RentalTerms::current()->updated_at)->toBeNull();
    })->with([
        'kierowca bez prawa jazdy' => [['min_driver_age' => 17], 'min_driver_age', 'co najmniej 18'],
        'zadatek ponad 100%' => [['advance_percent' => 101], 'advance_percent', 'nie może być większe niż 100'],
        'ujemna kaucja' => [['deposit_grosze' => '-1'], 'deposit_grosze', 'co najmniej 0'],
        'kwota z dodatkowymi zerami' => [['deposit_grosze' => '50000000'], 'deposit_grosze', 'nie może być większe niż 100000'],
        'opłata bez kwoty' => [['extra_charges' => [['name' => 'Spóźnienie', 'amount_grosze' => null, 'unit' => null]]], 'extra_charges.0.amount_grosze', 'Uzupełnij pole'],
        'powtórzony próg' => [
            ['cancellation_tiers' => [['days_before' => 30, 'retained_percent' => 0], ['days_before' => 30, 'retained_percent' => 50]]],
            'cancellation_tiers.1.days_before', 'się powtarza',
        ],
        'mniejsza strata przy późniejszej rezygnacji' => [
            ['cancellation_tiers' => [['days_before' => 30, 'retained_percent' => 100], ['days_before' => 0, 'retained_percent' => 0]]],
            'cancellation_tiers', 'Im bliżej odbioru',
        ],
        'progi, które nie obejmują ostatnich dni' => [
            ['cancellation_tiers' => [['days_before' => 30, 'retained_percent' => 0]]],
            'cancellation_tiers', 'Dodaj próg „0 dni”',
        ],
    ]);
});
