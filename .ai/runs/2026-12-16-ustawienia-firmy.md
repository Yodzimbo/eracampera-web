# Ustawienia firmy i warunki najmu

- **Cele:** dane firmy i zasady najmu mają po jednym polu w panelu; telefon, adres, e-mail i dane firmy są w nagłówku, menu i stopce (zgłoszenie #15, kryteria s00-6, s00-7, s17-1, s17-2, s17-4 w zakresie danych kontaktowych).
- **Specyfikacja:** `.ai/specs/implemented/2026-12-16-ustawienia-firmy-i-warunki-najmu.md`

Status: done

## Progress

PR: #34

> Convention: `- [ ]` pending, `- [x]` done. Append ` — <commit sha>` when a step lands. Do not rename step titles.

### Phase 1: Panel

- [x] 1.1 Tabele, modele, enum, polityki i dane lokalne
- [x] 1.2 Wspólne pole kwoty
- [x] 1.3 Zasoby „Dane firmy” i „Warunki najmu”

### Phase 2: Strona

- [x] 2.1 Telefon w nagłówku i menu, kolumna „Kontakt” i dane rejestrowe w stopce
- [x] 2.2 Testy w przeglądarce i oględziny
- [x] 2.3 Mapa witryny, standardy i zgodność wsteczna

## Wpisy

2026-12-16. Specyfikacja i plan. Specyfikacja idzie w tym samym PR co kod, bo plan #31 przewiduje jeden PR na zadanie.
Obraz mapy odkładamy do #24, bo zdjęcia w panelu powstają w #16. Tabela przyjętych założeń jest w specyfikacji.

2026-12-16. Panel („Dane firmy”, „Warunki najmu”) oraz telefon, kontakt i dane rejestrowe na stronie. Rekordy powstają puste w migracji, a baza przyjmuje tylko `id = 1`, więc kod nie obsługuje braku rekordu.
Zasób z jednym rekordem to `EditRecord` pod adresem listy, z `mount()` bez parametru. Ukryte pole Filamenta nie wraca z formularza, dlatego opłatę za zwierzę czyści `EditRentalTerms`.
Seeder rozpoznaje nietknięty rekord po pustym `updated_at` i nie nadpisuje danych z panelu.
Zostaje przegląd kodu i odbiór wyglądu przez właściciela. Warunków najmu nie pokazuje jeszcze żadna strona: dojdą w #19, #20, #24 i #25.

2026-12-16. Poprawki po przeglądzie PR #34: polski numer musi mieć 9 cyfr także z `+48`, pusta klauzula to `null`, NIP w każdym układzie, linki do 2048 znaków, spacje z brzegów są obcinane. Doszły testy wartości „prawie dobrych”.
Zostaje odbiór przez właściciela.
