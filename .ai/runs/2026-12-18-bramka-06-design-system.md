# Bramka 06: katalog komponentów, wartości spoza tokenów, dostępność

- **Cele:** domknąć bramkę fazy 06 w zakresie z decyzji D127: katalog komponentów zamiast Storybooka, job CI „Wartości spoza tokenów”, test axe na każdej stronie w `test:browser`.
- **Specyfikacja:** brak (zmiana procesu i testów, bez nowej funkcji); zakres w D127 w karcie projektu.

Status: done

## Wpisy

2026-12-18. `docs/design/komponenty.md`: 37 komponentów Blade, 19 klas CSS, 2 komponenty Livewire, każdy z „kiedy nie używać”; 7 punktów do potwierdzenia przez właściciela na końcu pliku.
`.github/scripts/tokens.sh` i job `Wartości spoza tokenów`: kolory spoza tokenów, klasy palety, `white`/`black` i `[px]` zatrzymują PR; `[rem]`, maile i `theme-color` dopuszczone. Jedyne trafienie (`max-w-[475px]` w rzucie) zamienione na rem. Skrypt sprawdzony na pliku próbnym: pada.
`tests/Browser/AccessibilityTest.php`: axe (wszystkie poziomy) na każdej stronie przy 390 i 1440 px, w formularzu z błędami i w otwartym menu; lista stron wspólna z `AllPagesTest` (`everyPublicPath()`). Test sprawdzony na obrazku bez `alt`: pada. Poprawione dwa naruszenia: nazwy dwóch formularzy szybkiego zapytania i `<aside>` w `<main>` na `/zapytanie`.
Zostało: wymagane checki w ochronie `main` (zgoda właściciela), test agentem 06.12 w nowej sesji.
2026-12-18. Decyzje właściciela do katalogu: komponenty wolno używać wszędzie, gdzie pasuje kształt treści; sekcje pół na pół tylko przez `<x-photo-text>`; `btn-sm` także w ciasnej tabeli; klasa `tag` usunięta z `tokeny.md`. Lista „Do potwierdzenia” zastąpiona sekcją decyzji.
2026-12-18. Zadanie PR 54 skończone. Wymagany check w ochronie `main` i test 06.12 to kroki właściciela poza tym PR.
