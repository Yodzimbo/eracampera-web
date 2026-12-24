# dostepnosc-001: Każda strona dla klienta przy 390 i 1440 px przechodzi axe bez żadnego naruszenia, mierzona po animacjach

- **Priorytet:** wysoki
- **Rodzaj:** pozytywny
- **Źródło oczekiwanego wyniku:** bramka 06 karty projektu (D127): każda strona dla klienta bez naruszeń axe, także drobnych; zapis w repo: `resources/views/AGENTS.md` („Sprawdza też dostępność każdej strony (axe)”) i `tests/AGENTS.md`; kontrast z `docs/design/kryteria-ekranow.md` s00-4, s00-5; pomiar bez animacji z #65
- **Test:** [`tests/Browser/AccessibilityTest.php`](../../../tests/Browser/AccessibilityTest.php), test „żadna strona nie ma błędów dostępności”
- **Uruchomienie:** `vendor/bin/pest --compact tests/Browser/AccessibilityTest.php --filter='żadna strona'`

## Given
Baza z seedera strony (kampery, sezony, treści), wszystkie dokumenty prawne zatwierdzone i jedno wysłane zapytanie. Przeglądarka z ograniczonym ruchem (`reducedMotion: reduce`), szerokość 390 albo 1440 px.

## When
W jednej karcie przeglądarki, zaczynając od strony głównej, klient przechodzi po kolei (`navigate()`) na każdą publiczną stronę: wszystkie adresy z mapy witryny, porównanie `/kampery/porownaj?modele=baron-573,baron-65`, potwierdzenie zapytania z podpisem, `/offline` i nieistniejący adres.

## Then
Na każdej stronie przed pomiarem `document.getAnimations()` jest puste (to obejmuje animacje i przejścia CSS). Axe nie zgłasza żadnego naruszenia, także o wadze „minor” (`level: 3`).

## Kroki
| Krok | Działanie | Oczekiwany wynik |
|---|---|---|
| 1 | Otwórz stronę główną przy 390 px z ograniczonym ruchem | strona się wczytuje |
| 2 | W tej samej karcie przejdź na kolejny adres z listy | `document.getAnimations()` jest puste |
| 3 | Uruchom axe na tej stronie | brak naruszeń, także drobnych |
| 4 | Powtórz kroki 2–3 dla każdego adresu, potem całość od kroku 1 przy 1440 px | jak wyżej |

## Przypadki brzegowe
- Ograniczony ruch nie jest obejściem: bez niego axe łapał kolory w trakcie przejścia przycisku i dawał przypadkowy wynik (#65). Animacje, które zostają przy ograniczonym ruchu, test wykrywa w kroku 2, zanim zmierzy kontrast.
- Nowa podstrona trafia do testu sama przez mapę witryny. Strona spoza mapy (jak `/offline`) wymaga dopisania do `everyPublicPath()` w `tests/Pest.php`.
- Strony nie są mierzone w osobnych sesjach: stan zostawiony przez poprzednią stronę (np. pamięć karty) może wpłynąć na następną. Przy podejrzanym wyniku otwórz stronę osobno.
- Panel (Filament) nie jest objęty tym testem.
- Ręcznie: przejście axe nie zastępuje sprawdzenia czytnikiem ekranu i klawiaturą (s00-4 ma osobne testy).
