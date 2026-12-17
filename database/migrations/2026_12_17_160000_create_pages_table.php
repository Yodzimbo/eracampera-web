<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table): void {
            $table->id();
            $table->string('key', 30)->unique();
            $table->jsonb('content')->default('{}');
            $table->string('seo_title')->nullable();
            $table->string('seo_description')->nullable();
            $table->timestamps();
        });

        foreach ($this->content() as $key => $content) {
            DB::table('pages')->insert(['key' => $key, 'content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]);
        }

        Schema::table('rental_terms', function (Blueprint $table): void {
            $table->jsonb('pickup_documents')->default('[]');
        });
    }

    public function down(): void
    {
        Schema::table('rental_terms', fn (Blueprint $table) => $table->dropColumn('pickup_documents'));
        Schema::dropIfExists('pages');
    }

    /**
     * Zatwierdzone teksty z prototypu. Zdanie ze zmienną bez wartości się nie pokazuje.
     *
     * @return array<string, array<string, mixed>>
     */
    private function content(): array
    {
        return [
            'how_it_works' => [
                'intro' => 'Wynajem kampera w EraCampera to kilka prostych kroków. Poniżej znajdziesz wszystko po kolei – także to, co zabrać ze sobą, a co czeka już w kamperze.',
                'steps' => [
                    ['title' => 'Wyślij zapytanie', 'text' => "Napisz lub zadzwoń: podaj termin, liczbę osób i kamper, który Cię interesuje.\nSprawdzimy dostępność i odpowiemy {czas_odpowiedzi}."],
                    ['title' => 'Rezerwacja', 'text' => "Wysyłamy warunki najmu do przeczytania.\nRezerwację potwierdza zadatek {zadatek} w ciągu {termin_zadatku} od potwierdzenia terminu.\nPozostałe {doplata} płacisz najpóźniej {termin_doplaty} przed odbiorem."],
                    ['title' => 'Przed odbiorem', 'text' => "Kaucję {kaucja} wpłacasz najpóźniej w dniu odbioru.\nZabierz {dokumenty}.\nDrugi kierowca też musi być wpisany do umowy."],
                    ['title' => 'Odbiór i instruktaż', 'text' => "Odbierasz kamper w Kamieńcu Wrocławskim.\nGodziny wydania: {godziny_wydania}.\nRazem sprawdzamy stan auta, podpisujemy protokół i pokazujemy, jak działają woda, gaz, prąd, toaleta i markiza."],
                    ['title' => 'W trasie', 'text' => "OC, AC i assistance są w cenie.\nW razie awarii najpierw dzwonisz: {telefon_awaryjny} – naprawy tylko po naszej zgodzie.\nMożesz jechać po Europie kontynentalnej, do krajów wpisanych w umowie."],
                    ['title' => 'Zwrot kampera', 'text' => "Wracasz do Kamieńca Wrocławskiego.\nGodziny zwrotu: {godziny_zwrotu}.\nOddajesz kamper z pełnym bakiem, czystym wnętrzem, pustą i umytą kasetą WC i pustym zbiornikiem wody szarej.\nRazem oglądamy auto i podpisujemy protokół."],
                    ['title' => 'Zwrot kaucji', 'text' => "Gdy protokół jest bez uwag, kaucja wraca w ciągu {zwrot_kaucji}.\nJeśli trzeba coś rozliczyć – w ciągu {rozliczenie_kaucji}, a Ty dostajesz wyliczenie potrąceń."],
                ],
                'packing' => [
                    '{dokumenty}', 'Pościel i ręczniki – jeśli nie zamawiasz ich u nas', 'Ubrania na zmienną pogodę i wygodne buty',
                    'Jedzenie i napoje na pierwszy dzień', 'Ładowarki do telefonu', 'Leki i podręczna apteczka osobista',
                    'Woda butelkowana do picia – woda ze zbiornika kampera jest tylko do mycia',
                ],
            ],
            'about' => [
                'intro' => 'Wypożyczalnia kamperów spod Wrocławia.',
                'who_text' => '<p>EraCampera to wypożyczalnia kamperów z Kamieńca Wrocławskiego – miejscowości tuż pod Wrocławiem.</p>'
                    .'<p>Mamy własne kampery: {liczba_aut}, {liczba_modeli}. Nie pośredniczymy w wynajmie cudzych aut.</p>'
                    .'<p>Wynajmujemy przez cały rok. Ceny zależą od sezonu, a warunki – wiek kierowcy, prawo jazdy, kaucję i to, co jest w cenie – podajemy na stronie, zanim zapytasz o termin.</p>',
                'values' => [
                    ['title' => 'Własna flota', 'text' => '{liczba_aut}, za które odpowiadamy od wydania do zwrotu.'],
                    ['title' => 'Gotowe do drogi', 'text' => 'Stolik i krzesła, kuchnia z naczyniami, markiza, bagażnik rowerowy, kable i chemia WC w standardzie.'],
                    ['title' => 'Jasne zasady', 'text' => "Kierowca ma co najmniej {wiek_kierowcy}.\nPrawo jazdy kat. B ma co najmniej {staz_prawa_jazdy}.\nKaucja: {kaucja}.\nUbezpieczenie jest w cenie.\nBez niespodzianek."],
                ],
            ],
            'contact' => [
                'intro' => "Napisz, zadzwoń albo wypełnij formularz.\nPodaj termin i kamper, który Cię interesuje.\nSprawdzimy dostępność i odpiszemy {czas_odpowiedzi}.",
            ],
        ];
    }
};
