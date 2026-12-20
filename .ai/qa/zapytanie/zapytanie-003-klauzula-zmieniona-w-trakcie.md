# zapytanie-003: Klauzula zmieniona w panelu przy otwartym formularzu nie blokuje wysłania, a zapytanie ma chwilę zgody

- **Priorytet:** niski
- **Rodzaj:** inny (zmiana treści w trakcie)
- **Źródło oczekiwanego wyniku:** `.ai/specs/implemented/2026-12-17-strona-zapytania.md` (zapytanie zapisuje `consented_at`); `.ai/specs/implemented/2026-12-17-dokumenty-prawne.md` (dawnych wersji panel nie przechowuje); zakres potwierdził właściciel 2026-12-20, zapis wersji klauzuli to osobne zgłoszenie #67
- **Test:** [`tests/Browser/InquiryTest.php`](../../../tests/Browser/InquiryTest.php), test „klauzula zmieniona w panelu przy otwartym formularzu nie blokuje wysłania, a zapytanie ma chwilę zgody”
- **Uruchomienie:** `vendor/bin/pest --compact tests/Browser/InquiryTest.php --filter='klauzula zmieniona'`

## Given
W danych firmy jest klauzula informacyjna. Klient ma otwarty i wypełniony formularz, pod zgodą widzi tę klauzulę.

## When
Obsługa zmienia klauzulę w panelu, a klient wysyła formularz.

## Then
Zapytanie wychodzi bez błędu i ma zapisaną chwilę zgody. Wersji klauzuli zapytanie nie przechowuje.

## Kroki
| Krok | Działanie | Oczekiwany wynik |
|---|---|---|
| 1 | Panel: klauzula „Stara klauzula informacyjna.” | — |
| 2 | Klient: `/zapytanie`, wypełnij formularz | Pod zgodą „Stara klauzula informacyjna.” |
| 3 | Panel: klauzula „Nowa klauzula informacyjna.” | — |
| 4 | Klient: wyślij | „Dziękujemy, zapytanie dotarło.”; zapytanie ma `consented_at` |

## Przypadki brzegowe
- Który tekst klauzuli klient zaakceptował, da się dziś ustalić tylko z kopii, które obsługa trzyma poza panelem. Decyzja, czy zapisywać wersję przy zapytaniu, czeka na prawnika (#67).
