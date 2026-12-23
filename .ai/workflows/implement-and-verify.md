# Workflow: implementacja z checkiem, którego wynik wraca do agenta

Faza 13 (krok 13.6), bez Cezara (D161). Odpowiednik szablonu `implement-and-verify` z kursu, złożony z istniejących skilli. Limit prób to N = 2 z modelu pracy właściciela.

| Krok | Kto | Polecenie | Przy porażce |
|---|---|---|---|
| 1. Implementacja | agent, osobna sesja, tryb auto, własny worktree | `/om-auto-fix-issue <nr>` (błąd, utrzymanie) albo `/om-auto-implement-spec <spec>` (funkcja) | — |
| 2. Check lokalny | ten sam agent | `validation.commands` z `.ai/agentic.config.json` (build, lint, tokeny, pokrycie 100%, testy mutacyjne) | agent poprawia i powtarza przed otwarciem PR |
| 3. Check w CI | GitHub Actions | 7 wymaganych sprawdzeń na PR (`BACKWARD_COMPATIBILITY.md`, „Nazwy w CI”) | krok 4 |
| 4. Powrót do agenta | agent | `/om-auto-fix-pr <pr> --ci-only --max-iterations 2` | po 2 nieudanych próbach PR dostaje `blocked` i czeka na właściciela w bloku przeglądu |
| 5. Review | Codex, nowa sesja | `codex --approve-for-me -c sandbox_workspace_write.network_access=true`, potem `$om-auto-review-pr <pr>` | uwagi wracają do kroku 4 bez `--ci-only` |
| 6. Merge | właściciel | decyzja w bloku przeglądu; `needs-qa` tylko po odbiorze z `QA head:` | — |

Zasady:

- Naraz najwyżej 2 strumienie autonomiczne i 1 interaktywny (limit WIP).
- Zadania z ćwiartki `sekwencyjnie` (np. #70 i #71 w tym samym skrypcie) idą po kolei, nigdy obok siebie.
- Check nigdy nie jest osłabiany. Agent nie wyłącza testu ani sprawdzenia, żeby przeszło.
- Pytania agentów i odbiory czekają do bloku przeglądu kolejki.
