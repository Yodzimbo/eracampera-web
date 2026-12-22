# panel-001: Kod odzyskiwania wpisany z klawiatury loguje po jednym kliknięciu „Potwierdź logowanie”

- **Priorytet:** średni
- **Rodzaj:** pozytywny
- **Źródło oczekiwanego wyniku:** zgłoszenie #112, sekcja „Oczekiwane” (właściciel): jedno kliknięcie loguje do panelu
- **Test:** [`tests/Browser/PanelLoginTest.php`](../../../tests/Browser/PanelLoginTest.php), test „kod odzyskiwania wpisany z klawiatury loguje po jednym kliknięciu „Potwierdź logowanie” (#112)”
- **Uruchomienie:** `vendor/bin/pest --compact tests/Browser/PanelLoginTest.php --filter='loguje po jednym kliknięciu'`

## Given
Konto obsługi z aplikacją z kodami i dwoma nieużytymi kodami zapasowymi.

## When
Obsługa loguje się e-mailem i hasłem, wybiera „Użyj kodu odzyskiwania”, wpisuje kod z klawiatury i od razu, bez wychodzenia z pola, klika raz „Potwierdź logowanie”.

## Then
Panel otwiera się pod `/admin` („Wyloguj” widoczne), a użyty kod przepada (zostaje jeden).

## Kroki
| Krok | Działanie | Oczekiwany wynik |
|---|---|---|
| 1 | `/admin/login`, e-mail i hasło, „Zaloguj się” | „Zweryfikuj swoją tożsamość” |
| 2 | „Użyj kodu odzyskiwania” | Pole „Lub wprowadź kod odzyskiwania” |
| 3 | Kliknij pole i wpisz kod z klawiatury | Kod w polu |
| 4 | Jedno kliknięcie „Potwierdź logowanie” | `/admin`, „Wyloguj” |

## Przypadki brzegowe
- Przed poprawką przeglądarka zatrzymywała pierwsze kliknięcie na pustym, wymaganym polu kodu z aplikacji („Please fill out this field”), bo Filament zdejmował wymaganie dopiero po odpowiedzi na wyjście z pola kodu odzyskiwania.
- Pusty formularz nadal nie przechodzi: kodu z aplikacji pilnuje serwer (`tests/Feature/Filament/TwoFactorTest.php`).
