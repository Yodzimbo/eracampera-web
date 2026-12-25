# Aktualizacja zależności composer i npm (#79)

Status: done

Cele: aktualizacje patch i minor w jednym PR z zielonym CI; wersje główne wypisane osobno do decyzji; `composer audit` i `npm audit` bez nowych ostrzeżeń. W tym PR także wpisy zamykające dzienniki PR 153 i #92.

Specyfikacja: brak (aktualizacja w granicach ograniczeń, zakres w zgłoszeniu).

- 2026-12-24: od D163 drobne podbicia co tydzień robi Dependabot (PR 121, 123 scalone 23.12), więc tu tylko to, co wyszło od tamtej pory. `composer update` (20 pakietów, m.in. Filament 5.12.6 → 5.12.7, Pest 5.4.0 → 5.5.0, league/commonmark 2.11.4, openspout 4.33.1) i `npm update` (vite 8.4.6, laravel-vite-plugin 3.2.2, @laravel/multiplex 0.4.6; pośrednio rolldown 1.6.0, ink 8). Zmieniają się tylko pliki blokad. Nie podbite: phpunit 13.5 (pest 5.5.0 ma `conflict` z >13.4.7), playwright 1.66 (świadome `ignore` w `dependabot.yml`, PR 122). Wersje główne dostępne tylko w zależnościach pośrednich, każda zablokowana przez pakiet nadrzędny: chillerlan/php-qrcode 6 (Filament ^5), php-settings-container 4 (php-qrcode), iamcal/sql-parser 0.8 (larastan ^0.7), voku/portable-ascii 3 (Laravel ^2), openspout 5 (Filament ^4, #130); nic do decyzji teraz. Bramka: `composer lint` OK, `tokens.sh` OK, `npm run build` OK, `composer coverage` 873, 100,0%, `composer test:browser` 305/305, `composer test:mutate` 272, 100%. `composer audit` tylko openspout jako ignored, `npm audit` 0. Zostało: PR, przegląd, scalenie.
- 2026-12-25 (zamknięcie): PR 155 scalony `721311c`, CI na `main` zielone. Nic nie zostało.
