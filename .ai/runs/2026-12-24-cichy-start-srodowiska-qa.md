# Cichy start środowiska QA (#71)

Status: done

Cele: `.ai/scripts/test-env-up.sh` nie wypisuje błędów `curl` przy zwykłym starcie i przy próbie ponownego użycia; wpis w `# history:` skryptu. W tym PR także wpis zamykający dziennik #135.

Specyfikacja: brak (poprawka jednego skryptu, zakres w zgłoszeniu).

- 2026-12-24: odtworzenie na `main` (`75f21dc`): start ze starym deskryptorem (`status: stopped`) wypisał na stderr `curl: (7) Failed to connect to 127.0.0.1 port 8765` pod koniec, po migracjach. Źródło to pętla czekania na serwer PHP (`curl -fsS`: `-S` pokazuje każdą odmowę połączenia, zanim serwer wstanie), a nie tylko sondy ponownego użycia, jak zakładało zgłoszenie. Poprawka: `-fs` w pętli czekania i w obu sondach `reusable()`; końcowe sprawdzenie panelu zostaje z `-S`, bo tam błąd to prawdziwa awaria. Po zmianie: start od zera (`TEST_ENV_REUSED=0`) i ponowne użycie (`=1`) bez żadnej linii `curl:` na stderr, kod 0; `sh -n` OK. Nie sprawdzone: sondy `reusable()` przy żywym PID i kontenerze, ale bez odpowiedzi HTTP (trudne do wywołania). Zgłoszenie uzupełnione o „Poza zakresem”. Pułapka: hook projektu blokuje polecenie powłoki, które zawiera słowo `curl` razem z uruchomieniem `sh` (np. `grep curl skrypt.sh`), jako pobieranie skryptu do powłoki; skrypt czytaj narzędziem do odczytu. Zostało: PR, przegląd, scalenie.
- 2026-12-24: wniosek o blokadzie hooka i cichych sondach w `.ai/lessons/srodowisko-agenta.md` (hook blokuje każde polecenie powłoki z tym słowem, także heredoc z tekstem; pliki pisane narzędziem do edycji). Zostało: PR, przegląd, scalenie.
- 2026-12-24 (zamknięcie): PR 152 scalony `eeb5348` (squash, wyjątek administratora, D240), CI 7/7. Codex APPROVE bez uwag. Gałąź usunięta. Nic nie zostało.
