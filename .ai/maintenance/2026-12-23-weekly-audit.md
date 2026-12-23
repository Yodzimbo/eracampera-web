# Audyt zmian z tygodnia, 2026-12-23

Faza 25, krok 25.6: pierwszy przebieg ręczny workflow `weekly-maintenance` (`.ai/workflows/weekly-maintenance.yaml`, węzeł `audit`). Stan: `main` = `7fa1dd3` (po PR 129). Poprzedni raport: `.ai/maintenance/2026-12-23-audit.md` (pełny audyt z kroku 25.2, `main` = `90693f5`).

**Zasady audytu.** Audyt tylko czytał: niczego nie poprawiał ani nie przenosił. Każde ustalenie ma dowód w postaci pliku i linii w dokumencie oraz pliku i linii w kodzie, commita albo wyniku komendy. Bez dowodu wpisane jest „nie ustalono”. Pliku z przykładową konfiguracją środowiska nie czytano (polityka projektu).

## Przebieg i dostosowania pierwszego przebiegu

- **Okno.** Prompt węzła każe objąć PR-y scalone do `main` w ostatnich 7 dniach. Od 2026-12-16 scalono 76 PR-ów (numery 1–129, `gh pr list --state merged --base main --search "merged:>=2026-12-16"`), czyli prawie cały projekt. Pełny audyt z tego samego dnia sprawdził stan po PR 120. Dlatego szczegółowo sprawdzone są tylko PR-y scalone po `90693f5` (`git log --oneline 90693f5..origin/main`): 124, 125, 126, 121, 123, 127, 128 i 129. Dla starszych PR-ów z okna raport opiera się na raporcie z 25.2 i go nie powtarza.
- **S1–S49.** Dla każdej sprzeczności z poprzedniego raportu ustalono, czy na `7fa1dd3` nadal istnieje, zniknęła (z commitem i PR) czy się zmieniła. Sprzeczności, których pliki nie zmieniły się od `90693f5` (`git diff --stat 90693f5..7fa1dd3`: kod aplikacji, widoki, trasy, testy, `docs/` poza `wydania.md`, specyfikacje poza przeniesioną akcją wydawniczą), mają te same dowody i numery linii co w raporcie z 25.2. Wyrywkowo sprawdzono ponownie S4, S9, S15, S17, S21, S26, S29 i S42: zgadzają się. Przy sprzecznościach w plikach zmienionych w oknie (`SDLC.md`, `AGENTS.md`, `.ai/lessons.md`, `config/boost.php`, `docs/wydania.md`, `.ai/runs/`) linie podano na nowo.
- **Numeracja nowych.** Zlecenie mówiło „od S48”, ale poprzedni raport używa już S49, a S45 i S48 ogłosił jako nieużyte (`2026-12-23-audit.md:180`). Żeby ten sam numer nie znaczył dwóch rzeczy, nowe sprzeczności zaczynają się od S50.
- **Rozstrzygnięcie.** Przy każdej sprzeczności jest wersja prawdziwa z dowodem albo „nie rozstrzygnięto” (decyzja właściciela). Z tego korzysta węzeł `drift`. Lista na końcu dzieli sprzeczności na obie grupy.
- **Nazwa pliku.** Prompt węzła każe zapisać `.ai/maintenance/YYYY-MM-DD-audit.md`, a raport z tą datą już jest (25.2). Ten raport ma nazwę `2026-12-23-weekly-audit.md`. Przy kolejnych przebiegach (inna data) kolizji nie będzie.
- **Wykonanie.** Jeden agent, bez subagentów: zmian od `90693f5` jest mało (28 plików, z czego kodu aplikacji brak).

## Liczby

| Co | Liczba |
|---|---|
| Specyfikacje (16 w `implemented/` + 1 w katalogu głównym) | 17 |
| wdrożone w całości | 16, wszystkie w `implemented/` |
| wdrożone częściowo | 0 |
| niewdrożone | 1 (`2026-12-23-zdanie-o-mailu-po-wyslaniu.md`, plan do #101) |
| porzucone | 0 |
| Sprzeczności z poprzedniego raportu (S1–S49 bez S45 i S48) | 47 |
| zniknęły | 2 (S1, S31) |
| zostały | 45, w tym 1 zmieniona (S30) |
| nowe | 1 (S50) |
| Sprzeczności teraz | 46 |
| w tym prawda ustalona | 39 |
| w tym nie rozstrzygnięto (decyzja właściciela) | 7 |

Największe ryzyko dalej nie jest sprzecznością. `.ai/lessons.md` ma 23 422 B (było 23 121 B; PR 125 dopisał wniosek), a `agents-check.sh` zatrzymuje CI powyżej 24 000 B (`.github/scripts/agents-check.sh:11`). Zostało 578 B, czyli jeden, może dwa wnioski. `bash .github/scripts/agents-check.sh` na `7fa1dd3`: błędy 0, uwagi 1 (rozmiar `.ai/lessons.md`).

## Tabela 1. Artefakt, status, dowód

Tylko artefakty, które zmieniły PR-y 121–129, oraz wszystkie specyfikacje. Pozostałe artefakty mają status z Tabeli 1 raportu z 25.2.

### Specyfikacje

| Artefakt | Status | Dowód |
|---|---|---|
| 15 specyfikacji w `implemented/` sprzed okna | wdrożone w całości, bez zmian od 25.2 | Kod i testy z Tabeli 1 raportu 25.2 niezmienione (`git diff --stat 90693f5..7fa1dd3` nie obejmuje `app/`, `resources/`, `routes/`, `database/`, `tests/`). Linia „Status” mają tylko `2026-12-19-instagram…:6` i `2026-12-21-pilnowanie…:9`, obie zgodne z katalogiem (zasada 11, `SDLC.md:17`). |
| `implemented/2026-12-22-akcja-wydawnicza.md` | wdrożona w całości, w `implemented/` | Przeniesiona w `9e208ea` (PR 125), linia `:5` „wdrożona w PR 114 … `v0.1.1`”. Odwołania poprawione: `CODE_REVIEW.md:58`, `docs/wydania.md:3`, `.github/scripts/release.sh:2`. Stara ścieżka została tylko w historycznym wpisie dziennika `.ai/runs/2026-12-22-akcja-wydawnicza.md:75`, którego się nie zmienia (`AGENTS.md:44`). |
| `2026-12-23-zdanie-o-mailu-po-wyslaniu.md` (katalog główny) | niewdrożona (plan, zgodnie z zasadą 11) | PR 126 (`b3abeae`) dodał samą specyfikację. Kod ma stare zdanie: `lang/pl/inquiry.php:119` („wysyłamy też na adres”), klucza `sent.mail_fallback` (spec :98) nie ma nigdzie (`grep`). #101 otwarte. Dziennik: „Implementacja #101 osobnym PR” (`.ai/runs/2026-12-23-spec-zdanie-o-mailu.md`). |

### Reguły, procesy i konfiguracja zmienione w oknie

| Artefakt | Status | Dowód |
|---|---|---|
| `SDLC.md` | częściowo nieaktualny | Zasada 8 (`:14`) = `.github/CODEOWNERS:5-19`, po 13 ścieżek (PR 128). Zasada 11 (`:17`, PR 125) = stan katalogów (`ls .ai/specs`, `archive/.gitkeep`, `research/.gitkeep`). Zostały S23, S24, S32, S34, S35, S36. |
| `AGENTS.md` | częściowo nieaktualny | Blok Boost wygenerowany na nowo w PR 129: doszła sekcja `laravel/v13` (`:199-214`); jej treść zgadza się z kodem (brak `app/Http/Kernel.php`, 11 modeli z metodą `casts()`, żadnego `$casts`). Zostały S18, S25, S37, S38, S40. |
| `CODE_REVIEW.md` | częściowo nieaktualny | `:58` link poprawiony (S1). Zostały S24, S27. |
| `docs/wydania.md` | częściowo nieaktualny | `:3` link poprawiony (S1). Zostało odesłanie z S17. |
| `config/boost.php` | częściowo nieaktualny | `'enforce_tests' => true` (`:16`) zgodne z komentarzem `:10-11` i dziennikiem `.ai/runs/2026-12-23-boost-update.md`. Zostały S37, S39. |
| `.github/CODEOWNERS` | aktualny | 13 wpisów (`:5-19`), w tym nowe `/.github/actions/` i `/.github/scripts/` (`3eb390c`). |
| `.github/dependabot.yml` | aktualny | Komentarz `:36-39` (oba katalogi w CODEOWNERS) zgadza się z `directories` `:41-43` i z CODEOWNERS. |
| `.github/actions/setup/action.yml` | aktualny | `setup-php` przypięty do SHA z wersją 2.41.0 (`:12`), zgodnie z `CODE_REVIEW.md:58`. |
| `.github/scripts/release.sh` | aktualny | `:2` wskazuje `implemented/` (PR 125). |
| `.ai/workflows/weekly-maintenance.yaml` | aktualny, z jedną luką | Polecenia istnieją: `npm run duplicates` (`package.json:10`), `composer test` i `composer lint` z PHPStanem (`composer.json` „scripts”), `agents-check.sh`. Etykieta `documentation` istnieje (`gh label list`). `DB_DATABASE` w `phpunit.xml:31` bez `force`, więc baza z węzła `dependencies` nadpisze ją zmienną środowiskową. Luka: nazwa raportu przy dwóch audytach jednego dnia (zob. „Przebieg”). |
| `package.json`, `package-lock.json` | aktualny | `jscpd` w `devDependencies`, skrypt `duplicates` (PR 127). Zob. S50. |
| `composer.lock` | aktualny | `laravel/framework` v13.49.0 (`composer.lock:2251`), zgodnie z dziennikiem `boost-update`. Żaden dokument nie podaje starych wersji z PR 121 i 123 (`grep`). |
| `.ai/lessons.md` (23 422 B) | częściowo nieaktualny | S20, S21, S22. Limit: zob. „Liczby”. |
| `.ai/runs/` (nowe w oknie: 6) | częściowo nieaktualny | S30 |

## Tabela 2. Sprzeczności

„Prawda” oznacza wersję, którą potwierdza kod albo późniejsza decyzja z dowodem. Kolumna „Stan” porównuje z raportem z 25.2. Gdy dokument, który przeczy prawdzie, leży w `implemented/`, węzeł `drift` go nie zmienia (prompt węzła), więc przy takich sprzecznościach jest dopisek „spec w `implemented/`”.

### Zniknęły

| # | Sprzeczność | Stan | Dowód |
|---|---|---|---|
| S1 | Specyfikacja akcji wydawniczej „propozycja” poza `implemented/` | zniknęła w `9e208ea` (PR 125) | Plik w `.ai/specs/implemented/2026-12-22-akcja-wydawnicza.md`, `:5` „wdrożona w PR 114”. Linki w `CODE_REVIEW.md:58`, `docs/wydania.md:3`, `release.sh:2` wskazują nową ścieżkę. |
| S31 | Lista plików z zasady 8 inna niż CODEOWNERS | zniknęła w `3eb390c` (PR 128) | `SDLC.md:14` wymienia 13 ścieżek, w tym `.github/actions/`, `.github/scripts/` i `.github/CODEOWNERS`; `.github/CODEOWNERS:5-19` ma te same 13. Decyzja właściciela o `scripts` w dzienniku `.ai/runs/2026-12-23-codeowners-akcje.md`. |

### Specyfikacje i plan

| # | Sprzeczność | Stan | Dokumenty | Co mówi kod | Która wersja jest prawdziwa |
|---|---|---|---|---|---|
| S2 | Instagram wciąż w briefie w „Później” | została | `product-brief.md:59` kontra `implemented/2026-12-19-instagram-na-stronie-glownej.md:52` | `resources/views/pages/home.blade.php:127-135` (#66) | Kod i specyfikacja Instagrama |
| S3 | „Później (bez zgłoszeń)” w backlogu | została | `.ai/specs/backlog.md:71-78` | #76, #77, #78 otwarte (`gh issue view`, 2026-12-23), kodu brak | GitHub. Backlogowi brakuje numerów zgłoszeń. |
| S4 | Potwierdzenie mailem zawsze, gdy klient podał e-mail | została; doszła specyfikacja planu | `implemented/2026-12-17-maile-i-usuwanie-danych.md:164`, `implemented/2026-12-17-strona-zapytania.md:18,78`, `product-brief.md:85`, `kryteria-ekranow.md:110` (s05-4) | Limit 3 na godzinę: `app/Jobs/SendInquiryMail.php:35,110-119`. Strona dalej obiecuje maila: `inquiry-sent.blade.php:10-11`, `lang/pl/inquiry.php:119` | Kod: limit z D173 (`engineering-standards.md:111`, `.ai/runs/2026-12-21-limit-potwierdzen-email.md`). Zdanie na stronie to #101; poprawkę opisuje niewdrożona `2026-12-23-zdanie-o-mailu-po-wyslaniu.md` (§ Prior spec drift :21-23). Brief :85 i s05-4: ta specyfikacja odkłada je do kroku 25.7. Specyfikacje w `implemented/`. |
| S5 | Brief: „do zapłaty razem za przykładowy tydzień” kontra R03 „kwoty za cały pobyt nie pokazujemy” | została | `product-brief.md:31,42` kontra `:108` (R03) | `app/View/PricingPage.php:86-105,229`, test `PricingTest.php:136` | Nie rozstrzygnięto. Kod zgadza się z L16 (`mapa-ekranow.md:255-260`), ale R03 leży w chronionej tabeli zasad (`SDLC.md:88`): nowe brzmienie zatwierdza właściciel. |
| S6 | Co wchodzi w „Razem” przykładu tygodnia | została | `docs/design/mapa-witryny.md:123` kontra spec cennika :55 | `app/View/PricingPage.php:229`, `lang/pl/pricing.php:64`, test `PricingTest.php:136-142` | Specyfikacja i kod (bez dodatków) |
| S7 | Druga wysyłka „zapisuje w zapytaniu najnowsze dane” | została | `implemented/2026-12-17-strona-zapytania.md:28` | test `InquiryFormTest.php:366`, `SendInquiryToVanyardTest.php:78` | Kod i `implemented/2026-12-17-wysylka-do-vanyard.md:32-34`. Spec w `implemented/`. |
| S8 | Zdanie o HTTPS Vanyard ma być w `README.md` | została | `implemented/2026-12-21-pilnowanie-danych-osobowych.md:55,213,251` | Jest w `docs/uruchomienie.md:34` | Stan obecny (`docs/uruchomienie.md`). Spec w `implemented/`. |
| S9 | HSTS „rok, bez preload”, a kod dodaje `includeSubDomains` | została | `implemented/2026-12-17-przygotowanie-do-publikacji.md:36` | `app/Http/Middleware/SetSecurityHeaders.php:29`, test `SecurityHeadersTest.php:21` | Nie rozstrzygnięto. Kod działa z `includeSubDomains`, decyzji o nim nie ma (raport 25.2, „Nie ustalono”). |
| S10 | Kolumna `seasons.dates_label` „nie jest używana” | została | `implemented/2026-12-16-cennik-i-warunki.md:38,67` | Usunięta: `database/migrations/2026_12_18_081558_drop_dates_label_from_seasons_table.php:17` | Kod (PR 52, `UPGRADE_NOTES.md:11-15`). Spec w `implemented/`. |
| S11 | Dokumenty prawne bez sieci | została | `mapa-witryny.md:25` (Offline: „nie”) kontra `implemented/2026-12-17-dzialanie-bez-sieci.md:16` | `app/View/OfflinePages.php:17-20`, test `WebAppTest.php:29-44` | Specyfikacja i kod |
| S12 | Pola dodatków i wyposażenia w cenie | została | `mapa-witryny.md:127` kontra `:129-130`; spec cennika :75–76 | migracje `..._220002_create_included_items_table.php:15-16`, `..._220003_create_addons_table.php:15-20`, `app/Models/Addon.php:26` | Kod i `mapa-witryny.md:127`; `:129-130` to pozostałość |
| S13 | Przekierowania 301 ze starej strony | została | `mapa-witryny.md:29,220,252`, `kryteria-ekranow.md:283` | Brak tras przekierowań; `implemented/2026-12-17-przygotowanie-do-publikacji.md:6,23` „nie robimy (D122)” | Kod i D122 |
| S14 | Cel „kontakt z formularzem” | została | `mapa-witryny.md:50` (`/kontakt/#formularz`) kontra `:23`, `:54` | `resources/views/pages/contact.blade.php:39`: tylko `<x-inquiry-cta />` | `mapa-witryny.md:23,54` i kod |

### Wdrożenie i wydania

| # | Sprzeczność | Stan | Dokumenty | Co mówi kod | Która wersja jest prawdziwa |
|---|---|---|---|---|---|
| S15 | Czy uruchamiać `optimize` przy wdrożeniu | została | `docs/publikacja.md:37` (tak) kontra `docs/wdrozenie.md:55` (nie) | `.github/scripts/deploy.sh:131-132` | `wdrozenie.md` i skrypt |
| S16 | Seedery przy pierwszym wdrożeniu | została | `docs/publikacja.md:11,36` kontra `docs/wdrozenie.md:42` | `deploy.sh:65-66,123-127`: 9 seederów | Nie rozstrzygnięto dla publikacji z klientami (które seedery na serwerze produkcyjnym). Dla demo prawdziwy jest kod. |
| S17 | Odesłania do ręcznego wdrożenia z `publikacja.md` § 3 | została (PR 125 zmienił `wydania.md:3`, ale odesłanie zostało) | `UPGRADE_NOTES.md:3,7`, `docs/wydania.md:3`, `docs/publikacja.md:29,34-35` | `deploy.sh:92-121`; hosting wybrany (`docs/wdrozenie.md:3`) | Skrypt i `wdrozenie.md` |
| S18 | Router „Publikacja, wdrożenie → `docs/publikacja.md`” | została | `AGENTS.md:27` | Wdrożenie opisuje `docs/wdrozenie.md` (`deploy.sh:2`) | Routerowi brakuje `docs/wdrozenie.md`. `AGENTS.md` jest w CODEOWNERS (zasada 8). |
| S19 | Lista rozszerzeń serwera bez `exif` | została | `docs/wdrozenie.md:39` | `composer.json:9` `"ext-exif"`, `app/Actions/StorePhoto.php:54`, CI instaluje `exif` (`.github/actions/setup/action.yml:15`) | Kod: rozszerzenie jest wymagane. Czy home.pl je ma, nie ustalono. |

### Wnioski i dzienniki

| # | Sprzeczność | Stan | Dokumenty | Co mówi kod | Która wersja jest prawdziwa |
|---|---|---|---|---|---|
| S20 | „Najnowsze na górze” | została | `.ai/lessons.md:3` | Wpisy z 17–23.12 na dole (`:93-101`), wpisy z 22–23.12 także na górze (`:5-8`; nowy z PR 125 trafił na górę) | Zasada z `:3` |
| S21 | Nieaktualny wskaźnik `CamperForm::measured()` | została (linia `:73` → `:74`) | `.ai/lessons.md:74` | `app/Filament/Forms/PhotoFields.php:83` (`2b35ef3`, #43) | Kod |
| S22 | Powtórzone wnioski | została (linie +1) | `.ai/lessons.md:43` i `:62`; `:31` i `:70`; `:8` i `:24`; `:83` i `:91` | nie dotyczy | Treść prawdziwa, zdublowana: do scalenia przy rotacji (578 B zapasu, zob. „Liczby”) |
| S23 | Kto robi odbiór QA | została | `SDLC.md:9` („nadaje tylko właściciel”) | `.ai/qa/batches/release-0.1.0/checklist.md:129-131`, `wynik.md:5`: odbiór robił agent na polecenie właściciela (D164) | Nie rozstrzygnięto. Praktyka D164 jest faktem, ale zmiana zasady 3 to decyzja właściciela. |
| S30 | Dzienniki `in-progress` po scaleniu | zmieniła się: 5 dzienników z 25.2 zamknięto w `9e208ea` (PR 125); dwa nowe | `AGENTS.md:43` | `Status: in-progress` w `.ai/runs/2026-12-23-codeowners-akcje.md:3` (PR 128 scalony, `3eb390c`) i `.ai/runs/2026-12-23-boost-update.md:3` (PR 129 scalony, `7fa1dd3`). `2026-12-23-weekly-maintenance.md:3` nie jest sprzecznością: jego cele obejmują jeszcze kroki 25.6–25.8 (`:5`). | Reguła. Dwa dzienniki trzeba zamknąć. Wzorzec się powtarza: projekt zamyka dziennik w następnym PR (np. `.ai/runs/2026-12-23-status-specyfikacji.md`, ostatni wpis). **Dopisek węzła `drift`: zniknęła w `d820c62` (PR 131)**, oba dzienniki mają `Status: done`. |
| S41 | Numeracja scenariuszy QA | została | `.ai/skills/om-integration-tests/SKILL.md:8` | `.ai/qa/panel/panel-001-bez-zewnetrznych-zasobow.md` i `panel-001-kod-odzyskiwania-jednym-kliknieciem.md` | Reguła. `.ai/skills/` jest w CODEOWNERS, `.ai/qa/` nie. |

### Reguły i konfiguracja

| # | Sprzeczność | Stan | Dokumenty | Co mówi kod | Która wersja jest prawdziwa |
|---|---|---|---|---|---|
| S24 | Bramka walidacji bez `composer test:mutate` | została (linie +1) | `SDLC.md:287-290` (a `:292` każe zmieniać razem z konfiguracją), `CODE_REVIEW.md:13`, `implement-and-verify.md:8` | `.ai/agentic.config.json:14`, `ci.yml:79-94`, wymagane przez ochronę `main` | Konfiguracja i CI (5 poleceń) |
| S25 | `test:mutate` warunkowo czy zawsze | została | `AGENTS.md:51` | `.ai/agentic.config.json:14`, `ci.yml:79-94` | CI wymaga zawsze. Reguła lokalna jest niepełna, nie fałszywa. `AGENTS.md` w CODEOWNERS. |
| S26 | Liczba wymaganych sprawdzeń | została | `implement-and-verify.md:9` („6”) | 7 zadań w `ci.yml`, 7 kontekstów ochrony `main`, `BACKWARD_COMPATIBILITY.md:23` | 7 |
| S27 | `{!! !!}` „tylko w komponencie, który oczyszcza HTML” | została | `engineering-standards.md:113`, `CODE_REVIEW.md:37` | `components/rich-text.blade.php:3` używa `{{ }}`; `{!! !!}` w `components/status-icon.blade.php:9`, `seo/sitemap.blade.php:1`, `mail/inquiry-copy.blade.php`, `mail/inquiry-confirmation-text.blade.php` | Nie rozstrzygnięto. Kod jest faktem i użycia wyglądają na uzasadnione, ale nowe brzmienie reguły bezpieczeństwa (lista dozwolonych miejsc) zatwierdza właściciel. |
| S28 | Jak liczyć 100% pokrycia | została | `engineering-standards.md:122` | `composer.json` „coverage”: `--coverage --min=100` dla Unit i Feature, `ci.yml:77` | Kod (ostrzej) |
| S29 | Katalog `layouts` | została | `engineering-standards.md:167` | `resources/views`: `components errors livewire mail pages seo` | Kod |
| S32 | `cez-autofix` „nie używamy” | została (linie szablonu +1) | `SDLC.md:7`, `implement-and-verify.md:3` kontra `SDLC.md:306-314` | `.ai/agentic.config.json:71`; etykieta istnieje (`gh label list`) | Reguła (zasada 1). Szablon `:306-314` i konfiguracja to pozostałość; konfiguracja jest w CODEOWNERS. |
| S33 | Wykluczenie nieistniejącej etykiety | została | brak dokumentu | `.ai/agentic.config.json:78` `"do-not-fix"`; na GitHubie tylko `do-not-close` | Bez znaczenia praktycznego (konfiguracja) |
| S34 | Self-QA i automatyczne `qa-approved` w szablonie bez adnotacji | została (linie +1) | `SDLC.md:9` kontra `:56`, `:187-203`, `:281` | Adnotację „not used in this repository” ma tylko `SDLC.md:248` | Zasady EraCampery (pierwszeństwo, `SDLC.md:5`) |
| S35 | Druga osoba przy `risk-high` | została (linia +1) | `SDLC.md:36` kontra `:10` | nie dotyczy | Zasada 4 (`:10`) |
| S36 | Tytuły PR po polsku kontra Dependabot | została; nowy dowód | `SDLC.md:13` | `.github/dependabot.yml` ustawia tylko prefiks; scalone PR 121 („ci(deps): Bump shivammathur/setup-php…”) i 123 („build(deps): Bump the composer-drobne group…”) mają angielskie tytuły; dziennik `.ai/runs/2026-12-23-dependabot.md` to przewidział | Wyjątek jest faktem (dwa scalone PR-y), `SDLC.md:13` go nie opisuje |
| S37 | Polecenie aktualizacji bloku Boost | została (linia `:10` → `:12`) | `AGENTS.md:74` (z `--ignore-skills --no-discover`) kontra `config/boost.php:12` (bez flag) | PR 129 użył polecenia z `AGENTS.md` (dziennik `.ai/runs/2026-12-23-boost-update.md`, pierwszy wpis) | `AGENTS.md`. Komentarz w `config/boost.php` to plik kodu. |
| S38 | Martwe odwołanie do skilla `testing-best-practices` | została (linie `:171,220` → `:171,237`) | `AGENTS.md:171,237` (blok Boost) | Skilla nie ma w `.claude/skills` ani `.agents/skills`. PR 129 celowo przypiął sekcję testów (`config/boost.php:16`, `enforce_tests`), więc odwołanie będzie wracać przy każdej generacji | Nie rozstrzygnięto. Blok jest generowany i nie wolno go edytować ręcznie (`AGENTS.md:74`); usunięcie odwołania wymaga decyzji (wyłączenie w konfiguracji Boost albo instalacja skilla). |
| S39 | „Hosting nie jest wybrany” | została (linie `:8-9` → `:9-10`) | `config/boost.php:9-10` | `docs/wdrozenie.md:3`, `.github/scripts/deploy.sh` | Dokumenty wdrożenia. Komentarz jest w pliku kodu. |
| S40 | „N = 2” w routerze | została | `AGENTS.md:26` | `implement-and-verify.md:3`, `:16` | Workflow. Niejasność, nie błąd. |
| S42 | `docker-compose.yml` w nakładce skilla | została | `.ai/skills/om-prepare-test-env/SKILL.md:6` | Plik to `compose.yaml` (`ls`) | Kod. `.ai/skills/` w CODEOWNERS. |
| S43 | Szerokości do oględzin | została | `resources/views/AGENTS.md:15` (390 i 1440 px) kontra `engineering-standards.md:126`, `CODE_REVIEW.md:38`, `kryteria-ekranow.md:26` | `tests/Browser/HomeTest.php:27` (cztery szerokości) | Standard i testy (320, 360, 390, 1440 px) |
| S44 | Tokeny: lista „do zrobienia przy S4” i nazwa `key-facts` | została | `docs/design/tokeny.md:37,132,146-150` | `komponenty.md`, `resources/css/app.css:2`, komponent `<x-facts>` | Kod |
| S46 | Brief: „D1–D88” i „Core Web Vitals ustalimy w fazie 02” | została | `product-brief.md:5,32` | Specyfikacje cytują D121, D122, D178, D197; cel CWV w spec publikacji (:44) | Specyfikacje |
| S47 | Tabela warstw nie zna nowych katalogów | została | `engineering-standards.md:51-62` | `app/Jobs`, `app/View`, `app/Rules`, `app/Mail` | Kod |
| S49 | Strony offline i błędów „do napisania w S3.2” | została | `mapa-witryny.md:26-27` | `resources/views/pages/offline.blade.php`, `resources/views/errors/` | Kod |

### Nowe

| # | Sprzeczność | Stan | Dokumenty | Co mówi kod | Która wersja jest prawdziwa |
|---|---|---|---|---|---|
| S50 | Lista „Polecenia projektu” nie zna `npm run duplicates` | nowa (PR 127, `aac9df5`) | `BACKWARD_COMPATIBILITY.md:25` wymienia polecenia, których zmiana wymaga poprawek w dokumentach | `package.json:10` `duplicates`; używa go węzeł `dead-code` w `.ai/workflows/weekly-maintenance.yaml` | Nie rozstrzygnięto. Polecenie istnieje i workflow od niego zależy, ale czy jest kontraktem z `BACKWARD_COMPATIBILITY.md`, decyduje właściciel. |

## Luki, które nie są sprzecznościami

- `AGENTS.md` nie kieruje do `.ai/workflows/weekly-maintenance.yaml` ani do `.ai/maintenance/` (router `:11-30`). Odsyła do nich tylko zasada 11 (`SDLC.md:17`).
- `.ai/workflows/` nie jest w `.github/CODEOWNERS`, choć `weekly-maintenance.yaml` to prompty dla agentów. Otwarty PR 131 („workflow agentów w CODEOWNERS i zasadzie 8”) to zmienia; nie jest scalony, więc audyt go nie ocenia. **Dopisek węzła `drift`: zniknęła w `d820c62` (PR 131)**, `/.ai/workflows/` jest w `.github/CODEOWNERS` i w zasadzie 8.
- Prompt węzła `audit` daje stałą nazwę `YYYY-MM-DD-audit.md`, która koliduje z pełnym audytem z tego samego dnia (zob. „Przebieg”).

## Rozstrzygnięcia dla węzła `drift`

**Prawda ustalona (39):** S2, S3, S4, S6, S7, S8, S10, S11, S12, S13, S14, S15, S17, S18, S19, S20, S21, S22, S24, S25, S26, S28, S29, S30, S32, S33, S34, S35, S36, S37, S39, S40, S41, S42, S43, S44, S46, S47, S49.

Uwaga do tej listy: przy S4, S7, S8 i S10 dokument w `implemented/` zostaje bez zmian (prompt węzła), a przy S4 brief i s05-4 odkłada do kroku 25.7 specyfikacja #101. Przy S32, S33, S37 i S39 nieaktualne miejsce to plik konfiguracji albo kodu (`.ai/agentic.config.json`, `config/boost.php`), a nie dokument. S18, S25, S41 (skill), S42 dotyczą plików z CODEOWNERS (przegląd Codexem, zasada 8).

**Nie rozstrzygnięto, decyzja właściciela (7):**

- S5: brzmienie R03 w chronionej tabeli briefu kontra kwota tygodnia w cenniku.
- S9: czy HSTS ma mieć `includeSubDomains`.
- S16: które seedery uruchamiać przy publikacji z klientami.
- S23: czy zapisać D164 (odbiór robi agent na polecenie właściciela) w zasadzie 3.
- S27: nowe brzmienie reguły o `{!! !!}` (lista dozwolonych miejsc).
- S38: co zrobić z odwołaniem do `testing-best-practices` w generowanym bloku Boost.
- S50: czy `npm run duplicates` wpisać do kontraktu poleceń.

S19 jest na liście ustalonych, bo brak `exif` w `docs/wdrozenie.md:39` jest pewny. Otwarte zostaje tylko, czy home.pl ma to rozszerzenie (zob. „Nie ustalono”).

## Nie ustalono

- **Testy.** Audyt ich nie uruchamiał (tylko czyta, a testy piszą do bazy). PR-y 121–129 nie zmieniły kodu aplikacji poza `composer.lock`; zielone CI na `main` to jedyny dowód działania po aktualizacji zależności.
- **Pliki poza repozytorium.** Bez zmian względem raportu z 25.2 („Nie ustalono”).
- **Stan home.pl.** Bez zmian: `exif` na serwerze, LCP na demo i próba PWA na telefonach.
- **Przegląd Codexem PR-ów 121, 127, 128 i 129.** Dzienniki o nim mówią (`.ai/runs/2026-12-23-codeowners-akcje.md`), ale komentarzy z werdyktem w PR-ach audyt nie otwierał.

## Dopisek węzła `drift` (2026-12-23)

Gałąź przestawiona na `main` = `d820c62` (PR 131). PR 131 usunął S30 i lukę o `.ai/workflows/` w CODEOWNERS (dopiski wyżej). Węzeł poprawił dokumenty przy S2, S3, S6, S11–S15, S17–S22, S24–S26, S28, S29, S32, S34–S36, S40, S42–S44, S46, S47, S49 oraz lukę routera w `AGENTS.md`. Bez zmian: S4, S7, S8, S10 (specyfikacje w `implemented/`), S33, S37, S39 (pliki konfiguracji i kodu), S41 (poprawka wymaga zmiany komentarza w `tests/Browser/PanelAvatarTest.php:9`) i 7 nierozstrzygniętych. Szczegóły w opisie PR.
