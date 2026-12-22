# Niestabilny test dostępności: kontrast przycisku „Sprawdź wolny termin” (#65)

- **Cele:** `AccessibilityTest` przestaje czasem padać w CI na kontraście 4,22 przycisku szybkiego zapytania na stronie głównej. Przyczyna opisana z dowodem, test pokazuje problem, `composer test:browser` przechodzi kilka razy z rzędu. Bez obniżania progu, bez wyłączania `color-contrast`, bez zmiany kolorów marki.
- **Specyfikacja:** brak, poprawka jednego miejsca (testy przeglądarki), zgłoszenie #65.

Status: done

## Wpisy

2026-12-22. Przyczyna: axe mierzył przycisk w trakcie przejścia `background-color` (`.btn`, 200 ms). Kolor z raportu CI `#b16a2e` to 87% drogi od szarego tła przycisku z przeglądarki (`#efefef`, ButtonFace) do `--color-action` `#A85712` (5,2:1). Dopasowanie do mieszanki z białym albo z kremowym tłem karty jest wyraźnie gorsze. Raport z CI (PR 84, `cd0febe`) wskazuje oba przyciski `<button>` szybkiego zapytania z tym samym 4,22, a link `.btn` w nagłówku już nie. Przejście startuje więc tylko na kontrolkach formularza, których styl przeglądarka policzyła, zanim doszedł CSS.
Dowód lokalny (próba poza repozytorium): CSS strony podany z opóźnieniem 400 ms jako blokujący renderowanie, ale nie skrypty. Wtedy `transitionrun` przychodzi tylko z dwóch `BUTTON background-color`, zaczyna od `rgb(239, 239, 239)`, a przy spowolnionym przejściu (4 s) axe pada na tym samym selektorze co w CI. Bez skryptów strony albo bez treści z seedera przejścia nie ma, bo układ czytają `parallax.js` i `carousel.js`. Z `visitForAudit()` ta sama próba: zero przejść, axe przechodzi. Zwykłe uruchomienia lokalnie (8 przebiegów, też pod obciążeniem CPU) błędu nie pokazały. Dokładnego powodu, dla którego w CI skrypt albo przeglądarka liczy styl przycisku przed CSS, nie ustaliłem.
Decyzja: poprawka w teście, jak proponuje zgłoszenie. Klient widzi stan końcowy (5,2:1), a axe ma mierzyć stan końcowy. `visitForAudit()` w `tests/Pest.php` otwiera stronę z `reducedMotion: reduce`, a reguła `prefers-reduced-motion` w `resources/css/app.css` wyłącza wtedy przejścia i animacje. Używają go `AccessibilityTest` i test Instagrama w `HomeTest`. Nowa asercja `document.getAnimations().length === 0` przed każdym pomiarem: bez poprawki pada deterministycznie na `/` (2 animacje: `hero-photo` 2,8 s i `hero-title`), z poprawką przechodzi.
Zostaje do decyzji właściciela (poza zakresem): klient z wolnym łączem może zobaczyć, jak przycisk przez 200 ms zmienia kolor z szarego na rdzawy przy wejściu na stronę główną.

2026-12-22. Scalenie `origin/main` (#105, #106, #107) do gałęzi PR 108: konflikt tylko w `.ai/lessons.md` (dwa nowe wpisy w tym samym miejscu), oba zostają. Pułapka: w świeżym worktree testy zdjęć (`CampersTest`, `CamperTest`, `OfflineTest`) padają bez `php artisan storage:link`; CI robi to w `.github/actions/setup`. Po dowiązaniu `composer test:browser` lokalnie 3 razy z rzędu: 297/297. Status zostaje `done` w sensie pracy agenta; odbiór i scalenie należą do właściciela.

2026-12-22. Status wraca na `in-progress` zgodnie z nowym wnioskiem z `main` (`done` dopiero we wpisie zamykającym po scaleniu); poprzedni wpis mówił inaczej. Scalone wyżej PR-y to PR 105, 106 i 107.

2026-12-22. Zamknięcie: PR 108 scalony 22.12 (`a2dfbda`) po zielonym ponowieniu testów przeglądarki. Przejście `.btn` z szarego w rdzawy przy wolnym łączu to osobne zgłoszenie #110 na kolejną wersję. Wpis w PR wydania 0.1.0 (D188).
