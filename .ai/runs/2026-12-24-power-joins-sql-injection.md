# Poprawka luki SQL injection w eloquent-power-joins

Status: done

Cele: podbić `kirschbaum-development/eloquent-power-joins` (zależność pośrednia z `filament/support ^4.0`) z 4.3.6 do 4.4.1, w której jest poprawka advisory PKSA-tkkk-wfhx-zrgy / GHSA-x2qr-f49m-x39g (SQL injection przez argumenty operatora, agregacji i kolumny sortowania, waga high, zgłoszone 2026-12-24). Znalezione przy przygotowaniu #92 (lokalny `composer audit`). W tym PR także wpis zamykający dziennik #71.

Specyfikacja: brak (podbicie jednej zależności w `composer.lock`, decyzja właściciela w czacie 2026-12-24: osobny PR).

- 2026-12-24: `composer update kirschbaum-development/eloquent-power-joins` (4.3.6 → 4.4.1, zmienia się tylko `composer.lock`). `composer audit` zgłasza już tylko openspout (#130). Osiągalność u nas: panel nie ma kolumn z relacji (`TextColumn::make('relacja.pole')`) ani sortowania po relacji, więc luka była raczej nieosiągalna; poprawka tania, bez zmian w kodzie. Bramka: `composer test` 873/873, `composer test:browser` 305/305 (tabele panelu). Lint, pokrycie i mutacje bez zmian kodu nie dotyczą (CI i tak je uruchomi). Zostało: PR, przegląd, scalenie.
- 2026-12-24 (zamknięcie): PR 153 scalony `249fb21` (squash, wyjątek administratora, D241), CI 7/7. Codex bez uwag do zmiany (formalnie REQUEST CHANGES przez niewykonane bramki w piaskownicy). Gałąź usunięta. Nic nie zostało.
