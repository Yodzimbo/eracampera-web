# Workflow utrzymaniowy raz w tygodniu (faza 25, krok 25.5)

Status: in-progress

Cele: zapisać w repozytorium workflow `weekly-maintenance` z kursu (audyt tygodnia, drift dokumentacji, check kontekstu, zależności, martwy kod, verify) dopasowany do projektu Laravel, bez Cezara. Potem pierwszy przebieg ręczny (25.6), przegląd PR-ów z przebiegu (25.7) i cotygodniowe uruchamianie (25.8).

- 2026-12-23: graf w formacie Cezara (version 2) w `.ai/workflows/weekly-maintenance.yaml`, uruchamiany z Claude Code (decyzja właściciela: YAML zamiast opisu w Markdown). Komendy: check kontekstu `bash .github/scripts/agents-check.sh`, verify `composer test && bash .github/scripts/agents-check.sh`, duplikaty `npm run duplicates` (jscpd w `devDependencies`, decyzja właściciela; bez nowych pakietów PHP), martwy kod przez Larastan i grep. Bez `docs/adr/` (nie ma go w repo). Luki szablonu domknięte w pliku: każdy węzeł, który zmienia pliki, ma własną gałąź i PR, verify idzie na gałęzi dead-code, dead-code dostaje wynik verify przy powtórce. Graf sprawdzony skryptem zamiast Simulate (9 węzłów, 9 krawędzi, ścieżka start → end). jscpd bez migracji: 39 klonów, 3,07% linii. Odwołanie do workflow w zasadzie 11 `SDLC.md`. Zamknięty dziennik `spec-zdanie-o-mailu` (PR 126). Zostało: przegląd, CI, zgoda na scalenie; potem 25.6.
