# Dokumenty prawne

- **Cele:** klient widzi tylko dokumenty zatwierdzone przez prawnika, a obsługa prowadzi je w panelu (zgłoszenie #27; kryteria s14-1 do s14-4, s17-5, s09-5, s03-17).
- **Specyfikacja:** `.ai/specs/implemented/2026-12-17-dokumenty-prawne.md`

Status: done

## Wpisy

2026-12-17. Całość z testami: tabela `legal_documents`, cztery strony z jednego szablonu, PDF wzoru umowy, panel z podglądem, linki w stopce, cenniku i przy zgodzie.
Spis rozdziałów Księgi jest teraz wspólnym komponentem `<x-contents>`.
Zatwierdzić da się tylko treść bez pustych pól, notatek i wariantów, z potwierdzeniem przy każdym zapisie. Treści dokumentów nie ma w repozytorium.
Zostaje przegląd kodu, odbiór wyglądu i zgoda na scalenie. Mapa witryny bez projektów (druga część s14-3) powstaje w #30.

2026-12-17. Test w CI pokazał, że link do PDF z cennika staje tuż pod nagłówkiem (zakładka 0,25 px, lokalnie niewidoczna). Dodany odstęp, test wymaga teraz co najmniej 8 px. Trwa przegląd kodu.

2026-12-17. Po przeglądzie (bez blokujących, 1 major, 5 minor, 2 nit): nieudany zapis PDF nie kasuje już starego pliku (`StoreLegalFile`), brak pliku daje 404 i wpis w logu, puste pole nie kasuje dodanego PDF, a kontrola przed zatwierdzeniem obejmuje tytuł i zapis, którego strona nie pokaże.
Bez testu zostają `DB::afterCommit` przy kasowaniu pliku i `Gate::authorize` w podglądzie: to drugie zabezpieczenie, pierwsze ma test.
Zostaje odbiór wyglądu i zgoda właściciela na scalenie.

2026-12-17. Właściciel odebrał wygląd i zgodził się na scalenie PR 48. Zadanie zamknięte.
Przed publikacją zostają teksty zatwierdzone przez prawnika, wklejone w panelu.
