# Rozmiar CSS bez cache widoków i progi rozmiaru zasobów w CI (#99)

Status: done

Cele: usunąć `@source` na `storage/framework/views` z `resources/css/app.css`, żeby CSS nie zależał od stanu `storage/`. Dodać progi rozmiaru zasobów Vite strony publicznej (`size-limit` + `@size-limit/file`, `.size-limit.json`) sprawdzane krokiem w jobie `Build`.

Specyfikacja: brak (poprawka jednego miejsca i krok CI; zakres w zgłoszeniu #99).

- 2026-12-24: decyzje właściciela (D232): tylko `size-limit` i `@size-limit/file` w `devDependencies` (14.3.0), krok `npm run size` w jobie `Build`, bez nowego joba, więc „Nazwy w CI” i wymagane sprawdzenia `main` bez zmian. Czysty build przed i po usunięciu `@source` daje ten sam CSS (`app-Czj_gvay.css`, sha256 `cb7569c7…ef08`); build po `composer test` (115 skompilowanych widoków) też. Progi: CSS 10 kB, JS 3 kB, CSS+JS 13 kB (brotli), kroje `woff2` 95 kB bez kompresji; obecnie 8,63 / 2,46 / 11,09 / 89,2 kB. Brak plików (build nie uruchomiony) też oblewa sprawdzenie. Pułapka: brudny build po samych testach funkcji dał tylko 8,86 kB brotli (poniżej progu), bo nie kompiluje widoków strony błędu; dowód porażki to obniżony próg. `npm run size` dopisane do „Polecenia projektu” i `docs/uruchomienie.md`, wniosek w `.ai/lessons.md`. Bramka lokalnie: lint OK, tokeny OK, `composer coverage` 850 testów i 100,0%, `composer test:browser` 301 testów, `npm run size` OK (baza `eracampera_testing_99`). Zostało: PR, CI, przegląd Codexem (`.github/workflows/`).
- 2026-12-24 (próba w CI): commit tymczasowo obniża próg CSS do 8 kB, żeby pokazać, że krok `npm run size` w jobie `Build` oblewa CI przy przekroczeniu. Następny commit przywraca 10 kB.
- 2026-12-24 (po próbie w CI): job `Build` dla c3f0ec4 czerwony na kroku `npm run size` (exit 1), `npm run build` zielony, run 51532261866. Próg CSS wrócił do 10 kB. Zostało: zielone CI, przegląd.
- 2026-12-24 (zamknięcie): PR 145 scalony `c1c51b0` (squash, wyjątek administratora, D233), CI 7/7 zielone (run 51532503727, `Build` 27 s z krokiem `npm run size`). `om-auto-review-pr` APPROVED, Codex APPROVE bez uwag, etykieta `skip-qa` (CSS i JS bez zmian). Worktree, gałąź i baza `eracampera_testing_99` usunięte. Nic nie zostało.
