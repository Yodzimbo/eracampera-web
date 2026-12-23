# Środowisko agenta

Wnioski o worktree, środowisku QA (`.ai/scripts/test-env-*.sh`) i krokach CI. Przeniesione z `.ai/lessons.md` przy rotacji 2026-12-23 (#132); najnowsze na górze.

- 2026-12-23: zrzut panelu w środowisku QA stoi na konfiguracji kodu z aplikacji, bo konto z seedera go nie ma (README). W bazie QA nadaj kontu sekret z `UserFactory::staff()` i licz kod jak `PanelLoginTest`; sekretu ani kodu QR nie pokazuj na zrzucie.
- 2026-12-23: sprzątanie Playwrighta w innym katalogu (nowsza wersja w worktree przebiegu zależności) usunęło ze wspólnego `~/.cache/ms-playwright` przeglądarkę, której używa wersja z `main`, i `composer test:browser` dał 301 × `PlaywrightOutdatedException` (#101). Przy tym wyjątku uruchom `npx playwright install chromium` z katalogu, w którym testujesz; to nie błąd testów.
- 2026-12-23: bez `node_modules` w `repo/` Pest Browser zgłasza „Playwright is not installed” (#141), choć przeglądarki są w `~/.cache/ms-playwright`. Pomaga `npm ci` (wersje z lockfile'a), nie `npx playwright install`.
- 2026-12-21: przy dowodzie RED w osobnym worktree dowiązanie `vendor/` z innego worktree ładuje klasy aplikacji z tamtego katalogu (autoloader Composera liczy ścieżki od rzeczywistego położenia `vendor/`), więc RED przeszedłby na kodzie z poprawką. W worktree RED zrób własne `composer install` i sprawdź `ReflectionClass::getFileName()`.
- 2026-12-20: `test-env-up.sh` i `test-env-down.sh` w każdym worktree używają tej samej nazwy kontenera, więc start albo stop w worktree usuwa bazę środowiska QA z innego katalogu. Przed startem sprawdź `docker ps` i `pgrep -af server.php`; gdy działa cudze środowisko, sprawdzaj na kopii skryptów z inną nazwą kontenera.
- 2026-12-19: skrypt środowiska testowego zostawiał serwery PHP po restarcie (PID czytany ze spacją, workery bez zatrzymania). Po zmianie skryptu start/stop sprawdzaj `pgrep -af server.php`.
- 2026-12-16: test strony ze zdjęciami przechodził lokalnie, a padał w CI, bo nie było tam `public/storage`. Nowy krok w `composer setup` dopisz też do `.github/actions/setup/action.yml`.
