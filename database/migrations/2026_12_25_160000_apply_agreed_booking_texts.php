<?php

declare(strict_types=1);

use Database\Seeders\FaqItemSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Zasady rezerwacji i odpowiedzi w FAQ ustalone 2026-12-14 i 2026-12-25.
 *
 * FAQ wymieniamy w całości i tylko wtedy, gdy nikt nie zmienił w panelu żadnego pytania. W „Jak to działa” podmieniamy
 * zdania w pierwotnym brzmieniu. `updated_at` strony zostaje, bo mówi, czy ktoś zmieniał ją w panelu.
 */
return new class extends Migration
{
    private const array SENTENCES = [
        "Wysyłamy warunki najmu do przeczytania.\nRezerwację potwierdza zadatek {zadatek} w ciągu {termin_zadatku} od potwierdzenia terminu." => "Wysyłamy cenę i warunki najmu do przeczytania.\nGdy napiszesz, że rezerwujesz, potwierdzamy termin i wstępnie go blokujemy.\nRezerwacja jest pewna po wpłacie zadatku {zadatek}, zwykle w ciągu {termin_zadatku} od potwierdzenia terminu.",
        'Drugi kierowca też musi być wpisany do umowy.' => 'Do umowy wpisujemy do 3 kierowców, bez dopłat.',
        'Możesz jechać po Europie kontynentalnej, do krajów wpisanych w umowie.' => 'Do krajów Unii Europejskiej jedziesz bez dodatkowej zgody. Pozostałe kraje sprawdź w zasadach najmu.',
        'Oddajesz kamper z pełnym bakiem, czystym wnętrzem, pustą i umytą kasetą WC i pustym zbiornikiem wody szarej.' => 'Oddajesz kamper z takim poziomem paliwa jak przy odbiorze, umytymi naczyniami, pustą i umytą kasetą WC i pustym zbiornikiem wody szarej. Zwykłe sprzątanie robimy my.',
    ];

    public function up(): void
    {
        $this->replaceInHowItWorks(self::SENTENCES);

        $faq = DB::table('faq_items');

        if ($faq->exists() && $faq->clone()->whereColumn('updated_at', '!=', 'created_at')->doesntExist()) {
            $faq->delete();
            new FaqItemSeeder()->run();
        }
    }

    /** FAQ zostaje w nowym brzmieniu: poprzednie odpowiedzi są niezgodne z cennikiem. */
    public function down(): void
    {
        $this->replaceInHowItWorks(array_flip(self::SENTENCES));
    }

    /** @param  array<string, string>  $sentences */
    private function replaceInHowItWorks(array $sentences): void
    {
        $content = json_decode((string) DB::table('pages')->where('key', 'how_it_works')->value('content'), associative: true, flags: JSON_THROW_ON_ERROR);

        foreach ($content['steps'] ?? [] as $index => $step) {
            $content['steps'][$index]['text'] = strtr($step['text'], $sentences);
        }

        DB::table('pages')->where('key', 'how_it_works')->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]);
    }
};
