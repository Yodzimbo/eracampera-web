# EraCampera: strona wypożyczalni kamperów

Strona wypożyczalni kamperów EraCampera z Kamieńca Wrocławskiego: kampery, cennik, warunki najmu i formularz zapytania. Ma działać szybko na telefonie, dać się zainstalować jako aplikacja (PWA) i mieć własny CMS.

## Stan

Początek prac: szkielet z panelem, pierwszy przykład (sezony i ceny: panel `/admin`, strona `/cennik`) oraz zatwierdzone (16.12.2026) makiety i kryteria ekranów.

- Brief: [`.ai/specs/product-brief.md`](.ai/specs/product-brief.md)
- Wygląd, mapy i kryteria: [`docs/design/`](docs/design/README.md)
- Standardy kodu: [`.ai/specs/engineering-standards.md`](.ai/specs/engineering-standards.md)
- Klikalny prototyp: [`prototypes/makiety/`](prototypes/makiety/README.md)
- Lista na dzień publikacji: [`docs/publikacja.md`](docs/publikacja.md)

## Zakres

- Strony z treścią zarządzaną w CMS: strona główna, kampery, porównanie, cennik, FAQ, poradnik dla najemców, dokumenty.
- Formularz zapytania o termin. Zapytania trafiają do osobnej aplikacji, która prowadzi flotę i rezerwacje.
- Poza zakresem: kalendarz dostępności i rezerwacja online.

## Technologie

- Laravel 13, PHP 8.5
- Filament 5 (panel), Livewire 4
- Blade i Tailwind CSS 4, budowanie przez Vite
- PostgreSQL 17
- Pest, Larastan, Pint

Projekt powstaje od zera jako nowy serwis; zastąpi dotychczasową stronę na WordPressie.

## Uruchomienie

Potrzebne: PHP 8.5 z rozszerzeniami mbstring, xml, curl, intl, zip, gd, exif, pgsql i pcov, Composer, Node.js 22, Docker.

Na Ubuntu brakujące rozszerzenia: `sudo apt install php8.5-pgsql php8.5-pcov`.

```sh
git clone https://github.com/Yodzimbo/eracampera-web.git
cd eracampera-web
docker compose up -d --wait   # PostgreSQL, także baza do testów
composer setup
php artisan db:seed           # konto i dane przykładowe
composer dev
```

- Strona: <http://localhost:8000>
- Panel: <http://localhost:8000/admin>, konto `obsluga@example.com`, hasło `password`. Powstaje tylko w środowisku lokalnym.

- Zdjęcia z panelu są w `storage/app/public`. Link do nich tworzy `composer setup`; w starszej kopii projektu uruchom raz `php artisan storage:link`.
- Serwer musi przyjmować pliki do 10 MB: `upload_max_filesize` co najmniej `10M`, `post_max_size` co najmniej `12M`, `memory_limit` co najmniej `256M`. Lokalnie zwykle wystarcza domyślne 2 MB, bo panel zmniejsza zdjęcia przed wysłaniem.
- Działanie bez sieci (Księga, kontakt i odwiedzone strony) jest włączone na produkcji i wymaga HTTPS. Lokalnie włącza je `SERVICE_WORKER=true` w `.env`; używaj wtedy osobnego portu, bo skrypt obejmuje wszystko pod tym samym adresem. Na produkcji `SERVICE_WORKER=false` to wyłącznik awaryjny.
- Zapytania idą do Vanyard z kolejki. Lokalnie kolejkę uruchamia `composer dev`, na serwerze musi stale działać `php artisan queue:work`. Adres i klucz są w `.env` (`VANYARD_ENDPOINT`, `VANYARD_SECRET`); adres musi zaczynać się od `https://`, także lokalnie i przy `VANYARD_TEST=true`, inaczej zapytanie nie wyjdzie; `VANYARD_TEST=true` oznacza wysyłki jako testowe, więc na produkcji ustaw `false`. Po zmianie kodu albo klucza uruchom `php artisan queue:restart`. Bez adresu i klucza zapytanie zostaje w panelu jako „Błąd do sprawdzenia”.
- Z tej samej kolejki wychodzą maile: kopia zapytania na adres z „Danych firmy” w panelu i potwierdzenie do klienta. Lokalnie trafiają do `storage/logs/laravel.log`. Na serwerze ustaw `MAIL_MAILER` (nie `log`, bo zapisuje dane klientów), dane serwera poczty i `MAIL_FROM_ADDRESS`.
- Dane osobowe z zapytań znikają po 90 dniach: codziennie o 3:00 robi to `php artisan inquiries:anonymize`, a `queue:prune-failed` usuwa nieudane zadania kolejki starsze niż 90 dni. Na serwerze co minutę musi działać `php artisan schedule:run`; gdy nie działa, pokaże to `php artisan site:check`.

Jeśli port 5432 jest zajęty, zmień `DB_PORT` w `.env` i uruchom bazę ponownie. `docker compose down` zatrzymuje bazę i zostawia dane.

## Sprawdzanie

```sh
composer test           # testy
composer coverage       # testy z pokryciem, wymagane 100%
composer test:mutate    # testy mutacyjne kodu potwierdzenia zapytania, wymagane 100%
composer lint           # styl i analiza kodu
bash .github/scripts/tokens.sh   # kolory i rozmiary tylko z tokenów

npx playwright install chromium   # raz, przed pierwszym testem w przeglądarce
npm run build
composer test:browser   # testy w przeglądarce
```

Te same sprawdzenia uruchamia GitHub dla każdego pull requesta (`.github/workflows/ci.yml`).

## Prawa

Kod, treści i zdjęcia należą do ich właścicieli. Repozytorium jest publiczne, ale nie ma licencji open source.

## Jak pracujemy

- [`SDLC.md`](SDLC.md): droga zmiany od zgłoszenia do scalenia
- [`CODE_REVIEW.md`](CODE_REVIEW.md): zasady przeglądu kodu
- [`BACKWARD_COMPATIBILITY.md`](BACKWARD_COMPATIBILITY.md): czego nie zmieniamy bez opisanej drogi
- [`AGENTS.md`](AGENTS.md): instrukcje dla agentów
- [Plan budowy strony](https://github.com/Yodzimbo/eracampera-web/issues/31)
