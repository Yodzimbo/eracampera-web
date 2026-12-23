# Poprawki w kodzie i konfiguracji po audycie tygodnia

Status: done

Cele: sprzeczności z `.ai/maintenance/2026-12-23-weekly-audit.md`, których węzeł `drift` nie zmienia, bo leżą w kodzie albo konfiguracji (decyzje właściciela w kroku 25.7, PR 133): S9 (HSTS bez `includeSubDomains`), S33 (nieistniejąca etykieta `do-not-fix`), S37 i S39 (komentarz w `config/boost.php`), S41 (numer scenariusza QA). Do tego blokada `playwright >=1.66.0` w Dependabocie (PR 122 zamknięty).

- 2026-12-23: HSTS `max-age=31536000` (zgodnie ze specyfikacją publikacji, poddomeny hostingu mogą nie mieć HTTPS), test zaktualizowany; `do-not-fix` usunięte z `autofix.eligibility.excludeLabels` (autofix i tak nieużywany, zasada 1); komentarz Boost z poleceniem z flagami i hostingiem home.pl; scenariusz `panel-001-bez-zewnetrznych-zasobow` → `panel-004` (drugi `panel-001` zostaje, bo odsyła do niego `panel-002`), komentarz w `PanelAvatarTest`; `ignore` dla Playwrighta do wydania `pest-plugin-browser` z poprawką. Pułapka: przeglądarki, które odwiedziły demo, pamiętają stary nagłówek z `includeSubDomains`, dopóki nie dostaną nowego. Nic nie zostało.
- 2026-12-23: po przeglądzie Codexa (2 minor): `Status` z powrotem `in-progress` do scalenia (wniosek o zamykaniu dzienników), dociągnięty `main` z PR 133, w którym jest raport `.ai/maintenance/2026-12-23-weekly-audit.md` (odwołanie było poprawne, plik nie był jeszcze w bazie gałęzi). Zostało: CI, scalenie.
- 2026-12-23 (zamknięcie w PR implementacji #101): PR 136 scalony w kroku 25.7 (`9657be6`). Zadanie zamknięte.
