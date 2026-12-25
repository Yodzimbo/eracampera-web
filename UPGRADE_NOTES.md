# Instrukcje aktualizacji

Każda wersja ma tu sekcję, gdy aktualizacja wymaga czegoś więcej niż zwykłego wdrożenia skryptem z `docs/wdrozenie.md` § 1. Sekcja opisuje zmiany niezgodne wstecznie (zob. `BACKWARD_COMPATIBILITY.md`), polecenia migracji i sposób cofnięcia.

# 0.1.2 (2026-12-25)

Wystarcza zwykłe wdrożenie (`docs/wdrozenie.md` § 1), ale migracja zmienia treści w bazie i nie da się jej cofnąć.

## Teksty o gazie i ubezpieczeniu (PR 157)

- **Co się zmieniło:** migracja `2026_12_25_120000_correct_gas_and_insurance_texts` podmienia w stronach, FAQ, Księdze i liście „w cenie” zdania w pierwotnym brzmieniu o jeździe z otwartym gazem i zakresie polisy.
- **Przed wdrożeniem:** kopia tabel `pages`, `faq_items`, `handbook_chapters` i `included_items`.
- **Migracja:** `php artisan migrate`. Tekstów zmienionych w panelu nie rusza: po wdrożeniu przejrzyj je ręcznie (gaz, OC, AC, assistance).
- **Cofnięcie:** `down()` jest celowo puste. Poprzednie teksty wracają tylko z kopii tabel.

# 0.1.0 (2026-12-22)

Pierwsza wersja. Wcześniejszego wydania nie ma, więc nie ma też z czego aktualizować: serwer stawia się od zera według `docs/wdrozenie.md` § 2 i listy `docs/publikacja.md`.

Instalacje zbudowane z `main` przed tą wersją (lokalne i testowe) wymagają trzech kroków.

## 1. Usunięta kolumna `seasons.dates_label` (PR 52)

- **Co się zmieniło:** migracja `2026_12_18_081558_drop_dates_label_from_seasons_table` usuwa nieużywaną kolumnę z tabeli `seasons`. Kod ani panel jej nie czytały.
- **Migracja:** `php artisan migrate`.
- **Cofnięcie:** `php artisan migrate:rollback --path=database/migrations/2026_12_18_081558_drop_dates_label_from_seasons_table.php` cofa tylko tę migrację, także gdy po niej przyszły inne (samo `--step=1` cofnęłoby ostatnią wykonaną). Kolumna wraca pusta (`nullable`), wcześniejsze wartości nie wracają.

## 2. Adres Vanyard tylko z `https://` (PR 104, #91)

- **Co się zmieniło:** klient Vanyard nie wysyła zapytania na adres bez `https://`, także przy `VANYARD_TEST=true`. Takie zapytanie dostaje stan „Błąd do sprawdzenia” z komunikatem o HTTPS, a w logu jest numer zgłoszenia. `php artisan site:check` zgłasza adres bez HTTPS przy `VANYARD_TEST=false`.
- **Migracja:** ustaw `VANYARD_ENDPOINT` na adres z `https://`. Lokalny Vanyard pod `http://localhost` przestaje dostawać zapytania: wystaw go pod HTTPS albo sprawdzaj wysyłkę testami (`Http::fake()`).
- **Zapytania, które w tym czasie dostały błąd:** po poprawieniu adresu w panelu (Zapytania) włącz filtr „Do wysłania ponownie” i przy każdym zapytaniu kliknij „Wyślij ponownie”.
- **Cofnięcie:** brak. To zabezpieczenie danych osobowych (model zagrożeń, T-11); bez HTTPS dane klienta szłyby otwartym tekstem.

## 3. Nowe punkty w `site:check` (PR 104, #91)

- **Co się zmieniło:** `php artisan site:check` kończy się błędem, gdy kanał logów nie rotuje plików, gdy retencja logów jest poza zakresem 1–90 plików albo gdy w bazie są zapytania starsze niż 91 dni bez anonimizacji. Harmonogram czyści `failed_jobs` starsze niż 90 dni (codziennie o 3:00 czasu polskiego).
- **Migracja:** ustawienia logów i zadanie crona usuwające stare pliki logów według `docs/publikacja.md` § 2; `schedule:run` co minutę (było wymagane już wcześniej).
- **Cofnięcie:** `site:check` tylko sprawdza i niczego nie zmienia. Czyszczenie `failed_jobs` usuwa wpisy trwale: usuniętych nie da się odzyskać, a wyłączenie wymaga usunięcia wiersza `queue:prune-failed` z `routes/console.php` (dane osobowe w nieudanych zadaniach zostałyby wtedy dłużej niż 90 dni).
