<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Inquiry;

/**
 * Usuwa dane osobowe z zapytań przyjętych co najmniej 90 dni temu (srv-10). Zostaje to, co potrzebne do statystyk.
 */
class AnonymizeInquiries
{
    private const int KEEP_DAYS = 90;

    /** @return int liczba zapytań, z których usunięto dane */
    public function handle(): int
    {
        return Inquiry::query()
            ->whereNull('anonymized_at')
            ->where('created_at', '<=', now()->subDays(self::KEEP_DAYS))
            ->update([
                'name' => null,
                'email' => null,
                'phone' => null,
                'message' => null,
                'vanyard_payload' => null,
                // Vanyard może powtórzyć w komunikacie odrzuconą wartość, np. e-mail.
                'vanyard_message' => null,
                'anonymized_at' => now(),
            ]);
    }
}
