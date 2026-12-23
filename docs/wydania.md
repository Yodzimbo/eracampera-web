# Wydanie wersji

Jak wydać kolejną wersję strony, np. 0.2.0. Wydanie to tag `vX.Y.Z` i GitHub Release z wpisem z `CHANGELOG.md`; do tagu można potem wrócić (`git checkout v0.2.0`). Wdrożenie na serwer to osobny krok (`docs/publikacja.md`). Zasady i powody: `.ai/specs/implemented/2026-12-22-akcja-wydawnicza.md`.

Wersja ma postać `X.Y.Z`. `patch` (0.1.0 → 0.1.1) to same poprawki, `minor` (0.1.0 → 0.2.0) nowe funkcje, `major` (0.1.0 → 1.0.0) zmiany niezgodne wstecznie albo pierwsza publiczna wersja. Rodzaj wydania i zakres wybiera właściciel.

## 1. Wydaniowy PR

`main` przyjmuje zmiany tylko przez PR, więc wszystko, co zmienia pliki, idzie tutaj.

1. Gałąź od aktualnego `main`, np. `docs/wydanie-0-2-0`.
2. Wersja w plikach npm: `bash .github/scripts/release.sh bump minor` (albo `patch`, `major`, `własny 0.2.0`). Skrypt liczy numer od ostatniego taga `vX.Y.Z`, wypisuje go i wpisuje do `package.json` i `package-lock.json`.
3. `CHANGELOG.md`: nowy wpis na górze z nagłówkiem `# 0.2.0 (RRRR-MM-DD)`, np. skillem `om-auto-update-changelog`. Datę ustaw na dzień scalenia.
4. `UPGRADE_NOTES.md`: sekcja `# 0.2.0 (RRRR-MM-DD)`, gdy aktualizacja wymaga czegoś więcej niż zwykłego wdrożenia (zmiany niezgodne wstecznie, migracje, cofnięcie).
5. Sprawdzenie: `bash .github/scripts/release.sh check 0.2.0` i `bash .github/scripts/release.sh notes 0.2.0` (to drugie pokazuje opis Release).
6. PR, przegląd, QA wydania, scalenie za zgodą właściciela.

## 2. Akcja „Wydanie”

Po scaleniu, gdy CI na `main` skończyło się na zielono:

1. GitHub → Actions → **Wydanie** → **Run workflow**, gałąź `main`.
2. `bump`: ten sam rodzaj co w kroku 1.2. Przy `własny` wpisz numer w polu `version`; przy pozostałych zostaw je puste.
3. Akcja sprawdza i odmawia, gdy: tag już istnieje, numer nie jest wyższy od ostatniego, pliki npm mają inną wersję, w `CHANGELOG.md` brak wpisu, któreś wymagane sprawdzenie commita nie jest zielone (także gdy jeszcze trwa). Powód jest w logu kroku.
4. Gdy wszystko się zgadza, tworzy tag adnotowany `vX.Y.Z` na sprawdzonym commicie i Release `X.Y.Z` oznaczony jako najnowszy. Link jest w podsumowaniu przebiegu.

Z terminala to samo: `gh workflow run release.yml --ref main -f bump=minor` (albo `-f bump=własny -f version=0.2.0`).

## 3. Gdy coś pójdzie nie tak

- **CI jeszcze trwa:** zaczekaj na koniec i uruchom akcję ponownie.
- **Inna wersja w plikach npm:** wybór przy uruchomieniu różni się od wydaniowego PR-a. Uruchom z tym samym rodzajem albo popraw wersję kolejnym PR-em.
- **Tag powstał, a Release nie:** ponowne uruchomienie odmówi, bo tag istnieje. Utwórz Release ręcznie:
  `bash .github/scripts/release.sh notes X.Y.Z > notes.md && gh release create vX.Y.Z --verify-tag --title X.Y.Z --notes-file notes.md --latest`.
- **Tag na złym commicie:** usuń Release i tag (`gh release delete vX.Y.Z --cleanup-tag`) i uruchom akcję jeszcze raz. Rób to tylko zaraz po wydaniu, zanim ktoś pobierze tę wersję.
