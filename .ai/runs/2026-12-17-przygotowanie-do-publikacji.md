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
