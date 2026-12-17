# Strony „Jak to działa”, „O nas” i „Kontakt”

- **Data:** 2026-12-17
- **Zgłoszenie:** #24
- **Kryteria:** s08-1, s08-2, s11-1, s11-2, s12-1, s12-2, s00-1, s00-4; panel: `docs/design/mapa-witryny.md` § 4.6

## 📝 TLDR

Trzy nowe strony o stałym układzie. Teksty i zdjęcia obsługa zmienia w panelu („Strony”). Liczby w tekstach to zmienne, np. `{kaucja}`, więc zawsze zgadzają się z cennikiem. Z tego samego rozwiązania skorzysta strona główna (#11).

## 📝 Strony

| Strona | Z panelu „Strony” | Z innych miejsc w panelu |
|---|---|---|
| `/jak-to-dziala` | wstęp, kroki, „Spakuj ze sobą” | „W kamperze już jest” z „W cenie najmu” i dodatków, wymagania z „Warunków najmu” |
| `/o-nas` | wstęp, „Kim jesteśmy”, „Kto za tym stoi”, „Jak pracujemy”, zdjęcia | liczba aut i modeli z opublikowanych kamperów |
| `/kontakt` | wstęp, obraz mapy | telefon, e-mail, godziny, adres, dojazd, link do trasy i dane firmy z „Danych firmy” |

- Układ i kolejność sekcji są stałe. Pusta sekcja znika, bez pustych ramek.
- „Kto za tym stoi” pokazuje się dopiero, gdy jest i tekst, i zdjęcie (s11-2).
- Na kontakcie nie ma formularza, tylko przycisk do `/zapytanie` (D13). Mapa to zwykły obraz, a „Wyznacz trasę” jest linkiem (Q8).
- Linki w nagłówku, menu i stopce pojawiają się same.

## 📝 Zmienne w tekstach

- Wartości biorą się z „Danych firmy”, „Warunków najmu” i kamperów. Panel pokazuje listę zmiennych z obecną wartością i nie przyjmuje nieznanych.
- Każde zdanie pola tekstowego stoi w osobnym wierszu. Zdanie ze zmienną bez wartości nie pokazuje się klientowi. W edytorze „Kim jesteśmy” działa to na cały akapit. Krok bez żadnego zdania znika.
- Tytuły, pola dla Google i opisy zdjęć są zwykłym tekstem. Panel nie przyjmuje w nich nawiasów `{ }`.

## 📝 Dokumenty na odbiór (s08-2)

Nowa lista w „Warunkach najmu” jest jedynym źródłem, dla tej strony, FAQ (#25) i regulaminu (#27). Dopóki właściciel nie zdecyduje, czy potrzebny jest jeden, czy dwa dokumenty tożsamości, lista jest pusta, a zdanie się nie pokazuje. Dane przykładowe mają dwa, jak w prototypie.

## 📝 Dane

- Tabela `pages`: `key` (`PageKey`), `content` (jsonb), `seo_title`, `seo_description`. Trzy rekordy z tekstami początkowymi tworzy migracja; w panelu można je tylko zmieniać.
- `rental_terms.pickup_documents`: lista tekstów.
- Zdjęcia jak przy kamperach: ten sam dysk i sprawdzanie, katalog `pages`. Stary plik znika po podmianie.

## 📝 Risks & Impact Review

- **Niepotwierdzone zdania:** w tekście początkowym nie ma zdań, które prototyp oznacza „do potwierdzenia”: że kampery przygotowuje sama firma i co obejmuje sprzątanie (ozonowanie, przegląd gazu i wody). Po potwierdzeniu obsługa dopisze je w panelu.
- **Tekst z edytora** przechodzi przez `<x-rich-text>`, a wartości zmiennych są zabezpieczone przed HTML.
- **Migracja:** `down()` usuwa tabelę razem z tekstami wpisanymi w panelu i kolumnę.

## 📝 Resolved assumptions

| Pytanie | Przyjęte | Dlaczego |
|---|---|---|
| Dowolne klocki czy stały układ? | stały układ | tak mówi zgłoszenie; prostsze dla obsługi i zgodne z makietą |
| Status szkicu dla strony? | brak | linki do tych stron są stałe; niegotową sekcję zostawia się pustą |

## 📋 Implementation Plan

1. Tabela, model, teksty początkowe, dokumenty w warunkach najmu.
2. Zmienne w tekstach.
3. Panel: „Strony”, wspólne pole zdjęcia.
4. Trzy strony i testy.
