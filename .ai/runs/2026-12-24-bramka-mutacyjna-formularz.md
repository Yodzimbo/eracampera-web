# Bramka mutacyjna obejmuje formularz zapytania (#98)

Status: in-progress

Cele: `composer test:mutate` obejmuje `InquiryController` i `InquiryForm` z wynikiem 100% i bez przekroczeń czasu; test limitu osobno dla każdego IP; test listy liczby osób (`InquiryFields::peopleOptions()`, 0 i „miejsca + 1” odrzucane); zasada 2 w `SDLC.md`. Decyzje właściciela (24.12, D232): `InquiryFields` poza bramką (osobne zadanie), `BACKWARD_COMPATIBILITY.md` bez zmian, limit, okno i komunikaty bez zmian. Zamknięcie dziennika #142.

Specyfikacja: brak (testy i drobne zmiany kodu w jednej klasie, zakres w zgłoszeniu).

- 2026-12-24: punkt wyjścia na `main` (`29eac21`): `InquiryForm` 158 mutantów, 22 przeżyte i 10 „uncovered” (79,75%). „Uncovered” to stałe `MAX_ATTEMPTS`, `ATTEMPTS_WINDOW` i wartości domyślne 6 właściwości: linii deklaracji Pest nie łączy z testami. Zmiany kodu bez zmiany zachowania: liczby limitu jako zmienne w `submit()`, wartości początkowe w `mount()`, `leave()` bez `array_values(array_unique())`, `people(): int` zamiast dwóch rzutowań, bez zbędnych rzutowań `seats` i `diffInDays`, `?string $token = null`. Jedyna zmiana zachowania: żądanie bez adresu IP (w HTTP nie występuje) dostaje 503 zamiast wspólnego limitu dla wszystkich bez adresu. Testy: limit per IP przez `app()->rebinding('request')` (`withHeaders` gubi `REMOTE_ADDR` przy `call()`), granica okna 599/600 s, ważność podpisu 10 min, dokładny kontekst logu, komunikaty i widoczność błędów, zepsute daty. Wynik: 163 mutanty, 100%, bez przekroczeń czasu, lokalnie 175 s. Zamknięty dziennik #142. Zostało: czas joba w CI, przegląd, PR.
