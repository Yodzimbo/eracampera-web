# Limit potwierdzeń zapytania na adres e-mail (#90)

Status: done
Zgłoszenie: #90 (model zagrożeń fazy 16: T-06; decyzje właściciela D173 w komentarzu zgłoszenia)
Specyfikacja: brak (poprawka jednego miejsca: `SendInquiryMail`)

## Cele

- Najwyżej 3 potwierdzenia na godzinę na ten sam adres e-mail, bez względu na wielkość liter.
- Ponad limit zapytanie zapisuje się, idzie do Vanyard i do firmy jak zwykle, tylko bez maila do klienta. Strona bez zmian.
- Punkt o `trustProxies` w `docs/publikacja.md`: już jest (od #51), bez zmian.

## Dziennik

- 2026-12-21: limit w `SendInquiryMail::sendConfirmation()` przez `RateLimiter`: klucz to skrót SHA-256 adresu małymi literami (tabela `cache` nie trzyma adresu), liczona tylko udana wysyłka, żeby ponowienie po błędzie poczty nie zużywało limitu. Pominięcie zostawia w logu sam numer zgłoszenia. Trzy testy T-06 w `SendInquiryMailTest`; bez poprawki dwa padają, a odwrócenie kolejności „licz, potem wyślij” łapie trzeci. Wpis w `engineering-standards.md` § 2. Ryzyko: dwa zadania naraz dla tego samego adresu mogą oba przejść sprawdzenie; przy jednym workerze kolejki nie występuje. Zostało: PR, przegląd, QA właściciela.
- 2026-12-21: PR 100 scalony (`418f26d`) po odbiorze właściciela (`qa-approved`); zadanie zakończone. Status zamknięty w PR 104 (#91), bo wcześniej został `in-progress`.
