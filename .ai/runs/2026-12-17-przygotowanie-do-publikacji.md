# Przygotowanie strony do publikacji

- **Cele:** strona widoczna w wyszukiwarce, szybka i bezpieczna; drugi składnik logowania do panelu; lista braków przed publikacją (zgłoszenie #30; kryteria s00-1 do s00-8, s15-2, § 7).
- **Specyfikacja:** `.ai/specs/implemented/2026-12-17-przygotowanie-do-publikacji.md`

Status: done

## Wpisy

2026-12-17. Specyfikacja i krok 1: `/sitemap.xml` i `/robots.txt` składa serwer (`SitemapPages`, `SearchEngineController`), adres kanoniczny bez parametrów, `SEARCH_INDEXING` z nagłówkiem `X-Robots-Tag` poza produkcją.
Przekierowań starych adresów nie ma (D122): WordPress pod eracampera.pl był tylko za hasłem. Strona 404 dostała `noindex`, żeby nie wskazywała siebie jako adresu kanonicznego.
Test s00-8 idzie po wszystkich adresach z mapy witryny na danych z seederów. Dalej: drugi składnik logowania do panelu.

2026-12-17. Krok 2: drugi składnik logowania do panelu jest obowiązkowy (D121): aplikacja z kodami i 8 kodów zapasowych, strona „Profil”, polecenie `staff:reset-two-factor {email}`.
Pułapka: wymagany drugi składnik przekierowuje każde konto bez aplikacji, więc stan `staff()` w fabryce ma od razu sekret. Konto z seedera go nie ma (`withoutTwoFactor()`), żeby lokalnie było widać dodawanie aplikacji.
Paczki do kodów (`pragmarx/google2fa`) Filament już miał, nowej zależności nie ma. Dalej: nagłówki bezpieczeństwa i przegląd.

2026-12-17. Krok 3: nagłówki bezpieczeństwa w każdej odpowiedzi (`SetSecurityHeaders`), HSTS tylko przy HTTPS. `composer audit` zgłosił świeżą podatność Guzzle (proxy z nagłówka), podniesiony z 8.8.0 do 8.8.1; `npm audit` czysty.
Przegląd § 2: znaleziona luka, podgląd dokumentu w panelu (własna trasa) wpuszczał konto bez dodanej aplikacji z kodami. Dostał middleware Filamenta i test. Reszta § 2 bez uwag: tryb ścisły i polityka dla każdego zasobu, akcja `resend` sprawdza uprawnienie, `{!! !!}` tylko w mailach tekstowych, mapie witryny i ikonach z kodu, logi bez danych klientów, pliki z typem i limitem.
`.env.example` ma hasło `eracampera` do lokalnej bazy z `compose.yaml`; to nie sekret, ale `site:check` nie powinien go przepuścić. Dalej: szybkość.

2026-12-18. Krok 4: pomiar Lighthouse (telefon, 3 próby, mediana) na `npm run build`, `APP_DEBUG=false` i lokalnym pośredniku z gzip, bo `php artisan serve` nie kompresuje. Przed: krój 16–18 plików, 160–184 kB na każdej stronie; LCP bez kompresji 6,2 / 4,5 / 2,3 / 3,0 s (główna, karta, zapytanie, Księga).
Przyczyna kroju: wtyczka `laravel-vite-plugin/fonts` (3.2.1) pisze osobne `@font-face` dla woff2 i woff tego samego zakresu znaków, więc przeglądarka pobiera oba, a do tego wstępnie pobiera wszystkie 10 plików woff2. Zastąpiona własnymi regułami w `resources/css/fonts.css` (pliki woff2 z Bunny w `resources/fonts/albert-sans/` z licencją OFL); wstępnie pobierana jest tylko grubość 400.
Po (z kompresją): główna LCP 3,7 s, karta 2,5 s, zapytanie 2,1 s, Księga 1,5 s; CLS 0 wszędzie; krój 53–71 kB. Na głównej LCP trzyma zdjęcie hero (190 kB, zastępcze do czasu licencji). Na telefonie jest mocno przycięte, więc mniejsza wersja niewiele da; pomiar powtarzamy z ostatecznym zdjęciem na serwerze (`docs/publikacja.md`).

2026-12-18. Krok 5: `php artisan site:check` (`FindPublicationGaps`) wypisuje braki pogrupowane według miejsca poprawki i kończy się błędem: ustawienia `.env`, dokumenty bez zatwierdzenia, puste pola danych firmy i warunków najmu, brak sezonów i kamperów, tekst roboczy na stronach z mapy witryny (s00-7, strony składane przez jądro HTTP, bez skryptów). Poza specyfikacją doszły: adres Vanyard i klucz, nadawca maili z `example.com`, `SERVICE_WORKER` i hasło bazy z `.env.example`. Dane firmy z seedera („Przykładowa”, numery z zer) też są brakiem, bo inaczej przeszłyby jako wypełnione.
`docs/publikacja.md`: lista na dzień publikacji ze wszystkimi uwagami do wdrożenia z #22–#30. Test s00-1 (`AllPagesTest`) przechodzi po wszystkich stronach przy 320/360/390/1440 i szuka też elementów poza oknem, które nie leżą w karuzeli; sprawdzony na wstawionym szerokim akapicie.
Pułapka: trzy testy panelu w przeglądarce nie przechodziły od kroku 2 (wymagany kod z aplikacji), bo wtedy uruchomiłem tylko testy funkcji. Poprawione: konto z fabryki `staff()`, a logowanie hasłem wpisuje kod (panel sam wysyła formularz po szóstej cyfrze). Dalej: PR.

2026-12-18. Właściciel odebrał zmiany i zgodził się na scalenie PR 51 (`main` = `e2a6578`). Zadanie zamknięte, a z nim cały plan #31.
W CI raz nie przeszedł test PDF umowy w panelu (limit 15 s), po ponownym uruchomieniu przeszedł. Przy kolejnym razie podnieść mu limit. Wpis dodany w PR z usunięciem `seasons.dates_label`.
