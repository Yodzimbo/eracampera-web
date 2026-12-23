# Wdrożenie

Jak wersja z taga trafia na serwer. Środowisko demo stoi na hostingu współdzielonym home.pl, za basic auth i z `noindex`. Lista na dzień publikacji jest w [`publikacja.md`](publikacja.md), a wydanie wersji (tag, GitHub Release) opisuje [`wydania.md`](wydania.md). Wdraża właściciel albo agent na jego wyraźne polecenie.

Proces nie obejmuje wycofania wersji ani migracji na żywych danych. Przed publikacją dla klientów trzeba go uzupełnić o kopię zapasową bazy przed migracją.

## 1. Kolejna wersja

```bash
bash .github/scripts/deploy.sh v0.1.2 --dry-run   # pokazuje, co rsync zmieni; niczego nie zmienia na serwerze
bash .github/scripts/deploy.sh v0.1.2
```

Skrypt:

1. Buduje paczkę z taga, a nie z bieżącej gałęzi: `git archive`, `composer install --no-dev --optimize-autoloader`, `npm ci`, `npm run build`. Serwer nie ma Node, a Composer na nim nie jest potrzebny.
2. Włącza tryb przerwy (`artisan down`).
3. Wysyła paczkę rsynkiem z `--delete-after`. Nie wysyła i nie kasuje na serwerze: konfiguracji środowiska, `storage`, `public/storage`, testów, dokumentacji i narzędzi deweloperskich. Z `prototypes/` idą tylko zdjęcia zastępcze, których potrzebują seedery. Każdy inny plik w katalogu aplikacji, którego nie ma w paczce, rsync kasuje, więc niczego nie zostawiaj tam ręcznie. Katalog aplikacji dostaje prawa `755`.
4. Zakłada katalogi `storage` i dowiązanie `public/storage`, uruchamia `migrate --force`, czyści skompilowane widoki i wyłącza tryb przerwy.
5. Pokazuje wynik `site:check`. W demo zostają oczekiwane braki: maile do logu, kolejka `sync`, testowy Vanyard, brak indeksowania, niezatwierdzone dokumenty prawne i przykładowe dane.

Gdy coś się nie uda, skrypt kończy się błędem, a strona zostaje w trybie przerwy. Po naprawie wdroż jeszcze raz albo zdejmij przerwę ręcznie w katalogu aplikacji: `cd public_html/eracampera && /usr/local/bin/php artisan up`. Skrypt podaje to polecenie w komunikacie o błędzie. Przerwanie skryptu (Ctrl+C, zerwane połączenie) też zostawia przerwę, ale bez komunikatu.

Ustawienia serwera są poza repozytorium, w `~/.config/eracampera-deploy/deploy.conf`:

```bash
DEPLOY_TARGET=użytkownik@host
DEPLOY_SSH="ssh -i $HOME/.config/eracampera-deploy/klucz -o IdentitiesOnly=yes -p 22222"
DEPLOY_PATH=public_html/eracampera
DEPLOY_PHP=/usr/local/bin/php
```

`DEPLOY_SSH` jest dzielony na słowa na spacjach, bez obsługi cudzysłowów, więc ścieżki w nim nie mogą mieć spacji. Klucz SSH jest osobny dla wdrożeń, a jego publiczną część dodaje się w panelu home.pl.

## 2. Pierwsze wdrożenie

Robi się raz, przed pierwszym uruchomieniem skryptu.

1. **Panel home.pl.** PHP strony 8.5, z rozszerzeniami `pdo_pgsql`, `intl`, `gd` i `exif` (wymaga go `composer.json`). Baza PostgreSQL: zakłada ją właściciel i sam ustala hasło. W ustawieniach SSL włącza wymuszenie HTTPS.
2. **`public_html/.htaccess`.** Blokuje pliki zaczynające się od `.ht`. Żądania po HTTP od razu przekierowuje na HTTPS, przed basic auth, żeby hasło nie szło otwartym tekstem: samo wymuszenie HTTPS w panelu tego nie robi. Basic auth działa tylko po HTTPS, z wyjątkiem `/.well-known/` (walidacja SSL). Wszystkie żądania przepisuje na `eracampera/public/`, a bezpośrednie wejście w `/eracampera/...` daje 403. Kopia na serwerze: `~/wp-archiwum-2026-12-22/`.
3. **Konfiguracja środowiska** w katalogu aplikacji: szablon bez sekretów leży w `~/srodowisko-demo.txt`. Właściciel kopiuje go, wpisuje hasło bazy i generuje klucz: `/usr/local/bin/php artisan key:generate --force`. W demo: `APP_ENV=production`, `APP_DEBUG=false`, `SEARCH_INDEXING=false`, `VANYARD_TEST=true`, `MAIL_MAILER=log`, `QUEUE_CONNECTION=sync`, `SESSION_SECURE_COOKIE=true`, `LOG_STACK=daily`.
4. **Wdrożenie z treściami startowymi:** `bash .github/scripts/deploy.sh <tag> --seed`. `--seed` uruchamia seedery z `DatabaseSeeder` (sezony, dodatki, FAQ, Księga, dane firmy, kampery, strony) bez konta obsługi. Przy kolejnych wersjach go nie podawaj. To zestaw dla demo; przy publikacji dla klientów tylko teksty startowe (`publikacja.md` § 3).
5. **Konto obsługi** (właściciel, w swojej sesji SSH, z katalogu aplikacji). Nie używaj `make:filament-user`: serwer blokuje `stty`, więc pytania o dane przekłamują hasło, a konto i tak nie dostaje `is_staff`. Zamiast tego:

   ```bash
   /usr/local/bin/php artisan tinker --execute '$u = new App\Models\User(["name" => "Imię", "email" => "adres@example.com"]); $u->is_staff = true; fwrite(STDOUT, "Hasło: "); $u->password = rtrim(fgets(STDIN), "\r\n"); $u->save(); echo "Zapisane", PHP_EOL;'
   ```

   Hasło będzie widoczne na ekranie, ale nie trafia do historii powłoki. Przy pierwszym logowaniu panel każe dodać aplikację z kodami; kody zapasowe trzymaj poza telefonem.
6. **Sprawdzenie** w przeglądarce, po zalogowaniu do basic auth: strona główna, karta kampera, `/zapytanie`, `/admin`. `/eracampera/artisan` daje 403, a `http://` przekierowuje na `https://`.

## 3. Pułapki home.pl

- W interaktywnej sesji SSH `php` to nakładka hostingu, która każe wybrać `php52-cli`…`php83-cli`. Używaj pełnej ścieżki `/usr/local/bin/php` (CLI PHP 8.6, zgodne z PHP strony 8.5). Skrypt robi to przez `DEPLOY_PHP`.
- PHP strony działa w chroocie z innymi ścieżkami niż PHP w SSH. Nie uruchamiaj `optimize`, `config:cache` ani `route:cache`: zapisane w pamięci podręcznej ścieżki z SSH nie zadziałają na stronie.
- Brak crona i stale działającej kolejki. W demo kolejka to `sync`, a nocne czyszczenie danych osobowych po 90 dniach nie działa. Demo nie przyjmuje prawdziwych zapytań, ale przed publikacją dla klientów trzeba to rozwiązać (`publikacja.md` § 2).
- Długie operacje przerywają się razem z sesją SSH, a `nohup` jest zablokowany. Rsync można bezpiecznie powtórzyć.
- Pliki z `git archive` mają datę commita, czyli zwykle starszą niż skompilowane widoki Blade. Dlatego skrypt czyści widoki po każdym wdrożeniu.
