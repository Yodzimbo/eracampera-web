<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Pest\Browser\Api\AwaitableWebpage;
use PragmaRX\Google2FA\Google2FA;

beforeEach(function () {
    $this->user = User::factory()->staff()->create(['email' => 'obsluga@example.com']);
    // Filament trzyma kody zapasowe jako skróty, jak po ich wygenerowaniu w profilu.
    $this->user->saveAppAuthenticationRecoveryCodes([Hash::make('kod-zapasowy-1'), Hash::make('kod-zapasowy-2')]);
});

/**
 * Loguje e-mailem i hasłem i otwiera krok drugiego składnika.
 */
function panelSecondStep(): AwaitableWebpage
{
    return visit('/admin/login')->resize(1440, 900)
        ->fill('[id="form.email"]', 'obsluga@example.com')
        ->fill('[id="form.password"]', 'password')
        ->click('button[type="submit"]')
        ->assertSee('Zweryfikuj swoją tożsamość');
}

// Scenariusz: .ai/qa/panel/panel-001-kod-odzyskiwania-jednym-kliknieciem.md
it('kod odzyskiwania wpisany z klawiatury loguje po jednym kliknięciu „Potwierdź logowanie” (#112)', function () {
    $page = panelSecondStep()
        ->click('Użyj kodu odzyskiwania')
        ->click('[id="multiFactorChallengeForm.app.recoveryCode"]');

    $page->keys('[id="multiFactorChallengeForm.app.recoveryCode"]', str_split('kod-zapasowy-1'));
    $page->press('Potwierdź logowanie')
        ->assertSee('Wyloguj')
        ->assertPathIs('/admin')
        ->assertNoSmoke();

    // Użyty kod przepada, drugi zostaje.
    expect($this->user->refresh()->getAppAuthenticationRecoveryCodes())->toHaveCount(1);
});

// Scenariusz: .ai/qa/panel/panel-002-zly-kod-odzyskiwania-komunikat.md
it('zły kod odzyskiwania daje komunikat już po pierwszym kliknięciu (#112)', function () {
    $page = panelSecondStep()
        ->click('Użyj kodu odzyskiwania')
        ->click('[id="multiFactorChallengeForm.app.recoveryCode"]');

    $page->keys('[id="multiFactorChallengeForm.app.recoveryCode"]', str_split('kod-zly'));
    $page->press('Potwierdź logowanie')
        ->assertSee('Wprowadzony kod odzyskiwania jest nieprawidłowy.')
        ->assertPathIs('/admin/login');
});

// Scenariusz: .ai/qa/panel/panel-003-kod-z-aplikacji-loguje.md
it('kod z aplikacji nadal loguje do panelu', function () {
    panelSecondStep()
        ->fill('[id="multiFactorChallengeForm.app.code"]', app(Google2FA::class)->getCurrentOtp('JBSWY3DPEHPK3PXP'))
        ->assertSee('Wyloguj')
        ->assertPathIs('/admin');
});
