# Odświeżenie bloku Boost w AGENTS.md po laravel/boost 2.11.2

Status: done

Cele: po PR 123 (laravel/boost 2.11.2, Laravel 13.49.0) wygenerować blok „Zasady Laravel Boost” w `AGENTS.md` poleceniem `php artisan boost:update --ignore-skills --no-discover` (zasada w `AGENTS.md`: bloku nie edytujemy ręcznie). Uwaga z przeglądu PR 123.

- 2026-12-23: polecenie uruchomione na świeżym `main` (`24fb1ce`) z `APP_ENV=local` (bez tego Boost nie rejestruje komend, bo w worktree nie ma pliku środowiska). Zmiana tylko w bloku Boost: doszła sekcja `laravel/v13` (struktura Laravel 11+, migracje zmieniające kolumnę, limit eager loadingu, `casts()`), zniknęła sekcja `tests` („Test Enforcement”), bo nowy Boost jej nie generuje. Nasze zasady testów zostają w `tests/AGENTS.md` i „Sprawdzaniu zmian”. `agents-check.sh` bez błędów. Zostało: przegląd Codexem (zasada 8, `AGENTS.md`), CI, zgoda na scalenie.
- 2026-12-23: sekcja `tests` zniknęła przez środowisko, nie przez nowy Boost: Boost włącza ją tylko, gdy `artisan test --list-tests` wypisze testy, a w worktree bez Playwrighta lista pada. `'enforce_tests' => true` w `config/boost.php`, żeby blok nie zależał od środowiska; po ponownym `boost:update` względem `main` doszła tylko sekcja `laravel/v13`. Pułapka na wnioski: generator Boosta uruchamiać z działającą listą testów albo z przypiętym `enforce_tests`. Zostało: przegląd Codexem, CI, zgoda na scalenie.
- 2026-12-23 (w PR z `.ai/workflows/` w `CODEOWNERS`): PR 129 scalony 2026-12-23 (`7fa1dd3`); blocker Codexa (bramka nieuruchomiona w trybie tylko do odczytu) właściciel uznał za środowiskowy, rozstrzygnięty przez CI 7/7. Zadanie zamknięte.
