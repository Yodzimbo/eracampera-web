# Księga Pokładowa

- **Data:** 2026-12-17
- **Zgłoszenie:** #26
- **Kryteria:** s13-1, s13-2, s13-4, s00-1, s00-4, s00-6, s00-8; panel: `docs/design/mapa-witryny.md` § 4.8

## 📝 TLDR

Strona `/ksiega-pokladowa` z 10 rozdziałami o obsłudze kampera. Rozdziały obsługa zmienia w panelu („Księga Pokładowa”). Rozdział `#awaria` ma duży przycisk z telefonem awaryjnym.

## 📝 Strona

- Pod wstępem jest podpowiedź, jak dodać Księgę do ekranu telefonu, a pod nią spis rozdziałów.
- Adresy rozdziałów: `#toaleta`, `#truma`, `#markiza`, `#elektryka`, `#woda`, `#prad`, `#gaz`, `#gabaryty`, `#checklista`, `#awaria`.
- Numery rozdziałów wynikają z kolejności. Szkic i rozdział bez treści znikają także ze spisu.
- Ostrzeżenie ma ramkę, ikonę i słowo „Ostrzeżenie” dla czytnika ekranu.
- Telefon awaryjny pochodzi z „Danych firmy”. Gdy go brakuje, zostaje sama rada, bez pustej etykiety. Gdy brakuje wartości w radzie, zostaje sam przycisk. „Działa całą dobę” widać tylko po włączeniu tego pola w „Danych firmy”.

## 📝 Dane i panel

- Tabela `handbook_chapters`: `anchor` (unikalny), `title`, `short_title` (nazwa w spisie), `blocks`, `checklist`, `status`, `position`.
- `blocks` to lista fragmentów `type`, `title`, `text`. Rodzaje (`HandbookBlockType`): tekst, ostrzeżenie, tekst z telefonem awaryjnym.
- Adres rozdziału powstaje raz, z nazwy w spisie, i potem się nie zmienia. Panel tylko go pokazuje.
- W tekstach działają te same zmienne co na innych stronach (`ContentVariables`).
- Teksty początkowe są w `HandbookChapterSeeder`. Gdy w bazie jest już jakiś rozdział, seeder nic nie robi.

## 📝 Risks & Impact Review

- **Podpowiedź mówi „także bez zasięgu”, a działanie bez sieci powstaje w #29.** Do tego czasu strona nie jest opublikowana. #29 musi być gotowe przed #30.
- **Rozdziału `#awaria` nie da się usunąć**, bo dodany od nowa miałby inny adres. Można go ukryć jako szkic, dlatego strona offline i skróty (#29) powinny pokazywać telefon z „Danych firmy”, a nie tylko link do rozdziału.
- **Migracja** tylko dodaje tabelę. `down()` usuwa ją razem z rozdziałami.

## 📝 Resolved assumptions

| Pytanie | Przyjęte | Dlaczego |
|---|---|---|
| Treść: edytor czy fragmenty | fragmenty z rodzajem | ostrzeżenie i przycisk telefonu mają stały wygląd, obsługa go nie zepsuje |
| Kotwica jako pole w panelu | nadawana automatycznie | zmieniona psułaby zapisane linki |
| Wstęp i podpowiedź | w `lang/pl/handbook.php` | tak jak FAQ i cennik |

## 📋 Implementation Plan

1. Tabela, model, polityka, teksty początkowe.
2. Panel „Księga Pokładowa”.
3. Strona i testy.
