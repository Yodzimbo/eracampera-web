<?php

declare(strict_types=1);

use App\Actions\AnonymizeInquiries;
use App\Actions\FindPublicationGaps;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inquiries:anonymize', function (AnonymizeInquiries $anonymize): void {
    $this->info("Usunięto dane osobowe z zapytań: {$anonymize->handle()}.");
})->purpose('Usuwa dane osobowe z zapytań starszych niż 90 dni')->dailyAt('03:00')->timezone('Europe/Warsaw');

// Nieudane zadania trzymają wyjątek i numer zapytania: znikają po tym samym czasie co dane osobowe (T-09).
Schedule::command('queue:prune-failed --hours='.(Inquiry::PERSONAL_DATA_KEEP_DAYS * 24))->dailyAt('03:00')->timezone('Europe/Warsaw');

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

Artisan::command('site:check', function (FindPublicationGaps $gaps): int {
    $found = $gaps->handle();

    foreach ($found as $area => $items) {
        $this->newLine();
        $this->line("<options=bold>{$area}</>");

        foreach ($items as $item) {
            $this->line("  - {$item}");
        }
    }

    if ($found !== []) {
        $this->newLine();
        $this->error('Strona nie jest gotowa do publikacji. Resztę listy (serwer, kopia, telefon) ma docs/publikacja.md.');

        return 1;
    }

    $this->info('Aplikacja nie widzi braków. Sprawdź jeszcze listę w docs/publikacja.md.');

    return 0;
})->purpose('Pokazuje, czego brakuje do publikacji strony: ustawienia (z logami i adresem Vanyard), dokumenty prawne, dane w panelu, tekst roboczy i dane osobowe po terminie');
