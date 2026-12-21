# Faza 17: bramka „Testy mutacyjne”

Status: in-progress
Zgłoszenie: brak (faza procesu, krok 17.10, decyzja właściciela D170 w karcie projektu)

## Cele

- Nowy wymagany check `Testy mutacyjne`: `composer test:mutate` (`pest --mutate --min=100`) na `InquiryController`, czyli kodzie potwierdzenia zapytania z poprawką T-03 (#89).
- Dowód: czerwony na commicie z luką w testach z właściwego powodu, zielony po poprawce.
- `SDLC.md`: wymagane sprawdzenia i ruleset (zasada 2), `merge-queue` na PR-ze właściciela (zasada 9), limit rozmiaru PR (zasada 10).

## Dziennik

- 2026-12-21: job `mutations` w `ci.yml`, skrypt `test:mutate`, test skryptu w `ComposerScriptsTest`, wpisy w `README.md`, `AGENTS.md`, `BACKWARD_COMPATIBILITY.md` i `SDLC.md`. Próba: cały zestaw mutacji bez `--parallel` na samym kontrolerze trwał ponad 17 min, z `--parallel` 38 s. `InquiryForm` ma 27 niezabitych mutantów, więc na razie poza bramką. Na tym commicie bramka ma być czerwona: 2 mutanty w linii wyboru numeru zgłoszenia przeżywają. Zostało: test, który je zabija, dowód w CI, przegląd Codexem.
