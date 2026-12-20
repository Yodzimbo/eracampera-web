# Faza 12: testy integracyjne

Status: in-progress
Zgłoszenie: brak (faza procesu, decyzje właściciela w karcie projektu)

## Cele

- Override `om-integration-tests`: obowiązkowy scenariusz `.ai/qa/{AREA}/{AREA}-{number}-{slug}.md` z linkiem do testu i 15 zasad stabilnych testów.
- Cztery niestandardowe scenariusze z testami: termin na dwa sezony, formularz w dwóch kartach, klauzula zmieniona w trakcie, cena po zapamiętaniu porównania.
- Próba siatki celową regresją (osobny PR, nie do scalenia).

## Dziennik

- 2026-12-20: override `.ai/skills/om-integration-tests/SKILL.md`, zasady skopiowane 1:1 z materiałów kursu (decyzja właściciela), cztery scenariusze w `.ai/qa/zapytanie/` i `.ai/qa/kampery/`, testy w `tests/Browser/InquiryTest.php`, `tests/Browser/CamperComparisonTest.php` i `tests/Feature/Livewire/InquiryFormTest.php`. Decyzje właściciela: przy przełomie sezonów decyduje sezon odbioru (dopisane do s03-10); dwie karty to dwa zapytania wg specyfikacji; klauzula: test obecnego zachowania, zapis wersji w #67. Pułapka: sygnał `season-chosen` idzie tylko z formularza na karcie kampera (`camperPageForm`). Zostało: celowa regresja, PR, review.
