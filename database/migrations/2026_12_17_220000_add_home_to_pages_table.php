<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('pages')->insert(['key' => 'home', 'content' => json_encode($this->content(), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]);
    }

    public function down(): void
    {
        DB::table('pages')->where('key', 'home')->delete();
    }

    /**
     * Zatwierdzone teksty z prototypu. Zdjęcia dodaje obsługa, bo te z prototypu nie mają potwierdzonej licencji.
     *
     * @return array<string, mixed>
     */
    private function content(): array
    {
        return [
            'tagline' => 'Twój wyjazd zaczyna się tutaj.',
            'photos_are_illustrative' => true,
            'intro_title' => 'Kampery czekają w Kamieńcu Wrocławskim, tuż pod Wrocławiem.',
            'intro_text' => 'Na weekend, wakacje albo dłuższą podróż.',
            'inquiry_text' => "Podaj daty i liczbę osób.\nW następnym kroku zostawisz kontakt, a zapytanie trafi prosto do nas.",
            'pricing_text' => "Cena za dobę zależy od sezonu i jest taka sama dla każdego kampera.\nWszystkie kwoty są brutto.",
            'pricing_included' => '<p><strong>W cenie:</strong> ubezpieczenie OC, AC i assistance oraz wyposażenie kempingowe na start.</p><p>Kaucja {kaucja} jest zwrotna.</p>',
            'steps_title' => 'Cztery kroki i ruszasz',
            'steps' => [
                ['title' => 'Wybierasz', 'text' => 'Podajesz termin podróży i wybierasz interesującego Cię kampera.'],
                ['title' => 'Rezerwujesz', 'text' => "{czas_odpowiedzi} otrzymujesz potwierdzenie dostępności, cenę oraz warunki wynajmu.\nOd początku wiesz, jaki kamper na Ciebie czeka i na jakich zasadach go wynajmujesz."],
                ['title' => 'Podpisujesz umowę', 'text' => "Przed rozpoczęciem najmu podpisujemy umowę i potwierdzamy najważniejsze ustalenia dotyczące wyjazdu.\nPrzy wydaniu sporządzamy również protokół zdawczo-odbiorczy pojazdu i przyjmujemy kaucję."],
                ['title' => 'Ruszasz', 'text' => "Odbierasz kampera i Księgę Pokładową.\nKamper gotowy. Ty przygotowany. Teraz trasa należy do Ciebie."],
            ],
            'first_title' => 'Wszystko Ci pokażemy.',
            'first_text' => "Przy odbiorze pokażemy Ci samochód krok po kroku, wyjaśnimy jego obsługę i odpowiemy na pytania.\nPokażemy Ci m.in., jak:",
            'first_items' => ['korzystać z wody', 'podłączyć kampera do 230 V', 'uruchomić ogrzewanie i ciepłą wodę', 'korzystać z lodówki', 'obsługiwać toaletę', 'bezpiecznie korzystać z markizy'],
            'final_kicker' => 'Prosto. Jasno. Po ludzku.',
            'final_title' => 'Gotowy kamper. Gotowy Ty. Czas ruszać.',
            'final_text' => 'Podaj termin, a {czas_odpowiedzi} otrzymasz potwierdzenie dostępności, cenę oraz warunki wynajmu.',
        ];
    }
};
