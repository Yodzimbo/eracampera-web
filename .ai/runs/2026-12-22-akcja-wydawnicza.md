# Akcja wydawnicza: ręczne wydanie wersji z GitHub Actions

Status: done
Zgłoszenie: brak (faza 24, krok 24.x: akcja do kolejnych wydań; zlecenie właściciela 2026-12-22)
Specyfikacja: `.ai/specs/implemented/2026-12-22-akcja-wydawnicza.md`

## Cele

- Workflow `Wydanie` uruchamiany ręcznie (`workflow_dispatch`): wybór `patch`, `minor`, `major` albo własnego numeru `X.Y.Z`; wersja liczona od ostatniego taga `vX.Y.Z`.
- Akcja odmawia, gdy: docelowy tag istnieje, wersja nie jest większa od ostatniej, `package.json`/`package-lock.json` mają inną wersję, w `CHANGELOG.md` brakuje wpisu `# X.Y.Z (RRRR-MM-DD)`, commit nie ma zielonych wymaganych sprawdzeń.
- Po sprawdzeniach: adnotowany tag `vX.Y.Z` na sprawdzonym commicie `main` i GitHub Release z wpisem z `CHANGELOG.md`.
- Podbicie wersji w `package.json` i `package-lock.json` przy chronionym `main`: w wydaniowym PR (skrypt pomocniczy), akcja tylko sprawdza zgodność. Alternatywy w specyfikacji.
- Minimalne uprawnienia `GITHUB_TOKEN` (`contents: write`, `checks: read`), bez zapisanych poświadczeń w checkout.
- Instrukcja kolejnego wydania w `docs/wydania.md`.
- Poza zakresem: zmiana ochrony `main`, uruchomienie akcji, tagi i Release, wersja w `composer.json`, wersje przedpremierowe (`-rc.1`), deployment.

## Plan

### Faza 1: Specyfikacja

- 1.1 Specyfikacja z decyzją o podbiciu wersji, alternatywami, ryzykami i uprawnieniami.

### Faza 2: Skrypt i testy

- 2.1 `.github/scripts/release.sh`: `next`, `bump`, `check`, `notes`, `ci`.
- 2.2 Testy Pest skryptu w `tests/Unit/ReleaseScriptTest.php` (tymczasowe repozytorium, atrapa `gh`).
- 2.3 Wersja `0.1.0` w `package.json` i `package-lock.json` (punkt startowy równy tagowi `v0.1.0`).

### Faza 3: Workflow i dokumentacja

- 3.1 `.github/workflows/release.yml`.
- 3.2 `docs/wydania.md`, wiersz w `AGENTS.md`, nazwa workflow w `BACKWARD_COMPATIBILITY.md`.

### Faza 4: Sprawdzenie

- 4.1 Pełna bramka walidacji i `agents-check.sh`.

## Ryzyka

- Uprawnienie `contents: write` pozwala tokenowi także na zapis gałęzi; `main` chroni ochrona gałęzi (wymagane sprawdzenia z egzekwowaniem dla administratorów), a workflow nie robi `git push` gałęzi. Checkout bez zapisanych poświadczeń.
- Wejście `version` to tekst od osoby uruchamiającej: trafia do skryptu przez zmienną środowiskową i jest sprawdzane wzorcem `^[0-9]+\.[0-9]+\.[0-9]+$`, nigdy nie jest wklejane do `run:` przez `${{ }}`.
- Sprawdzenie CI czyta listę wymaganych sprawdzeń z `GET /branches/main`. Gdy lista jest pusta albo niedostępna, akcja odmawia (nie zakłada zielonego).
- Wyścig dwóch uruchomień: `concurrency` z kolejką oraz atomowe utworzenie refa taga (422, gdy istnieje).
- Tag tworzy `github-actions[bot]`, a zdarzenia z `GITHUB_TOKEN` nie uruchamiają innych workflow; dziś żaden workflow nie reaguje na tagi.

## Progress

PR: #114

> Convention: `- [ ]` pending, `- [x]` done. Append ` — <commit sha>` when a step lands. Do not rename step titles.

### Phase 1: Specyfikacja

- [x] 1.1 Specyfikacja akcji wydawniczej — 87c7c83

### Phase 2: Skrypt i testy

- [x] 2.1 Skrypt release.sh — 8fca5f8
- [x] 2.2 Testy skryptu — 8fca5f8
- [x] 2.3 Wersja 0.1.0 w plikach npm — 8fca5f8

### Phase 3: Workflow i dokumentacja

- [x] 3.1 Workflow Wydanie — 585c4f9
- [x] 3.2 Instrukcja wydania i wpisy w dokumentach — 585c4f9

### Phase 4: Sprawdzenie

- [x] 4.1 Pełna bramka walidacji — 585c4f9
- [x] Post-review fix: wersja bez zer wiodących, wyjątek uprawnień w CODE_REVIEW.md, ruleset w specyfikacji

## Dziennik

- 2026-12-22: plan. Wersja w `package.json` i `package-lock.json` podbijana w wydaniowym PR (razem z `CHANGELOG.md`), bo `main` przyjmuje tylko PR z zielonymi sprawdzeniami; akcja sprawdza zgodność i taguje sprawdzony commit. `prototypes/makiety/testy/package.json` to tylko przełącznik `commonjs` dla testów makiet (bez nazwy i wersji), więc skrypt go pomija. Zostało: całość planu.
- 2026-12-22: specyfikacja `.ai/specs/2026-12-22-akcja-wydawnicza.md`: reguły wersji i odmów, wariant „podbicie w wydaniowym PR, akcja sprawdza i taguje” z trzema odrzuconymi alternatywami, uprawnienia (`contents: write`, `checks: read`), przypadki brzegowe i ryzyka. Lista wymaganych sprawdzeń z `GET /branches/main`, nie z kopii w workflow. Zostało: skrypt, testy, workflow, dokumentacja.
- 2026-12-22: `.github/scripts/release.sh` (`next`, `bump`, `check`, `notes`, `ci`) i 31 testów w `tests/Unit/ReleaseScriptTest.php` (tymczasowe repozytorium, atrapa `gh` przepuszcza fixture przez to samo `--jq`). `"version": "0.1.0"` w `package.json` i obu polach `package-lock.json`, bo `npm version` przy braku pola dopisuje je na końcu pliku. Pułapka: `test()->prop[] = …` w Pest nie działa (pośrednia modyfikacja przez proxy), więc katalogi do sprzątania trzyma `ArrayObject`; pierwsze przebiegi zostawiły 32 katalogi `/tmp/release-script-*`. Shellcheck czysty po wyłączeniu SC1111 (polskie cudzysłowy) i SC2016. Zostało: workflow i dokumentacja.
- 2026-12-22: workflow `Wydanie` (`.github/workflows/release.yml`): `permissions: {}` i w zadaniu `contents: write` + `checks: read`, checkout bez poświadczeń, wejścia przez zmienne środowiskowe, tag przez API (`git/tags` + `git/refs`, atomowo) i `gh release create --verify-tag`. `actionlint` (obraz `rhysd/actionlint`) bez uwag. Instrukcja `docs/wydania.md`, wiersz w `AGENTS.md`, nazwa workflow w `BACKWARD_COMPATIBILITY.md`, wniosek o Pest w `.ai/lessons.md`. Zostało: pełna bramka.
- 2026-12-22: pełna bramka na `585c4f9` (baza `eracampera_testing_rel`): `npm run build`, `composer lint`, `tokens.sh`, `composer coverage` (45 plików testów, 100%), `composer test:mutate` (9 mutantów, 100%, bez timeoutów), `agents-check.sh` bez błędów. Ostrzeżenia Pest o braku pliku konfiguracji środowiska w worktree pochodzą z lokalnego środowiska. Próba: `sort -V` → `sort` i przepuszczenie `skipped` oblewają 3 testy. Zostało: przegląd `om-auto-review-pr`, przegląd Codexem (zasada 8), decyzja właściciela.
- 2026-12-22: poprawki po przeglądzie `om-code-review` (same minor): wersja bez zer wiodących (`0.04.0` odrzucone, npm by jej nie przyjął; nowy test), wyjątek dla `contents: write` workflow `Wydanie` dopisany w `CODE_REVIEW.md` (zasada „uprawnienia zostają `contents: read`”; wyjątek do zatwierdzenia przez właściciela), w specyfikacji przypadek przeniesienia wymaganych sprawdzeń do rulesetu. Testy skryptu 32/32, shellcheck czysty. Zostało: CI na PR, przegląd Codexem (zasada 8), decyzja właściciela.
- 2026-12-22: przegląd `om-auto-review-pr` na `983a94b`: APPROVED (komentarz-przegląd, bo własnego PR-a GitHub nie zatwierdzi), PR zostaje na `review` do werdyktu Codexa (zasada 8). Blokada przeglądu przez komentarz i `in-progress` zamiast refa `refs/om-locks/`, bo jego zwolnienie wymaga `git push --force-with-lease`, którego to zlecenie zabrania. Zostało: zielone CI, przegląd Codexem, zatwierdzenie wyjątku `contents: write`, scalenie za zgodą, pierwsze wydanie akcją.
- 2026-12-22: poprawka po przeglądzie Codexem (request changes, jedna uwaga merytoryczna): `release.sh ci` brał wymagane sprawdzenia tylko z `contexts[]`; teraz suma `contexts[]` i `checks[].context` z `unique`. Nowy test (3 przypadki) oblewa bez poprawki; przypadek „sprawdzenie tylko w `checks`” pokazał, że stary kod przepuściłby wydanie bez tego sprawdzenia, więc błąd nie był w pełni bezpieczny. Testy skryptu 35/35, shellcheck i Pint czyste, `release.sh ci` na prawdziwym `main` zielony. Pozostałe FAIL-e Codexa środowiskowe (brak `vendor` i `/tmp` w jego sandboksie). Zostało: CI, komentarz decyzji, zgoda właściciela na scalenie, wydanie 0.1.1.
- 2026-12-23 (w PR kroku 25.3): PR 114 scalony 2026-12-22 (`1857e74`), akcja wydała `v0.1.1` (run 51079302971). Specyfikacja przeniesiona do `.ai/specs/implemented/`, linki w `CODE_REVIEW.md` i `docs/wydania.md` poprawione. Zadanie zamknięte.
