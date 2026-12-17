# Przygotowanie strony do publikacji

- **Cele:** strona widoczna w wyszukiwarce, szybka i bezpieczna; drugi składnik logowania do panelu; lista braków przed publikacją (zgłoszenie #30; kryteria s00-1 do s00-8, s15-2, § 7).
- **Specyfikacja:** `.ai/specs/2026-12-17-przygotowanie-do-publikacji.md`

Status: in-progress

## Wpisy

2026-12-17. Specyfikacja i krok 1: `/sitemap.xml` i `/robots.txt` składa serwer (`SitemapPages`, `SearchEngineController`), adres kanoniczny bez parametrów, `SEARCH_INDEXING` z nagłówkiem `X-Robots-Tag` poza produkcją.
Przekierowań starych adresów nie ma (D122): WordPress pod eracampera.pl był tylko za hasłem. Strona 404 dostała `noindex`, żeby nie wskazywała siebie jako adresu kanonicznego.
Test s00-8 idzie po wszystkich adresach z mapy witryny na danych z seederów. Dalej: drugi składnik logowania do panelu.
