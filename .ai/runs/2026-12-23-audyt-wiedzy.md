# Audyt wiedzy w repozytorium (faza 25, krok 25.2)

Status: done

Cele: pełny audyt wiedzy według promptu kursu „Inwentaryzacja wiedzy”. Ustalić status każdej specyfikacji i sprzeczności między dokumentami oraz między dokumentem a kodem. Niczego nie poprawiać; jedyny wynik to `.ai/maintenance/2026-12-23-audit.md`.

- 2026-12-23: czterech subagentów (tylko odczyt): specyfikacje w dwóch częściach, reguły i skille, dokumentacja i wnioski. Agent prowadzący scalił wyniki, usunął powtórzenia i sprawdził wyrywkowo dowody. Wynik: 16 specyfikacji wdrożonych w całości (1 poza `implemented/`), 0 częściowo, 0 niewdrożonych, 0 porzuconych; 47 sprzeczności. Pułapka: `.ai/lessons.md` ma 23 121 B przy limicie CI 24 000 B. Przykładowej konfiguracji środowiska nie czytano (hook). Zostało: przegląd raportu przez właściciela, PR, decyzje w krokach 25.3 i 25.7.
- 2026-12-23 (przegląd PR 124, major): przy S43 raport wskazywał nieistniejące linie `resources/views/AGENTS.md:25` i `:126` (plik ma 17 linii). Poprawione na `:15` i właściwe źródła standardu (`engineering-standards.md:126`, `CODE_REVIEW.md:38`, `kryteria-ekranow.md:26`). Pozostałe 30 sprawdzonych wyrywkowo dowodów się zgadza. Zostało: CI, zgoda na scalenie.
- 2026-12-23 (w PR kroku 25.3): PR 124 scalony 2026-12-23 (`1679c35`). S1 (specyfikacja akcji wydawniczej poza `implemented/`) i S30 (dzienniki `in-progress` po scaleniu) poprawione w PR kroku 25.3; pozostałe sprzeczności czekają na krok 25.7. Zadanie zamknięte.
