<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\FaqGroup;
use App\Enums\FaqLink;
use App\Enums\PublicationStatus;
use App\Models\FaqItem;
use Illuminate\Database\Seeder;

/**
 * Pytania z prototypu, bez zdań, które czekają na właściciela albo prawnika. Liczby to zmienne.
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
                    'Rezerwację potwierdza wpłata zadatku – {zadatek} ceny najmu, w ciągu {termin_zadatku} od potwierdzenia terminu.',
                    FaqLink::HowItWorks,
                ],
                'Ile kosztuje wynajem kampera?' => [
                    'Cena za dobę zależy od sezonu: {ceny_sezonow}.',
                    'Szczegóły i przykład wyliczenia tygodnia znajdziesz w cenniku.',
                    FaqLink::Pricing,
                ],
                'Czy są dodatkowe opłaty?' => [
                    'Ubezpieczenie i pełne wyposażenie podstawowe są w cenie – nie dopłacasz za stolik, krzesła, naczynia, kable ani chemię WC. Dodatkowo płacisz za dodatki, które wybierzesz. Kaucja jest zwrotna.',
                    'Opłata serwisowa: {oplata_serwisowa}.',
                    FaqLink::Addons,
                ],
                'Jaki jest minimalny czas najmu?' => ['Minimum zależy od sezonu: {minimalny_najem}.'],
                'Czy mogę wynająć kamper zimą?' => ['Tak, wynajmujemy przez cały rok. Zimą obowiązuje cena sezonu niskiego.'],
                'Jak zmienić termin albo zrezygnować?' => [
                    'Napisz albo zadzwoń. Zmianę terminu ustalamy indywidualnie.',
                    'Przy rezygnacji: {progi_rezygnacji}.',
                ],
                'Czy wpłata przy rezerwacji jest zwrotna?' => [
                    'To zadatek – zwrot zależy od tego, kiedy zrezygnujesz.',
                    'Zasady: {progi_rezygnacji}.',
                ],
                'Gdzie odbieram kamper?' => [
                    'Odbiór i zwrot są w Kamieńcu Wrocławskim, pod Wrocławiem.',
                    'Dokładny adres: {adres_odbioru}.',
                    'Twój samochód na czas najmu: {parking}',
                    FaqLink::Directions,
                ],
            ],
            FaqGroup::Driver->value => [
                'Kto może prowadzić kamper?' => ['Osoba wpisana do umowy, która ma co najmniej {wiek_kierowcy}, a prawo jazdy kat. B co najmniej {staz_prawa_jazdy}.'],
                'Czy wystarczy prawo jazdy kategorii B?' => ['Tak. Nasze kampery prowadzisz na kat. B.'],
                'Czy może prowadzić więcej niż jedna osoba?' => ['Tak – drugiego kierowcę wpisujemy do umowy. Musi spełniać te same warunki. Prowadzenie przez osobę spoza umowy jest zabronione.'],
                'Pierwszy raz za kierownicą kampera – czy dam radę?' => ['Przy odbiorze pokazujemy, jak działa kamper, i odpowiadamy na pytania przed wyjazdem. Zaplanuj pierwszy dzień spokojnie i bez długich odcinków.'],
                'Jakie dokumenty zabrać na odbiór?' => ['Zabierz {dokumenty}.'],
            ],
            FaqGroup::Deposit->value => [
                'Ile wynosi kaucja?' => ['{kaucja} – zwrotna.'],
                'Kiedy i jak wpłacam kaucję?' => ['Najpóźniej w dniu odbioru kampera.', 'Forma: {forma_kaucji}.'],
                'Kiedy dostanę kaucję z powrotem?' => [
                    'Jeśli protokół zwrotu jest bez uwag – w ciągu {zwrot_kaucji}. Sprawdzamy w tym czasie lodówkę, ogrzewanie i pompę wody.',
                    'Jeśli trzeba coś rozliczyć – w ciągu {rozliczenie_kaucji}. Potrącenia wynikają z cennika opłat dodatkowych, a Ty dostajesz wyliczenie.',
                ],
                'Czy można wynająć kamper bez kaucji?' => ['Nie. Kaucja zabezpiecza ewentualne szkody i wraca do Ciebie po rozliczeniu najmu.'],
                'Co obejmuje ubezpieczenie?' => [
                    'Ubezpieczenie OC, AC i assistance jest w cenie najmu.',
                    'Przy szkodzie z AC odpowiadasz do wysokości udziału własnego – maksymalnie {udzial_wlasny} za jedno zdarzenie.',
                    'Ochrona AC nie działa przy jeździe po alkoholu lub środkach odurzających, ucieczce z miejsca zdarzenia i rażącym niedbalstwie.',
                ],
            ],
            FaqGroup::Equipment->value => [
                'Co jest w wyposażeniu kampera?' => ['Wszystko, czego potrzebujesz na co dzień, bez dopłat: naczynia, sztućce, garnki i patelnie, stolik i krzesła kempingowe, markiza, bagażnik rowerowy, pokrowce na materace, kabel 230 V z przejściówkami, wąż do wody, kliny poziomujące oraz startowy zapas chemii i papieru do toalety, płynu do naczyń i worków na śmieci.'],
                'Czy dostanę pościel i rowery?' => ['Tak, na życzenie. Pościel z ręcznikami jest świeżo uprana i pakowana próżniowo.', 'Ceny: {ceny_dodatkow}.', FaqLink::Addons],
                'Ile osób zmieści kamper?' => ['To zależy od modelu – liczbę miejsc do jazdy i do spania znajdziesz na stronie każdego kampera.', FaqLink::Campers],
                'Jak działa toaleta i prysznic?' => ['Toaleta jest chemiczna – chemię dostajesz w standardzie. Obsługę toalety i prysznica pokazujemy przy odbiorze.'],
            ],
            FaqGroup::OnTheRoad->value => [
                'Czy mogę wyjechać za granicę?' => [
                    'Tak, po Europie kontynentalnej – kraje podróży wpisujemy do umowy. Nie wolno wjeżdżać do stref objętych stanem wyjątkowym lub działaniami wojennymi.',
                    'Kraje wyłączone z wyjazdu: {kraje_wylaczone}.',
                ],
                'Czy jest limit kilometrów?' => ['Limit kilometrów: {limit_km}.'],
                'Czy mogę zabrać psa lub kota?' => ['Nasza zasada: {zwierzeta}.'],
                'Co zrobić w razie awarii albo wypadku?' => [
                    'Zadzwoń pod numer: {telefon_awaryjny}.',
                    'Nie naprawiaj niczego i nie kupuj części bez naszej zgody (SMS lub e-mail) – koszty bez zgody nie są zwracane.',
                    'Przy kolizji lub wypadku zawsze wezwij policję, zrób zdjęcia i daj nam znać w ciągu 4 godzin. Pomoc drogową, holowanie i auto zastępcze lub hotel zapewnia assistance z polisy.',
                    FaqLink::Contact,
                ],
                'Czego nie wolno w kamperze?' => [
                    'Palić, także e-papierosów i podgrzewaczy tytoniu. Jeździć poza drogami utwardzonymi (plaże, lasy, bezdroża). Holować przyczep lub łodzi bez naszej zgody.',
                    'Opłaty za złamanie umowy: {oplaty_dodatkowe}.',
                    FaqLink::Pricing,
                ],
                'Co z mandatami i opłatami drogowymi?' => ['Mandaty, winiety i opłaty za autostrady w czasie najmu są po Twojej stronie – także gdy pismo przyjdzie po kilku miesiącach.'],
            ],
            FaqGroup::Returning->value => [
                'W jakich godzinach oddaję kamper?' => ['Godziny zwrotu: {godziny_zwrotu}, w Kamieńcu Wrocławskim.'],
                'W jakim stanie oddać kamper?' => [
                    'Z pełnym bakiem, czystym wnętrzem, opróżnioną i umytą kasetą WC oraz opróżnionym zbiornikiem wody szarej.',
                    'Gdy kamper wraca niezgodnie z umową, doliczamy opłaty: {oplaty_dodatkowe}.',
                ],
                'Co jeśli się spóźnię?' => ['Daj znać jak najwcześniej. Za spóźnienie bez zgłoszenia i zgody doliczamy opłatę.', 'Opłaty za złamanie umowy: {oplaty_dodatkowe}.', FaqLink::Pricing],
            ],
        ];
    }
}
