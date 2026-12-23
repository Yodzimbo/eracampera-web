# Panel Filament i pliki

Wnioski o formularzach, tabelach i plikach w panelu oraz o logowaniu z kodem z aplikacji. Przeniesione z `.ai/lessons.md` przy rotacji 2026-12-23 (#132); najnowsze na górze.

- 2026-12-22: kod odzyskiwania w panelu wymagał dwóch kliknięć, bo puste pole kodu z aplikacji miało jeszcze atrybut `required`, a Filament zdejmował go dopiero po odpowiedzi na wyjście z pola kodu odzyskiwania (#112). Zgłoszenie podejrzewało zablokowany przycisk; dopiero zapis zdarzeń `click`/`invalid`/`submit` pokazał blokadę przeglądarki. Gdy kliknięcie „nic nie robi”, nasłuchuj `invalid` w fazie przechwytywania, zanim uwierzysz w hipotezę ze zgłoszenia. Kody zapasowe w teście zapisuj jako `Hash::make()`, bo Filament sprawdza je jak hasła.
- 2026-12-17: wymagany kod z aplikacji Filament dokłada tylko do swoich stron. Własna trasa w `authenticatedRoutes()` wpuszczała konto bez aplikacji, więc ma middleware z `$panel->getMultiFactorAuthenticationRequiredMiddleware()`, jak podgląd dokumentu.
- 2026-12-17: `travelTo()` o ponad dobę do przodu kasuje wysłany w teście plik, bo Livewire sprząta stare pliki tymczasowe, i poprawny plik wygląda na zły typ. W teście z plikiem nie przestawiaj zegara.
- 2026-12-17: `fillForm()` nie wstawia wartości domyślnych do pól wewnątrz `Repeater`. W teście podaj każde wymagane pole fragmentu.
- 2026-12-17: tabela z `searchable()` i `reorderable()` naraz psuje kolejność, bo Filament numeruje od 1 tylko widoczne wiersze. W krótkiej liście nie dawaj wyszukiwania, a przeciąganie ogranicz do jednej grupy zakładką.
- 2026-12-17: reguła walidacji przy `RichEditor` dostaje dokument (tablicę), a nie HTML, i zapis kończył się błędem. Własna reguła ma obsłużyć tablicę, jak `KnownVariables`, a test ma zapisać formularz bez zmian.
- 2026-12-16: błędu z okienka w panelu (`ManageRecords`) `assertSee()` nie widzi, bo okienko renderuje się osobno. Treść błędu bierz z `errors()`.
- 2026-12-16: `toolbarButtons()` ogranicza tylko pasek edytora, a wklejone nagłówki i linki i tak trafiają do bazy (drugi H1 na karcie). O dozwolonych znacznikach decyduje `<x-rich-text>`.
- 2026-12-16: pliki sprawdzaj w regule walidacji, a nie w trakcie zapisu. Błąd drugiego pliku zostawiał w formularzu ścieżkę pierwszego i kolejny zapis już nie przechodził.
- 2026-12-16: `required()` zależne od pola pliku zostaje w przeglądarce po usunięciu pliku i blokuje zapis. Użyj `requiredWith()` z `markAsRequired()`.
- 2026-12-16: adres dysku `public` zawierał `APP_URL`, więc w panelu otwartym pod `127.0.0.1` zdjęcia się nie wczytywały i nie dało się ich usunąć. Adres plików jest względny (`/storage`); pełny składaj przez `url()` tam, gdzie jest potrzebny.
- 2026-12-16: wartość ustawiona przez `$set` w czasie zapisu pliku (`saveUploadedFileUsing`) nie trafia do bazy, bo Filament składa dane z kopii sprzed zapisu. Pole ukryte musi oddać `getRawState()`, jak w `PhotoFields::measured()`.
- 2026-12-16: pusty `RichEditor` zapisuje `<p></p>`, a nie `null`, więc puste pole wyglądało na wypełnione. Zamieniaj pusty akapit na `null` przy zapisie, jak w `CompanySettingsForm`.
