# Faza 13: równoległość i automatyzacje

Status: in-progress
Zgłoszenie: brak (faza procesu, decyzje właściciela w karcie projektu)

## Cele

- Automatyzacja utrzymaniowa: nocny przebieg testów w przeglądarce (3 razy) na main.
- Workflow z checkiem, którego wynik wraca do agenta, bez Cezara.

## Dziennik

- 2026-12-20: `.github/workflows/nightly.yml` (harmonogram 02:00 UTC i ręczne uruchomienie, macierz 3 przebiegów, zrzuty przy porażce), `.ai/workflows/implement-and-verify.md` (łańcuch skilli z limitem N = 2), wpis w `BACKWARD_COMPATIBILITY.md` (workflow nie jest wymaganym sprawdzeniem), wiersz routera w `AGENTS.md`. Decyzja: bez Cezara, Claude Code z worktree w skillach `om-auto-*`. Pułapka: harmonogram działa tylko z gałęzi domyślnej, więc sprawdzenie dopiero po scaleniu (ręczne uruchomienie). Zostało: PR, scalenie, ręczne uruchomienie i odbiór wyniku.
