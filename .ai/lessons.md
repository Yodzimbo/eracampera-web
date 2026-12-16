# Wnioski

Jedna linia na wniosek, najnowsze na górze: data, co się stało, jak tego uniknąć. Szczegóły w `.ai/lessons/`.

- 2026-12-16: Docker Compose bierze nazwę projektu z katalogu. Nasz nazywa się `repo`, więc kontener podłączył się do danych innego projektu. Dlatego `compose.yaml` ma stałe `name:`; nie usuwaj go.
- 2026-12-16: Filament bez polityki dostępu pozwala na operację. Panel ma tryb ścisły, więc każdy nowy model w panelu potrzebuje polityki ze wszystkimi metodami, jak `SeasonPolicy`.
- 2026-12-16: `boost:install` dopisuje te same zasady do `CLAUDE.md` i `AGENTS.md`. `CLAUDE.md` ma zostać samym `@AGENTS.md`; aktualizuj przez `boost:update`.
- 2026-12-16: Tailwind 4 czyta klasy ze wszystkich plików repozytorium. Katalogi z makietami i dokumentacją wyklucza `@source not` w `resources/css/app.css`; nowe katalogi spoza aplikacji dopisz tam.
- 2026-12-16: `package.json` ma `"type": "module"`. Skrypty CommonJS (`require`) potrzebują własnego `package.json` z `"type": "commonjs"`, jak w `prototypes/makiety/testy/`.
