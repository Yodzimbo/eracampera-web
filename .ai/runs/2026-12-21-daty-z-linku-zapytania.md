# Formularz zapytania: daty z linku przechodzą reguły formularza (#83)

- **Cele:** daty z `?od=` i `?do=` na `/zapytanie`, które nie przechodzą `InquiryFields::dateRules()` (odbiór od dziś w czasie polskim, zwrot po odbiorze), są pomijane bez komunikatu; kursor nie przeskakuje wtedy dat na imię (s04-2). Poprawne daty z szybkiego formularza dalej się podstawiają.
- **Specyfikacja:** brak, poprawka jednego miejsca (zgłoszenie #83). Źródła zachowania: `.ai/specs/implemented/2026-12-17-strona-zapytania.md` (nieznane wartości pomijane bez komunikatu), s04-2 w `docs/design/kryteria-ekranow.md`.

Status: done

## Wpisy

2026-12-21. `InquiryForm::mount()` sprawdzał daty z adresu tylko formatem (`isDate()`), więc odbiór z przeszłości i zwrot przed odbiorem trafiały do pól, a `startsAtName` ustawiał kursor na imieniu. Teraz każda data przechodzi `InquiryFields::dateRules()` (`passesDateRules()`); `startsAtName` liczy się z dat, które przeszły.
Decyzja: zwrot bez poprawnego odbioru porównuję z dzisiejszym dniem (odbiór nie może być wcześniej), więc zostaje tylko zwrot w przyszłości. Przy „odbiór wczoraj, zwrot za tydzień” zostaje sam zwrot; do potwierdzenia przez właściciela w PR.
Testy: zestaw 7 przypadków i granica czasu polskiego w `tests/Feature/Livewire/InquiryFormTest.php`; na kodzie sprzed poprawki 6 z 8 pada na asercjach wartości pól i `startsAtName`. Bramka: build, lint, tokeny, pokrycie 100% przeszły.
Zostaje: PR, CI, dowód RED/GREEN na merge-base, QA w przeglądarce, przegląd Codexem.

2026-12-21. PR #84. Dowód RED/GREEN: ten sam test na merge-base `8b98728` (6 z 8 przypadków pada na asercjach wartości pól) i na `537d689` (8/8). Przegląd `om-auto-review-pr` bez uwag blokujących; QA w przeglądarce PASS 7/7 (`om-auto-qa-pr`, tylko dowody). CI na `537d689`: 6/6 zielone.
Pułapka: `vendor/` dowiązany do worktree z poprawką ładowałby klasy aplikacji z poprawką (autoloader liczy ścieżki od rzeczywistego katalogu), więc worktree RED ma własne `composer install`. `fill` agent-browsera nie wypełnia pól `date`.
Zostaje dla właściciela: przegląd Codexem, dwa punkty „Do decyzji właściciela” w PR, odbiór (`qa-approved`) i scalenie. Ten commit zmienia tylko dziennik.

2026-12-21. Wniosek o dowiązaniu `vendor/` w worktree RED dopisany do `.ai/lessons.md` (jedna linia).
