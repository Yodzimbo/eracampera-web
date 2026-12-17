# Formularz zapytania na karcie kampera

- **Cele:** klient pyta o konkretny kamper bez wychodzenia z jego karty (zgłoszenie #21; kryteria s03-1 do s03-16, s02-2, s07-2, s00-4).
- **Specyfikacja:** osobnej nie ma, zakres opisują kryteria i prototyp. Formularz: `.ai/specs/implemented/2026-12-17-strona-zapytania.md`

Status: done

## Wpisy

2026-12-17. Ten sam `InquiryForm` na karcie (`InquirySource::CamperPage`), bez drugiej walidacji. Sezon „Twój termin” liczy serwer, a ceny obok formularza oznacza zdarzenie `season-chosen`.
„zmień” przenosi dane i numer zgłoszenia przez `sessionStorage`, więc to dalej jedno zapytanie; „Wstecz” oddaje dane karcie. O kamperze decyduje karta, a po „zmień” adres.
Strona przywrócona z pamięci przeglądarki wczytuje się od nowa, żeby nie pokazać danych wysłanych gdzie indziej.
Przy okazji: puste miejsca na komunikaty dodawały 12–16 px odstępu, także na `/zapytanie`.
Zostaje przegląd kodu i odbiór przez właściciela. s03-12 (awaria Vanyard) dochodzi z #22, s03-17 (polityka) z #27.

2026-12-17. Po przeglądzie PR #40 (2 major, 2 minor). Poprawione z testami: formularz na drugiej karcie kasował dane i numer zgłoszenia poprzedniego (teraz każde niewysłane zapytanie ma własny zapis), „wstecz” i „naprzód” po „zmień” cofało wybrany kamper, a „zmień” z Ctrl wypełniało formularz przy następnym zwykłym wejściu.
Zostaje bez zmian: „zmień” otwarte w nowej karcie przeglądarki zaczyna od pustego formularza, bo `sessionStorage` nie przechodzi między kartami. Dane zostają w starej karcie.
Po wysłaniu jednego zapytania znikają wszystkie niewysłane z tej karty przeglądarki, żeby dane nie wracały w historii.

2026-12-17. Drugie sprawdzenie PR #40 bez uwag blokujących. Przyjęte bez zmian, rzadkie:
- zapytanie zapisane mimo „Brak sieci”, potem wysłane inne i pierwsze wypełnione od nowa: w bazie są dwa takie same;
- dwa niewysłane formularze pod tym samym adresem: „wstecz” oddaje tylko ostatnio używany.
Zostaje odbiór wyglądu i zgoda właściciela na scalenie.

2026-12-17. Wygląd odebrany przez właściciela, zgoda na scalenie PR #40. Dalej: #22, wysyłka zapytań do Vanyard.
