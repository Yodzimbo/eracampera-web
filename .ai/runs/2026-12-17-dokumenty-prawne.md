# Dokumenty prawne

- **Cele:** klient widzi tylko dokumenty zatwierdzone przez prawnika, a obsługa prowadzi je w panelu (zgłoszenie #27; kryteria s14-1 do s14-4, s17-5, s09-5, s03-17).
- **Specyfikacja:** `.ai/specs/implemented/2026-12-17-dokumenty-prawne.md`

Status: in-progress

## Wpisy

2026-12-17. Całość z testami: tabela `legal_documents`, cztery strony z jednego szablonu, PDF wzoru umowy, panel z podglądem, linki w stopce, cenniku i przy zgodzie.
Spis rozdziałów Księgi jest teraz wspólnym komponentem `<x-contents>`.
Zatwierdzić da się tylko treść bez pustych pól, notatek i wariantów, z potwierdzeniem przy każdym zapisie. Treści dokumentów nie ma w repozytorium.
Zostaje przegląd kodu, odbiór wyglądu i zgoda na scalenie. Mapa witryny bez projektów (druga część s14-3) powstaje w #30.

2026-12-17. Test w CI pokazał, że link do PDF z cennika staje tuż pod nagłówkiem (zakładka 0,25 px, lokalnie niewidoczna). Dodany odstęp, test wymaga teraz co najmniej 8 px. Trwa przegląd kodu.
