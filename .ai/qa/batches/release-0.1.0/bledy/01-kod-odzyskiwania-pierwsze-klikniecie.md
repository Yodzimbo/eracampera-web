# 01: Logowanie kodem odzyskiwania wymaga dwóch kliknięć „Potwierdź logowanie”

- **Waga:** minor
- **Gdzie:** `/admin/login`, krok „Zweryfikuj swoją tożsamość” → „Użyj kodu odzyskiwania”
- **Tested head:** 6bf6c61 (PR #51)
- **Środowisko:** `test-env-up.sh` (127.0.0.1:8765), Chrome z agent-browser 0.41.2, 1440 × 900

## Kroki

1. Zaloguj się kontem obsługi z włączoną aplikacją z kodami (e-mail i hasło).
2. Na ekranie „Zweryfikuj swoją tożsamość” kliknij „Użyj kodu odzyskiwania”.
3. Kliknij pole „Lub wprowadź kod odzyskiwania” i wpisz z klawiatury nieużyty kod zapasowy.
4. Kliknij raz „Potwierdź logowanie”.

## Oczekiwane

Jedno kliknięcie loguje do panelu (albo pokazuje komunikat o złym kodzie).

## Faktyczne

Po pierwszym kliknięciu nic się nie dzieje: strona zostaje na `/admin/login`, bez komunikatu. W ruchu sieciowym jest jedno żądanie `POST /livewire-…/update`, czyli tylko zapis pola po utracie fokusu. Dopiero drugie kliknięcie loguje (z dobrym kodem) albo pokazuje „Wprowadzony kod odzyskiwania jest nieprawidłowy.” (z użytym kodem). Powtórzone 3 razy: 2 razy przy wpisaniu kodu przez `fill`, raz przy wpisaniu z klawiatury. Gdy zatwierdzić kod klawiszem Enter, logowanie działa za pierwszym razem.

Prawdopodobna przyczyna (do potwierdzenia przy naprawie): pole kodu w Filament ma `->live(onBlur: true)` (`vendor/filament/filament/src/Auth/MultiFactor/App/AppAuthentication.php:462`). Kliknięcie przycisku zabiera fokus z pola, wysyła żądanie, a w tym czasie przycisk jest zablokowany, więc samo kliknięcie przepada. Błąd jest w pakiecie, nie w kodzie projektu (`AppAuthentication::make()->recoverable()` w `app/Providers/Filament/AdminPanelProvider.php`).

## Zrzuty

- `zrzuty/pr51-12-kod-odzyskiwania-po-pierwszym-kliknieciu.png`: stan po pierwszym kliknięciu (pole wypełnione, brak komunikatu)
- `zrzuty/pr51-10-kod-odzyskiwania-wynik.png`: to samo przy pierwszej próbie

## Wpływ

Kod zapasowy jest awaryjną drogą do panelu (zgubiony telefon). Obsługa może uznać, że kod nie działa. Kod nie przepada, a drugie kliknięcie albo Enter działają, stąd waga minor.
