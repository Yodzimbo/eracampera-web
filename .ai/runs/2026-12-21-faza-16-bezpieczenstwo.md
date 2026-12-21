# Faza 16: bezpieczeństwo produktu

Status: in-progress
Zgłoszenia: #89 (T-03, osobny PR), #90, #91, #92

## Cele

- Skill `threat-model` (pat-lewczuk/skills, commit `14d3864`, przeczytany przed instalacją).
- Testy granic dostępu Z1 (T-01) i Z3 (T-04) z kontrolą pozytywną i stanem danych po próbie.
- Zasada o trzech sprawdzeniach w instrukcjach agenta, zasady prób w `docs/security/`, wpisy z DAST w `docs/publikacja.md`.
- Model zagrożeń i raporty skanów są w karcie projektu, nie w tym publicznym repo (decyzja właściciela D167).

## Dziennik

- 2026-12-21: instalacja skilla `threat-model` (`npx skills add pat-lewczuk/skills --skill threat-model`); plik identyczny z przeczytaną kopią. Zostało: testy Z1/Z3, zasady, dokumenty, PR.
