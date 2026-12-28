# Publikacja strony

Lista na dzień, w którym strona trafia na serwer. Samo wdrożenie (skrypt, pierwsze wdrożenie, pułapki serwera) opisuje [`wdrozenie.md`](wdrozenie.md). Lista zbiera uwagi z zadań #22–#30.

Najpierw na serwerze: `php artisan site:check`. Polecenie wypisuje braki, które widać z aplikacji: ustawienia `.env` (także logi i adres Vanyard), dokumenty prawne bez zatwierdzenia, puste albo przykładowe dane w panelu, tekst roboczy na stronach z mapy witryny (s00-7) i zapytania, z których dane osobowe powinny już zniknąć. Kończy się błędem, dopóki coś znajduje. Wszystko poniżej sprawdza człowiek.

## 1. Przed wdrożeniem: treść i materiały

Robi obsługa w panelu albo właściciel. Pełna lista jest w `docs/design/kryteria-ekranow.md` § 7.

- [ ] Właściciele: ceny i terminy sezonów, minimum dób, limit km, zwierzęta, opłata serwisowa, ceny dodatków, dane firmy, telefony i adres. Dane z seederów są przykładowe.
- [ ] Prawnik: polityka prywatności i klauzula w formularzu zapytania (bez nich strona nie startuje, D74), ogólne warunki najmu z progami rezygnacji, wzór umowy, regulamin serwisu, polityka cookies. Obsługa wkleja zatwierdzone teksty w panelu i oznacza je jako zatwierdzone.
- [ ] Polityka cookies wspomina o porównaniu kamperów zapamiętanym w przeglądarce i o stronach zapisanych do działania bez sieci (uwaga dla prawnika).
- [ ] Zdjęcia: własne zdjęcia obu modeli, zdjęcia strony głównej z potwierdzoną licencją, większe rzuty, dane i zdjęcia Baron 65. Obsługa dodaje je w panelu.
- [ ] Logo w SVG. Po nim podmiana ikon w `public/icons/` (ikona na telefonie i w karcie przeglądarki).
- [ ] Klasy `baron-573` i `baron-65` są założone w Vanyard (D84).

## 2. Serwer

- [ ] HTTPS i przekierowanie z `www` na adres bez `www` (ustawienie serwera, nie aplikacji).
- [ ] `.env` produkcji: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` z `https://`, własne `APP_KEY` i hasło bazy, `SESSION_SECURE_COOKIE=true`. `SEARCH_INDEXING` i `SERVICE_WORKER` w produkcji są domyślnie włączone; nie wpisuj `false`.
- [ ] Maile: `MAIL_MAILER` inny niż `log` (log zapisałby dane klientów), dane serwera poczty i `MAIL_FROM_ADDRESS` w domenie firmy.
- [ ] Vanyard: `VANYARD_ENDPOINT` z `https://`, `VANYARD_SECRET`, `VANYARD_TEST=false`. Na adres bez `https://` strona nie wyśle zapytania, także w trybie testowym.
- [ ] Kolejka: stale działający `php artisan queue:work` (np. Supervisor), który wstaje po awarii i po restarcie serwera. Bez niego zapytania nie idą do Vanyard, a maile nie wychodzą.
- [ ] Harmonogram: `php artisan schedule:run` co minutę z crona. Co noc usuwa dane osobowe z zapytań po 90 dniach i nieudane zadania kolejki (`failed_jobs`) starsze niż 90 dni. Gdy cron nie działa, `site:check` pokazuje zapytania, z których dane powinny już zniknąć.
- [ ] Logi: `LOG_STACK=daily` (albo `LOG_CHANNEL=daily`) i `LOG_DAILY_DAYS` od 1 do 90. `LOG_DAILY_DAYS` to liczba plików dziennych, a nie dni: plik powstaje tylko w dniu, w którym coś zapisano. Dlatego w cronie dodaj też codziennie, z katalogu aplikacji: `find storage/logs -maxdepth 1 -type f -name 'laravel*.log' -mtime +86 -delete`. Usuwa tylko pliki logów, najpóźniej 90 dni po wpisie. Po przejściu na `daily` usuń stary `storage/logs/laravel.log`, bo `daily` go nie czyści.
- [ ] Serwer pośredni: jeśli przed aplikacją stoi pośrednik (load balancer, Cloudflare), dodaj jego adresy jako zaufane (`trustProxies` w `bootstrap/app.php`). Inaczej limit zapytań liczy wszystkich klientów jako jeden adres IP, a aplikacja nie widzi HTTPS.
- [ ] PHP: `expose_php = Off`, żeby odpowiedzi nie miały nagłówka `X-Powered-By` z wersją PHP.
- [ ] Pliki statyczne (`/build`, `/storage`) podaje serwer WWW, więc to on dokłada im te same nagłówki bezpieczeństwa co aplikacja: `X-Content-Type-Options: nosniff`, `Permissions-Policy` i `Referrer-Policy`. Ustawia się je w konfiguracji serwera WWW (serwer opisuje `wdrozenie.md`). Po wdrożeniu sprawdź nagłówki odpowiedzi jednego pliku z `/build/assets/` i jednego z `/storage/`, np. w narzędziach deweloperskich przeglądarki (zakładka Sieć).
- [ ] Kopia zapasowa: baza, `storage/app/public` (zdjęcia) i `storage/app/private/legal` (wzór umowy w PDF). Raz odtwórz kopię na próbę.

## 3. Wdrożenie

- [ ] Wdrożenie skryptem z taga według `wdrozenie.md` § 1: paczka (`composer install --no-dev`, `npm run build`), `storage:link` i `migrate --force`.
- [ ] Teksty startowe (tylko przy pierwszym wdrożeniu, nie nadpisują zmian z panelu): `php artisan db:seed --class=FaqItemSeeder` i `php artisan db:seed --class=HandbookChapterSeeder`. Pozostałych seederów (`deploy.sh --seed`, `wdrozenie.md` § 2, punkt 4) przy publikacji dla klientów nie uruchamiaj: dają dane przykładowe do demo, a ceny, kampery i dane firmy obsługa wpisuje w panelu.
- [ ] Bez `php artisan optimize` i `config:cache`: PHP strony widzi inne ścieżki niż PHP w SSH (`wdrozenie.md` § 3).
- [ ] Konto obsługi: przy pierwszym logowaniu panel każe dodać aplikację z kodami (D121). Kody zapasowe trzymaj poza telefonem. Gdy zginą i telefon, i kody: `php artisan staff:reset-two-factor {email}`.
- [ ] `php artisan site:check` kończy się bez błędu.

## 4. Po wdrożeniu

- [ ] Wyślij próbne zapytanie z karty kampera i z szybkiego formularza: dociera do Vanyard, klient i firma dostają maile.
- [ ] `/robots.txt` pokazuje `Disallow: /admin` i adres mapy witryny, `/sitemap.xml` ma wszystkie strony i kampery. Odpowiedzi nie mają nagłówka `X-Robots-Tag`.
- [ ] Działanie bez sieci: na Androidzie i na iPhonie otwórz stronę, potem Księgę Pokładową, włącz tryb samolotowy i otwórz Księgę jeszcze raz. Księga to obiecuje, więc to musi działać przed publikacją.
- [ ] Pomiar Lighthouse w trybie telefonu z ostatecznym zdjęciem głównym: strona główna, karta kampera, `/zapytanie`, Księga. Cel: LCP do 2,5 s, CLS do 0,1. Lokalny pomiar z 18.12 dał na głównej 3,7 s przez zastępcze zdjęcie (dziennik `.ai/runs/2026-12-17-przygotowanie-do-publikacji.md`).
- [ ] Strona i mapa witryny dodane w Google Search Console.
