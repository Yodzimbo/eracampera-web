# zapytanie-005: Wysyłka do Vanyard na granicy kodu 500, z pustym `id` i z kluczem spoza base64 nie gubi zapytania

- **Priorytet:** wysoki
- **Rodzaj:** graniczny
- **Źródło oczekiwanego wyniku:** `.ai/specs/implemented/2026-12-17-wysylka-do-vanyard.md` § „Zachowanie” (tabela: `5xx` to ponawianie, odpowiedź bez identyfikatora to błąd do sprawdzenia) i „Resolved assumptions” (inne `5xx` niż `503` jak `503`); `.ai/specs/engineering-standards.md` § „Zapytanie nie może zginąć”, pkt 3–4; kryteria srv-3, srv-4, srv-11 w `docs/design/kryteria-ekranow.md`; zgłoszenie #97
- **Test:** [`tests/Feature/Jobs/SendInquiryToVanyardTest.php`](../../../tests/Feature/Jobs/SendInquiryToVanyardTest.php), testy „srv-3, #97: od kodu 500 wysyłka wraca do kolejki, a 499 czeka na obsługę”, „odpowiedź urwana w połowie liczy się według kodu” (500 i 499), „srv-4: błąd integracji nie jest ponawiany i czeka na obsługę” (200 i 201 z pustym `id`), „srv-11: bez adresu albo poprawnego klucza nic nie wysyła” (`whsec_YWJj!!`)
- **Uruchomienie:** `vendor/bin/pest --compact tests/Feature/Jobs/SendInquiryToVanyardTest.php --filter='srv-3|srv-4|srv-11|urwana'`

## Given
Zapytanie klienta czeka w kolejce na wysyłkę do Vanyard.

## When
Vanyard odpowiada kodem 500 albo 499, odpowiada 200 lub 201 z pustym polem `id`, albo klucz podpisu w konfiguracji serwera ma znaki spoza base64.

## Then
- 500 (także w odpowiedzi urwanej w połowie): stan „Ponawianie”, zadanie wraca do kolejki po minucie.
- 499: stan „Błąd do sprawdzenia”, bez kolejnej próby.
- 200 albo 201 z `{"id": ""}`: stan „Błąd do sprawdzenia” z komunikatem „Odpowiedź bez identyfikatora zgłoszenia.”, numer zgłoszenia Vanyard zostaje pusty, bez kolejnej próby.
- Klucz `whsec_YWJj!!`: nic nie wychodzi, stan „Błąd do sprawdzenia” z komunikatem o braku poprawnego klucza.

## Kroki
| Krok | Działanie | Oczekiwany wynik |
|---|---|---|
| 1 | Vanyard (podstawiony w teście) odpowiada 500 | zapytanie „Ponawianie”, kod 500, zadanie wraca do kolejki za 60 s |
| 2 | Vanyard odpowiada 499 | zapytanie „Błąd do sprawdzenia”, kod 499, zadanie nie wraca do kolejki |
| 3 | Vanyard odpowiada 200 albo 201 z `{"id": ""}` | „Błąd do sprawdzenia”, komunikat „Odpowiedź bez identyfikatora zgłoszenia.”, `vanyard_id` puste, jedna próba |
| 4 | Klucz `VANYARD_SECRET` to `whsec_YWJj!!` | żadnego żądania do Vanyard, „Błąd do sprawdzenia”, komunikat „Brak adresu albo poprawnego klucza…” |

## Przypadki brzegowe
- Klucz `whsec_YWJj!!` bez ścisłego dekodowania base64 dałby poprawny klucz `abc`. Wcześniejszy przypadek `whsec_!!!` tego nie pilnuje, bo luźne dekodowanie daje pusty napis, a ten i tak jest odrzucany.
- Testy mutacyjne (`--class='App\Integrations\Vanyard\HttpVanyardClient'`) zabijają mutanty warunków `>= 500`, `!== ''` i `strict: true`. Pozostałe drobne i równoważne mutanty tego pliku są poza zakresem #97.
