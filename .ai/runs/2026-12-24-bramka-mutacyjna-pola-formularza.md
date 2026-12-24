# Bramka mutacyjna obejmuje reguły pól formularza zapytania (#148)

Status: in-progress

Cele: `composer test:mutate` obejmuje też `App\Livewire\Forms\InquiryFields` z wynikiem 100% i bez przekroczeń czasu; job „Testy mutacyjne” w limicie 15 min; zasada 2 w `SDLC.md`, `AGENTS.md` i komentarz w `ci.yml` opisują nowy zakres. Decyzje właściciela (D232): reguły walidacji, komunikaty i lista dni elastyczności bez zmian, `BACKWARD_COMPATIBILITY.md` bez zmian.

Specyfikacja: brak (testy i drobne zmiany kodu w jednej klasie, zakres w zgłoszeniu).

- 2026-12-24: punkt wyjścia na `main` (`53c0ebe`): `InquiryFields` 120 mutantów, 14 przeżytych, 20 „uncovered”, 5 przekroczeń czasu (71,67%). Przebieg bez `--parallel` pokazał, że przekroczenia czasu to przeżyte mutanty rzutowań `(string)`/`(int)`. Zmiany kodu bez zmiany zachowania: wartości początkowe pól w `setInitialValues()` wywoływanej z `InquiryForm::mount()` (konstruktor odpadł: mutant bez `parent::__construct()` przeżywał), stała `FLEXIBLE_DAYS` jako metoda `flexibleDays()` z tą samą listą, `contact` bez sklejania napisów, w `problems()` bez `bail` i `nullable` (bierzemy pierwszy komunikat, pustego tekstu te reguły nie sprawdzają) i bez `''` na liście kamperów, bez zawsze równoważnych rzutowań wyniku `preg_replace` i `max('seats')`. `bail` w `dateRules()` zostaje, bo szybki formularz zapisuje w błędach całą listę komunikatów daty. Testy: dni elastyczności 0/1/3/7 przyjęte, -1/2/4/6/8 odrzucone; e-mail z dwiema kropkami i dłuższy niż 255 znaków; niewidoczny znak w e-mailu; w szybkim formularzu jeden komunikat złej daty i brak błędu kolejności bez daty odbioru. Wynik `composer test:mutate`: 272 mutanty, 100%, bez przekroczeń czasu, lokalnie 188 s. Zostało: czas joba w CI, przegląd, PR.
