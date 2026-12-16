# Pełny cennik i warunki

- **Cele:** reszta ekranu s09, terminy sezonów jako daty, pozycje w cenie i dodatki w panelu (zgłoszenie #19; kryteria s09-1 do s09-5).
- **Specyfikacja:** `.ai/specs/implemented/2026-12-16-cennik-i-warunki.md`

Status: done

## Wpisy

2026-12-16. Całość z testami. Okres sezonu to `App\Data\YearPeriod` (dzień i miesiąc, co rok te same), sezon dla daty daje `Season::forDate()`, gotowe dla #20 i #21. Teksty cennika składa `App\View\PricingPage`.
Progi rezygnacji muszą mieć próg „0 dni”. Cena dodatku może być pusta: właściciel jeszcze jej nie podał.
Czeka na inne zadania: „Sprawdź wolny termin” pojawi się sam z trasą `inquiries.create` (#20), linki do dokumentów w `#warunki` i słowa o dokumentach we wstępie (#27), cennik bez sieci (#29).
Osobny PR: usunięcie nieużywanej kolumny `seasons.dates_label`.
Seeder nie nadpisuje zapisanych warunków najmu, więc na istniejącej bazie lokalnej nie ma dwóch nowych opłat (tankowanie, palenie).
Zostaje przegląd kodu i odbiór przez właściciela.

2026-12-16. Po przeglądzie PR #38: opłaty o tej samej nazwie pokazują się wszystkie, zwrot przy rezygnacji nie może rosnąć bliżej odbioru, udział własny widać też bez kaucji, dodatek wymaga opisu, a bez dodatków `#dodatki` prowadzi do „W cenie najmu”.
Wygląd odebrany przez właściciela, zgoda na scalenie po przeglądzie.
