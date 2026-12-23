# Status specyfikacji przez katalog (faza 25, krok 25.3)

Status: done

Cele: zapisać regułę statusu specyfikacji przez katalog (`.ai/specs/`, `implemented/`, `archive/`) z decyzją właściciela, kto i kiedy przenosi plik. W katalogu głównym `.ai/specs/` mają zostać tylko plany. Poprawić sprzeczności S1 i S30 z audytu `.ai/maintenance/2026-12-23-audit.md`.

- 2026-12-23: zasada 11 w „Zasadach EraCampery” w `SDLC.md`. Wdrożoną specyfikację przenosi agent w PR implementacji, po odbiorze i przed scaleniem; odrzuconą przenosi agent na polecenie właściciela, z powodem na dole pliku (decyzja właściciela z czatu, kurs zostawia to jako lukę). Specyfikacja akcji wydawniczej przeniesiona do `implemented/`, status w nagłówku jak w innych wdrożonych, linki w `CODE_REVIEW.md` i `docs/wydania.md` poprawione. Sześć dzienników scalonych zadań zamkniętych (`Status: done`). W dziennikach `.ai/runs/` stara ścieżka specyfikacji zostaje, bo to historia. Zostało: przegląd, CI, zgoda na scalenie.
- 2026-12-23 (przegląd PR 125, APPROVED, 2 minor i 2 nity): poprawiona stara ścieżka specyfikacji w komentarzu `.github/scripts/release.sh:2`. Zasada 11 mówi teraz, że commit z samym przeniesieniem i linią „Status” nie wymaga ponownego przeglądu ani odbioru (inaczej kłóciłby się z zasadą 9); dopisany katalog `research/`. Nit o cotygodniowym przeglądzie zostaje: powstanie w krokach 25.5–25.8. Zostało: ponowny przegląd, CI, zgoda na scalenie.
- 2026-12-23: wniosek w `.ai/lessons.md` o blokadzie przeglądu refem i zwolnieniu przez `--force-with-lease` (prośba właściciela). Plik ma 23 422 B przy limicie 24 000 B; rotacja wniosków potrzebna wkrótce (S w audycie). Zostało: ponowny przegląd, CI, zgoda na scalenie.
- 2026-12-23 (w PR 126, specyfikacja do #101): PR 125 scalony 2026-12-23 (`9e208ea`). W `.ai/specs/` zostały tylko pliki stałe. Zadanie zamknięte.
