<?php

declare(strict_types=1);

return [
    'title' => 'Cennik wynajmu kampera',
    'description' => 'Ceny wynajmu kampera za dobę w każdym sezonie, co jest w cenie, kaucja, zadatek, rezygnacja i opłaty dodatkowe. Wszystkie kwoty brutto.',
    'breadcrumb' => 'Cennik i warunki',
    'intro' => 'Ceny brutto za dobę zależą od sezonu. Zwrotną kaucję wpłacasz osobno.',
    'from' => 'od',
    'per_day' => 'za dobę',
    'dates' => 'Kiedy',
    'whole_year' => 'cały rok',
    'easter' => 'Wielkanoc',
    'minimum' => 'Najkrótszy najem',
    'same_price' => 'Ceny są takie same dla wszystkich kamperów.',
    'custom_quote' => 'Najem trwający dłużej niż :days wyceniamy indywidualnie.',
    'link' => 'Zobacz cennik i warunki',
    'empty' => 'Cennik właśnie aktualizujemy. Wkrótce pojawią się tu ceny.',

    'titles' => [
        'included' => 'W cenie najmu',
        'addons' => 'Dodatki',
        'costs' => 'Kaucja i opłaty',
        'example' => 'Przykład: tydzień w kamperze',
        'payment' => 'Zadatek i rezygnacja',
        'extra_charges' => 'Jak oddać kampera bez dopłat',
        'rules' => 'Wiesz, na jakich zasadach podróżujesz.',
    ],

    'addon_price' => 'Cena: :price',

    // Zdania składa App\View\PricingPage, bo każde zależy od innego pola w panelu.
    'deposit' => [
        'title' => 'Kaucja :amount',
        'text' => 'Kaucja jest zwrotna. Wpłacasz ją najpóźniej w dniu odbioru.',
        'text_with_method' => 'Kaucja jest zwrotna. Wpłacasz ją najpóźniej w dniu odbioru, forma: :method.',
        'return' => 'Zwrot :terms.',
        'return_any' => 'do :days od oddania kampera',
        'return_clean' => 'do :days, gdy protokół jest bez uwag',
        'return_settlement' => 'do :days, gdy trzeba coś rozliczyć',
        'or' => ', albo ',
        'excess' => 'Udział własny w szkodzie: do :amount.',
    ],
    // Osobno tylko wtedy, gdy kaucja nie jest jeszcze ustalona.
    'damage_excess' => [
        'title' => 'Udział własny w szkodzie',
        'text' => 'Do :amount.',
    ],
    'service_fee' => [
        'title' => 'Opłata serwisowa',
        'none' => 'Nie doliczamy jej.',
        'text' => ':amount za cały najem. To przygotowanie kampera, instruktaż przy odbiorze i zwykłe sprzątanie po zwrocie.',
        'free' => 'nie doliczamy jej',
    ],
    'mileage' => 'W cenie:',
    'fuel' => [
        'title' => 'Paliwo, gaz i AdBlue',
        'text' => 'Oddajesz kampera z takim poziomem, jaki był przy odbiorze. Zapisujemy go w protokole.',
    ],

    'example' => [
        'note' => 'Przykładowy koszt najmu na 7 dób.',
        'title' => ':season – tydzień (:days)',
        'service_fee' => '+ opłata serwisowa',
        'total' => 'Razem',
        'addons' => '+ dodatki, jeśli wybierzesz',
        'deposit' => 'Kaucja: :amount – zwrotna, nie wlicza się do kosztu.',
    ],

    // Terminy i kwoty są z panelu. Zasady bez pola w panelu (24 godziny, zmiana terminu, rabat) są tylko tutaj.
    'payments' => [
        'title' => 'Jak płacisz',
        'advance_when' => 'Po potwierdzeniu terminu',
        'advance_due' => 'Do :days od potwierdzenia terminu',
        'percent' => ':percent% ceny',
        'advance' => 'To zadatek, który rezerwuje kampera.',
        'balance_due' => 'Najpóźniej :days przed odbiorem',
        'balance_at_pickup' => 'Najpóźniej w dniu odbioru',
        'balance' => 'Reszta ceny najmu.',
        'balance_with_fee' => 'Reszta, razem z opłatą serwisową :amount.',
        'late' => 'Rezerwujesz mniej niż :days przed odbiorem? Całość płacisz od razu, w ciągu 24 godzin.',
    ],
    'cancellation' => [
        'title' => 'Co, jeśli zrezygnujesz?',
        'tier' => ':when – :what',
        'any_time' => 'w dowolnym terminie',
        'or_more' => ':days lub więcej przed wyjazdem',
        'between' => 'od :from do :to dni przed wyjazdem',
        'exactly' => ':days przed wyjazdem',
        'or_less' => ':days lub mniej przed wyjazdem',
        'departure_day' => 'w dniu wyjazdu',
        'refund_all' => 'Oddajemy wszystko',
        'refund_none' => 'Nie oddajemy ceny najmu',
        'retain_advance' => 'Zatrzymujemy zadatek',
        'retain_half' => 'Zatrzymujemy połowę ceny',
        'retain_part' => 'Zatrzymujemy :percent% ceny',
        'advance_note' => 'Czyli :percent% ceny.',
        'rest' => 'Resztę oddajemy w ciągu 7 dni.',
        'rest_with_fee' => 'Resztę oddajemy w ciągu 7 dni. Opłatę serwisową oddajemy zawsze.',
        'example' => 'Przykład: tydzień kosztuje :price. Rezygnujesz :days przed wyjazdem? Zatrzymujemy :retained i oddajemy :refund.',
        'example_with_fee' => 'Przykład: tydzień kosztuje :price. Rezygnujesz :days przed wyjazdem? Zatrzymujemy :retained i oddajemy :refund oraz opłatę serwisową.',
        'change_title' => 'Wolisz zmienić termin?',
        'change' => 'Raz możesz to zrobić za darmo, jeśli kamper jest wolny. Napisz najpóźniej 15 dni przed odbiorem i wybierz datę do 2 miesięcy od pierwotnej. Jeśli nowy termin jest w droższym sezonie, dopłacasz różnicę.',
        'by_us_title' => 'Jeśli to my odwołamy najem,',
        'by_us' => 'oddajemy wszystko i dajemy 10% rabatu na kolejną rezerwację, ważnego 12 miesięcy.',
    ],

    'extra_charges' => [
        'intro' => 'Wystarczy kilka prostych rzeczy. Obok widzisz, ile kosztuje każda z nich, jeśli się nie uda.',
        'cleaning' => 'Zwykłe sprzątanie po podróży robimy my, jest w opłacie serwisowej.',
        'late' => 'Wiesz, że się spóźnisz? Zadzwoń, ustalimy nową godzinę.',
        'full_list' => 'Pełną listę opłat dostajesz razem z umową.',
        'rules_link' => 'Zobacz wszystkie zasady najmu',
    ],

    'rules' => [
        'kicker' => 'Jasne zasady od początku',
        // O dokumentach powiemy, gdy będą zatwierdzone (#27).
        'intro' => 'Jeszcze przed rezerwacją możesz poznać najważniejsze warunki najmu.',
        'driver_age' => 'minimalny wiek kierowcy',
        'licence' => 'prawo jazdy kat. B',
        'deposit' => 'kaucja zwrotna',
        'insurance' => ['Ubezpieczenie', 'w cenie wynajmu'],
        'season' => ['Cały rok', 'wynajem kamperów'],
        'location' => ['Kamieniec Wrocławski', 'odbiór i zwrot'],
        'pets' => 'Zwierzęta',
        'pet_fee' => 'opłata :amount za cały najem',
        'intro_with_documents' => 'Jeszcze przed rezerwacją możesz poznać najważniejsze warunki najmu i spokojnie zapoznać się z dokumentami.',
        'closing' => 'Poznajesz zasady, zanim podejmiesz decyzję.',
        'terms_link' => 'Zobacz ogólne warunki najmu',
        'agreement_link' => 'Zobacz wzór umowy',
    ],
];
