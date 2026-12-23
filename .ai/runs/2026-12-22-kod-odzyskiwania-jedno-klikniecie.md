# Kod odzyskiwania w panelu loguje po jednym kliknięciu (#112)

Status: done
Zgłoszenie: #112 (bug, priority-low, risk-low)
Specyfikacja: brak (poprawka jednego miejsca)

## Cele

- Potwierdzić przyczynę: pierwsze kliknięcie „Potwierdź logowanie” po wpisaniu kodu odzyskiwania przepada.
- Poprawka po stronie projektu, bez zmian w `vendor/` i bez zmiany zależności (Filament v5.12.6 jest najnowszy).
- Kod z aplikacji nadal loguje; zły kod odzyskiwania daje komunikat po pierwszym kliknięciu.

## Dziennik

- 2026-12-22: przyczyna potwierdzona tylko w części. `live(onBlur: true)` na `recoveryCode` (Filament, `AppAuthentication.php:462`) jest u źródła, ale kliknięcia nie zjada zablokowany przycisk: zapis zdarzeń w przeglądarce dał `click` na przycisku (`disabled=false`), potem `invalid` na `multiFactorChallengeForm.app.code` i brak `submit`. Pierwsze pole kodu z aplikacji ma atrybut `required`, dopóki serwer nie wie o kodzie odzyskiwania; Filament zdejmuje go dopiero odpowiedzią na wyjście z pola, a kliknięcie przychodzi wcześniej, więc blokuje je walidacja przeglądarki. Samo wyłączenie `live` pogarsza sprawę (dymek „Please fill out this field” przy każdym kliknięciu), więc poprawka zostawia `live` i w trybie kodu odzyskiwania zdejmuje tylko atrybut `required` z pola kodu z aplikacji (`App\Filament\Auth\AppAuthentication`, podpięta w `AdminPanelProvider`). Wymaganie kodu z aplikacji zostaje na serwerze. Testy: `tests/Browser/PanelLoginTest.php` (RED na kodzie Filament: 2 z 3 padają, kod z aplikacji przechodzi) i test w `TwoFactorTest` (atrybut, pusty formularz, zły i dobry kod). Scenariusze `.ai/qa/panel/panel-001…003`. Pułapka: kody zapasowe w teście trzeba zapisać jako `Hash::make()`. Zostało: przegląd Codexem (sesja główna), odbiór i scalenie przez właściciela.
- 2026-12-22: przegląd `om-auto-review-pr` (PR 116), poprawka z przeglądu: test w `TwoFactorTest` sprawdzał `required` przez `toContain()` na całym znaczniku `<input>`, więc przeszedłby też na `aria-required`. Teraz `appCodeInputIsRequired()` szuka samego atrybutu i pada, gdy pola nie ma; RED na kodzie Filament potwierdzony ponownie. Zostało: przegląd Codexem (sesja główna), odbiór i scalenie przez właściciela.
- 2026-12-22: merge `main` po scaleniu PR 115 (#113): konflikty w `AdminPanelProvider` (import `AppAuthentication` i `LocalAvatarProvider`) i `.ai/lessons.md` (dwa nowe wnioski), w obu zostają obie strony. qa-approved nadany za decyzją właściciela z czatu. Zostało: zielone CI i scalenie.
- 2026-12-23 (w PR kroku 25.3): PR 116 scalony 2026-12-22 (`eed8759`), poprawka weszła do `v0.1.1`. Zadanie zamknięte.
