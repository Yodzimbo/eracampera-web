<?php

declare(strict_types=1);

use App\Actions\AnonymizeInquiries;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inquiries:anonymize', function (AnonymizeInquiries $anonymize): void {
    $this->info("Usunięto dane osobowe z zapytań: {$anonymize->handle()}.");
})->purpose('Usuwa dane osobowe z zapytań starszych niż 90 dni')->dailyAt('03:00')->timezone('Europe/Warsaw');

Artisan::command('staff:reset-two-factor {email}', function (string $email): int {
    $user = User::query()->where('email', $email)->first();

    if ($user === null) {
        $this->error("Nie ma konta {$email}.");

        return 1;
    }

    $user->saveAppAuthenticationSecret(null);
    $user->saveAppAuthenticationRecoveryCodes(null);
    $this->info("Konto {$email} doda aplikację z kodami przy następnym logowaniu.");

    return 0;
})->purpose('Kasuje drugi składnik logowania, gdy obsługa straciła telefon i kody zapasowe');
