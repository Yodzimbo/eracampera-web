# Faza 17: review i odbiór

Status: in-progress
Zgłoszenie: brak (faza procesu, decyzje właściciela w karcie projektu, D170)

## Cele

- Skille `open-mercato/skills` z `b889984` do `c8bc540` (przejrzany diff), deskryptory i `SDLC.md` według `UPGRADE_NOTES.md`.
- Review po numerze (`om-auto-review-pr`) na PR-ach tej fazy.
- Nowa bramka wymagana przed merdżem: job „Testy mutacyjne” (osobny PR).

## Dziennik

- 2026-12-21: aktualizacja skilli (`DISABLE_TELEMETRY=1 npx skills@1.11.0 add open-mercato/skills@c8bc540… --skill '*' -a claude-code codex -y`): 26 zmienionych i 2 nowe pliki w `.agents/skills/`, zgodne z diffem upstream, `skills-lock.json`. Deskryptory `.ai/trackers/github.md` i `.ai/browsers/agent-browser.md` są identyczne z szablonami, szablony się nie zmieniły, więc nic do synchronizacji. Wiersz „Spec” w cyklu życia `SDLC.md` (notatka 2026-12-15); punkt „A human verdict answers the request” już jest. Zamknięty dziennik fazy 13. Zostało: review, przegląd Codexem (zasada 8), scalenie.
