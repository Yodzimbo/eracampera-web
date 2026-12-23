# Rotacja `.ai/lessons.md` (#132, faza 25, krok 25.7, decyzja D220)

Status: done

Cele: zejść z `.ai/lessons.md` poniżej ostrzeżenia `agents-check.sh` (16 000 B) bez utraty wiedzy. Każdy wpis: zostaje, usunięty (gdy kod, skrypt albo reguła już to wymusza), scalony albo przeniesiony do `.ai/lessons/<temat>.md`. Przy okazji zamknięcie dzienników PR 133 i 134. Specyfikacji nie ma (same dokumenty).

- 2026-12-23: 93 wpisy: 30 zostaje, 6 usuniętych z dowodem w repo, 2 scalone, 55 przeniesionych do ośmiu nowych plików tematycznych i do `testy-mutacyjne.md`; na górze `.ai/lessons.md` spis plików tematycznych. Rozmiar 23 000 → 9 293 B. Treść i daty wpisów bez zmian, poza scaleniem wniosku z 2026-12-16 o progu pokrycia z wnioskiem z 2026-12-17 o teście zabezpieczenia. Pułapka: dziennik `spec-zdanie-o-mailu` był już zamknięty (PR 127), więc bez nowego wpisu. Zamknięte dzienniki `weekly-maintenance-dead-code` i `weekly-maintenance-przebieg-1`; `weekly-maintenance` zostaje `in-progress` (krok 25.8). Sprawdzenia: `agents-check.sh` i `tokens.sh`. Zostało: przegląd, CI, zgoda na scalenie.
- 2026-12-23 (zamknięcie w PR implementacji #101): PR 137 scalony w kroku 25.7 (`077f566`). Zadanie zamknięte.
