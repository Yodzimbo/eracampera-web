# Agenci i przeglądy

Wnioski o skillach `om-auto-*`, radzie `om-harness` i przeglądach Codexem. Przeniesione z `.ai/lessons.md` przy rotacji 2026-12-23 (#132); najnowsze na górze.

- 2026-12-23: agent `om-auto-review-pr` zablokował PR refem `refs/om-locks/pr-125`, a zwolnił go przez `git push --force-with-lease`, choć `AGENTS.md` zabrania wypychania z force (PR 125). W zleceniu przeglądu pisz wprost: blokada komentarzem i etykietą `in-progress`, bez refa `refs/om-locks/`.
- 2026-12-21: hook `om-harness/guard.mjs` z upstreamu blokował wszystkie komendy poza repozytorium, bo czyta angielski komunikat gita, a git w systemie mówi po polsku. Skrypt, który parsuje komunikaty narzędzi, uruchamia je z `LC_ALL=C`; po aktualizacji skilli sprawdź, czy poprawka w `.claude/hooks/om-harness/guard.mjs` została. Ręczna próba review Codexem z `--output-schema` wymaga schematu z wszystkimi polami w `required` (harness robi to sam).
- 2026-12-21: rada `om-harness review` porównuje worktree przed recenzją i po niej, więc plik, który orkiestrator zmienił w trakcie, oznaczył Codexa jako `failed` („reviewer changed … worktree content”), a cała rada skończyła się bez werdyktu. Dopóki trwa rada, nie zmieniaj niczego w worktree poza ignorowanym katalogiem artefaktów.
