# Skrypt QA: bufor buildu obejmuje widoki i klasy PHP (#70)

- **Cele:** `.ai/scripts/test-env-up.sh` przebudowuje style po zmianie klas Tailwinda w widokach Blade i klasach PHP; ciepły start bez zmian dalej nie przebudowuje.
- **Specyfikacja:** brak, poprawka jednego miejsca (zgłoszenie #70).

Status: done

## Wpisy

2026-12-20. `BUILD_INPUTS` obejmuje teraz `resources/views`, `app` i `docs/design/tokens.css` (import w `app.css`). Linia `# history:` w skrypcie, opis bufora w `.ai/skills/om-prepare-test-env/SKILL.md`, dwa wnioski w `.ai/lessons.md`.
Przed poprawką: nowa klasa `tracking-[0.37em]` w `pricing.blade.php` dała świeży start bez przebudowy i klasy nie było w CSS. Po poprawce: cold 12 s z budowaniem, warm 0–1 s (`REUSED=1`), restart `--force` bez zmian bez przebudowy, klasa w widoku i `touch app/…` wymuszają przebudowę, klasa trafia do CSS.
Pułapka: skrypty mają stałą nazwę kontenera `eracampera-web-qa-postgres`, a w głównym katalogu działało cudze środowisko QA. Sprawdzałem na kopiach skryptów z inną nazwą kontenera (usunięte po próbie), żeby go nie zatrzymać. Zostaje #71 (komunikat `curl` przy pierwszym starcie).

2026-12-20. Po przeglądzie (`om-auto-review-pr`): test regresji `tests/Unit/TestEnvBuildInputsTest.php`, bo `tests/AGENTS.md` wymaga testu do naprawionego błędu. Sprawdza, że `BUILD_INPUTS` obejmuje `resources/views`, `app`, `resources/css`, `resources/js` i każdy plik z `@import` w `app.css`. Na skrypcie z `main` oba testy padają, z poprawką przechodzą.
Bramka: `composer lint` i `composer coverage` (711 testów, 100%) przeszły.
