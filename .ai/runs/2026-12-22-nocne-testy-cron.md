# Nocne testy: harmonogram poza pełną godziną (#88)

Status: done
Zgłoszenie: #88 („ready as is” właściciela 2026-12-22, milestone 0.1.0)
Specyfikacja: brak (poprawka jednego miejsca: `.github/workflows/nightly.yml`)

## Cele

- Cron „Nocnych testów” poza pełną godziną: `17 2 * * *` (03:17 czasu polskiego zimą, 04:17 latem).
- Komentarz w pliku mówi, dlaczego nie pełna godzina.
- Poza zakresem: wszystko inne (decyzja właściciela w zgłoszeniu).

## Dziennik

- 2026-12-22: cron `0 2 * * *` → `17 2 * * *` i komentarz z powodem (#88). GitHub opóźnia harmonogramy o pełnej godzinie; przebieg z 21.12 ruszył ok. 6 h po czasie. Nazwa workflow i zadań bez zmian, więc `BACKWARD_COMPATIBILITY.md` nie wymaga wpisu. Zostało: PR, przegląd, scalenie, a potem sprawdzenie, czy kolejna noc ma przebieg `schedule` (drugi punkt „Gotowe, gdy” w #88, po scaleniu).
- 2026-12-22: zamknięcie. PR 105 scalony 22.12 (`f54f26a`). Zgłoszenie #88 zostaje otwarte do pierwszego przebiegu `schedule` o 02:17 UTC 23.12; zamyka je ręcznie właściciel albo agent po sprawdzeniu przebiegu. Wpis w PR wydania 0.1.0 (D188).
