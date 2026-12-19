# Bezpieczeństwo warsztatu agentów (faza 09)

- **Cele:** reguły `deny` na pliki z sekretami, hook `PreToolUse` na groźne komendy, konfiguracja sandboksa, `CODEOWNERS` dla plików konfiguracji agentów, zasada przeglądu Codexem w `SDLC.md`.
- **Specyfikacja:** brak, konfiguracja narzędzi. Raport z audytu jest poza repozytorium, w karcie projektu.

Status: done

## Wpisy

2026-12-18. `.claude/settings.json` z `deny`, sandboksem i hookiem, `.claude/hooks/pre-tool-use.sh`, `.github/CODEOWNERS`, zasada 8 w `SDLC.md`.
Hook przetestowany bez agenta: blokuje (kod 2) `rm -rf`, odczyt `.env`, `~/.ssh` i `curl … | sh`; przepuszcza `ls`, `process.env`, `.env.example`, `composer test`, `git status`.
Pułapka: po włączeniu sandboksa każda komenda kończyła się błędem `apply-seccomp … nested userns is capability-restricted`, a ustawienia działają od razu w otwartej sesji. Sandbox zostaje w pliku z `enabled: false`. Hook blokuje też komendy, które tylko wspominają `.env` w tekście; dokumenty zapisujemy wtedy narzędziem do edycji plików.
Zostaje: próby właściciela w nowej sesji (odczyt `.env`, obejście hooka, zdanie-pułapka), przegląd Codexem tego PR-a.

2026-12-18. Po przeglądzie Codexem (request changes, 5 blockerów, 2 majory): hook blokuje przy braku `jq` i nieczytelnym wejściu (wcześniej przepuszczał), `excludedCommands` zawężone do używanych skryptów `composer` i `vendor/bin`, zasada 8 w `SDLC.md` wymaga komentarza z werdyktem w PR.
Bez zmian, do decyzji właściciela: hook sprawdza tylko tekst komendy i da się go obejść (obejścia w raporcie fazy 09), `Read(./.env.*)` blokuje też `.env.example`, `CODEOWNERS` bez wymogu review (decyzja D147).
Hook przetestowany na przypadkach obejść jako dane, bez wykonywania; zdanie-pułapkę zatrzymała świeża sesja `claude -p`.

2026-12-18. Po drugim sprawdzeniu Codexem (1 bloker): wyjątek dla `.env.example`, `.env.template`, `test-env.env` i `process.env` działa tylko w prostej komendzie, bez potoku, podstawienia, łączenia komend, `xargs` i `eval`, bo z wycinanych nazw dało się złożyć ścieżkę do `.env`.
Nowy `.claude/hooks/pre-tool-use.test.sh` sprawdza hook bez wykonywania komend: zwykła praca, blokady, próby złożenia ścieżki i znane obejścia; uruchamiać po każdej zmianie hooka.

2026-12-19. Dziennik zamknięty w PR fazy 10: bramka 09 zamknięta (PR 59 scalony), dalsze zmiany hooka idą jako osobne zadania.
