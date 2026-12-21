# Miejsca ryzyka w QA

## Środowisko QA

- **Kolejka bez workera i limit IP wspólny dla testera i AI** — `test-env-up.sh` nie startuje `queue:work`, więc maili w logu nie ma, dopóki ktoś go nie uruchomi z tymi samymi zmiennymi co serwer; limit 5 zapytań w 10 minut z IP liczy się w pamięci podręcznej egzemplarza, więc tester i AI na jednym egzemplarzu blokują się nawzajem. Rozwiązanie: dwa worktree, drugi egzemplarz z kopii skryptu z inną nazwą kontenera i portami. *Seen while testing [PR #100](https://github.com/Yodzimbo/eracampera-web/pull/100) — test maili wymagał 6+ zapytań.*
