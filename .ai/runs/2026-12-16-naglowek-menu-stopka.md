# Nagłówek, menu na telefonie i stopka

- **Cele:** każda strona, także 404, ma wspólny nagłówek z menu i stopkę; widać tylko pozycje, które dokądś prowadzą (zgłoszenie #14, kryteria s17-1, s17-2 i s17-4 częściowo, s17-3 i s17-5 w całości).
- **Specyfikacja:** brak, jeden obszar (wspólny układ) bez zmian w bazie i integracjach; zakres i decyzje są w zgłoszeniu

Status: done

## Plan

- **Zakres:** lista pozycji w jednej klasie, `<x-site-header>`, `<x-site-footer>`, link „Przejdź do treści”, mały skrypt menu, odstęp dla linków do sekcji, wysokość strony 404, teksty w `lang/pl/navigation.php`.
- **Poza zakresem:** strony z menu, przycisk „Sprawdź wolny termin”, telefon, adres, dane rejestrowe, dokumenty prawne, Instagram i Facebook.
- **Ryzyka:** zmiana widoczna na każdej stronie. Strona 404 nie ma trasy ani kontrolera, więc nagłówek i stopka biorą wszystko same. Pozycja pojawia się po nazwie trasy, więc nowa strona musi użyć nazwy z listy.

## Progress

PR: #33

> Convention: `- [ ]` pending, `- [x]` done. Append ` — <commit sha>` when a step lands. Do not rename step titles.

### Phase 1: Nagłówek, menu i stopka

- [x] 1.1 Lista pozycji, komponenty, układ, skrypt menu i testy funkcji — 6818f16
- [x] 1.2 Testy w przeglądarce i oględziny przy 320, 360, 390 i 1440 px — 6818f16

## Wpisy

2026-12-16. Plan zadania. Specyfikacji nie piszemy, tak jak przy #7 i #12: `AGENTS.md` wymaga jej przy zmianie kilku obszarów, bazy albo integracji.

2026-12-16. Pozycje są w `app/View/Navigation.php`: link pojawia się, gdy istnieje trasa o podanej nazwie. Nowa strona musi użyć nazwy z tej listy; zasada jest dopisana do standardów (§ 5).
Przycisk menu na telefonie widać także przy jednej pozycji (propozycja ze zgłoszenia). „Wyposażenie” w stopce czeka na sekcję `/cennik#dodatki`, a kolumna „Kontakt” na ustawienia firmy. Znak logo jest tymczasowy, jeden plik dla nagłówka i stopki.
Testy „bez sezonów” i „ma jeden link” patrzą teraz tylko na treść strony, bo „Cennik” jest zawsze w menu. Zostaje przegląd kodu i odbiór wyglądu przez właściciela.

2026-12-16. Poprawki po przeglądzie PR #33: na telefonie „Warunki” stoją obok jedynej kolumny linków, przycisk menu jest ukryty, gdy skrypty są wyłączone, a menu zamyka się też przy wyjściu ze strony (powrót przyciskiem „Wstecz”). Testy 404 i „Przejdź do treści” są dokładniejsze.
Zostaje odbiór wyglądu przez właściciela.
