# Formularz zapytania

Wnioski o formularzu zapytania: Livewire, pola dat, pamięć formularza, powrót „Wstecz” i ochrona przed duplikatem. Przeniesione z `.ai/lessons.md` przy rotacji 2026-12-23 (#132); najnowsze na górze.

- 2026-12-17: strona pobierana w tle z ciasteczkami mogłaby nadpisać sesję w chwili wysyłania zapytania. Pobieranie w tle rób z `credentials: 'omit'`.
- 2026-12-17: „ten sam numer zgłoszenia zwraca istniejący zapis” gubiło poprawki klienta, do którego nie dotarła odpowiedź. Przy ponownej wysyłce zapisuj najnowsze dane i sprawdzaj testem także zmienione dane, nie tylko te same.
- 2026-12-17: przywracanie danych po odświeżeniu bez numeru zgłoszenia ułatwiło wysłanie zapytania dwa razy. Dane i klucz, który chroni przed duplikatem, zapamiętuj razem. Poprawkę po przeglądzie też oddaj do sprawdzenia.
- 2026-12-17: odpowiedź Livewire ustawia wartość pól z `wire:model` i kasuje datę wpisaną z klawiatury do połowy. Pola dat wysyłają wartość przez `$wire.$set(…, false)`.
- 2026-12-17: po „Wstecz” przeglądarka sama wpisuje dawne wartości, o których Livewire nie wie, więc formularz wyglądał na pełny, a wysyłał puste pola. Wartości po wczytaniu strony ustawia sam formularz (`showFields()`).
