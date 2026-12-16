# Prosta strona główna

- **Cele:** pod `/` jest krótka strona EraCampery (tytuł, wstęp, ceny sezonów, przejście do cennika) zamiast strony startowej Laravela (zgłoszenie #12).
- **Specyfikacja:** brak, jeden widok bez zmian w bazie; zakres i decyzje są w zgłoszeniu

Status: done

## Plan

- **Zakres:** trasa `home`, kontroler, widok `pages.home`, teksty `lang/pl/home.php`, opis dla wyszukiwarki w `<x-layout>`, klasy `kicker` i `btn` z prototypu.
- **Poza zakresem:** zdjęcia, karta zapytania, kampery, nagłówek, stopka, edycja tekstów w panelu (#11).
- **Ryzyka:** opis w `<x-layout>` musi być opcjonalny, żeby cennik i strona 404 działały bez zmian.

## Progress

PR: #13

> Convention: `- [ ]` pending, `- [x]` done. Append ` — <commit sha>` when a step lands. Do not rename step titles.

### Phase 1: Strona

- [x] 1.1 Kontroler, trasa, widok, teksty i testy strony głównej — de3b61b
- [x] 1.2 Testy w przeglądarce i oględziny przy 320, 360, 390 i 1440 px — de3b61b

## Wpisy

2026-12-16. Plan zadania. Specyfikacji nie piszemy, bo `AGENTS.md` nie wymaga jej przy jednym widoku bez zmian w bazie.

2026-12-16. Strona główna: `HomeController`, `resources/views/pages/home.blade.php`, teksty w `lang/pl/home.php`; `welcome.blade.php` usunięty. `<x-layout>` ma opcjonalny opis dla wyszukiwarki, a klasy `btn`, `btn-dark`, `btn-lg` i `kicker` są przeniesione z prototypu.
Wstęp jest do lewej, a nie na środku jak w prototypie: bez zdjęcia stoi zaraz pod tytułem, który też jest do lewej. Przejście do cennika to ciemny przycisk (§ 6), a bez sezonów go nie ma, bo cennik też byłby pusty.
Sprawdzone przy 320, 360, 390 i 1440 px. Zostaje przegląd kodu i odbiór wyglądu przez właściciela.

2026-12-16. Właściciel odebrał wygląd (PR #13). Poprawki po przeglądzie: wyjątki „wstęp do lewej” i „Zobacz cennik” dopisane do `docs/design/zasady-strony.md`, a test opcjonalnego opisu sprawdza sam układ, nie cennik.
Wygląd i działanie strony bez zmian. Pełna wersja strony głównej: #11.
