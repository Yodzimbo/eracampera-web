# Zasady przeglądu kodu

Czytają je ludzie i skille `om-code-review` oraz `om-auto-review-pr`. Zasady pisania kodu są w [`.ai/specs/engineering-standards.md`](.ai/specs/engineering-standards.md); tutaj jest to, jak oceniać zmianę. Gdy dokumenty się różnią, obowiązują standardy, a różnicę trzeba zgłosić.

## Kolejność

1. **Zgodność z celem:** zgłoszenie, specyfikacja, kryteria w `docs/design/kryteria-ekranow.md`, zakres i decyzje w `.ai/specs/product-brief.md`.
2. **Dane i bezpieczeństwo:** zapytania klientów, dane osobowe, dostęp do panelu.
3. **Zgodność wsteczna:** [`BACKWARD_COMPATIBILITY.md`](BACKWARD_COMPATIBILITY.md).
4. **Poprawność i testy.**
5. **Czytelność i zgodność ze standardami.**

Przed oceną uruchom sprawdzenia z `.ai/agentic.config.json`: `npm run build`, `composer lint`, `bash .github/scripts/tokens.sh`, `composer coverage`, `composer test:mutate`. Przy zmianie widoku także `composer test:browser`.

## Waga uwagi

| Waga | Kiedy | Co dalej |
|---|---|---|
| blocker | każdy punkt z listy „Blokuje scalenie” w standardach; niezgodna zmiana bez drogi z `BACKWARD_COMPATIBILITY.md` | poprawka przed scaleniem |
| major | błąd w realnej sytuacji, brak testu do naprawionego błędu, osłabiony test, złamany kierunek zależności | poprawka przed scaleniem, chyba że właściciel zdecyduje inaczej |
| minor | punkt z listy „Do poprawy” bez wpływu na działanie | poprawić, nie blokuje |
| nit | drobiazg, kwestia gustu | do decyzji autora |

Uwaga ma podawać plik, linię, skutek i propozycję poprawki. Nie zgłaszaj tego, co pilnują Pint i Larastan.

## Co sprawdzić w tym projekcie

### Panel (Filament)
- Nowy model w panelu ma politykę ze wszystkimi metodami (dziedziczy po `StaffPolicy`, jak `SeasonPolicy`), oraz test odmowy dla konta bez `is_staff`.
- Własne akcje w panelu sprawdzają uprawnienia same.
- `strictAuthorization()` w `AdminPanelProvider` zostaje włączone.

### Strona (Blade, Livewire)
- Widok nie pyta bazy. Dane przygotowuje kontroler albo komponent.
- Livewire jest tylko tam, gdzie strona reaguje bez przeładowania. Strona bez formularza nie ładuje jego skryptów.
- Teksty są w `lang/pl`, kolory i odstępy z `docs/design/tokens.css`, liczby z panelu.
- `{!! !!}` występuje tylko w miejscach z listy w `.ai/specs/engineering-standards.md` („Treść z panelu”); każde inne użycie to błąd.
- Brak przewijania w bok przy 320, 360, 390 i 1440 px. Działa klawiatura i widać fokus.
- Jest stan pusty, tak jak w cenniku bez sezonów.

### Dane
- Kwoty są w groszach, w polach z końcówką `_grosze`. Na stronie pokazuje je wspólny komponent ceny.
- Migracja z gałęzi `main` nie jest zmieniana; nowa zmiana to nowa migracja z działającym `down()`.
- Zapytanie do bazy nie wykonuje się w pętli. `Model::shouldBeStrict()` zostaje włączone poza produkcją.

### Zapytania klientów (gdy powstaną)
- Najpierw zapis w bazie, potem wysyłka z kolejki. Ponowienie nie tworzy drugiego zgłoszenia.
- Dane klienta nie trafiają do logów, wyjątków, zrzutów ekranu ani komentarzy w PR.
- Walidacja działa po stronie serwera i jest jedna dla wszystkich formularzy.

### Testy
- Nowe zachowanie ma test, a test kryterium ma w nazwie jego numer, np. `s03-5`.
- Testy działają na PostgreSQL i nie łączą się z siecią.
- 100% pokrycia to minimum, a nie dowód: sprawdź, czy test zawiedzie, gdy zepsuć zachowanie.

### Repozytorium i CI
- W zmianie nie ma sekretów, danych klientów, zdjęć bez licencji ani projektów dokumentów prawnych.
- Akcje w `.github/` są przypięte do pełnego commita, a uprawnienia zostają `contents: read`. Wyjątek: workflow `Wydanie` (`.github/workflows/release.yml`) ma `contents: write` i `checks: read`, bo tworzy tag i GitHub Release (`.ai/specs/implemented/2026-12-22-akcja-wydawnicza.md`).
- Nowy pakiet ma uzasadnienie. Nowy framework lub biblioteka interfejsu wymaga zgody właściciela.

## Wynik

Na końcu: `approve` albo `request changes`, lista sprawdzeń z wynikami i to, czego nie sprawdzono. Dobry wynik przeglądu nie oznacza zgody na scalenie: tę daje właściciel ([`SDLC.md`](SDLC.md)).
