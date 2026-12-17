<?php

declare(strict_types=1);

return [
    'title' => 'Cennik wynajmu kampera',
    'description' => 'Ceny wynajmu kampera za dobę w każdym sezonie, co jest w cenie, kaucja, zadatek, rezygnacja i opłaty dodatkowe. Wszystkie kwoty brutto.',
    'breadcrumb' => 'Cennik i warunki',
    'intro' => 'Cena za dobę zależy od sezonu. Wszystkie kwoty są brutto – to, co widzisz, jest tym, co płacisz za najem. Kaucja jest osobno i wraca do Ciebie po zwrocie kampera.',
    'from' => 'od',
    'per_day' => 'za dobę',
    'dates' => 'Terminy',
    'whole_year' => 'cały rok',
    'minimum' => 'Minimum',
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
        'extra_charges' => 'Opłaty dodatkowe',
        'rules' => 'Wiesz, na jakich zasadach podróżujesz.',
    ],

    'addon_price' => 'Cena: :price',

    // Zdania składa App\View\PricingPage, bo każde zależy od innego pola w panelu.
    'deposit' => [
        'title' => 'Kaucja :amount',
        'text' => 'Kaucja jest zwrotna. Wpłacasz ją najpóźniej w dniu odbioru.',
        'text_with_method' => 'Kaucja jest zwrotna. Wpłacasz ją najpóźniej w dniu odbioru, forma: :method.',
        'return' => 'Zwrot :terms.',
        'return_clean' => 'do :days, gdy protokół jest bez uwag',
        'return_settlement' => 'do :days, gdy trzeba coś rozliczyć',
        'or' => ', albo ',
        'excess' => 'Udział własny w szkodzie z AC: do :amount.',
    ],
    // Osobno tylko wtedy, gdy kaucja nie jest jeszcze ustalona.
    'damage_excess' => [
        'title' => 'Udział własny w szkodzie z AC',
        'text' => 'Do :amount.',
    ],
    'service_fee' => [
        'title' => 'Opłata serwisowa',
        'none' => 'Nie doliczamy jej.',
        'free' => 'nie doliczamy jej',
    ],
    'distance' => [
        'title' => 'Kilometry i paliwo',
        'limit' => 'Limit kilometrów: :limit.',
        'fuel' => 'Paliwo: odbierasz z pełnym bakiem i tak samo oddajesz.',
    ],

    'example' => [
        'note' => 'przykład, bez limitu km',
        'title' => ':season – tydzień (:days)',
        'service_fee' => '+ opłata serwisowa',
        'total' => 'Razem',
        'addons' => '+ dodatki, jeśli wybierzesz',
        'deposit' => 'Kaucja: :amount – zwrotna, nie wlicza się do kosztu.',
    ],

    'advance' => [
        'text' => 'Rezerwację potwierdza zadatek – :percent% ceny najmu.',
        'text_with_due' => 'Rezerwację potwierdza zadatek – :percent% ceny najmu, płatny w ciągu :days od potwierdzenia terminu.',
        'balance' => 'Pozostałe :percent% płacisz najpóźniej :days przed odbiorem.',
        'balance_at_pickup' => 'Pozostałe :percent% płacisz najpóźniej w dniu odbioru.',
    ],
    'cancellation' => [
        'text' => 'Rezygnacja: :tiers.',
        'tier' => ':when – :refund',
        'any_time' => 'w dowolnym terminie',
        'or_more' => ':days lub więcej przed wyjazdem',
        'between' => 'od :from do :to dni',
        'exactly' => ':days przed wyjazdem',
        'or_less' => ':days i mniej',
        'departure_day' => 'w dniu wyjazdu',
        'refund_all' => 'zwracamy całą wpłatę',
        'refund_half' => 'zwracamy połowę zadatku',
        'refund_part' => 'zwracamy :percent% zadatku',
        'refund_none' => 'zadatek przepada',
    ],

    'extra_charges' => [
        'intro' => 'Nie doliczamy nic, o czym nie wiesz. Opłaty pojawiają się tylko wtedy, gdy kamper wraca niezgodnie z umową.',
        'full_list' => 'Pełny cennik opłat dodatkowych dostajesz razem z umową.',
    ],

    'rules' => [
        'kicker' => 'Jasne zasady od początku',
        // O dokumentach powiemy, gdy będą zatwierdzone (#27).
        'intro' => 'Jeszcze przed rezerwacją możesz poznać najważniejsze warunki najmu.',
        'driver_age' => 'minimalny wiek kierowcy',
        'licence' => 'prawo jazdy kat. B',
        'deposit' => 'kaucja zwrotna',
        'insurance' => ['OC + AC + assistance', 'w cenie wynajmu'],
        'season' => ['Cały rok', 'wynajem kamperów'],
        'location' => ['Kamieniec Wrocławski', 'odbiór i zwrot'],
        'pets' => 'Zwierzęta',
        'pet_fee' => 'opłata :amount',
        'intro_with_documents' => 'Jeszcze przed rezerwacją możesz poznać najważniejsze warunki najmu i spokojnie zapoznać się z dokumentami.',
        'closing' => 'Poznajesz zasady, zanim podejmiesz decyzję.',
        'terms_link' => 'Zobacz ogólne warunki najmu',
        'agreement_link' => 'Zobacz wzór umowy',
    ],
];
