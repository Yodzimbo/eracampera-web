# Faza 12: testy integracyjne

Status: done
Zgłoszenie: brak (faza procesu, decyzje właściciela w karcie projektu)

## Cele

- Override `om-integration-tests`: obowiązkowy scenariusz `.ai/qa/{AREA}/{AREA}-{number}-{slug}.md` z linkiem do testu i 15 zasad stabilnych testów.
- Cztery niestandardowe scenariusze z testami: termin na dwa sezony, formularz w dwóch kartach, klauzula zmieniona w trakcie, cena po zapamiętaniu porównania.
- Próba siatki celową regresją (osobny PR, nie do scalenia).

## Dziennik

- 2026-12-20: override `.ai/skills/om-integration-tests/SKILL.md`, zasady skopiowane 1:1 z materiałów kursu (decyzja właściciela), cztery scenariusze w `.ai/qa/zapytanie/` i `.ai/qa/kampery/`, testy w `tests/Browser/InquiryTest.php`, `tests/Browser/CamperComparisonTest.php` i `tests/Feature/Livewire/InquiryFormTest.php`. Decyzje właściciela: przy przełomie sezonów decyduje sezon odbioru (dopisane do s03-10); dwie karty to dwa zapytania wg specyfikacji; klauzula: test obecnego zachowania, zapis wersji w #67. Pułapka: sygnał `season-chosen` idzie tylko z formularza na karcie kampera (`camperPageForm`). Zostało: celowa regresja, PR, review.
- 2026-12-20: celowa regresja w #68 (minimum z sezonu zwrotu): CI padło dokładnie na dwóch nowych testach terminu na dwa sezony, PR zamknięty bez scalania. Review Codexem (nowa sesja): czysto; jego commit `5acd78e` zmienił stałe daty 2027 na rok względny w teście funkcji (niekonieczne, bo plik zamraża czas `travelTo`, ale nieszkodliwe; commit bez wpisu w dzienniku, uzupełniony tutaj). Codex za pierwszym razem nie miał sieci w piaskownicy `workspace-write`: pomogło `-c sandbox_workspace_write.network_access=true`. Zostało: odbiór scenariuszy przez właściciela, scalenie.
