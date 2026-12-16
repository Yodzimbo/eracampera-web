# Kampery w panelu ze zdjęciami

- **Cele:** obsługa dodaje i zmienia kampery w panelu bez zmian w kodzie: dane karty, zdjęcia z opisami, rzut, status szkic albo opublikowany (zgłoszenie #16, kryteria s02-8 w zakresie danych, D84).
- **Specyfikacja:** `.ai/specs/implemented/2026-12-16-kampery-w-panelu.md`

Status: done

## Progress

> Convention: `- [ ]` pending, `- [x]` done. Append ` — <commit sha>` when a step lands. Do not rename step titles.

### Phase 1: Dane

- [x] 1.1 Tabela, model, enumy, polityka, fabryka
- [x] 1.2 Zdjęcia: akcja `StorePhoto` i sprzątanie plików
- [x] 1.3 Dane lokalne i link do plików

### Phase 2: Panel

- [x] 2.1 Zasób „Kampery” z testami
- [x] 2.2 Test w przeglądarce i oględziny
- [x] 2.3 Mapa witryny, standardy, zgodność wsteczna, README

## Wpisy

2026-12-16. Specyfikacja i plan; specyfikacja #15 przeniesiona do `implemented/`. Pytanie o kampery z Vanyard (D99) zostaje otwarte, tabela go nie rozstrzyga.
`Illuminate\Image` z Laravela wymaga `intervention/image`, dlatego zdjęcia obrabia krótka akcja na GD.

2026-12-16. Model `Camper`, zdjęcia, panel „Kampery”, dane lokalne dwóch modeli i dokumenty. Szkic wymaga tylko podstaw, publikacja także danych, bez których kafel i karta nie mają sensu.
Pułapki są w `.ai/lessons.md`: rozmiar zdjęcia a kolejność zapisu w Filamencie, adres dysku z `APP_URL`, wysyłanie plików w testach przeglądarki.
Przeciągnięcie nowego zdjęcia wprost na stare gubi oba w Filamencie, dlatego przy polu jest wskazówka „najpierw usuń stare”.
Zostaje przegląd kodu i odbiór przez właściciela. Kamperów nie pokazuje jeszcze żadna strona: dojdą w #17 i #18.

2026-12-16. Poprawki po przeglądzie PR #35: nieudany zapis pliku nie kasuje starego zdjęcia, pliki sprawdzamy przed zapisem, zdjęcie bez pliku a z opisem zatrzymuje zapis, nowy kamper trafia na koniec listy, pytanie znika razem z „innym modelem”, `exif` jest w wymaganiach.
Uciętego JPEG-a nie wykrywamy: GD nie zgłasza go żadnym sygnałem. Zostaje odbiór przez właściciela.
