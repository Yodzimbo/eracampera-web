# panel-002: Zły kod odzyskiwania daje komunikat już po pierwszym kliknięciu

- **Priorytet:** średni
- **Rodzaj:** negatywny
- **Źródło oczekiwanego wyniku:** zgłoszenie #112, sekcja „Oczekiwane” (właściciel): jedno kliknięcie pokazuje komunikat o złym kodzie
- **Test:** [`tests/Browser/PanelLoginTest.php`](../../../tests/Browser/PanelLoginTest.php), test „zły kod odzyskiwania daje komunikat już po pierwszym kliknięciu (#112)”
- **Uruchomienie:** `vendor/bin/pest --compact tests/Browser/PanelLoginTest.php --filter='zły kod odzyskiwania'`

## Given
Konto obsługi z aplikacją z kodami i kodami zapasowymi.

## When
Obsługa w kroku drugiego składnika wybiera „Użyj kodu odzyskiwania”, wpisuje z klawiatury kod, którego nie ma na liście, i klika raz „Potwierdź logowanie”.

## Then
Pod polem jest „Wprowadzony kod odzyskiwania jest nieprawidłowy.”, strona zostaje na `/admin/login`.

## Kroki
| Krok | Działanie | Oczekiwany wynik |
|---|---|---|
| 1 | `/admin/login`, e-mail i hasło, „Zaloguj się” | „Zweryfikuj swoją tożsamość” |
| 2 | „Użyj kodu odzyskiwania”, wpisz `kod-zly` | Kod w polu |
| 3 | Jedno kliknięcie „Potwierdź logowanie” | Komunikat o złym kodzie, nadal `/admin/login` |

## Przypadki brzegowe
- Dobry kod: [panel-001](panel-001-kod-odzyskiwania-jednym-kliknieciem.md).
