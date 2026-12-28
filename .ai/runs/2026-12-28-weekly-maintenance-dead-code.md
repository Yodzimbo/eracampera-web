# Utrzymanie: martwy kod (węzeł `dead-code`, przebieg 2026-12-28)

Status: in-progress

Cele: węzeł `dead-code` z `.ai/workflows/weekly-maintenance.yaml`, pierwsze podejście. Sprawdzić kod zmieniony od 2026-12-23 (PR 134–158) i przeszukać całość, usunąć tylko to, co na pewno martwe, resztę opisać w PR. Poprzedni przebieg: `.ai/runs/2026-12-23-weekly-maintenance-dead-code.md` (PR 134). Specyfikacji nie ma (zmiana jednego miejsca).

- 2026-12-28: usunięty klucz `inquiry.sent.step` z `lang/pl/inquiry.php`: zero odwołań w repozytorium, numer kroku w `components/steps.blade.php` czyta `inquiry.step`, a składane `inquiry.sent.{$label}` w `inquiry-sent.blade.php` przyjmuje tylko `camper`, `term`, `people`, `contact`. Poprzedni przebieg go pominął. PR 134–158 nie zostawiły martwego kodu.
  Wątpliwe, nowe: `@source` na widoki paginacji Laravela w `resources/css/app.css` (strona publiczna niczego nie stronicuje; próbny build bez tej linii: CSS 39,59 zamiast 45,33 kB, linia przywrócona). Decyzja właściciela.
  jscpd: 36 klonów, 2,62% linii PHP (było 39 i 3,08%). Sprostowanie do PR 134: tabela z przeciąganiem i akcjami Edytuj/Usuń ma już trzy wystąpienia (`AddonResource`, `FaqItemResource`, `IncludedItemResource`), nie dwa.
  Sprawdzenia: `composer lint` 0 błędów, `composer test` 880 testów, `npm run build` i `tokens.sh` bez uwag. Nie uruchomiono: `composer coverage`, `composer test:mutate`, `composer test:browser`. Pułapka: pętle powłoki z `git grep` są odrzucane w przebiegu bez nadzoru; działa `git grep -ohwE "a|b|c" | sort | uniq -c`. Zostało: verify, przegląd, decyzje właściciela, scalenie.
- 2026-12-28: gałąź wypchnięta, PR nie powstał: `gh pr create` z wielowierszowym opisem odrzucony w trybie bez pytań, tak jak w poprzednich węzłach. Nie obchodzone; tytuł, etykiety i opis dostał agent prowadzący. Odrzucone były też pętle powłoki z `git grep`, jedno złożone wyszukiwanie kluczy i odczyt wyniku zapisanego poza worktree; zastąpiły je pojedyncze `git grep` i `git diff`. Zostało: otwarcie PR, dalej jak wyżej.
