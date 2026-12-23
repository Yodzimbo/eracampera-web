# Akcje CI w CODEOWNERS i zasadzie 8 (faza 25)

Status: in-progress

Cele: objąć `.github/actions/` (akcja `setup` uruchamiana w każdym zadaniu CI) tą samą ochroną co `.github/workflows/`: wpis w `.github/CODEOWNERS`, lista w zasadzie 8 `SDLC.md`, poprawny komentarz w `.github/dependabot.yml`. Luka wyszła w przeglądzie PR 121 (Dependabot, `setup-php`).

- 2026-12-23: `/.github/actions/` w `CODEOWNERS`; w zasadzie 8 dopisane `.github/actions/` i brakujące `.github/CODEOWNERS` (plik był w `CODEOWNERS`, ale nie na liście); komentarz w `dependabot.yml` mówi o obu katalogach. PR 121 dostał przegląd Codexem przed tą zmianą, zgodnie z komentarzem w `dependabot.yml`. Zostało: przegląd Codexem (zasada 8, ten PR zmienia `CODEOWNERS`), CI, zgoda na scalenie.
