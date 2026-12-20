# Testy: --compact w skryptach composer

Status: done
Zgłoszenie: #72 (bez specyfikacji: poprawka jednego miejsca)

## Cele

- `composer test`, `composer coverage` i `composer test:browser` uruchamiają Pest z `--compact`.
- Nieudany test dalej pokazuje nazwę i przyczynę, a `composer coverage` dalej kończy się błędem przy pokryciu poniżej 100%.

## Dziennik

- 2026-12-20: `--compact` w trzech skryptach `composer.json`, test `tests/Feature/ComposerScriptsTest.php` pilnuje flagi i progu `--min=100`. Sprawdzone na chwilowo zepsutym teście i niepokrytej klasie (bez commitu): nazwa, przyczyna i miejsce błędu widoczne, próg daje kod 1 w obu trybach. Pułapka: w sesji agenta Pest sam daje JSON, więc raport z CI oglądałem bez zmiennych agenta (wniosek w `.ai/lessons.md`). Wynik `composer test` dla człowieka/CI: 807 → 18 linii; w trybie agenta tabela pokrycia skraca się z 6,3 kB do 0,4 kB. Nazwy poleceń bez zmian, więc `AGENTS.md`, README, CI i `.ai/agentic.config.json` zostają. Bramka: build, lint, tokeny, pokrycie 100% (713 testów), `test:browser` (297) zielone. Zostało: PR, CI, review.
- 2026-12-21: scalony `main` po #70 (#81). Konflikt tylko w `.ai/lessons.md`: zostają oba wnioski z 2026-12-20, bez pustej linii między wpisami. Pułapka: przy konflikcie z `main` GitHub nie uruchamia CI na PR, `gh pr checks` zwraca „no checks reported”. Zostało: CI, review.
- 2026-12-21: zamknięcie dziennika przez agenta prowadzącego fazę 13: przegląd Codexem (`om-code-review`, tylko do odczytu) i scalenie za zgodą właściciela. `--compact` zostaje we wszystkich trzech skryptach (skraca logi CI i terminala, niczego nie ukrywa).
