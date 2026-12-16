# Pełny cennik i warunki

- **Data:** 2026-12-16
- **Zgłoszenie:** #19
- **Prototype:** `prototypes/makiety/` (ekran s09)

## 📝 TLDR

`/cennik` pokazuje dziś tylko ceny sezonów, a terminy są zwykłym tekstem. Po zmianie klient widzi tu wszystkie koszty i zasady: co jest w cenie, dodatki, kaucję, przykład tygodnia, zadatek, rezygnację i opłaty. Terminy sezonów stają się prawdziwymi datami, więc dla dnia odbioru da się ustalić sezon (potrzebne w #20 i #21).

## 📝 Zachowanie

| Gdy | To |
|---|---|
| obsługa wpisze okres „od 1.11 do 31.03” | cennik, strona główna i karta kampera pokazują „listopad–marzec” |
| okres nie obejmuje pełnych miesięcy | widać dni: „15 czerwca – 31 sierpnia” |
| okres nachodzi na inny sezon albo na drugi okres tego samego sezonu | panel nie zapisuje i mówi, z czym się pokrywa |
| jakiś dzień roku nie ma sezonu | lista sezonów w panelu podaje te dni; zapis jest możliwy |
| obsługa doda pozycję „w cenie” albo opublikuje dodatek | pojawia się w cenniku; dodatek także na karcie kampera, pod „Na życzenie, za dopłatą” |
| pole w warunkach najmu jest puste | nie ma po nim śladu: ani zdania, ani etykiety; pusta sekcja znika z nagłówkiem |
| zmieni się cena sezonu albo opłata serwisowa | przykład tygodnia liczy się od nowa |
| konto bez uprawnień obsługi otworzy nowe ekrany panelu | dostaje odmowę (403) |

## 📝 Architektura

- **Okres w roku** to `App\Data\YearPeriod`: dzień i miesiąc bez roku, bo sezony powtarzają się co rok. Umie sprawdzić, czy zawiera dzień, czy nachodzi na inny okres i jak się nazywa. Okres może przechodzić przez Nowy Rok. 29 lutego liczy się jak 28 lutego.
- **Sezon dla daty:** `Season::forDate()`. Zwraca `null`, gdy dzień nie należy do żadnego sezonu.
- **Teksty cennika** składa `App\View\PricingPage`, tak jak `CamperPage` na karcie kampera. Widok tylko je wypisuje.
- **Kolejność w panelu** (na końcu listy, przeciąganie) jest w czterech modelach, więc trafia do wspólnej cechy `HasPosition`. Nowy sezon przestaje wskakiwać na początek listy.
- **Uprawnienia:** cztery takie same polityki dziedziczą po `StaffPolicy`.

Odrzucone: daty z rokiem (cennik wygasałby co roku i dla późniejszych terminów nie byłoby sezonu), osobna tabela okresów (czytamy je zawsze razem z sezonem, a sezonów jest kilka).

## 📝 Dane

| Tabela | Zmiana |
|---|---|
| `seasons` | nowa kolumna `periods` (`jsonb`, domyślnie `[]`): lista `{from, to}` w zapisie `MM-DD`; `dates_label` może być pusta i nie jest już używana |
| `rental_terms` | `custom_quote_after_days`: najem dłuższy niż tyle dni wyceniamy indywidualnie (1–365, może być puste) |
| `included_items` (nowa) | `name` (unikalna), `position` |
| `addons` (nowa) | `name` (unikalna), `description`, `price_grosze`, `unit`, `status` (szkic albo opublikowany), `position` |

Kolumnę `dates_label` usuniemy osobnym PR-em, zgodnie z `BACKWARD_COMPATIBILITY.md`. Tekstu nie da się pewnie zamienić na daty, więc istniejące sezony obsługa uzupełnia w panelu; lokalnie robi to seeder.

Progi rezygnacji w panelu muszą mieć próg „0 dni”, żeby obejmowały każdy dzień (s09-2).

## 📝 UI/UX

Kolejność sekcji jak w prototypie: ceny → w cenie najmu → dodatki (`#dodatki`) → kaucja i opłaty → przykład tygodnia (`#przyklad`) → zadatek i rezygnacja → opłaty dodatkowe → warunki (`#warunki`) → „Sprawdź wolny termin” (pojawi się sam ze stroną zapytania, #20).

Różnice wobec prototypu:

- przykład ma nagłówek „Sezon wysoki – tydzień (7 dób)”, bo nazwa sezonu pochodzi z panelu i nie da się jej odmienić;
- opłaty dodatkowe są listą z kwotami, a nie jednym zdaniem, bo przychodzą z panelu;
- gdy jest opłata serwisowa, przykład ma wiersz „Razem”.

## 📝 Edge Cases & Failure Scenarios

- **Zmiana granicy dwóch sezonów:** najpierw skraca się jeden, potem wydłuża drugi. W międzyczasie powstaje luka, dlatego luka nie blokuje zapisu.
- **Sezon z minimum dłuższym niż 7 dób** nie trafia do przykładu tygodnia.
- **Jeden sezon albo równe ceny:** jeden przykład zamiast dwóch.
- **Dodatek bez ceny:** widać nazwę i opis, bez ceny.
- **Dokumenty prawne:** linków nie ma, dopóki nie powstaną zatwierdzone dokumenty (#27, s09-5).

## 📝 Risks & Impact Review

- Migracja dodaje kolumny i tabele, niczego nie usuwa. `down()` usuwa je razem z danymi, a pustym `dates_label` wpisuje pusty tekst.
- Przykład tygodnia to jedyne miejsce z kwotą za dłuższy najem i jest podpisany „przykład, bez limitu km”. Kwoty za wybrany termin dalej nie liczymy (D45).

## 📝 Resolved assumptions (autonomous defaults)

| Pytanie | Przyjęte | Dlaczego |
|---|---|---|
| Daty z rokiem czy co roku takie same? | co roku takie same | teksty w prototypie nie mają roku, a cennik nie wygasa |
| Ikona pozycji „w cenie” (mapa § 4.4)? | bez pola | prototyp ma wszędzie ten sam ptaszek |
| Zdjęcie i zawartość pakietu w dodatku? | bez pól | prototyp ich nie pokazuje, zdjęć nie ma, a zawartość pakietów czeka na decyzję |
| Opłata za tankowanie w zdaniu o paliwie? | w opłatach dodatkowych | kwota ma mieć jedno miejsce |
| Wstęp do warunków mówi o zapoznaniu się z dokumentami? | na razie nie | dokumentów jeszcze nie ma (#27) |

## 📋 Implementation Plan

### Phase 1: Dane i panel

1. `YearPeriod` z testami; migracje, modele, wspólna kolejność i polityki.
2. Okresy w formularzu sezonu z kontrolą nakładania i listą dni bez sezonu.
3. Zasoby „W cenie najmu” i „Dodatki”, próg wyceny indywidualnej, próg 0 dni w rezygnacji.

### Phase 2: Strona

1. `PricingPage` i pełny widok `/cennik`.
2. Dodatki na karcie kampera, „Zobacz cennik i warunki”, „Wyposażenie” w stopce.
3. Testy w przeglądarce i oględziny przy 320, 360, 390 i 1440 px.
