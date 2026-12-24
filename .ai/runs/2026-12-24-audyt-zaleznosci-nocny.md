# Audyt zależności w nocnych testach (#92)

Status: done

Cele: job `Audyt zależności` w workflow „Nocne testy” (`composer audit`, `npm audit --audit-level=high`), wynik rano w zakładce Actions; job nie jest wymaganym sprawdzeniem PR-ów. Model zagrożeń fazy 16: T-15.

Specyfikacja: brak (poprawka jednego workflow, zakres w zgłoszeniu).

- 2026-12-24: job `audit` w `.github/workflows/nightly.yml`: `composer audit --locked` i `npm audit --audit-level=high --package-lock-only`, oba bez instalacji zależności (same pliki blokad), krok npm z `if: !cancelled()`, żeby jego wynik był widoczny także po porażce composera. Akcje przypięte do tych samych SHA co w `ci.yml` i akcji `setup`. Decyzja właściciela w czacie: znana luka openspout (#130, nieosiągalna, poprawka tylko w 5.x, Filament wymaga ^4) idzie do `config.audit.ignore` w `composer.json` z powodem i numerem zgłoszenia; #130 zostaje otwarte. Przy tym znaleziona nowa luka high w `kirschbaum-development/eloquent-power-joins` (podbicie do 4.4.1 w osobnym PR 153, decyzja właściciela). Zgłoszenie zakładało brak Dependabota; od D163 Dependabot działa co tydzień, a nocny audyt łapie nowe advisory codziennie, także bez nowej wersji. Wiersz „Nazwy w CI” w `BACKWARD_COMPATIBILITY.md` wymienia nowy job. Sprawdzone lokalnie: `composer validate` OK, openspout na liście „ignored”, `npm audit` 0 podatności, `ComposerScriptsTest` i `ComposerSetupTest` 13/13. Do PR 153 `composer audit --locked` pada na power-joins, czyli tak, jak powinien. Zostało: PR, przegląd, scalenie PR 153 przed tym, ręczne uruchomienie „Nocnych testów” po scaleniu.
- 2026-12-24 (zamknięcie): PR 154 scalony `773a76a` po PR 153 (squash, wyjątek administratora, D242), CI 7/7. Codex 0 uwag. Ręczne uruchomienie Nocnych testów na `main` (run 51673304353): `Audyt zależności` zielony, 3 przebiegi testów w przeglądarce zielone. Worktree i gałąź usunięte. Nic nie zostało.
