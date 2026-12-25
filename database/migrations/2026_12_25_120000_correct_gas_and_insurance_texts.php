<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Teksty startowe mówiły o jeździe z otwartym gazem i o zakresie polisy, których nikt nie potwierdził.
 * Podmieniamy tylko zdania w pierwotnym brzmieniu: zmiany z panelu zostają. `updated_at` też zostaje, bo czyta go PageSeeder.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->correctPages();
        $this->correctFaq();
        $this->correctHandbook();

        if (DB::table('included_items')->where('name', 'Ubezpieczenie')->doesntExist()) {
            DB::table('included_items')->where('name', 'Ubezpieczenie OC, AC i assistance')->update(['name' => 'Ubezpieczenie']);
        }
    }

    /** Celowo puste: poprzednie teksty były niepotwierdzone, a rada o gazie mogła być niebezpieczna. */
    public function down(): void {}

    private function correctPages(): void
    {
        $replacements = [
            'OC, AC i assistance są w cenie.' => 'Ubezpieczenie jest w cenie.',
            'ubezpieczenie OC, AC i assistance oraz wyposażenie kempingowe na start' => 'ubezpieczenie i wyposażenie kempingowe na start',
        ];

        foreach (DB::table('pages')->get(['id', 'content']) as $page) {
            $content = $this->decode($page->content);
            $corrected = $content;

            array_walk_recursive($corrected, function (mixed &$value) use ($replacements): void {
                if (is_string($value)) {
                    $value = strtr($value, $replacements);
                }
            });

            if ($corrected !== $content) {
                DB::table('pages')->where('id', $page->id)->update(['content' => $this->encode($corrected)]);
            }
        }
    }

    private function correctFaq(): void
    {
        $replacements = [
            'Ubezpieczenie OC, AC i assistance jest w cenie najmu.' => 'Tak, ubezpieczenie jest w cenie najmu.',
            'Przy szkodzie z AC odpowiadasz' => 'Przy szkodzie odpowiadasz',
            'Ochrona AC nie działa' => 'Ochrona nie działa',
            ' Pomoc drogową, holowanie i auto zastępcze lub hotel zapewnia assistance z polisy.' => '',
        ];

        foreach (DB::table('faq_items')->get(['id', 'question', 'answer']) as $item) {
            $answer = strtr($item->answer, $replacements);

            if ($answer !== $item->answer) {
                DB::table('faq_items')->where('id', $item->id)->update([
                    'question' => $item->question === 'Co obejmuje ubezpieczenie?' ? 'Czy kamper jest ubezpieczony?' : $item->question,
                    'answer' => $answer,
                ]);
            }
        }
    }

    private function correctHandbook(): void
    {
        // Stary tekst fragmentu => fragmenty, które go zastępują.
        $replacements = [
            'Reduktor typu Truma MonoControl CS pozwala jechać z otwartym gazem. Jeśli po wjechaniu w dziurę instalacja odetnie gaz, wciśnij zielony przycisk resetu na reduktorze przy butli.' => [
                ['type' => 'warning', 'title' => 'Kiedy zakręcić gaz', 'text' => 'Zakręć gaz przed jazdą – chyba że przy wydaniu powiedzieliśmy, że instalacja w Twoim kamperze jest przystosowana do jazdy z otwartym gazem. Zakręć go też na czas tankowania paliwa i gazu, na promie i wszędzie, gdzie wymagają tego przepisy lub obsługa.'],
                ['type' => 'warning', 'title' => 'Czujesz gaz? Zrób to od razu', 'text' => "Zgaś wszystkie płomienie, nie pal i nie używaj zapalniczek. Nie włączaj i nie wyłączaj światła ani urządzeń elektrycznych. Zakręć zawór gazu w szafce gazowej. Otwórz okna i drzwi i wyjdź z kampera ze wszystkimi osobami.\nZadzwoń do nas: {telefon_awaryjny}.\nJeśli zapach jest silny albo nie mija, dzwoń na 112. Nie używaj gazu, dopóki instalacja nie zostanie sprawdzona."],
            ],
            'Zabezpiecz miejsce, załóż kamizelki, ustaw trójkąt. Zawsze wezwij policję – notatka jest warunkiem likwidacji szkody z AC. Nie podpisuj oświadczeń o winie, zanim się z nami skontaktujesz.' => [
                ['type' => 'text', 'title' => 'Kolizja / wypadek', 'text' => 'Zabezpiecz miejsce, załóż kamizelki, ustaw trójkąt. Zawsze wezwij policję. Nie podpisuj oświadczeń o winie, zanim się z nami skontaktujesz.'],
            ],
            'Polisa z numerem jest w schowku pasażera – pomoc drogowa, holowanie, auto zastępcze lub hotel na terenie Europy.' => [],
        ];

        foreach (DB::table('handbook_chapters')->get(['id', 'anchor', 'blocks', 'checklist']) as $chapter) {
            $blocks = $this->decode($chapter->blocks);
            $checklist = $this->decode($chapter->checklist);
            $correctedBlocks = [];

            foreach ($blocks as $block) {
                array_push($correctedBlocks, ...($replacements[$block['text']] ?? [$block]));
            }

            $correctedChecklist = $checklist;

            if ($chapter->anchor === 'checklista' && ! str_contains(mb_strtolower(implode(' ', $checklist)), 'gaz')) {
                $correctedChecklist[] = 'Gaz zakręcony, chyba że przy wydaniu ustaliliśmy inaczej.';
            }

            if ($correctedBlocks !== $blocks || $correctedChecklist !== $checklist) {
                DB::table('handbook_chapters')->where('id', $chapter->id)->update([
                    'blocks' => $this->encode($correctedBlocks),
                    'checklist' => $this->encode($correctedChecklist),
                ]);
            }
        }
    }

    /** @return array<mixed> */
    private function decode(string $json): array
    {
        return json_decode($json, associative: true, flags: JSON_THROW_ON_ERROR);
    }

    /** @param array<mixed> $value */
    private function encode(array $value): string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }
};
