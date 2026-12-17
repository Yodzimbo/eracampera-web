# Strony „Jak to działa”, „O nas” i „Kontakt”

- **Cele:** klient wie, jak przebiega najem, kto za nim stoi i jak dojechać, a obsługa zmienia teksty i zdjęcia w panelu (zgłoszenie #24; kryteria s08-1, s08-2, s11-1, s11-2, s12-1, s12-2).
- **Specyfikacja:** `.ai/specs/implemented/2026-12-17-strony-z-trescia.md`

Status: done

## Wpisy

2026-12-17. Całość z testami. Układ stron jest w widokach, a treść w `pages.content`; nowa strona to wartość w `PageKey`, rekord w migracji, sekcje w `PageForm` i widok. Tak samo zrobimy stronę główną (#11).
Liczby w tekstach to zmienne (`ContentVariables`). Zdanie bez wartości znika, więc pole tekstowe ma jedno zdanie w wierszu. FAQ (#25) skorzysta z `html()`.
Wspólne pole zdjęcia (`PhotoFields`) i usuwanie starych plików (`DeletesUnusedPhotos`) wydzielone z kamperów.
W tekstach początkowych nie ma zdań, które prototyp oznacza „do potwierdzenia” (sami przygotowujemy auta, ozonowanie po zwrocie).
Zostaje przegląd kodu i odbiór przez właściciela. Przed publikacją: dokumenty na odbiór, opis dojazdu, obraz mapy, zdjęcia i tekst o właścicielach.

2026-12-17. Po przeglądzie PR #43 (bez uwag blokujących, 3 major, 5 minor, wszystkie poprawione z testami): kroki o tym samym tytule nie znikają; tytuły, pola dla Google i opisy zdjęć nie przyjmują zmiennych, bo tam nie działają; testy pilnują szkiców, oczyszczania i zapisu pól (sprawdzone przez zepsucie kodu w sześciu miejscach). Stopka łamie bardzo długie słowa; to był błąd sprzed tego zadania.
Wygląd odebrany przez właściciela, zgoda na scalenie po przeglądzie. Dalej: #25.
