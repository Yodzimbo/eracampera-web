# zapytanie-006: Dwa szybkie kliknięcia „Wyślij zapytanie” i odświeżenie potwierdzenia dają jedno zapytanie, a „wstecz” pokazuje pusty formularz

- **Priorytet:** wysoki
- **Rodzaj:** idempotencja
- **Źródło oczekiwanego wyniku:** `docs/design/kryteria-ekranow.md` s03-11, s05-4, s05-6; `.ai/specs/implemented/2026-12-17-strona-zapytania.md` (tabela przypadków: „kliknie dwa razy albo odświeży potwierdzenie”, § „Powrót „wstecz” po wysłaniu”); brzmienie zdania o mailu: `.ai/specs/implemented/2026-12-23-zdanie-o-mailu-po-wyslaniu.md` § „Delta”
- **Test:** [`tests/Browser/InquiryTest.php`](../../../tests/Browser/InquiryTest.php), test „s03-11, s05-4, s05-6: dwa szybkie kliknięcia i odświeżenie to jedno zapytanie, a „wstecz” pokazuje pusty formularz”
- **Uruchomienie:** `vendor/bin/pest --compact tests/Browser/InquiryTest.php --filter='dwa szybkie kliknięcia'`

## Given
Klient wypełnił formularz na `/zapytanie`: termin odbioru i zwrotu, imię i nazwisko, e-mail `anna@example.com` i zgodę.

## When
Klient klika „Wyślij zapytanie” dwa razy tuż po sobie, odświeża stronę potwierdzenia, a potem wraca przyciskiem „Wstecz”.

## Then
Po wysłaniu i po odświeżeniu klient widzi „Dziękujemy, zapytanie dotarło.” i zdanie o mailu z podanym adresem. W bazie jest jedno zapytanie. Po „Wstecz” klient jest na `/zapytanie` i widzi pusty formularz, bez imienia i adresu e-mail.

## Kroki
| Krok | Działanie | Oczekiwany wynik |
|---|---|---|
| 1 | Otwórz `/zapytanie`, wypełnij daty, imię i nazwisko, e-mail `anna@example.com`, zaznacz zgodę | formularz bez błędów |
| 2 | Kliknij „Wyślij zapytanie” dwa razy tuż po sobie (test: dwa wywołania `click()` skryptem w tej samej chwili; ręcznie: dwa szybkie kliknięcia myszą) | przycisk po pierwszym kliknięciu jest zablokowany; potwierdzenie „Dziękujemy, zapytanie dotarło.” |
| 3 | Odśwież stronę potwierdzenia | dalej „Dziękujemy, zapytanie dotarło.” i zdanie „Podsumowanie zapytania i te kroki powinny przyjść też na adres anna@example.com. Jeśli mail nie dotrze, nic straconego: zapytanie mamy i odpiszemy.” |
| 4 | Sprawdź zapytania w panelu albo w bazie | jedno zapytanie |
| 5 | Kliknij „Wstecz” w przeglądarce (test: `back()`, czyli krok wstecz w historii) | adres `/zapytanie`, pola „Imię i nazwisko” i „E-mail” są puste |

## Przypadki brzegowe
- Test klika przycisk dwa razy skryptem, w tej samej chwili, a nie myszą. Tak sprawdza najkrótszy możliwy odstęp. Przy ręcznym przejściu dwa kliknięcia myszą też mają dać jedno zapytanie.
- Jedno zapytanie pilnują dwie rzeczy: formularz blokuje drugą wysyłkę, dopóki trwa pierwsza, a serwer rozpoznaje zapytanie po numerze zgłoszenia z przeglądarki. Ponowne wysłanie po utraconej odpowiedzi sprawdzają osobne testy „s03-11: odświeżenie po utraconej odpowiedzi…” i „s03-11: po utraconej odpowiedzi i zajrzeniu na inną kartę…”.
- Napisu „Wysyłamy…” na przycisku w czasie wysyłki (s03-11) ten test nie sprawdza. Przy ręcznym przejściu warto na niego spojrzeć, zwłaszcza na wolnym łączu.
- Formularze otwarte w dwóch kartach i wysłane po kolei to dwa zapytania: zob. `zapytanie-002-formularz-w-dwoch-kartach.md`.
