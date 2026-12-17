# Przygotowanie strony do publikacji

- **Data:** 2026-12-17
- **Zgłoszenie:** #30
- **Kryteria:** s00-1 do s00-8, s15-2; `docs/design/kryteria-ekranow.md` § 7; `docs/design/mapa-witryny.md` § 1; `engineering-standards.md` § 2 i § 3
- **Decyzje:** D121 (drugi składnik to aplikacja z kodami), D122 (bez przekierowań starych adresów)

## 📝 TLDR

Strona jest gotowa do wyszukiwarki i bezpieczna, zanim trafi na serwer. Wyszukiwarka dostaje mapę witryny i tylko strony przeznaczone dla klientów. Do panelu loguje się hasłem i kodem z aplikacji w telefonie. Polecenie `php artisan site:check` pokazuje, czego jeszcze brakuje do publikacji. Hosting i samo wdrożenie są poza zakresem.

## 📝 Wyszukiwarka

| Co | Jak |
|---|---|
| `/sitemap.xml` | Składa ją serwer: strony z kolumną „tak” w mapie witryny § 1, aktywne kampery i tylko zatwierdzone dokumenty prawne. Bez PDF umowy, porównania, potwierdzenia, `/offline` i adresów z parametrami. |
| `/robots.txt` | Składa go serwer zamiast pliku w `public/`. Gdy strona ma być widoczna: `Disallow: /admin` i adres mapy witryny. W przeciwnym razie `Disallow: /`. |
| Widoczność | Nowe ustawienie `SEARCH_INDEXING`, domyślnie włączone tylko przy `APP_ENV=production`. Wyłączone dodaje nagłówek `X-Robots-Tag: noindex` do każdej odpowiedzi, więc wersja próbna nie trafi do wyszukiwarki. |
| Adres kanoniczny | Każda strona bez `noindex` ma `<link rel="canonical">` z pełnym adresem bez parametrów. `/kampery?typ=…` i `/zapytanie?kamper=…` wskazują wtedy adres bez parametru. |
| `noindex` | Bez zmian: porównanie, potwierdzenie, `/offline`, podgląd projektu dokumentu. Strona 404 ma status 404 (s15-2). |
| s00-8 | Jeden test przechodzi po wszystkich stronach z mapy witryny i sprawdza: jeden H1, tytuł i opis są, a tytuły się nie powtarzają. |

**Przekierowania 301:** nie robimy (D122). Strona na WordPressie nie była publiczna, więc wyszukiwarka nie zna żadnego starego adresu. Przekierowanie z `www` na adres bez `www` ustawia się na serwerze przy wdrożeniu.

## 📝 Logowanie do panelu (D121)

- Drugi składnik jest obowiązkowy: kod z aplikacji w telefonie (TOTP, np. Google Authenticator). Filament ma to wbudowane, potrzebne paczki już są w projekcie.
- Przy pierwszym logowaniu po zmianie panel każe dodać aplikację, zanim pokaże cokolwiek innego.
- 8 kodów zapasowych do jednorazowego użycia, gdy telefon zginie. Nowe kody i zmianę aplikacji obsługa robi na stronie „Profil”.
- Gdy zginą i telefon, i kody: `php artisan staff:reset-two-factor {email}` na serwerze kasuje drugi składnik tego konta. Przy następnym logowaniu trzeba go dodać od nowa.
- Migracja dodaje do `users` dwie kolumny `text`, `nullable`: `app_authentication_secret` i `app_authentication_recovery_codes`. Obie są szyfrowane w modelu. Wycofanie usuwa kolumny.
- Limit prób logowania zostaje wbudowany w Filament.

## 📝 Bezpieczeństwo

- **Nagłówki w każdej odpowiedzi:** `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `X-Frame-Options: SAMEORIGIN`, `Permissions-Policy` bez kamery, mikrofonu i lokalizacji, a CSP tylko z `frame-ancestors 'self'; base-uri 'self'; object-src 'none'; form-action 'self'`. Pełnego CSP dla skryptów nie dajemy, bo Livewire i Alpine wymagałyby wtedy wersji bez `eval`. `Strict-Transport-Security` (rok, bez `preload`) tylko przy połączeniu HTTPS.
- **Przegląd:** lista `engineering-standards.md` § 2 przejrzana punkt po punkcie na całym kodzie, wynik w dzienniku zadania. `composer audit` i `npm audit` bez znanych podatności.
- **Ustawienia produkcji** sprawdza `site:check` (niżej).

## 📝 Szybkość

- Pomiar: Lighthouse w trybie telefonu na wersji zbudowanej `npm run build`, dla strony głównej, karty kampera, `/zapytanie` i Księgi. Wynik w dzienniku zadania.
- Poprawiamy to, co pomiar pokaże. Już wiadomo: krój pisma pobiera się dwa razy (woff2 i woff), więc zostaje sam woff2. Zdjęcie, które jest największym elementem ekranu, ma `fetchpriority="high"`, a każde zdjęcie podany rozmiar.
- Cel to LCP do 2,5 s i CLS do 0,1 na telefonie. Lokalny pomiar tylko go przybliża. Ostateczny pomiar odbywa się na serwerze z HTTPS po wdrożeniu (`docs/publikacja.md`).

## 📝 Sprawdzenie przed publikacją

`php artisan site:check` wypisuje każdy brak i kończy się błędem, jeśli jakiś znajdzie:

- tekst roboczy na stronach z mapy witryny: `__X__`, „do potwierdzenia”, „do decyzji”, „szkic” (s00-7);
- dokument prawny bez zatwierdzenia; polityka prywatności jest konieczna (D74);
- `APP_DEBUG` włączone, `APP_URL` bez HTTPS, maile przez `log` albo `array`, kolejka `sync`, `VANYARD_TEST` włączone, `SEARCH_INDEXING` wyłączone, ciasteczko sesji bez `secure`.

Tego, czego nie widać z aplikacji (cron, stale działająca kolejka, kopia zapasowa, próba w trybie samolotowym na telefonie), polecenie nie sprawdza. To jest w liście `docs/publikacja.md` razem z resztą uwag do wdrożenia z poprzednich zadań. Punkty z § 7 kryteriów zamyka właściciel; polecenie pokazuje tylko te, które da się sprawdzić w danych.

## 📝 Poza zakresem

- Wybór hostingu, wdrożenie, przekierowanie `www`, prawdziwy pomiar na serwerze: faza 24.
- Baner cookies (L21) i podgląd linku w komunikatorach (Open Graph).
- Usunięcie kolumny `seasons.dates_label`: osobny mały PR.

## 📝 Risks & Impact Review

| Ryzyko | Skutek | Zabezpieczenie |
|---|---|---|
| Obsługa traci telefon i kody zapasowe | brak wejścia do panelu | `staff:reset-two-factor` na serwerze |
| Ktoś zapomni włączyć `SEARCH_INDEXING` | strona niewidoczna w Google | domyślnie włączone w produkcji; `site:check` zgłasza wyłączone |
| Nagłówek ramek zablokuje podgląd w panelu | podgląd dokumentu nie działa | `SAMEORIGIN`, nie `DENY`; test przeglądarki panelu |
| Wersja próbna na serwerze trafi do wyszukiwarki | podwójna treść w Google | `X-Robots-Tag` i `Disallow: /` poza produkcją |

## 📝 Resolved assumptions

- Przekierowań nie ma, bo nie ma starych adresów (D122).
- Mapa witryny bez daty zmiany (`lastmod`): mała strona, a zła data szkodzi bardziej niż jej brak.
- Własne polecenie zamiast paczki do mapy witryny: kilkanaście adresów, bez nowej zależności.

## 📋 Implementation Plan

1. Wyszukiwarka: `SEARCH_INDEXING`, `/robots.txt`, `/sitemap.xml`, adres kanoniczny, `X-Robots-Tag`; testy s00-8 i mapy witryny.
2. Logowanie: migracja, model, panel z wymaganym drugim składnikiem i profilem, `staff:reset-two-factor`; testy panelu i polecenia.
3. Nagłówki bezpieczeństwa i przegląd § 2; `composer audit`, `npm audit`.
4. Szybkość: pomiar, krój pisma, priorytet zdjęć; ponowny pomiar.
5. `site:check` i `docs/publikacja.md`; test przeglądarki s00-1 dla wszystkich stron przy 320, 360, 390 i 1440 px.
