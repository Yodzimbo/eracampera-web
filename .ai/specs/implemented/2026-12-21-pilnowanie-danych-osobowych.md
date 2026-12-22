# Pilnowanie danych osobowych w konfiguracji serwera

Extends: .ai/specs/implemented/2026-12-17-przygotowanie-do-publikacji.md
Extends: .ai/specs/implemented/2026-12-17-wysylka-do-vanyard.md
Extends: .ai/specs/implemented/2026-12-17-maile-i-usuwanie-danych.md

- **Data:** 2026-12-21
- **Zgłoszenie:** #91 (model zagrożeń fazy 16: T-09, T-10, T-11; plan poprawek 16.4, punkt 4)
- **Status:** wdrożona w PR 104 (odbiór i scalenie 2026-12-21, `284f523`); odstępstwa od #91 zatwierdził właściciel 2026-12-21

## 📝 TLDR

Właściciel uruchamia `php artisan site:check` przed publikacją i po każdej zmianie serwera. Dziś polecenie nie widzi czterech ustawień, przez które dane osobowe z zapytań (imię, e-mail, telefon, wiadomość) mogą wyciec albo zostać dłużej niż 90 dni. Po zmianie `site:check` zgłosi adres Vanyard bez HTTPS, logi bez rotacji albo z za długą retencją oraz zapytania, których anonimizacja nie ruszyła. Harmonogram będzie czyścił `failed_jobs`, a klient Vanyard nie wyśle danych otwartym tekstem.

## 📝 Problem Statement

Model zagrożeń z fazy 16 ocenił T-09, T-10 i T-11 jako kontrolowane częściowo:

- **T-11:** `HttpVanyardClient` wysyła pod adres z `services.vanyard.endpoint` bez sprawdzenia schematu. Adres `http://` wyśle dane klienta i podpis otwartym tekstem. `site:check` sprawdza tylko, czy adres jest wpisany (`FindPublicationGaps.php:92`).
- **T-09:** domyślny kanał logów to `stack` → `single`: jeden plik, którego nic nie usuwa. `failed_jobs` nie jest czyszczone. Znane ścieżki błędów nie zapisują danych klienta (`SendInquiryMail.php:47-50`, `SendInquiryToVanyard.php:43-45`), ale log zapisany przez nieznaną ścieżkę zostaje na zawsze.
- **T-10:** `inquiries:anonymize` działa poprawnie, ale gdy cron `schedule:run` nie ruszy (nowy serwer, awaria), dane zostają po cichu i nikt się o tym nie dowie.

Reguła R06 briefu (dane osobowe usuwane po 90 dniach, D15, srv-10) jest dziś pilnowana tylko w kodzie anonimizacji, a nie w konfiguracji, od której zależy.

## 📝 Odstępstwa od #91 (zatwierdzone przez właściciela 2026-12-21)

1. **Alarm anonimizacji patrzy na dane, a nie na datę przebiegu.** #91: „ostrzega, gdy ostatnia anonimizacja jest starsza niż 2 dni”. Tu: `site:check` zgłasza zapytania starsze niż 91 dni bez `anonymized_at`. Nie zapisujemy daty przebiegu i nie dodajemy tabeli ani kolumny. Alarm pokazuje skutek (dane, które powinny już zniknąć), działa bez dodatkowego stanu i nie zmienia schematu. Przy pustej bazie alarmu nie ma, choć cron mógł nie działać; to akceptowane, bo bez zapytań nie ma danych do ochrony.
2. **Logi: oba warianty.** #91: „kanał logów z rotacją albo wpis w `docs/publikacja.md`”. Tu: `site:check` zgłasza kanał bez rotacji i za długą retencję, a `docs/publikacja.md` mówi, co ustawić. Domyślnych wartości w `config/logging.php` nie zmieniamy (lokalnie zostaje `single`).
3. **HTTPS także w kliencie.** #91 mówi o HTTPS tylko w `site:check`. Tu (plan 16.4, T-11): `HttpVanyardClient` nie wysyła niczego na adres bez `https://`, także przy `VANYARD_TEST=true`. Skutek: lokalny Vanyard pod `http://localhost` przestaje dostawać zapytania (zapytanie dostaje stan „Błąd do sprawdzenia” z komunikatem o HTTPS).
4. **Retencja 0 też jest za długa** (decyzja właściciela 2026-12-21, poza regułą 3 promptu). W Monologu `max_files = 0` znaczy „nie usuwaj nigdy”, więc `LOG_DAILY_DAYS=0` trzyma dane bez końca. Wartość ujemna to błąd konfiguracji i też jest zgłaszana (`site:check` każe ustawić 1–90).
5. **Retencja logów to liczba plików, nie dni** (rada specyfikacji F-03, decyzja właściciela 2026-12-21). Monolog (`RotatingFileHandler::rotate()`) trzyma `max_files` najnowszych plików dziennych, a plik powstaje tylko w dniu, w którym coś zapisano, i stare pliki znikają tylko przy kolejnym zapisie. Na cichej stronie 90 plików może objąć dłużej niż 90 dni. `site:check` pilnuje ustawień (reguły 2 i 3), a granicę 90 dni domyka zadanie crona na serwerze opisane w `docs/publikacja.md`: codziennie `find storage/logs -maxdepth 1 -type f -name 'laravel*.log' -mtime +86 -delete` z katalogu aplikacji (tylko pliki logów, `storage/logs/.gitignore` zostaje). Dlaczego `+86`: `-mtime +86` usuwa plik, którego ostatni zapis był co najmniej 87 pełnych dób temu; ostatni zapis pliku dziennego jest najwyżej dobę po jego pierwszym wpisie, a cron rusza raz na dobę (w dniu jesiennej zmiany czasu po 25 godzinach). Najstarszy wpis znika więc najpóźniej po 89 dniach i 1 godzinie, z zapasem przed 90 dniami (rada specyfikacji r3 F-01/F-02, r4 F-01). Bez nowego kodu.

## 📝 Reguły

Te same definicje obowiązują w kodzie, testach i tym dokumencie.

1. **Bezpieczny adres Vanyard:** `services.vanyard.endpoint` zaczyna się od `https://`, bez rozróżniania wielkości liter w schemacie. Każdy inny schemat (`http://`, `ftp://`) albo brak schematu jest niebezpieczny.
2. **Kanał logów z rotacją:** każdy kanał, do którego trafiają logi z `logging.default` (dla sterownika `stack`: każdy z jego `channels`), ma sterownik `daily` albo nazywa się `stderr`, `syslog`, `errorlog` lub `null` (kanały, które nie piszą do pliku w `storage/logs`). Nazwę kanału przycinamy ze spacji jak Laravel (`LogManager::parseDriver`), więc `LOG_STACK="daily, stderr"` jest poprawne. Sterownik `single`, `monthly`, zagnieżdżony `stack`, kanał wysyłający logi poza serwer (`slack`, `papertrail`) i nazwa bez konfiguracji to brak rotacji. `monthly` jest w tej grupie świadomie: domyślnie trzyma 3 pliki miesięczne, czyli do około 120 dni.
3. **Zła retencja:** liczba plików kanału `daily` z reguły 2 jest spoza zakresu 1–90. Liczbę czytamy tak jak Laravel 13 (`LogManager::createDailyDriver`): `max_files`, a gdy go nie ma, `days`, a gdy i tego nie ma, 7. Wartość z `.env` jest tekstem: przyjmujemy tylko liczbę całkowitą (`"30"` → 30). Każdy inny tekst (`"30dni"`, `""`, `"abc"`) też zgłaszamy, bo Monolog dostaje go jako `int` i rzuca `TypeError`, a Laravel przechodzi wtedy na awaryjny logger piszący do jednego pliku bez rotacji. Zgłaszamy też `0` (bez końca), wartość ujemną i większą niż 90. W `config/logging.php` `max_files` pochodzi z `LOG_DAILY_DAYS`. To liczba plików dziennych, nie dni (odstępstwo 5).
4. **Zapytanie zaległe w anonimizacji:** `anonymized_at` jest NULL, a `created_at` jest co najmniej 91 dni temu (90 dni z `AnonymizeInquiries` i dzień zapasu na przebieg o 3:00 czasu warszawskiego).
5. **Czyszczenie `failed_jobs`:** `queue:prune-failed --hours=2160` (90 dni), codziennie o 3:00, strefa `Europe/Warsaw`.

## 📝 Proposed Solution

Wszystko zostaje w istniejących miejscach. Nie ma nowej klasy, tabeli ani zależności.

| Wymaganie | Miejsce | Co się zmienia |
|---|---|---|
| W1: `site:check` zgłasza adres Vanyard bez HTTPS | `FindPublicationGaps::settings()` | nowy punkt w grupie „Ustawienia serwera (.env)”, tylko przy `services.vanyard.test = false` i wpisanym adresie; pusty adres zgłasza już punkt „Brak adresu albo klucza Vanyard” |
| W2: klient nie wysyła na `http://` | `HttpVanyardClient::send()` | po sprawdzeniu adresu i klucza: adres niebezpieczny → `VanyardResult(Failed)` z komunikatem bez adresu i danych; zadanie zapisuje go jak brak klucza (stan „Błąd do sprawdzenia”, wpis w logu z numerem zgłoszenia) |
| W1, W2: jedna definicja reguły 1 | `HttpVanyardClient::isSecureEndpoint(string): bool` (publiczna, statyczna) | używa jej klient i `site:check` |
| W3: kanał bez rotacji, za długa retencja | `FindPublicationGaps::settings()` + prywatne metody czytające `logging.*` | dwa nowe punkty w grupie „Ustawienia serwera (.env)” z podpowiedzią, co ustawić |
| W4: czyszczenie `failed_jobs` | `routes/console.php` | `Schedule::command('queue:prune-failed --hours=2160')->dailyAt('03:00')->timezone('Europe/Warsaw')` |
| W5: zapytania zaległe w anonimizacji | stałe i zakres `Inquiry::overdueForAnonymization()` (`#[Scope]`, jak istniejący zakres w `Inquiry`) + nowa grupa „Dane osobowe klientów” w `FindPublicationGaps::handle()` | liczba zaległych zapytań i podpowiedź „sprawdź cron `schedule:run`” |
| W6: dokumentacja | `docs/publikacja.md` § 2, `README.md` (zdanie o Vanyard), `BACKWARD_COMPATIBILITY.md` (wiersz „Polecenie w harmonogramie”) | punkty o logach (kanał `daily`, `LOG_DAILY_DAYS` 1–90, cron usuwający pliki starsze niż 90 dni, usunięcie starego `laravel.log`), `failed_jobs`, anonimizacji i HTTPS |
| W7: błąd poczty bez adresu w logu i `failed_jobs` | bez zmian w kodzie: `SendInquiryMail::handle()` już opakowuje każdy wyjątek w `RuntimeException` bez treści oryginału | nowy test na prawdziwym transporcie i prawdziwym pliku logu (dziś test sprawdza tylko `failed_jobs` i `Log::spy`) |

**Grupa dla W5:** nowa grupa „Dane osobowe klientów”, ostatnia w raporcie. Nie pasuje do „Dane w panelu”, bo obsługa nie poprawi jej w panelu; przyczyna leży na serwerze (cron), a skutek w danych.

**Definicja 91 dni w jednym miejscu** („Jedno źródło liczb”, standardy § 1): liczby przechodzą z prywatnej stałej `AnonymizeInquiries::KEEP_DAYS` do modelu jako `Inquiry::PERSONAL_DATA_KEEP_DAYS = 90` i `Inquiry::ANONYMIZATION_GRACE_DAYS = 1`. `AnonymizeInquiries::handle()` czyta `Inquiry::PERSONAL_DATA_KEEP_DAYS`, a zakres `Inquiry::overdueForAnonymization()` obie stałe. Kierunek zależności zostaje akcja → model (standardy, „Kierunek zależności”), a akcja ma jedną operację `handle()` („Układ katalogów”). `FindPublicationGaps` liczy `Inquiry::query()->overdueForAnonymization()->count()`. Zachowanie `inquiries:anonymize` się nie zmienia (te same 90 dni; pilnuje `AnonymizeInquiriesTest`).

### Alternatywy

- **Bicie serca harmonogramu** (wzór `spatie/laravel-health` `ScheduleCheck`: zadanie co minutę zapisuje czas w pamięci podręcznej, kontrola sprawdza jego wiek). Odrzucone: pilnuje crona, a nie danych, i wymaga nowego stanu. Nasz alarm wykrywa też błąd samej anonimizacji.
- **Zmiana domyślnego kanału logów na `daily`.** Odrzucone decyzją (odstępstwo 2): zmienia zachowanie lokalne i nie chroni serwera, na którym ktoś ustawi `single`.
- **Walidacja adresu przy starcie aplikacji** (wyjątek w `AppServiceProvider`). Odrzucone: zła konfiguracja wyłączyłaby całą stronę, a nie tylko wysyłkę. Klient zostawia zapytanie w bazie i daje błąd dla obsługi, jak przy braku klucza (zasada „Zapytanie nie może zginąć”).

## 📝 Delta

### Capability: site-check

#### ADDED Requirement: Adres Vanyard bez HTTPS
`site:check` SHALL zgłaszać w grupie „Ustawienia serwera (.env)” adres Vanyard niebezpieczny według reguły 1, gdy `VANYARD_TEST=false` i adres jest wpisany.

##### Scenario: adres http na produkcji
- WHEN `services.vanyard.endpoint = http://vanyard.example.com`, `services.vanyard.test = false`
- THEN raport zawiera punkt o adresie bez https:// i polecenie kończy się błędem

##### Scenario: wielkie litery w schemacie
- WHEN adres to `HTTPS://vanyard.example.com/enquiries`
- THEN punktu o HTTPS nie ma

##### Scenario: tryb testowy albo pusty adres
- WHEN `services.vanyard.test = true` z adresem `http://`, albo adres jest pusty
- THEN punktu o HTTPS nie ma (zgłaszają to już punkty „jako test” albo „Brak adresu albo klucza”)

#### MODIFIED Requirement: Strona gotowa do publikacji przechodzi
`site:check` SHALL kończyć się sukcesem bez braków tylko wtedy, gdy oprócz dotychczasowych warunków logi idą do kanału z rotacją z retencją 1–90, adres Vanyard jest bezpieczny, a w bazie nie ma zapytań zaległych w anonimizacji. Dziś przechodzi także z domyślnym `stack` → `single`.

##### Scenario: gotowa strona z poprawnymi logami
- WHEN ustawienia produkcji jak dotąd oraz `logging.default = stack`, `stack.channels = [daily]`, retencja 30
- THEN „Aplikacja nie widzi braków.” i kod 0

##### Scenario: gotowa strona z domyślnymi logami
- WHEN ustawienia produkcji jak dotąd, logi domyślne z `config/logging.php` (`stack` → `single`), w teście ustawione jawnie (`logging.default = stack`, `stack.channels = [single]`), bo `phpunit.xml` nie ustawia `LOG_*` i wynik nie może zależeć od środowiska
- THEN raport zawiera punkt o kanale bez rotacji i kod 1

Frozen by: `tests/Feature/SiteCheckTest.php` („przepuszcza stronę, w której aplikacja nie widzi braków”, uruchomiony na kodzie przed zmianą; potem `readyForPublication()` dostaje ustawienia logów, a osobny przypadek pokazuje, że domyślne logi już nie przechodzą)

#### ADDED Requirement: Logi bez rotacji
`site:check` SHALL zgłaszać kanał logów bez rotacji według reguły 2 i podawać `LOG_STACK=daily` albo `LOG_CHANNEL=daily`.

##### Scenario: stack z kanałem single
- WHEN `logging.default = stack`, `logging.channels.stack.channels = [single, daily]`
- THEN raport zawiera punkt o kanale „single” bez rotacji

##### Scenario: stack z daily i stderr
- WHEN `logging.channels.stack.channels = [daily, stderr]`, retencja 30
- THEN punktów o logach nie ma

#### ADDED Requirement: Zła retencja logów
`site:check` SHALL zgłaszać kanał `daily` z liczbą plików spoza 1–90 (reguła 3) i podawać `LOG_DAILY_DAYS` od 1 do 90.

##### Scenario: granica 90
- WHEN retencja `daily` wynosi 90
- THEN punktu nie ma; WHEN 91, 0 albo -1 THEN jest

##### Scenario: skąd liczba
- WHEN kanał ma tylko `days = 120`
- THEN punkt jest; WHEN nie ma ani `max_files`, ani `days` THEN liczba to 7 i punktu nie ma; WHEN `max_files = 30` i `days = 120` THEN liczy się `max_files` i punktu nie ma

#### ADDED Requirement: Zapytania zaległe w anonimizacji
`site:check` SHALL zgłaszać w grupie „Dane osobowe klientów” liczbę zapytań zaległych według reguły 4 z podpowiedzią „sprawdź cron `schedule:run`”.

##### Scenario: granica 91 dni
- WHEN zapytanie bez `anonymized_at` ma 90 dni i 23 godziny
- THEN punktu nie ma; WHEN ma 91 dni THEN punkt podaje liczbę 1

##### Scenario: po anonimizacji
- WHEN uruchomiono `inquiries:anonymize`
- THEN punktu nie ma

### Capability: wysylka-do-vanyard

#### MODIFIED Requirement: Wysyłka zgłoszenia do Vanyard
Klient Vanyard SHALL nie wysyłać żądania na adres niebezpieczny według reguły 1, także przy `VANYARD_TEST=true`, i SHALL zwrócić błąd dla obsługi bez adresu i danych klienta. Dziś wysyła pod każdy niepusty adres (`HttpVanyardClient.php:32-52`).

##### Scenario: adres http
- WHEN `services.vanyard.endpoint = http://vanyard.example.com/zapytania`
- THEN żadne żądanie nie wychodzi, zapytanie ma stan „Błąd do sprawdzenia”, komunikat mówi o https:// i nie zawiera adresu, w logu jest błąd z numerem zgłoszenia

##### Scenario: wielkie litery w schemacie
- WHEN adres to `HTTPS://vanyard.example.com/zapytania`
- THEN zgłoszenie wychodzi

Frozen by: `tests/Feature/Jobs/SendInquiryToVanyardTest.php` (nowy test „adres bez https://…”: najpierw na kodzie przed zmianą pokazuje, że zgłoszenie wychodzi pod `http://`, potem ten sam test sprawdza `Http::assertNothingSent()`). Repozytorium działa tu bez commitów pośrednich (stage-only), więc dowód „przed zmianą” to zapis uruchomienia w artefaktach przebiegu, nie osobny commit.

### Capability: dane-osobowe

#### ADDED Requirement: Czyszczenie nieudanych zadań
Harmonogram SHALL uruchamiać codziennie o 3:00 czasu warszawskiego `queue:prune-failed --hours=2160`.

##### Scenario: harmonogram
- WHEN aplikacja rejestruje polecenia konsoli
- THEN harmonogram ma jedno zdarzenie `queue:prune-failed --hours=2160` z wyrażeniem `0 3 * * *` i strefą `Europe/Warsaw`

#### ADDED Requirement: Błąd poczty bez danych klienta
Wysyłka maila o zapytaniu SHALL nie zapisywać adresu klienta ani w logu, ani w `failed_jobs`, gdy transport poczty rzuca wyjątek z tym adresem w treści.

##### Scenario: transport odrzuca adres
- WHEN transport rzuca `TransportException('550 <anna@example.com> …')` przy każdej z 7 prób
- THEN plik logu i `failed_jobs.exception` nie zawierają `anna@example.com`

Dwa wymagania zmieniają dzisiejsze zachowanie (MODIFIED wyżej, z testami charakteryzującymi). „Błąd poczty bez danych klienta” działa już dziś (`SendInquiryMail.php:47-50`); zmiana dokłada tylko test, który go pilnuje na prawdziwym transporcie i pliku logu. Reszta to nowe zachowanie. Wysyłka pod `https://` pilnuje dalej `tests/Feature/Jobs/SendInquiryToVanyardTest.php` („wysyła podpisane zgłoszenie…”).

## 📝 Architecture

- `FindPublicationGaps` (akcja `site:check`) czyta tylko konfigurację i bazę. Nie wysyła żądań i nie zmienia danych.
- `HttpVanyardClient` odrzuca adres przed złożeniem podpisu i żądania. `SendInquiryToVanyard` traktuje to jak każdy `Failed`: zapisuje komunikat, nie ponawia i loguje numer zgłoszenia. Bez zmian w zadaniu.
- Model `Inquiry` jest jedynym miejscem z liczbą dni (`PERSONAL_DATA_KEEP_DAYS`, `ANONYMIZATION_GRACE_DAYS`); czytają je `AnonymizeInquiries`, zakres `overdueForAnonymization()` i harmonogram, który składa `--hours=` z `Inquiry::PERSONAL_DATA_KEEP_DAYS * 24` (wynik: dokładnie `queue:prune-failed --hours=2160`, test sprawdza ten tekst).
- Opisy tego, co sprawdza `site:check`, idą za kodem: `purpose` polecenia w `routes/console.php`, opis klasy `FindPublicationGaps` i wstęp `docs/publikacja.md`.
- Harmonogram: drugie zdarzenie obok `inquiries:anonymize`. `queue:prune-failed` działa ze sterownikiem `database-uuids` (`config/queue.php:127`).

## 📝 Data Model

Bez zmian w schemacie i bez migracji. `site:check` liczy zapytania po `anonymized_at` i `created_at` (jedno zapytanie `count`). `queue:prune-failed` usuwa z `failed_jobs` wiersze starsze niż 2160 godzin.

## 📝 API Contracts

- `php artisan site:check`: nowe punkty i nowa grupa w wyniku, kod wyjścia jak dotąd (1, gdy jest jakiś brak). Nikt nie parsuje tego wyniku.
- Komunikat w `inquiries.vanyard_message` przy adresie bez HTTPS: „Adres Vanyard w konfiguracji serwera nie zaczyna się od https://, więc zapytanie nie wyszło.” Widzi go obsługa w panelu.

## 📝 UI/UX

Bez zmian widoków. Komunikat o HTTPS pojawia się w panelu w istniejącym polu komunikatu zapytania. Mockups: skipped: zmiana bez interfejsu (polecenie w terminalu, harmonogram, konfiguracja).

## 📝 Edge Cases & Failure Scenarios

| Przypadek | Oczekiwanie |
|---|---|
| `VANYARD_TEST=true`, adres `http://` | `site:check` zgłasza tryb testowy, nie HTTPS; klient i tak nie wysyła |
| Adres `HTTPS://…` | bezpieczny |
| Adres bez schematu, `ftp://` | niebezpieczny (klient i `site:check`) |
| Adres pusty i klucz poprawny | dotychczasowy komunikat „Brak adresu albo poprawnego klucza” |
| Adres `http://` i zły klucz | komunikat o braku klucza (sprawdzany pierwszy) |
| `logging.default = daily` (bez stacka) | rotacja jest; liczy się retencja `daily` |
| `stack` = `daily,stderr` | brak punktów o logach przy retencji ≤ 90 |
| `stack` = `single,daily` | punkt o kanale „single” |
| `stack` z nazwą bez konfiguracji albo z zagnieżdżonym `stack` | punkt o braku rotacji z tą nazwą |
| `LOG_DAILY_DAYS=90` / `91` / `0` / `-1` | brak punktu / punkt / punkt / punkt |
| Retencja jako tekst z `.env` (`"30"`) | rzutowana na liczbę |
| Kanał `daily` tylko z `days = 120` / bez obu kluczy / `max_files = 30` i `days = 120` | punkt / brak (7) / brak (`max_files` wygrywa) |
| `logging.default = monthly` | punkt o braku rotacji |
| Zapytanie 90 dni 23 h bez `anonymized_at` | nie jest zaległe |
| Zapytanie 91 dni bez `anonymized_at` | zaległe |
| Zapytanie 200 dni z `anonymized_at` | nie jest zaległe |
| Brak zapytań w bazie | brak punktu o anonimizacji |
| Po `inquiries:anonymize` | punkt znika |
| Strona gotowa do publikacji z `daily` (retencja 30) i adresem `https://` | `site:check` bez braków |

## 📝 Risks & Impact Review

- **Lokalny Vanyard pod `http://`** przestaje dostawać zapytania (odstępstwo 3, decyzja właściciela). Kto to odczuje: programista testujący integrację lokalnie. Obejście: lokalny Vanyard za HTTPS. Opis w `README.md`.
- **`site:check` na dzisiejszym serwerze z `single`** zacznie kończyć się błędem. To zamierzone: serwera produkcyjnego jeszcze nie ma (faza 24), a `docs/publikacja.md` mówi, co ustawić.
- **Wiersze `BACKWARD_COMPATIBILITY.md` z promptu:**
  - „Zmienne środowiska”: `VANYARD_ENDPOINT` przyjmuje odtąd tylko `https://`, czyli zawęża się znaczenie zmiennej. Ścieżka z BC: zdanie w `README.md`, w opisie PR nagłówek „Zmiana niezgodna wstecznie” z czterema elementami (co się zmienia: `VANYARD_ENDPOINT` tylko `https://`; kogo dotyczy: lokalny Vanyard pod `http://` i próbne wysyłki; jak przejść: adres `https://`; jak cofnąć: revert PR), etykieta `risk-high` na PR (BC § „Jak zgłosić niezgodną zmianę”; #91 ma `risk-low`, PR podnosi ryzyko z tego powodu) i komentarz nad `VANYARD_ENDPOINT=` w `.env.example` („tylko adres https://, także przy VANYARD_TEST=true”), bez zmiany wartości. Komentarz dopisuje właściciel przed PR (decyzja 2026-12-21): polityka projektu nie pozwala agentowi czytać ani edytować plików `.env*`.
  - „Wysyłka do Vanyard”: treść `EnquiryPayload`, `external_ref` i ponawianie bez zmian. Próbna wysyłka z `VANYARD_TEST=true` wymaga teraz adresu `https://`.
  - „Zadania w kolejce”: bez zmian nazw klas, konstruktorów i `InquiryRecipient`; zadania czekające w kolejce działają dalej.
- **Stary plik `storage/logs/laravel.log`** (kanał `single` i awaryjny logger Laravela, gdy kanał w `LOG_STACK` jest źle wpisany) leży poza czyszczeniem `daily`, bo Monolog szuka tylko plików `laravel-RRRR-MM-DD.log`. `docs/publikacja.md` każe go usunąć po przejściu na `daily`, a zadanie crona (odstępstwo 5) obejmuje też jego. `site:check` zgłasza nazwę kanału bez konfiguracji, więc literówka w `LOG_STACK` nie przejdzie po cichu.
- **Nowe polecenie w harmonogramie** dopisujemy do wiersza „Polecenie w harmonogramie” w `BACKWARD_COMPATIBILITY.md` (nazwa, godzina i 90 dni chronione tak jak `inquiries:anonymize`).
- **Wycofanie:** zwykły revert PR. Brak migracji i zmian danych; `queue:prune-failed` usuwa tylko wpisy starsze niż 90 dni, które i tak nie powinny istnieć.
- Kopie w Vanyard, poczcie firmy i kopiach zapasowych są poza kodem strony (plan 16.4, R06): ta zmiana ich nie obejmuje.

## 📝 Decisions in play

- R06 / D15 / srv-10 (90 dni): bez zmian; zmiana zadania tylko ją egzekwuje.
- D12 („zapytanie nie może zginąć”): adres bez HTTPS zostawia zapytanie w bazie z błędem dla obsługi, jak brak klucza.
- D178 (zakres #91 jako jedno zadanie fazy 21): pytanie o podział na osobne specyfikacje rozstrzygnięte przez właściciela. Cztery części dałoby się wdrożyć osobno, ale łączy je jeden plan (16.4, punkt 4: „publikacja bezpieczna z konfiguracji”).
- Odstępstwa 1–5 wyżej i krok właściciela z `.env.example`: właściciel, 2026-12-21.

## 📝 Poza zakresem

- Zmiana liczby 90 dni, godziny albo nazwy `inquiries:anonymize`.
- Tabela, kolumna albo zapis „ostatniego przebiegu” anonimizacji; migracje.
- Widżet w panelu, maile z alarmem, zewnętrzny monitoring.
- Rotacja klucza Vanyard i zmiany kontraktu z Vanyard.
- Zmiana domyślnych wartości w `config/logging.php` i plikach środowiska.
- Nowe zależności i niezwiązane refaktory.

## 📋 Implementation Plan

Jedna faza; każdy krok zostawia działającą aplikację i ma test. Nazwy testów zaczynają się od numeru zagrożenia albo kryterium (`CODE_REVIEW.md`, wzór `T-06:` i `srv-10:` w istniejących testach): T-11 (HTTPS), T-09 (logi, `failed_jobs`, błąd poczty), T-10 i srv-10 (anonimizacja).

0. **Charakteryzacja (MODIFIED).** Na kodzie przed zmianą: nowy test w `SendInquiryToVanyardTest.php` pokazuje, że zgłoszenie wychodzi pod `http://`, a `SiteCheckTest.php` („przepuszcza stronę…”) przechodzi z domyślnymi logami. Wynik uruchomienia zapisany w artefaktach przebiegu (bez commita, stage-only).
1. **Klient Vanyard: tylko HTTPS (W2).** `HttpVanyardClient::isSecureEndpoint()` i odmowa w `send()`. Test z kroku 0 odwrócony na `Http::assertNothingSent()`. Przypadki: `http://`, bez schematu, `ftp://`, `http://` przy `VANYARD_TEST=true` → nic nie wychodzi, stan „Błąd do sprawdzenia”, komunikat o https:// bez adresu, błąd w logu; `HTTPS://` wysyła; `http://` ze złym kluczem → komunikat o kluczu.
2. **`site:check`: adres Vanyard (W1).** Punkt w `settings()`; w zbiorze „zgłasza każde ustawienie…” przypadki `http://`, `ftp://` i adres bez schematu; osobny test, że punktu nie ma przy trybie testowym z `http://`, pustym adresie i `HTTPS://`.
3. **`site:check`: logi (W3).** Punkty o rotacji i retencji; `readyForPublication()` ustawia `stack` → `daily` z retencją 30, a osobny przypadek pokazuje, że domyślne logi już nie przechodzą. Testy rotacji: `single,daily`, `daily,stderr`, `daily, stderr` (spacja), każdy dozwolony kanał bez pliku (`stderr`, `syslog`, `errorlog`, `null`), `daily` bez stacka, `monthly`, nazwa bez konfiguracji, zagnieżdżony `stack`. Testy retencji: 90 / 91 / 0 / -1, tekst `"30"` przechodzi, `"30dni"` i `""` są zgłaszane, tylko `days = 120`, bez obu kluczy (7), `max_files = 30` z `days = 120`.
4. **`site:check`: anonimizacja (W5).** Stałe `Inquiry::PERSONAL_DATA_KEEP_DAYS` i `ANONYMIZATION_GRACE_DAYS` (akcja `AnonymizeInquiries` czyta pierwszą), zakres `Inquiry::overdueForAnonymization()`, grupa „Dane osobowe klientów”. Testy granic 90 d 23 h / 91 d / 200 d z `anonymized_at`, pusta baza, znikanie po `inquiries:anonymize`.
5. **Harmonogram (W4).** `queue:prune-failed --hours=2160` o 3:00 `Europe/Warsaw`; test przez `Schedule` z kontenera (wzór: `AnonymizeInquiriesTest`, „polecenie rusza codziennie o trzeciej”) i test, że polecenie usuwa wpis starszy niż 90 dni, a młodszy zostawia.
6. **Błąd poczty bez danych (W7).** Test w `tests/Feature/Jobs/SendInquiryMailTest.php`: własny transport poczty rzucający `TransportException` z adresem, log do pliku tymczasowego, 7 prób kolejką → ani plik logu, ani `failed_jobs.exception` nie zawierają adresu.
7. **Dokumentacja (W6).** `docs/publikacja.md` § 2: logi `daily` z `LOG_DAILY_DAYS` 1–90 (to liczba plików, nie dni), zadanie crona usuwające pliki z `storage/logs` starsze niż 90 dni, usunięcie starego `storage/logs/laravel.log` po przejściu na `daily`, harmonogram czyści też `failed_jobs`, `site:check` pilnuje anonimizacji, `VANYARD_ENDPOINT` z `https://`. Wstęp `docs/publikacja.md` (co wypisuje `site:check`) i punkt o harmonogramie (czyści też `failed_jobs`). `purpose` polecenia `site:check` w `routes/console.php` i opis klasy `FindPublicationGaps` (nowa grupa „Dane osobowe klientów”). `README.md`: zdanie o HTTPS. `BACKWARD_COMPATIBILITY.md`: wiersz „Polecenie w harmonogramie”. Do opisu PR (krok 21.9, poza stage'em): nagłówek „Zmiana niezgodna wstecznie” o `VANYARD_ENDPOINT` z czterema elementami i etykieta `risk-high`. Krok właściciela przed PR: komentarz w `.env.example`.
8. **Ręczne sprawdzenie** `site:check` trzy razy i `schedule:list` w worktree na osobnej bazie (prompt zadania, sekcja „Sprawdź ręcznie”); wynik w handoffie.
9. **Bramka „Gotowe, gdy”.** Pięć punktów #91 z odstępstwami wyżej; każda reguła, wymaganie i przypadek brzegowy pokryty testem; zielone `npm run build`, `composer lint`, `bash .github/scripts/tokens.sh`, `composer test`, `composer coverage` (100%); `composer test:mutate` w bramce konfiguracji, choć `InquiryController` się nie zmienia; testy w przeglądarce nie dotyczą (bez zmian widoków).
10. **Archiwizacja delty.** Po odbiorze właściciela specyfikacja trafia do `.ai/specs/implemented/` (konwencja repozytorium, `AGENTS.md`). Repozytorium nie prowadzi katalogu `.ai/specs/capabilities/` (wszystkie wcześniejsze specyfikacje idą tylko do `implemented/`), więc delta zostaje w tym pliku. To odstępstwo od `delta-format.md` skilla zaproponowane przez autora, do potwierdzenia przez właściciela przy odbiorze (krok 21.9). Założenie plików capability to osobna decyzja dla całego repozytorium.
