# Środowisko testowe dla QA i runów autonomicznych (faza 11, krok 11.3)

- **Cele:** skrypty `om-prepare-test-env` (`.ai/scripts/test-env-up.sh`, `test-env-down.sh`), deskryptor `.ai/qa/test-env.json` dla `om-auto-qa-pr`, dostawca przeglądarki `agent-browser`.
- **Specyfikacja:** brak, narzędzia testowe.

Status: done

## Wpisy

2026-12-19. Skrypty środowiska: jednorazowy PostgreSQL 17 w kontenerze (tmpfs, wolny port), `migrate:fresh --seed`, serwer PHP z `public/`, kolejka bez workera (nic nie idzie do Vanyard). Nakładka `.ai/skills/om-prepare-test-env/SKILL.md`.
Pułapka: `server.php` Laravela szuka `index.php` w bieżącym katalogu; start z katalogu repo dawał 500. Konfiguracja z cache (`bootstrap/cache/config.php`) zignorowałaby zmienne skryptu, więc skrypt wtedy się zatrzymuje.
Sprawdzone: start z budowaniem ok. 65 s, bez budowania 3 s, ponowne użycie 0 s (ten sam `runId`), zmiana w `app/` wymusza świeży start, zmiana CSS przebudowę (10 s). `agent-browser` 0.41.2: `doctor` przechodzi.

2026-12-19. Naprawa: `json_get` zostawiał spację po PID, więc `test-env-down.sh` nie zatrzymywał serwera, a każdy restart zostawiał poprzedni serwer z czterema workerami. PID bez spacji, zatrzymanie także workerów (`pkill -P`). Sprawdzone: start, ponowne użycie, zatrzymanie bez pozostałych procesów i kontenera.
