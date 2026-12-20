# Instagram na stronie głównej

- **Data:** 2026-12-19
- **Zgłoszenie:** #62
- **Kryteria:** s01-9, s01-10, s00-1; panel: `docs/design/mapa-witryny.md` § 4 (blok „Instagram”, S15)
- **Status:** wdrożona w PR #66 (odbiór właściciela 2026-12-20); zaakceptowana przez właściciela 2026-12-19 (miejsce, zawartość i widoczność wybrane w oknie pytań)

## 📝 TLDR

Na stronie głównej, po zakończeniu z kartą zapytania, a przed stopką, pojawia się sekcja „Instagram”: tytuł, opcjonalny tekst i link do profilu. Sekcję widać tylko wtedy, gdy w panelu jest adres profilu (Ustawienia firmy) i tytuł sekcji (Strony → Strona główna). Bez wbudowanych zdjęć z Instagrama: strona nie ładuje skryptów ani cookies Meta.

## 📝 Zachowanie

- Sekcja jest ostatnia przed stopką, po sekcji „Zakończenie” (decyzja właściciela).
- Pokazuje się, gdy oba pola są wypełnione: `company_settings.instagram_url` i tytuł sekcji na stronie głównej. Gdy brakuje któregoś z nich, strona wygląda jak dziś, bez pustego miejsca (s01-9).
- Treść: nagłówek H2 z tytułem z panelu, tekst z panelu (opcjonalny, pusty znika), link do profilu (s01-10).
- Podpis linku to nazwa profilu z adresu: `https://www.instagram.com/eracampera/` → „@eracampera na Instagramie”. Gdy z adresu nie da się wyciągnąć nazwy (inna domena, brak ścieżki, adres posta, rolki, relacji albo strony logowania: `/p/`, `/reel/`, `/stories/`, `/accounts/` i podobne), podpis to „Instagram” (decyzja właściciela 2026-12-20). Nazwę bierzemy z pierwszego segmentu ścieżki, bez parametrów zapytania.
- Link otwiera się w tej samej karcie, jak link Instagrama w stopce. Bez `target="_blank"`.
- Tekst obsługuje zmienne tak samo jak pozostałe teksty strony głównej (`VariableFields`, `ContentVariables`). Tytuł, jak każdy tytuł strony głównej, zmiennych nie przyjmuje (poprawka 2026-12-20).
- Stałe teksty (podpis linku, „Instagram”) są w `lang/pl/home.php`.

## 📝 Dane i panel

- Bez migracji. Adres profilu już jest: `company_settings.instagram_url` (pole „Instagram” w danych firmy, walidacja `url:http,https`).
- Strona główna (`pages`, klucz `PageKey::Home`): nowe pola w `content`: `instagram_title` (tekst, maks. 80 znaków, **nie** wymagany) i `instagram_text` (jak `first_text`).
- Panel: nowa sekcja formularza „Instagram” w `PageForm` strony głównej, po „Zakończeniu”, z opisem: „Sekcja pokaże się, gdy wpiszesz tytuł, a w danych firmy jest adres profilu na Instagramie.”
- `PageSeeder` nie wpisuje tytułu ani tekstu: treść podaje właściciel.

## 📝 UI/UX

- Wygląd według `docs/design/zasady-strony.md` i istniejących komponentów (`docs/design/komponenty.md`). Prototyp nie ma tej sekcji, więc nie dokładaj nowego komponentu, jeśli wystarczy `<x-page-section>` z `<x-optional-text>` i linkiem `tlink` ze strzałką (`<x-arrow />`).
- Tylko tokeny: `bash .github/scripts/tokens.sh` czysty.
- Podgląd przy 390 i 1440 px, bez przewijania w bok; dostępność sprawdza `tests/Browser/AccessibilityTest.php`.

## 📝 Edge Cases & Failure Scenarios

- Adres profilu z ukośnikiem na końcu, z `?igsh=…`, bez `www.`, z `http://`: nazwa profilu wyciągnięta poprawnie.
- Adres spoza `instagram.com` (np. skrócony link): podpis „Instagram”, link prowadzi pod wpisany adres.
- Sam tytuł bez profilu i sam profil bez tytułu: sekcji nie ma.
- Adres posta, rolki, relacji albo strony logowania Instagrama: podpis „Instagram”.

## 📝 Risks & Impact Review

- Zmiana tylko na stronie głównej i w panelu strony głównej. Adresy, baza i CI bez zmian (`BACKWARD_COMPATIBILITY.md` nie dotyczy).
- Brak treści od firm trzecich, więc polityka prywatności i cookies bez zmian.
- Strona główna działa bez sieci (#29): nowa sekcja nie ładuje zasobów z zewnątrz.

## 📝 Resolved assumptions

- Brak wbudowanego feedu (decyzja właściciela 2026-12-19): feed wymagałby API Meta lub skryptu osadzania, zgody na cookies i zmiany polityki prywatności.
- Tytuł nie jest wymagany w panelu, bo jego brak ukrywa sekcję (decyzja właściciela).
- Pozycja z backlogu „Później: Instagram na stronie (adres profilu)” i z briefu § 5 („Instagram (S15), gdy będzie `__INSTAGRAM__`”) jest zrealizowana jako sekcja ukryta do czasu wpisania danych.

## 📋 Implementation Plan

1. Panel: pola `instagram_title`, `instagram_text` w sekcji „Instagram” formularza strony głównej; test w `tests/Feature/Filament/`.
2. Strona: sekcja na stronie głównej, nazwa profilu z adresu (metoda na `CompanySettings` albo mała klasa w `app/View/`), teksty w `lang/pl/home.php`; testy Feature z numerami s01-9 i s01-10 dla wszystkich przypadków z „Edge Cases”.
3. Dokumenty: kryteria s01-9 i s01-10 w `docs/design/kryteria-ekranow.md` (dodane razem ze specyfikacją), pozycja Instagrama usunięta z „Później” w `.ai/specs/backlog.md`, sekcja w `docs/design/komponenty.md` tylko gdy powstanie nowy komponent.
4. Sprawdzenia z `AGENTS.md`, w tym `composer test:browser` i zrzuty strony głównej z sekcją przy 390 i 1440 px w PR.
