# Status specyfikacji przez katalog (faza 25, krok 25.3)

Status: in-progress

Cele: zapisać regułę statusu specyfikacji przez katalog (`.ai/specs/`, `implemented/`, `archive/`) z decyzją właściciela, kto i kiedy przenosi plik. W katalogu głównym `.ai/specs/` mają zostać tylko plany. Poprawić sprzeczności S1 i S30 z audytu `.ai/maintenance/2026-12-23-audit.md`.

- 2026-12-23: zasada 11 w „Zasadach EraCampery” w `SDLC.md`. Wdrożoną specyfikację przenosi agent w PR implementacji, po odbiorze i przed scaleniem; odrzuconą przenosi agent na polecenie właściciela, z powodem na dole pliku (decyzja właściciela z czatu, kurs zostawia to jako lukę). Specyfikacja akcji wydawniczej przeniesiona do `implemented/`, status w nagłówku jak w innych wdrożonych, linki w `CODE_REVIEW.md` i `docs/wydania.md` poprawione. Sześć dzienników scalonych zadań zamkniętych (`Status: done`). W dziennikach `.ai/runs/` stara ścieżka specyfikacji zostaje, bo to historia. Zostało: przegląd, CI, zgoda na scalenie.
