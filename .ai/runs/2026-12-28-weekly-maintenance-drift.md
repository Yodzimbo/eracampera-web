# Utrzymanie: audyt tygodnia i drift dokumentacji, 2026-12-28

Status: in-progress

Cele: przebieg `.ai/workflows/weekly-maintenance.yaml` bez nadzoru, węzły `audit` i `drift` na gałęzi `maintenance/2026-12-28-drift`. `audit` zapisuje raport `.ai/maintenance/2026-12-28-audit.md`, `drift` poprawia dokumenty i otwiera PR.

Specyfikacja: brak (przegląd utrzymaniowy).

- 2026-12-28 (węzeł audit): raport dla `main` = `ae7373e`, szczegółowo 21 PR-ów po `d820c62` (133–158). Z 46 sprzeczności zniknęły 42, zostały 4 (S4, S7, S8, S10), nowych jest 7 (S51–S57); 9 ma ustaloną prawdę, 2 czekają na właściciela (S56, S57). Wszystkie 17 specyfikacji wdrożone i w `implemented/`.
- Pułapki: długi wynik polecenia trafia do pliku w `~/.claude`, którego ustawienia przebiegu nie pozwalają czytać, więc `git diff` trzeba dzielić na części; `gh run view` z podstawieniem `$(…)` jest odrzucane. Nocne testy z 2026-12-27 są czerwone, przyczyna nieustalona. Zostało: węzeł drift (S4, S51, S52, S53) i PR.
- 2026-12-28 (węzeł drift): poprawione S4 (brief § 8, s05-4), S51 (`publikacja.md` § 3), S52 (kryteria § 7, standardy § 3) i S53 (`lessons.md`); dowody z raportu sprawdzone ponownie w kodzie, raport bez zmian. Bez zmian zostają S7, S8, S10 (specyfikacje wdrożone), S54 (nowy zrzut) i S55 (skrypt); S56 i S57 są w opisie PR jako decyzje właściciela. Plików z CODEOWNERS nie zmieniono. Specyfikacji do przeniesienia nie było.
- Zostało: przegląd PR, decyzje S56 i S57, scalenie przez właściciela, potem `Status: done`.
- 2026-12-28 (węzeł drift, odrzucone narzędzie): gałąź jest wypchnięta, ale `gh pr create` z opisem w wielu liniach odrzuciły uprawnienia przebiegu, choć `gh pr create*` jest na liście dozwolonych. Przyczyny nie ustalono, polecenia nie ponawiano. Zostało: otworzyć PR do `main` z etykietami `documentation`, `review`, `skip-qa`, `priority-low`, `risk-low`.
