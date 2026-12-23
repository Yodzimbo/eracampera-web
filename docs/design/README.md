# Projekt strony: co tu jest

| Plik | Co opisuje |
|---|---|
| `tokens.css` | kolory, pisma, odstępy (Tailwind 4) |
| `tokeny.md` | skąd są tokeny, gdzie ich używać, policzony kontrast |
| `komponenty.md` | każdy komponent strony: do czego i kiedy go nie używać |
| `zasady-strony.md` | zasady wyglądu i układu, obowiązują w każdym widoku |
| `standard-karty-kampera.md` | stały układ karty kampera |
| `mapa-witryny.md` | adresy, nawigacja, zasoby CMS |
| `mapa-ekranow.md` | 18 ekranów i ich stany |
| `kryteria-ekranow.md` | 109 kryteriów akceptacji |
| `zasady-strony.md` § 5–6, § 10 | strona bez treści, lista na podstronie, koniec podstrony, rodzaje linków, daty |

Brief: `.ai/specs/product-brief.md`. Klikalny prototyp: `prototypes/makiety/`.

## Nowa strona: co dopisać poza widokiem

1. Trasa w `routes/web.php` (adres polski, nazwa angielska, `engineering-standards.md` § 1) i kontroler.
2. Teksty w `lang/pl/<strona>.php`; tytuł i opis dla wyszukiwarki (s00-8).
3. Link w menu lub stopce: `App\View\Navigation`, nie w widoku.
4. Mapa witryny: `App\View\SitemapPages` (albo świadomie poza nią, jak strony z `noindex`).
5. Działanie bez sieci: `App\View\OfflinePages` albo wyjątek w `WebAppTest` (`engineering-standards.md` § 2).
6. Test strony z numerami kryteriów; test dostępności (`tests/Browser/AccessibilityTest.php`) obejmuje każdą stronę z listy publicznych adresów.
7. Podgląd przy 320, 360, 390 i 1440 px, `bash .github/scripts/tokens.sh`.

## Oznaczenia

- **D1, D2…** decyzje właściciela. Pełny dziennik jest w karcie projektu, poza repozytorium.
- **K01–K30** kryteria z materiałów, **L01–L25** luki i ich rozstrzygnięcia, **DS-01…** brakujące komponenty: wszystkie w `mapa-ekranow.md`.
- **s01–s18** ekrany, **s03.4** stan ekranu, **s03-4** kryterium ekranu.
- **S1.1…S5.3** kroki sprintu makiet z grudnia 2026.

## Czego tu nie ma

Analizy rynku, kontraktu z Vanyard, projektów dokumentów prawnych i zdjęć bez potwierdzonej licencji. Repozytorium jest publiczne, więc nie dodajemy ich tutaj.
