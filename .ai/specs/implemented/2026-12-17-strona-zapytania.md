# Strona zapytania i potwierdzenie

- **Data:** 2026-12-17
- **Zgłoszenie:** #20
- **Prototype:** `prototypes/makiety/` (ekrany s04, s05)

## 📝 TLDR

Na stronie nie da się dziś wysłać zapytania. Dodajemy `/zapytanie` z formularzem i `/zapytanie/wyslano` z potwierdzeniem. Zapytanie zawsze najpierw trafia do bazy, a obsługa widzi je w panelu. Z nowymi stronami same pojawią się gotowe już przyciski: „Zapytaj o ten kamper”, „Sprawdź wolny termin” i „Pomóżcie mi wybrać”.

## 📝 Zachowanie

| Gdy | To |
|---|---|
| klient wyjdzie z pola z błędem | komunikat jest pod polem i znika, gdy wartość jest poprawna; w trakcie pierwszego pisania błędu nie ma |
| wyśle formularz z błędami | widzi „Popraw zaznaczone pola (N)” z linkami do pól; N maleje z każdą poprawką |
| termin jest krótszy niż minimum sezonu albo osób jest więcej niż miejsc | widzi podpowiedź, a zapytanie i tak może wysłać |
| zapytanie zapisze się w bazie | trafia na „Dziękujemy, zapytanie dotarło.” z podsumowaniem i trzema krokami |
| kliknie dwa razy albo odświeży potwierdzenie | zapytanie jest jedno |
| baza albo serwer zawiedzie | „Nie udało się wysłać zapytania. Zadzwoń:” z numerem; dane zostają w formularzu |
| nie ma sieci | „Brak sieci. Zadzwoń:” z numerem; dane zostają, nic nie wysyła się samo |
| wejdzie na potwierdzenie bez wysłanego zapytania | przechodzi na `/zapytanie` |
| adres ma `?kamper=`, `?od=`, `?do=`, `?osoby=` albo `?pomoc=1` | pola są wypełnione; nieznane wartości są pomijane bez komunikatu |

## 📝 Architektura

- **Formularz** to komponent Livewire `InquiryForm`. Pola i reguły są w jednej klasie `App\Livewire\Forms\InquiryFields`; użyje jej też formularz na karcie kampera (#21) i szybki formularz (#11). Serwer sprawdza wszystko od nowa przy wysłaniu.
- **Zapis** robi akcja `SubmitInquiry` na danych `InquiryData`. Numer zgłoszenia (`external_ref`, UUID) powstaje przy otwarciu formularza, klient go nie zmieni, a baza przyjmuje go raz. Dlatego drugie wysłanie nie tworzy drugiego zapytania, tylko zapisuje w nim najnowsze dane: klient, do którego nie dotarła odpowiedź, mógł je poprawić. Ten numer pójdzie potem do Vanyard; co zrobić z poprawką po wysłaniu, rozstrzyga #22.
- **Błąd zapisu** kończy się odpowiedzią 503. Przeglądarka pokazuje wtedy komunikat z telefonem, tak samo jak przy awarii całego serwera. W logu jest tylko rodzaj błędu: treść wyjątku bazy zawierałaby dane klienta.
- **Potwierdzenie** czyta zapytanie po identyfikatorze z sesji, nie z adresu. Ma `noindex` i zakaz zapisu w pamięci przeglądarki. Adres po wysłaniu ma podpis ważny 10 minut i tylko z ważnym podpisem potwierdzenie pokazuje dane z sesji: odświeżenie zaraz po wysłaniu je pokazuje, a późniejsze wejście, także z historii, prowadzi do formularza (#89). Gdy przeglądarka nie trzyma sesji, klient widzi samo podziękowanie, bez danych.
- **Niewysłane dane** i zaszyfrowany numer zgłoszenia zostają w pamięci karty przeglądarki (`sessionStorage`). „Wstecz” i odświeżenie tego samego adresu je przywracają, a numer idzie razem z wysyłką, więc ponowne wysłanie to dalej jedno zapytanie. Każde niewysłane zapytanie ma osobny zapis, więc formularz na innej karcie kampera go nie kasuje (#21). Wszystkie znikają po wysłaniu albo z końcem sesji karty. Nowe wejście na stronę zaczyna od pustego formularza.
- **Po obejrzeniu potwierdzenia** (`confirmed_at`) zapytanie jest zamknięte: formularz w powielonej karcie wysyła nowe i nie nadpisuje starego. Następny numer jest wyliczany z poprzedniego, więc ponowiona wysyłka z kopii też daje jedno zapytanie.
- **Wygasła sesja** (419): formularz wczytuje się od nowa z zachowanymi danymi i prosi o ponowne wysłanie.
- **Przed wczytaniem skryptów** formularz jest zablokowany, żeby nie przyjmował danych, które by zginęły.
- **UTM** zapamiętuje w sesji `RememberCampaign` na stronach publicznych: adres pierwszego wejścia i pierwsze znalezione `utm_source`, `utm_medium`, `utm_campaign`. Bez nowych ciasteczek.

## 📝 Ochrona przed spamem

- Ukryte pole, którego człowiek nie widzi. Wypełnione zatrzymuje wysyłkę.
- Najwyżej 5 nowych zapytań w 10 minut z jednego adresu IP. Nieudane próby i ponowienia się nie liczą. Adres trzymamy tylko w liczniku, jako skrót.

W obu przypadkach widać komunikat z telefonem, a nie fałszywe potwierdzenie: prawdziwy klient, którego filtr zatrzyma przez pomyłkę, ma o tym wiedzieć.

## 📝 Dane: `inquiries`

| Kolumna | Uwagi |
|---|---|
| `external_ref` | UUID, unikalny |
| `source` | enum `InquirySource`: strona zapytania albo karta kampera |
| `camper_name`, `camper_class` | kopia nazwy i klasy Vanyard z chwili wysłania; puste znaczy „Bez znaczenia” |
| `pickup_date`, `return_date` | same daty |
| `flexible_days`, `people` | 0, 1, 3 albo 7; 1 do liczby miejsc w największym kamperze |
| `name`, `email`, `phone`, `message` | do 200, 255, 40 i 5000 znaków; e-mail albo telefon |
| `consented_at`, `confirmed_at` | chwila zgody; chwila, w której klient zobaczył potwierdzenie |
| `landing_page`, `utm` | pierwsze wejście i kampania |

W panelu zapytania są tylko do odczytu: nikt ich nie doda, nie zmieni ani nie usunie. Status wysyłki dojdzie w #22, usuwanie danych po 90 dniach w #23.

## 📝 Edge Cases & Failure Scenarios

- **Kamper zdjęty ze strony, gdy klient wypełnia formularz:** błąd przy polu „Kamper”, reszta zostaje.
- **Dziwne znaki w UTM:** są usuwane, żeby nie zatrzymały zapisu.
- **Powrót „wstecz” po wysłaniu:** nowy, pusty formularz z nowym numerem.
- **„Dziś” po północy:** liczone w czasie polskim.
- **Puste pola w panelu** (telefon, czas odpowiedzi, zadatek): zdania układają się bez nich.

## 📝 Risks & Impact Review

- Pierwsze dane osobowe w bazie. Widzi je tylko obsługa. Przed publikacją potrzebne: polityka prywatności (#27), treść zgody od prawnika i usuwanie po 90 dniach (#23).
- Migracja dodaje jedną tabelę. `down()` usuwa ją z zapytaniami.
- Limit z jednego adresu wymaga na serwerze poprawnego adresu klienta zza pośrednika (do ustawienia przy wdrożeniu).

## 📝 Resolved assumptions (autonomous defaults)

| Pytanie | Przyjęte | Dlaczego |
|---|---|---|
| Sposób ochrony przed spamem? | ukryte pole i limit | bez zewnętrznej usługi, ciasteczek i utrudnień dla klienta |
| Zdanie o podsumowaniu wysłanym mailem? | dopiero z mailami (#23) | dziś byłoby nieprawdą |
| Link do polityki przy zgodzie? | dojdzie z dokumentem (#27) | link nie może prowadzić donikąd |
| Odmiana sezonu w podpowiedzi? | „Sezon wysoki: minimalny najem to 7 dób…” | nazwa pochodzi z panelu |

## 📋 Implementation Plan

### Phase 1: Dane i zapis
1. Tabela, model, polityka, panel do odczytu.
2. Reguły, akcja zapisu, zapamiętanie kampanii.

### Phase 2: Strona
1. Formularz z błędami, podpowiedziami i komunikatami o awarii.
2. Potwierdzenie, przyciski w nagłówku i link „Pomóżcie mi wybrać”.
3. Testy w przeglądarce i oględziny przy 320, 360, 390 i 1440 px.
