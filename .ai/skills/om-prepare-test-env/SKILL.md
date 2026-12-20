> **Repo-local override.** Extends the installed `om-prepare-test-env` with what this repository's environment needs. Everything not listed here stays as in the installed skill.

## Jak działa środowisko testowe EraCampery

- Start: `sh .ai/scripts/test-env-up.sh` (`--force` restart, `--force-rebuild` z przebudową). Stop: `sh .ai/scripts/test-env-down.sh`.
- Baza: osobny kontener `eracampera-web-qa-postgres` (`postgres:17-alpine`, dane w tmpfs) na wolnym porcie, `migrate:fresh --seed` przy każdym świeżym starcie. Baza z `docker-compose.yml` zostaje nietknięta.
- Aplikacja: wbudowany serwer PHP z `server.php` Laravela, uruchamiany **z katalogu `public/`**, bo `server.php` szuka `index.php` w bieżącym katalogu (start z katalogu repo dawał 500).
- Bufor buildu: `npm run build` powtarza się tylko po zmianie plików z `BUILD_INPUTS`. Tailwind 4 czyta klasy z widoków Blade i klas PHP (Filament), więc lista obejmuje `resources/views`, `app` i `docs/design/tokens.css` (import w `app.css`), obok `resources/css`, `resources/js` i plików zależności (#70). Nowy katalog z klasami Tailwinda albo nowy `@import` w `app.css` dopisz do `BUILD_INPUTS`.
- Zmienne środowiska podaje skrypt (`APP_ENV=local`, `DB_*`, `QUEUE_CONNECTION=database`, `MAIL_MAILER=log`); działa to tylko bez `bootstrap/cache/config.php`, więc skrypt zatrzymuje się, gdy konfiguracja jest w cache.
- Kolejka nie ma workera: zapytania z formularza zostają w bazie i nie idą do Vanyard. Maile trafiają do `storage/logs`.
- Logowanie do panelu: `/admin/login`, konto `obsluga@example.com`, hasło w zmiennej `TEST_STAFF_PASSWORD` z pliku poświadczeń wskazanego w deskryptorze (wartość demo z fabryki; agent jej nie czyta ani nie powtarza).
