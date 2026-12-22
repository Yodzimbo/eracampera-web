<?php

declare(strict_types=1);

namespace App\Filament\Auth;

use Filament\Auth\MultiFactor\App\AppAuthentication as FilamentAppAuthentication;
use Filament\Forms\Components\OneTimeCodeInput;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Contracts\Auth\Authenticatable;

/**
 * Kod z aplikacji jak w Filament, ale kod odzyskiwania przechodzi za pierwszym kliknięciem (#112).
 *
 * Filament oznacza pole kodu z aplikacji jako wymagane w przeglądarce, dopóki serwer nie dostanie
 * kodu odzyskiwania (wysyła go dopiero po wyjściu z pola). Kliknięcie „Potwierdź logowanie”
 * prosto z pola kodu odzyskiwania trafia więc na blokadę przeglądarki („wypełnij to pole”)
 * i formularz się nie wysyła. Kod z aplikacji nadal jest wymagany, ale sprawdza go już serwer.
 */
class AppAuthentication extends FilamentAppAuthentication
{
    public function getChallengeFormComponents(Authenticatable $user): array
    {
        $components = parent::getChallengeFormComponents($user);

        foreach ($components as $component) {
            if ($component instanceof OneTimeCodeInput) {
                $component->extraInputAttributes(
                    fn (Get $get): array => $get('useRecoveryCode') ? ['required' => false] : [],
                    merge: true,
                );
            }
        }

        return $components;
    }
}
