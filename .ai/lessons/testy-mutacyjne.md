# Testy mutacyjne (Pest)

Wnioski z fazy 17 (bramka „Testy mutacyjne”, przegląd całej aplikacji 2026-12-21).

- **Przekroczenie czasu to „zabity”.** Pest liczy mutanta z przekroczonym czasem jako zabitego. Przy `--parallel` limit wynosi ok. 40 s. W przeglądzie całej aplikacji 74 z 93 takich mutantów po ponowieniu bez limitu przeżyło. Wynik z `timeout` sprawdź jeszcze raz. W CI bramkę oblewa wtedy `.github/scripts/mutation-timeouts.sh`.
- **Nie dodawaj `--processes`.** Przy `--parallel` opcja trafia do procesów potomnych, Pest jej nie zna i kończy się błędem, a każdy mutant liczy się jako zabity. Efekt: fałszywe 100% po kilku sekundach.
- **Bez `--parallel` dwie sesje naraz się gryzą.** `Storage::fake('public')` używa wspólnego katalogu, więc równoległy drugi przebieg wywraca testy panelu.
- **Adnotacja.** `// @pest-mutate-ignore: NazwaMutatora` musi stać sama do końca linii. Uzasadnienie daj w linii wyżej. Lepiej jednak zmienić kod tak, żeby mutant nie powstawał, np. `$request->query->getString()` zamiast `(string) $request->query()`.
- **Mutacje nie łapią brakującej logiki.** Zmieniają tylko istniejący kod, więc poprawka bez testu jest czerwona, ale brak sprawdzenia (jak T-03 przed poprawką) nie.
- **Cudzysłowy w `--class=`.** W skrypcie Composera nazwę klasy w `--class=` daj w apostrofach, bo powłoka zjada ukośniki: `pest --mutate` tworzy wtedy 0 mutacji i pada z niewłaściwego powodu. (2026-12-21)
