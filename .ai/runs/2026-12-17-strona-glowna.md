# Strona główna

- **Cele:** pod `/` jest cały ekran s01, a obsługa zmienia jego teksty i zdjęcia w panelu (zgłoszenie #11; kryteria s01-1 do s01-6).
- **Specyfikacja:** `.ai/specs/implemented/2026-12-17-strona-glowna.md`

Status: done

## Wpisy

2026-12-17. Całość z testami: rekord `home` w `pages`, szybki formularz `QuickInquiry` (dwa razy na stronie), wspólny pasek `<x-camper-fleet>`, obrazki zastępcze z `PageSeeder`.
Szybki formularz to zwykły `<form>` z adresem `/zapytanie`; Livewire tylko sprawdza daty. Dlatego przy awarii i wygasłej sesji klient i tak przechodzi dalej.
Odstęp pod nagłówkiem przy linkach do sekcji liczy teraz też jego linię (1 px).
Prawdziwe zdjęcia są tylko w lokalnej bazie. Na serwerze doda je obsługa w panelu, gdy będzie licencja.
Zostaje przegląd kodu, odbiór wyglądu i zgoda na scalenie.

2026-12-17. Właściciel odebrał wygląd i poprosił o ruch zdjęcia głównego z makiety: przybliżenie przy wejściu (CSS) i paralaksa (`parallax.js`). Przy ograniczonym ruchu w systemie zdjęcie stoi.

2026-12-17. Na prośbę właściciela ten sam ruch ma zdjęcie na karcie kampera (wspólny `<x-photo-figure hero>`).

2026-12-17. Po przeglądzie (bez uwag blokujących, 3 minor, 3 nit), wszystko poprawione: na tablecie pole daty mieści rok (układ zależy od szerokości karty), skasowana data odbioru zdejmuje błąd zwrotu, brak odpowiedzi serwera nie blokuje przycisku dłużej niż 8 s, puste teksty z panelu nie zostawiają odstępów. Testy formularza sprawdzone przez celowe psucie kodu: sześć zmian, każda wykryta.
Została zgoda właściciela na scalenie.

2026-12-17. Właściciel odebrał wygląd i ruch na obu stronach i zgodził się na scalenie PR 47. Zadanie zamknięte.
Przed publikacją zostają zdjęcia z potwierdzoną licencją, dodane w panelu.
