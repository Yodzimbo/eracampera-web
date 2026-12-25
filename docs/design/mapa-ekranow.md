# Mapa ekranów prototypu EraCampera (S3.2)

- **Pytanie prototypu (D56):** Czy osoba z telefonu, która przyszła z reklamy, w mniej niż 2 minuty dojdzie od wejścia do wysłanego zapytania i wie, co będzie dalej (kiedy odpowiedź, zadatek, odbiór)?
- **Przepływ główny:** strona główna (s01) → karta kampera (s02) → zapytanie (s03, formularz w karcie) → potwierdzenie (s05). Wariant ścieżki głównej: s01 → szybki formularz → s04 `/zapytanie/` → s05 (L01).
- **Data:** 2026-12-13
- **Status:** ZATWIERDZONA przez właściciela 2026-12-13 (S3.3, D62). Decyzje przy każdej luce L01–L24, L25 rozstrzygnięta przez D57–D61. Decyzje mają pierwszeństwo przed wcześniejszymi opisami.
- **Role:** gość na telefonie (360–390 px) i gość na komputerze (1440 px). Ról zalogowanych na stronie nie ma (brief § 6), panel Filament jest poza prototypem.
- **Aktualizacja 2026-12-16 (S5.2, D85):** dopisane s18 i stany z 15.12 (§ 1.2); decyzje przy lukach bez zmian.
- **Zasada ID:** identyfikatory ekranów (`s01`…) i stanów (`s03.4`) są stałe. Do nich przypinamy komentarze. Nowy stan dostaje kolejny numer, numerów nie przesuwamy.

## 0. Historie i kryteria, które dotyczą przepływu

Materiały nie mają numerowanych kryteriów akceptacji, więc nadaję stałe oznaczenia `K01…`. Źródło podane przy każdym.

| ID | Kryterium | Źródło |
|---|---|---|
| K01 | Z telefonu, z reklamy, do wysłanego zapytania w < 2 min | D56; brief § 3 cel 1 |
| K02 | Po wysłaniu klient wie: kiedy odpowiedź, kiedy zadatek, jak wygląda odbiór | D56; brief § 3 cel 1 |
| K03 | F1: wejście (strona główna lub karta kampera) → lista → karta → formularz z kryterium „ten kamper” → potwierdzenie z „co dalej” | brief § 4 F1 |
| K04 | F2: ogólne CTA → formularz z kryterium „dowolny” albo cechy i liczbą osób; „Pomóżcie mi wybrać” → `/zapytanie/?pomoc=1` (`features`) | brief § 4 F2; mapa-witryny § 3 |
| K05 | F3: cennik / FAQ / Jak to działa → CTA → formularz | brief § 4 F3 |
| K06 | F4: Księga Pokładowa, telefon awaryjny i adres odbioru działają offline zawsze | brief § 4 F4, § 7; mapa-witryny § 1 |
| K07 | F5: przy `503` Vanyard zapytanie jest zapisane, ponawiane i idzie mail do obsługi; klient widzi zwykłe potwierdzenie | brief § 4 F5; D12 |
| K08 | Formularz bez sieci: komunikat „brak sieci, zadzwoń” z klikalnym numerem, wpisane dane zostają; bez kolejki w przeglądarce | D11; brief § 7 |
| K09 | Formularz: `/zapytanie/` (`?kamper=` ustawia kryterium) i osadzony w karcie kampera; `/kontakt/` bez formularza, z przyciskiem | D13; mapa-witryny § 1, § 3 |
| K10 | Pola wymagane: imię i nazwisko; e-mail **albo** telefon; daty od–do, odbiór nie w przeszłości (strefa firmy), zwrot po odbiorze; zgoda RODO | kontrakt V1 „Treść zgłoszenia”; mapa-witryny § 5 |
| K11 | Komunikaty błędów po polsku i przy polach; kody i komunikaty API nigdy nie trafiają do klienta | mapa-witryny § 5; kontrakt V1 „Odpowiedzi”; brief § 8 |
| K12 | Ramka „Sprawdź wolny termin” pod wstępem i w finale, w dwóch krokach: termin i osoby, potem kontakt i wysłanie z tej samej ramki; „Nic nie płacisz i do niczego się nie zobowiązujesz.” + czas odpowiedzi | D28, D29; zasady-strony § 7; właścicielka 2026-12-25 |
| K13 | Karta kampera: pod tytułem „od X zł za dobę” + „Zapytaj o ten kamper” (przewija do formularza); formularz z wpisanym modelem i „zmień”; „Wolisz zadzwonić?” | D46; standard-karty § 3, § 10 |
| K14 | Po wpisaniu daty odbioru podświetla się sezon klienta „Twój termin”; kwot za cały pobyt nie liczymy | D45; standard-karty § 10 |
| K15 | Cena i formularz: komputer — pas na całą szerokość okna w kolorze tła strony, cena z lewej, formularz z prawej, pionowa kreska 20 px od krawędzi; telefon — dwie ramki jedna pod drugą; nic nieprzyklejone | D57–D61 |
| K16 | Flota jako 2 modele (Baron 573 ×2, Baron 65 ×1); klient wybiera model, auto przydziela obsługa | D10, D18, D20 |
| K17 | Flota na telefonie przewijana w bok (karta ~84%, licznik „X z N”, strzałki), na komputerze siatka; zdjęcie i nazwa prowadzą do karty | D48, D49 |
| K18 | Strona główna krótka: hero → wstęp z kartą zapytania → kampery → cennik → 4 kroki → pierwszy raz → finał z kartą zapytania → stopka; jeden H1 | D27, D28, D29; zasady-strony § 5; spec strony głównej „Architecture” (jeden H1) |
| K19 | Nagłówek: Kampery · Cennik · Jak to działa · FAQ · O nas · Kontakt + `tel:` + wyróżniony CTA; telefon: logo, CTA, menu (telefon w menu); nagłówek jasny i przyklejony; stopka w kolumnach Kampery / Przed podróżą / Warunki / Kontakt | mapa-witryny § 2; spec strony głównej „Stopka”; D36, D53 |
| K20 | Dokument prawny publicznie tylko po zatwierdzeniu; projekt tylko w podglądzie z paskiem „PROJEKT – nie publikować”; pozycja w stopce „Warunki” dopiero przy zatwierdzonym | spec stron docelowych A4, „Risks”; mapa-witryny § 2, § 4.9 |
| K21 | Strona dokumentu: H1, „Obowiązuje od”, lista kotwic, kotwice paragrafów `§` | spec stron docelowych „UI/UX” |
| K22 | Księga: 10 rozdziałów z kotwicami, ostrzeżenia wyróżnione, CTA na końcu, cała w pamięci offline | spec stron docelowych „UI/UX”; mapa-witryny § 4.8 |
| K23 | `/zapytanie/wyslano/`: potwierdzenie z „co dalej” (kroki 1–3 „Jak to działa”), `noindex` | mapa-witryny § 1 |
| K24 | Kopia każdego zgłoszenia mailem do firmy, niezależnie od odpowiedzi Vanyard; ponawianie przy `429`, `503`, błędach sieci | kontrakt V1 „Niezawodność” |
| K25 | Cennik: ceny brutto, sezony z terminami i minimum, w cenie, `#dodatki`, kaucja, przykład tygodnia, zadatek i rezygnacja | brief § 3 cel 2; treść `cennik.md` |
| K26 | Opinie (S12) ukryte do ≥ 2 prawdziwych opinii | spec strony głównej Q7; brief § 5 |
| K27 | Formularz nie zbiera danych dokumentów (prawo jazdy, dowód) | treść `kontakt.md` § Formularz |
| K28 | UTM z pierwszego wejścia zachowany do wysłania formularza, także przez kilka stron | brief § 8 [ZAŁOŻENIE techniczne] |
| K29 | Rdzawy pełny przycisk = tylko zapytanie; ciemny = szczegóły; na telefonie ważne przyciski na całą szerokość | D35; zasady-strony § 6 |
| K30 | Treść stron z materiałów firmy, placeholdery `__X__` widoczne i wyróżnione | zasady pracy nad makietami |

## 1. Ekrany

Oznaczenia: **G** = ścieżka główna, **G-wariant** = druga droga do zapytania na ścieżce głównej, **P** = poboczny. Kryterium stanu w nawiasie; `[Lxx]` = stan zależy od luki.

| ID | Ekran | Ścieżka | Rola: telefon / komputer | Stany | Historia lub kryterium | Komponenty DS (z K2) |
|---|---|---|---|---|---|---|
| s01 | Strona główna `/` | **G** (wejście z reklamy) | Telefon: hero w wysokim kadrze z tytułem na niebie, jak K2 (D73; wcześniej 4:3); flota przewijana w bok; karta zapytania pola jedno pod drugim, przycisk na całą szerokość. Komputer: tytuł na niebie, flota w siatce, finał: tytuł z lewej, karta z prawej | s01.1 domyślny (K18) · s01.2 szybki formularz: brak daty / odbiór w przeszłości / zwrot ≤ odbiór (K10) [L12] · s01.3 szybki formularz wysłany → s04.2 z danymi (K12) · s01.4 flota: licznik „1 z 2”, strzałki (K17, tylko telefon) · s01.5 menu mobilne otwarte → s17.3 (K19) · s01.6 offline: z pamięci, gdy odwiedzona, inaczej s16 (brief § 7 [ZAŁOŻENIE]) [L13] | K01, K03, K12, K17, K18, K26, K29 | site-header, frame, photo-credit, inquiry-card ×2, quick-inquiry ×2, camper-card ×2, season-prices, step ×4, site-footer, prototype-notice. Bez wyodrębnionych: sekcja zdjęcie + tekst (S06), błąd pola w quick-inquiry (DS-05, DS-11) |
| s02 | Karta kampera: Elnagh Baron 573 `/kampery/baron-573/` | **G** (z s01 albo prosto z reklamy [L01]) | Telefon: rzut nad listą układu, sekcja ceny i formularza jako dwie ramki (K15). Komputer: rzut obok listy, cena i formularz w jednej ramce | s02.1 domyślny wg standardu karty (D52, K13) · s02.2 „Zapytaj o ten kamper” przewija do s03 (K13) · s02.3 galeria przewijana w bok (standard-karty § 4) · s02.4 offline: z pamięci albo s16 (brief § 7) · s02.5 nieznany slug → s15 (mapa-witryny § 1) | K01, K03, K13, K16, D46, D52 | site-header, frame, photo-credit, breadcrumbs, gallery, key-facts ×2, layout-list, plan, check-list, spec-table, site-footer |
| s03 | Zapytanie w karcie: sekcja „Cena i termin” (część s02, osobne ID dla stanów formularza) | **G** | Telefon: ramka ceny nad ramką formularza, przycisk „Wyślij zapytanie” na całą szerokość. Komputer: jedna ramka, cena z lewej, formularz z prawej (K15) | s03.1–s03.13, rozpisane w § 1.1 | K02, K07, K08, K10, K11, K13, K14, K15, K24, K27 | inquiry-card, price-box, enquiry-form (w środku: podsumowanie błędów, błędy pól, stan wysyłania, stan sukcesu). Brak: komunikat sieci / błędu wysyłki (DS-01) |
| s04 | Zapytanie `/zapytanie/` (osobna strona) | **G-wariant** (z szybkiego formularza s01, z CTA w nagłówku); też F2 i F3 | Telefon: pola jedno pod drugim. Komputer: formularz w wąskiej kolumnie treści [DS-03] | s04.1–s04.16, rozpisane w § 1.1 | K04, K09, K10, K11, K12, K28 | site-header, enquiry-form, site-footer. Brak: wybór kryterium auta (DS-02), nagłówek podstrony bez zdjęcia (DS-03), DS-01 |
| s05 | Potwierdzenie `/zapytanie/wyslano/` | **G** (koniec przepływu) | Treść ta sama; na telefonie kroki „co dalej” jedno pod drugim, numer telefonu klikalny | s05.1 domyślny: „Dziękujemy, zapytanie dotarło” + „co dalej” w 3 krokach (K02, K23; treść `kontakt.md` „komunikat po wysłaniu”) [L02, L03] · s05.2 po `503` / `429`: dla klienta identyczny jak s05.1 (K07, D12) [L05] · s05.3 informacja o mailu do klienta [L04] · s05.4 podsumowanie zapytania [L24] · s05.5 odświeżenie albo powrót „wstecz” nie wysyła drugi raz; wejście bez wysłanego zapytania [L20] · s05.6 offline: strona poza pamięcią (mapa-witryny § 1) → s16 | K02, K07, K23 | Brak gotowego: lista „co dalej” istnieje tylko jako stan sukcesu w enquiry-form (DS-04); site-header, site-footer |
| s06 | Lista kamperów `/kampery/` | P (brief F1 ma ją na ścieżce, D56 nie, L01) | Telefon: karty przewijane w bok albo pod sobą [L10]. Komputer: siatka 2 kart | s06.1 domyślny: 2 modele (K16) · s06.2 filtr `?typ=` z linków S04 [L10] · s06.3 pusty wynik filtra [L10] · s06.4 offline: z pamięci albo s16 | K03, K16, K17 | site-header, camper-card ×2, site-footer. Brak: tabela porównania (DS-06), filtr (DS-07, jeśli L10b) |
| s07 | Karta kampera: Elnagh Baron 65 `/kampery/baron-65/` | P | Jak s02 | s07.1 domyślny wg standardu, dane „do potwierdzenia” (D52) [L11] · s07.2 formularz: stany s03.1–s03.13 z modelem Baron 65 i osobami 1–5 | K13, K16, D52 | Jak s02 + s03 |
| s08 | Jak to działa `/jak-to-dziala/` | P | Telefon: oś kroków pod sobą | s08.1 domyślny: 7 kroków, „W kamperze już jest”, „Spakuj ze sobą”, wymagania, CTA → `/zapytanie/` (treść `jak-to-dziala.md`, K05, D13) · s08.2 offline z pamięci | K05 | step ×7, check-list, key-facts, site-header, site-footer. Brak: DS-03 |
| s09 | Cennik `/cennik/` | P | Telefon: sezony pod sobą | s09.1 domyślny: sezony z terminami i minimum, w cenie, kaucja i opłaty, zadatek i rezygnacja, opłaty dodatkowe, CTA (K25) · s09.2 kotwica `#dodatki` (mapa-witryny § 3) · s09.3 przykład tygodnia [L16] · s09.4 sekcja „Jasne zasady” `#warunki` [L17] · s09.5 offline z pamięci | K05, K25, D14, D44 | season-prices / price-box, check-list, key-facts. Brak: tabela sezonów z terminami i minimum (DS-08), karta dodatku (DS-09), przykład wyliczenia (DS-10), DS-03 |
| s10 | FAQ `/faq/` | P | Telefon: grupy jako rozwijane listy | s10.1 domyślny: 6 grup (treść `faq.md`) · s10.2 kotwica grupy `#rezerwacja`…`#zwrot` (mapa-witryny § 1) · s10.3 pytanie rozwinięte / zwinięte · s10.4 odpowiedź o zwierzętach z etykietą „do decyzji” (Otwarte pytania S1) · s10.5 offline z pamięci | K05 | Brak: akordeon FAQ (DS-12), spis grup, DS-03 |
| s11 | O nas `/o-nas/` | P | — | s11.1 domyślny (treść `o-nas.md`, „5 kamperów” poprawione na 3 auta / 2 modele, D10; `__HISTORIA__`, `__ZALOZYCIELE__` widoczne) · s11.2 offline z pamięci | — | frame, photo-credit. Brak: DS-05 (zdjęcie + tekst), DS-03 |
| s12 | Kontakt i dojazd `/kontakt/` | P | Telefon: numer i „Wyznacz trasę” jako duże przyciski | s12.1 domyślny: telefon, e-mail, adres, dojazd, przycisk → `/zapytanie/`, dane firmy (D13, treść `kontakt.md`) · s12.2 kotwica `#dojazd` · s12.3 offline: zawsze dostępny (mapa-witryny § 1, K06) | K06, K09 | Brak: blok kontaktu (DS-13), obraz mapy + link (DS-13), DS-03 |
| s13 | Księga Pokładowa `/ksiega-pokladowa/` | P (F4) | Telefon: główny kontekst użycia (w trasie) | s13.1 domyślny: wstęp, spis 10 rozdziałów, rozdziały (K22) · s13.2 rozdział `#awaria` z `tel:__TELEFON_AWARIA__` (brief F4) · s13.3 ostrzeżenie wyróżnione (K22) · s13.4 offline: działa zawsze (K06) · s13.5 podpowiedź instalacji PWA pod wstępem Księgi (D74; zmienia L23) | K06, K22 | check-list (checklista rozdz. 9). Brak: spis rozdziałów (DS-14), ostrzeżenie (DS-15), DS-03 |
| s14 | Dokument prawny (szablon, 5 dokumentów) | P | — | s14.1 zatwierdzony: H1, „Obowiązuje od”, spis `§`, kotwice (K21) · s14.2 projekt: pasek „PROJEKT – nie publikować”, tylko podgląd (K20) · s14.3 projekt otwarty publicznie → s15 (K20) [L18] | K20, K21 | Brak: układ dokumentu ze spisem i paskiem projektu (DS-16) |
| s15 | 404 | P | — | s15.1 domyślny [L13: treści brak w materiałach] | mapa-witryny § 1 | Brak: strona stanu (DS-17) |
| s16 | Strona offline `/offline` | P | Praktycznie tylko telefon (PWA) | s16.1 domyślny [L13: treści brak w materiałach] · s16.2 powrót sieci (przycisk „Spróbuj ponownie”?) [L13] | K06; brief § 7; mapa-witryny § 1 | Brak: DS-17 |
| s17 | Nawigacja: nagłówek, menu mobilne, stopka | wspólna dla wszystkich | Telefon: logo, „Sprawdź termin”, menu; telefon w menu. Komputer: 6 pozycji, telefon, „Sprawdź wolny termin” | s17.1 nagłówek komputer (K19) · s17.2 nagłówek telefon (K19) · s17.3 menu mobilne otwarte: 6 pozycji + Księga Pokładowa + telefon (K19, K2) · s17.4 nagłówek przyklejony przy przewijaniu (D53) · s17.5 stopka (K19, D36) · s17.6 stopka „Warunki”: brak zatwierdzonych dokumentów → „Dokumenty pojawią się po zatwierdzeniu” / są zatwierdzone → linki (K20) | K19, K20, K29 | site-header (z menu mobilnym, nieoznaczonym osobno, DS-18), site-footer |
| s18 | Porównanie kamperów `/kampery/porownaj/?modele=…` (dodany 15.12, D79) | P | Telefon: kolumny modeli zwężone, nazwa pola nad wartościami. Komputer: tabela z modelami obok siebie | s18.1 dwa modele obok siebie · s18.2 „Pokaż tylko różnice” · s18.3 mniej niż 2 modele: podpowiedź i „Dodaj” | D79, D77 | site-header, plan, site-footer. Brak: porównanie (DS-23), DS-03 |

### 1.1 Stany formularza zapytania (s03 i s04)

| Stan s03 (w karcie) | Stan s04 (`/zapytanie/`) | Co widać | Źródło |
|---|---|---|---|
| s03.1 domyślny | s04.1 domyślny, pusty (z nagłówka; kryterium „dowolny”) | s03: „Kamper: Elnagh Baron 573 · zmień”, ceny sezonów, puste pola. s04: pola bez wybranego kampera | K09, K13, K04 |
| — | s04.2 wypełniony z s01 (odbiór, zwrot, osoby) | daty i osoby wpisane, kursor na pierwszym pustym polu | K12 |
| — | s04.3 z `?kamper=baron-573` (z „Sprawdź termin” na karcie floty) | kryterium ustawione na model | K09; mapa-witryny § 3 |
| — | s04.4 z `?pomoc=1` (cechy, podpowiedź w wiadomości) | [L06, L10] | K04 |
| — | s04.5 nieznany `?kamper=` w adresie | [L06] | kontrakt V1 |
| s03.2 sezon podświetlony „Twój termin” | (s04: brak cen, L06) | po dacie odbioru wiersz sezonu + komunikat dla czytnika ekranu | K14 |
| s03.3 błąd walidacji | s04.6 | podsumowanie „Popraw zaznaczone pola (N)” z linkami + błąd przy polu: brak imienia, brak e-maila i telefonu, zły e-mail, brak zgody | K10, K11 |
| s03.4 konflikt: odbiór w przeszłości | s04.7 | „Data odbioru nie może być w przeszłości.”; kalendarz nie pozwala wybrać dnia przed „teraz” | K10 |
| s03.5 konflikt: zwrot ≤ odbiór | s04.8 | „Data zwrotu musi być późniejsza niż data odbioru.” | K10 |
| s03.6 konflikt: osób więcej niż miejsc w modelu | s04.9 | [L07] | brak kryterium |
| s03.7 konflikt: krócej niż minimum sezonu | s04.10 | [L08] | brak kryterium |
| s03.8 wysyłanie (ładowanie) | s04.11 | przycisk zablokowany „Wysyłanie…”, `aria-busy` | Makieta K2; audyt S2.1 („nie ma stanu wysyłania”) |
| s03.9 wynik: wysłano (`201`, `200 duplicate`) | s04.12 | → s05.1 albo potwierdzenie w miejscu formularza [L02] | K02, K23 |
| s03.10 wynik: Vanyard niedostępny (`503`) albo limit (`429`) | s04.13 | → jak s03.9; w tle zapis, ponawianie, mail do obsługi | K07, K24, D12 [L05 dla `429`] |
| s03.11 wynik: błąd integracji (`400`/`401`/`413`/`422`) albo awaria serwera strony | s04.14 | [L05] | K11 (nic dosłownie z API) |
| s03.12 brak sieci przy wysyłce | s04.15 | „Brak sieci. Zadzwoń: `__FIRMA_TELEFON__`” (klikalny), dane zostają, można wysłać ponownie | K08, D11 |
| s03.13 „zmień” kamper → s04 | — | przejście do s04; czy dane przechodzą [L06] | K13 |
| — | s04.16 offline przy wejściu na `/zapytanie/` (strona poza pamięcią) | s16 albo formularz z komunikatem D11 [L13] | brief § 7 |

Stany „brak dostępu” i „pusty” (poza s06.3) nie dotyczą: strona publiczna, bez logowania, treść z CMS.

**„Termin zajęty” nie jest stanem strony.** Strona nie zna dostępności (D2, D1); odpowiedź „zajęty / inny termin” przychodzi później od obsługi. Zob. L09.

### 1.2 Stany dodane po zatwierdzeniu mapy (15.12)

| Stan | Co widać | Źródło |
|---|---|---|
| s02.6 | „Cena i termin” zaraz pod „Najważniejsze w skrócie”; dotyczy też s07 | D80 |
| s02.7 | **wycofany** (wersja C karty z paskiem na dole telefonu); numeru nie używamy ponownie | D80 |
| s02.8, s06.5, s07.3 | rzut wnętrza powiększony w podglądzie | D77 |
| s02.9, s07.4 | kamper dodany do porównania z poziomu karty | D79 |
| s06.6, s06.7 | pasek porównania: zaznaczony 1 kamper / 2 kampery, „Porównaj (2)” | D79 |
| s18.1–s18.3 | strona porównania (wiersz s18 wyżej) | D79 |

Inne zmiany: link pod typem na s06 prowadzi na kartę modelu, a „Co będzie dalej” jest też na s04 (D78); błędy pól pokazują się w trakcie wypełniania (D81), a telefon jest sprawdzany. Kryteria: `docs/design/kryteria-ekranow.md`.

## 2. Scenariusze do przełączania w prototypie

Kontrolki prototypu, nie funkcje produktu. Każdy wywołany stan ma podpis „symulacja”.

| # | Kontrolka | Wartości | Wywołuje |
|---|---|---|---|
| P1 | Punkt wejścia | strona główna (s01) · karta Baron 573 (s02) · `/zapytanie/` (s04), każdy z UTM z reklamy | test K01 z różnych wejść [L01] |
| P2 | Szerokość | 390 px · 1440 px | role telefon / komputer |
| P3 | Wynik wysyłki | wysłano `201` · duplikat `200` · Vanyard niedostępny `503` · limit `429` · błąd integracji `4xx` · awaria serwera strony | s03.9–s03.11, s04.12–s04.14, s05.1–s05.2 |
| P4 | Sieć | online · brak sieci przy wysyłce · offline (cała strona) | s03.12, s04.15, s16, s13.4, s12.3, s0x offline |
| P5 | Czas wysyłki | 1 s · 5 s (wolny telefon) | s03.8, s04.11 |
| P6 | Wypełnij formularz | poprawnie (Anna) · z błędami · odbiór w przeszłości · zwrot przed odbiorem · 5 osób w Baron 573 · weekend krótszy niż minimum | s03.3–s03.7, s04.6–s04.10 |
| P7 | Data odbioru do podświetlenia sezonu | 15.02 · 01.05 · 20.05 · 10.07 · 15.09 (2027) | s03.2 (niski, wysoki-majówka, średni, wysoki, średni) |
| P8 | Wejście na potwierdzenie | po wysłaniu · odświeżenie · bez wysłanego zapytania | s05.5 |
| P9 | Dokumenty prawne | projekt · zatwierdzony | s14.1–s14.3, s17.6 |
| P10 | Treści zastępcze | placeholdery `__X__` (zasada sprintu) · wartości testowe do S5.1 | K30 [L03] |
| P11 | Stały zegar | „teraz” z § 3 | walidacja dat, sezon |

Bez kontrolki „termin zajęty” (D2, L09) i bez kontrolki opinii (S12 ukryte, K26).

## 3. Dane demo i stały „teraz”

Wszystko fikcyjne albo poglądowe, z oznaczeniem w prototypie.

- **Stały „teraz”:** środa 2027-02-03, 11:15 czasu polskiego. Strefa firmy: Europe/Warsaw (kontrakt: „start nie w przeszłości, strefa firmy”).
- **Flota (D18, D20):** Elnagh Baron 573, slug `baron-573`, półintegra, 2 auta, 4 miejsca do jazdy i spania, 7,41 m, automat (D38); Elnagh Baron 65, slug `baron-65`, alkowa, 1 auto, 5 miejsc, 6,99 m, skrzynia „do potwierdzenia”. Parametry poglądowe.
- **Ceny (D14, szacunek z treść `cennik.md`):** niski od 400 zł, średni od 550 zł, wysoki od 695 zł za dobę brutto; kaucja 5 000 zł zwrotna; zadatek 30% w 3 dni; wiek kierowcy 25 lat, prawo jazdy kat. B od 3 lat.
- **Terminy sezonów (przykładowe, lista placeholderów, reguły z K2):** niski listopad–marzec; średni kwiecień–połowa czerwca i wrzesień–październik; wysoki połowa czerwca–sierpień i majówka (28.04–05.05).
- **Minimum dób (propozycja z lista placeholderów, do L08):** 3 / 5 / 7.
- **Zapytanie wzorcowe (dane z przykładu kontraktu V1):** Anna Wiśniewska, `anna@example.com`, `+48 600 100 200`; Baron 573; 10–17.07.2027 (7 dób, sezon wysoki); 4 osoby; termin nieelastyczny; wiadomość „Pierwszy raz jedziemy kamperem.”; `external_ref` `www-2027-000123`; UTM `google / cpc / lato-2027`.
- **Dane błędne do P6:** odbiór 2027-02-01 (przeszłość); zwrot 2027-07-09 przy odbiorze 10.07; e-mail `anna@example`; puste imię; brak zgody; 5 osób w Baron 573; weekend 12–14.03.2027 (2 doby w sezonie niskim przy minimum 3).
- **Placeholdery widoczne (K30):** `__CZAS_ODPOWIEDZI__`, `__FIRMA_TELEFON__`, `__FIRMA_EMAIL__`, `__ADRES__`, `__TELEFON_AWARIA__`, `__KLAUZULA_FORMULARZ__`, `__MIN_DNI__`, `__TERMIN_DOPLATY__`, `__GODZINA_WYDANIA__`, `__GODZINA_ZWROTU__`, `__DOJAZD_OPIS__`, `__LINK_MAPY__`, `__FIRMA_NAZWA__`, `__FIRMA_NIP__`, `__DATA_OBOWIAZYWANIA__`, `__HISTORIA__`, `__ZALOZYCIELE__`. Wartości testowe dla S5.1: L03.

## 4. Luki w specyfikacji

Ułożone od najważniejszych dla pytania prototypu. Przy każdej pytanie do właściciela, możliwe odpowiedzi i rekomendacja.

**L01. Dokąd prowadzi reklama i którą drogę mierzy test.** D56: s01 → s02 → s03 → s05. Brief F1: wejście → **lista** → karta → formularz. D28: szybki formularz na s01 prowadzi do `/zapytanie/` i omija kartę. Treść reklamy i adres docelowy nie są nigdzie opisane.
Pytanie: Gdzie ląduje osoba z reklamy i co zaliczamy w teście S5.1?
a) Reklama → strona główna; test zalicza obie drogi: przez kartę kampera albo przez szybki formularz; `/kampery/` jest poboczna **(rekomendacja)**
b) Tylko droga D56 (strona główna → karta → formularz w karcie)
c) Reklama → prosto na kartę kampera
- **Decyzja (właściciel, 13.12):** reklama prowadzi na stronę główną; test zalicza obie drogi (karta kampera i szybki formularz); lista kamperów poboczna.

**L02. Potwierdzenie w miejscu formularza czy osobna strona.** Makieta K2 pokazuje sukces w karcie, a mapa witryny ma `/zapytanie/wyslano/` (K23).
Pytanie: Co widzi klient po wysłaniu z karty kampera?
a) Jedną stronę potwierdzenia s05 dla obu formularzy: jeden tekst „co dalej”, odświeżenie nie wysyła ponownie, łatwy pomiar zapytań **(rekomendacja)**
b) Potwierdzenie w karcie, s05 tylko dla `/zapytanie/`
c) Potwierdzenie w miejscu formularza wszędzie
- **Decyzja (właściciel, 13.12):** jedna strona potwierdzenia dla obu formularzy (karta i /zapytanie/).

**L03. Treść „co dalej” i wartości, bez których test nie sprawdzi K02.** `__CZAS_ODPOWIEDZI__` nie ma wartości (Otwarte pytania), kanał odpowiedzi (mail czy telefon) nie jest opisany, `__TERMIN_DOPLATY__` i `__GODZINA_WYDANIA__` są puste. Nazwy też się różnią: „zaliczka” i „zadatek” (D56, treści, umowa). Z placeholderem uczestnik testu nie będzie wiedział, kiedy dostanie odpowiedź.
Pytanie: Jaki jest czas i kanał odpowiedzi i czy zatwierdzasz 3 kroki: 1) odpowiedź w X z dostępnością, ceną i warunkami, 2) zadatek 30% w 3 dni potwierdza rezerwację, 3) odbiór w Kamieńcu z instruktażem i Księgą?
a) Podajesz czas (np. „24 godzin”) i kanał „tym, który podałeś”; w prototypie wartość testowa z oznaczeniem, słowo „zadatek” wszędzie **(rekomendacja)**
b) Czas „kilku godzin” w godzinach kontaktu
c) Placeholder zostaje, a test ocenia tylko kroki 2 i 3
- **Decyzja (właściciel, 13.12):** odpowiedź w ciągu 24 godzin, kanałem, który klient podał; __CZAS_ODPOWIEDZI__ = „24 godzin”.

**L04. Mail z potwierdzeniem do klienta.** Kontrakt wymaga kopii maila do firmy (K24). Nikt nie zdecydował, czy klient dostaje mail i co w nim jest.
Pytanie: Czy klient dostaje maila po wysłaniu zapytania?
a) Tak, gdy podał e-mail: podsumowanie zapytania i te same 3 kroki „co dalej”; s05 mówi „wysłaliśmy potwierdzenie na …” **(rekomendacja)**
b) Nie, wystarczy ekran potwierdzenia
c) Tak, ale tylko krótkie „zapytanie dotarło”, bez szczegółów
- **Decyzja (właściciel, 13.12):** tak: jeśli klient podał e-mail, automatyczny mail z podsumowaniem zapytania i krokami „co dalej”.

**L05. Co widzi klient przy wynikach innych niż `201`, `200` i `503`.** D12 opisuje tylko `503`. Nie wiadomo, co przy `429`, błędach integracji (`400`, `401`, `413`, `422`) i awarii własnego serwera strony.
Pytanie: Jaki komunikat dostaje klient w tych przypadkach?
a) Jeśli serwer strony zapisał zapytanie, zawsze zwykłe potwierdzenie (zapis, ponawianie albo ręczne wpisanie przez obsługę z kopii maila); komunikat „Nie udało się wysłać, zadzwoń” z numerem i zachowanymi danymi tylko wtedy, gdy serwer strony nie przyjął danych **(rekomendacja)**
b) Przy błędach `4xx` komunikat błędu z numerem telefonu
c) Każdy wynik inny niż `201`/`200` to komunikat błędu
- **Decyzja (właściciel, 13.12):** zwykłe potwierdzenie, jeśli serwer strony zapisał zapytanie (przekazanie do Vanyard ponawiamy sami); komunikat „zadzwoń” z zachowanymi danymi tylko, gdy serwer strony go nie przyjął.

**L06. Wybór kampera w ogólnym formularzu `/zapytanie/`.** Mapa witryny § 5 opisuje „dowolny / ten kamper / według cech”, a D20 mówi o 2 modelach. Nie wiadomo też, co z nieznanym `?kamper=` i czy „zmień” zachowuje wpisane dane.
Pytanie: Jak klient wybiera kampera w ogólnym formularzu?
a) Jedno pole: „Bez znaczenia / Baron 573 / Baron 65”, bez cech; nieznany `?kamper=` = „Bez znaczenia”; „zmień” przenosi wpisane dane **(rekomendacja)**
b) Jak a), plus cechy (układ łóżek, długość)
c) Bez wyboru kampera, tylko pole wiadomości
- **Decyzja (właściciel, 13.12):** jedno pole „Bez znaczenia / Baron 573 / Baron 65”; „zmień” w karcie przenosi wpisane dane; nieznany ?kamper= = „Bez znaczenia”.

**L07. Osób więcej niż miejsc w wybranym modelu.** Szybki formularz ma 1–5 osób, formularz w karcie 1–4, a kontrakt 1–50. Brak kryterium dla 5 osób w Baron 573 i dla 6 lub więcej osób.
Pytanie: Co robimy, gdy liczba osób przekracza liczbę miejsc?
a) Podpowiedź bez blokady: „Baron 573 ma 4 miejsca, Baron 65 ma 5” z linkiem; lista osób 1–5 **(rekomendacja)**
b) Blokada wysłania z komunikatem
c) Bez reakcji, decyduje obsługa
- **Decyzja (właściciel, 13.12):** lista osób 1–5 wszędzie; przy przekroczeniu miejsc podpowiedź pod polem z linkiem do Baron 65, bez blokady wysłania.

**L08. Najem krótszy niż minimum sezonu.** `__MIN_DNI_*__` (propozycja 3/5/7) i `__WEEKEND_MOZLIWY__` nie mają decyzji ani stanu w formularzu.
Pytanie: Jak reagujemy na termin krótszy od minimum?
a) Informacja przy datach bez blokady, zapytanie da się wysłać **(rekomendacja)**
b) Blokada wysłania
c) Bez walidacji, minimum tylko w cenniku
- **Decyzja (właściciel, 13.12):** informacja pod datami o minimalnym najmie w sezonie, bez blokady wysłania.

**L09. „Termin zajęty”.** Strona nie zna dostępności (D2), więc takiego stanu nie ma. Wiemy tylko, że obsługa odpowiada „potwierdzeniem albo kontrpropozycją” (Wcześniejszy opis).
Pytanie: Czy klient przed wysłaniem albo na potwierdzeniu dowiaduje się, co będzie, gdy termin jest zajęty?
a) Jedno zdanie na s05: „Jeśli termin będzie zajęty, zaproponujemy inny”; bez stanu „zajęty” w prototypie **(rekomendacja)**
b) Nic nie piszemy
c) Stan „zajęty” w prototypie, co wymaga API dostępności Vanyard, którego nie ma (D2)
- **Decyzja (właściciel, 13.12):** bez stanu „termin zajęty” w prototypie; na potwierdzeniu zdanie: „Jeśli termin będzie zajęty, zaproponujemy inny albo drugi kamper.”

**L10. Lista kamperów i miejsce sekcji „Dopasuj kampera” (S04).** Wcześniejszy opis opisuje „porównanie 5 aut po cechach”, mapa witryny filtry `?typ=`, `?uklad=`, `?miejsca=`, a flota to 2 modele (D10, D20). Pusty wynik filtra pojawia się tylko przez filtry. Miejsce S04 jest otwarte (D27).
Pytanie: Jak wygląda `/kampery/`?
a) Dwie karty modeli jak na s01, pod nimi krótkie porównanie Baron 573 / Baron 65 i nad nimi S04 „Dopasuj kampera”; bez filtrów, `?typ=` tylko przewija do modelu **(rekomendacja)**
b) Karty z filtrami jak w mapie witryny (wtedy stan „brak wyników”)
c) Bez osobnej strony, `/kampery/` prowadzi do s01 `#kampery`
- **Decyzja (właściciel, 13.12):** /kampery/: na górze „Dopasuj kampera” (para, rodzina, 5 osób), pod spodem dwie karty modeli jak na stronie głównej i krótka tabelka porównania; bez filtrów.

**L11. Karta Baron 65 w prototypie.** Nie ma makiety ani danych: „Dla kogo”, skrzynia, rzut, zdjęcia wnętrza, kuchnia, łazienka (Otwarte pytania S2.2).
Pytanie: Czy prototyp ma pełną kartę Baron 65?
a) Tak, wg standardu karty, z brakami jako `__X__` i „do potwierdzenia” **(rekomendacja)**
b) Nie, link do Baron 65 pokazuje komunikat prototypu
c) Tak, ale tylko część z ceną i formularzem
- **Decyzja (właściciel, 13.12):** tak: pełna karta Baron 65 według standardu D52, brakujące dane jako „do potwierdzenia”.

**L12. Walidacja szybkiego formularza na stronie głównej.** K2 przenosi daty bez sprawdzania. Nie wiadomo, gdzie klient ma zobaczyć błąd daty w przeszłości albo zwrotu przed odbiorem.
Pytanie: Gdzie sprawdzamy daty z szybkiego formularza?
a) Na s01, te same reguły i komunikaty co w formularzu pełnym **(rekomendacja)**
b) Dopiero na s04, z wypełnionymi polami
c) W obu miejscach
- **Decyzja (właściciel, 13.12):** daty z szybkiego formularza sprawdzamy już na stronie głównej, tymi samymi regułami co w pełnym formularzu.

**L13. Strona offline, 404 i formularz bez sieci przy wejściu.** Treści s15 i s16 nie ma („do napisania w S3.2”), a zasada sprintu zakazuje wymyślania treści. Brief § 7 zakłada [ZAŁOŻENIE], że odwiedzone strony działają offline. Nie wiadomo, co pokazuje `/zapytanie/` bez sieci, gdy nie było odwiedzone.
Pytanie: Kto pisze treść s15 i s16 i co na nich jest?
a) Agent szkicuje z danymi z Ustawień, oznaczone „szkic do akceptacji”. s16: „Jesteś offline” + telefon, telefon awaryjny, adres odbioru, Księga. s15: „Nie ma takiej strony” + Kampery, „Sprawdź wolny termin”, telefon. `/zapytanie/` offline → s16 **(rekomendacja)**
b) Teksty podaje zespół przed S4
c) s16 tylko z telefonem, bez innych linków
- **Decyzja (właściciel, 13.12):** agent szkicuje treść 404 i offline z danych firmy (telefon, adres, Księga) z etykietą „szkic do akceptacji”; formularz bez sieci prowadzi na stronę offline.

**L14. Klauzula RODO przy formularzu.** `__KLAUZULA_FORMULARZ__` jest krytyczny, a plik klauzuli nie istnieje. Polityka prywatności nie będzie publiczna przed prawnikiem (A4), a długi tekst przy polu zgody na telefonie wydłuża wypełnianie (K01).
Pytanie: Co pokazuje prototyp w miejscu zgody?
a) Pole zgody z krótkim zdaniem poglądowym i linkiem „Polityka prywatności” do s14 w stanie projekt, oznaczone „do prawnika” **(rekomendacja)**
b) Placeholder `__KLAUZULA_FORMULARZ__` jak dziś
c) Bez pola zgody, tylko informacja pod przyciskiem; formę rozstrzyga prawnik
- **Decyzja (właściciel, 13.12):** pole zgody z krótkim zdaniem poglądowym i linkiem do projektu polityki prywatności, oznaczone „do prawnika”.

**L15. Dodatki w formularzu.** Formularz CF7 miał pościel i rowery, mapa witryny ma pole z [PYTANIE], a formularz K2 go nie ma.
Pytanie: Czy formularz pyta o dodatki?
a) Nie, dodatki ustalamy w odpowiedzi albo klient pisze o nich w wiadomości; formularz jest krótszy **(rekomendacja)**
b) Pola wyboru, wysyłane osobno
c) Pola wyboru, doklejane do wiadomości
- **Decyzja (właściciel, 13.12):** nie: formularz nie pyta o dodatki; klient pisze o nich w wiadomości albo ustalamy w odpowiedzi.

**L16. Przykład tygodnia w cenniku.** Brief (cel 2) i `cennik.md` mają „do zapłaty razem za tydzień”, a D44/D45 mówią, że stawka zależy od limitu km i kwot za pobyt jeszcze nie liczymy.
Pytanie: Czy s09 pokazuje przykład tygodnia?
a) Tak, na kwotach szacunkowych z notką „przykład, bez limitu km” **(rekomendacja)**
b) Nie, dopóki cennik z limitem km (D44) nie jest gotowy
c) Tak, z placeholderami zamiast kwot
- **Decyzja (właściciel, 13.12):** tak: przykład tygodnia na kwotach szacunkowych z notką „przykład, bez limitu km”; zmiana po ustaleniu progów km (D44).

**L17. Gdzie trafia „Jasne zasady od początku” (S10).** Sekcja zdjęta ze strony głównej (D27), miejsce otwarte.
Pytanie: Gdzie jest S10?
a) `/cennik/#warunki` **(rekomendacja)**
b) `/jak-to-dziala/`
c) Na FAQ w grupie „Rezerwacja”
- **Decyzja (właściciel, 13.12):** „Jasne zasady od początku” trafia na „Cennik i warunki” jako sekcja #warunki.

**L18. Dokumenty prawne w prototypie.** Wszystkie są projektami, stopka mówi „Dokumenty pojawią się po zatwierdzeniu”, a szablon s14 ma powstać teraz.
Pytanie: Jak pokazujemy s14?
a) Jeden przykład (OWN) dostępny tylko z przełącznika prototypu, z paskiem „PROJEKT – nie publikować” **(rekomendacja)**
b) Linki w stopce do projektów, z paskiem
c) Bez s14 w prototypie
- **Decyzja (właściciel, 13.12):** jeden szablon dokumentu (ogólne warunki najmu) z paskiem „PROJEKT”, dostępny tylko z przełącznika prototypu; linki w stopce pokazują „ekran powstanie”.
- **Uzupełnienie (D66, 13.12):** docelowo regulamin najmu jako strona, a wzór umowy jako PDF do pobrania na tej samej stronie; oba po zatwierdzeniu przez prawnika.

**L19. Nazwa głównego przycisku.** Spec strony głównej używa „Sprawdź dostępność” (nagłówek, „Dostępność” i „Sprawdź dostępność →” w stopce), a K2 i mapa witryny „Sprawdź wolny termin”. Do tego są „Sprawdź termin” (karta floty), „Zapytaj o ten kamper” i „Wyślij zapytanie”.
Pytanie: Ujednolicamy nazwy?
a) „Sprawdź wolny termin” wszędzie poza kartą („Zapytaj o ten kamper”) i przyciskiem wysyłki („Wyślij zapytanie”); w stopce też **(rekomendacja)**
b) Zostawiamy jak jest
c) „Sprawdź dostępność” wszędzie
- **Decyzja (właściciel, 13.12):** „Sprawdź wolny termin” wszędzie, poza „Zapytaj o ten kamper” na karcie i „Wyślij zapytanie” przy wysyłce.

**L20. Ponowne wysłanie i powrót.** Brak kryterium dla podwójnego kliknięcia, odświeżenia s05, powrotu „wstecz” po wysłaniu i wejścia na s05 bez zapytania. Kontrakt chroni przed duplikatem tym samym `external_ref`.
Pytanie: Jak ma się zachować strona?
a) Przycisk zablokowany w czasie wysyłki; odświeżenie s05 nie wysyła drugi raz; powrót pokazuje pusty formularz; s05 bez zapytania prowadzi do `/zapytanie/` **(rekomendacja)**
b) Powrót pokazuje formularz z danymi do ponownego wysłania
c) Bez reguł w prototypie, decyzja w fazie 05
- **Decyzja (właściciel, 13.12):** ochrona przed dublem: przycisk zablokowany w czasie wysyłki („Wysyłamy…”), odświeżenie nie wysyła ponownie, powrót pokazuje pusty formularz.

**L21. Baner zgody na cookies przy wejściu z reklamy.** A10: baner poza zakresem do inwentaryzacji. Reklama zwykle oznacza tag konwersji, a wtedy baner zajmuje pierwszy ekran telefonu i zjada czas K01. W materiałach nie ma informacji o tagach reklamowych.
Pytanie: Czy strona będzie miała tagi reklamowe wymagające zgody?
a) Nie wiadomo; test S5.1 bez banera, decyzja po inwentaryzacji **(rekomendacja)**
b) Tak, dodać baner do prototypu, żeby test był realny
c) Nie, reklamy bez tagów na stronie
- **Decyzja (właściciel, 13.12):** test S5.1 bez banera cookies; decyzja o banerze po spisaniu, jakie kody reklamowe faktycznie będą.

**L22. Przyklejony przycisk zapytania na telefonie.** Karta kampera jest długa, a formularz jest na jej końcu (D46). Przyklejonego paska nie ma w materiałach, a D46 i D57 zdjęły przyklejone elementy.
Pytanie: Czy dodajemy na telefonie przyklejony przycisk „Zapytaj o ten kamper”?
a) Nie; w teście S5.1 sprawdzamy, czy przycisk pod tytułem wystarcza **(rekomendacja)**
b) Tak, pasek na dole ekranu na telefonie
- **Decyzja (właściciel, 13.12):** nie dodajemy przyklejonego przycisku na telefonie; w teście S5.1 sprawdzamy, czy przycisk pod tytułem wystarcza.
- **Uzupełnienie 15.12 (D80):** wariant z paskiem był w prototypie jako wersja C (S4.3) i odpadł. Formularz jest teraz zaraz pod skrótem, nie na końcu karty, a na końcu jest drugi przycisk „Zapytaj o ten kamper”.

**L23. Instalacja PWA.** F4 zakłada ikonę strony na telefonie, ale nie wiadomo, gdzie klient dowiaduje się, że może ją dodać.
Pytanie: Gdzie podpowiadamy instalację?
a) Poza prototypem; informacja przy odbiorze i w Księdze **(rekomendacja)**
b) Podpowiedź na s13 Księga
c) Na s05 potwierdzeniu
- **Decyzja (właściciel, 13.12):** podpowiedź instalacji PWA poza prototypem: przy odbiorze kampera i na stronie Księgi pokładowej.

**L24. Podsumowanie zapytania na potwierdzeniu.** Materiały nie mówią, czy s05 powtarza daty, model i kontakt ani czy podaje numer zgłoszenia (`external_ref`).
Pytanie: Co jeszcze pokazuje s05 poza „co dalej”?
a) Krótkie podsumowanie (model, daty, osoby, kontakt) bez numeru zgłoszenia **(rekomendacja)**
b) Podsumowanie z numerem zgłoszenia
c) Bez podsumowania
- **Decyzja (właściciel, 13.12):** krótkie podsumowanie na potwierdzeniu (kamper, daty, osoby, kontakt), bez numeru zgłoszenia.

**L25. Układ ceny i formularza na karcie — ROZSTRZYGNIĘTE (D57–D61, 13.12).** Komputer: pas na całą szerokość okna w kolorze tła strony, cena | formularz, pionowa kreska 20 px od krawędzi, bez linii u góry i u dołu, nic nieprzyklejone; telefon: dwie ramki jedna pod drugą. Bez pytania.
Pytanie: Potwierdzasz układ z aktualizacji i wpis D58?
a) Tak: komputer jedna ramka, telefon dwie, bez przyklejania; wpisać D58 **(rekomendacja)**
b) Wszędzie dwie ramki (D57)

**Sprzeczności rozstrzygnięte już decyzjami (bez pytania):** „5 kamperów” w treściach i specach → 3 auta, 2 modele (D10, D20); cele CTA `/kontakt/#formularz` i `/kontakt/` w treściach (strona główna, Jak to działa, Cennik, Księga) → `/zapytanie/` (D13); 5 kroków S09 → 4 (D28); ceny per kamper → jedna cena (D14); linia zaufania pod formularzem usunięta (D28); przyklejona kolumna ceny usunięta (D46, D57); Opinie ukryte (Q7).

## 5. Luki w design systemie

Komponenty oznaczone w K2: site-header, frame, photo-credit, inquiry-card, quick-inquiry, camper-card, season-prices, step, site-footer, prototype-notice, breadcrumbs, gallery, key-facts, layout-list, plan, check-list, spec-table, price-box, enquiry-form. Brakuje:

| ID | Brak | Potrzebne na | Uwagi |
|---|---|---|---|
| DS-01 | Komunikat w formularzu (brak sieci, błąd wysyłki) z numerem telefonu | s03.11–12, s04.14–15 | brak tokenów stanu poza `danger` (info, ostrzeżenie, sukces); **14.12: tokeny stanu są (D69), komponent do zrobienia w S4** |
| DS-02 | Wybór kryterium auta (bez znaczenia / model) | s04 | zależy od L06 |
| DS-03 | Nagłówek podstrony bez zdjęcia (okruszki, H1, wstęp) | s04, s05, s08–s16 | dziś H1 tylko w hero i karcie kampera |
| DS-04 | „Co dalej”: lista kroków po wysłaniu jako osobny komponent | s05 | istnieje tylko jako stan sukcesu w enquiry-form |
| DS-05 | Sekcja zdjęcie + tekst (szachownica) | s01 (S06, S09), s11 | jest w K2, ale nieoznaczona jako komponent |
| DS-06 | Tabela porównania modeli | s06 | zależy od L10 |
| DS-07 | Filtr listy | s06 | tylko przy L10 b) |
| DS-08 | Tabela sezonów z terminami i minimum dób | s09 | season-prices ma tylko kwoty |
| DS-09 | Karta dodatku (zdjęcie, cena, jednostka) | s09 `#dodatki` | |
| DS-10 | Przykład wyliczenia („tydzień w kamperze”) | s09 | zależy od L16 |
| DS-11 | Błąd pola w quick-inquiry | s01.2 | enquiry-form ma błędy, quick-inquiry nie |
| DS-12 | Akordeon FAQ ze spisem grup | s10 | spec wymaga obsługi klawiaturą |
| DS-13 | Blok kontaktu (telefon, e-mail, adres) i obraz mapy z „Wyznacz trasę” | s12, s16 | Q8: obraz statyczny, bez osadzonej mapy |
| DS-14 | Spis rozdziałów / kotwic | s13, s14 | |
| DS-15 | Ostrzeżenie (wyróżniony akapit) | s13 | |
| DS-16 | Układ dokumentu prawnego z paskiem „PROJEKT” | s14 | |
| DS-17 | Strona stanu (404, offline) | s15, s16 | |
| DS-18 | Menu mobilne jako osobny komponent | s17.3 | jest w site-header, nieoznaczone |
| DS-19 | Panel kontrolek prototypu (scenariusze z § 2) | cały prototyp | prototype-notice tylko informuje |
| DS-20 | ~~Tokeny kolorów~~ **Rozstrzygnięte 14.12:** `docs/design/tokens.css`, `docs/design/tokeny.md` (D67–D70) | wszystko | |

## 6. Liczby

- **Po zmianach z 15.12:** 18 ekranów (doszedł s18) i 97 stanów (11 nowych; wycofany s02.7 nie jest liczony). Liczby niżej opisują mapę zatwierdzoną 13.12.
- **Ekrany:** 17 (s01–s17): 4 na ścieżce głównej (s01, s02, s03, s05), 1 wariant ścieżki głównej (s04), 11 pobocznych (s06–s16), 1 nawigacja (s17).
- **Stany:** 86 z ID (s01: 6, s02: 5, s03: 13, s04: 16, s05: 6, s06: 4, s07: 2, s08: 2, s09: 5, s10: 5, s11: 2, s12: 3, s13: 5, s14: 3, s15: 1, s16: 2, s17: 6); ok. 31 z nich zależy od decyzji w lukach (oznaczone `[Lxx]`).
- **Kryteria:** 30 (K01–K30). **Scenariusze prototypu:** 11 (P1–P11).
- **Luki w specyfikacji:** 25 (L01–L25), wszystkie rozstrzygnięte 13.12 (L01–L24 oknem pytań, L25 decyzjami D57–D61); otwartych 0. **Luki w design systemie:** 20 (DS-01–DS-20).
