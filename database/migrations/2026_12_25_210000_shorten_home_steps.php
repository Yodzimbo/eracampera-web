<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Cztery kroki na stronie głównej mają być proste (właścicielka, 2026-12-25). Zmieniamy tylko kroki w pierwotnym brzmieniu.
 */
return new class extends Migration
{
    /** Tytuł kroku => [było, jest]. */
    private const array STEPS = [
        'Rezerwujesz' => [
            "{czas_odpowiedzi} otrzymujesz potwierdzenie dostępności, cenę oraz warunki wynajmu.\nOd początku wiesz, jaki kamper na Ciebie czeka i na jakich zasadach go wynajmujesz.",
            '{czas_odpowiedzi} otrzymujesz od nas potwierdzenie dostępności, cenę oraz warunki najmu.',
        ],
        'Podpisujesz umowę' => [
            "Przed rozpoczęciem najmu podpisujemy umowę i potwierdzamy najważniejsze ustalenia dotyczące wyjazdu.\nPrzy wydaniu sporządzamy również protokół zdawczo-odbiorczy pojazdu i przyjmujemy kaucję.",
            '',
        ],
        'Ruszasz' => [
            "Odbierasz kampera i Księgę Pokładową.\nKamper gotowy. Ty przygotowany. Teraz trasa należy do Ciebie.",
            "Odbierasz kampera i Księgę Pokładową.\nKamper gotowy, Ty gotowy. Trasa należy teraz do Ciebie.",
        ],
    ];

    public function up(): void
    {
        $this->replace(self::STEPS);
    }

    public function down(): void
    {
        $this->replace(array_map(array_reverse(...), self::STEPS));
    }

    /** @param  array<string, array<int, string>>  $steps */
    private function replace(array $steps): void
    {
        $content = json_decode((string) DB::table('pages')->where('key', 'home')->value('content'), associative: true, flags: JSON_THROW_ON_ERROR);

        foreach ($content['steps'] ?? [] as $index => $step) {
            [$old, $new] = $steps[$step['title']] ?? [null, null];

            if ($old !== null && $step['text'] === $old) {
                $content['steps'][$index]['text'] = $new;
            }
        }

        // `updated_at` zostaje, bo mówi, czy ktoś zmieniał stronę w panelu.
        DB::table('pages')->where('key', 'home')->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]);
    }
};
