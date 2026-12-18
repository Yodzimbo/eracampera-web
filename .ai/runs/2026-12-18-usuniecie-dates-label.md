# Usunięcie kolumny `seasons.dates_label`

- **Cele:** usunąć nieużywaną kolumnę z tekstem terminów sezonu; terminy są w `seasons.periods` od zadania #19.
- **Specyfikacja:** brak (poprawka jednego miejsca); zapowiedź w `.ai/specs/implemented/2026-12-16-cennik-i-warunki.md`.

Status: done

## Wpisy

2026-12-18. Migracja `drop_dates_label_from_seasons_table` usuwa kolumnę; `down()` przywraca ją pustą (`nullable`), bo tekstu terminów nie da się odtworzyć. Kod przestał jej używać w PR 38, więc to osobne wydanie, jak każe `BACKWARD_COMPATIBILITY.md`.
Test cofnięcia migracji okresów cofa teraz najpierw nową migrację, inaczej stary `down()` nie znalazłby kolumny. Wpis o kolumnie zniknął z `BACKWARD_COMPATIBILITY.md`.
