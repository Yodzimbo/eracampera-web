# Utrzymanie: audyt tygodnia i drift dokumentacji, 2026-12-28

Status: in-progress

Cele: przebieg `.ai/workflows/weekly-maintenance.yaml` bez nadzoru, węzły `audit` i `drift` na gałęzi `maintenance/2026-12-28-drift`. `audit` zapisuje raport `.ai/maintenance/2026-12-28-audit.md`, `drift` poprawia dokumenty i otwiera PR.

Specyfikacja: brak (przegląd utrzymaniowy).

- 2026-12-28 (węzeł audit): raport dla `main` = `ae7373e`, szczegółowo 21 PR-ów po `d820c62` (133–158). Z 46 sprzeczności zniknęły 42, zostały 4 (S4, S7, S8, S10), nowych jest 7 (S51–S57); 9 ma ustaloną prawdę, 2 czekają na właściciela (S56, S57). Wszystkie 17 specyfikacji wdrożone i w `implemented/`.
- Pułapki: długi wynik polecenia trafia do pliku w `~/.claude`, którego ustawienia przebiegu nie pozwalają czytać, więc `git diff` trzeba dzielić na części; `gh run view` z podstawieniem `$(…)` jest odrzucane. Nocne testy z 2026-12-27 są czerwone, przyczyna nieustalona. Zostało: węzeł drift (S4, S51, S52, S53) i PR.
