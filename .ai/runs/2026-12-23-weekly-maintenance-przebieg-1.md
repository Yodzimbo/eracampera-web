# Pierwszy przebieg workflow weekly-maintenance (faza 25, krok 25.6)

Status: in-progress

Cele: przeprowadzić ręcznie workflow `.ai/workflows/weekly-maintenance.yaml` (węzły audit, drift, reviews, dependencies, dead-code, verify). Węzeł `audit` porównuje stan `main` z pełnym audytem z kroku 25.2 (`.ai/maintenance/2026-12-23-audit.md`) i zapisuje raport; `drift` poprawia dokumenty w PR z gałęzi `maintenance/2026-12-23-drift`.

- 2026-12-23 (węzeł audit): raport `.ai/maintenance/2026-12-23-weekly-audit.md`, stan `main` = `7fa1dd3`. Szczegółowo tylko PR-y po `90693f5` (121, 123–129), bo okno 7 dni to 76 PR-ów, a pełny audyt z tego dnia sprawdził resztę. Wynik: 17 specyfikacji (16 wdrożonych w `implemented/`, 1 niewdrożona: #101), z S1–S49 zniknęły S1 (PR 125) i S31 (PR 128), S30 wróciła z dwoma nowymi dziennikami, nowa S50; 39 z ustaloną prawdą, 7 do decyzji właściciela.
- Pułapki: prompt węzła daje nazwę `YYYY-MM-DD-audit.md`, która w dniu pełnego audytu koliduje z jego raportem, stąd `-weekly-audit`; nowe numery od S50, bo S48 był w poprzednim raporcie ogłoszony jako nieużyty, a S49 zajęty. `.ai/lessons.md` ma 578 B zapasu do limitu CI. Zostało: węzeł drift (PR z raportem), potem reviews, dependencies, dead-code, verify.
