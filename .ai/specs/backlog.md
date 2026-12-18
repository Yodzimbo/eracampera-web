# Backlog strony EraCampera

- **Źródło:** `.ai/specs/product-brief.md` (zakres § 5 „Teraz”, przepływy F1–F5, zasady R01–R08), kryteria ekranów `docs/design/kryteria-ekranow.md`.
- **Spisany:** 2026-12-18, po wykonaniu planu. Zgłoszenia powstały wcześniej przez `om-prepare-issue`, a plan i kolejność prac są w zgłoszeniu #31. Ten plik ich nie zastępuje, tylko zbiera je według epików.
- **Kryteria akceptacji** każdej historii są w zgłoszeniu (sekcja „Gotowe, gdy”) i w kryteriach ekranów, do których ono odsyła.

## Stan

Zakres „Teraz” jest zbudowany i scalony: wszystkie historie poniżej są zamknięte (2026-12-16 – 2026-12-18). Przed publikacją zostają treści i materiały spoza kodu: `docs/publikacja.md`.

## Epiki i historie

Epik nadrzędny: **#31 Plan budowy strony EraCampera** (lista historii w kolejności prac).

### E1. Fundament

| Historia | Przepływ / zasada | Zależy od |
|---|---|---|
| #6 Ponowne `composer setup` nie podmienia `APP_KEY` (błąd) | — | — |
| #7 Polska strona 404 w wyglądzie EraCampery | — | — |
| #12 Prosta strona główna z cenami sezonów | F3 | — |

### E2. Wspólne elementy i panel

| Historia | Przepływ / zasada | Zależy od |
|---|---|---|
| #14 Nagłówek, menu na telefonie i stopka | wszystkie | — |
| #15 Ustawienia firmy i warunki najmu w panelu | R02 | #14 |
| #16 Kampery w panelu ze zdjęciami | R04 | — |

### E3. Kampery

| Historia | Przepływ / zasada | Zależy od |
|---|---|---|
| #17 Lista kamperów `/kampery/` | F1 (poboczna droga) | #16, #14 |
| #18 Karta kampera `/kampery/{slug}/` | F1 | #16, #15 |
| #28 Porównanie kamperów | F2 | #17, #18, #20 |

### E4. Ceny i warunki

| Historia | Przepływ / zasada | Zależy od |
|---|---|---|
| #19 Pełny cennik i warunki | F3, R02, R03 | #15 |

### E5. Zapytanie

| Historia | Przepływ / zasada | Zależy od |
|---|---|---|
| #20 Strona zapytania i potwierdzenie | F1, F2, R01, R04 | #16, #15 |
| #21 Formularz zapytania w karcie kampera | F1, R04 | #18, #20, #19 |
| #22 Wysyłka zapytań do Vanyard | F5, R05 | #20 |
| #23 Maile o zapytaniu i usuwanie danych po 90 dniach | F5, R05, R06 | #20, #15 |

### E6. Treść i pomoc

| Historia | Przepływ / zasada | Zależy od |
|---|---|---|
| #24 Strony „Jak to działa”, „O nas” i „Kontakt” | F3 | #15 |
| #25 FAQ | F3 | #15, #24 |
| #26 Księga Pokładowa | F4 | #15, #24 |
| #27 Dokumenty prawne | R07 | #24, #19 |
| #11 Strona główna (pełna wersja, teksty i zdjęcia z panelu) | F1 | #14 (w planie #31 po stronach, do których prowadzi) |

### E7. Działanie bez sieci i publikacja

| Historia | Przepływ / zasada | Zależy od |
|---|---|---|
| #29 Działanie bez sieci i ikona na telefonie | F4 | #11, #26, #24 |
| #30 Przygotowanie strony do publikacji | R07, R08 | wszystkie pozostałe |

## Później (bez zgłoszeń)

Z briefu § 5 „Później”. Zgłoszenie powstaje, gdy pojawi się warunek z nawiasu.

- Sekcja opinii (co najmniej 2 prawdziwe opinie). Razem z nią: ocena 1–5, opinia jako cytat, filtr z pustym wynikiem i pola opinii; lista w `docs/design/komponenty.md` „Odłożone do ekranu opinii (S12)”.
- FAQ i instrukcje kamperów z API Vanyard (etap 3 Vanyard).
- Strony sezonowe i poradniki.
- Instagram na stronie (adres profilu).
- Kampery z Vanyard: zakres danych do ustalenia z właścicielem (D99).
