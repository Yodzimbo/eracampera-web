# panel-003: Kod z aplikacji nadal loguje do panelu po zmianie kroku drugiego składnika

- **Priorytet:** wysoki
- **Rodzaj:** pozytywny
- **Źródło oczekiwanego wyniku:** decyzja D121 (drugi składnik obowiązkowy, komentarz w `app/Providers/Filament/AdminPanelProvider.php`); zgłoszenie #112 zmienia tylko drogę kodem odzyskiwania
- **Test:** [`tests/Browser/PanelLoginTest.php`](../../../tests/Browser/PanelLoginTest.php), test „kod z aplikacji nadal loguje do panelu”
- **Uruchomienie:** `vendor/bin/pest --compact tests/Browser/PanelLoginTest.php --filter='kod z aplikacji'`

## Given
Konto obsługi z aplikacją z kodami.

## When
Obsługa loguje się e-mailem i hasłem i wpisuje bieżący 6-cyfrowy kod z aplikacji.

## Then
Po wpisaniu ostatniej cyfry panel sam się otwiera pod `/admin` („Wyloguj” widoczne), bez klikania.

## Kroki
| Krok | Działanie | Oczekiwany wynik |
|---|---|---|
| 1 | `/admin/login`, e-mail i hasło, „Zaloguj się” | „Zweryfikuj swoją tożsamość” |
| 2 | Wpisz bieżący kod z aplikacji | `/admin`, „Wyloguj” |

## Przypadki brzegowe
- Zły kod z aplikacji nie wpuszcza: `tests/Feature/Filament/TwoFactorTest.php`, „samo hasło nie wpuszcza do panelu, hasło i kod z aplikacji tak”.
