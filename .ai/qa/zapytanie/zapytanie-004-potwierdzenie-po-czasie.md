# zapytanie-004: Dane klienta na potwierdzeniu widzi tylko sesja, która wysłała zapytanie, i tylko przez 10 minut

- **Priorytet:** wysoki
- **Rodzaj:** negatywny (odczyt danych po czasie i z innej sesji)
- **Źródło oczekiwanego wyniku:** `.ai/specs/implemented/2026-12-17-strona-zapytania.md` § „Architektura” (potwierdzenie, podpis ważny 10 minut); `docs/design/kryteria-ekranow.md` s05-5, s05-6; zgłoszenie #89
- **Test:** [`tests/Feature/Pages/InquiryTest.php`](../../../tests/Feature/Pages/InquiryTest.php), test „s05-5, s05-6, #89: dane klienta na potwierdzeniu widzi tylko sesja, która wysłała zapytanie, i tylko przez 10 minut”
- **Uruchomienie:** `vendor/bin/pest --compact tests/Feature/Pages/InquiryTest.php --filter='#89'`

## Given
Klient A wysłał zapytanie i trafił na potwierdzenie z podsumowaniem.

## When
Ten sam adres otwiera chwilę później sesja A, inna sesja B, a po upływie 10 minut znowu sesja A.

## Then
Sesja A zaraz po wysłaniu widzi swoje dane, także po odświeżeniu. Sesja B widzi samo podziękowanie, bez danych. Po 10 minutach sesja A trafia na formularz, bez danych. Zapytanie się nie zmienia, a `confirmed_at` zostaje z pierwszego wejścia.

## Kroki
| Krok | Działanie | Oczekiwany wynik |
|---|---|---|
| 1 | Klient A: wyślij formularz `/zapytanie` | `/zapytanie/wyslano` z podsumowaniem: imię, e-mail, termin |
| 2 | Klient A: po minucie odśwież stronę | to samo podsumowanie |
| 3 | Inna przeglądarka (sesja B): otwórz ten sam adres | „Dziękujemy, zapytanie dotarło.”, bez „Twoje zapytanie” i danych A |
| 4 | Klient A: po 10 minutach otwórz adres z historii albo `/zapytanie/wyslano` | przejście na `/zapytanie`, bez danych A |

## Przypadki brzegowe
- Przez 10 minut od wysłania dane widzi każdy, kto ma tę samą sesję przeglądarki. Krótszy termin albo jednorazowe wejście wymagają decyzji właściciela, bo odświeżenie zaraz po wysłaniu ma pokazywać podsumowanie.
