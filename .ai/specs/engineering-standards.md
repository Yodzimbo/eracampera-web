# EraCampera: standardy inżynierskie

- **Data:** 2026-12-16
- **Status:** zatwierdzone 2026-12-16 (D91)
- **Zakres:** jak piszemy kod strony i panelu. Wygląd opisuje `docs/design/`, zakres `.ai/specs/product-brief.md`.

## Stack

| Warstwa | Wybór |
|---|---|
| Język i framework | PHP 8.5, Laravel 13 |
| Panel treści | Filament 5 |
| Części strony, które reagują bez przeładowania | Livewire 4 |
| Widoki i style | Blade, Tailwind 4, tokeny z `docs/design/tokens.css` |
| Baza | PostgreSQL 17, ta sama wersja lokalnie, w testach i na serwerze |
| Kolejka i pamięć podręczna | w bazie (`database`); bez Redisa, dopóki nie będzie potrzebny |
| Testy i jakość | Pest, Larastan (poziom 6), Pint |

Jedna aplikacja Laravela w standardowym układzie katalogów. Bez monorepo i bez własnych pakietów: to mała strona z jednym panelem.

## 1. Zasady

### Nazwy

Kod po angielsku, teksty i adresy stron po polsku. Jedno pojęcie ma jedną nazwę w całym projekcie.

| Pojęcie na stronie | Nazwa w kodzie |
|---|---|
| Kamper (model na stronie) | `Camper` |
| Sezon i cena za dobę | `Season` |
| Wyposażenie w cenie / dodatek płatny | `IncludedItem` / `Addon` |
| Zapytanie | `Inquiry` |
| Pytanie w FAQ | `FaqItem` |
| Rozdział Księgi Pokładowej | `HandbookChapter` |
| Dokument prawny | `LegalDocument` |
| Strona z sekcjami | `Page` |
| Ustawienia firmy / warunki najmu | `CompanySettings` / `RentalTerms` |

| Element | Konwencja | Przykład |
|---|---|---|
| Tabela, kolumna | `snake_case`, tabele w liczbie mnogiej | `inquiries`, `pickup_date` |
| Akcja | czasownik + pojęcie | `SubmitInquiry` |
| Zadanie w kolejce | jw. | `SendInquiryToVanyard` |
| Wartości z listy | enum | `InquiryStatus::Pending` |
| Komponent Blade | `kebab-case`, nazwa z prototypu | `<x-camper-card>` |
| Adres strony | polski, `kebab-case`, jak w mapie witryny | `/jak-to-dziala/` |
| Nazwa trasy | angielska, z kropkami | `campers.show` |

### Układ katalogów

| Miejsce | Co tam jest |
|---|---|
| `app/Models` | modele: relacje, rzutowanie typów, zakresy zapytań. Bez wysyłki i bez HTTP |
| `app/Actions` | operacje biznesowe, jedna klasa na operację, metoda `handle()` |
| `app/Data` | niezmienne obiekty danych (`readonly`) przekazywane między warstwami |
| `app/Enums` | statusy i typy |
| `app/Rules` | własne reguły walidacji |
| `app/Jobs` | zadania w kolejce: wysyłka do Vanyard i maile |
| `app/Mail` | treść maili |
| `app/Integrations/Vanyard` | jedyne miejsce, które zna Vanyard |
| `app/Livewire` | komponenty strony jako klasy z osobnym widokiem |
| `app/Http/Controllers` | strony bez stanu: pobierz dane, zwróć widok |
| `app/View` | teksty i dane strony złożone dla widoku (np. `PricingPage`), komponenty Blade w `app/View/Components` |
| `app/Filament/Resources` | panel, układ generowany przez Filament 5 |
| `resources/views/components` | wspólne elementy wyglądu |
| `resources/views/pages` | widoki stron |

Komponenty Livewire zapisujemy jako klasy, nie w jednym pliku z widokiem: Larastan i Pint sprawdzają wtedy cały kod PHP.

### Kierunek zależności

- Kontroler, Livewire i Filament wołają akcje. Akcje wołają modele i integracje. Nigdy odwrotnie.
- Ta sama operacja z formularza i z panelu to ta sama akcja.
- Livewire tylko tam, gdzie strona musi reagować: formularze zapytania. Reszta to zwykły Blade, żeby strona była lekka. Porównanie kamperów składa serwer z adresu `?modele=`, a `compare.js` tylko pamięta wybór.
- Widok nie pyta bazy. Dane przygotowuje kontroler albo komponent.

### Jedno źródło liczb

- Każda liczba używana w kilku miejscach (kaucja, zadatek, wiek kierowcy, ceny sezonów) jest jednym polem w panelu. Nie wpisujemy jej w widoku ani w kodzie.
- Kwoty trzymamy w groszach jako liczby całkowite (`price_per_day_grosze`). Formatuje je jeden wspólny komponent (`<x-price>`), a w panelu wpisuje jedno pole (`MoneyInput`).
- Dane firmy i warunki najmu czytamy przez `CompanySettings::current()` i `RentalTerms::current()`. Pole może być puste (`null`): strona nie pokazuje wtedy ani wartości, ani etykiety.
- Liczby w tekstach z panelu to zmienne (`ContentVariables`). Pola z tekstem dają `VariableFields` (reguła `KnownVariables`), odpowiedź z edytora pokazuje `ContentVariables::html()`, a dokumenty na odbiór są tylko w `RentalTerms::$pickup_documents`.
- Pola kampera w kolejności z karty daje `CamperFields`. Korzystają z niego karta i porównanie, więc nowe pole dopisujemy raz.
- Numer telefonu pokazuje tylko `<x-phone-link>`.
- Treść ze statusem (`PublicationStatus`) strona czyta zawsze przez zakres `published()`. Szkicu nie widzi nikt poza panelem.
- Dokumenty prawne (`LegalDocument`) są wyjątkiem od zmiennych: tekst zatwierdzony przez prawnika nie zmienia się sam. Linki do nich daje tylko `LegalLinks`, które pomija projekty.
- Kolejność ustawianą w panelu daje cecha `HasPosition`. Sezon dla daty podaje `Season::forDate()`.
- Daty najmu to same daty, bez godzin. „Dziś” liczymy w strefie `Europe/Warsaw`, a czas zdarzeń zapisujemy w UTC.

### Formularz i walidacja

- Reguły zapytania są w jednej klasie, `InquiryFields`. Używają ich obie wersje formularza (strona `/zapytanie/` i karta kampera) oraz szybki formularz na stronie głównej.
- Serwer sprawdza wszystko od nowa, niezależnie od przeglądarki. Komunikaty są po polsku, przy polach.
- Wszystkie stałe teksty strony (nagłówki, opisy, przyciski, błędy, puste stany) są w `lang/pl/<strona>.php`; w widoku nie ma polskiego tekstu. Teksty, których nie ma w materiałach, opisuje `docs/design/zasady-strony.md` § 1.

### Zapytanie nie może zginąć

1. Akcja zapisuje zapytanie w bazie i dopiero potem dodaje wysyłkę do kolejki, w jednej transakcji.
2. Klient widzi potwierdzenie, gdy zapis się udał, bez czekania na Vanyard.
3. Kolejka ponawia wysyłkę z tym samym numerem zgłoszenia, z rosnącymi odstępami.
4. Po wyczerpaniu prób zapytanie ma status „błąd do sprawdzenia”, a obsługa może wysłać je ponownie z panelu.

### Zasady pisania

- Najprostsze rozwiązanie, które spełnia kryterium. Wspólny kod wydzielamy przy trzecim powtórzeniu.
- Bez warstwy repozytoriów nad Eloquentem i bez interfejsów z jedną implementacją. Wyjątek: klient Vanyard ma interfejs, żeby testy nie łączyły się z siecią.
- Typy przy każdym parametrze i wyniku, `declare(strict_types=1)` w naszych plikach.
- Brakujące dane zgłaszamy wyjątkiem, nie cichym zastąpieniem. Poza środowiskiem produkcyjnym dociąganie relacji po jednym rekordzie jest błędem.
- Migracji, która trafiła do głównej gałęzi, nie zmieniamy: dopisujemy nową.

## 2. Bezpieczeństwo: minimum

- **Panel:** logowanie wymagane, dostęp tylko dla kont oznaczonych jako obsługa, także lokalnie. Bez rejestracji. Weryfikacja dwuetapowa przed uruchomieniem produkcyjnym.
- **Uprawnienia:** każdy model w panelu ma politykę dostępu, a tryb ścisły Filamenta jest włączony. Polityki treści dziedziczą po `StaffPolicy`, a stałe listy (bez dodawania, usuwania i przestawiania rekordów, np. strony i dokumenty prawne) po `FixedListPolicy`. Bez niego brak polityki oznacza zgodę. Własne akcje w panelu sprawdzają uprawnienia same.
- **Formularz:** limit wysyłek z jednego adresu i ochrona przed spamem; ukryte pole i najwyżej 5 zapytań w 10 minut z adresu IP. Zatrzymany klient widzi numer telefonu, nie fałszywe potwierdzenie. Potwierdzenie mailem idzie najwyżej 3 razy na godzinę na ten sam adres e-mail (bez względu na wielkość liter); ponad limit zapytanie zapisuje się i trafia do obsługi, tylko bez maila do klienta, a strona wygląda tak samo (`SendInquiryMail`, #90).
- **Dane klientów:** nie trafiają do logów ani komunikatów błędów. Treść wyjątku bazy zawiera zapisywane wartości, więc logujemy tylko jego klasę i kod, jak w `InquiryForm`. Po 90 dniach zadanie w harmonogramie je anonimizuje.
- **Treść z panelu:** HTML z edytora zawsze przechodzi przez oczyszczanie. `{!! !!}` z treścią z panelu albo od klienta w HTML-u nigdy. Dozwolone miejsca to tylko: stałe ścieżki SVG zapisane w komponencie (`components/status-icon`), prolog XML mapy strony (`seo/sitemap`) i szablony maili tekstowych (`mail/inquiry-copy`, `mail/inquiry-confirmation-text`), gdzie zamiana znaków na encje zepsułaby zwykły tekst. Nowe miejsce dopisuje się tu za zgodą właściciela.
- **Pliki:** tylko obrazy dozwolonych typów, z limitem rozmiaru i wymaganym tekstem alternatywnym. Zdjęcia z panelu zapisuje akcja `StorePhoto` (WebP, do 2000 px, bez danych z aparatu). Pole pliku przyjmuje tylko nowe pliki i te, które już należą do rekordu. Wzór: `PhotoFields` i interfejs `HasPhotos`. Wyjątek: PDF wzoru umowy, na dysku prywatnym (`LegalDocumentForm`).
- **Pamięć urządzenia:** bez sieci działają tylko strony z listy w `OfflinePages`. Strona z danymi klienta nigdy na nią nie trafia, a każda nowa publiczna trasa musi być dopisana do listy albo do wyjątków w `WebAppTest`.
- **Sekrety:** tylko w `.env` i na serwerze. W `.env.example` są nazwy bez wartości.

## 3. Jakość

| Co | Wymaganie |
|---|---|
| Testy | 100% pokrycia całego `app/` przez testy Unit i Feature (`composer coverage`, `--min=100`), więc także dla nowego kodu funkcji |
| Baza w testach | prawdziwy PostgreSQL, nie SQLite |
| Vanyard w testach | zawsze udawany; test nie łączy się z siecią |
| Kryteria ekranów | test ma w nazwie numer kryterium, np. `s03-5` |
| Wygląd | 320, 360, 390 i 1440 px bez przewijania w bok; kontrast według `docs/design/tokeny.md` |
| Dostępność | obsługa klawiaturą, widoczny fokus, błąd opisany tekstem |
| Szybkość (propozycja) | na telefonie LCP do 2,5 s, CLS do 0,1; zdjęcia w WebP lub AVIF z podanym rozmiarem; strona bez formularza nie ładuje Livewire |

## 4. Lista do przeglądu kodu

**Blokuje scalenie:**
- nie spełnia kryterium ekranu albo specyfikacji,
- zapytanie klienta może zginąć albo wysłać się dwa razy,
- dane osobowe lub sekret w kodzie, logu albo repozytorium,
- brak walidacji po stronie serwera albo brak uprawnień w panelu,
- brak testu nowego zachowania albo czerwone sprawdzenia.

**Do poprawy:**
- liczba lub kolor wpisane na sztywno zamiast z panelu lub tokenu,
- logika biznesowa w widoku, kontrolerze albo zasobie Filamenta,
- powtórzony komponent, który już istnieje,
- nazwa niezgodna ze słownikiem, zapytanie do bazy w pętli.

## 5. Jak dodać nową funkcję

1. Model, migracja, fabryka z polskimi danymi przykładowymi.
2. Enum i obiekt danych, jeśli są potrzebne.
3. Akcja z testem.
4. Polityka dostępu i zasób w panelu z testem uprawnień.
5. Trasa, kontroler albo komponent Livewire, widok z istniejących komponentów. Strona z menu lub stopki: nazwa trasy taka jak w `App\View\Navigation`, wtedy link pojawi się sam.
6. Test strony z numerami kryteriów, potem podgląd przy 320, 360, 390 i 1440 px.

Wzorem będzie pierwszy kompletny przykład: `Season` (sezony i ceny), dodany przy wdrażaniu tych standardów.

## 6. Układ aplikacji

```
app/
  Actions/  Data/  Enums/  Jobs/  Mail/  Models/  Policies/  Rules/  View/
  Filament/Resources/<Pojęcie>/
  Http/Controllers/
  Integrations/Vanyard/
  Livewire/
lang/pl/
resources/css/app.css        tokeny z docs/design/tokens.css
resources/views/{components,pages,livewire,errors,mail,seo}/
tests/{Unit,Feature,Browser}/
```
