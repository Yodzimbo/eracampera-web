<?php

declare(strict_types=1);

return [
    'title' => 'Dopasuj kampera do swojej podróży',
    'breadcrumb' => 'Kampery',
    'empty' => 'Listę kamperów właśnie aktualizujemy. Wkrótce pojawią się tu modele.',

    // Klucze to wartości App\Enums\BodyType.
    'types' => [
        'semi_integrated' => [
            'plural' => 'półintegry',
            'audience' => 'para · rodzina',
            'lead' => 'Więcej przestrzeni do życia.',
            'text' => 'Dobry wybór, jeśli podczas podróży szczególnie cenisz przestrzeń wewnątrz kampera i komfort podczas dłuższych postojów.',
        ],
        'alcove' => [
            'plural' => 'alkowy',
            'audience' => 'rodzina · dwie pary',
            'lead' => 'Więcej miejsc do spania.',
            'text' => 'Dobry wybór dla rodziny albo dwóch par. Nad kabiną jest stałe łóżko, którego nie trzeba co wieczór rozkładać.',
        ],
    ],
    'see' => 'Zobacz :name',
    'see_type' => 'Zobacz :type (:count)',

    'help' => [
        'title' => 'Pomożemy Ci wybrać',
        'text' => 'Powiedz nam, ile osób jedzie, dokąd się wybieracie i jak planujecie podróżować. Podpowiemy, który z naszych kamperów najlepiej pasuje do Waszego wyjazdu.',
        'link' => 'Pomóżcie mi wybrać',
    ],

    'fleet' => [
        'title' => 'Nasze kampery',
        'text' => 'Wyjazd we dwoje? Rodzinne wakacje? Dłuższa objazdówka po Europie? Wybierz kampera, który najlepiej pasuje do Twojego sposobu podróżowania.',
        'label' => 'Kampery, na telefonie przewijane w poziomie',
        'of' => 'z',
        'previous' => 'Poprzedni kamper',
        'next' => 'Następny kamper',
        'note' => 'Parametry poglądowe według danych producenta.',
    ],

    'card' => [
        'size' => 'Osoby i długość',
        'beds' => 'Układ łóżek',
        'highlights' => 'Cechy',
        'per_day' => 'doba',
        'link' => 'Zobacz kampera',
        'inquiry' => 'Sprawdź termin',
    ],

    'photo_credit' => 'zdjęcie poglądowe',

    'floor_plan' => [
        'title' => 'Rzut :name',
        'caption' => ':name · rzut poglądowy · przód z lewej',
        'front' => 'przód z lewej',
        'zoom' => 'Powiększ',
        'zoom_out' => 'Pomniejsz',
        'close' => 'Zamknij',
        'area' => 'Rzut, przewijany w obu kierunkach',
        'hint' => 'Rzut poglądowy. Przesuń, żeby zobaczyć całość; „+” i „−” zmieniają powiększenie.',
    ],
];
