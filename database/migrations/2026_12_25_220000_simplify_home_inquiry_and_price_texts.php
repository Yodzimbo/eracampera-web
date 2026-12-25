<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Ramka zapytania mówi tylko, co zrobić i kiedy przyjdzie odpowiedź, a cennik podaje „ceny z VAT” (właścicielka, 2026-12-25).
 * Podmieniamy tylko pierwotne teksty.
 */
return new class extends Migration
{
    private const string INQUIRY = "Wybierz daty, zostaw telefon lub e-mail.\nOdpowiemy {czas_odpowiedzi} z ceną.";

    /** Pole => [było, jest]. */
    private const array TEXTS = [
        'inquiry_text' => ["Podaj daty i liczbę osób.\nW następnym kroku zostawisz kontakt, a zapytanie trafi prosto do nas.", self::INQUIRY],
        'final_text' => ['Podaj termin, a {czas_odpowiedzi} otrzymasz potwierdzenie dostępności, cenę oraz warunki wynajmu.', self::INQUIRY],
        'pricing_text' => [
            "Cena za dobę zależy od sezonu i jest taka sama dla każdego kampera.\nWszystkie kwoty są brutto.",
            "Cena za dobę zależy od sezonu i jest taka sama dla każdego kampera.\nPodajemy ceny z VAT.",
        ],
    ];

    public function up(): void
    {
        $this->replace(self::TEXTS);
    }

    public function down(): void
    {
        $this->replace(array_map(array_reverse(...), self::TEXTS));
    }

    /** @param  array<string, array<int, string>>  $texts */
    private function replace(array $texts): void
    {
        $content = json_decode((string) DB::table('pages')->where('key', 'home')->value('content'), associative: true, flags: JSON_THROW_ON_ERROR);

        foreach ($texts as $field => [$old, $new]) {
            if (($content[$field] ?? null) === $old) {
                $content[$field] = $new;
            }
        }

        // `updated_at` zostaje, bo mówi, czy ktoś zmieniał stronę w panelu.
        DB::table('pages')->where('key', 'home')->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]);
    }
};
