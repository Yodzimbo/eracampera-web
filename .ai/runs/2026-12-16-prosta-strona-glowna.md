# Prosta strona główna

- **Cele:** pod `/` jest krótka strona EraCampery (tytuł, wstęp, ceny sezonów, przejście do cennika) zamiast strony startowej Laravela (zgłoszenie #12).
- **Specyfikacja:** brak, jeden widok bez zmian w bazie; zakres i decyzje są w zgłoszeniu

Status: in-progress

## Plan

- **Zakres:** trasa `home`, kontroler, widok `pages.home`, teksty `lang/pl/home.php`, opis dla wyszukiwarki w `<x-layout>`, klasy `kicker` i `btn` z prototypu.
- **Poza zakresem:** zdjęcia, karta zapytania, kampery, nagłówek, stopka, edycja tekstów w panelu (#11).
- **Ryzyka:** opis w `<x-layout>` musi być opcjonalny, żeby cennik i strona 404 działały bez zmian.

## Progress

> Convention: `- [ ]` pending, `- [x]` done. Append ` — <commit sha>` when a step lands. Do not rename step titles.

### Phase 1: Strona

- [ ] 1.1 Kontroler, trasa, widok, teksty i testy strony głównej
- [ ] 1.2 Testy w przeglądarce i oględziny przy 320, 360, 390 i 1440 px

## Wpisy

2026-12-16. Plan zadania. Specyfikacji nie piszemy, bo `AGENTS.md` nie wymaga jej przy jednym widoku bez zmian w bazie.
