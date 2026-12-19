# Context engineering: router w AGENTS.md i check w CI (faza 10)

- **Cele:** krótszy `AGENTS.md` z tabelą tras, szczegóły widoków i testów przy modułach, check długości i tras w CI, wyłączenie martwych wytycznych Boost, skille `task-router` i `eliminate-no-op`.
- **Specyfikacja:** brak, instrukcje i konfiguracja narzędzi. Pomiar AS/IS i TO BE oraz raport no-op są w karcie projektu, poza repozytorium.

Status: done

## Wpisy

2026-12-19. Nowy `AGENTS.md` (tabela „Zadanie → co przeczytać”, 66 linii naszej części), `resources/views/AGENTS.md` i `tests/AGENTS.md` z `CLAUDE.md` obok, `config/boost.php` (bez `.ai/rules` i `deployments`), `.github/scripts/agents-check.sh` i job „Instrukcje agentów”, skille `task-router` i `eliminate-no-op` (`pat-lewczuk/skills` `14d3864`).
Pułapka: `boost:update` bez `--ignore-skills --no-discover` dopisuje do `boost.json` sześć skilli Boost (w tym `deploying-to-cloud`) i sekcję „Skills Activation”; polecenie z flagami jest w `AGENTS.md`.
Progi checku (do zatwierdzenia przez właściciela): nasza część głównego pliku 120/150 linii, cały plik 24 000/32 768 B, pliki przy modułach 100/120 linii, `.ai/lessons.md` 16 000/24 000 B.
Zostało: wymagany check „Instrukcje agentów” w ochronie `main` (właściciel), konektory claude.ai w `/mcp`, `--compact` w skryptach testów i przegląd skilli `om-*` w przyszłym tygodniu.

2026-12-19. Właściciel zatwierdził router, progi checku i brak nowego hooka; „Instrukcje agentów” dopisane do wymaganych sprawdzeń `main`. Sześć skilli Boost doinstalowanych przez `boost:update` usuwa właściciel (hook blokuje agentowi `rm -r`); nie weszły do repozytorium.
Zostało na przyszły tydzień: `--compact` w skryptach testów i przegląd skilli `om-*` (pomiar w karcie projektu).
