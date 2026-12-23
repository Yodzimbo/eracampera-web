# Akcje CI w CODEOWNERS i zasadzie 8 (faza 25)

Status: done

Cele: objąć `.github/actions/` (akcja `setup` uruchamiana w każdym zadaniu CI) i `.github/scripts/` (skrypty wołane z CI) tą samą ochroną co `.github/workflows/`: wpis w `.github/CODEOWNERS`, lista w zasadzie 8 `SDLC.md`, poprawny komentarz w `.github/dependabot.yml`. Luka wyszła w przeglądzie PR 121 (Dependabot, `setup-php`).

- 2026-12-23: `/.github/actions/` w `CODEOWNERS`; w zasadzie 8 dopisane `.github/actions/` i brakujące `.github/CODEOWNERS` (plik był w `CODEOWNERS`, ale nie na liście); komentarz w `dependabot.yml` mówi o obu katalogach. PR 121 dostał przegląd Codexem przed tą zmianą, zgodnie z komentarzem w `dependabot.yml`. Zostało: przegląd Codexem (zasada 8, ten PR zmienia `CODEOWNERS`), CI, zgoda na scalenie.
- 2026-12-23 (po przeglądzie Codexem, APPROVE bez uwag): Codex wskazał, że skrypty `.github/scripts/` (`agents-check.sh`, `tokens.sh`, `release.sh`, `deploy.sh`) wykonują się w CI, a nie są w `CODEOWNERS`; właściciel zdecydował dopisać `/.github/scripts/` do `CODEOWNERS` i zasady 8. Zostało: ponowny przegląd Codexem, CI, zgoda na scalenie.
- 2026-12-23 (w PR z `.ai/workflows/` w `CODEOWNERS`): PR 128 scalony 2026-12-23 (`3eb390c`). Zadanie zamknięte.
