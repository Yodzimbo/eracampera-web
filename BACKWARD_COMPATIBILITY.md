# Zgodność wsteczna

Lista miejsc, na których polega ktoś poza zmienianym kodem: klienci, obsługa, wyszukiwarka, środowisko, GitHub. Zmiana niezgodna musi iść podaną drogą. Inaczej w przeglądzie kodu jest to `blocker`.

**Stan na 2026-12-16:** strona nie jest jeszcze opublikowana i nie ma prawdziwych danych. Do pierwszej publikacji przekierowania i okresy przejściowe nie są potrzebne. Pozostałe zasady, w tym te o migracjach i CI, obowiązują od razu.

## Chronione miejsca

| Miejsce | Co jest dziś | Zmiana niezgodna | Wymagana droga |
|---|---|---|---|
| Adresy stron | `/`, `/kampery` (z `?typ=polintegra` i `?typ=alkowa`), `/kampery/porownaj` (z `?modele=baron-573,baron-65`), `/kampery/{slug}`, `/cennik` (z sekcjami `#dodatki`, `#przyklad`, `#warunki`), `/zapytanie` (z `?kamper=`, `?od=`, `?do=`, `?osoby=`, `?pomoc=1`), `/zapytanie/wyslano`, `/jak-to-dziala`, `/o-nas`, `/kontakt` (z sekcją `#dojazd`), `/faq` (z sekcjami `#rezerwacja`, `#kierowca`, `#kaucja`, `#wyposazenie`, `#w-trasie`, `#zwrot`), `/ksiega-pokladowa` (z sekcjami z `handbook_chapters.anchor`, w tym `#awaria`), `/ogolne-warunki-najmu` (z `#wzor-umowy`), `/wzor-umowy-najmu` (PDF), `/regulamin`, `/polityka-prywatnosci`, `/polityka-cookies` (paragrafy pod `#par-1` i dalej), `/offline`, `/manifest.webmanifest`; docelowe w `docs/design/mapa-witryny.md` | zmiana lub usunięcie adresu | przekierowanie 301 ze starego adresu i test |
| Adres panelu | `/admin` | zmiana adresu | uprzedzić obsługę, przekierowanie |
| Schemat bazy | `users` (z `is_staff`), `seasons`, `included_items`, `addons`, `company_settings` i `rental_terms` (po jednym rekordzie, `id = 1`), `campers`, `inquiries`, `pages` (po jednym rekordzie na stronę, `key` z `PageKey`), `faq_items` (`group` z `FaqGroup`, `link` z `FaqLink`), `handbook_chapters` (`blocks` z rodzajami z `HandbookBlockType`), `legal_documents` (pięć rekordów, `key` z `LegalDocumentKey`), tabele Laravela | usunięcie lub zmiana nazwy albo typu kolumny, nowe wymagane pole bez wartości dla istniejących wierszy | nowa migracja z `down()` i przeniesieniem danych; usunięcie kolumny w osobnym wydaniu po tym, jak kod przestał jej używać |
| Znaczenie danych | kwoty w groszach (`price_per_day_grosze`), cena sezonu wspólna dla wszystkich kamperów, puste pole w ustawieniach = „nie ustalone”, opłata serwisowa 0 = „bez opłaty”, `is_staff` daje dostęp do panelu, `campers.class_key` to klasa w Vanyard, `inquiries.external_ref` to numer zgłoszenia, który się nie zmienia, pusty `inquiries.camper_class` = „Bez znaczenia”, `inquiries.vanyard_status` ma wartości z `InquiryStatus`, zapisane `inquiries.vanyard_payload` albo `inquiries.mails_started_at` znaczy, że dane już wychodzą i treści zapytania nie wolno zmienić, `inquiries.anonymized_at` znaczy, że dane osobowe są usunięte i pól klienta nie ma, zmienne w tekstach z panelu (`ContentVariables`, np. `{kaucja}`) są zapisane w treści stron, odpowiedziach FAQ i rozdziałach Księgi, `handbook_chapters.anchor` to adres rozdziału nadany raz, `pages.content` ma pola z `PageForm`, `legal_documents.status` równy `approved` znaczy, że treść zatwierdził prawnik i widzi ją klient, `campers.length_cm` w centymetrach, `seasons.periods` to dni `MM-DD` powtarzane co rok, oba włącznie | zmiana jednostki lub znaczenia bez zmiany nazwy | nowe pole i przeniesienie danych; zmiana zasady najmu to decyzja właściciela |
| Pamięć przeglądarki klienta | `localStorage`: `eracampera-porownanie`, lista adresów kamperów (`slug`) | zmiana klucza lub kształtu zapisu | odczyt starego zapisu albo świadoma utrata wyboru, opis w PR |
| Działanie bez sieci | `/sw.js` z zakresem `/`, pamięci `eracampera-strony-<wersja>` i `eracampera-zdjecia`, `id` i `start_url` w manifeście | zmiana adresu skryptu albo przedrostka `eracampera-`, zmiana `id` | stary adres nadal działa albo najpierw wydanie z `SERVICE_WORKER=false`, które sprząta u klientów; zmiana `id` tworzy drugą ikonę |
| Pliki zdjęć | dysk `public`, katalogi `campers` i `pages`; baza trzyma ścieżkę, opis i rozmiar, a `public/storage` jest linkiem (`php artisan storage:link`) | zmiana dysku, katalogu albo kształtu zapisu zdjęcia | przeniesienie plików i danych w jednej migracji; kopia zapasowa obejmuje bazę i `storage/app/public` |
| Pliki dokumentów | dysk `local` (prywatny), katalog `legal`; baza trzyma ścieżkę | zmiana dysku lub katalogu, przeniesienie na dysk publiczny | przeniesienie plików i danych w jednej migracji; kopia zapasowa obejmuje `storage/app/private/legal` |
| Zmienne środowiska | nazwy w `.env.example` | nowa wymagana zmienna, zmiana nazwy lub znaczenia | wpis w `.env.example` i `docs/uruchomienie.md`, opis w PR; jeśli się da, bezpieczna wartość domyślna |
| Wysyłka do Vanyard | treść z `EnquiryPayload`, ten sam `external_ref` przy każdej próbie; kontrakt jest poza repozytorium | zmiana pól albo numeru, usunięcie ponawiania | zgodność z kontraktem po stronie Vanyard, najpierw próba z `VANYARD_TEST=true` |
| Zadania w kolejce | `SendInquiryToVanyard` i `SendInquiryMail` z identyfikatorem zapytania, czekają nawet 12 godzin | zmiana nazwy klasy, konstruktora albo wartości `InquiryRecipient`; `DB_QUEUE_RETRY_AFTER` krótszy niż limit zadania | stara klasa zostaje, dopóki kolejka się nie opróżni |
| Baza i środowisko | PostgreSQL 17, PHP 8.5 z rozszerzeniami z `docs/uruchomienie.md`, Node.js 22 | podniesienie wymagań | `docs/uruchomienie.md`, README (wymagania w „Uruchomieniu”), `compose.yaml` i CI w tym samym PR |
| Nazwy w CI | `Build`, `Lint`, `Wartości spoza tokenów`, `Instrukcje agentów`, `Testy`, `Testy w przeglądarce`, `Testy mutacyjne`; workflow `Nocne testy` (`.github/workflows/nightly.yml`) działa tylko z harmonogramu i ręcznie, nie jest wymaganym sprawdzeniem; workflow `Wydanie` (`.github/workflows/release.yml`) uruchamia się tylko ręcznie i czyta listę wymaganych sprawdzeń z ochrony `main` | zmiana nazwy lub usunięcie zadania; nowe zadanie poza wymaganymi sprawdzeniami | właściciel zmienia w tym samym czasie wymagane sprawdzenia gałęzi `main` (nowe zadanie dopisuje); inaczej żaden PR się nie scali |
| Polecenie w harmonogramie | `inquiries:anonymize` i `queue:prune-failed --hours=2160` (90 dni), codziennie o 3:00 | zmiana nazwy, godziny albo liczby dni | opis w PR; liczba dni to decyzja właściciela i polityka prywatności |
| Polecenia projektu | `composer setup`, `test`, `lint`, `coverage`, `test:mutate`, `test:browser`, `npm run build`, `npm run duplicates` (czyta go `.ai/workflows/weekly-maintenance.yaml`) | zmiana nazwy lub działania | poprawić razem `AGENTS.md`, README, `docs/uruchomienie.md`, CI i `.ai/agentic.config.json` |
| Nazwa projektu w Dockerze | `name: eracampera-web` w `compose.yaml` | zmiana nazwy | opis w PR: lokalna baza zacznie od zera, a dane zostaną w starym wolumenie |
| Tokeny wyglądu | zmienne z `docs/design/tokens.css` | usunięcie lub zmiana nazwy | poprawić wszystkie użycia w tym samym PR |

Nazwy klas, tras i komponentów Blade są wewnętrzne. Można je zmieniać, jeśli w tym samym PR zmienisz wszystkie użycia.

## Dopisz, gdy powstanie

- adresy kamperów i stron z panelu (zmiana adresu w panelu też wymaga przekierowania).

## Jak zgłosić niezgodną zmianę

W opisie PR dodaj nagłówek „Zmiana niezgodna wstecznie”: co się zmienia, kogo dotyczy, jak przejść na nową wersję i jak ją cofnąć. Dodaj etykietę `risk-high`. Przy wydaniu ten opis trafia do sekcji wersji w `UPGRADE_NOTES.md`.
