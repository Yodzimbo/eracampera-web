<?php

declare(strict_types=1);

use App\Filament\Resources\CompanySettings\Pages\EditCompanySettings;
use App\Models\CompanySettings;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

describe('dostęp', function () {
    it('wysyła niezalogowanych do logowania', function () {
        $this->get('/admin/company-settings')->assertRedirect('/admin/login');
    });

    it('nie wpuszcza konta spoza obsługi', function () {
        actingAs(User::factory()->create())->get('/admin/company-settings')->assertForbidden();
        livewire(EditCompanySettings::class)->assertForbidden();
    });

    it('odbiera dostęp także otwartemu formularzowi', function () {
        $user = User::factory()->staff()->create();
        actingAs($user);
        $form = livewire(EditCompanySettings::class)->fillForm(['phone' => '600 100 200']);

        $user->forceFill(['is_staff' => false])->save();
        $form->call('save')->assertForbidden();

        expect(CompanySettings::current()->phone)->toBeNull();
    });

    it('obsługa tylko ogląda i zmienia, a konto spoza obsługi nie może nic', function () {
        $settings = CompanySettings::current();
        $staff = User::factory()->staff()->create();
        $user = User::factory()->create();

        foreach (['viewAny' => CompanySettings::class, 'view' => $settings, 'update' => $settings] as $ability => $subject) {
            expect($staff->can($ability, $subject))->toBeTrue()
                ->and($user->can($ability, $subject))->toBeFalse();
        }
        foreach (['create' => CompanySettings::class, 'delete' => $settings, 'deleteAny' => CompanySettings::class, 'reorder' => CompanySettings::class] as $ability => $subject) {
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
        $this->get('/admin/company-settings')->assertOk()->assertSeeText('Dane firmy')->assertSeeText('Telefon awaryjny');
    });

    it('zapisuje wszystkie dane firmy', function () {
        $data = [
            'legal_name' => 'Firma Przykładowa', 'legal_form' => 'spółka cywilna', 'registered_address' => 'ul. Przykładowa 1',
            'nip' => '123-456-78-90', 'regon' => '123456789', 'pickup_address' => 'ul. Przykładowa 2',
            'phone' => '+48 600 100 200', 'email' => 'kontakt@example.com',
            'emergency_phone' => '600100300', 'emergency_phone_is_24h' => true,
            'contact_hours' => 'pn–pt 9–17', 'pickup_hours' => '15:00', 'return_hours' => '11:00', 'response_time' => 'w ciągu 24 godzin',
            'directions' => 'Zjazd z obwodnicy.', 'customer_parking' => 'Przy bazie.', 'map_url' => 'https://example.com/mapa',
            'instagram_url' => 'https://example.com/ig', 'facebook_url' => 'https://example.com/fb', 'google_reviews_url' => 'https://example.com/opinie',
        ];

        livewire(EditCompanySettings::class)
            ->fillForm([...$data, 'inquiry_privacy_notice' => '<p>Dane <strong>chronimy</strong>.</p>'])
            ->call('save')
            ->assertHasNoFormErrors();

        expect(CompanySettings::current()->only(array_keys($data)))->toBe($data)
            ->and(CompanySettings::current()->inquiry_privacy_notice)->toBe('<p>Dane <strong>chronimy</strong>.</p>');
    });

    it('zapisuje niepełne dane, a wyczyszczone pole jest puste', function () {
        CompanySettings::current()->update(['phone' => '600 100 200', 'legal_name' => 'Firma Przykładowa']);

        livewire(EditCompanySettings::class)
            ->assertFormSet(['phone' => '600 100 200'])
            ->fillForm(['phone' => ''])
            ->call('save')
            ->assertHasNoFormErrors();

        expect(CompanySettings::current()->phone)->toBeNull()
            ->and(CompanySettings::current()->legal_name)->toBe('Firma Przykładowa')
            ->and(CompanySettings::current()->inquiry_privacy_notice)->toBeNull();
    });

    it('wyczyszczona klauzula jest pusta, a nie pustym akapitem', function () {
        CompanySettings::current()->update(['inquiry_privacy_notice' => '<p>Dane chronimy.</p>']);

        livewire(EditCompanySettings::class)->fillForm(['inquiry_privacy_notice' => '<p> </p>'])->call('save')->assertHasNoFormErrors();

        expect(CompanySettings::current()->inquiry_privacy_notice)->toBeNull();
    });

    it('przyjmuje różne zapisy tej samej wartości', function (string $field, string $value) {
        livewire(EditCompanySettings::class)->fillForm([$field => " {$value} "])->call('save')->assertHasNoFormErrors();

        expect(CompanySettings::current()->{$field})->toBe($value);
    })->with([
        ['phone', '600100200'],
        ['phone', '71 600 10 20'],
        ['phone', '+48 600-100-200'],
        ['phone', '+49 (30) 1234567'],
        ['nip', '1234567890'],
        ['nip', '123-45-67-890'],
        ['nip', '123 456 78 90'],
        ['regon', '12345678901234'],
        ['email', 'kontakt@example.com'],
        ['map_url', 'https://example.com/'.str_repeat('a', 1000)],
    ]);

    it('s00-6: zmiana telefonu w panelu zmienia go na wszystkich stronach', function () {
        CompanySettings::current()->update(['phone' => '600 100 200']);

        livewire(EditCompanySettings::class)->fillForm(['phone' => '600 999 888'])->call('save')->assertHasNoFormErrors();

        foreach (['/', '/cennik', '/strona-ktorej-nie-ma'] as $path) {
            $this->get($path)->assertSeeText('600 999 888')->assertDontSeeText('600 100 200');
        }
    });

    it('odrzuca błędne dane po polsku', function (string $field, string $value, string $message) {
        livewire(EditCompanySettings::class)
            ->fillForm([$field => $value])
            ->call('save')
            ->assertHasFormErrors([$field])
            ->assertSee($message);

        expect(CompanySettings::current()->{$field})->toBeNull();
    })->with([
        'telefon słowem' => ['phone', 'zadzwoń', 'Wpisz 9 cyfr'],
        'za krótki telefon' => ['emergency_phone', '600 100', 'Wpisz 9 cyfr'],
        'polski numer bez jednej cyfry' => ['phone', '+48 600 100 20', 'Wpisz 9 cyfr'],
        'polski numer z dodatkową cyfrą' => ['phone', '+48 600 100 2000', 'Wpisz 9 cyfr'],
        'kierunkowy bez numeru' => ['phone', '+1 -------', 'Wpisz 9 cyfr'],
        'e-mail bez domeny' => ['email', 'kontakt', 'Wpisz poprawny adres e-mail'],
        'za krótki NIP' => ['nip', '123', 'NIP ma 10 cyfr'],
        'REGON z literą' => ['regon', '12345678X', 'REGON ma 9 albo 14 cyfr'],
        'skrypt zamiast linku' => ['instagram_url', 'javascript:alert(1)', 'Wpisz pełny adres'],
        'link bez https' => ['map_url', 'example.com', 'Wpisz pełny adres'],
    ]);
});
