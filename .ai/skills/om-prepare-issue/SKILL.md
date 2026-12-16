> **Repo-local override.** Extends the installed `om-prepare-issue` with the language, issue template and owner-decision rules of this repository. Everything not listed here stays as in the installed skill.

## Workflow, step 4: analyze the task (extend)

- Przy zmianie widocznej na stronie znajdź ekran w `docs/design/kryteria-ekranow.md` i decyzje w `docs/design/mapa-ekranow.md`. Cytuj numery (`s03-5`, `D81`, `L13`), nie przepisuj treści.
- Sprawdź, czy wszystko, do czego zadanie się odwołuje, już istnieje: adresy stron, dane w panelu, komponenty. Brak to zależność albo pytanie, nie szczegół do odkrycia przy kodowaniu.

## Workflow, step 5: compose and create the issue (extend)

**Tytuł** to zwykłe zdanie po polsku, które mówi, co się zmieni, np. „Ponowne `composer setup` nie zmienia klucza aplikacji”. Bez `Fix:` i `Implement:`; rodzaj pokazuje etykieta. `--title` nadal ma pierwszeństwo.

**Treść** po polsku, według tego szablonu zamiast `references/report-templates.md`, bez emoji w nagłówkach. Puste sekcje pomiń, oprócz „Problem”, „Poza zakresem”, „Gotowe, gdy” i „Pytania”.

```markdown
**W skrócie:** {jedno zdanie prostym językiem: kogo dotyczy i co się dla niego zmieni}

## Problem
{Jak jest, jak ma być. Co sprawdzono, a co jest wnioskiem.}

## Zakres
{Najmniejsza potrzebna zmiana.}

**Poza zakresem:** {czego nie robimy}

## Gotowe, gdy
- [ ] {wynik, który da się sprawdzić na „tak” albo „nie”; przy ekranie z numerem kryterium}

## Zależności
{Co musi istnieć wcześniej, z linkiem do zgłoszenia, jeśli jest.}

## Specyfikacja
{Ścieżka i PR. Podaj ją zawsze, gdy istnieje: skille rozpoznają po niej zgłoszenie.}

## Wskazówki
{Tylko bez specyfikacji: pliki, prawdopodobny mechanizm, kolejność kroków i testy.}

## Pytania
- **Blokuje** / **Nie blokuje:** {pytanie, a przy nim proponowana odpowiedź}
```

- **Zmiana widoczna na stronie** ma w „Gotowe, gdy” także: brak przewijania w bok przy 320, 360, 390 i 1440 px, obsługę klawiaturą i test w `tests/Browser/`.
- **Decyzje właściciela:** ceny, sezony, zasady najmu, dane firmy, treść strony i teksty prawne. Gdy nie ma ich w dokumentach, wpisz pytanie „Blokuje” z propozycją. Nie zgaduj i nie wstawiaj przykładowych wartości jako ustalonych.
- **Repozytorium jest publiczne:** żadnych danych klientów, kwot zakupu, sekretów ani cytatów z umów i projektów prawnych.

## Label rationale (extend)

Uzasadnienia etykiet pisz po polsku. Znacznik `` 🤖 `om-prepare-issue` — 🏷️ label rationale `` i nazwy etykiet zostają bez zmian, bo szukają ich skille. Tak samo końcowe wiersze `Issue:`, `Spec:` i `PR:`.

## Report (extend)

Raport dla właściciela po polsku. Pytania „Blokuje” wypisz na początku, razem z propozycjami.
