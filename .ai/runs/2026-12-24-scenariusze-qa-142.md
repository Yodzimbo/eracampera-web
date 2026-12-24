# Scenariusze QA dla testów przeglądarki zmienionych po override'ie (#142)

Status: done

Cele: scenariusze w `.ai/qa/` i komentarze `// Scenariusz:` dla 5 testów z #142 (`AccessibilityTest` ×2, `CampersPanelTest` „duże zdjęcie z telefonu”, `HomeTest` sekcja Instagram, `LegalDocumentTest` „PDF umowy”). Zamknięcie dziennika #141.

Specyfikacja: brak (dokumentacja testów, bez zmiany kodu).

- 2026-12-24: decyzja właściciela: `AccessibilityTest` dostaje dwa scenariusze, po jednym na test, w nowym obszarze `dostepnosc`. Nowe pliki: `dostepnosc-001`, `dostepnosc-002`, `panel-005`, `panel-006`, `strona-glowna-001` (nowy obszar). Źródła: kryteria s00-1, s00-4, s00-5, s01-9, s01-10, s03-5, s14-4, s17-2, specyfikacje kamperów w panelu, dokumentów prawnych i Instagrama; dla axe bramka 06 karty (D127) i zapis w `resources/views/AGENTS.md`. Odesłania do pokrewnych testów funkcjonalnych sprawdzone w kodzie. Wszystkie 5 testów (9 przypadków z danymi) zielone lokalnie. Dziennik #141 zamknięty. Zostało: bramka, PR, przegląd.
- 2026-12-24 (po przeglądzie Codexa): REQUEST CHANGES, 1 major i 1 minor, oba przyjęte. `dostepnosc-001` opisuje teraz przejście po stronach w jednej karcie (`navigate()`) i pomiar `document.getAnimations()`, z przypadkiem o braku osobnych sesji. `dostepnosc-002` nie obiecuje błędów pod polami, tylko podsumowanie i axe, z odesłaniem do testów s03-4. Zostało: bramka, ponowny przegląd, PR.
- 2026-12-24: PR 144 scalony `29eac21` (squash, wyjątek administratora, D231), #142 zamknięte. Zadanie zakończone; zamknięcie dziennika w PR #98.
