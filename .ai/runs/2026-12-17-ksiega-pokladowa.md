# Księga Pokładowa

- **Cele:** klient w trasie szybko znajduje instrukcję i telefon awaryjny, a obsługa zmienia rozdziały w panelu (zgłoszenie #26; kryteria s13-1, s13-2, s13-4).
- **Specyfikacja:** `.ai/specs/implemented/2026-12-17-ksiega-pokladowa.md`

Status: in-progress

## Wpisy

2026-12-17. Całość z testami. Teksty 10 rozdziałów są przepisane z prototypu bez zmian. Pozycje w menu na telefonie i w stopce pojawiły się same, bo trasa `handbook.index` już istnieje.
Pułapka: `fillForm()` w teście nie wstawia wartości domyślnych do pól wewnątrz `Repeater`, więc rodzaj fragmentu trzeba podać.
Druga: pełny zestaw testów z pokryciem przekroczył 128 MB i `queue:work` w testach maili kończył się kodem 12; testy mają teraz własny limit `--memory`.
Podpowiedź obiecuje działanie bez zasięgu, które powstaje dopiero w #29; przed publikacją (#30) musi być gotowe. Na serwerze teksty wgrywa `php artisan db:seed --class=HandbookChapterSeeder`.
Zostaje przegląd kodu i odbiór przez właściciela.
