# Faza 17: bramka „Testy mutacyjne”

Status: done
Zgłoszenie: brak (faza procesu, krok 17.10, decyzja właściciela D170 w karcie projektu)

## Cele

- Nowy wymagany check `Testy mutacyjne`: `composer test:mutate` (`pest --mutate --min=100`) na `InquiryController`, czyli kodzie potwierdzenia zapytania z poprawką T-03 (#89).
- Dowód: czerwony na commicie z luką w testach z właściwego powodu, zielony po poprawce.
- `SDLC.md`: wymagane sprawdzenia i ruleset (zasada 2), `merge-queue` na PR-ze właściciela (zasada 9), limit rozmiaru PR (zasada 10).

## Dziennik

- 2026-12-21: job `mutations` w `ci.yml`, skrypt `test:mutate`, test skryptu w `ComposerScriptsTest`, wpisy w `README.md`, `AGENTS.md`, `BACKWARD_COMPATIBILITY.md` i `SDLC.md`. Próba: cały zestaw mutacji bez `--parallel` na samym kontrolerze trwał ponad 17 min, z `--parallel` 38 s. `InquiryForm` ma 27 niezabitych mutantów, więc na razie poza bramką. Na tym commicie bramka ma być czerwona: 2 mutanty w linii wyboru numeru zgłoszenia przeżywają. Zostało: test, który je zabija, dowód w CI, przegląd Codexem.
- 2026-12-21: commit 1 w CI czerwony z właściwego powodu (run 50791314665: 2 mutanty w linii 36, 80%). Test „zamyka zapytanie z sesji, a nie to z adresu” zabija `CoalesceRemoveLeft`; `RemoveStringCast` jest równoważny (podpis obejmuje `zgloszenie`), więc `@pest-mutate-ignore` z uzasadnieniem w linii wyżej. Lokalnie: 9/9 mutantów, 100%; pint, lint, `composer coverage` 732 testy, 100%. Pułapki we wniosku. Zostało: CI na tym commicie, przegląd Codexem, wymagany check w ochronie `main`.
- 2026-12-21: przegląd Codexem, runda 1: REQUEST CHANGES. Major o braku `Testy mutacyjne` w `BACKWARD_COMPATIBILITY.md` odrzucony (jest w diffie; Codex czytał pliki z checkoutu na innej gałęzi). Major o zasadzie 9 przyjęty: etykieta nie zastępuje decyzji właściciela (zasada 1). Nit o limicie: liczymy sumę linii dodanych i usuniętych. Zostało: runda 2 Codexa w worktree tej gałęzi, scalenie.
- 2026-12-21: krok 17.8: 4 przebiegi `om-code-review` w Claude (świeży kontekst, bez opisu PR) i 2 rundy Codexa, wszystkie APPROVE. Powtarzające się minory wprowadzone: zasada 2 mówi, gdzie są wymagane sprawdzenia; zasada 9 ma furtkę z zasady 8; `test:mutate` w poleceniach (`BACKWARD_COMPATIBILITY.md`, `validation.commands`); `getString` zamiast rzutowania z adnotacją; wniosek rozbity, szczegóły w `.ai/lessons/testy-mutacyjne.md` (także pułapki z przeglądu całej aplikacji w kroku 17.9). Odrzucone: przeniesienie zasad 9 i 10 do osobnego PR (decyzja właściciela).
- 2026-12-21: po poprawkach lokalnie 9/9 mutantów (bez adnotacji), pint, lint, `composer coverage` 732 testy 100%, `agents-check` 0 błędów. `Testy mutacyjne` dopisane do wymaganych sprawdzeń `main` (czerwony check na `3f65cdf` ma `isRequired: true`). Zostało: przegląd Codexem tego commita i scalenie decyzją właściciela.
- 2026-12-21: Codex runda 3: major przyjęty, timeout dawał fałszywie zielony wymagany check. Job zapisuje wyjście i `.github/scripts/mutation-timeouts.sh` oblewa przebieg z timeoutem albo bez podsumowania; `tests/Unit/MutationTimeoutsScriptTest.php`. Zostało: runda 4 Codexa i scalenie decyzją właściciela.
