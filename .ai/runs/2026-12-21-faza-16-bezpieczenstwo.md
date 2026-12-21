# Faza 16: bezpieczeństwo produktu

Status: done
Zgłoszenia: #89 (T-03, osobny PR), #90, #91, #92

## Cele

- Skill `threat-model` (pat-lewczuk/skills, commit `14d3864`, przeczytany przed instalacją).
- Testy granic dostępu Z1 (T-01) i Z3 (T-04) z kontrolą pozytywną i stanem danych po próbie.
- Zasada o trzech sprawdzeniach w instrukcjach agenta, zasady prób w `docs/security/`, wpisy z DAST w `docs/publikacja.md`.
- Model zagrożeń i raporty skanów są w karcie projektu, nie w tym publicznym repo (decyzja właściciela D167).

## Dziennik

- 2026-12-21: instalacja skilla `threat-model` (`npx skills add pat-lewczuk/skills --skill threat-model`); plik identyczny z przeczytaną kopią. Zostało: testy Z1/Z3, zasady, dokumenty, PR.
- 2026-12-21: testy granic Z1 (`tests/Feature/Filament/StaffBoundaryTest.php`: odczyt zapytań i projektu dokumentu, „Wyślij ponownie” z migawki strony obsługi wysłanej przez trasę Livewire, profil z `is_staff`) i Z3 (`tests/Feature/Livewire/InquiryTokenBoundaryTest.php`: numer A w sesji B po potwierdzeniu). Każdy z kontrolą pozytywną w tym samym teście i stanem danych po próbie. Obie granice trzymają. Mutacje Z1: `canAccessPanel` = true łapie tylko test profilu, bo zapytania chronią też polityki; oba zabezpieczenia wyłączone łapią wszystkie trzy. Pułapka: `memo.name` w migawce komponentu Filamenta to nazwa klasy, nie nazwa z myślnikami.
- Zasada o trzech sprawdzeniach w `AGENTS.md` i `tests/AGENTS.md`, `docs/security/zasady-prob.md` z wierszem w routerze, dwa punkty z DAST w `docs/publikacja.md` § 2. Model i raporty skanów zostają w karcie. Zostało: PR, domknięcie dziennika.
- 2026-12-21: agent prowadzący sprawdził, że test Z3 łapie błąd (chwilowa mutacja `Inquiry::isClosedFor()` → 2 failed, po cofnięciu 2 passed; nic nie zostało w kodzie). Dziennik zamknięty; zostaje review Codexem i scalenie za zgodą właściciela. Model zagrożeń i karty dowodu są w karcie projektu (D167).
- 2026-12-21: poprawki po przeglądzie Codexem (`om-code-review`): w teście profilu Z1 stan obu kont sprawdzany zaraz po odrzuconym żądaniu z migawką; typ parametru `inquiryFormWith` obejmuje `consent`; w `docs/publikacja.md` sposób sprawdzenia nagłówków plików statycznych. Odrzucona uwaga o zasadzie 8: ten PR jest właśnie drogą, którą zasada wymaga (instalacja skilla instalatorem jak w fazie 10).
