<?php

declare(strict_types=1);

use App\Enums\LegalDocumentKey;
use App\Models\LegalDocument;
use App\Models\User;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Hash;
use PragmaRX\Google2FA\Google2FA;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\artisan;
use function Pest\Livewire\livewire;

it('konto bez aplikacji z kodami musi ją dodać, zanim zobaczy panel', function () {
    actingAs(User::factory()->staff()->withoutTwoFactor()->create());

    $this->get('/admin')->assertRedirect(Filament::getSetUpRequiredMultiFactorAuthenticationUrl());
});

it('konto bez aplikacji z kodami nie widzi też podglądu dokumentu, który nie jest stroną panelu', function () {
    actingAs(User::factory()->staff()->withoutTwoFactor()->create());

    $this->get(route('filament.admin.legal-documents.preview', LegalDocument::for(LegalDocumentKey::PrivacyPolicy)))
        ->assertRedirect(Filament::getSetUpRequiredMultiFactorAuthenticationUrl());
});

it('konto z aplikacją z kodami widzi panel i może zmienić drugi składnik w profilu', function () {
    actingAs(User::factory()->staff()->create());

    $this->get('/admin')->assertOk();
    $this->get('/admin/profile')->assertOk()->assertSeeText('Aplikacja uwierzytelniająca');
});

it('samo hasło nie wpuszcza do panelu, hasło i kod z aplikacji tak', function () {
    $user = User::factory()->staff()->create(['email' => 'obsluga@example.com']);

    $login = livewire(Login::class)
        ->fillForm(['email' => 'obsluga@example.com', 'password' => 'password'])
        ->call('authenticate')
        ->assertHasNoFormErrors();

    expect(auth()->check())->toBeFalse();

    $login->set('data.multiFactor.app.code', '000000')->call('authenticate');
    expect(auth()->check())->toBeFalse();

    $login->set('data.multiFactor.app.code', app(Google2FA::class)->getCurrentOtp('JBSWY3DPEHPK3PXP'))
        ->call('authenticate')
        ->assertRedirect('/admin');

    expect(auth()->id())->toBe($user->id);
});

/**
 * Czy pierwsze pole kodu z aplikacji ma w HTML atrybut `required` (sam atrybut, nie `aria-required`).
 */
function appCodeInputIsRequired(string $html): bool
{
    preg_match('/<input[^>]*id="multiFactorChallengeForm\.app\.code"[^>]*>/', $html, $matches);
    expect($matches)->not->toBeEmpty();

    return preg_match('/\srequired(?=[\s=>\/])/', $matches[0]) === 1;
}

it('kod odzyskiwania loguje, bo kod z aplikacji przestaje być wymagany w przeglądarce (#112)', function () {
    $user = User::factory()->staff()->create(['email' => 'obsluga@example.com']);
    $user->saveAppAuthenticationRecoveryCodes([Hash::make('kod-zapasowy-1'), Hash::make('kod-zapasowy-2')]);

    $login = livewire(Login::class)
        ->fillForm(['email' => 'obsluga@example.com', 'password' => 'password'])
        ->call('authenticate');

    expect(appCodeInputIsRequired($login->html()))->toBeTrue();

    // Przeglądarka nie zatrzyma kliknięcia „Potwierdź logowanie” na pustym kodzie z aplikacji.
    $login->set('data.multiFactor.app.useRecoveryCode', true);
    expect(appCodeInputIsRequired($login->html()))->toBeFalse();

    // Pusty formularz nadal nie przechodzi: kodu z aplikacji pilnuje serwer.
    $login->call('authenticate')->assertHasErrors(['data.multiFactor.app.code' => 'required']);
    expect(auth()->check())->toBeFalse();

    $login->set('data.multiFactor.app.recoveryCode', 'kod-zly')->call('authenticate')
        ->assertHasErrors(['data.multiFactor.app.recoveryCode']);
    expect(auth()->check())->toBeFalse();

    $login->set('data.multiFactor.app.recoveryCode', 'kod-zapasowy-1')->call('authenticate')
        ->assertRedirect('/admin');
    expect(auth()->id())->toBe($user->id)
        ->and($user->refresh()->getAppAuthenticationRecoveryCodes())->toHaveCount(1);
});

it('wartości drugiego składnika są w bazie zaszyfrowane', function () {
    $user = User::factory()->staff()->create();
    $user->saveAppAuthenticationRecoveryCodes(['kod-zapasowy']);

    $row = DB::table('users')->where('id', $user->id)->first();

    expect($row->app_authentication_secret)->not->toContain('JBSWY3DPEHPK3PXP')
        ->and($row->app_authentication_recovery_codes)->not->toContain('kod-zapasowy')
        ->and($user->fresh()->toArray())->not->toHaveKeys(['app_authentication_secret', 'app_authentication_recovery_codes']);
});

it('polecenie kasuje drugi składnik konta, które straciło telefon i kody zapasowe', function () {
    $user = User::factory()->staff()->create(['email' => 'obsluga@example.com']);
    $user->saveAppAuthenticationRecoveryCodes(['kod-zapasowy']);

    artisan('staff:reset-two-factor', ['email' => 'obsluga@example.com'])
        ->expectsOutput('Konto obsluga@example.com doda aplikację z kodami przy następnym logowaniu.')
        ->assertSuccessful();

    $user->refresh();
    expect($user->getAppAuthenticationSecret())->toBeNull()
        ->and($user->getAppAuthenticationRecoveryCodes())->toBeNull();
});

it('polecenie zgłasza nieznane konto', function () {
    artisan('staff:reset-two-factor', ['email' => 'nikt@example.com'])
        ->expectsOutput('Nie ma konta nikt@example.com.')
        ->assertFailed();
});
