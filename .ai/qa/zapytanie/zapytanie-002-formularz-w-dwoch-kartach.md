# zapytanie-002: Formularze otwarte w dwóch kartach i wysłane po kolei to dwa zapytania z osobnymi numerami

- **Priorytet:** średni
- **Rodzaj:** idempotencja
- **Źródło oczekiwanego wyniku:** `.ai/specs/implemented/2026-12-17-strona-zapytania.md` § „Zapis” i „Niewysłane dane” (numer zgłoszenia powstaje przy otwarciu formularza, każda karta ma osobny zapis); kryterium s03-11
- **Test:** [`tests/Browser/InquiryTest.php`](../../../tests/Browser/InquiryTest.php), test „s03-11: formularze otwarte w dwóch kartach i wysłane po kolei to dwa zapytania z osobnymi numerami”
- **Uruchomienie:** `vendor/bin/pest --compact tests/Browser/InquiryTest.php --filter='dwóch kartach'`

## Given
Klient otwiera stronę zapytania w dwóch kartach tej samej przeglądarki.

## When
Wypełnia oba formularze (w drugim inne imię) i wysyła najpierw pierwszy, potem drugi.

## Then
Powstają dwa zapytania, każde z własnym numerem zgłoszenia i własnymi danymi. Do Vanyard czekają dwie wysyłki, po jednej na zapytanie.

## Kroki
| Krok | Działanie | Oczekiwany wynik |
|---|---|---|
| 1 | Karta 1: `/zapytanie`, wypełnij dane „Anna Przykładowa” | Formularz gotowy do wysłania |
| 2 | Karta 2: `/zapytanie`, te same daty, imię „Jan Przykładowy” | Osobny formularz z własnym numerem |
| 3 | Wyślij w karcie 1 | „Dziękujemy, zapytanie dotarło.” |
| 4 | Wyślij w karcie 2 | „Dziękujemy, zapytanie dotarło.” |
| 5 | Sprawdź bazę | Dwa zapytania (Anna, Jan), dwa różne `external_ref`, dwa zadania `SendInquiryToVanyard` |

## Przypadki brzegowe
- Ponowne wysłanie w tej samej karcie (dwa kliknięcia, odświeżenie) daje jedno zapytanie: osobny test „s03-11, s05-4, s05-6: dwa szybkie kliknięcia…”.
- Karta zduplikowana poleceniem przeglądarki kopiuje pamięć karty, więc dzieli numer z pierwszą; tego test nie obejmuje.
