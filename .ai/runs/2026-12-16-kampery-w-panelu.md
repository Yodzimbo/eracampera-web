# Kampery w panelu ze zdjęciami

- **Cele:** obsługa dodaje i zmienia kampery w panelu bez zmian w kodzie: dane karty, zdjęcia z opisami, rzut, status szkic albo opublikowany (zgłoszenie #16, kryteria s02-8 w zakresie danych, D84).
- **Specyfikacja:** `.ai/specs/2026-12-16-kampery-w-panelu.md`

Status: in-progress

## Progress

> Convention: `- [ ]` pending, `- [x]` done. Append ` — <commit sha>` when a step lands. Do not rename step titles.

### Phase 1: Dane

- [ ] 1.1 Tabela, model, enumy, polityka, fabryka
- [ ] 1.2 Zdjęcia: akcja `StorePhoto` i sprzątanie plików
- [ ] 1.3 Dane lokalne i link do plików

### Phase 2: Panel

- [ ] 2.1 Zasób „Kampery” z testami
- [ ] 2.2 Test w przeglądarce i oględziny
- [ ] 2.3 Mapa witryny, standardy, zgodność wsteczna, README

## Wpisy

2026-12-16. Specyfikacja i plan; specyfikacja #15 przeniesiona do `implemented/`. Pytanie o kampery z Vanyard (D99) zostaje otwarte, tabela go nie rozstrzyga.
`Illuminate\Image` z Laravela wymaga `intervention/image`, dlatego zdjęcia obrabia krótka akcja na GD.
