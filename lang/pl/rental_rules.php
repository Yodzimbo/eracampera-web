<?php

declare(strict_types=1);

/*
 * Zasady najmu prostym językiem, według ustaleń właścicielki z 2026-12-14. Kwoty i terminy z panelu wchodzą
 * zmiennymi z App\View\ContentVariables; wiersz, w którym brakuje wartości, klient nie widzi.
 */
return [
    'title' => 'Zasady najmu',
    'breadcrumb' => 'Zasady najmu',
    'seo_title' => 'Zasady najmu kampera',
    'description' => 'Warunki wynajmu kampera w EraCampera: wiek kierowcy, kaucja, płatności, rezygnacja, limit kilometrów, zwierzęta i wyjazdy za granicę. Jasno i bez gwiazdek.',
    'intro' => 'Wszystkie zasady w jednym miejscu, prostym językiem.',
    'intro_with_document' => 'Wszystkie zasady w jednym miejscu, prostym językiem. Wiążące są ogólne warunki najmu – link znajdziesz na dole strony.',
    'index' => 'Spis zasad',
    'documents' => 'Dokumenty',

    // Adres sekcji => nagłówek i grupy punktów. Grupa bez tytułu ma tytuł ''.
    'sections' => [
        'kierowca' => [
            'title' => 'Kto może prowadzić kampera',
            'groups' => [
                '' => [
                    'Kierowca ma co najmniej {wiek_kierowcy}, a prawo jazdy kategorii B od co najmniej {staz_prawa_jazdy}.',
                    'Do umowy wpisujemy do 3 kierowców, bez dopłat.',
                    'Prowadzić mogą tylko osoby wpisane do umowy.',
                ],
            ],
        ],
        'sezony' => [
            'title' => 'Sezony i najkrótszy najem',
            'groups' => [
                '' => [
                    'Gdy najem obejmuje dwa sezony, każdą dobę liczymy według stawki jej sezonu.',
                    'Najkrótszy najem zależy od sezonu, w którym odbierasz kampera.',
                    'Wielkanoc to dni od Wielkiego Piątku do Poniedziałku Wielkanocnego.',
                ],
            ],
        ],
        'odbior-i-zwrot' => [
            'title' => 'Doba, odbiór i zwrot',
            'groups' => [
                '' => [
                    'Kampera odbierasz od {godziny_wydania} pierwszego dnia, a oddajesz do {godziny_zwrotu} ostatniego dnia.',
                    'Odbiór i zwrot są w Kamieńcu Wrocławskim, o godzinie ustalonej przy rezerwacji.',
                    'Spóźniony zwrot kosztuje {opłata: Spóźnienie}. Wiesz, że się spóźnisz? Zadzwoń od razu.',
                ],
            ],
        ],
        'sprzatanie' => [
            'title' => 'Sprzątanie: co jest w porządku, a co kosztuje',
            'lead' => 'Nie musisz sprzątać kampera – zwykłe sprzątanie po zwrocie robimy my. Oddaj go z umytymi naczyniami, pustą i czystą kasetą WC, opróżnionym zbiornikiem wody szarej, bez śmieci i rzeczy osobistych.',
            'groups' => [
                'W porządku, bez dopłat' => [
                    'Piasek, kurz, okruchy i błoto na podłodze i wycieraczkach.',
                    'Kurz, owady i błoto na karoserii, kołach i podwoziu.',
                    'Ślady gotowania i korzystania z łazienki, które znikają po zwykłym przetarciu.',
                ],
                'Mocne zabrudzenie: {opłata: Mocne zabrudzenie wnętrza}' => [
                    'Plamy na tapicerce, materacach, zasłonach lub wykładzinie, których nie usuwa zwykłe przetarcie, np. wino, kawa, tłuszcz.',
                    'Zaschnięte lub psujące się resztki jedzenia, żywność w lodówce lub szafkach, pleśń.',
                    'Zatłuszczona lub przypalona płyta, piekarnik albo zlew.',
                    'Błoto lub piasek na łóżkach, tapicerce, ścianach albo w szafkach.',
                    'Sierść, która zostaje po zwykłym odkurzaniu, albo sierść na łóżkach.',
                    'Śmieci zostawione w kamperze.',
                    'Trwały nieprzyjemny zapach, którego nie usuwa wietrzenie i zwykłe ozonowanie.',
                ],
                'Czyszczenie specjalistyczne: według faktury firmy sprzątającej' => [
                    'Wymiociny, odchody, mocz, krew lub inne płyny ustrojowe.',
                    'Plamy, które wymagają prania tapicerki albo materaca.',
                    'Usuwanie zapachu dymu.',
                ],
                'Jak to sprawdzamy' => [
                    'Przy zwrocie oglądamy kampera razem z Tobą i robimy zdjęcia do protokołu.',
                    'Jeśli naliczamy opłatę, pokazujemy zdjęcia i mówimy, za co. Przy czyszczeniu specjalistycznym wysyłamy kopię faktury.',
                    'Kwotę potrącamy z kaucji.',
                ],
            ],
        ],
        'platnosci' => [
            'title' => 'Rezerwacja i płatności',
            'groups' => [
                '' => [
                    'Wysyłasz zapytanie, a my potwierdzamy dostępność, cenę i warunki. Zapytanie nie blokuje terminu.',
                    'Bez wpłaty zadatku na czas termin wraca do puli.',
                    'Przelew wysyłasz na rachunek podany w potwierdzeniu rezerwacji.',
                ],
            ],
        ],
        'kaucja' => [
            'title' => 'Kaucja',
            'groups' => [
                '' => [
                    'Kaucja wynosi {kaucja} i jest zwrotna.',
                    'Wpłacasz ją najpóźniej w dniu odbioru. Forma: {forma_kaucji}.',
                    'Oddajemy ją w ciągu {zwrot_kaucji} od zwrotu kampera, po potrąceniu ewentualnych należności, np. za szkody, braki w wyposażeniu i opłaty dodatkowe.',
                ],
            ],
        ],
        'rezygnacja' => [
            'title' => 'Rezygnacja i zmiana terminu',
            'groups' => [
                '' => [
                    'Rezygnację wyślij e-mailem na {email}. Liczy się dzień, w którym ją otrzymamy.',
                    '{zwrot_po_rezygnacji}',
                    'Zmiana terminu: {zmiana_terminu}',
                    'Jeśli to my odwołamy najem, {nasza_rezygnacja}',
                ],
            ],
        ],
        'ubezpieczenie' => [
            'title' => 'Ubezpieczenie',
            'groups' => [
                '' => [
                    'Ubezpieczenie jest w cenie najmu.',
                    'Udział własny w szkodzie wynosi do {udzial_wlasny}.',
                ],
            ],
        ],
        'kilometry' => [
            'title' => 'Kilometry',
            'groups' => ['' => ['W cenie: {limit_km}.']],
        ],
        'zwierzeta' => [
            'title' => 'Zwierzęta',
            'groups' => [
                '' => [
                    'Nasza zasada: {zwierzeta}.',
                    'Możesz zabrać najwyżej 2 zwierzęta. Przewozisz je w transporterze albo w szelkach przypiętych do pasa bezpieczeństwa.',
                    'Zwierzęta nie wchodzą na łóżka.',
                    'Szkody i sierść, której nie da się usunąć zwykłym sprzątaniem, rozliczamy z kaucji.',
                ],
            ],
        ],
        'zakazy' => [
            'title' => 'Palenie, festiwale i inne zakazy',
            'groups' => [
                '' => [
                    'W kamperze nie wolno palić, także e-papierosów. Za złamanie zakazu: {opłata: Palenie w kamperze}.',
                    'Kamperem nie wolno jechać na festiwale ani inne imprezy masowe.',
                    'Nie wolno też podnajmować kampera, brać udziału w rajdach i wyścigach ani przewozić materiałów niebezpiecznych.',
                    'Nie wolno prowadzić po alkoholu, środkach odurzających ani lekach, które wykluczają prowadzenie.',
                ],
            ],
        ],
        'zagranica' => [
            'title' => 'Wyjazdy za granicę',
            'groups' => [
                '' => [
                    'Bez dodatkowej zgody: kraje Unii Europejskiej, Norwegia, Islandia, Liechtenstein, Szwajcaria i Wielka Brytania.',
                    'Tylko za naszą pisemną zgodą: Albania, Bośnia i Hercegowina, Czarnogóra, Macedonia Północna, Serbia i Turcja.',
                    'Zakaz wjazdu: {kraje_wylaczone} oraz kraje, do których MSZ odradza wszelkie podróże.',
                    'Za wjazd do kraju zakazanego albo bez wymaganej zgody płacisz 5000 zł kary, a szkody pokrywasz w pełnej wysokości.',
                ],
            ],
        ],
        'oplaty' => [
            'title' => 'Opłaty dodatkowe',
            'groups' => [],
        ],
    ],
];
