# Wysyłka zapytań do Vanyard

- **Data:** 2026-12-17
- **Zgłoszenie:** #22
- **Kryteria:** srv-3, srv-4, srv-7, srv-8, srv-11, s03-12, s05-3; panel: `docs/design/mapa-witryny.md` § 4.10

Opis kontraktu (adres, podpisywanie, pola) jest poza tym publicznym repozytorium.

## 📝 TLDR

Zapytania są dziś tylko w bazie strony. Po zapisie mają trafiać do systemu obsługi Vanyard z kolejki, w tle. Awaria Vanyard nie zmienia tego, co widzi klient. Obsługa widzi w panelu stan wysyłki i może wysłać zapytanie ponownie.

## 📝 Zachowanie

| Gdy | Stan w panelu | Co dalej |
|---|---|---|
| zapytanie się zapisało | Oczekuje | wysyłka rusza z kolejki |
| Vanyard przyjął (`201`) | Wysłane | koniec |
| Vanyard miał już ten numer (`200`) | Duplikat | koniec; zgłoszenie jest jedno |
| `429`, `5xx` albo brak połączenia | Ponawianie | kolejne próby po 1, 5 i 30 minutach, potem po 2, 6 i 12 godzinach; przy `429` nie wcześniej, niż prosi Vanyard |
| siedem prób się nie udało | Błąd do sprawdzenia | „Wyślij ponownie” |
| `400`, `401`, `413`, `422`, inny kod, odpowiedź bez identyfikatora albo brak konfiguracji | Błąd do sprawdzenia | bez kolejnych prób; „Wyślij ponownie” |

- Klient widzi potwierdzenie zaraz po zapisie, niezależnie od Vanyard.
- Każda próba ma ten sam numer zgłoszenia, więc w Vanyard powstaje jedno.
- „Wyślij ponownie” działa przy błędzie oraz gdy w zapytaniu nic się nie zmieniło od dwóch dób (np. ktoś wyczyścił kolejkę). Zaczyna próby od nowa. W menu panelu widać liczbę takich zapytań.

## 📝 Poprawka danych po wysłaniu

Klient, do którego nie dotarła odpowiedź strony, może poprawić dane i wysłać formularz jeszcze raz. Vanyard nie zmienia przyjętego zgłoszenia, dlatego:

- **przed pierwszą próbą wysyłki** poprawka zmienia zapisane zapytanie, a do Vanyard idą najnowsze dane,
- **po niej** poprawka staje się nowym zapytaniem, z numerem poprzedniego w wiadomości i w panelu. Obsługa widzi oba i wie, które jest aktualne,
- **te same dane** nie tworzą nowego zapytania ani drugiej wysyłki.

Taka poprawka liczy się do limitu zapytań z jednego adresu.

## 📝 Architektura

- `SubmitInquiry` zapisuje zapytanie i dodaje zadanie `SendInquiryToVanyard` do kolejki w jednej transakcji. Kolejka jest w tej samej bazie, więc nie ma zapytania bez zadania.
- Zadanie blokuje wiersz, zapisuje dokładną treść wysyłki, a potem łączy się z Vanyard. Dzięki temu poprawka klienta nie rozminie się z wysyłką.
- `App\Integrations\Vanyard` to jedyne miejsce, które zna Vanyard: `EnquiryPayload` układa treść, a `HttpVanyardClient` wysyła i tłumaczy odpowiedź na `VanyardResult`.
- Wybrany model idzie jako klasa, „Bez znaczenia” jako dowolny kamper. Liczba dni elastycznego terminu jest na końcu wiadomości. Przy bardzo długiej wiadomości skracamy tekst klienta, a nie ten dopisek; całość zostaje w panelu.
- `ResendInquiry` obsługuje „Wyślij ponownie”. Prawo `resend` ma tylko obsługa.

## 📝 Konfiguracja

| Zmienna | Znaczenie |
|---|---|
| `VANYARD_ENDPOINT` | adres, pod który idą zapytania; tylko z `https://` (wielkość liter bez znaczenia), także w trybie testowym. Pod inny adres klient nic nie wysyła, a zapytanie dostaje „Błąd do sprawdzenia” (#91, `2026-12-21-pilnowanie-danych-osobowych.md`) |
| `VANYARD_SECRET` | klucz podpisu; tylko w `.env` serwera (srv-11) |
| `VANYARD_TEST` | `true` oznacza wysyłki jako testowe. Bez tej zmiennej: wszędzie `true`, na produkcji `false` |

Serwer musi mieć stale działający `php artisan queue:work`.

## 📝 Dane: nowe kolumny w `inquiries`

`vanyard_status`, `vanyard_attempts`, `vanyard_attempted_at`, `vanyard_code`, `vanyard_message`, `vanyard_id`, `vanyard_payload` (treść ostatniej wysyłki, zawiera dane osobowe), `is_test`, `corrected_ref` (numer zapytania, które to poprawia).

Zapytanie bez zadania w kolejce (zapisane przed tą zmianą albo przez stary kod w trakcie wdrożenia) ma domyślnie „Błąd do sprawdzenia”.

## 📝 Risks & Impact Review

- **Dane osobowe:** `vanyard_payload` jest kolejną ich kopią. Usuwanie po 90 dniach (#23) musi objąć tę kolumnę. Zadanie w kolejce trzyma tylko identyfikator, a błędy bazy nie trafiają do logu z danymi.
- **Zła odpowiedź:** strona zastępcza z kodem `200` nie jest uznawana za przyjęcie. Przekierowań nie wykonujemy, żeby dane nie poszły gdzie indziej.
- **Migracja:** dodaje kolumny, `down()` je usuwa.

## 📝 Resolved assumptions

| Pytanie | Przyjęte | Dlaczego |
|---|---|---|
| Co z poprawką po wysłaniu? | nowe zapytanie z numerem poprzedniego | Vanyard nie zmienia przyjętego, a poprawiony telefon nie może zginąć |
| Jak długo ponawiać? | 7 prób przez około 21 godzin | przeczeka nocną awarię; potem decyduje obsługa |
| Inne `5xx` niż `503`? | jak `503` | też są przejściowe, a ponowienie jest bezpieczne |

## 📋 Implementation Plan

1. Kolumny, stany, treść wysyłki, klient i zadanie w kolejce.
2. Zapis z dodaniem do kolejki i poprawka po wysłaniu.
3. Panel: stan, filtr, „Wyślij ponownie”.
4. Próba z lokalną kopią Vanyard, z oznaczeniem testu.
