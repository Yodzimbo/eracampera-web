> **Repo-local override.** Rozszerza zainstalowany `om-integration-tests` o to, czego wymaga to repozytorium. Czego tu nie ma, zostaje jak w zainstalowanym skillu; jego reguły bezpieczeństwa mają pierwszeństwo.

## Scenariusz w Markdownie jest obowiązkowy

Każdy nowy albo zmieniony test integracyjny ma scenariusz w `.ai/qa/{AREA}/{AREA}-{number}-{slug}.md`. To zastępuje krok 8 zainstalowanego skilla, w którym scenariusz był opcjonalny.

- `{AREA}`: obszar strony małymi literami, np. `zapytanie`, `strona-glowna`, `kampery`, `cennik`, `panel`. Nowy obszar tylko wtedy, gdy żaden istniejący nie pasuje.
- `{number}`: trzy cyfry, kolejny numer w katalogu obszaru (`ls .ai/qa/{AREA}/`).
- `{slug}`: kilka słów z nazwy scenariusza, małymi literami, myślniki.
- Wypełnij wzór poniżej tym, co zaobserwowałeś w działającej aplikacji, a nie przypuszczeniem.

```markdown
# {AREA}-{number}: [akcja] + [warunek] + [oczekiwany rezultat]

- **Priorytet:** wysoki / średni / niski
- **Rodzaj:** pozytywny / negatywny / graniczny / idempotencja
- **Źródło oczekiwanego wyniku:** `.ai/specs/...` § ... albo kryterium z `docs/design/kryteria-ekranow.md`
- **Test:** [`tests/Browser/....php`](../../../tests/Browser/....php), test „…” (nazwa z `it('…')`)
- **Uruchomienie:** `vendor/bin/pest --compact tests/Browser/....php --filter='…'`

## Given
## When
## Then

## Kroki
| Krok | Działanie | Oczekiwany wynik |
|---|---|---|

## Przypadki brzegowe
```

Link do testu jest względny wobec pliku scenariusza, żeby działał w widoku GitHuba. W teście, nad `it(...)`, dopisz komentarz ze ścieżką scenariusza, żeby powiązanie szło w obie strony.

## Zasady stabilnych testów

Zawsze stosuj 15 zasad z `references/best-practices-testow-integracyjnych.md`. W tym repozytorium znaczą one konkretnie:

- **Wykonawca:** testy integracyjne to Pest Browser w `tests/Browser/`, uruchamiane `composer test:browser` (po `npm run build`), w CI job „Testy w przeglądarce”. Agent zwiedza aplikację przez `agent-browser` w środowisku z `om-prepare-test-env`, ale test zawsze piszesz w Peście. Nie dokładaj innego wykonawcy.
- **Izolacja (zasady 4, 5):** każdy test ma świeżą bazę testową (konfiguracja w `tests/Pest.php`). Seeder strony (`DatabaseSeeder`) wolno wczytać w `beforeEach` jako tło. Dane, od których zależy wynik, twórz w teście fabrykami. Daty licz od `now()` albo zamroź czas; nie wpisuj stałych dat, które się przeterminują.
- **Dane (zasada 6):** modele z fabryk, adresy w domenie `example.com`, zmyślone nazwiska. Żadnych danych klientów.
- **Poziomy wyniku (zasada 7):** sprawdzaj to, co widzi użytkownik (tekst, adres, fokus), a gdy scenariusz obiecuje zapis, także bazę (`Inquiry::query()->sole()`).
- **Integracje (zasada 8):** test nigdy nie woła prawdziwej usługi. `phpunit.xml` daje kolejkę `database` bez workera (wysyłka do Vanyard zostaje w tabeli zadań), pocztę `array` i pusty adres Vanyard. Gdy scenariusz dotyczy samej wysyłki, uruchom zadanie w teście z `Http::fake()` i sprawdź zapytanie, które by wyszło.
- **Selektory (zasada 11):** tekst widoczny dla użytkownika, etykiety i identyfikatory pól (`#pole-email`). Nie łap się klas Tailwinda ani pozycji w drzewie DOM.
- **Czekanie (zasada 4):** żadnego stałego czekania. Czekaj na tekst albo stan (`assertSee`, `assertPathIs`). Limit czasu jest wspólny w `tests/Pest.php`; nie zmieniaj go w pojedynczym teście.
- **Nazwa (zasada 14):** `it('…')` po polsku, z numerem kryterium na początku, gdy test je sprawdza (`s01-9: …`), potem warunek i wynik.
- **Oczekiwany wynik (zasada 15):** wynika ze specyfikacji albo kryterium, nie z tego, co aplikacja dziś robi. Gdy specyfikacji nie ma, zapisz w scenariuszu „zachowanie potwierdził właściciel” i poproś go o potwierdzenie przed commitem.

## Niestabilny test

Gdy test raz przechodzi, a raz nie, nie dokładaj ponowień ani dłuższego czekania. Zapisz w zgłoszeniu (`bug`), co padło i przy jakich danych, a przyczynę szukaj w stanie strony (animacja, ładowanie, kolejność danych). Przykład: #65.
