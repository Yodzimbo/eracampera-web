<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\HandbookBlockType;
use App\Enums\PublicationStatus;
use App\Models\HandbookChapter;
use Illuminate\Database\Seeder;

/**
 * Instrukcje ustalone przez właścicielkę 2026-12-14, ogólne dla kamperów tej klasy. Modele urządzeń, miejsca przełączników
 * i pojemności dopisujemy dopiero po sprawdzeniu na naszych autach. Gdy w bazie coś już jest, nic nie dodajemy.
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
            'checklista' => [
                'title' => 'Zanim ruszysz – lista kontrolna',
                'short_title' => 'Zanim ruszysz',
                'blocks' => [
                    [HandbookBlockType::Text, 'Po co', 'Minuta sprawdzania przed każdym odjazdem oszczędza nerwów i kosztów. Przejdź tę listę za każdym razem, gdy ruszasz z miejsca postoju.'],
                ],
                'checklist' => [
                    'Markiza zwinięta do końca i zablokowana.',
                    'Kabel 230 V odłączony i schowany.',
                    'Wąż do wody, kliny i meble kempingowe zabrane.',
                    'Stopień wejściowy schowany.',
                    'Klapy serwisowe i drzwi garażu zamknięte na klucz.',
                    'Rowery przypięte, a tablica ostrzegawcza założona, jeśli jest wymagana.',
                    'Opony obejrzane.',
                    'Okna i świetliki dachowe zamknięte do końca.',
                    'Drzwi lodówki zablokowane.',
                    'Szafki i szuflady domknięte, na blatach nic nie leży.',
                    'Stół i fotele kabiny zablokowane w pozycji do jazdy.',
                    'Łóżko opuszczane podniesione i zablokowane.',
                    'Gaz zakręcony, chyba że przy wydaniu ustaliliśmy inaczej.',
                    'Drzwi wejściowe zamknięte.',
                    'Wszyscy siedzą na miejscach z pasami i mają je zapięte.',
                ],
            ],
            'elektryka' => [
                'title' => 'Panel sterowania',
                'short_title' => 'Panel sterowania',
                'blocks' => [
                    [HandbookBlockType::Text, 'Do czego służy', 'Z panelu włączasz zasilanie części mieszkalnej i pompę wody oraz sprawdzasz akumulator i poziom wody w zbiornikach. Gdzie jest i jak go obsługiwać, pokazujemy przy odbiorze.'],
                    [HandbookBlockType::Text, 'Pompa wody', 'Woda w kranie i prysznicu leci dopiero po włączeniu pompy. Gdy zbiornik jest pusty, wyłącz ją od razu – praca „na sucho” może ją uszkodzić.'],
                    [HandbookBlockType::Text, 'Nic nie świeci i nie działa?', 'Sprawdź, czy włączony jest główny wyłącznik na panelu.'],
                    [HandbookBlockType::Text, 'Słabo działa światło albo pompa?', 'Akumulator może być słaby. Podłącz 230 V albo jedź – ładuje się w czasie jazdy.'],
                ],
            ],
            'gabaryty' => [
                'title' => 'Jazda kamperem',
                'short_title' => 'Jazda kamperem',
                'blocks' => [
                    [HandbookBlockType::Warning, 'Wysokość', 'Kamper jest dużo wyższy od osobówki – dokładną wysokość Twojego modelu podajemy przy wydaniu. Uważaj na wiadukty, parkingi, zadaszenia stacji i nisko wiszące gałęzie.'],
                    [HandbookBlockType::Text, 'Styl jazdy', 'Kamper jest dłuższy i cięższy niż osobówka. Trzymaj większy odstęp, hamuj wcześniej, zakręty bierz szerzej i stale patrz w lusterka. Przy bocznym wietrze zwolnij.'],
                    [HandbookBlockType::Text, 'Cofanie', 'Cofaj z pomocą drugiej osoby, która stoi na zewnątrz.'],
                    [HandbookBlockType::Text, 'Masa', 'Dopuszczalna masa całkowita to 3,5 t (kat. B). Nie przeładowuj kampera i nie wieź pełnego zbiornika wody, jeśli nie jest potrzebny w drodze.'],
                    [HandbookBlockType::Warning, 'Tankowanie', 'Paliwo, AdBlue i woda mają osobne wlewy. Przed tankowaniem sprawdź, który otwierasz.'],
                    [HandbookBlockType::Text, 'Za granicą', 'Sprawdź lokalne limity prędkości, opłaty drogowe i zasady dla Twojego pojazdu.'],
                ],
            ],
            'prad' => [
                'title' => 'Prąd: 230 V i akumulator',
                'short_title' => 'Prąd',
                'blocks' => [
                    [HandbookBlockType::Text, 'Dwa źródła prądu', 'Akumulator zabudowy (12 V) zasila światło, pompę wody, panel i gniazda USB – także poza kempingiem. Gniazdka 230 V działają po podłączeniu kampera do prądu na kempingu.'],
                    [HandbookBlockType::Warning, 'Zanim podłączysz', 'Użyj kabla z wyposażenia. Jeśli jest na bębnie, rozwiń go w całości – zwinięty kabel może się przegrzać. Nie podłączaj uszkodzonego kabla i nie zostawiaj złączy w kałuży.'],
                    [HandbookBlockType::Text, 'Podłączenie', 'Najpierw podłącz kabel do gniazda w kamperze, dopiero potem drugi koniec do słupka na kempingu. Jeśli wtyk nie pasuje, użyj przejściówki z wyposażenia.'],
                    [HandbookBlockType::Text, 'Odłączenie', 'W odwrotnej kolejności: najpierw od słupka, potem od kampera.'],
                    [HandbookBlockType::Text, 'Akumulator', 'Ładuje się w czasie jazdy i po podłączeniu do 230 V. Na postoju bez prądu oszczędzaj energię: gaś światła i nie zostawiaj włączonych urządzeń.'],
                    [HandbookBlockType::Text, 'Gniazdka 230 V nie działają?', 'Sprawdź, czy kabel jest podłączony z obu stron i czy słupek daje prąd. Potem sprawdź bezpieczniki i wyłącznik różnicowoprądowy w kamperze.'],
                    [HandbookBlockType::Text, 'Prąd wyłącza się po włączeniu czajnika lub suszarki?', 'Na kempingu jest limit mocy. Nie włączaj kilku mocnych urządzeń naraz.'],
                ],
            ],
            'woda' => [
                'title' => 'Woda czysta i szara',
                'short_title' => 'Woda czysta i szara',
                'blocks' => [
                    [HandbookBlockType::Text, 'Zanim nalejesz wodę', 'Wlewaj tylko wodę pitną z ujęcia na kempingu lub stacji serwisowej, bez żadnych dodatków. Upewnij się, że otwierasz wlew wody, a nie paliwa lub AdBlue.'],
                    [HandbookBlockType::Text, 'Napełnianie', 'Sprawdź, czy zawór spustowy wody czystej jest zamknięty. Otwórz klapkę wlewu kluczykiem i wlej wodę wężem z wyposażenia lub konewką. Przestań, gdy woda wypływa z przelewu albo panel pokazuje pełny zbiornik. Zamknij wlew i włącz pompę na panelu.'],
                    [HandbookBlockType::Warning, 'Woda ze zbiornika nie jest wodą pitną', 'Nie pij jej i nie gotuj na niej bez długiego przegotowania. W stojącej wodzie, zwłaszcza w upale, szybko namnażają się bakterie. Używaj jej do mycia naczyń, prysznica i WC, a do picia – wody butelkowanej.'],
                    [HandbookBlockType::Text, 'Pompa pracuje, a woda nie leci?', 'Zbiornik może być pusty. Sprawdź poziom na panelu.'],
                    [HandbookBlockType::Text, 'Pompa włącza się co chwilę?', 'Któryś kran jest niedokręcony albo w instalacji jest powietrze. Odkręć kran na kilka sekund. Gdy wychodzisz na dłużej, wyłącz pompę.'],
                    [HandbookBlockType::Text, 'Opróżnianie wody szarej', 'Woda ze zlewu i prysznica spływa do osobnego zbiornika. Podjedź tak, by wylot znalazł się nad kratką punktu zlewnego. Otwórz zawór spustowy, poczekaj, aż woda przestanie wypływać, i zamknij go.'],
                    [HandbookBlockType::Warning, 'Gdzie nie wylewać wody szarej', 'Nie wylewaj jej na trawę, parking ani do studzienek deszczowych. Nie wylewaj do zlewu tłuszczu ani resztek jedzenia.'],
                    [HandbookBlockType::Text, 'Lato', 'W upale woda szara szybko zaczyna pachnieć. Opróżniaj zbiornik przy każdej okazji.'],
                ],
            ],
            'truma' => [
                'title' => 'Ogrzewanie i ciepła woda',
                'short_title' => 'Ogrzewanie i ciepła woda',
                'blocks' => [
                    [HandbookBlockType::Text, 'Zanim zaczniesz', 'Gaz musi być odkręcony, a zbiornik wody czystej napełniony, zanim włączysz grzanie wody. Obsługę panelu ogrzewania pokazujemy przy odbiorze.'],
                    [HandbookBlockType::Text, 'Ogrzewanie nie startuje albo pokazuje błąd?', 'Sprawdź, czy gaz jest odkręcony, czy jest zapas gazu i czy włączone jest zasilanie 12 V.'],
                    [HandbookBlockType::Warning, 'Czego nie robić', 'Nie zasłaniaj nawiewów ciepłego powietrza ani komina na zewnątrz kampera. Nie susz ubrań bezpośrednio na nawiewach.'],
                ],
            ],
            'gaz' => [
                'title' => 'Gaz',
                'short_title' => 'Gaz',
                'blocks' => [
                    [HandbookBlockType::Text, 'Odkręcanie', 'Otwórz szafkę gazową, odkręć zawór i sprawdź, czy otwarte są zawory odcinające urządzeń w kamperze. Zakręcasz w odwrotnej kolejności.'],
                    [HandbookBlockType::Warning, 'Szafka gazowa', 'Musi mieć drożną wentylację. Nie wkładaj do niej żadnych rzeczy.'],
                    [HandbookBlockType::Warning, 'Kiedy zakręcić gaz', 'Zakręć gaz przed jazdą – chyba że przy wydaniu powiedzieliśmy, że instalacja w Twoim kamperze jest przystosowana do jazdy z otwartym gazem. Zakręć go też na czas tankowania paliwa i gazu, na promie i wszędzie, gdzie wymagają tego przepisy lub obsługa.'],
                    [HandbookBlockType::Warning, 'Czujesz gaz? Zrób to od razu', "Zgaś wszystkie płomienie, nie pal i nie używaj zapalniczek. Nie włączaj i nie wyłączaj światła ani urządzeń elektrycznych. Zakręć zawór gazu w szafce gazowej. Otwórz okna i drzwi i wyjdź z kampera ze wszystkimi osobami.\nZadzwoń do nas: {telefon_awaryjny}.\nJeśli zapach jest silny albo nie mija, dzwoń na 112. Nie używaj gazu, dopóki instalacja nie zostanie sprawdzona."],
                ],
            ],
            'lodowka' => [
                'title' => 'Lodówka',
                'short_title' => 'Lodówka',
                'blocks' => [
                    [HandbookBlockType::Text, 'Włączenie', 'Uruchom lodówkę kilka godzin przed załadunkiem i wkładaj produkty już schłodzone.'],
                    [HandbookBlockType::Text, 'Przed jazdą', 'Zablokuj drzwi lodówki.'],
                    [HandbookBlockType::Text, 'Lodówka słabo chłodzi?', 'Nie przepełniaj jej i rzadziej otwieraj drzwi. W upał parkuj tak, by ściana z kratkami lodówki była w cieniu.'],
                    [HandbookBlockType::Warning, 'Czego nie robić', 'Nie zasłaniaj kratek wentylacyjnych lodówki na zewnątrz kampera.'],
                ],
            ],
            'kuchnia' => [
                'title' => 'Kuchnia: płyta gazowa',
                'short_title' => 'Kuchnia',
                'blocks' => [
                    [HandbookBlockType::Warning, 'Zanim zapalisz', 'Uchyl okno lub świetlik – płomień gazowy zużywa tlen.'],
                    [HandbookBlockType::Text, 'Zapalanie palnika', 'Odkręć gaz i podnieś pokrywę płyty. Wciśnij i przekręć pokrętło palnika, zapal palnik i przytrzymaj pokrętło kilka sekund, aż płomień się utrzyma.'],
                    [HandbookBlockType::Warning, 'Czego nie robić', 'Nie zostawiaj włączonej płyty bez nadzoru. Nie ogrzewaj wnętrza kuchenką. Nie zamykaj szklanej pokrywy na gorącą płytę.'],
                ],
            ],
            'postoj' => [
                'title' => 'Postój na noc i poziomowanie',
                'short_title' => 'Postój na noc',
                'blocks' => [
                    [HandbookBlockType::Text, 'Miejsce', 'Stań tam, gdzie postój jest dozwolony: na kempingu, w strefie dla kamperów albo na parkingu z pozwoleniem.'],
                    [HandbookBlockType::Text, 'Poziomowanie', 'Sprawdź poziom. Na pochyłym terenie najedź kołami na kliny poziomujące. Potem zaciągnij hamulec postojowy.'],
                    [HandbookBlockType::Text, 'Dlaczego poziom jest ważny', 'Lepiej się śpi, drzwi lodówki i szafek nie otwierają się same, a odpływy działają prawidłowo.'],
                ],
            ],
            'toaleta' => [
                'title' => 'Toaleta',
                'short_title' => 'Toaleta',
                'blocks' => [
                    [HandbookBlockType::Text, 'Jak działa', 'Nieczystości zbierają się w wyjmowanej kasecie, którą opróżniasz w punkcie zlewnym na kempingu lub stacji serwisowej. Kasetę z płynem przygotowujemy przed wydaniem.'],
                    [HandbookBlockType::Text, 'Korzystanie', 'Wpuść do muszli trochę wody i otwórz zasuwę. Po skorzystaniu spłucz i zamknij zasuwę – to ona chroni wnętrze przed zapachem.'],
                    [HandbookBlockType::Warning, 'Tylko papier do kamperów', 'Dostajesz go w pakiecie startowym. Zwykły papier może zatkać kasetę. Nie wrzucaj też chusteczek nawilżanych, ręczników papierowych ani środków higienicznych.'],
                    [HandbookBlockType::Text, 'Kiedy opróżnić kasetę', 'Gdy wskaźnik pokaże, że jest pełna, albo wcześniej, przy każdej okazji. W upale co 1–2 dni.'],
                    [HandbookBlockType::Text, 'Wyjęcie kasety', 'Sprawdź, czy zasuwa w toalecie jest zamknięta. Otwórz klapę serwisową z zewnątrz kampera, załóż rękawiczki i wysuń kasetę.'],
                    [HandbookBlockType::Text, 'Opróżnianie', 'Zanieś kasetę do punktu z napisem „chemical toilet” albo ikoną kasety. Obróć wylew w górę, zdejmij korek i wylewaj, przytrzymując przycisk odpowietrzający. Przepłucz kasetę czystą wodą.'],
                    [HandbookBlockType::Text, 'Po opróżnieniu', 'Wlej płyn do toalet chemicznych w dawce z opakowania i trochę wody. Załóż korek, obróć wylew, wsuń kasetę na miejsce i zamknij klapę.'],
                    [HandbookBlockType::Warning, 'Czego nie robić', 'Nigdy nie wylewaj kasety do studzienek deszczowych, na ziemię ani poza punktem zlewnym. Nie otwieraj zasuwy w czasie jazdy.'],
                ],
            ],
            'markiza' => [
                'title' => 'Markiza',
                'short_title' => 'Markiza',
                'blocks' => [
                    [HandbookBlockType::Text, 'Rozkładanie', 'Sprawdź, czy nic nie przeszkadza: gałęzie, słupki, inne pojazdy. Rozwiń markizę, rozłóż i ustaw nóżki. Przymocuj pasy i wbij śledzie. Opuść jeden róg nieco niżej, żeby deszczówka spływała.'],
                    [HandbookBlockType::Warning, 'Kiedy zwinąć markizę od razu', 'Przy silnym wietrze, burzy lub mocnym deszczu, przed każdą jazdą i zawsze, gdy zostawiasz kampera bez nadzoru. Wiatr potrafi w kilka sekund zniszczyć markizę i ścianę kampera.'],
                    [HandbookBlockType::Text, 'Zwijanie', 'W odwrotnej kolejności, do końca, aż markiza schowa się w kasecie. Mokrą rozwiń ponownie przy pierwszej okazji, żeby wyschła.'],
                ],
            ],
            'lozka' => [
                'title' => 'Łóżka i spanie',
                'short_title' => 'Łóżka',
                'blocks' => [
                    [HandbookBlockType::Text, 'Rozkładanie', 'Jak przygotować łóżka w Twoim modelu, pokazujemy przy odbiorze.'],
                    [HandbookBlockType::Warning, 'Bezpieczeństwo', 'Nie jedź z opuszczonym łóżkiem. Dzieci śpią w alkowie lub na łóżku opuszczanym tylko z założoną siatką zabezpieczającą.'],
                ],
            ],
            'okna-i-drzwi' => [
                'title' => 'Okna, rolety, świetliki i drzwi',
                'short_title' => 'Okna i drzwi',
                'blocks' => [
                    [HandbookBlockType::Text, 'Okna', 'Okna uchylne otwierasz, przekręcając zatrzaski i wypychając szybę do wybranej pozycji.'],
                    [HandbookBlockType::Warning, 'Przed jazdą', 'Zamknij do końca wszystkie okna i świetliki dachowe. Świetliki zamykaj też w czasie deszczu.'],
                    [HandbookBlockType::Text, 'Rolety i moskitiery', 'Prowadź je powoli za uchwyt. Nie puszczaj rolety, żeby sama się zwinęła – mechanizm może się uszkodzić.'],
                ],
            ],
            'klimatyzacja' => [
                'title' => 'Klimatyzacja',
                'short_title' => 'Klimatyzacja',
                'blocks' => [
                    [HandbookBlockType::Text, 'W kabinie', 'Działa przy pracującym silniku.'],
                    [HandbookBlockType::Text, 'W części mieszkalnej', 'Jeśli jest w Twoim modelu, jej obsługę pokazujemy przy odbiorze. Gdy nie startuje, sprawdź, czy kamper jest podłączony do 230 V i czy słupek na kempingu ma wystarczającą moc.'],
                ],
            ],
            'rowery' => [
                'title' => 'Rowery i tablica ostrzegawcza',
                'short_title' => 'Rowery',
                'blocks' => [
                    [HandbookBlockType::Text, 'Mocowanie', 'Rozłóż bagażnik i ustaw rowery. Przypnij je ramionami i paskami na koła, a potem zabezpiecz linką.'],
                    [HandbookBlockType::Warning, 'Włochy i Hiszpania', 'Ładunek wystający z tyłu musi być tam oznaczony. Zawieś odblaskową tablicę ostrzegawczą na tyle rowerów.'],
                    [HandbookBlockType::Warning, 'Czego nie robić', 'Nie przekraczaj dopuszczalnego obciążenia bagażnika. Nie zasłaniaj tylnych świateł ani tablicy rejestracyjnej.'],
                ],
            ],
            'zima' => [
                'title' => 'Zima i mróz',
                'short_title' => 'Zima i mróz',
                'blocks' => [
                    [HandbookBlockType::Warning, 'Woda może zamarznąć', 'Przy temperaturach bliskich zera woda w instalacji może zamarznąć i ją uszkodzić. Gdy kamper ma stać nieogrzewany w mróz, zadzwoń do nas – powiemy, jak spuścić wodę.'],
                    [HandbookBlockType::Text, 'Woda wypływa spod kampera?', 'Bojler może mieć zawór bezpieczeństwa, który przy niskiej temperaturze sam spuszcza wodę. Zadzwoń do nas, pomożemy go zamknąć.'],
                    [HandbookBlockType::Text, 'Gaz', 'Zimą zużywa się dużo szybciej. Sprawdzaj zapas codziennie.'],
                    [HandbookBlockType::Text, 'Przed jazdą', 'Usuń śnieg i lód z dachu, jeśli da się to zrobić bezpiecznie z ziemi.'],
                ],
            ],
            'awaria' => [
                'title' => 'Awaria, kolizja, szkoda',
                'short_title' => 'Awaria lub wypadek',
                'blocks' => [
                    [HandbookBlockType::EmergencyPhone, 'Telefon w razie awarii', 'Gdy ktoś jest ranny albo jest zagrożenie, najpierw dzwoń na 112. Nie naprawiaj instalacji sam i nie zlecaj napraw, zanim z nami porozmawiasz.'],
                    [HandbookBlockType::Warning, 'Najpierw bezpieczeństwo', 'Zatrzymaj się w bezpiecznym miejscu i włącz światła awaryjne. Załóż kamizelkę, wyprowadź pasażerów poza jezdnię i ustaw trójkąt.'],
                    [HandbookBlockType::Text, 'Kolizja lub wypadek', 'Zawsze wezwij policję. Zrób zdjęcia miejsca, uszkodzeń i pojazdów, spisz dane drugiej strony i świadków. Nie podpisuj oświadczeń o winie, zanim się z nami skontaktujesz.'],
                    [HandbookBlockType::Warning, 'Nie jedź dalej', 'Gdy pojazd pokazuje ostrzeżenie dotyczące bezpieczeństwa – chyba że ustalimy inaczej.'],
                    [HandbookBlockType::Text, 'Drobna usterka', 'Najpierw sprawdź właściwy rozdział Księgi. Jeśli to nie pomoże, wyślij nam zdjęcie i krótki opis.'],
                ],
            ],
            'zwrot' => [
                'title' => 'Zwrot kampera',
                'short_title' => 'Zwrot kampera',
                'blocks' => [
                    [HandbookBlockType::Text, 'Godzina', 'Przyjedź do {godziny_zwrotu}. Jeśli się spóźnisz, uprzedź nas telefonem.'],
                    [HandbookBlockType::Text, 'Sprzątanie', 'Nie musisz myć kampera z zewnątrz ani gruntownie sprzątać wnętrza. Co uznajemy za mocne zabrudzenie, opisujemy w zasadach najmu.'],
                    [HandbookBlockType::Text, 'Co dalej', "Razem oglądamy kampera i spisujemy protokół ze zdjęciami.\nKaucja {kaucja} wraca w ciągu {zwrot_kaucji}."],
                ],
                'checklist' => [
                    'Paliwo, gaz i AdBlue co najmniej na poziomie z protokołu wydania.',
                    'Kaseta toalety pusta i czysta.',
                    'Zbiornik wody szarej opróżniony.',
                    'Naczynia umyte.',
                    'Wnętrze bez śmieci, resztek jedzenia i rzeczy osobistych.',
                    'Wyposażenie kompletne, zgodnie z listą z wydania.',
                    'Wszystkie szkody i usterki z podróży zgłoszone.',
                ],
            ],
        ];
    }
}
