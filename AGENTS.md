# EraCampera: instrukcje dla agentów

Strona wypożyczalni kamperów z panelem treści (CMS) i formularzem zapytania. Zakres opisuje `.ai/specs/product-brief.md`. Piszemy po polsku: dokumenty, opisy commitów i teksty na stronie. Nazwy w kodzie są po angielsku.

## Stack

Laravel 13 i PHP 8.5, Filament 5 (panel), Livewire 4, Blade, Tailwind 4, PostgreSQL. Testy: Pest. Analiza: Larastan. Styl: Pint. Nie dokładaj innego frameworka ani biblioteki UI bez zgody właściciela.

## Gdzie co jest

| Ścieżka | Co tam jest |
|---|---|
| `.ai/specs/` | aktywne specyfikacje, nazwa `YYYY-MM-DD-slug.md`; wyjątki o stałej nazwie: `product-brief.md`, `engineering-standards.md` |
| `.ai/specs/implemented/` | specyfikacje wdrożone i odebrane |
| `.ai/specs/archive/` | odrzucone; nie stosuj ich |
| `.ai/runs/` | dzienniki zadań |
| `.ai/lessons.md`, `.ai/lessons/` | wnioski: spis i szczegóły |
| `docs/design/` | tokeny, zasady wyglądu, mapy, kryteria ekranów; zacznij od `README.md` |
| `prototypes/makiety/` | zatwierdzony wzór wyglądu i zachowania; nie kopiuj z niego kodu JS |

## Zanim zaczniesz

1. Przeczytaj `.ai/lessons.md` i specyfikację zadania. Przy widokach także `docs/design/zasady-strony.md` i kryteria danego ekranu w `docs/design/kryteria-ekranow.md`.
2. Zadanie, które zmienia więcej niż jeden obszar, schemat bazy albo integrację, zaczyna się od planu i specyfikacji w `.ai/specs/`. Poprawka jednego miejsca nie wymaga specyfikacji.
3. Gdy praca idzie w złą stronę, zatrzymaj się i popraw plan, zamiast dokładać obejścia.
4. Gdy brakuje decyzji właściciela (cena, zasada najmu, tekst prawny), zapytaj. Nie wymyślaj treści ani liczb.

## Dziennik zadania

- Jeden plik na zadanie: `.ai/runs/YYYY-MM-DD-slug.md`, utworzony przy pierwszym commicie. Data to dzień rozpoczęcia; nazwy nie zmieniaj, także w kolejnych sesjach.
- Na górze stały nagłówek: cele, link do specyfikacji (jeśli jest), `Status: in-progress` albo `Status: done`. `done` dopiero po ukończeniu.
- Przy każdym commicie dopisz na końcu 2–5 linii: data, co obejmuje commit, decyzje i pułapki, co zostało. Wpis idzie w tym samym commicie. Starszych wpisów nie zmieniaj.
- Wznawiając albo przejmując zadanie, przeczytaj dziennik i pisz dalej w tym samym pliku.

## Sprawdzanie zmian

- Zanim powiesz „gotowe”, uruchom sprawdzenia i podaj ich wynik: `composer test`, `./vendor/bin/pint --test`, `npm run build`.
- Zmianę w widoku obejrzyj w przeglądarce przy 390 i 1440 px. Bez przewijania w bok i bez błędów w konsoli.
- Naprawiając błąd, najpierw napisz test, który go pokazuje.
- Jeśli czegoś nie sprawdziłeś, napisz to wprost.

## Wnioski

Po poprawce właściciela, po naprawionym błędzie i po pułapce narzędzia dopisz jedną linię w `.ai/lessons.md`: co się stało i jak tego uniknąć. Dłuższy opis daj do `.ai/lessons/<temat>.md` i podlinkuj. Jeśli wniosek dotyczy każdego zadania, popraw ten plik.

## Repozytorium jest publiczne

- Nie dodawaj: haseł, kluczy, `.env`, danych klientów, zdjęć bez potwierdzonej licencji, projektów dokumentów prawnych, analizy rynku, dokumentacji kontraktu z Vanyard.
- W testach i przykładach używaj zmyślonych danych i domeny `example.com`.

## Zgody

- O zgodę pytaj przed: merge, wydaniem, deploymentem, zmianą ustawień repozytorium i innymi zapisami zdalnymi.
- Wywołanie skilla `om-auto-*` albo wyraźna prośba o wypchnięcie zmian to zgoda na operacje potrzebne do tego jednego zadania.
- Pracuj na osobnej gałęzi. Nie wypychaj z wymuszeniem (`--force`) i nie omijaj sprawdzeń.
