# Zdanie o mailu na stronie po wysłaniu zapytania

Extends: .ai/specs/implemented/2026-12-17-strona-zapytania.md
Extends: .ai/specs/implemented/2026-12-17-maile-i-usuwanie-danych.md

- **Data:** 2026-12-23
- **Zgłoszenie:** #101
- **Status:** wdrożona w PR 140 (odbiór QA agenta na polecenie właściciela 2026-12-23, `QA head: 5f716e1`, PASS)

## 📝 TLDR

Strona `/zapytanie/wyslano` zawsze mówi klientowi, który podał e-mail: „Podsumowanie zapytania i te kroki wysyłamy też na adres …”. Od #90 na jeden adres wychodzą najwyżej 3 potwierdzenia na godzinę, więc przy czwartym zapytaniu w tej godzinie strona obiecuje mail, który nie przyjdzie. Po zmianie zdanie nie obiecuje wysyłki i mówi, co dalej, gdy mail nie dotrze. Brzmi tak samo przy każdym zapytaniu z e-mailem, więc strona dalej nie zdradza limitu (D173).

## 📝 Problem Statement

Klient, który w ciągu godziny wysyła czwarte zapytanie z tym samym adresem, czyta, że mail już wychodzi, i czeka na niego. Mail nie przyjdzie, bo `SendInquiryMail::sendConfirmation()` pomija wysyłkę ponad limit (`app/Jobs/SendInquiryMail.php:112-116`). Obserwacja FR-001 z sesji QA PR 100 (`fc1bb28`), potwierdzona przez właściciela w odbiorze (faza 18).

Ta sama obietnica jest nieprawdziwa także poza limitem: mail może trafić do spamu, adres może mieć literówkę, a poczta może zawieść (7 prób przez ok. 21 godzin, potem tylko wpis w logu).

## 📝 Prior spec drift

- `.ai/specs/implemented/2026-12-17-maile-i-usuwanie-danych.md` § Maile, tabela, wiersz „Kiedy” dla klienta: „gdy podał e-mail”. Kod: gdy podał e-mail **i** na ten adres wyszły w ostatniej godzinie mniej niż 3 potwierdzenia (`app/Jobs/SendInquiryMail.php:35,110-119`, #90, D173). Różnica zamierzona: limit wszedł poprawką jednego miejsca bez specyfikacji (dziennik `.ai/runs/2026-12-21-limit-potwierdzen-email.md`), zapis jest w `.ai/specs/engineering-standards.md:111`. Ta specyfikacja niczego w limicie nie zmienia.
- Ta sama specyfikacja, § Maile: „Potwierdzenie na stronie pokazuje zdanie o mailu tylko wtedy, gdy klient podał e-mail (s05-4)”. Kod zgodny (`resources/views/pages/inquiry-sent.blade.php:10-11`, test `tests/Feature/Pages/InquiryTest.php:60`). Zmienia się tylko treść zdania, nie warunek.
- Ten sam bezwarunkowy zapis „jeśli podał e-mail, dostaje podsumowanie” jest w `.ai/specs/product-brief.md:85` (L04, D62) i w kryterium s05-4 (`docs/design/kryteria-ekranow.md:110`); audyt S4 (`.ai/maintenance/2026-12-23-audit.md:120`). Różnica zamierzona (limit z #90). Ta specyfikacja tych plików nie zmienia; decyzja o nich w kroku 25.7.

## 📝 Proposed Solution

Nowe brzmienie (zatwierdzone przez właściciela 2026-12-23):

> Podsumowanie zapytania i te kroki powinny przyjść też na adres **anna@example.com**. Jeśli mail nie dotrze, nic straconego: zapytanie mamy i odpiszemy.

Zdanie pokazuje się jak dziś, tylko gdy klient podał e-mail, i brzmi tak samo bez względu na limit.

Odrzucone:
- **Zdanie tylko poniżej limitu.** Strona wyglądałaby inaczej ponad limitem (wbrew D173). Do tego strona wyświetla się, zanim kolejka wyśle mail, więc w tej chwili nie wiadomo, czy wyjdzie.
- **Usunięcie zdania.** Adres jest w podsumowaniu („Kontakt”), ale klient traci informację, gdzie szukać maila i co robić, gdy nie przyjdzie.
- **Żywa specyfikacja w `.ai/specs/capabilities/`** (krok Archive skilla). Bez nowego katalogu: delta zostaje tutaj, a po wdrożeniu specyfikacja idzie do `implemented/` (zasada 11 w `SDLC.md`). Decyzja właściciela 2026-12-23.

Formularze rezerwacyjne i kontaktowe zwykle mówią „wysłaliśmy potwierdzenie” i dopisują, co zrobić, gdy nie dotrze (sprawdzić spam, zadzwonić). My bierzemy tylko tę drugą część: nie twierdzimy, że mail wyszedł, bo wysyła go kolejka.

## 📝 Delta

### Capability: potwierdzenie-zapytania

#### MODIFIED Requirement: Zdanie o mailu na potwierdzeniu
Strona `/zapytanie/wyslano` SHALL pokazywać, tylko gdy zapytanie ma adres e-mail, zdanie „Podsumowanie zapytania i te kroki powinny przyjść też na adres {adres}. Jeśli mail nie dotrze, nic straconego: zapytanie mamy i odpiszemy.”, takie samo bez względu na to, czy potwierdzenie wyjdzie, zatrzyma je limit, czy zawiedzie poczta. Dziś zdanie brzmi „Podsumowanie zapytania i te kroki wysyłamy też na adres {adres}.”

##### Scenario: Klient podał e-mail
- WHEN klient z adresem `anna@example.com` zobaczy potwierdzenie
- THEN widzi „Podsumowanie zapytania i te kroki powinny przyjść też na adres anna@example.com. Jeśli mail nie dotrze, nic straconego: zapytanie mamy i odpiszemy.”

##### Scenario: Ponad limit potwierdzeń
- WHEN na adres wyszły w tej godzinie już 3 potwierdzenia, a klient wysyła czwarte zapytanie z tym adresem
- THEN strona potwierdzenia czwartego zapytania ma ten sam akapit o mailu co pierwszego, a zadanie potwierdzenia nie wysyła maila do klienta

##### Scenario: Klient podał tylko telefon
- WHEN zapytanie nie ma adresu e-mail
- THEN zdania o mailu nie ma

Frozen by: `tests/Feature/Pages/InquiryTest.php` (test „s05-4: zdanie o mailu jest tylko wtedy, gdy klient podał e-mail”)

## 📝 Architecture

- Tekst jest w `lang/pl/inquiry.php` (`sent.mail`). Pierwsze zdanie zostaje w tym kluczu, drugie dostaje nowy klucz `sent.mail_fallback`, bo w widoku między nimi stoi pogrubiony adres (`resources/views/pages/inquiry-sent.blade.php:11`). Oba zdania w tym samym akapicie.
- Kod limitu (`SendInquiryMail`), mail do klienta i kolejka bez zmian. Klucz `sent.mail` nie występuje w mailu, tylko na stronie.
- Prototyp `prototypes/makiety/index.html:1140` ma jeszcze brzmienie „wysłaliśmy też na adres” i zostaje bez zmian: to zapis makiety z fazy projektowania, a obowiązujący tekst jest w `lang/pl/inquiry.php`.

## 📝 UI/UX

Akapit pod nagłówkiem „Dziękujemy, zapytanie dotarło.” jest o jedno zdanie dłuższy. Układ, styl i warunek wyświetlania bez zmian; długi adres dalej łamie `wrap-anywhere`.

Mockups: skipped — zmiana treści jednego akapitu, bez nowego ekranu i układu.

## 📝 Edge Cases & Failure Scenarios

- **Ponad limit, błąd poczty po 7 próbach, mail w spamie, literówka w adresie:** klient widzi to samo zdanie; drugie zdanie mówi mu, że zapytanie i tak dotarło.
- **Poprawione zapytanie** (nowe zapytanie zastępujące stare, `corrected_ref`): zdanie takie samo.
- **Wejście na potwierdzenie bez danych w sesji:** samo podziękowanie, bez zdania, jak dziś.

## 📝 Risks & Impact Review

- Zmiana tylko tekstu na stronie: jeden klucz zmieniony i jeden nowy, poprawione asercje w dwóch testach, jeden nowy test scenariusza ponad limitem. Bez migracji, konfiguracji i zmian w publicznych adresach (`BACKWARD_COMPATIBILITY.md` bez zmian). Wycofanie: przywrócenie starego tekstu.
- Tekst widoczny dla klienta: PR dostaje `needs-qa`, odbiór robi właściciel.

## 📝 Decisions in play

- D173 (właściciel, komentarz w #90): limit 3 potwierdzeń na godzinę na adres, strona wygląda tak samo przy każdym zapytaniu. Specyfikacja jej nie zmienia; brzmienie jest dobrane tak, żeby ją utrzymać. D173 nie ma w tabeli decyzji `product-brief.md`.
- `docs/design/zasady-strony.md` § 1: tekst bez obietnic; brzmienie zatwierdził właściciel.

## 📋 Phasing

Jedna faza: nowe brzmienie zdania na potwierdzeniu.

## 📋 Implementation Plan

### Phase 1: Zdanie o mailu bez obietnicy wysyłki

1. **Charakteryzacja:** test „s05-4” w `tests/Feature/Pages/InquiryTest.php:60` już opisuje dzisiejsze brzmienie i warunek. Uruchom go na niezmienionym kodzie (zielony); nowego testu nie trzeba.
2. **Zmiana:** nowe brzmienie `sent.mail` i nowy klucz `sent.mail_fallback` w `lang/pl/inquiry.php`, drugi napis w tym samym akapicie i w tej samej linii widoku `resources/views/pages/inquiry-sent.blade.php` (inaczej `assertSeeText` na całych zdaniach trafi na inny odstęp po kropce). Zaktualizuj test „s05-4” do scenariuszy z delty: oba zdania przy e-mailu, brak obu bez e-maila. Dodaj test scenariusza „Ponad limit potwierdzeń”: wyczerp limit tak jak test T-06 (`tests/Feature/Jobs/SendInquiryMailTest.php:317`, trzy razy `handle()` potwierdzenia na ten sam adres), pokaż potwierdzenie czwartego zapytania i porównaj akapit z pierwszym, potem uruchom zadanie czwartego i sprawdź, że do klienta nic nie wyszło. Bez kopiowania prywatnego klucza limitu do testu.
3. **Przeglądarka:** popraw asercję w `tests/Browser/InquiryTest.php:95` na nowe brzmienie. Sprawdź `composer test`, `composer test:browser`, `composer lint`, `composer coverage`, `bash .github/scripts/tokens.sh`, `npm run build`. `composer test:mutate` niepotrzebny: `InquiryController` się nie zmienia.
4. **Po odbiorze:** przenieś tę specyfikację do `.ai/specs/implemented/` ostatnim commitem PR implementacji, przed scaleniem (zasada 11 w `SDLC.md`).
