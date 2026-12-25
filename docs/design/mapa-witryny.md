# Mapa witryny i zasoby treści (Filament)

- **Status:** szkic uzupełniony po prototypie 2026-12-16 (D62–D85). Wejście do specyfikacji w fazie 05. Propozycje oznaczone niżej czekają na zatwierdzenie.
- **Źródła:** `.ai/specs/product-brief.md`, treści stron (poza repozytorium), kontrakt zapytań Vanyard (poza repozytorium).
- **Zakres:** adresy, nawigacja, cele przycisków (CTA), zasoby CMS i ich pola. Bez wyglądu Filamenta (D5, brief § 6).

Oznaczenia: **[PROPOZYCJA]** to wybór agenta, który zatwierdza właściciel; **[PYTANIE]** to luka, która jest też w § 7.

## 1. Adresy stron

| Adres | Strona | Plik z treścią (poza repozytorium) | Główne zasoby | Offline (PWA) | W mapie witryny / indeksie |
|---|---|---|---|---|---|
| `/` | Strona główna (S01–S17, S12 wyłączona) | treść `strona-glowna.md` | Strony, Kampery, Warunki, FAQ, Ustawienia | z pamięci podręcznej | tak |
| `/kampery/` | Lista kamperów (3: 2 półintegry + 1 alkowa, D10) z „Dopasuj kampera” na górze, bez filtrów (L10); `?typ=` tylko przewija do modelu | S03, S04 | Kampery | z pamięci podręcznej | tak (bez parametrów) |
| `/kampery/porownaj/` (`?modele=`) [DECYZJA D79] | Porównanie wybranych modeli, do 4 | dane kamperów | Kampery | nie | nie (`noindex`) |
| `/kampery/{slug}/` | Karta kampera | treść `pojazdy/_szablon.md`, `kamper-1…5.md` | Kampery, Sezony, Wyposażenie w cenie | z pamięci podręcznej | tak |
| `/zapytanie/` [DECYZJA D13] | Formularz zapytania (`?kamper={slug}` ustawia kryterium) | treść `kontakt.md` § Formularz | Kampery, Ustawienia | wejście bez sieci → strona offline (L13); utrata sieci przy wysyłce → komunikat „Brak sieci. Zadzwoń” (D11) | tak |
| `/zapytanie/wyslano/` [DECYZJA D13] | Potwierdzenie z „co dalej” | treść `jak-to-dziala.md` kroki 1–3 | Warunki, Ustawienia | nie | nie (`noindex`) |
| `/jak-to-dziala/` | Jak to działa (4 kroki, po powrocie, co zabrać, wymagania) | treść `jak-to-dziala.md` | Strony, Warunki | z pamięci podręcznej | tak |
| `/zasady-najmu/` | Zasady najmu prostym językiem: kierowca, sezony, odbiór i zwrot, sprzątanie, płatności, kaucja, rezygnacja, zakazy, zagranica, opłaty | `lang/pl/rental_rules.php`, liczby z panelu | Warunki, Sezony | z pamięci podręcznej | tak |
| `/cennik/` (`#dodatki`) | Cennik: sezony, w cenie, dodatki, kaucja, przykład tygodnia, „Jasne zasady” `#warunki` (L17), zadatek i rezygnacja, na końcu opłaty | treść `cennik.md` | Sezony, Dodatki, Wyposażenie w cenie, Warunki | z pamięci podręcznej | tak |
| `/faq/` (`#rezerwacja`…`#zwrot`) | FAQ w 6 grupach | treść `faq.md` | FAQ | z pamięci podręcznej | tak |
| `/o-nas/` | O nas | treść `o-nas.md` | Strony | z pamięci podręcznej | tak |
| `/kontakt/` (`#dojazd`) | Kontakt, dojazd, dane firmy i przycisk do `/zapytanie/`, bez formularza [DECYZJA D13] | treść `kontakt.md` | Ustawienia | **zawsze** (telefon, adres, dojazd) | tak |
| `/ksiega-pokladowa/` (`#checklista`…`#zwrot`) | Księga Pokładowa, 19 rozdziałów; kod QR w kamperze prowadzi do sekcji rozdziału | treść `ksiega-pokladowa.md` | Księga | **zawsze** | tak |
| `/ogolne-warunki-najmu/` (`#wzor-umowy`, `#par-1`…), `/regulamin/`, `/polityka-prywatnosci/`, `/polityka-cookies/`; `/wzor-umowy-najmu/` to plik PDF do pobrania (D66) | Dokument prawny (jeden szablon) | projekty, czekają na prawnika | Dokumenty | z pamięci podręcznej | tylko zatwierdzone |
| `/offline` | Strona offline (fallback PWA) | w `lang/pl/pwa.php` | Ustawienia | **zawsze** | nie |
| (każdy inny) | 404 | w `resources/views/errors/404.blade.php` | Ustawienia | — | nie |

Pliki techniczne: `/sitemap.xml`, `/robots.txt`, `/manifest.webmanifest`, service worker. Przekierowań 301 ze starych adresów WordPressa nie robimy (D122): stara strona nie była publiczna, więc wyszukiwarka nie zna żadnego jej adresu.

## 2. Nawigacja

**Nagłówek** (spec strony głównej, „Poza tą stroną”): Kampery · Cennik · Jak to działa · FAQ · O nas · Kontakt oraz wyróżniony przycisk **„Sprawdź wolny termin”** → `/zapytanie/`. Telefon jest w nagłówku jako link `tel:`. Na telefonie: logo, przycisk CTA i menu; telefon jest w menu. **[PROPOZYCJA]**

**Stopka** (układ v2 ze spec strony głównej):

| Kolumna | Zawartość |
|---|---|
| Marka | logo, „Wynajem kamperów Wrocław · Kamieniec Wrocławski”, hasło „Ty wybierasz kierunek. My przygotowujemy resztę.” |
| Kampery | Nasza flota `/kampery/`, Cennik `/cennik/`, Wyposażenie `/cennik/#dodatki`, Sprawdź wolny termin `/zapytanie/` (D75) |
| Przed podróżą | Jak to działa, FAQ, Księga Pokładowa, O nas |
| Warunki | 5 dokumentów prawnych; pozycja pojawia się dopiero, gdy dokument jest zatwierdzony |
| Kontakt | adres odbioru, telefon, e-mail, „Sprawdź wolny termin →” (L19), Instagram i Facebook, jeśli są podane |
| Pasek dolny | © rok EraCampera, dane rejestrowe (nazwa, NIP, REGON), link do polityki prywatności po zatwierdzeniu |

**Skróty PWA** (menu ikony na telefonie, #29): Księga Pokładowa, Telefon, Dojazd. Ikona otwiera Księgę. Skrót nie może sam zadzwonić, więc „Telefon” prowadzi na `/kontakt/`.

## 3. Cele przycisków (kontrakt linków)

| Przycisk | Gdzie | Cel | Kryterium w formularzu |
|---|---|---|---|
| Sprawdź wolny termin | nagłówek, S01, S09 ×2, S17, CTA stron | `/zapytanie/` | dowolny (`any`) |
| Porównaj kampery | S04 | `/kampery/porownaj` z wszystkimi modelami | nie dotyczy (właścicielka 2026-12-25, zamiast „Pomóżcie mi wybrać”) |
| Sprawdź termin / Zapytaj o ten kamper | karta na liście, S03, karta kampera | formularz w karcie kampera, a z listy `/zapytanie/?kamper={slug}` [DECYZJA D13] | wybrany model (`class`, D84) |
| Zobacz kampera | karta na liście, S03 | `/kampery/{slug}/` | — |
| Zobacz kampery / 3 kampery (w treści WP: „5 kamperów”, D10) | S01, S17 | `/kampery/` | — |
| Zobacz Baron 573 / Zobacz Baron 65 (tekst z danych, D78) | S04 | `/kampery/{slug}/`; gdy typ ma kilka modeli: „Zobacz półintegry (n)” → lista | — |
| Zobacz wyposażenie i dodatki | S05 | `/cennik/#dodatki` | — |
| Poznaj Księgę Pokładową | S07, stopka | `/ksiega-pokladowa/` | — |
| Zobacz wzór umowy / OWN | S10 | `/ogolne-warunki-najmu/#wzor-umowy`, `/ogolne-warunki-najmu/` | widoczne tylko przy dokumencie zatwierdzonym |
| Zobacz wszystkie pytania | S13 | `/faq/` | — |
| Poznaj EraCampera | S14 | `/o-nas/` | — |
| Zadzwoń / Wyznacz trasę | S16, kontakt, offline | `tel:` / link mapy z Ustawień | — |

## 4. Zasoby Filamenta

Zasada: **każda liczba, która pojawia się na więcej niż jednej stronie, ma jedno pole w CMS-ie** (cel 2 briefu).

### 4.1 Ustawienia firmy (jeden rekord)

Wdrożone w #15 (panel: „Dane firmy”). Pola wymagane można zapisać puste, bo klient ich nie widzi; komplet sprawdzamy przed publikacją (#30). Obraz mapy dojdzie ze stroną kontaktu (#24).

| Pole | Typ | Wym. | Placeholder dziś |
|---|---|---|---|
| Nazwa, forma prawna, adres siedziby, NIP, REGON | tekst | tak | `__FIRMA_*__` |
| Adres odbioru i zwrotu | tekst | tak | `__ADRES__` |
| Telefon, e-mail | tekst | tak | `__FIRMA_TELEFON__`, `__FIRMA_EMAIL__` |
| Telefon awaryjny (+ czy całodobowy) | tekst + tak/nie | tak | `__TELEFON_AWARIA__` |
| Godziny kontaktu; godziny wydania i zwrotu | tekst | nie / tak | `__GODZINY_KONTAKTU__`, `__GODZINA_WYDANIA__`, `__GODZINA_ZWROTU__` |
| Czas odpowiedzi na zapytanie | tekst | tak | `__CZAS_ODPOWIEDZI__` |
| Opis dojazdu, link do mapy, obraz mapy | tekst / URL / obraz | nie | `__DOJAZD_OPIS__`, `__LINK_MAPY__`, `__ZDJECIE_MAPA__` |
| Parking dla auta klienta | tekst | nie | `__PARKING_AUTA_KLIENTA__` |
| Instagram, Facebook, link do opinii Google | URL | nie | `__INSTAGRAM__`, `__FACEBOOK__`, `__URL_OPINIE_GOOGLE__` |
| Klauzula RODO przy formularzu | tekst sformatowany | tak | `__KLAUZULA_FORMULARZ__` |

Konfiguracja połączenia z Vanyard **nie** jest w CMS-ie. Trzymamy ją w konfiguracji serwera (`.env`), bo tak wymaga kontrakt.

### 4.2 Warunki najmu (jeden rekord: „liczby i zasady”)

Wdrożone w #15. Puste pole znaczy „jeszcze nie ustalone”; opłata serwisowa 0 znaczy „bez opłaty”.

| Pole | Typ | Wartość z treści | Używane w |
|---|---|---|---|
| Minimalny wiek kierowcy, minimalny staż prawa jazdy | liczba | 25 lat, 3 lata | S10, S13, FAQ, Jak to działa, O nas |
| Kaucja: kwota, forma, zwrot / zwrot z rozliczeniem (dni od oddania kampera) | liczba, tekst, 2× liczba | 5000 zł, przelew albo blokada na karcie, 7 / puste (jeden termin) | S10, S13, Cennik, Jak to działa, FAQ, karta kampera |
| Udział własny w szkodzie | liczba | do 5000 zł | S13, Cennik, FAQ |
| Zadatek: procent, termin wpłaty (dni) | liczba | 30%, 3 dni | Cennik, Jak to działa, potwierdzenie |
| Termin dopłaty (dni przed odbiorem) | liczba | 20 dni | Cennik, Jak to działa |
| Opłata serwisowa | liczba lub „brak” | 350 zł | Cennik, przykład tygodnia, FAQ |
| Próg wyceny indywidualnej (najem dłuższy niż tyle dni) | liczba | `__PROG_RABATU__` | Cennik |
| Limit kilometrów | tekst | 3000 km na tydzień, potem 2 zł za km | S13, Cennik, FAQ, karta |
| Zwierzęta: zasada i cena (tylko przy zgodzie) | wybór + liczba | po zgłoszeniu, 300 zł za cały najem | S13, FAQ |
| Kraje wyłączone z wyjazdu | lista | RU, BY, UA, MD, XK, kraje poza Europą | S13, FAQ |
| Progi rezygnacji | lista (od dni, ile % ceny najmu zatrzymujemy), z progiem 0 dni | 31 → 0, 15 → 30, 4 → 50, 0 → 100; ostatecznie po prawniku | Cennik, FAQ |
| Opłaty dodatkowe (spóźnienie, kaseta WC, woda szara, paliwo) | lista (nazwa, kwota, jednostka, co robi klient, żeby nie płacić) | cennik opłat (poza repozytorium) | Cennik |

**[PROPOZYCJA]** Teksty w CMS-ie (FAQ, sekcje stron) wstawiają te wartości zmiennymi, np. `{kaucja}` albo `{wiek_kierowcy}`, zamiast wpisywać liczby. Mechanizm ustalimy w fazie 05.

### 4.3 Sezony i ceny

Wdrożone w #19 (panel: „Sezony i ceny”).

| Pole | Typ | Uwagi |
|---|---|---|
| Nazwa sezonu | tekst | niski / średni / wysoki |
| Zakresy dat | lista (od–do) | dzień i miesiąc, co rok te same; nie nachodzą na siebie, a panel podaje dni bez sezonu. Nazwę dla klienta („listopad–marzec”) liczy strona; `__SEZON_*_DATY__` |
| Cena za dobę brutto | liczba | 400 / 550 / 695 zł to szacunek do decyzji |
| Minimalna liczba dób | liczba | `__MIN_DNI_*__` |
| Ceny per kamper | brak | jedna cena sezonowa dla całej floty [DECYZJA D14] |

„Cena od” na kartach i **przykład tygodnia „do zapłaty razem”** w cenniku są **liczone** z sezonów i opłaty serwisowej, a nie wpisywane ręcznie. Dodatki nie wchodzą w „Razem”: przykład podaje je osobnym wierszem „+ dodatki, jeśli wybierzesz”. Dzięki temu zmiana ceny działa wszędzie.

### 4.4 Wyposażenie w cenie i dodatki

Wdrożone w #19 (panel: „W cenie najmu” i „Dodatki płatne”). Bez ikony, zdjęcia i zawartości pakietu: prototyp ich nie pokazuje. Zamiast „aktywny” jest status szkic / opublikowany.

- **Wyposażenie w cenie** (lista): nazwa, kolejność. Używane w S05, Cenniku i karcie kampera. Sprzeczność „pokrowce na materace” zostaje w lista placeholderów.
- **Dodatki płatne:** nazwa, opis, cena, jednostka (za komplet / os., za dobę, za wynajem), status, kolejność. Teraz: pościel z ręcznikami, rowery, ewentualnie ekspres. Pakiety z S05 („Kawiarnia w podróży” itd.) mają ten sam model, a ich zawartość czeka na decyzję.

### 4.5 Kampery

Wdrożone w #16 (panel: „Kampery”). Pola i ich sprawdzanie opisuje specyfikacja `.ai/specs/implemented/2026-12-16-kampery-w-panelu.md`, a ich miejsce na karcie `standard-karty-kampera.md`.

„P” to pole wymagane do publikacji. Szkic można zapisać bez niego.

| Pole | Typ | Wym. | Uwagi |
|---|---|---|---|
| Marka, model, adres strony | tekst, adres unikalny | tak | osobno, bo linki mówią „Zobacz Baron 573” |
| **Klucz klasy w Vanyard** (`class_key`) | tekst, unikalny | tak | np. `baron-573`; wskazuje model w Vanyard (D84) |
| Typ zabudowy, liczba aut | wybór, liczba | tak | półintegra / alkowa (D10); jednakowe auta to jeden kamper |
| Status (szkic / opublikowany), kolejność | wybór, przeciąganie | tak | |
| Zdjęcie główne, galeria do 12 zdjęć | obrazy, **alt wymagany** | P / nie | JPEG, PNG, WebP do 10 MB; dopisek „zdjęcia poglądowe” włącza się osobno |
| Rzut wnętrza | obraz, alt wymagany | nie | przód z lewej |
| Miejsca do jazdy i spania, długość | liczby | P | |
| Skrzynia biegów, prawo jazdy, rok produkcji | wybory, liczba | nie | komplet przed publikacją strony (s07-3) |
| Dla kogo, łóżka jednym zdaniem | lista, tekst | P | zastępuje „układ łóżka” i opis (D40, D52) |
| Atuty, inny model z pytaniem | lista, tekst + wybór | nie | np. „Potrzebujesz 5 miejsc?” |
| Wnętrze: 6 stref | tekst z pogrubieniem | nie | stała kolejność od przodu do tyłu |
| Wyposażenie w środku i na zewnątrz | listy | nie | panel podpowiada pozycje z innych kamperów |
| Silnik, DMC, ogrzewanie, zbiornik wody, okna, prąd, schowki, dopisek | teksty i liczby | nie | |
| SEO: tytuł, opis (140–155 znaków) | tekst | nie | puste pola karta układa z danych kampera |

Strona nie przechowuje dostępności ani rezerwacji (D1).

### 4.6 Strony i sekcje

Wdrożone w #24 dla stron „Jak to działa”, „O nas” i „Kontakt” (panel: „Strony”). Układ sekcji jest stały, bez klocków i statusu: pusta sekcja znika. Liczby w tekstach to zmienne, np. `{kaucja}`. Opisuje to `.ai/specs/implemented/2026-12-17-strony-z-trescia.md`. Strona główna doszła w #11: hasło, tytuły sekcji, kroki i cztery zdjęcia (`.ai/specs/implemented/2026-12-17-strona-glowna.md`). Dalszy opis to pierwotna propozycja.

Każda strona: tytuł, slug, H1, tytuł SEO, opis meta, fraza kluczowa (pole wewnętrzne, dla redakcji), status, **lista sekcji**. Sekcja to blok z ograniczonego zestawu (Filament Builder). Każdy blok to komponent Blade z makiet, a S12 i inne sekcje warunkowe mają przełącznik „widoczna”. **[PROPOZYCJA]**

| Blok | Pola | Przykłady użycia |
|---|---|---|
| Hero | nadtytuł (H1), tytuł, tekst, 2 przyciski, zdjęcie tła + alt, pasek atutów (ikona + tekst) | S01, S17 |
| Tekst | nadtytuł, tytuł, tekst sformatowany, opcjonalne zdjęcie + alt | S02, S14, O nas |
| Lista z ikonami | nadtytuł, tytuł, wstęp, pozycje (ikona, tekst), tekst końcowy, przycisk | S05, S06, S07, S08 |
| Kafle | tytuł, pozycje (wartość / tytuł, opis, ikona), przyciski | S04, S10, S11, Jak pracujemy |
| Kroki | tytuł, kroki (tytuł, tekst), przycisk | S09, Jak to działa |
| Flota | nadtytuł, tytuł, tekst; karty pobierane z Kamperów | S03 |
| Wybrane FAQ | tytuł; pytania z FAQ oznaczone „na stronę główną” | S13 |
| Cennik sezonów, Przykład tygodnia, Dodatki | tytuł, tekst; dane z 4.3 i 4.4 | Cennik, S05 |
| Kontakt i mapa | tytuł; dane z Ustawień | S16, Kontakt |
| Opinie | tytuł; dane z Opinii; widoczne od 2 opinii | S12 (później) |
| Instagram | tytuł, tekst; profil z Ustawień | S15 (gdy jest profil) |
| Galeria | zdjęcia + alt | O nas |
| CTA | tytuł, tekst, 1–2 przyciski | koniec stron |

Przyciski w blokach wybierają cel z listy (strona, kamper, zapytanie z kryterium) zamiast wpisywanego URL. Dzięki temu nie powstają linki prowadzące donikąd.

### 4.7 FAQ

Pytanie, odpowiedź (tekst sformatowany, zmienne z 4.2), grupa (Rezerwacja, Kierowca, Kaucja i ubezpieczenie, Wyposażenie, W trasie, Zwrot), link pod odpowiedzią (cel z listy), kolejność, status.

Wdrożone w #25. Pola „na stronę główną” nie ma, bo krótka strona główna (D27–D29) nie ma sekcji z pytaniami.

### 4.8 Księga Pokładowa

Rozdział: tytuł, kotwica, treść (tekst sformatowany z blokiem „Ostrzeżenie”), checklista (lista pozycji, rozdz. 9), kolejność. Cała Księga trafia do pamięci offline. Wartości zależne od modelu (np. wysokość) są teraz ogólnym zdaniem. Później mogą przychodzić per kamper z API Vanyard (etap 3).

Wdrożone w #26. Treść to fragmenty (tekst, ostrzeżenie, telefon awaryjny) i lista do odhaczenia. Kotwica powstaje sama z nazwy w spisie i się nie zmienia. Doszedł status. Pamięć offline: #29.

### 4.9 Dokumenty prawne

Tytuł, treść (Markdown; przy wzorze umowy plik PDF), **status: projekt / zatwierdzony przez prawnika**, data weryfikacji, „obowiązuje od”. Publicznie widoczny jest tylko dokument zatwierdzony. Projekt widać tylko w podglądzie, z paskiem „PROJEKT – nie publikować”.

### 4.10 Zapytania (log wysyłek do Vanyard)

Podgląd zapytań wdrożony w #20 (panel: „Zapytania”). Stan wysyłki, próby i „Wyślij ponownie” wdrożone w #22, usuwanie danych po 90 dniach, także z kopii treści wysyłki, w #23.

Tylko do odczytu, z akcją „Wyślij ponownie”.

| Pole | Uwagi |
|---|---|
| `external_ref`, data | nadawane przez stronę |
| Treść zgłoszenia (kopia JSON) | dokładnie to, co poszło do Vanyard |
| Źródło | formularz (`/zapytanie/`, karta kampera), UTM, strona wejścia |
| Status wysyłki | oczekuje / wysłane (`201`) / duplikat (`200`) / ponawianie (`503`, `429`) / błąd do sprawdzenia (`400`, `401`, `413`, `422`) |
| Liczba prób, ostatni kod i komunikat techniczny, `id` w Vanyard, test | |

Dane osobowe w logu: 90 dni, potem anonimizacja (statystyki zostają) [DECYZJA D15]; do potwierdzenia w polityce prywatności.

### 4.11 Opinie (później)

Treść, imię, kamper, kierunek podróży, ocena, źródło (np. Google), zgoda na publikację, aktywna. Sekcja S12 włącza się sama od 2 aktywnych opinii (decyzja Q7).

### 4.12 Pozostałe

- **Media:** każde zdjęcie ma wymagany tekst alternatywny; pole „opis zdjęcia do zrobienia” zostaje, dopóki nie ma prawdziwego zdjęcia.
- **Użytkownicy panelu:** konta obsługi; role ustalimy w fazie 05.

## 5. Formularz zapytania

Przypisanie pól formularza do pól kontraktu Vanyard jest w dokumentacji Vanyard, poza tym repozytorium.

| Pole w formularzu | Wymagane | Uwagi |
|---|---|---|
| Imię i nazwisko | tak | |
| E-mail, telefon | **jedno z nich** | |
| Termin od–do | tak | nie w przeszłości, „do” po „od” |
| Termin elastyczny (nie, ±1, ±3, ±7 dni) | nie | liczba dni dopisana na końcu wiadomości (D85) |
| Kamper: Bez znaczenia / Elnagh Baron 573 / Elnagh Baron 65 (L06) | nie | „Bez znaczenia” albo model (D84) |
| Liczba osób | nie | |
| Wiadomość | nie | |
| Zgoda RODO | tak | zostaje po stronie strony |
| UTM, strona wejścia, formularz | auto | ukryte |
| Numer zgłoszenia, czas przyjęcia, oznaczenie testu | auto | nadaje serwer |

Komunikaty błędów są po polsku i dotyczą pól. Kody z API nigdy nie trafiają do klienta.

## 6. Czego CMS nie robi

Nie przechowuje dostępności, rezerwacji ani floty (dane operacyjne są w Vanyard, D1). Nie przyjmuje płatności. Nie ma kont klientów. Nie projektujemy wyglądu panelu, bo Filament ma domyślny.

## 7. Pytania z tego kroku

Rozstrzygnięte 2026-12-09: formularz (D13), ceny per kamper (D14), retencja logu (D15). Otwarte:

1. ~~Klucze cech z Vanyard~~: niepotrzebne w formularzu (L06, D84).
2. ~~Dodatki w zapytaniu~~: formularz o nie nie pyta (L15), klient pisze o nich w wiadomości.
3. ~~Stare adresy WordPressa~~: przekierowań 301 nie robimy, stara strona nie była publiczna (D122).
