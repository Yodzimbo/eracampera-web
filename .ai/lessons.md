# Wnioski

Jedna linia na wniosek, najnowsze na górze: data, co się stało, jak tego uniknąć. Szczegóły w `.ai/lessons/`.

- 2026-12-17: po „Wstecz” przeglądarka sama wpisuje dawne wartości, o których Livewire nie wie, więc formularz wyglądał na pełny, a wysyłał puste pola. Strona z formularzem przy takim powrocie wczytuje się od nowa.
- 2026-12-17: `canBeCreatedFromFormat()` przyjmuje 30 lutego. Datę sprawdzaj regułą `date_format`.
- 2026-12-17: `jsonb` nie zachowuje kolejności kluczy. Wartości do pokazania bierz po nazwie klucza.
- 2026-12-17: w testach przeglądarki `keys()` za każdym razem ustawia fokus na podanym polu, więc kilka razy `Tab` trzeba wysłać z kolejnych pól. `script()` uruchamia zwróconą funkcję: po podmianie `window.fetch` dopisz `; null`.
- 2026-12-16: lista z panelu zamieniona na tablicę po nazwie gubiła pozycje o tej samej nazwie (dwie stawki za spóźnienie). Nazwa wpisana przez obsługę nie jest kluczem, jeśli panel nie pilnuje powtórzeń.
- 2026-12-16: link „Wyposażenie” dodany do stopki zepsuł test, który sprawdzał, że tego słowa nie ma na stronie. Brak sekcji sprawdzaj po jej `id`, nie po słowie.
- 2026-12-16: błędu z okienka w panelu (`ManageRecords`) `assertSee()` nie widzi, bo okienko renderuje się osobno. Treść błędu bierz z `errors()`.
- 2026-12-16: `toolbarButtons()` ogranicza tylko pasek edytora, a wklejone nagłówki i linki i tak trafiają do bazy (drugi H1 na karcie). O dozwolonych znacznikach decyduje `<x-rich-text>`.
- 2026-12-16: adres wklejony w panelu rozpychał kartę w bok przy 320 px. Blok z treścią z panelu ma mieć `wrap-anywhere`, a test przewijania także długie słowo, nie tylko dane z seedera.
- 2026-12-16: test strony ze zdjęciami przechodził lokalnie, a padał w CI, bo nie było tam `public/storage`. Nowy krok w `composer setup` dopisz też do `.github/actions/setup/action.yml`.
- 2026-12-16: `scrollbar-gutter: stable` przy otwartym `<dialog>` zostawia z prawej jasny pasek, którego tło podglądu nie zakrywa. Do zatrzymania strony wystarcza `overflow: hidden`.
- 2026-12-16: przycisk wyłączony w chwili, gdy ma fokus, traci go i klawisze przestają działać. Przed `disabled` przenieś fokus, jak w `carousel.js` i `floor-plan.js`.
- 2026-12-16: dysk z `throw => false` nie zgłasza nieudanego zapisu, więc podmiana skasowałaby stare zdjęcie bez nowego. Zawsze sprawdzaj wynik `Storage::put()`.
- 2026-12-16: pliki sprawdzaj w regule walidacji, a nie w trakcie zapisu. Błąd drugiego pliku zostawiał w formularzu ścieżkę pierwszego i kolejny zapis już nie przechodził.
- 2026-12-16: `required()` zależne od pola pliku zostaje w przeglądarce po usunięciu pliku i blokuje zapis. Użyj `requiredWith()` z `markAsRequired()`.
- 2026-12-16: adres dysku `public` zawierał `APP_URL`, więc w panelu otwartym pod `127.0.0.1` zdjęcia się nie wczytywały i nie dało się ich usunąć. Adres plików jest względny (`/storage`); pełny składaj przez `url()` tam, gdzie jest potrzebny.
- 2026-12-16: wartość ustawiona przez `$set` w czasie zapisu pliku (`saveUploadedFileUsing`) nie trafia do bazy, bo Filament składa dane z kopii sprzed zapisu. Pole ukryte musi oddać `getRawState()`, jak w `CamperForm::measured()`.
- 2026-12-16: w teście przeglądarki wysyłanie pliku wymaga `Storage::fake('tmp-for-tests')`, pliku z rozszerzeniem i pola bez wcześniejszego zdjęcia. Bez tego plik znika bez komunikatu.
- 2026-12-16: `Illuminate\Image` jest w Laravelu 13, ale wymaga pakietu `intervention/image`. Przed użyciem klasy frameworka sprawdź `suggest` w jej `composer.json`.
- 2026-12-16: pusty `RichEditor` zapisuje `<p></p>`, a nie `null`, więc puste pole wyglądało na wypełnione. Zamieniaj pusty akapit na `null` przy zapisie, jak w `CompanySettingsForm`.
- 2026-12-16: wzorzec numeru telefonu liczył znaki razem ze spacjami i przyjmował numer bez jednej cyfry. Licz cyfry, a w teście sprawdzaj też wartości „prawie dobre”, nie tylko oczywiście złe.
- 2026-12-16: `SDLC.md`, `CODE_REVIEW.md` i `BACKWARD_COMPATIBILITY.md` były w repozytorium, ale `AGENTS.md` o nich nie mówił, więc wyglądały na nieistniejące. Nowy dokument procesu od razu dopisz do tabeli „Gdzie co jest”.
- 2026-12-16: wyjątek od zasad wyglądu zatwierdzony przez właściciela był tylko w PR i dzienniku (strona 404). Dopisz go w tym samym PR do `docs/design/`, inaczej następna osoba uzna go za błąd.
- 2026-12-16: w testach przeglądarki `keys('body', …)` i `keys('a', …)` czeka do limitu czasu, bo samą nazwę znacznika Pest traktuje jak tekst. Podaj selektor z `#`, `.` albo `[`, np. `#tresc`.
- 2026-12-16: Composer zamienia `@php` na ścieżkę do PHP tylko na początku wiersza skryptu. Po `||` pisz zwykłe `php`, inaczej polecenie się nie uruchomi.
- 2026-12-16: po instalacji skilli CSS strony urósł o 3 kB, bo Tailwind czytał `.agents/` i `.claude/`. Oba katalogi i pliki `*.md` z głównego katalogu są wykluczone. Porównując rozmiar CSS, najpierw uruchom `php artisan view:clear`, bo widoki z pamięci podręcznej też się liczą.
- 2026-12-16: Playwright 1.66 wyłącza się zaraz po starcie, gdy uruchamia go wtyczka Pest (pestphp/pest#2125). Wersja jest przypięta do 1.65.2; podnieś ją dopiero po poprawce wtyczki.
- 2026-12-16: w testach przeglądarki `press('tekst')` trafia w pierwszy element z tym napisem, także w nagłówek. Przy powtórzonym napisie użyj selektora.
- 2026-12-16: `php artisan test --testsuite=... --coverage --min=100` po cichu pomija pokrycie i kończy się sukcesem. Używamy `vendor/bin/pest`. Nowy próg lub blokadę zawsze sprawdź też na przykładzie, który ma nie przejść.
- 2026-12-16: w teście przeglądarki formularz Livewire wypełniaj po wejściu pod adres (`navigate`), nie zaraz po kliknięciu linku. Inaczej wartość wpisze się, zanim formularz zacznie działać, i zapis pójdzie ze starą.
- 2026-12-16: Docker Compose bierze nazwę projektu z katalogu. Nasz nazywa się `repo`, więc kontener podłączył się do danych innego projektu. Dlatego `compose.yaml` ma stałe `name:`; nie usuwaj go.
- 2026-12-16: Filament bez polityki dostępu pozwala na operację. Panel ma tryb ścisły, więc każdy nowy model w panelu potrzebuje polityki ze wszystkimi metodami, jak `SeasonPolicy`.
- 2026-12-16: `boost:install` dopisuje te same zasady do `CLAUDE.md` i `AGENTS.md`. `CLAUDE.md` ma zostać samym `@AGENTS.md`; aktualizuj przez `boost:update`.
- 2026-12-16: Tailwind 4 czyta klasy ze wszystkich plików repozytorium. Katalogi z makietami i dokumentacją wyklucza `@source not` w `resources/css/app.css`; nowe katalogi spoza aplikacji dopisz tam.
- 2026-12-16: `package.json` ma `"type": "module"`. Skrypty CommonJS (`require`) potrzebują własnego `package.json` z `"type": "commonjs"`, jak w `prototypes/makiety/testy/`.
