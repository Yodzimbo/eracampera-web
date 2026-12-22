# Testy wysyłki do Vanyard: granica 500, pusty `id`, ścisły base64 klucza (#97)

Status: done
Zgłoszenie: #97 (testy mutacyjne fazy 17, krok 17.9, punkty 4, 5 i 7; milestone 0.1.0)
Specyfikacja: brak (same testy jednego pliku); oczekiwany wynik z `.ai/specs/implemented/2026-12-17-wysylka-do-vanyard.md` § „Zachowanie”

## Cele

- Odpowiedź 500 daje `Retrying` i ponowienie, 499 daje `Failed` (granica z obu stron).
- Odpowiedzi 200 i 201 z `{"id": ""}` dają `Failed` z komunikatem „Odpowiedź bez identyfikatora zgłoszenia.”, `vanyard_id` puste.
- Klucz `whsec_YWJj!!` nic nie wysyła i daje `Failed` (srv-11).
- Bez przeżytych mutantów w warunkach `strict: true`, `$id !== ''` i `$code >= 500` klienta `HttpVanyardClient`.

## Dziennik

- 2026-12-22: przypadki dopisane do `SendInquiryToVanyardTest` (zbiory „odpowiedź urwana”, srv-4, srv-11) i nowy test srv-3 z granicą 500/499 na zwykłej odpowiedzi, z kontrolą powrotu do kolejki. Kod klienta bez zmian: nowe testy przeszły od razu, bo dziś działa dobrze. Dowód: na `main` mutacje klasy dają 5 przeżytych mutantów w liniach 30, 82 i 90 (w zgłoszeniu 30, 71 i 79; numery przesunęło #91), z nowymi testami żadnego, bez przekroczonego czasu (`mutation-timeouts.sh`). Scenariusz `.ai/qa/zapytanie/zapytanie-005-granice-odpowiedzi-vanyard.md`. Bramki `composer test:mutate` nie ruszałem (pytanie w zgłoszeniu: osobne zadanie). Zostało: przegląd i scalenie przez właściciela.
- 2026-12-22: zamknięcie. PR 106 scalony 22.12 (`642af22`), #97 zamknięte. Bramka `composer test:mutate` dla klienta Vanyard zostaje osobnym zadaniem. Wpis w PR wydania 0.1.0 (D188).
