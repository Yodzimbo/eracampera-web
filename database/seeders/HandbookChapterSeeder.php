<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\HandbookBlockType;
use App\Enums\PublicationStatus;
use App\Models\HandbookChapter;
use Illuminate\Database\Seeder;

/**
 * Rozdziały z prototypu. Gdy w bazie coś już jest, nic nie dodajemy.
 */
class HandbookChapterSeeder extends Seeder
{
    public function run(): void
    {
        if (HandbookChapter::query()->exists()) {
            return;
        }

        foreach ($this->chapters() as $anchor => $chapter) {
            HandbookChapter::query()->create([
                'anchor' => $anchor,
                'title' => $chapter['title'],
                'short_title' => $chapter['short_title'],
                'blocks' => array_map(
                    fn (array $block): array => ['type' => $block[0]->value, 'title' => $block[1], 'text' => $block[2]],
                    $chapter['blocks'] ?? [],
                ),
                'checklist' => $chapter['checklist'] ?? [],
                'status' => PublicationStatus::Published,
            ]);
        }
    }

    /** @return array<string, array{title: string, short_title: string, blocks?: list<array{HandbookBlockType, string, string}>, checklist?: list<string>}> */
    private function chapters(): array
    {
        return [
            'toaleta' => [
                'title' => 'Toaleta chemiczna',
                'short_title' => 'Toaleta chemiczna',
                'blocks' => [
                    [HandbookBlockType::Text, 'Zasada działania', 'Przed użyciem toalety zawsze otwórz suwak (dźwignia na dole muszli), załatw potrzebę, spłucz wodą przyciskiem na panelu, a po wszystkim zamknij suwak. Zamknięty suwak to jedyna bariera, która chroni wnętrze kampera przed zapachem ze zbiornika.'],
                    [HandbookBlockType::Text, 'Ważne', 'Do toalety wrzucaj tylko specjalny, szybko rozpuszczalny papier (dostajesz go w pakiecie startowym). Nie wrzucaj zwykłego papieru, nawilżanych chusteczek, ręczników papierowych ani podpasek – zapchają system i zablokują kasetę.'],
                    [HandbookBlockType::Warning, 'Lato i upał', 'W ciepłe dni procesy chemiczne w zbiorniku zachodzą błyskawicznie. Nawet niepełna kaseta szybko traci właściwości płynu i w kamperze zaczyna intensywnie pachnieć. Latem opróżniaj toaletę co 1–2 dni, niezależnie od poziomu zapełnienia.'],
                    [HandbookBlockType::Text, 'Opróżnianie kasety', 'Gdy lampka na panelu w łazience zaświeci się na czerwono (albo w upale minie zalecany czas), wyjmij kasetę przez zewnętrzną klapę serwisową. Na kempingu idź do miejsca oznaczonego Chemical Toilet / Sani Station. Odkręć korek, wciśnij odpowietrznik i opróżnij kasetę. Przepłucz ją czystą wodą, wlej ok. 1–2 litrów wody i wrzuć nową tabletkę (albo wlej dawkę płynu z zestawu).'],
                ],
            ],
            'truma' => [
                'title' => 'Ogrzewanie i ciepła woda – Truma',
                'short_title' => 'Ogrzewanie i ciepła woda',
                'blocks' => [
                    [HandbookBlockType::Text, 'Włączenie', 'Wciśnij i przytrzymaj przez 3 sekundy główne pokrętło na panelu Truma.'],
                    [HandbookBlockType::Text, 'Wybór funkcji', 'Obracając pokrętło, wybierz termometr (ogrzewanie wnętrza) albo kran (ciepła woda). Ustaw temperaturę lub tryb grzania wody (Eco – 40°C, Hot – 60°C).'],
                    [HandbookBlockType::Text, 'Zasilanie', 'Sprawdź, czy główny zawór gazu w szafce kuchennej i zawór na butli są otwarte. Na panelu wybierzesz gaz (standard poza kempingiem) albo prąd (gdy kamper jest podłączony do 230 V).'],
                    [HandbookBlockType::Warning, 'Zawór FrostControl', 'Przy temperaturze bliskiej 0°C zawór bezpieczeństwa może spuścić całą wodę z bojlera pod auto, żeby nie rozsadziło rur. Jeśli woda ucieka spod kampera, przekręć niebieskie pokrętło zaworu (w szafie lub pod łóżkiem) i wciśnij niebieski przycisk u jego podstawy.'],
                ],
            ],
            'markiza' => [
                'title' => 'Markiza',
                'short_title' => 'Markiza',
                'blocks' => [
                    [HandbookBlockType::Text, 'Rozkładanie', 'Użyj korby z bagażnika. Wysuń markizę na ok. 1 metr, opuść nogi podporowe i przypnij je śledziami. Dopiero potem wysuń markizę na całą długość.'],
                    [HandbookBlockType::Warning, 'Złota zasada', 'Nigdy nie zostawiaj rozłożonej markizy bez nadzoru. Nagły podmuch wiatru potrafi w kilka sekund wyrwać markizę razem z poszyciem i zniszczyć boczną ścianę kampera – naprawa kosztuje kilkanaście tysięcy złotych.'],
                    [HandbookBlockType::Text, 'Zwijanie', 'Zawsze zwiń markizę przed burzą, przy silniejszym wietrze, gdy wychodzisz z obozowiska i na noc.'],
                ],
            ],
            'elektryka' => [
                'title' => 'Instalacja elektryczna i panel główny',
                'short_title' => 'Instalacja elektryczna',
                'blocks' => [
                    [HandbookBlockType::Text, 'Włączenie', 'Panel główny jest nad drzwiami wejściowymi. Żeby działało światło, lodówka, pompa i ładowarki USB, wciśnij główny włącznik zasilania (Main / On/Off).'],
                    [HandbookBlockType::Text, 'Stan zasobów', 'Ikony baterii i zbiornika pokazują stan akumulatora zabudowy oraz poziom wody czystej i szarej.'],
                    [HandbookBlockType::Text, 'Pompa wody – kluczowe', 'Żeby woda leciała w kranie, prysznicu i toalecie, włącz na panelu przycisk z ikoną kranu. Gdy w zbiorniku skończy się woda, od razu wyłącz pompę – praca „na sucho” spala ją w kilka minut.'],
                ],
            ],
            'woda' => [
                'title' => 'Woda czysta i szara',
                'short_title' => 'Woda czysta i szara',
                'blocks' => [
                    [HandbookBlockType::Text, 'Tankowanie wody czystej', 'Wlew jest na zewnątrz, pod klapką z napisem Water / Wasser (otwierasz ją kluczykiem). Włóż wąż ogrodowy (jest w bagażniku) i lej, aż woda zacznie się wylewać – zbiornik (ok. 100–120 l) jest pełny.'],
                    [HandbookBlockType::Warning, 'Woda ze zbiornika nie jest wodą pitną', 'Nie pij jej i nie gotuj na niej bez długiego przegotowania. Zbiornik i rury są z tworzywa, a w stojącej wodzie – zwłaszcza w upale – szybko namnażają się bakterie (także Legionella). Wąż na kempingu też mógł być zanieczyszczony. Wodę ze zbiornika używaj do mycia naczyń, prysznica i WC, do picia – wodę butelkowaną.'],
                    [HandbookBlockType::Text, 'Woda szara', 'Zużyta woda trafia do zbiornika pod autem. Gdy panel pokaże pełny zbiornik, podjedź nad kratkę ściekową na kempingu albo na MOP-ie. Dźwignia zrzutu (szara rączka lub zawór motylkowy) jest pod podwoziem, z boku auta. Pociągnij ją, poczekaj na zrzut i zamknij.'],
                    [HandbookBlockType::Warning, 'Lato', 'W zbiorniku wody szarej zbierają się resztki jedzenia, tłuszcz, pasta do zębów i mydliny. W upale ta mieszanka gnije, a zapach cofa się rurami do wnętrza. Latem zrzucaj wodę szarą przy każdej okazji (nawet codziennie), a na czas jazdy zatykaj odpływy korkami.'],
                    [HandbookBlockType::Text, 'Złota zasada', 'Nie jedź z pełnym zbiornikiem wody szarej – to dodatkowe 100 kg, większe spalanie i gorsza stabilność w zakrętach.'],
                ],
            ],
            'prad' => [
                'title' => 'Prąd z zewnątrz – 230 V',
                'short_title' => 'Prąd 230 V',
                'blocks' => [
                    [HandbookBlockType::Text, 'Kiedy podłączać', 'Na kempingu zawsze podłącz kamper do słupka z prądem. Dopiero wtedy działają gniazdka 230 V (laptop, suszarka, ekspres), a akumulator zabudowy ładuje się sam.'],
                    [HandbookBlockType::Text, 'Kolejność', 'Wyjmij z bagażnika kabel i przejściówki CEE. Najpierw wepnij kabel do gniazda w kamperze, potem drugi koniec do słupka. Przy odłączaniu – odwrotnie.'],
                    [HandbookBlockType::Text, 'Ważne', 'Zawsze rozwijaj przedłużacz bębnowy do końca. Zwinięty kabel pod dużym obciążeniem może się przegrzać i stopić.'],
                ],
            ],
            'gaz' => [
                'title' => 'Gaz i lodówka',
                'short_title' => 'Gaz i lodówka',
                'blocks' => [
                    [HandbookBlockType::Text, 'Butla', 'Jest w zewnętrznej szafce. Gaz zasila kuchenkę, ogrzewanie i lodówkę (poza kempingiem). Przed uruchomieniem urządzenia odkręć zawór na butli (w lewo).'],
                    [HandbookBlockType::Warning, 'Kiedy zakręcić gaz', 'Zakręć gaz przed jazdą – chyba że przy wydaniu powiedzieliśmy, że instalacja w Twoim kamperze jest przystosowana do jazdy z otwartym gazem. Zakręć go też na czas tankowania paliwa i gazu, na promie i wszędzie, gdzie wymagają tego przepisy lub obsługa.'],
                    [HandbookBlockType::Warning, 'Czujesz gaz? Zrób to od razu', "Zgaś wszystkie płomienie, nie pal i nie używaj zapalniczek. Nie włączaj i nie wyłączaj światła ani urządzeń elektrycznych. Zakręć zawór gazu w szafce gazowej. Otwórz okna i drzwi i wyjdź z kampera ze wszystkimi osobami.\nZadzwoń do nas: {telefon_awaryjny}.\nJeśli zapach jest silny albo nie mija, dzwoń na 112. Nie używaj gazu, dopóki instalacja nie zostanie sprawdzona."],
                    [HandbookBlockType::Text, 'Lodówka w trybie Auto', 'Pokrętło w pozycji A. W czasie jazdy lodówka działa na 12 V z akumulatora silnika, na kempingu – na 230 V, poza kempingiem – na gazie.'],
                ],
            ],
            'gabaryty' => [
                'title' => 'Gabaryty i zasady jazdy',
                'short_title' => 'Gabaryty i jazda',
                'blocks' => [
                    [HandbookBlockType::Warning, 'Wysokość', 'Kamper jest dużo wyższy od osobówki – dokładną wysokość Twojego modelu podajemy przy wydaniu i znajdziesz ją w Księdze w kamperze. Uważaj na wiadukty, mosty i nisko wiszące gałęzie – to najczęstsza przyczyna uszkodzeń dachu i okien.'],
                    [HandbookBlockType::Text, 'Szerokość i zakręty', 'Tył mocno „zachodzi” przy ostrym skręcie. Bierz zakręty szerokim łukiem i stale patrz w lusterka.'],
                    [HandbookBlockType::Text, 'DMC', 'Do 3,5 t (kat. B). Nie przeładowuj kampera – kontrole wagi (zwłaszcza w Austrii i Szwajcarii) są rygorystyczne, a karę płaci kierowca.'],
                ],
            ],
            'checklista' => [
                'title' => 'Checklista przed ruszeniem w drogę',
                'short_title' => 'Checklista przed jazdą',
                'checklist' => [
                    'Wszystkie okna dachowe i boczne szczelnie zamknięte (otwarte okno dachowe przy 110 km/h zostanie urwane).',
                    'Lodówka zamknięta na zatrzask.',
                    'Szafki i szuflady domknięte (kliknięcie blokady).',
                    'Stół i fotele kabiny zablokowane w pozycji do jazdy.',
                    'Stopień wejściowy schowany.',
                    'Kabel 230 V odłączony i schowany do luku.',
                    'Gaz zakręcony, chyba że przy wydaniu ustaliliśmy inaczej.',
                ],
            ],
            'awaria' => [
                'title' => 'Awaria lub wypadek',
                'short_title' => 'Awaria lub wypadek',
                'blocks' => [
                    [HandbookBlockType::EmergencyPhone, 'Telefon w razie awarii', 'Nie naprawiaj instalacji sam, zanim z nami porozmawiasz.'],
                    [HandbookBlockType::Text, 'Kolizja / wypadek', 'Zabezpiecz miejsce, załóż kamizelki, ustaw trójkąt. Zawsze wezwij policję. Nie podpisuj oświadczeń o winie, zanim się z nami skontaktujesz.'],
                ],
            ],
        ];
    }
}
