# Nagłówek, menu na telefonie i stopka

- **Cele:** każda strona, także 404, ma wspólny nagłówek z menu i stopkę; widać tylko pozycje, które dokądś prowadzą (zgłoszenie #14, kryteria s17-1, s17-2 i s17-4 częściowo, s17-3 i s17-5 w całości).
- **Specyfikacja:** brak, jeden obszar (wspólny układ) bez zmian w bazie i integracjach; zakres i decyzje są w zgłoszeniu

Status: in-progress

## Plan

- **Zakres:** lista pozycji w jednej klasie, `<x-site-header>`, `<x-site-footer>`, link „Przejdź do treści”, mały skrypt menu, odstęp dla linków do sekcji, wysokość strony 404, teksty w `lang/pl/navigation.php`.
- **Poza zakresem:** strony z menu, przycisk „Sprawdź wolny termin”, telefon, adres, dane rejestrowe, dokumenty prawne, Instagram i Facebook.
- **Ryzyka:** zmiana widoczna na każdej stronie. Strona 404 nie ma trasy ani kontrolera, więc nagłówek i stopka biorą wszystko same. Pozycja pojawia się po nazwie trasy, więc nowa strona musi użyć nazwy z listy.

## Progress

> Convention: `- [ ]` pending, `- [x]` done. Append ` — <commit sha>` when a step lands. Do not rename step titles.

### Phase 1: Nagłówek, menu i stopka

- [ ] 1.1 Lista pozycji, komponenty, układ, skrypt menu i testy funkcji
- [ ] 1.2 Testy w przeglądarce i oględziny przy 320, 360, 390 i 1440 px

## Wpisy

2026-12-16. Plan zadania. Specyfikacji nie piszemy, tak jak przy #7 i #12: `AGENTS.md` wymaga jej przy zmianie kilku obszarów, bazy albo integracji.
