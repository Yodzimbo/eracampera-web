<?php

declare(strict_types=1);

return [
    'title' => 'Zapytaj o wolny termin',
    'description' => 'Wyślij zapytanie o wolny termin kampera w Kamieńcu Wrocławskim. To nie rezerwacja: sprawdzimy dostępność i odpiszemy z ceną i warunkami.',
    'breadcrumb' => 'Zapytanie',
    'intro' => 'Podaj termin i kamper, który Cię interesuje – sprawdzimy dostępność i odpiszemy.',
    'intro_with_time' => 'Podaj termin i kamper, który Cię interesuje – sprawdzimy dostępność i odpiszemy :time.',
    'prefer_call' => 'Wolisz zadzwonić?',

    'required_hint' => 'Pola oznaczone * są wymagane.',
    'term' => 'Termin',
    'any_camper' => 'Bez znaczenia',
    'change_camper' => 'zmień',
    'change_camper_label' => 'zmień kamper',
    'flexible_term' => 'termin elastyczny ±:days',
    'not_flexible' => 'nie',

    'labels' => [
        'camper' => 'Kamper',
        'pickup_date' => 'Data odbioru *',
        'return_date' => 'Data zwrotu *',
        'flexible_days' => 'Termin elastyczny',
        'people' => 'Liczba osób',
        'name' => 'Imię i nazwisko *',
        'email' => 'E-mail',
        'phone' => 'Telefon',
        'message' => 'Wiadomość (opcjonalnie)',
        'website' => 'Nie wypełniaj tego pola',
    ],
    'contact_hint' => 'Podaj e-mail albo telefon (jedno wystarczy).',
    'message_hint' => 'Dokąd jedziecie? Coś, o czym powinniśmy wiedzieć?',
    'message_hint_advice' => 'Powiedz nam, ile osób jedzie, dokąd się wybieracie i jak planujecie podróżować. Podpowiemy, który z naszych kamperów najlepiej pasuje do Waszego wyjazdu.',
    'consent' => 'Zgadzam się na przetwarzanie moich danych w celu odpowiedzi na to zapytanie.',
    'consent_policy' => ['Więcej w', 'polityce prywatności'],

    'minimum_hint' => ':season: minimalny najem to :minimum, a Twój termin ma :days. Zapytanie i tak możesz wysłać.',
    'seats' => ':camper ma :count miejsce|:camper ma :count miejsca|:camper ma :count miejsc',

    'submit' => 'Wyślij zapytanie',
    'submitting' => 'Wysyłamy…',
    'not_booking' => 'To zapytanie, a nie rezerwacja. Odpowiemy z potwierdzeniem dostępności, ceną i warunkami.',
    'not_booking_with_time' => 'To zapytanie, a nie rezerwacja. Odpowiemy :time z potwierdzeniem dostępności, ceną i warunkami.',

    'summary' => 'Popraw zaznaczone pola (:count).',
    'errors' => [
        'camper.in' => 'Tego kampera nie ma już na stronie. Wybierz inny albo „Bez znaczenia”.',
        'pickup_date.required' => 'Podaj datę odbioru.',
        'pickup_date.date_format' => 'Podaj datę odbioru.',
        'pickup_date.after_or_equal' => 'Data odbioru nie może być w przeszłości.',
        'return_date.required' => 'Podaj datę zwrotu.',
        'return_date.date_format' => 'Podaj datę zwrotu.',
        'return_date.after' => 'Data zwrotu musi być późniejsza niż data odbioru.',
        'flexible_days.required' => 'Wybierz z listy, o ile dni można przesunąć termin.',
        'flexible_days.in' => 'Wybierz z listy, o ile dni można przesunąć termin.',
        'people.required' => 'Wybierz liczbę osób z listy.',
        'people.in' => 'Wybierz liczbę osób z listy.',
        'name.required' => 'Podaj imię i nazwisko.',
        'name.regex' => 'Podaj imię i nazwisko.',
        'name.max' => 'Imię i nazwisko może mieć najwyżej :max znaków.',
        'contact.required' => 'Podaj e-mail albo telefon.',
        'email.max' => 'Adres e-mail może mieć najwyżej :max znaków.',
        'email.email' => 'Sprawdź adres e-mail.',
        'email.regex' => 'Sprawdź adres e-mail.',
        'phone.max' => 'Numer telefonu może mieć najwyżej :max znaków.',
        'phone' => 'Sprawdź numer telefonu. Powinien mieć 9 cyfr.',
        'message.max' => 'Wiadomość może mieć najwyżej :max znaków.',
        'consent.accepted' => 'Zaznacz zgodę, żebyśmy mogli odpowiedzieć.',
    ],

    // Z numerem telefonu z panelu po „Zadzwoń:”.
    'failure' => [
        'server' => ['Nie udało się wysłać zapytania.', 'Wpisane dane zostały w formularzu. Możesz też spróbować wysłać jeszcze raz.'],
        'network' => ['Brak sieci.', 'Wpisane dane zostały w formularzu. Gdy wróci zasięg, wyślij zapytanie ponownie.'],
        'blocked' => ['Nie udało się wysłać zapytania.', 'Wpisane dane zostały w formularzu. Spróbuj ponownie za kilka minut.'],
        'expired' => ['Formularz był otwarty zbyt długo, więc go odświeżyliśmy.', 'Wpisane dane zostały. Sprawdź je i wyślij zapytanie jeszcze raz.'],
        'not_loaded' => ['Formularz się nie wczytał.', 'Odśwież stronę i spróbuj jeszcze raz.'],
        'script' => ['Formularz wymaga JavaScriptu.', 'Włącz go w przeglądarce i odśwież stronę.'],
        'call' => 'Zadzwoń:',
    ],

    'step' => 'Krok :number',
    'steps_title' => 'Co będzie dalej',
    'steps' => [
        'response' => [
            'title' => 'Odpowiedź :time',
            'short_title' => 'Odpowiedź',
            'text' => 'Potwierdzenie dostępności, cena i warunki – na e-mail albo telefon podany w zapytaniu.',
        ],
        'advance' => [
            'title' => 'Zadatek :percent% w ciągu :days od potwierdzenia',
            'short_title' => 'Zadatek',
            'text' => 'Wpłata zadatku potwierdza rezerwację.',
        ],
        'pickup' => [
            'title' => 'Odbiór w Kamieńcu Wrocławskim',
            'text' => 'Instruktaż i Księga Pokładowa.',
        ],
    ],
    'other_term' => 'Jeśli termin będzie zajęty, zaproponujemy inny albo drugi kamper.',

    // Dopiski do wiadomości dla obsługi w Vanyard.
    'vanyard' => [
        'correction' => 'Klient poprawił zapytanie. To zastępuje numer :ref.',
        'flexible' => 'Termin elastyczny: ±:days.',
    ],

    'sent' => [
        'title' => 'Dziękujemy, zapytanie dotarło.',
        'step' => 'Krok :number',
        'steps_title' => 'Co dalej',
        'summary' => 'Twoje zapytanie',
        'camper' => 'Kamper',
        'term' => 'Termin',
        'people' => 'Osoby',
        'contact' => 'Kontakt',
        'mail' => 'Podsumowanie zapytania i te kroki powinny przyjść też na adres',
        'mail_fallback' => 'Jeśli mail nie dotrze, nic straconego: zapytanie mamy i odpiszemy.',
    ],

    // Mail do klienta. Reszta tekstów jest ta sama co na potwierdzeniu.
    'mail' => [
        'subject' => 'Twoje zapytanie o kampera: :term',
        'intro' => 'Sprawdzimy dostępność i odpiszemy. Poniżej jest podsumowanie.',
        'intro_corrected' => 'Mamy poprawione dane. To podsumowanie zastępuje poprzednie.',
        'not_booking' => 'To zapytanie, a nie rezerwacja.',
    ],
];
