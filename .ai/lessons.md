# Wnioski

Jedna linia na wniosek, najnowsze na górze: data, co się stało, jak tego uniknąć. Szczegóły w `.ai/lessons/`.

Wnioski z wąskich tematów są w osobnych plikach. Przeczytaj plik, gdy zadanie dotyczy tematu:

- [Panel Filament i pliki](lessons/panel-filament.md): formularze i tabele panelu, przesyłanie plików, edytor, kody logowania.
- [Testy w przeglądarce](lessons/testy-przegladarki.md): Pest z Playwright, axe, `keys()`, `press()`, pliki w testach.
- [Formularz zapytania](lessons/formularz-zapytania.md): Livewire, pola dat, pamięć formularza, „Wstecz”, duplikaty.
- [Kolejka, poczta i Vanyard](lessons/kolejka-i-integracje.md): limity czasu, zadania w kolejce, długość tekstu dla Vanyard.
- [Widoki i CSS](lessons/widoki-i-css.md): tabele, przewijanie w bok, siatka, `<dialog>`, fokus, teksty z panelu.
- [Środowisko agenta](lessons/srodowisko-agenta.md): worktree RED, środowisko QA (`test-env-*.sh`), zrzut panelu, kroki CI.
- [Agenci i przeglądy](lessons/agenci-i-przeglady.md): blokada w `om-auto-review-pr`, rada `om-harness`, Codex.
- [Narzędzia i budowanie](lessons/narzedzia.md): Composer, Tailwind, kroje pisma, `package.json`, rsync.
- [Testy mutacyjne](lessons/testy-mutacyjne.md): `pest --mutate`, zawyżony wynik, adnotacja, cudzysłowy w `--class=`, mutanty „uncovered” w stałych i właściwościach, adres IP w teście Livewire.

- 2026-12-22: w worktree agenta nie ma pliku konfiguracji aplikacji, a hook projektu blokuje jego utworzenie i każde polecenie z tą nazwą, nawet plik stanu w katalogu tymczasowym (#113). Dane podawaj w zmiennych środowiskowych: bazę z `compose.yaml`, jednorazowy `APP_KEY`, `APP_NAME=EraCampera`, `APP_LOCALE=pl` (bez nich `test-env-up.sh` daje 500, 2026-12-19), a testom przeglądarki `php artisan storage:link`. Każdy test Pest ostrzega wtedy `file_get_contents(…): Failed to open stream`; przed „gotowe” policz ostrzeżenia z innym komunikatem (`grep '→' | grep -v 'Failed to open stream'`) i tylko te traktuj jak błąd.
- 2026-12-22: w teście Pest `test()->lista[] = …` z funkcji pomocniczej nic nie zapisuje (pośrednia modyfikacja przez proxy, tylko notice), więc `afterEach` nie sprzątnął 32 katalogów tymczasowych. Stan dzielony z funkcją pomocniczą trzymaj w obiekcie (`ArrayObject`) i traktuj notice w wyniku Pest jak błąd.
- 2026-12-22: dziennik #91 dostał `Status: done` w PR jeszcze przed przeglądem i odbiorem, a dziennik #90 nazwał zgłoszenie „PR #91”. `done` ustawiaj we wpisie zamykającym po scaleniu; w dziennikach PR pisz bez `#` (PR 104), a `#` zostaw dla zgłoszeń.
- 2026-12-22: test ponawiania sprawdzał tylko 503, więc zmiana `$code >= 500` na `> 500` przeszłaby CI i odpowiedź 500 przestałaby być ponawiana (#97). Przy porównaniu z granicą testuj wartość na granicy i tuż pod nią, a przy dekodowaniu w trybie ścisłym wejście, które luźny tryb zamienia na niepusty wynik (`whsec_YWJj!!`, nie `whsec_!!!`).
- 2026-12-21: limit zapytań po IP nie chronił cudzej skrzynki przed potwierdzeniami, bo adres e-mail w formularzu może być cudzy (#90). Mail, który formularz wysyła na podany adres, ma własny limit na ten adres; liczy się udaną wysyłkę (inaczej ponowienie po błędzie poczty zużywa limit), a klucz w pamięci podręcznej to skrót adresu, nie adres.
- 2026-12-21: podpis adresu potwierdzenia (10 minut) sprawdzany był tylko bez sesji, więc identyfikator w sesji pokazywał dane klienta przez całe 120 minut jej trwania (#89). Termin dostępu do danych sprawdzaj przy każdym wejściu, nie tylko na ścieżce zapasowej, a test pisz z `travel()` poza termin.
- 2026-12-21: daty z adresu `/zapytanie?od=…&do=…` sprawdzane tylko formatem trafiały do formularza (odbiór z przeszłości, zwrot przed odbiorem), a kursor przeskakiwał je na imię (#83). Wartość z adresu, która wypełnia pole, sprawdzaj tymi samymi regułami co formularz (`InquiryFields::dateRules()`), nie słabszą kopią.
- 2026-12-20: w sesji agenta Pest sam przechodzi na wynik JSON (wykrywa `CLAUDECODE`, `AI_AGENT`, `CODEX_*`), więc raport z CI widać dopiero po `env -u CLAUDECODE -u AI_AGENT -u CLAUDE_CODE`. Przy pokryciu poniżej progu JSON podaje `"result":"passed"`; porażkę pokazują tylko kod wyjścia i linia `FAIL Code coverage below expected` w `raw`.
- 2026-12-19: przy sprawdzaniu, czy test łapie błąd, `git checkout -- plik` cofnął razem z próbną zmianą całą niezacommitowaną pracę w tym pliku. Przed taką próbą zrób commit albo cofnij tylko próbną zmianę tym samym poleceniem, którym ją wprowadziłeś.
- 2026-12-18: drugi test agentem (06.12) uznał `?typ=` na liście kamperów za niedziałający filtr, bo przeczytał tylko kontroler; parametr obsługuje `resources/js/camper-type.js` zgodnie z s06-3. Zanim zgłosisz, że coś nie działa, sprawdź kryterium ekranu w `docs/design/kryteria-ekranow.md`, `resources/js/` i testy tej strony.
- 2026-12-18: test agentem (06.12) zgadł 19 z 52 decyzji. Najwięcej luk dały wzory powtarzane w widokach bez klasy i wpisu w katalogu (spokojny link w 6 miejscach, blok z zapytaniem na 6 stronach). Przy trzecim powtórzeniu wzoru w widoku zrób klasę albo komponent i dopisz go do `docs/design/komponenty.md` w tym samym PR.
- 2026-12-18: po zmianie logowania do panelu (wymagany kod z aplikacji) trzy testy panelu w przeglądarce nie przechodziły, bo uruchomiłem tylko testy funkcji. Zmiana w panelu albo logowaniu to też `composer test:browser`, nie tylko po zmianie widoku.
- 2026-12-17: service worker pod `127.0.0.1:8000` obejmuje każdy projekt na tym porcie i zostaje po wyłączeniu serwera. Lokalnie jest wyłączony; do prób użyj osobnego portu.
- 2026-12-17: nieudany zapis pliku nie daje błędu: dysk z `throw => false` milczy (podmiana skasowałaby stare zdjęcie bez nowego, 2026-12-16), a `$file->store()` z Livewire zwraca ścieżkę także po porażce, więc `?: throw` nic nie chroni. Zapisuj przez `Storage::put()` ze sprawdzeniem wyniku i testuj dyskiem, który zwraca `false`, jak `StoreLegalFile`.
- 2026-12-17: dwa zestawy testów naraz na bazie `eracampera_testing` dają błędy „brak tabeli” i zakleszczenia. Gdy równolegle pracuje recenzent, uruchom swoje z `DB_DATABASE` wskazującym inną bazę.
- 2026-12-17: test „samą klawiaturą” wypełniał daty przez `fill()`, a test „Wstecz” wczytywał stronę od nowa, więc oba przechodziły po usunięciu zabezpieczeń. Test zabezpieczenia sprawdź, usuwając je na chwilę; nowy próg lub blokadę zawsze sprawdź też na przykładzie, który ma nie przejść (2026-12-16: `php artisan test --testsuite=... --coverage --min=100` po cichu pomijał pokrycie).
- 2026-12-17: animacje zdjęcia głównego z makiety pominięte jako „brak w kryteriach”, a właściciel ich oczekiwał. Zachowanie z zatwierdzonego prototypu, także ruch, przenoś w całości albo zapytaj przed pominięciem.
- 2026-12-17: publiczna metoda komponentu Blade zasłania w jego widoku zmienną o tej samej nazwie. Daj im różne nazwy.
- 2026-12-17: wynik połączenia zapisany po usunięciu danych mógł je przywrócić. Po każdym długim połączeniu odczytaj wiersz od nowa pod blokadą, zanim coś zapiszesz.
- 2026-12-17: mail dodany wprost do kolejki (`Mail::to()->queue()`) zapisuje adres klienta w `jobs` i `failed_jobs`, a błąd serwera poczty powtarza go w logu. Wysyłaj przez własne zadanie z identyfikatorem i zgłaszaj tylko klasę i kod błędu, jak w `SendInquiryMail`.
- 2026-12-17: `blank(false)` zwraca `false`, więc nieudane `base64_decode()` wyglądało na poprawny klucz. Wynik funkcji, która może zwrócić `false`, porównuj przez `===`.
- 2026-12-17: po dodaniu formularza na kilku stronach wspólny klucz w `sessionStorage` kasował dane i numer zgłoszenia z poprzedniej. Pamięć formularza dziel po numerze zgłoszenia, a w teście powrotu zmień też coś na drugiej stronie. Test nie może sam ustawiać wartości, którą sprawdza.
- 2026-12-17: `trim()` nie usuwa twardej spacji, a wklejony numer telefonu często ją ma. Tekst od klienta czyść przez `Str::trim()` i usuń znaki sterujące: PostgreSQL ich nie przyjmuje.
- 2026-12-17: `canBeCreatedFromFormat()` przyjmuje 30 lutego. Datę sprawdzaj regułą `date_format`.
- 2026-12-17: `jsonb` nie zachowuje kolejności kluczy. Wartości do pokazania bierz po nazwie klucza.
- 2026-12-16: link „Wyposażenie” dodany do stopki zepsuł test, który sprawdzał, że tego słowa nie ma na stronie. Brak sekcji sprawdzaj po jej `id`, nie po słowie.
- 2026-12-16: `Illuminate\Image` jest w Laravelu 13, ale wymaga pakietu `intervention/image`. Przed użyciem klasy frameworka sprawdź `suggest` w jej `composer.json`.
- 2026-12-16: wzorzec numeru telefonu liczył znaki razem ze spacjami i przyjmował numer bez jednej cyfry. Licz cyfry, a w teście sprawdzaj też wartości „prawie dobre”, nie tylko oczywiście złe.
- 2026-12-16: `SDLC.md`, `CODE_REVIEW.md` i `BACKWARD_COMPATIBILITY.md` były w repozytorium, ale `AGENTS.md` o nich nie mówił, więc wyglądały na nieistniejące. Nowy dokument procesu od razu dopisz do tabeli „Gdzie co jest”.
- 2026-12-16: wyjątek od zasad wyglądu zatwierdzony przez właściciela był tylko w PR i dzienniku (strona 404). Dopisz go w tym samym PR do `docs/design/`, inaczej następna osoba uzna go za błąd.
