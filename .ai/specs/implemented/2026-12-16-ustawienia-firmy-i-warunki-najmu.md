# Ustawienia firmy i warunki najmu

- **Data:** 2026-12-16
- **Zgłoszenie:** #15
- **Prototype:** `prototypes/makiety/` (ekran s17)

## 📝 TLDR

Telefon, adres, kaucja czy wiek kierowcy nie mają dziś pól w panelu, więc strona nie może ich pokazać. Dodajemy w panelu dwa rekordy: **Dane firmy** i **Warunki najmu**. Każda wartość ma tam jedno pole. Dane kontaktowe od razu trafiają do nagłówka, menu na telefonie i stopki; warunki najmu pokażą dopiero kolejne strony (#19, #20, #24, #25).

## 📝 Zachowanie

| Gdy | To |
|---|---|
| obsługa wpisze telefon | na każdej stronie, także 404, jest w nagłówku (od 1280 px, jak w prototypie), na końcu menu na telefonie i w stopce; dotknięcie dzwoni |
| obsługa wpisze adres odbioru, e-mail, Instagram albo Facebook | są w kolumnie „Kontakt” w stopce |
| obsługa wpisze nazwę, NIP albo REGON | są w dolnym pasku stopki |
| pole jest puste | nie ma po nim śladu: ani etykiety, ani pustego linku; bez żadnych danych nie ma całej kolumny „Kontakt” |
| obsługa zmieni wartość | zmienia się na wszystkich stronach od następnego wejścia |
| konto bez uprawnień obsługi otworzy adres w panelu | dostaje odmowę (403) |

Panel pozwala zapisać niepełne dane. Komplet sprawdzimy przed publikacją (#30), bo części wartości właściciel jeszcze nie ma.

## 📝 Architektura

- **Jeden rekord.** Wiersz powstaje pusty w migracji, a baza przyjmuje tylko `id = 1`. Nie da się więc dodać drugiego ani trafić na brak rekordu. Kod czyta go przez `CompanySettings::current()` i `RentalTerms::current()`.
- **Panel.** Zwykły zasób Filamenta jak `Seasons`, ale tylko ze stroną edycji pod adresem listy (`/admin/company-settings`, `/admin/rental-terms`). Uprawnienia biorą się z polityki, w której tworzenie i usuwanie jest zabronione każdemu.
- **Strona.** `SiteHeader` i `SiteFooter` same pobierają ustawienia, bo strona 404 nie ma kontrolera. To dwa krótkie odczyty na stronę. Pamięci podręcznej nie dodajemy: zmiana ma być widoczna od razu.
- **Numer telefonu** zamienia na link jeden komponent, `<x-phone-link>`. Dziewięć cyfr dostaje `+48`, żeby numer działał też z zagranicy.
- **Kwoty w panelu** (złote na ekranie, grosze w bazie) wpisuje wspólne pole `MoneyInput`. Dotąd był to kod w formularzu sezonu.

Odrzucone: pakiet `spatie/laravel-settings` (nowa zależność dla dwóch rekordów), tabela klucz–wartość (bez typów i bez sprawdzania w bazie).

## 📝 Dane

Wszystkie pola mogą być puste. Puste znaczy „jeszcze nie ustalone”.

### `company_settings`

| Pole | Kolumna | Sprawdzanie |
|---|---|---|
| Nazwa, forma prawna, adres siedziby | `legal_name`, `legal_form`, `registered_address` | długość |
| NIP, REGON | `nip`, `regon` | 10 cyfr (myślniki i odstępy dowolnie); 9 albo 14 cyfr |
| Adres odbioru i zwrotu | `pickup_address` | długość |
| Telefon, telefon awaryjny | `phone`, `emergency_phone` | 9 cyfr albo numer z `+` i kierunkowym |
| Telefon awaryjny całodobowy | `emergency_phone_is_24h` | tak/nie, domyślnie nie |
| E-mail | `email` | adres e-mail |
| Godziny kontaktu, wydania, zwrotu | `contact_hours`, `pickup_hours`, `return_hours` | długość |
| Czas odpowiedzi na zapytanie | `response_time` | długość |
| Opis dojazdu, parking dla auta klienta | `directions`, `customer_parking` | długość |
| Link do mapy, Instagram, Facebook, opinie Google | `map_url`, `instagram_url`, `facebook_url`, `google_reviews_url` | tylko `http` i `https` |
| Klauzula przy formularzu | `inquiry_privacy_notice` | HTML z edytora (pogrubienie, kursywa, link) |

### `rental_terms`

| Pole | Kolumna | Sprawdzanie |
|---|---|---|
| Wiek kierowcy, staż prawa jazdy | `min_driver_age`, `min_license_years` | 18–99, 0–50 lat |
| Kaucja: kwota, forma | `deposit_grosze`, `deposit_method` | kwota od 0 |
| Zwrot kaucji bez uwag / z rozliczeniem | `deposit_return_days`, `deposit_settlement_days` | 1–365 dni roboczych |
| Udział własny w szkodzie | `damage_excess_grosze` | kwota od 0 |
| Zadatek: procent, termin wpłaty | `advance_percent`, `advance_due_days` | 1–100%, 1–365 dni |
| Termin dopłaty | `balance_due_days` | 0–365 dni przed odbiorem |
| Opłata serwisowa | `service_fee_grosze` | kwota od 0; **0 znaczy „bez opłaty”** |
| Limit kilometrów | `mileage_limit` | długość |
| Zwierzęta: zasada, opłata | `pet_policy` (enum `PetPolicy`), `pet_fee_grosze` | `not_allowed` albo `with_consent`; opłata tylko przy zgodzie |
| Kraje wyłączone | `excluded_countries` | lista nazw |
| Progi rezygnacji | `cancellation_tiers` | lista `{days_before, refund_percent}`, bez powtórzonych dni |
| Opłaty dodatkowe | `extra_charges` | lista `{name, amount_grosze, unit}` |

Listy są w kolumnach `jsonb` z domyślną pustą listą: zawsze czytamy je w całości i nic się do nich nie odwołuje.

Dane lokalne z seedera: firma jest zmyślona (`example.com`), warunki najmu pochodzą z prototypu (do potwierdzenia przez właściciela i prawnika), a wartości bez żadnej propozycji zostają puste. Na serwerze seeder nic nie robi.

## 📝 UI/UX

Wygląd jak w prototypie, ekran s17. W stopce „Kontakt” jest ostatnią kolumną; na telefonie zajmuje całą szerokość. Długi e-mail łamie się zamiast wystawać.

## 📝 Edge Cases & Failure Scenarios

- **Numer wpisany tekstem** („zadzwoń”) albo link `javascript:`: panel odrzuca z komunikatem po polsku.
- **Zmiana zasady na „bez zwierząt”**: opłata za zwierzę jest czyszczona, żeby nie wróciła na stronę przypadkiem.
- **Baza nie działa**: strona 404 też nie, bo stopka czyta bazę. Pozostałe strony już dziś od niej zależą.

## 📝 Risks & Impact Review

- **Migracja** tylko dodaje dwie tabele. `down()` je usuwa razem z wpisanymi danymi; przed cofnięciem na serwerze trzeba zrobić kopię.
- **Klauzula** jest HTML-em z edytora. Dziś nigdzie jej nie wyświetlamy. Strona zapytania (#20) musi ją oczyścić w jednym komponencie, zgodnie ze standardami § 2.

## 📝 Resolved assumptions (autonomous defaults)

| Pytanie | Przyjęte | Dlaczego |
|---|---|---|
| Czy pola oznaczone w mapie jako wymagane blokują zapis? | nie | właściciel nie ma jeszcze wszystkich danych, a pustych pól klient nie widzi |
| Gdzie jest obraz mapy z § 4.1? | dojdzie z kontaktem (#24) | zdjęcia w panelu i ich zasady powstają w #16 |
| Parking klienta: tak/nie i tekst? | sam tekst | „tak” bez opisu nic nie mówi, a puste pole i tak znika |
| Kraje wyłączone: kody czy nazwy? | nazwy | klient czyta nazwy |

## 📋 Implementation Plan

### Phase 1: Panel

1. Tabele, modele, enum, polityki i dane lokalne; test migracji w obie strony.
2. Wspólne pole kwoty, użyte w sezonach i warunkach.
3. Zasoby „Dane firmy” i „Warunki najmu” z testami zapisu, błędów i odmowy dostępu.

### Phase 2: Strona

1. Telefon w nagłówku i menu, kolumna „Kontakt” i dane rejestrowe w stopce; testy funkcji.
2. Testy w przeglądarce i oględziny przy 320, 360, 390 i 1440 px.
3. Mapa witryny, standardy i zgodność wsteczna.
