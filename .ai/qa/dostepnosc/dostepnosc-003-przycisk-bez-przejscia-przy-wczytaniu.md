# dostepnosc-003: Przycisk formularza ma kolor docelowy od pierwszego nałożenia stylu, a przy najechaniu płynnie zmienia kolor

- **Priorytet:** niski
- **Rodzaj:** przypadek brzegowy (styl przycisku policzony przed dojściem CSS strony)
- **Źródło oczekiwanego wyniku:** zgłoszenie #110 („Jak ma być”, „Gotowe, gdy”); `docs/design/kryteria-ekranow.md` s00-5 (kontrast tekstu co najmniej 4,5:1); `docs/design/komponenty.md`, opis `btn`; diagnoza w #65 i PR 108
- **Test:** [`tests/Browser/ButtonTransitionTest.php`](../../../tests/Browser/ButtonTransitionTest.php), oba testy
- **Uruchomienie:** `vendor/bin/pest --compact tests/Browser/ButtonTransitionTest.php`

## Given
Baza z seedera strony. Przeglądarka bez ograniczenia ruchu (przejścia działają). Strona główna przy 390 px albo strona `/zapytanie`.

## When
Test wyłącza arkusz CSS strony, każe przeglądarce policzyć styl przycisków (przycisk dostaje szare tło przeglądarki) i włącza arkusz z powrotem. Tak samo dzieje się, gdy skrypt strony czyta układ, zanim dojdzie CSS (wolne łącze, CI). Drugi test przy 1440 px nasłuchuje zdarzenia `transitionrun` na przycisku formularza, najeżdża na niego kursorem, a potem zjeżdża na stopkę.

## Then
Po włączeniu arkusza żaden element `.btn` nie ma przejścia CSS (`document.getAnimations()` bez `CSSTransition`), a tło przycisku formularza od razu ma kolor `--color-action`. Przy najechaniu przycisk uruchamia przejście `background-color` (jedno zdarzenie `transitionrun`), ma czas 0,2 s i dochodzi do koloru `--color-action-hover`. Po zjechaniu kursorem tło od razu wraca do `--color-action`, bez aktywnego przejścia (wariant A, decyzja właściciela 24.12).

## Kroki
| Krok | Działanie | Oczekiwany wynik |
|---|---|---|
| 1 | Otwórz `/` przy 390 px | widać przycisk „Sprawdź wolny termin” |
| 2 | Wyłącz arkusz strony i odczytaj tło przycisku | szare tło przeglądarki, inne niż `--color-action` |
| 3 | Włącz arkusz | brak przejść na `.btn`, tło przycisku od razu `--color-action` |
| 4 | Powtórz kroki 1–3 na `/zapytanie` („Wyślij zapytanie”) | jak wyżej |
| 5 | Najedź kursorem na przycisk formularza przy 1440 px | przejście `background-color` 0,2 s, kolor `--color-action-hover` |
| 6 | Zjedź kursorem na stopkę | tło od razu `--color-action`, bez przejścia |

## Przypadki brzegowe
- Test nie zależy od czasu sieci: zamiast opóźniać CSS, wyłącza i włącza arkusz w jednym skrypcie, więc wynik jest ten sam przy każdym uruchomieniu. Ręczne odtworzenie z opóźnionym CSS (arkusz wstawiony skryptem z `blocking="render"`, 400 ms) jest opisane w PR naprawy #110.
- Przy wyłączonym arkuszu przejście startowałoby także na linku `.btn` w nagłówku; w prawdziwym odtworzeniu z opóźnionym CSS widać je tylko na przyciskach formularza, bo tylko ich styl liczy się przed CSS. Test sprawdza wszystkie `.btn`.
- Powrót koloru po zjechaniu kursorem jest natychmiastowy (przejście jest tylko w stanie `:hover` i `:focus-visible`); właściciel wybrał to 24.12 (wariant A), więc test tego pilnuje.
- `.btn-dark` i link `a.btn` w nagłówku obejmuje pierwszy test (sprawdza przejścia wszystkich `.btn` na stronie). `.btn:disabled` zmienia tylko krycie, bez przejścia.
- Fokus z klawiatury nie zmienia tła przycisku (tak było też przed zmianą); widoczny fokus to obrys z `:focus-visible` (s00-4).
