<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\FaqGroup;
use App\Enums\FaqLink;
use App\Enums\PublicationStatus;
use App\Models\FaqItem;
use Illuminate\Database\Seeder;

/**
 * Pytania i odpowiedzi ustalone przez właścicielkę 2026-12-14 i 2026-12-25. Liczby z panelu to zmienne.
 * Gdy w bazie coś już jest, nic nie dodajemy.
 */
class FaqItemSeeder extends Seeder
{
    public function run(): void
    {
        if (FaqItem::query()->exists()) {
            return;
        }

        foreach ($this->questions() as $group => $questions) {
            foreach ($questions as $question => $answer) {
                $link = array_find($answer, fn (mixed $part): bool => $part instanceof FaqLink);
                $paragraphs = array_filter($answer, is_string(...));

                FaqItem::query()->create([
                    'group' => FaqGroup::from($group),
                    'question' => $question,
                    'answer' => '<p>'.implode('</p><p>', $paragraphs).'</p>',
                    'link' => $link,
                    'status' => PublicationStatus::Published,
                ]);
            }
        }
    }

    /** @return array<string, array<string, list<string|FaqLink>>> grupa => (pytanie => akapity i link) */
    private function questions(): array
    {
        return [
            FaqGroup::Booking->value => [
                'Jak zarezerwować kamper?' => [
                    'Wyślij zapytanie przez formularz, mailem albo telefonicznie. Podaj termin i kamper, który Cię interesuje. Sprawdzimy dostępność i wyślemy warunki najmu.',
                    'Gdy zdecydujesz się na rezerwację, potwierdzimy termin i wstępnie go zablokujemy. Rezerwacja jest pewna po wpłacie zadatku – {zadatek} ceny najmu, zwykle w ciągu {termin_zadatku} od potwierdzenia terminu.',
                    FaqLink::HowItWorks,
                ],
                'Czy zapytanie blokuje termin?' => [
                    'Nie. Zapytanie nic nie kosztuje i do niczego nie zobowiązuje, ale nie blokuje terminu.',
                    'Po otrzymaniu ceny i warunków masz 48 godzin na decyzję. W tym czasie termin może zarezerwować ktoś inny – decyduje kolejność zgłoszeń.',
                    'Gdy napiszesz, że rezerwujesz, a my potwierdzimy termin, blokujemy go dla Ciebie na czas wpłaty zadatku: {termin_zadatku}. Bez wpłaty termin wraca do puli.',
                    'Jeśli do odbioru zostało mniej niż {termin_doplaty}, masz 24 godziny na decyzję i 24 godziny na wpłatę całej kwoty.',
                ],
                'Ile wynosi zadatek i kiedy płacę resztę?' => [
                    'Zadatek to {zadatek} ceny najmu. Wpłacasz go w ciągu {termin_zadatku} od potwierdzenia terminu.',
                    'Pozostałe {doplata} i opłatę serwisową płacisz najpóźniej {termin_doplaty} przed odbiorem. Jeśli rezerwujesz później, płacisz całość od razu.',
                    FaqLink::Pricing,
                ],
                'Ile kosztuje wynajem kampera?' => [
                    'Cena za dobę zależy od sezonu: {ceny_sezonow}.',
                    'Do ceny doliczamy jednorazową opłatę serwisową: {oplata_serwisowa}. Ubezpieczenie jest w cenie.',
                    'Szczegóły i przykład wyliczenia tygodnia znajdziesz w cenniku.',
                    FaqLink::Pricing,
                ],
                'Co obejmuje opłata serwisowa?' => [
                    'Przygotowanie kampera do wyjazdu: gaz, chemię do toalety, płyny, kontrolę techniczną, mycie, ozonowanie i dezynfekcję wnętrza. Do tego instruktaż przy odbiorze i zwykłe sprzątanie po Twoim powrocie.',
                    'Kwota: {oplata_serwisowa} za cały najem.',
                ],
                'Czy są dodatkowe opłaty?' => [
                    'Ubezpieczenie i pełne wyposażenie podstawowe są w cenie – nie dopłacasz za stolik, krzesła, naczynia, kable ani chemię WC. Dodatkowo płacisz za dodatki, które wybierzesz. Kaucja jest zwrotna.',
                    FaqLink::Addons,
                ],
                'Jaki jest minimalny czas najmu?' => ['Minimum zależy od sezonu, w którym odbierasz kampera: {minimalny_najem}.', FaqLink::Pricing],
                'Czy mogę wynająć kamper zimą?' => ['Tak, wynajmujemy przez cały rok. Dokładne daty sezonów znajdziesz w cenniku.', FaqLink::Pricing],
                'Jak mogę zapłacić?' => ['Przelewem na rachunek podany w potwierdzeniu rezerwacji.', 'Kaucja: {forma_kaucji}.'],
                'Czy mogę odwołać rezerwację?' => ['Tak. To, ile zatrzymujemy, zależy od dnia rezygnacji: {progi_rezygnacji}.', '{zwrot_po_rezygnacji}', FaqLink::Pricing],
                'Czy mogę zmienić termin?' => ['{zmiana_terminu}'],
                'A jeśli to Wy odwołacie najem?' => ['Wtedy {nasza_rezygnacja}'],
                'Gdzie odbieram kamper?' => [
                    'Odbiór i zwrot są w Kamieńcu Wrocławskim, pod Wrocławiem.',
                    'Dokładny adres: {adres_odbioru}.',
                    'Twój samochód na czas najmu: {parking}',
                    FaqLink::Directions,
                ],
                'O której jest odbiór i ile trwa?' => [
                    'Kampera odbierasz od {godziny_wydania}. Dokładną godzinę ustalamy przy rezerwacji.',
                    'Zaplanuj na to około 45–60 minut. Razem spisujemy protokół, przechodzimy przez kampera i pokazujemy, jak działają wszystkie urządzenia.',
                ],
            ],
            FaqGroup::Driver->value => [
                'Kto może prowadzić kamper?' => [
                    'Osoba wpisana do umowy, która ma co najmniej {wiek_kierowcy}, a prawo jazdy kat. B co najmniej {staz_prawa_jazdy}.',
                    'Do umowy możesz wpisać do 3 kierowców, bez dopłat. Prowadzenie przez osobę spoza umowy jest zabronione.',
                ],
                'Czy wystarczy prawo jazdy kategorii B?' => ['Tak. Dopuszczalna masa całkowita naszych kamperów to 3,5 t.'],
                'Pierwszy raz jadę kamperem. Dam radę?' => ['Tak. Przy odbiorze pokażemy Ci wszystko krok po kroku, a instrukcje znajdziesz w Księdze Pokładowej. W trasie pamiętaj o wysokości i długości auta. Pierwszy dzień zaplanuj spokojnie i bez długich odcinków.'],
                'Jakie dokumenty zabrać na odbiór?' => ['Zabierz {dokumenty}.', 'Prawo jazdy potrzebne jest od każdego kierowcy wpisanego do umowy.'],
            ],
            FaqGroup::Deposit->value => [
                'Ile wynosi kaucja i kiedy ją wpłacam?' => ['{kaucja} – zwrotna.', 'Wpłacasz ją najpóźniej w dniu odbioru kampera.', 'Forma: {forma_kaucji}.'],
                'Kiedy dostanę kaucję z powrotem?' => [
                    'W ciągu {zwrot_kaucji} od zwrotu kampera, po rozliczeniu ewentualnych należności.',
                    'Gdy trzeba coś rozliczyć: w ciągu {rozliczenie_kaucji}.',
                ],
                'Czy można wynająć kamper bez kaucji?' => ['Nie. Kaucja zabezpiecza ewentualne szkody i wraca do Ciebie po rozliczeniu najmu.'],
                'Czy kamper jest ubezpieczony?' => [
                    'Tak, ubezpieczenie jest w cenie najmu.',
                    'Przy szkodzie odpowiadasz do wysokości udziału własnego – maksymalnie {udzial_wlasny} za jedno zdarzenie.',
                    'Ochrona nie działa przy jeździe po alkoholu lub środkach odurzających, ucieczce z miejsca zdarzenia i rażącym niedbalstwie.',
                ],
            ],
            FaqGroup::Equipment->value => [
                'Co jest w wyposażeniu kampera?' => ['Wszystko, czego potrzebujesz na co dzień, bez dopłat: naczynia, sztućce, garnki i patelnie, stolik i krzesła kempingowe, markiza, bagażnik rowerowy, pokrowce na materace, kabel 230 V z przejściówkami, wąż do wody, kliny poziomujące oraz startowy zapas chemii i papieru do toalety, płynu do naczyń i worków na śmieci.'],
                'Czy dostanę pościel i rowery?' => ['Tak, na życzenie i za dopłatą. Pościel z ręcznikami jest świeżo uprana i pakowana próżniowo. Możesz też zabrać własną. Daj znać w zapytaniu.', 'Ceny: {ceny_dodatkow}.', FaqLink::Addons],
                'Ile osób zmieści kamper?' => ['To zależy od modelu – liczbę miejsc do jazdy i do spania znajdziesz na stronie każdego kampera.', FaqLink::Campers],
                'Jak działa toaleta i prysznic?' => ['Toaleta jest chemiczna – chemię dostajesz w standardzie. Obsługę toalety i prysznica pokazujemy przy odbiorze.'],
            ],
            FaqGroup::OnTheRoad->value => [
                'Czy jest limit kilometrów?' => ['W cenie: {limit_km}.'],
                'Czy mogę wyjechać za granicę?' => [
                    'Tak. Bez dodatkowej zgody pojedziesz do krajów Unii Europejskiej oraz do Norwegii, Islandii, Liechtensteinu, Szwajcarii i Wielkiej Brytanii.',
                    'Do Albanii, Bośni i Hercegowiny, Czarnogóry, Macedonii Północnej, Serbii i Turcji – tylko za naszą pisemną zgodą.',
                    'Zakaz wjazdu: {kraje_wylaczone} oraz kraje, do których MSZ odradza podróże.',
                    FaqLink::RentalRules,
                ],
                'Gdzie mogę nocować?' => ['Na kempingach, w strefach dla kamperów i w miejscach, gdzie postój jest dozwolony. Zasady różnią się w zależności od kraju i gminy – sprawdź lokalne przepisy.'],
                'Czy mogę pojechać kamperem na festiwal?' => ['Nie. Kamperów nie wolno używać w związku z festiwalami i innymi imprezami masowymi.'],
                'Czy mogę zabrać psa lub kota?' => [
                    'Nasza zasada: {zwierzeta}.',
                    'Możesz zabrać najwyżej 2 zwierzęta, w transporterze albo w szelkach przypiętych do pasa bezpieczeństwa. Zwierzęta nie wchodzą na łóżka.',
                ],
                'Czego nie wolno w kamperze?' => [
                    'Palić, także e-papierosów i podgrzewaczy tytoniu. Jeździć poza drogami utwardzonymi (plaże, lasy, bezdroża). Holować przyczep lub łodzi bez naszej zgody.',
                    'Za palenie płacisz {opłata: Palenie w kamperze}.',
                    FaqLink::RentalRules,
                ],
                'Co zrobić w razie awarii albo wypadku?' => [
                    'Zadbaj o bezpieczeństwo, a potem zadzwoń pod numer: {telefon_awaryjny}.',
                    'Nie naprawiaj niczego i nie kupuj części bez naszej zgody (SMS lub e-mail) – koszty bez zgody nie są zwracane.',
                    'Przy kolizji lub wypadku zawsze wezwij policję, zrób zdjęcia i daj nam znać w ciągu 4 godzin.',
                    FaqLink::Contact,
                ],
                'Kto płaci mandaty i opłaty drogowe?' => ['Mandaty, winiety i opłaty za autostrady z czasu najmu są po Twojej stronie – także gdy pismo przyjdzie po kilku miesiącach. Za obsługę każdej sprawy doliczamy 100 zł.'],
            ],
            FaqGroup::Returning->value => [
                'O której oddaję kamper?' => ['Do {godziny_zwrotu} ostatniego dnia, w Kamieńcu Wrocławskim.'],
                'Czy muszę sprzątać kampera przed zwrotem?' => [
                    'Nie. Zwykłe sprzątanie robimy my. Oddaj kampera z umytymi naczyniami, pustą i czystą kasetą WC, opróżnionym zbiornikiem wody szarej, bez śmieci i rzeczy osobistych.',
                    'Za mocne zabrudzenie wnętrza płacisz {opłata: Mocne zabrudzenie wnętrza}. Co to znaczy, opisujemy w zasadach najmu.',
                    FaqLink::RentalRules,
                ],
                'Ile paliwa ma być przy zwrocie?' => [
                    'Paliwa, gazu i AdBlue co najmniej tyle, ile było przy odbiorze. Zapisujemy to w protokole.',
                    'Jeśli będzie mniej, płacisz {opłata: Brak paliwa, gazu lub AdBlue}.',
                ],
                'Co jeśli się spóźnię?' => ['Zadzwoń jak najwcześniej, ustalimy nową godzinę.', 'Spóźniony zwrot kosztuje {opłata: Spóźnienie}.', FaqLink::Pricing],
            ],
        ];
    }
}
