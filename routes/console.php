<?php

declare(strict_types=1);

use App\Actions\AnonymizeInquiries;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inquiries:anonymize', function (AnonymizeInquiries $anonymize): void {
    $this->info("Usunięto dane osobowe z zapytań: {$anonymize->handle()}.");
})->purpose('Usuwa dane osobowe z zapytań starszych niż 90 dni')->dailyAt('03:00')->timezone('Europe/Warsaw');
