# Brief strony EraCampera

- **Status:** zatwierdzony 2026-12-16 (D86). Wersja do repozytorium: bez analizy rynku i bez szczegółów integracji; te są w karcie projektu.
- **Prototype:** `prototypes/makiety/`. Kryteria akceptacji ekranów: `docs/design/kryteria-ekranow.md` (zatwierdzone 2026-12-16, D85).
- **Źródła:** treści strony, research i dziennik decyzji (D1–D88) są w karcie projektu, poza repozytorium. Numery D, L i K objaśnia `docs/design/README.md`.

**Skąd wiemy.** Rozmów z klientami nie było (D6: ścieżka szybka). Każde stwierdzenie ma oznaczenie:
**[DECYZJA]** to wybór właściciela, **[RESEARCH]** to przegląd rynku z października 2026, a **[ZAŁOŻENIE]** nie zostało sprawdzone z klientami. Jedynym sprawdzeniem z prawdziwą osobą w sprincie jest test S5.1 (16.12: osoba spoza projektu wysłała zapytanie sama; czasu nie zapisano).

## 1. Problem

- **Klient** planuje wyjazd kamperem, często pierwszy raz, i nie wie, ile wynajem naprawdę kosztuje, jakie są zasady kaucji, zadatku i anulowania ani czy poradzi sobie z prowadzeniem i obsługą kampera. [RESEARCH]
- **Firma:** treść obecnej strony na WordPressie edytuje się z trudem, nie da się zrobić PWA, a zapytania idą mailem z formularza zamiast do kolejki Vanyard. [DECYZJA D3, D1]
- **Widoczność:** marka jest nowa i dopiero buduje pozycję w wyszukiwarce. [RESEARCH]

## 2. Odbiorcy

| Kto | Czego potrzebuje | Skąd wiemy |
|---|---|---|
| **Para** (wyjazd we dwoje, weekend lub tydzień) | szybko zobaczyć auto dla dwojga i cenę za termin | treść strony głównej od zespołu (S03) [ZAŁOŻENIE] |
| **Rodzina z dziećmi** (wakacje) | liczba miejsc do spania, układ łóżek, koszt tygodnia razem | jw. [ZAŁOŻENIE] |
| **Pierwszy raz kamperem** (cecha, która może dotyczyć obu grup) | pewność, że wystarczy prawo jazdy kat. B, instruktaż przy odbiorze, Księga Pokładowa | najczęstsza obawa nowych klientów [RESEARCH] |
| **Klient w trasie** (po odbiorze) | instrukcja obsługi i telefon awaryjny także bez zasięgu | D3 (PWA) [DECYZJA] |
| **Obsługa EraCampera** | edycja treści i cen bez programisty; zapytania w Vanyard ze źródłem (UTM) | D1, D3 [DECYZJA] |

Kontekst wejścia: przeważnie telefon, często z reklamy albo wyszukiwarki. [ZAŁOŻENIE: to sprawdza pytanie prototypu S3.1]

## 3. Cele i miary

1. **Zapytanie z telefonu.** Osoba z reklamy w mniej niż 2 minuty dochodzi od wejścia do wysłanego zapytania i wie, co będzie dalej: kiedy dostanie odpowiedź, kiedy płaci zadatek, jak wygląda odbiór. *Miara w sprincie:* test S5.1. *Po starcie:* liczba zapytań w Vanyard według UTM.
2. **Zaufanie przez jasne liczby.** Strona pokazuje cenę brutto, kwotę „do zapłaty razem” za przykładowy tydzień, zadatek, kaucję z procedurą zwrotu, zasady anulowania i zasadę dotyczącą zwierząt. Każda liczba ma jedno źródło w CMS-ie i jest spójna na wszystkich stronach. [RESEARCH]
3. **SEO lokalne.** Strona główna, cennik i „Jak to działa” celują w różne pytania klientów; lista fraz jest w karcie projektu. Strona ma być lekka i szybka; cel liczbowy (np. Core Web Vitals) ustalimy w fazie 02.
4. **Łatwa edycja.** Obsługa zmienia cenę, sezon, FAQ albo opis kampera w Filamencie, a zmiana ceny w jednym miejscu pojawia się wszędzie. [DECYZJA D3]
5. **Pomoc w trasie.** Księga Pokładowa, telefon awaryjny i adres odbioru działają offline na telefonie z zainstalowaną stroną. [DECYZJA D3]

## 4. Key flows

| # | Przepływ | Kroki |
|---|---|---|
| **F1** (główny) | Z reklamy do zapytania o konkretny kamper | strona główna → karta kampera → formularz w karcie (wybrany model) → potwierdzenie z „co dalej”; druga droga: strona główna → szybki formularz → `/zapytanie/` → potwierdzenie. Lista kamperów jest poboczna [DECYZJA L01, D62] |
| F2 | „Nie wiem, który kamper” | CTA „Sprawdź wolny termin” / „Pomóżcie mi wybrać” → formularz z polem „Kamper” (Bez znaczenia albo model), bez pól z cechami; „Pomóżcie mi wybrać” podpowiada, co napisać w wiadomości → potwierdzenie [DECYZJA L06, D62] |
| F3 | Sprawdzam koszty i zasady | Cennik (sezony, przykład tygodnia, dodatki) / FAQ / Jak to działa → CTA → formularz |
| F4 | W trasie, bez zasięgu | ikona strony na telefonie → Księga Pokładowa (offline) → rozdział „Awaria lub wypadek” → telefon awaryjny |
| F5 | Zapytanie nie ginie | formularz → serwer strony → Vanyard; gdy Vanyard nie odpowiada (`503`), strona zapisuje zapytanie, ponawia wysyłkę w tle i wysyła mail do obsługi, a klient widzi zwykłe potwierdzenie [DECYZJA D12] |

## 5. Zakres

**Teraz (makiety w sprincie i pierwsze wydanie):**
- Ekrany: krótka strona główna (zdjęcie z tytułem, wstęp z kartą zapytania, kampery, cennik, cztery kroki, pierwszy raz kamperem, finał z kartą zapytania; D27–D29), lista kamperów, porównanie wybranych modeli na osobnej stronie (D79), karta kampera, formularz zapytania (osobna strona i/lub w karcie) ze stanami, potwierdzenie, Jak to działa, Cennik (z `#dodatki`), FAQ, O nas, Kontakt i dojazd, Księga Pokładowa, szablon dokumentu prawnego, 404, strona offline, nagłówek z CTA „Sprawdź wolny termin”, menu mobilne i stopka. Pełna lista ekranów i stanów jest w `docs/design/mapa-ekranow.md`.
- CMS (Filament): treść stron, kampery z kluczem klasy Vanyard (D84) i danymi, z których powstają karta i porównanie (bez filtra, L10), cennik i sezony, dodatki, FAQ, Księga, dokumenty ze statusem projekt/zatwierdzony, ustawienia firmy, log wysłanych zapytań. Pola i zasoby opisuje `docs/design/mapa-witryny.md`.
- PWA: manifest, ikona, service worker, strona offline (§ 7).
- Integracja z Vanyard przez kontrakt zapytań V1 (§ 8).

**Później:**
- Sekcja Opinie (S12), gdy będą co najmniej 2 prawdziwe opinie.
- Dokumenty prawne jako zatwierdzone, po weryfikacji prawnika; szablon strony powstaje teraz.
- FAQ i instrukcje kamperów pobierane z API Vanyard (etap 3 Vanyard).
- Strony sezonowe i poradniki.
- Instagram (S15), gdy będzie `__INSTAGRAM__`.

## 6. Czego nie robimy (non-goals)

- Bez kalendarza dostępności, rezerwacji natychmiastowej i płatności online. Klient wysyła zapytanie, a obsługa odpowiada w Vanyard. [DECYZJA D2]
- Strona nie przechowuje floty, rezerwacji ani dostępności i nie zmienia Vanyard. Kamper w CMS-ie to opis marketingowy, zdjęcia i klucz klasy w Vanyard. [DECYZJA D1, D84]
- Bez konta klienta i logowania na stronie.
- Nie publikujemy dokumentów prawnych jako zatwierdzonych, dopóki nie sprawdzi ich prawnik.
- Nie kontynuujemy wyglądu obecnej strony. [DECYZJA D7]
- Nie projektujemy wyglądu Filamenta, tylko zasoby i pola.

## 7. PWA: co działa offline

| Offline zawsze | Offline, jeśli strona była odwiedzona [ZAŁOŻENIE] | Wymaga sieci |
|---|---|---|
| Księga Pokładowa (wszystkie rozdziały), telefon awaryjny, adres odbioru i dojazd, strona offline | pozostałe strony z pamięci podręcznej | formularz zapytania: bez sieci komunikat „brak sieci, zadzwoń” z klikalnym numerem, a wpisane dane zostają w formularzu do ponownej próby [DECYZJA D11] |

## 8. Integracja z Vanyard

Adres, podpisywanie żądań i opis pól kontraktu są w dokumentacji Vanyard, poza tym repozytorium.

- Formularz wysyła dane na serwer strony. Serwer nadaje zgłoszeniu własny numer (`external_ref`), podpisuje żądanie i przekazuje je do Vanyard. Klucz jest tylko w konfiguracji serwera.
- Pola formularza: imię i nazwisko (wymagane), e-mail lub telefon (jedno wymagane), daty od–do (wymagane, `start` nie w przeszłości), termin elastyczny, kamper (`any` = „Bez znaczenia” albo `class` = model, D84), liczba osób, wiadomość, zgoda RODO (`__KLAUZULA_FORMULARZ__`). Automatycznie dochodzą UTM i `external_ref`.
- **Kontekst wejścia ustawia kryterium:** z karty kampera formularz ma z góry ustawiony model (`class`, D84), a z ogólnego CTA „Bez znaczenia” (`any`). Konkretne auto przydziela obsługa w Vanyard. UTM z pierwszego wejścia trzeba zachować do momentu wysłania formularza, także jeśli klient przejdzie przez kilka stron. [ZAŁOŻENIE techniczne]
- `201` oraz `200 duplicate` oznaczają sukces. Błędy API nigdy nie trafiają do klienta dosłownie. Przy `503` zapytanie nie może zginąć: zapis w bazie strony, ponawianie z kolejki i mail do obsługi [DECYZJA D12]. Kopia zapytania w logu strony jest przechowywana 90 dni, potem anonimizowana [DECYZJA D15]. Wysyłka testowa ma `"test": true`.
- **Termin elastyczny:** `flexible: true`, a liczba dni (±1, ±3, ±7) na końcu wiadomości, bo kontrakt przyjmuje tylko „tak/nie”. [DECYZJA D85]
- **Mail do klienta:** jeśli podał e-mail, dostaje podsumowanie zapytania i 3 kroki „co dalej”. Kopia każdego zapytania idzie też do firmy. [DECYZJA L04, D62]

## 9. Do rozstrzygnięcia przed publikacją

1. **Zwierzęta:** bez zwierząt czy po pisemnej zgodzie i za opłatą. Makiety pokazują wersję z treści z oznaczeniem „do decyzji”.
2. **Flota (rozstrzygnięte, D10, D18, D20):** 3 kampery Elnagh, na stronie jako 2 modele: 2× Baron 573 (półintegra) i 1× Baron 65 (alkowa). Liczba aut pochodzi z CMS-u.
3. Drobne różnice w treści o wyposażeniu i pakietach dodatków.

## 10. Ryzyka

- **Brak zdjęć.** Kierunek „podróżniczy” mocno zależy od fotografii, a własnych zdjęć jeszcze nie ma.
- ~~**Długa strona główna.**~~ Rozstrzygnięte: strona główna jest krótka, szczegóły są na podstronach (D27–D29).
- **Brak danych od klientów.** Segmenty i kolejność pytań pochodzą z treści zespołu i z researchu. Jedno badanie z osobą spoza projektu (S5.1) to minimum.
- **Krytyczne placeholdery** (ceny, sezony, adres, telefon, dane firmy, klauzula RODO) zostają widoczne w makietach i blokują publikację, nie makiety.
