# Testy mutacyjne (Pest)

Wnioski z fazy 17 (bramka „Testy mutacyjne”, przegląd całej aplikacji 2026-12-21).

- **Przekroczenie czasu to „zabity”.** Pest liczy mutanta z przekroczonym czasem jako zabitego. Przy `--parallel` limit wynosi ok. 40 s. W przeglądzie całej aplikacji 74 z 93 takich mutantów po ponowieniu bez limitu przeżyło. Wynik z `timeout` sprawdź jeszcze raz. W CI bramkę oblewa wtedy `.github/scripts/mutation-timeouts.sh`.
- **Nie dodawaj `--processes`.** Przy `--parallel` opcja trafia do procesów potomnych, Pest jej nie zna i kończy się błędem, a każdy mutant liczy się jako zabity. Efekt: fałszywe 100% po kilku sekundach.
- **Bez `--parallel` dwie sesje naraz się gryzą.** `Storage::fake('public')` używa wspólnego katalogu, więc równoległy drugi przebieg wywraca testy panelu.
- **Adnotacja.** `// @pest-mutate-ignore: NazwaMutatora` musi stać sama do końca linii. Uzasadnienie daj w linii wyżej. Lepiej jednak zmienić kod tak, żeby mutant nie powstawał, np. `$request->query->getString()` zamiast `(string) $request->query()`.
- **Mutacje nie łapią brakującej logiki.** Zmieniają tylko istniejący kod, więc poprawka bez testu jest czerwona, ale brak sprawdzenia (jak T-03 przed poprawką) nie.
- **Cudzysłowy w `--class=`.** W skrypcie Composera nazwę klasy w `--class=` daj w apostrofach, bo powłoka zjada ukośniki: `pest --mutate` tworzy wtedy 0 mutacji i pada z niewłaściwego powodu. (2026-12-21)
- **Stała klasy i wartość domyślna właściwości to „uncovered”.** Pest wybiera testy dla mutanta po pokryciu linii, a linia `private const int X = 5;` albo `public bool $flag = false;` nie ma pokrycia. Bramka bez `--covered-only` liczy takie mutanty jako niezabite (#98: 10 w `InquiryForm`). Wartość przenieś do kodu, który się wykonuje (zmienna lokalna, `mount()`), a test ma ją sprawdzić. (2026-12-24)
- **Rzutowanie, które zawsze jest równoważne, zastąp metodą z typem.** `private function people(): int { return (int) ...; }` w pliku z `strict_types`: bez rzutowania metoda zwraca tekst i PHP rzuca `TypeError`, więc mutant ginie w każdym teście. Rzutowanie na wartości, która już ma ten typ (`?int` z modelu), po prostu usuń. (2026-12-24)
- **Adres IP w teście Livewire.** `Livewire::withHeaders(['REMOTE_ADDR' => ...])` działa tylko przy pierwszym renderze: kolejne wywołania (`call('submit')`) nadpisują zmienne serwera. Adres dla każdego żądania ustawia `app()->rebinding('request', fn ($app, $request) => $request->server->set('REMOTE_ADDR', ...))` (`fromAddress()` w `InquiryFormTest`). (2026-12-24)
- **Czas przebiegu.** `InquiryController` i `InquiryForm` razem: 163 mutanty, lokalnie (16 procesów) 175 s całego `composer test:mutate`. Przy dokładaniu klasy do bramki sprawdź czas joba w CI wobec `timeout-minutes: 15`. (2026-12-24)
