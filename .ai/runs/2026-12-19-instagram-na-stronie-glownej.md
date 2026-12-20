# Instagram na stronie głównej

Status: done
Source doc: .ai/specs/implemented/2026-12-19-instagram-na-stronie-glownej.md
Zgłoszenie: #62
Claim-Run: fb9f0880-08f6-4d86-b6ad-3218cd4a0194

## Cel

Na stronie głównej, po zakończeniu z kartą zapytania, a przed stopką, pokazać sekcję „Instagram” (tytuł, opcjonalny tekst, link „@nazwa na Instagramie”), gdy w panelu są adres profilu (dane firmy) i tytuł sekcji (strona główna). Kryteria s01-9, s01-10, s01-1, s00-1.

## Zakres

- Panel: dwa pola w sekcji „Instagram” formularza strony głównej (`PageForm`).
- Strona: `CompanySettings::instagramProfile()` (nazwa profilu z adresu), sekcja w `resources/views/pages/home.blade.php` z `<x-page-section>`, `<x-optional-text>` i `tlink` z `<x-arrow />`, teksty w `lang/pl/home.php`.
- Odstęp do stopki przechodzi z sekcji „Zakończenie” na całą treść strony, żeby nowa sekcja nie podwoiła odstępu (`zasady-strony.md` § 3).
- Dokumenty: backlog („Później”), kolejność strony głównej w `docs/design/zasady-strony.md` § 5, lista użyć w `docs/design/komponenty.md`.

## Poza zakresem

Feed i zdjęcia z Instagrama, Facebook, stopka, migracje, seeder z treścią sekcji.

## Implementation Plan

### Phase 1: Panel
1.1 Pola `content.instagram_title` (zwykłe pole, maks. 80, niewymagane) i `content.instagram_text` (jak `first_text`) w sekcji „Instagram” po „Zakończeniu”, z opisem ze specyfikacji; test w `tests/Feature/Filament/PageResourceTest.php`.

### Phase 2: Strona
2.1 `CompanySettings::instagramProfile()`: nazwa z pierwszego segmentu ścieżki adresu `instagram.com`, inaczej `null`; sekcja na stronie głównej, teksty w `lang/pl/home.php`, testy Feature s01-9, s01-10, s01-1 dla przypadków z „Edge Cases”.
2.2 Test w przeglądarce: bez przewijania w bok przy 320/360/390/1440 px, link osiągalny klawiszem Tab, axe bez błędów z widoczną sekcją.

### Phase 3: Dokumenty
3.1 Backlog, `zasady-strony.md` § 5, `komponenty.md` (użycia `<x-page-section>` i `<x-optional-text>`).

### Phase 4: Sprawdzenia
4.1 Pełna bramka (`npm run build`, `composer lint`, `tokens.sh`, `composer coverage`, `composer test:browser`), zrzuty 390 i 1440 px w PR.

## Ryzyka

- Odstęp nad stopką: przeniesienie `pb` z sekcji finału na całą treść; test s00-2 mierzy górne odstępy sekcji, zrzut potwierdzi dolny.
- Adres profilu wpisany jako link do posta (`/p/…`, `/reel/…`): podpis „Instagram” zamiast „@p na Instagramie” (zapisane jako decyzja w PR).

## Progress

PR: #66

> Convention: `- [ ]` pending, `- [x]` done. Append ` — <commit sha>` when a step lands. Do not rename step titles.

### Phase 1: Panel

- [x] 1.1 Pola sekcji Instagram w formularzu strony głównej — ee9cccd

### Phase 2: Strona

- [x] 2.1 Sekcja Instagram na stronie głównej — 5f484ba
- [x] 2.2 Test sekcji w przeglądarce — 24e67b6

### Phase 3: Dokumenty

- [x] 3.1 Backlog i dokumenty projektu — f5ccb3e

### Phase 4: Sprawdzenia

- [x] 4.1 Pełna bramka i zrzuty — 1b1de0d

## Dziennik

- 2026-12-19: plan runu `om-auto-create-pr` dla #62. Decyzja: odstęp nad stopką na kontenerze strony zamiast w sekcji finału. Zostało: wszystko z Progress.
- 2026-12-19: panel, sekcja „Instagram” w formularzu strony głównej (tytuł bez zmiennych, maks. 80, niewymagany; tekst jak w innych sekcjach). Pułapka: testy w worktree potrzebują konfiguracji bazy przez zmienne środowiskowe (dane z `compose.yaml`). Zostało: strona, dokumenty, bramka.
- 2026-12-19: strona, sekcja „Instagram” po zakończeniu (`<x-page-section>`, `<x-optional-text>`, `tlink`), nazwa profilu z `CompanySettings::instagramProfile()`. Decyzje: adresy posta, rolki i relacji (`/p/`, `/reel/`, `/stories/`…) dają podpis „Instagram”; odstęp nad stopką przeniesiony z finału na całą treść. Pułapka: `git checkout` przy próbie testu cofnął widok (wniosek w `.ai/lessons.md`). Zostało: test w przeglądarce, dokumenty, bramka.
- 2026-12-19: test w przeglądarce sekcji Instagram: 320/360/390/1440 px z długimi słowami, Tab z przycisku karty finału trafia w link, axe bez naruszeń. `tests/Browser/HomeTest.php` 28/28. Zostało: dokumenty, bramka, zrzuty.
- 2026-12-19: dokumenty: pozycja Instagrama usunięta z „Później” w backlogu, kolejność strony głównej w `zasady-strony.md` § 5 z sekcją Instagram, użycia `<x-page-section>` i `<x-optional-text>` w `komponenty.md`. Nowego komponentu nie ma. Brief § 5 bez zmian (dokument właściciela); specyfikacja zostaje w `.ai/specs/` do odbioru. Zostało: bramka, zrzuty.
- 2026-12-19: poprawki po przeglądzie (niezależny agent, bez blockerów i majorów): adresy `/accounts/`, `/_u/`, `/direct/` dają podpis „Instagram” (strona logowania skopiowana bez zalogowania dawała „@accounts”); test w przeglądarce z 30-znakową nazwą profilu. Zostało: zrzuty, zamknięcie runu.
- 2026-12-19: bramka zielona (build, lint, tokeny, 707 testów z pokryciem 100%, 293 w przeglądarce), przegląd bez blockerów, zrzuty 390/1440 px w PR #66 (odstępy 48/72 px zmierzone). Pułapka: skrypt środowiska testowego w worktree bez pliku konfiguracji potrzebuje `APP_KEY` i `APP_LOCALE=pl` ze zmiennych środowiskowych. Zostało: odbiór właściciela (`qa-approved`), scalenie, przeniesienie specyfikacji do `implemented/`.
- 2026-12-20: odbiór właściciela OK (środowisko testowe na `b8afde0`, świeży build). Decyzje właściciela: podpis „Instagram” dla adresu posta, rolki, relacji i logowania zostaje; specyfikacja poprawiona (tytuł bez zmiennych, reguła podpisu) i przeniesiona do `.ai/specs/implemented/`, jak przy #41. Zostało: niezależne review innym modelem, `qa-approved`, scalenie.
