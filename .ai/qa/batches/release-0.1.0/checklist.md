# 🧪 Batch checklist: release-0.1.0

Range: 82e349d204cb3b724a1e4d88c509f178c258a2ce..a2dfbda619f0faf25f3ad655c2e47e2051b655bc · base: main · 60 PRs
Must test: 13 · agent-picked: 0 · covered: 47

Zakres podany ręcznie (`--range`), bo nie ma taga `green/*` ani wcześniejszej paczki QA: obejmuje całą historię od szkieletu (82e349d) do `origin/main` (a2dfbda). W zakresie są też 3 commity bez PR (dół pliku). PR 111 (`docs/changelog-0.1.0`, wydanie 0.1.0) jest poza zakresem: zmienia tylko dokumenty (`CHANGELOG.md`, `UPGRADE_NOTES.md`, `BACKWARD_COMPATIBILITY.md`, `.ai/lessons.md`, dzienniki w `.ai/runs/`), więc nie ma czego klikać.

Otwartych blokerów z wcześniejszych paczek nie ma (szukane: otwarte zgłoszenia z etykietą `qa-blocker`; tej etykiety w repozytorium jeszcze nie ma).

**Przygotowanie środowiska**

- `sh .ai/scripts/test-env-up.sh`: osobna baza, `migrate:fresh --seed`, konto obsługi `obsluga@example.com` (hasło demo w skrypcie), poczta do logu.
- Kolejka nie ma workera. Do punktów o wysyłce do Vanyard i mailach uruchom `php artisan queue:work` z tymi samymi zmiennymi co serwer (`.ai/qa/knowledge-base/risk-hotspots.md`).
- Limit 5 zapytań w 10 minut z jednego IP: przy wielu wysyłkach testuj na drugim egzemplarzu albo odczekaj.
- Działanie bez sieci jest lokalnie wyłączone. Do #50 potrzebny egzemplarz z `SERVICE_WORKER=true` na osobnym porcie, nie `127.0.0.1:8000` (`.ai/lessons.md`, 2026-12-17).

## 🧪 Smoke

Główne ścieżki strony (z `AGENTS.md`, `php artisan route:list --except-vendor` i seederów). Najemców ani organizacji w projekcie nie ma, więc punkt o drugim najemcy nie dotyczy.

- [ ] Start środowiska skryptem → migracje i seedery przechodzą, `/` i `/admin/login` odpowiadają bez błędu.
- [ ] `/` (strona główna) → wczytuje się, ceny sezonów widoczne, szybkie zapytanie da się wypełnić.
- [ ] `/kampery` → lista z dopasowaniem; otwórz `/kampery/baron-573` → zdjęcia, wnętrze z rzutem, wyposażenie, ceny sezonów, formularz zapytania.
- [ ] `/kampery/porownaj?modele=baron-573,baron-65` → dwa modele obok siebie.
- [ ] `/cennik` → sezony, opłaty i warunki najmu.
- [ ] `/zapytanie` → wypełnij i wyślij → `/zapytanie/wyslano` z podsumowaniem (imię, e-mail, termin); po odświeżeniu to samo; w innej przeglądarce ten sam adres pokazuje samo podziękowanie, bez danych (scenariusz `.ai/qa/zapytanie/zapytanie-004-potwierdzenie-po-czasie.md`, kroki 1–3).
- [ ] `/faq`, `/ksiega-pokladowa`, `/jak-to-dziala`, `/o-nas`, `/kontakt` → wczytują się, treść z seederów.
- [ ] `/regulamin`, `/polityka-prywatnosci`, `/polityka-cookies`, `/ogolne-warunki-najmu`, `/wzor-umowy-najmu` → przy dokumentach w stanie projektu strona 404 w wyglądzie EraCampery (zatwierdzenie sprawdza #48).
- [ ] `/offline` → strona „Jesteś offline” z telefonem i linkiem do Księgi.
- [ ] `/admin/login` kontem obsługi → panel każe najpierw dodać aplikację z kodami (#51), potem wpuszcza. Sezony → zmień cenę, zapisz, odśwież: cena zostaje, `/cennik` pokazuje nową. Wyloguj → `/admin` prowadzi z powrotem do logowania.
- [ ] Jedna podstrona przy 320 px i 1440 px → bez przewijania w bok.

## ⚠️ Must test

13 PR-ów z etykietą `qa-approved`, której nie potwierdza żaden zapisany odbiór na końcowym commicie PR: nie ma komentarza z `QA head:`, a etykieta pojawiła się kilka sekund lub minut przed scaleniem. W #43 etykieta jest nawet starsza niż ostatni commit. Kolejność dla krótkiej sesji: #51, #41, #42, #40, #48, #43, #49, #50, #55, #56, #54, #52, #53.

### Panel i publikacja

- [ ] #51 Przygotowanie do publikacji: wyszukiwarka, kod z aplikacji, bezpieczeństwo, site:check (#30) (qa-approved bez zapisanego odbioru)
  - Where: `/admin/login`, `/admin/profile`; w konsoli `php artisan site:check`; `/sitemap.xml`, `/robots.txt`.
  - Verify: pierwsze logowanie → wymóg dodania aplikacji z kodami i 8 kodów zapasowych; kolejne logowanie → hasło i kod; `/admin/profile` → kody zapasowe i zmiana aplikacji; `site:check` → lista braków (m.in. dane przykładowe z seedera, dokumenty bez zatwierdzenia); `/robots.txt` poza produkcją → `Disallow: /`.
  - Can go wrong: nie da się wejść do panelu po dodaniu aplikacji albo kod zapasowy nie działa; `site:check` milczy przy przykładowych danych.

### Zapytanie i wysyłka do Vanyard

- [ ] #41 Wysyłka zapytań do Vanyard (#22) (qa-approved bez zapisanego odbioru)
  - Where: wyślij zapytanie na `/zapytanie`, uruchom `queue:work`, potem panel → Zapytania (`/admin/inquiries`) i podgląd zapytania (`/admin/inquiries/{id}`).
  - Verify: bez adresu i klucza Vanyard zapytanie kończy ze stanem „Błąd do sprawdzenia”, a liczba przy menu rośnie; filtr „Do wysłania ponownie” je pokazuje; podgląd ma powód błędu i treść wysyłki; „Wyślij ponownie” dodaje wysyłkę do kolejki. Klient i tak widzi zwykłe potwierdzenie.
  - Can go wrong: zapytanie bez żadnego stanu wysyłki (zginęło); „Wyślij ponownie” tworzy duplikat albo nic nie robi.
- [ ] #42 Maile o zapytaniu i usuwanie danych po 90 dniach (#23) (qa-approved bez zapisanego odbioru)
  - Where: `/zapytanie/wyslano` po wysłaniu z e-mailem i bez; treść maili w logu aplikacji (poczta `log`) po `queue:work`; panel → Zapytania.
  - Verify: z e-mailem → na potwierdzeniu zdanie o mailu, w logu mail do klienta (podsumowanie i 3 kroki, bez imienia i wiadomości) i kopia do firmy na adres z „Danych firmy”; bez e-maila → brak zdania o mailu i tylko kopia do firmy.
  - Can go wrong: zdanie o mailu przy zapytaniu bez adresu; w mailu do klienta imię albo treść wiadomości; błąd poczty blokuje zapis zapytania. Usuwania danych po 90 dniach (zadanie codziennie o 3:00) nie da się wygodnie sprawdzić ręcznie; pokrywają je testy, więc ten punkt zostaje niesprawdzony ręcznie.
- [ ] #40 Formularz zapytania na karcie kampera (#21) (qa-approved bez zapisanego odbioru)
  - Where: `/kampery/baron-573` i `/kampery/baron-65`, sekcja „Cena i termin”, na telefonie i komputerze.
  - Verify: wybór daty odbioru → oznaczenie „Twój termin” przy właściwym sezonie; 5 osób; wysłanie z błędami → komunikaty przy polach; „zmień” → `/zapytanie` z wpisanymi danymi, „wstecz” oddaje je karcie; po wysłaniu w panelu źródło „Karta kampera”.
  - Can go wrong: dane giną po „zmień”/„wstecz”; na telefonie formularz nad ceną zamiast pod nią; przycisk „Zapytaj o ten kamper” nie przenosi do formularza.

### Dokumenty prawne

- [ ] #48 Dokumenty prawne: strony, PDF umowy i panel ze statusem (#27) (qa-approved bez zapisanego odbioru)
  - Where: panel → Dokumenty prawne (`/admin/legal-documents`, podgląd `/admin/legal-documents/{document}/preview`); po zatwierdzeniu `/regulamin`, `/polityka-prywatnosci`, `/polityka-cookies`, `/ogolne-warunki-najmu`, stopka, `/cennik#warunki`, zgoda w `/zapytanie`.
  - Verify: projekt w podglądzie ma pasek „PROJEKT – nie publikować”, a pod publicznym adresem daje 404; zatwierdzenie treści z polem `__X__` jest odrzucane; po zatwierdzeniu strona ma „Obowiązuje od”, spis i adresy paragrafów, a linki w stopce, cenniku i zgodzie się pojawiają; PDF wzoru umowy pobiera się dopiero przy obu zatwierdzonych dokumentach.
  - Can go wrong: projekt widoczny publicznie; link w stopce do dokumentu, który daje 404.

### Strony z treścią i wygląd

- [ ] #43 Strony „Jak to działa”, „O nas” i „Kontakt” (#24) (qa-approved nadane przed ostatnim commitem, bez zapisanego odbioru)
  - Where: `/jak-to-dziala`, `/o-nas`, `/kontakt` na telefonie i komputerze; panel → Strony (`/admin/pages`).
  - Verify: 7 kroków najmu; zmienna `{kaucja}` pokazuje kwotę z cennika; panel odrzuca literówkę w zmiennej; puste pole w panelu usuwa zdanie, krok albo sekcję bez śladu; kontakt ma „Wyznacz trasę” i dane firmy.
  - Can go wrong: na stronie widać surowe `{kaucja}`; po wyczyszczeniu pola zostaje pusty nagłówek.
- [ ] #55 Luki design systemu z testu agentem 06.12: zasady, qlink, list-row, x-inquiry-cta (qa-approved bez zapisanego odbioru)
  - Where: karta kampera („Najważniejsze w skrócie”, „Warunki najmu w skrócie”), `/kontakt`, `/cennik`, `/ksiega-pokladowa`, dokument prawny, porównanie; pusta `/faq` i pusta Księga (bez pozycji w panelu).
  - Verify: odstęp wierszy 12 px na telefonie i 20 px na komputerze; ciemniejsze linie list i tabel; spokojne linki po najechaniu: ciemny tekst, rdzawe podkreślenie; koniec 6 podstron z „Sprawdź wolny termin”; pusta FAQ/Księga: wstęp zostaje, pod nim komunikat („Pytania właśnie uzupełniamy.”).
  - Can go wrong: pusta strona bez wstępu albo bez komunikatu; różne kolory linków w stopce i okruszkach. PR zmienia też widoki odebrane wcześniej w #37, #38, #44, #45.
- [ ] #56 Luki design systemu z drugiego testu agentem 06.12: link zmiany widoku, puste strony, listy (qa-approved bez zapisanego odbioru)
  - Where: `/kampery/porownaj` z 3 modelami lub więcej (kolumna „Dodaj <model>”); `/kampery`, „Dopasuj kampera”, link „Zobacz <typy> (n)”.
  - Verify: oba linki wyglądają jak spokojny link (`qlink`), „Zobacz…” pogrubiony.
  - Can go wrong: autor PR nie obejrzał obu miejsc, bo seedery mają 2 modele różnych typów. Do sprawdzenia trzeba w panelu dodać trzeci kamper tego samego typu; bez tego punkt zostaje niesprawdzony.
- [ ] #54 Bramka 06: katalog komponentów, wartości spoza tokenów, test dostępności (qa-approved bez zapisanego odbioru)
  - Where: `/` (dwa formularze szybkiego zapytania), `/zapytanie`, rzut wnętrza na `/kampery/baron-573`.
  - Verify: wygląd bez zmian; czytnik ekranu (albo drzewo dostępności w DevTools) podaje dwóm formularzom na stronie głównej różne nazwy; rzut ma ten sam rozmiar co wcześniej.
  - Can go wrong: rzut wnętrza węższy albo szerszy niż przed zmianą.

### Porównanie

- [ ] #49 Porównanie kamperów: strona, wybór na liście i karcie (#28) (qa-approved bez zapisanego odbioru)
  - Where: `/kampery` (zaznacz jeden, potem dwa), `/kampery/baron-573` (pole pod „Dla kogo”), `/kampery/porownaj?modele=baron-573,baron-65` na komputerze i telefonie.
  - Verify: pasek „Porównaj (2)” na liście, „Zobacz porównanie (2)” na karcie; „Pokaż tylko różnice” ukrywa wiersze z takimi samymi wartościami; wybór zostaje po odświeżeniu; cudzy link nie zmienia własnego wyboru, dopóki niczego nie dodasz.
  - Can go wrong: pasek zasłania fokus albo stopkę; po zmianie ceny w panelu porównanie pokazuje starą cenę (scenariusz `.ai/qa/kampery/kampery-001-cena-po-zapamietaniu.md`).

### Działanie bez sieci

- [ ] #50 Działanie bez sieci i ikona na telefonie (#29) (qa-approved bez zapisanego odbioru)
  - Where: egzemplarz z `SERVICE_WORKER=true` na osobnym porcie; Chrome DevTools → Network → „Offline”.
  - Verify: bez sieci Księga, kontakt i „Jesteś offline” działają od pierwszej wizyty; wcześniej odwiedzone strony też; nieodwiedzona strona → „Jesteś offline” z telefonem, telefonem awaryjnym, adresem odbioru i „Spróbuj ponownie”, który po powrocie sieci otwiera docelową stronę; `/zapytanie` i panel nigdy nie przychodzą z pamięci.
  - Can go wrong: z siecią widać starą wersję strony; formularz zapytania podany z pamięci. Prawdziwy telefon w trybie samolotowym wymaga HTTPS, więc zostaje na próbę po wdrożeniu (`docs/publikacja.md`).

### Bez zmian widocznych dla klienta

- [ ] #52 Usunięcie nieużywanej kolumny seasons.dates_label (qa-approved bez zapisanego odbioru)
  - Where: `/cennik`, panel → Sezony (`/admin/seasons`).
  - Verify: cennik i edycja sezonu działają jak w smoke'u (migracja usuwa kolumnę, wyglądu nie zmienia).
  - Can go wrong: błąd 500 na cenniku albo przy zapisie sezonu.
- [ ] #53 Warstwa produktowa w SDLC, backlog i zasady działania w briefie (qa-approved bez zapisanego odbioru)
  - Where: brak ekranu; pliki `SDLC.md`, `.ai/specs/product-brief.md` § 6 i § 11, `.ai/specs/backlog.md`.
  - Verify: właściciel potwierdza treść (role, Definition of Ready, reguły R01–R08). Na stronie nic się nie zmienia.
  - Can go wrong: nic na stronie; najwyżej nieaktualny zapis w dokumentach.

## ✅ Covered (no manual check)

| PR | Why |
|---|---|
| #10 | Odbiór właściciela na tym commicie (QA head 03cba72): strona 404. |
| #13 | Odbiór właściciela (QA head 5a891ee): prosta strona główna; później zastąpiona przez #47. |
| #33 | Odbiór właściciela (QA head 3cd8268): nagłówek, menu, stopka. |
| #34 | Odbiór właściciela (QA head fab659c): dane firmy i warunki najmu w panelu. |
| #35 | Odbiór właściciela (QA head d2a1edb): kampery w panelu ze zdjęciami. |
| #36 | Odbiór właściciela (QA head ddb3786): lista kamperów; później zmieniona przez #49, #56 (w must-test). |
| #37 | Odbiór właściciela (QA head beef929): karta kampera; później zmieniona przez #40, #49, #55 (w must-test). |
| #38 | Odbiór właściciela (QA head 6ad8598): cennik; później zmieniony przez #48, #52, #55 (w must-test). |
| #39 | Odbiór właściciela (QA head f725562): strona zapytania i potwierdzenie; główna ścieżka jest w smoke'u. |
| #44 | Odbiór właściciela (QA head 1f21cd1): FAQ; pusty stan zmieniony przez #55 (w must-test). |
| #45 | Odbiór właściciela (QA head 2a37126): Księga Pokładowa; pusty stan zmieniony przez #55 (w must-test). |
| #46 | Odbiór właściciela (QA head 6f3fc14): treść podstron na całą szerokość. |
| #47 | Odbiór właściciela (QA head 79c98cb): strona główna z makiety. |
| #66 | Odbiór właściciela (QA head 689ed99): sekcja Instagram na stronie głównej. |
| #100 | Werdykt właściciela READY TO MERGE (QA head fc1bb28): limit 3 potwierdzeń na adres e-mail. |
| #84 | `qa-approved` na tym commicie (QA head c995eb7), ale odbiór robił agent na polecenie właściciela (D164), nie człowiek: daty z linku `/zapytanie?od=…&do=…`. Klasyfikator liczy to jako dowód automatyczny. |
| #94 | `qa-approved` na tym commicie (QA head 35f7094), odbiór agenta na polecenie właściciela (D164): dane na potwierdzeniu tylko w sesji, która wysłała zapytanie. Krótka próba ręczna jest w smoke'u (zapytanie-004). |
| #104 | `qa-approved` na tym commicie (QA head 5e2cb6b), odbiór agenta na polecenie właściciela (D164): `site:check` pilnuje HTTPS Vanyard, logów i anonimizacji. |
| #1 | Kandydat odrzucony: fundament (panel, sezony, `/cennik`). Cennik przebudował i odebrał właściciel w #38, logowanie do panelu i edycję sezonu sprawdza smoke. |
| #96 | `skip-qa`: bramka testów mutacyjnych w CI; jedyna zmiana w aplikacji to `getString` zamiast rzutowania w `InquiryController`, pilnowana testami mutacyjnymi. |
| #5 | `skip-qa`: dokumenty procesu; w CSS tylko wykluczenie `*.md` ze źródeł Tailwinda. |
| #2 | CI: build, lint, testy; bez zmian w aplikacji. |
| #3 | Dziennik i zasada ochrony `main`; tylko dokumenty. |
| #4 | Skille agentów (`.agents/`); bez zmian w aplikacji. |
| #8 | `skip-qa`: override skilla `om-prepare-issue`. |
| #9 | `skip-qa`: `composer setup` nie zmienia klucza aplikacji; narzędzie dewelopera, pokryte testem. |
| #32 | `skip-qa`: `AGENTS.md` i README. |
| #57 | Specyfikacja przeniesiona do wdrożonych; tylko dokumenty. |
| #58 | Zamknięcie dziennika; tylko dokumenty. |
| #59 | Ustawienia agentów (deny, hook, CODEOWNERS); bez zmian w aplikacji. |
| #60 | Router w `AGENTS.md`, check instrukcji w CI, `config/boost.php`; bez zmian widocznych. |
| #61 | Specyfikacja Instagram; tylko dokumenty (wdrożenie w #66). |
| #63 | Skrypty środowiska QA; bez zmian w aplikacji. |
| #64 | Zatrzymanie środowiska QA; bez zmian w aplikacji. |
| #69 | `skip-qa`: override `om-integration-tests` i scenariusze testów. |
| #80 | `skip-qa`: nocny przebieg testów w CI. |
| #81 | `skip-qa`: bufor buildu skryptu QA. |
| #82 | `skip-qa`: `--compact` w skryptach Composera. |
| #93 | `skip-qa`: testy granic dostępu i zasady prób; bez zmian w aplikacji. |
| #95 | `skip-qa`: aktualizacja skilli; triage `lane: none` (dotyczy commita 7cff6e1, nie końcowego, więc tylko informacyjnie). |
| #102 | `skip-qa`: baza wiedzy QA. |
| #103 | `skip-qa`: skład modeli i hooki harnessu. |
| #105 | `skip-qa`: godzina nocnych testów w CI. |
| #106 | `skip-qa`: testy granic odpowiedzi Vanyard (zapytanie-005); bez zmian w aplikacji. |
| #107 | `skip-qa`: porządki w specyfikacjach po PR 104. |
| #108 | `skip-qa`: stabilny pomiar axe w testach. |
| #109 | `skip-qa`: stabilny test pliku w panelu (FilePond). |
| (no PR found) 0701798 | „Zasady pracy dla agentów i struktura .ai”: `AGENTS.md`, `CLAUDE.md`, katalogi `.ai/`; bez zmian w aplikacji. |
| (no PR found) 1b0d7c9 | „Brief, wygląd, kryteria ekranów i prototyp ze sprintu makiet”: dokumenty i prototyp; w aplikacji 4 linie `resources/css/app.css`, później przebudowane i odebrane w PR-ach stron. |
| (no PR found) 088a943 | „Stała nazwa pakietu npm”: `package.json`, `package-lock.json`. |
| PR 111 (poza zakresem) | Wydanie 0.1.0: tylko dokumentacja (`CHANGELOG.md`, `UPGRADE_NOTES.md`, `BACKWARD_COMPATIBILITY.md`, `.ai/lessons.md`, dzienniki). |

Liczby: gateMissed 13, batchCheck 0, candidates 1 (odrzucony), coveredHuman 15, coveredAuto 3, noManualQa 28, stabilization 0, otherBase 0; razem 60 PR-ów i 3 commity bez PR.

Uwagi do klasyfikacji:

- Domyślny filtr plików UI w `classify-batch.mjs` nie rozpoznaje widoków `*.blade.php`, bo `humanQaPolicy.uiPaths` jest puste. Dlatego zmiany widoków oceniłem ręcznie: żaden PR z `skip-qa` ani bez etykiet nie zmienia widoku strony ani panelu, poza wymienionymi wyżej.
- Wszystkie komentarze, także odbiory, są z konta `Yodzimbo`, z którego pisze też automatyzacja. Za odbiór człowieka uznałem komentarz, który mówi, że odbioru dokonał właściciel. Odbiór zrobiony przez agenta (#84, #94, #104) nie jest odbiorem człowieka.
