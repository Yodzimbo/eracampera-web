# Akcja wydawnicza: ręczne wydanie wersji z GitHub Actions

- **Data:** 2026-12-22
- **Zgłoszenie:** brak (faza 24: akcja do kolejnych wydań; zlecenie właściciela 2026-12-22)
- **Status:** wdrożona w PR 114 (scalenie 2026-12-22, `1857e74`); pierwsze wydanie akcją: `v0.1.1` (run 51079302971)

## 📝 TLDR

Wersję 0.1.0 właściciel wydał ręcznie: tag adnotowany `v0.1.0` i GitHub Release z wpisem z `CHANGELOG.md`. Kolejne wydania robi workflow `Wydanie` uruchamiany ręcznie. Osoba uruchamiająca wybiera `patch`, `minor`, `major` albo własny numer. Akcja liczy wersję od ostatniego taga `vX.Y.Z` i sprawdza, czy wydaniowy PR już ją przygotował: wersja w `package.json` i `package-lock.json`, wpis w `CHANGELOG.md`, zielone wymagane sprawdzenia commita. Dopiero wtedy tworzy tag i Release. Na `main` niczego nie wypycha.

## 📝 Problem Statement

- Wydanie 0.1.0 wymagało kilku poleceń wpisanych ręcznie (tag, Release, skopiowanie wpisu). Pomyłka w numerze albo tag na commicie z czerwonym CI wyszłyby dopiero po fakcie.
- Gałąź `main` przyjmuje tylko PR z siedmioma zielonymi sprawdzeniami (klasyczna ochrona z egzekwowaniem dla administratorów) i ma ruleset „main: review i odbiór (faza 17)”. Akcja nie może dopisać commita z nową wersją wprost na `main`, a ochrony nie zmieniamy.
- `package.json` i `package-lock.json` nie mają dziś pola `version`, więc z plików nie wynika, którą wersję zbudowano. `composer.json` zostaje bez wersji (Composer bierze ją z tagu).

## 📝 Reguły

1. Wersja ma postać `X.Y.Z` (same liczby). Tag to `vX.Y.Z`. Inne tagi (`v2.0.0-rc.1`, `wersja-3`) nie liczą się do „ostatniej wersji”.
2. `patch`, `minor`, `major` liczą się od najwyższego taga `vX.Y.Z` (porównanie liczb: `0.10.0` > `0.9.0`). Bez tagów od `0.0.0`.
3. Własny numer musi być wyższy od ostatniego. Numer podany razem z `patch`/`minor`/`major` to błąd, nie podpowiedź.
4. Akcja odmawia, gdy tag docelowy istnieje.
5. Wersja docelowa musi być wpisana w każdym `package.json` aplikacji oraz w `version` i `packages[""].version` każdego `package-lock.json`. `prototypes/` się nie liczy: `prototypes/makiety/testy/package.json` to sam przełącznik `"type": "commonjs"` dla testów makiet, bez nazwy i wersji.
6. `CHANGELOG.md` musi mieć wpis z nagłówkiem dokładnie `# X.Y.Z (RRRR-MM-DD)`. Opis Release to treść wpisu do następnego nagłówka pierwszego poziomu, bez samego nagłówka (tak jak w Release `v0.1.0`). Pusty wpis to odmowa.
7. Każde sprawdzenie z listy wymaganych dla `main` ma na tagowanym commicie najnowszy przebieg `completed` / `success`. `skipped`, przebieg w toku, brak przebiegu albo brak listy wymaganych sprawdzeń to odmowa.
8. Tag adnotowany z opisem `EraCampera X.Y.Z`, Release o tytule `X.Y.Z`, oznaczony jako najnowszy.

## 📝 Proposed Solution

**Podbicie wersji w wydaniowym PR, akcja sprawdza i taguje.**

1. Wydaniowy PR (jak PR 111 dla 0.1.0) zmienia `CHANGELOG.md`, `UPGRADE_NOTES.md` i wersję w plikach npm. Wersję wpisuje `bash .github/scripts/release.sh bump <patch|minor|major|własny> [X.Y.Z]`: ten sam kod co w akcji liczy numer od ostatniego taga i wywołuje `npm version --no-git-tag-version` w katalogu każdego `package.json`.
2. PR przechodzi przegląd, odbiór i scalenie jak każdy inny (zasady 1–3 w `SDLC.md`).
3. Właściciel uruchamia `Wydanie` na `main` z tym samym wyborem. Akcja taguje commit `github.sha`, czyli `main` z chwili uruchomienia, po sprawdzeniach z reguł 1–7.

Ten PR dodaje od razu `"version": "0.1.0"` do `package.json` i `package-lock.json`, więc pliki zgadzają się z ostatnim tagiem, a `npm version` przy kolejnym wydaniu podmienia pole w miejscu.

### Alternatywy

| Wariant | Dlaczego nie |
|---|---|
| Akcja commituje wersję prosto na `main` | Ochrona `main` to blokuje. Obejście wymaga wyjątku w ochronie albo tokenu administratora w sekretach, a to zmiana ochrony, której nie robimy, i token z pełnym zapisem w workflow. |
| Akcja otwiera wydaniowy PR z podbiciem, a tag robi drugie uruchomienie po scaleniu | Dwa uruchomienia i dwa tryby jednej akcji. Token potrzebuje `pull-requests: write`, a PR otwarty przez `GITHUB_TOKEN` nie uruchamia CI, więc wymagane sprawdzenia by się nie pojawiły bez dodatkowego tokenu. `CHANGELOG.md` i tak trzeba przygotować w PR ręcznie lub skillem, więc wersja może iść w tym samym PR. |
| Tag na osobnym commicie z podbiciem, poza `main` | Tag wskazuje commit, którego nie ma w historii `main`; `git describe` i powrót do wersji przez `git checkout vX.Y.Z` dają kod, który nie przeszedł przez PR. |
| Wersja tylko w tagu, bez pól w plikach npm | Prostsze, ale brief wymaga wersji w `package.json` i `package-lock.json`; bez nich z paczki nie widać, którą wersję zbudowano. |

Wybrany wariant zostawia całą zmianę plików w PR (przegląd, CI, odbiór), a akcji daje tylko tworzenie tagu i Release.

## 📝 Architecture

- `.github/scripts/release.sh`: polecenia `next`, `bump`, `check`, `notes`, `ci`. Jeden skrypt dla człowieka (wydaniowy PR) i dla akcji, testowany w `tests/Unit/ReleaseScriptTest.php` (tymczasowe repozytorium git, atrapa `gh` z prawdziwym `jq`), więc test biegnie w zadaniu `Testy` bez nowego wymaganego sprawdzenia.
- `.github/workflows/release.yml` (`Wydanie`): `workflow_dispatch` z wejściami `bump` (lista) i `version` (tekst). Kroki: odmowa poza `main` → `next` → `check` i `notes` → `ci` → tag przez API (`git/tags` + `git/refs`) → `gh release create --verify-tag`.
- Lista wymaganych sprawdzeń pochodzi z `GET /repos/{repo}/branches/main` (`protection.required_status_checks`: suma `contexts` i `checks[].context`, bez powtórzeń, bo GitHub wypełnia oba pola, a starsze ustawienia mogą mieć tylko jedno), a nie z kopii w workflow, więc nowe wymagane sprawdzenie obejmie wydanie bez zmiany akcji. Wyniki z `GET /commits/{sha}/check-runs`.

### Uprawnienia `GITHUB_TOKEN`

- Na poziomie workflow `permissions: {}`; zadanie dostaje `contents: write` (tag i Release) i `checks: read` (wyniki sprawdzeń). Nic więcej.
- `actions/checkout` z `persist-credentials: false`: token nie zostaje w `.git/config`, a workflow nie wywołuje `git push`. Tag powstaje przez API.
- Wejścia od osoby uruchamiającej trafiają do skryptu przez zmienne środowiskowe, nie przez `${{ }}` w `run:`. Skrypt sprawdza `X.Y.Z` wzorcem przed użyciem.
- Uruchomić workflow może tylko osoba z prawem zapisu do repozytorium (warunek GitHuba dla `workflow_dispatch`); dziś to tylko właściciel.

## 📝 Edge Cases & Failure Scenarios

- **Tag powstał, Release nie** (np. awaria API): ponowne uruchomienie odmówi, bo tag istnieje. Naprawa ręczna z `docs/wydania.md`: `gh release create vX.Y.Z --verify-tag --title X.Y.Z --notes-file …` z wpisem z `release.sh notes`.
- **Dwa uruchomienia naraz:** `concurrency` ustawia je w kolejkę; drugie odmówi, bo tag już istnieje. Gdyby oba przeszły sprawdzenie, utworzenie refa jest atomowe i drugie dostaje 422.
- **`main` przesunął się po uruchomieniu:** akcja taguje `github.sha` (commit, dla którego sprawdziła pliki i CI), nie nowszy `main`.
- **Ponowione zadanie CI:** liczy się najnowszy przebieg o danej nazwie (większe `id`).
- **CI na `main` jeszcze trwa po scaleniu:** odmowa z nazwami sprawdzeń w toku; uruchomić ponownie po zakończeniu.
- **Uruchomienie z innej gałęzi:** pierwszy krok odmawia.
- **Wersja w wydaniowym PR inna niż wybór przy uruchomieniu:** `check` odmawia i podaje obie wersje.
- **Token bez wglądu w ochronę gałęzi:** lista wymaganych sprawdzeń pusta → odmowa (nie zakładamy zielonego). Wtedy trzeba będzie wpisać listę w workflow; to sprawdzi pierwsze uruchomienie. To samo stanie się, gdy wymagane sprawdzenia przejdą z klasycznej ochrony do rulesetu (`GET /branches/main` ich wtedy nie pokaże); przy takiej zmianie trzeba dopisać odczyt `GET /rules/branches/main`.

## 📝 Risks & Impact Review

| Ryzyko | Skutek | Ograniczenie |
|---|---|---|
| `contents: write` pozwala tokenowi pisać do gałęzi | Błąd w workflow mógłby wypchnąć zmianę | Workflow nie ma `git push`; `main` chronią wymagane sprawdzenia z egzekwowaniem dla administratorów; zmiana workflow to plik z `CODEOWNERS` (zasada 8 w `SDLC.md`, przegląd Codexem). |
| Wstrzyknięcie przez wejście `version` | Wykonanie poleceń w zadaniu z prawem zapisu | Zmienne środowiskowe zamiast `${{ }}` w `run:`; wzorzec `X.Y.Z`; test z `1.0.0; touch hacked`. |
| Tag na commicie z czerwonym CI | Wersja, do której wracamy, nie przeszła bramki | Reguła 7, lista z ochrony gałęzi. |
| Tag tworzy `github-actions[bot]` | Inny autor taga niż przy `v0.1.0` | Tylko informacja. Zdarzenia z `GITHUB_TOKEN` nie uruchamiają innych workflow; dziś żaden nie reaguje na tagi. |
| `GET /branches/main` bez listy sprawdzeń dla `GITHUB_TOKEN` | Akcja zawsze odmawia | Odmowa jest bezpieczna; poprawka w osobnym PR. Lokalnie z kontem właściciela lista jest widoczna (sprawdzone 22.12). |

## 📝 Poza zakresem

- Zmiana ochrony `main` i rulesetu, sekrety, tokeny inne niż `GITHUB_TOKEN`.
- Uruchomienie akcji, tagi i Release w tym PR.
- Wersje przedpremierowe (`-rc.1`) i wersja w `composer.json`.
- Deployment po wydaniu (faza 24, osobny krok) i automatyczne generowanie `CHANGELOG.md` (skill `om-auto-update-changelog`).

## 📋 Implementation Plan

1. Specyfikacja (ten plik).
2. `release.sh` z testami; `"version": "0.1.0"` w plikach npm.
3. Workflow `Wydanie`, `docs/wydania.md`, wiersz w `AGENTS.md`, nazwa workflow w `BACKWARD_COMPATIBILITY.md`.
4. Pełna bramka walidacji.

Gotowe, gdy: testy skryptu przechodzą w `Testy`, `actionlint` nie zgłasza błędów, a pierwsze prawdziwe wydanie (0.1.1 albo 0.2.0) przejdzie przez akcję. To ostatnie sprawdzi właściciel po scaleniu.
