# zapytanie-001: Termin od sezonu średniego do wysokiego bierze oznaczenie i minimum z sezonu odbioru

- **Priorytet:** średni
- **Rodzaj:** graniczny
- **Źródło oczekiwanego wyniku:** kryteria s03-2 i s03-10 w `docs/design/kryteria-ekranow.md` (sezon wskazuje data odbioru); przypadek przejścia między sezonami potwierdził właściciel 2026-12-20
- **Test:** [`tests/Browser/InquiryTest.php`](../../../tests/Browser/InquiryTest.php), test „s03-2, s03-10: na karcie termin od sezonu średniego do wysokiego ma oznaczenie i minimum sezonu odbioru, a zapytanie wychodzi”; logika bez przeglądarki: [`tests/Feature/Livewire/InquiryFormTest.php`](../../../tests/Feature/Livewire/InquiryFormTest.php), test „s03-2, s03-10: termin od sezonu średniego do wysokiego bierze oznaczenie i minimum z sezonu odbioru”
- **Uruchomienie:** `vendor/bin/pest --compact tests/Browser/InquiryTest.php --filter='sezonu średniego'`

## Given
Sezon średni (minimum 5 dób) kończy się 14 czerwca, sezon wysoki (minimum 7 dób) zaczyna 15 czerwca. Klient jest na karcie kampera.

## When
Wybiera odbiór 12 czerwca i zwrot 16 czerwca, a potem wysyła zapytanie.

## Then
Oznaczenie „Twój termin” ma sezon średni. Podpowiedź mówi o minimum sezonu średniego (5 dób), nie wysokiego. Zapytanie wychodzi i ma wybrane daty.

## Kroki
| Krok | Działanie | Oczekiwany wynik |
|---|---|---|
| 1 | Otwórz `/kampery/baron-573` | Formularz zapytania obok cen sezonów |
| 2 | Data odbioru: 12 czerwca przyszłego roku | Sezon średni z oznaczeniem „· Twój termin” |
| 3 | Data zwrotu: 16 czerwca, wyjdź z pola | „Sezon średni: minimalny najem to 5 dób, a Twój termin ma 4 doby. Zapytanie i tak możesz wysłać.” |
| 4 | Uzupełnij imię, e-mail, zgodę i wyślij | „Dziękujemy, zapytanie dotarło.”; w bazie jedno zapytanie z tymi datami |

## Przypadki brzegowe
- Zwrot 17 czerwca (5 dób): podpowiedzi nie ma, choć sezon zwrotu wymaga 7 dób (test funkcji).
