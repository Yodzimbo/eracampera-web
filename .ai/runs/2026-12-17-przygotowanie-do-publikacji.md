# Przygotowanie strony do publikacji

- **Cele:** strona widoczna w wyszukiwarce, szybka i bezpieczna; drugi składnik logowania do panelu; lista braków przed publikacją (zgłoszenie #30; kryteria s00-1 do s00-8, s15-2, § 7).
- **Specyfikacja:** `.ai/specs/2026-12-17-przygotowanie-do-publikacji.md`

Status: in-progress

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
