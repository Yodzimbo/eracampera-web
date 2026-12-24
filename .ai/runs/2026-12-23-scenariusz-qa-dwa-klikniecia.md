# Scenariusz QA dla testu „dwa szybkie kliknięcia” (#141)

Status: done

Cele: scenariusz w `.ai/qa/zapytanie/` dla testu „s03-11, s05-4, s05-6: dwa szybkie kliknięcia…” z `tests/Browser/InquiryTest.php` według override'u `om-integration-tests`, komentarz ze ścieżką nad testem. Przegląd innych testów w `tests/Browser/` zmienionych po override'ie (PR 69, `d1a0808`) bez scenariusza; braki wypisane w #141, bez dopisywania scenariuszy.

Specyfikacja: brak (poprawka jednego miejsca).

- 2026-12-23: scenariusz `zapytanie-006-dwa-klikniecia-jedno-zapytanie.md` z kryteriów s03-11, s05-4, s05-6 i specyfikacji strony zapytania; test uruchomiony lokalnie, zielony (7 asercji). Dwie warstwy ochrony sprawdzone w kodzie: `send()` wraca, gdy `sending`, a serwer bierze numer zgłoszenia z `token`. Test nie sprawdza napisu „Wysyłamy…” (zapisane w przypadkach brzegowych). Przegląd `git diff -U0 d1a0808..HEAD -- tests/Browser`: bez scenariusza zostały zmienione testy w `AccessibilityTest` (2), `CampersPanelTest` („duże zdjęcie z telefonu”), `HomeTest` (sekcja Instagram), `LegalDocumentTest` („PDF umowy”). Pułapka: w środowisku nie było `node_modules`, Pest Browser zgłasza wtedy „Playwright is not installed”; pomaga `npm ci`. Zostało: PR, przegląd, wpis braków w #141.
- 2026-12-24: braki z przeglądu w zgłoszeniu #142 (5 testów w 4 plikach), lista też w komentarzu w #141. Zostało: przegląd PR, scalenie za zgodą właściciela.
- 2026-12-24 (po przeglądzie Codexa): REQUEST CHANGES z blockerem środowiskowym (read-only, bramka nieuruchomiona) i minorem: kroki 2 i 5 doprecyzowane (test klika skryptem, cofa `back()`). Pełna bramka lokalnie: `composer coverage` 850 testów, 100,0%; `composer test:browser` 301 testów; `composer test:mutate` 9 mutantów, 100%; `agents-check` 0 błędów; CI 7/7. Zostało: ponowny przegląd, scalenie za zgodą.
- 2026-12-24: PR 143 scalony `08673be` (squash, wyjątek administratora, D229), #141 zamknięte. Zadanie zakończone; zamknięcie dziennika w PR #142.
