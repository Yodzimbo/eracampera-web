# Widoki i CSS

Wnioski o układzie stron, tabelach, przewijaniu i tekstach z panelu w widokach. Przeniesione z `.ai/lessons.md` przy rotacji 2026-12-23 (#132); najnowsze na górze.

- 2026-12-17: `colspan` większy niż liczba kolumn dodał w tabeli `table-fixed` niewidoczną kolumnę i ścisnął wartości, a testy przewijania przechodziły. Przy tabeli zmierz szerokość kolumn i obejrzyj zrzut.
- 2026-12-17: tekst `sr-only` w ramce z `overflow-x-auto` rozpychał całą stronę w bok. Ramka, która się przewija, musi mieć `relative`.
- 2026-12-17: fragment z przyciskiem telefonu znikał razem z tekstem, w którym brakowało wartości zmiennej. Gdy blok ma coś poza tekstem, warunek ukrycia ma sprawdzać także to.
- 2026-12-17: zdanie z panelu znika, gdy brakuje wartości, więc sąsiednie musi mieć sens samo („płatne są tylko dodatki” przy nieustalonej opłacie serwisowej). Teksty początkowe przeczytaj też z pustymi warunkami najmu.
- 2026-12-17: lista z panelu zamieniona na tablicę po nazwie albo tytule dwa razy gubiła pozycje o tej samej nazwie (stawki za spóźnienie 2026-12-16, potem kroki). Nazwa wpisana przez obsługę nie jest kluczem, jeśli panel nie pilnuje powtórzeń: listy z panelu przekazuj do widoku jako listę z polami `title` i `text`.
- 2026-12-17: ujemny margines pustego elementu w siatce nie usuwa odstępu (`gap`), choć komentarz tak twierdził. Puste miejsce na komunikat wyjmij z układu klasą `absolute` i zmierz odstęp w przeglądarce.
- 2026-12-16: adres wklejony w panelu rozpychał kartę w bok przy 320 px. Blok z treścią z panelu ma mieć `wrap-anywhere`, a test przewijania także długie słowo, nie tylko dane z seedera.
- 2026-12-16: `scrollbar-gutter: stable` przy otwartym `<dialog>` zostawia z prawej jasny pasek, którego tło podglądu nie zakrywa. Do zatrzymania strony wystarcza `overflow: hidden`.
- 2026-12-16: przycisk wyłączony w chwili, gdy ma fokus, traci go i klawisze przestają działać. Przed `disabled` przenieś fokus, jak w `carousel.js` i `floor-plan.js`.
