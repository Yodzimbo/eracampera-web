# Bezpieczeństwo warsztatu agentów (faza 09)

- **Cele:** reguły `deny` na pliki z sekretami, hook `PreToolUse` na groźne komendy, konfiguracja sandboksa, `CODEOWNERS` dla plików konfiguracji agentów, zasada przeglądu Codexem w `SDLC.md`.
- **Specyfikacja:** brak, konfiguracja narzędzi. Raport z audytu jest poza repozytorium, w karcie projektu.

Status: in-progress

## Wpisy

2026-12-18. `.claude/settings.json` z `deny`, sandboksem i hookiem, `.claude/hooks/pre-tool-use.sh`, `.github/CODEOWNERS`, zasada 8 w `SDLC.md`.
Hook przetestowany bez agenta: blokuje (kod 2) `rm -rf`, odczyt `.env`, `~/.ssh` i `curl … | sh`; przepuszcza `ls`, `process.env`, `.env.example`, `composer test`, `git status`.
Pułapka: po włączeniu sandboksa każda komenda kończyła się błędem `apply-seccomp … nested userns is capability-restricted`, a ustawienia działają od razu w otwartej sesji. Sandbox zostaje w pliku z `enabled: false`. Hook blokuje też komendy, które tylko wspominają `.env` w tekście; dokumenty zapisujemy wtedy narzędziem do edycji plików.
Zostaje: próby właściciela w nowej sesji (odczyt `.env`, obejście hooka, zdanie-pułapka), przegląd Codexem tego PR-a.
