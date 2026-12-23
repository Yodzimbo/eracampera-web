# Lokalny awatar obsługi w panelu (#113)

Status: done
Zgłoszenie: #113 (decyzja właściciela 22.12: lokalny awatar, polityka prywatności bez zmian, wydanie 0.1.1)
Specyfikacja: brak (poprawka jednego miejsca: dostawca awatarów panelu)

## Cele

- Panel nie pobiera awatara z `ui-avatars.com` ani żadnej innej usługi; inicjały rysuje sam (SVG w adresie `data:`).
- Nazwa konta trafia do SVG bezpiecznie (escapowanie XML).
- Kolory z tokenów (`orzech-900`, `krem-100`), wpis w `docs/design/tokeny.md`.
- Poza zakresem: `img-src` w CSP (osobna decyzja właściciela), polityka prywatności.

## Dziennik

- 2026-12-22: `LocalAvatarProvider` (inicjały dwóch pierwszych słów jak w domyślnym dostawcy Filament, wielkie litery, `htmlspecialchars` z `ENT_XML1`) i `defaultAvatarProvider()` w `AdminPanelProvider`. Testy: `tests/Feature/Filament/AvatarTest.php` (RED: 8 z 8 padało na adresie ui-avatars.com) i `tests/Browser/PanelAvatarTest.php` (bez poprawki pada na dwóch adresach ui-avatars.com: menu i widżet konta), scenariusz `.ai/qa/panel/panel-001-…`. Pułapka: `->filter()` na inicjałach wyrzucał cyfrę „0”, stąd `reject(=== '')` i przypadek „007 Agent”. Kolory jak przycisk „Zobacz …” (ciemny), nie rdzawy, bo rdza jest tylko dla zapytania (D35). Zostało: PR, przegląd (także Codexem w sesji głównej), odbiór.
- 2026-12-23 (w PR kroku 25.3): PR 115 scalony 2026-12-22 (`c81b8fb`), poprawka weszła do `v0.1.1`. Zadanie zamknięte.
