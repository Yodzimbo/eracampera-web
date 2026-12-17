<?php

declare(strict_types=1);

return [
    // Używane, gdy pola „Wyszukiwarka” w panelu są puste.
    'seo' => [
        'title' => 'Kamper :name na wynajem',
        'description' => 'Kamper :name (:type) na wynajem: :seats, :sleeps, :length. Zobacz zdjęcia, układ wnętrza, wyposażenie i cenę za dobę.',
    ],

    'in_fleet' => 'we flocie',
    'inquiry' => 'Zapytaj o ten kamper',

    'gallery' => [
        'title' => 'Galeria zdjęć',
        'label' => 'Zdjęcia kampera, przewijane w poziomie',
        'credit' => 'zdjęcia poglądowe',
        'previous' => 'Poprzednie zdjęcie',
        'next' => 'Następne zdjęcie',
    ],

    'titles' => [
        'summary' => 'Najważniejsze w skrócie',
        'price' => 'Cena i termin',
        // Gdy w panelu nie ma jeszcze cen.
        'term' => 'Termin',
        'interior' => 'Wnętrze',
        'equipment' => 'Wyposażenie',
        'specs' => 'Parametry techniczne',
        'terms' => 'Warunki najmu w skrócie',
    ],

    'best_for' => 'Dla kogo:',

    'price' => [
        'per_day' => 'Cena za dobę',
        'deposit' => 'Kaucja zwrotna',
        'your_term' => 'Twój termin',
    ],

    'equipment' => [
        'included' => 'W cenie, bez dopłat',
        'inside' => 'W środku',
        'outside' => 'Na zewnątrz',
        'addons' => 'Na życzenie, za dopłatą',
        'insurance' => ['Ubezpieczenie', 'jest w cenie najmu.'],
    ],

    // Etykiety wierszy składanych w App\View\CamperFields i App\View\CamperPage.
    'summary' => [
        'seats' => 'Miejsca do jazdy',
        'sleeps' => 'Miejsca do spania',
        'length' => 'Długość',
        'gearbox' => 'Skrzynia biegów',
        'licence' => 'Prawo jazdy',
        'year' => 'Rok produkcji',
    ],
    'zones' => [
        'living_area' => 'Część dzienna',
        'above_living_area' => 'Nad częścią dzienną',
        'above_cab' => 'Nad kabiną',
        'kitchen' => 'Kuchnia',
        'bathroom' => 'Łazienka',
        'rear' => 'Z tyłu',
    ],
    'specs' => [
        'name' => 'Marka / model',
        'body_type' => 'Typ zabudowy',
        'engine' => 'Silnik',
        'gross_weight' => 'DMC',
        'heating' => 'Ogrzewanie',
        'water_tank' => 'Zbiornik wody',
        'windows' => 'Okna',
        'power_supply' => 'Prąd',
        'storage_space' => 'Schowki',
    ],
    'terms' => [
        'driver_age' => 'Wiek kierowcy',
        'licence' => 'Prawo jazdy',
        'cancellation' => 'Rezygnacja',
        'minimum' => 'Minimalny najem',
    ],

    'free_cancellation' => '{0} bez kosztów do dnia wyjazdu|{1} bez kosztów do 1 dnia przed wyjazdem|[2,*] bez kosztów do :count dni przed wyjazdem',
    'minimum_by_season' => 'od :count doby (zależy od sezonu)|od :count dób (zależy od sezonu)|od :count dób (zależy od sezonu)',
];
