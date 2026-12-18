# Skille i proces pracy agentów

- **Cele:** skille `om-*` w projekcie, konfiguracja procesu, dokumenty `SDLC.md`, `CODE_REVIEW.md`, `BACKWARD_COMPATIBILITY.md`, jedno dopasowanie skilla, próba na małym zadaniu.
- **Specyfikacja:** brak, konfiguracja narzędzi

Status: done

## Wpisy

2026-12-16. 77 skilli z `open-mercato/skills`, commit `b889984`, dla Claude Code i Codexa. Pliki porównane z wersją przejrzaną przed instalacją: identyczne. Licencja autorów (MIT) w `.agents/LICENSE-open-mercato-skills`.
Decyzje: wersja przypięta do commita zamiast najnowszej; agent nie scala PR-ów.
Pułapka: Tailwind czytał skille jako źródło klas, katalogi są wykluczone w `resources/css/app.css`.
Zostało: karta odpowiedzi i `om-setup-agent-pipeline`.

2026-12-16. Konfiguracja `.ai/agentic.config.json`, opisy GitHuba i agent-browser, `SDLC.md`, `CODE_REVIEW.md`, `BACKWARD_COMPATIBILITY.md`, 33 nowe etykiety na GitHubie.
Decyzje właściciela: agent tylko przygotowuje PR (`prepare-to-merge`), odbiór zmian widocznych na stronie włączony, testy w przeglądarce zostają w Pest, a agent-browser służy do oglądania strony. Automatyczny odbiór przez agenta („self-QA”) wyłączony zapisem w `SDLC.md`, bo `qa-approved` nadaje tylko właściciel.
Zostało: dopasowanie jednego skilla i próba na małym zadaniu.

2026-12-16. Dopasowanie skilla `om-prepare-issue`: polski szablon zgłoszenia, jedno zdanie prostym językiem na początku, numery kryteriów ekranów, zależności i pytania do właściciela oznaczone jako blokujące.
Sprawdzone: żaden skill nie odczytuje nagłówków zgłoszenia po nazwie. `om-followup-issue-from-pr` szuka tytułu `Implement:` albo ścieżki specyfikacji w treści, dlatego ścieżka jest w szablonie.
Porównanie: #6 bez dopasowania, #7 z dopasowaniem.
Zostało: realizacja zgłoszeń #6 i #7.

2026-12-18. Zadanie zamknięte przy bramce 08: próba na małym zadaniu to #6 i #7 (PR 9 i 10), cały plan #31 zrealizowany tym procesem. Status nie został zmieniony po PR 10.
Przegląd Codexem (inna rodzina modeli) ścieżki zapytania, PR 39–42: bez uwag, wszystkie sprawdzenia zielone.
