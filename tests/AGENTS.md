# Testy

- Naprawiając błąd, najpierw napisz test, który go pokazuje, potem poprawkę.
- `tests/Feature/`: zachowanie strony i panelu (wzór: `tests/Feature/Pages/PricingTest.php`, `tests/Feature/Filament/SeasonResourceTest.php`). Testy stron podają numery kryteriów z `docs/design/kryteria-ekranow.md`.
- `tests/Browser/`: ważne ścieżki użytkownika i dostępność (`tests/Browser/AccessibilityTest.php` obejmuje każdą stronę z listy publicznych adresów). Uruchamiasz je po `npm run build`: `composer test:browser`.
- Pomiar axe (`assertNoAccessibilityIssues`) zaczynaj od `visitForAudit()` z `tests/Pest.php`: przeglądarka bez przejść i animacji, więc axe widzi kolory końcowe (#65).
- Pojedynczy plik albo test: `vendor/bin/pest --compact <ścieżka>` albo `--filter=<nazwa>`. Całość: `composer test`; pokrycie: `composer coverage` (próg 100%).
- Dane zmyślone, adresy w domenie `example.com`. Modele z fabryk.
- Test kontroli dostępu sprawdza ścieżkę pozytywną, odmowę odczytu i odmowę zapisu cudzych danych, razem ze stanem danych po próbie. Odmowa liczy się tylko wtedy, gdy w tym samym teście to samo żądanie z uprawnionego konta przechodzi (wzór: `tests/Feature/Filament/StaffBoundaryTest.php`).
- Nowy scenariusz testu integracyjnego (przypadek brzegowy, negatywny, idempotencja) ma opis w `.ai/qa/<obszar>/<obszar>-<numer>-<opis>.md` z linkiem do testu; wzór i 15 zasad: `.ai/skills/om-integration-tests/SKILL.md`.
