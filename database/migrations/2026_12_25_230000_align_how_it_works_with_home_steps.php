<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * „Jak to działa” ma te same cztery kroki co strona główna, a zwrot kampera i kaucji stoi w części „Po powrocie” (właścicielka, 2026-12-25).
 * Przenosimy obecne teksty, więc zmiany z panelu zostają. Listy z innymi tytułami albo inną liczbą kroków nie ruszamy.
 */
return new class extends Migration
{
    private const array SEVEN = ['Wyślij zapytanie', 'Rezerwacja', 'Przed odbiorem', 'Odbiór i instruktaż', 'W trasie', 'Zwrot kampera', 'Zwrot kaucji'];

    private const array FOUR = ['Wybierasz', 'Rezerwujesz', 'Podpisujesz umowę', 'Ruszasz'];

    /** Od tego zdania w kroku „Ruszasz” zaczyna się dawny krok „W trasie”. */
    private const string ROAD = "\nUbezpieczenie jest w cenie.";

    public function up(): void
    {
        $this->change(function (array $content): array {
            $steps = $content['steps'] ?? [];

            if (array_column($steps, 'title') !== self::SEVEN) {
                return $content;
            }

            [$inquiry, $booking, $before, $pickup, $road] = array_column($steps, 'text');

            return [
                ...$content,
                'steps' => $this->boxes(self::FOUR, [$inquiry, $booking, $before, "{$pickup}\n{$road}"]),
                'after' => array_slice($steps, 5),
            ];
        });
    }

    public function down(): void
    {
        $this->change(function (array $content): array {
            ['steps' => $steps, 'after' => $after] = [...['steps' => [], 'after' => []], ...$content];

            if ([...array_column($steps, 'title'), ...array_column($after, 'title')] !== [...self::FOUR, ...array_slice(self::SEVEN, 5)]) {
                return $content;
            }

            [$inquiry, $booking, $before, $start] = array_column($steps, 'text');
            $road = mb_strpos($start, self::ROAD);

            // Bez tego zdania nie wiadomo, gdzie podzielić tekst, więc zostają cztery kroki.
            if ($road === false) {
                return $content;
            }

            unset($content['after']);

            return [...$content, 'steps' => [
                ...$this->boxes(array_slice(self::SEVEN, 0, 5), [$inquiry, $booking, $before, mb_substr($start, 0, $road), mb_substr($start, $road + 1)]),
                ...$after,
            ]];
        });
    }

    /**
     * @param  list<string>  $titles
     * @param  list<string>  $texts
     * @return list<array{title: string, text: string}>
     */
    private function boxes(array $titles, array $texts): array
    {
        return array_map(fn (string $title, string $text): array => ['title' => $title, 'text' => $text], $titles, $texts);
    }

    /** @param  callable(array<string, mixed>): array<string, mixed>  $change */
    private function change(callable $change): void
    {
        $content = json_decode((string) DB::table('pages')->where('key', 'how_it_works')->value('content'), associative: true, flags: JSON_THROW_ON_ERROR);

        // `updated_at` zostaje, bo mówi, czy ktoś zmieniał stronę w panelu.
        DB::table('pages')->where('key', 'how_it_works')->update(['content' => json_encode($change($content), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]);
    }
};
