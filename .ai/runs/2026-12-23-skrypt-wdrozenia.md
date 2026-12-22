# Skrypt i opis wdrożenia

Status: done

Cele: powtarzalny proces wdrożenia wersji z taga na demo (home.pl): skrypt `.github/scripts/deploy.sh` z testami i opis `docs/wdrozenie.md` (krok 24.13 procesu). Bez specyfikacji: jeden obszar, bez zmian w aplikacji.

- 2026-12-23: `deploy.sh` (build z `git archive`, rsync z `--delete-after` i wykluczeniami, `down`/migracje/`view:clear`/`up`, `--seed`, `--dry-run`, ustawienia w `~/.config/eracampera-deploy/deploy.conf`), `tests/Unit/DeployScriptTest.php` (atrapy composer/npm/rsync/ssh), `docs/wdrozenie.md`, link z `docs/publikacja.md`. Pułapki: bez `set -E` pułapka ERR nie działa w funkcji przy `set -e`; pliki z `git archive` mają datę commita, więc Blade nie przebuduje widoków bez `view:clear`; `make:filament-user` na home.pl przekłamuje hasło (brak `stty`) i nie nadaje `is_staff`. Próba `--dry-run` na demo z `v0.1.1`: nic do skasowania, zmieniają się tylko daty plików. Zamknięty dziennik wydania 0.1.1.
