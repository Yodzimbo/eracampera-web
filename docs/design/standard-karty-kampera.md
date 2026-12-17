# Standard karty kampera (obowiązujący)

- **Status:** obowiązuje od 2026-12-13 (D52), uaktualniony o D53–D65, a 2026-12-15 o D80 (kolejność: „Cena i termin” zaraz pod skrótem). Wzór: `prototypes/makiety/` (s02, s07).
- **Zakres:** każda karta kampera w makietach, w prototypie (S4) i potem jako komponent Blade z danymi z CMS. Zmiany robimy przy konkretnym modelu, tylko gdy model ich wymaga. Każda zmiana standardu to nowa decyzja właściciela.
- **Nadrzędne:** `zasady-strony.md` (3 rozmiary czcionek, odstępy 72/48, kolory, przyciski). Ten plik mówi, co jest na karcie i jak to piszemy.

## Cel

Karta to **karta techniczna jednego auta**. Prowadzi klienta krok po kroku: po zdjęciach i najważniejszych danych od razu widzi cenę i może zapytać o termin, niżej są szczegóły, a na końcu przycisk wraca do formularza (D80). Bez akapitów: listy, pary „etykieta → wartość”, najważniejsze słowa pogrubione.

## Kolejność sekcji (stała)

| # | Sekcja | Na pytanie klienta | Uwagi |
|---|---|---|---|
| 1 | Zdjęcie główne | Jak wygląda? | Bez tekstu na zdjęciu, podpis „zdjęcie poglądowe”, dopóki nie ma własnych zdjęć; przy wejściu lekko się przybliża, a przy przewijaniu zostaje w tyle, jak na stronie głównej |
| 2 | Okruszki, H1 (marka i model), podtytuł | Co to za auto? | Podtytuł: `typ zabudowy · N aut we flocie` |
| 3 | Skrót ceny + przycisk | Ile mniej więcej kosztuje? | „od X zł za dobę” + rdzawy „Zapytaj o ten kamper” (przewija do formularza) |
| 4 | Galeria | Jak jest w środku? | Przewijana w bok, strzałki, podpis „zdjęcia poglądowe” |
| 5 | Najważniejsze w skrócie | Czy to dla mnie? | 6 pól (niżej) + „Dla kogo” + opcjonalnie link do innego modelu |
| 6 | Cena i termin | Ile w moim terminie i czy wolne? | Komputer: pas na całą szerokość okna w kolorze tła strony, bez linii u góry i u dołu (D60, D61), w nim kolumny w szerokości treści: ceny sezonów z lewej, formularz z prawej; pionowa kreska 20 px od górnej i dolnej krawędzi pasa. Telefon: dwie osobne ramki, jedna pod drugą. Nic nie jest przyklejone (D57–D59) |
| 7 | Wnętrze | Gdzie co jest, gdzie śpimy? | Lista stref + rzut poziomo (przód z lewej), rzut ma wysokość listy |
| 8 | Wyposażenie | Co dostaję bez dopłat? | W środku / Na zewnątrz + „Na życzenie, za dopłatą” |
| 9 | Parametry techniczne | Jakie to auto? | Tabela na całą szerokość treści (decyzja właściciela, 2026-12-17), notka o źródle danych |
| 10 | Warunki najmu w skrócie | Czy mogę wynająć? | 4 pola + „Zobacz cennik i warunki”, pod spodem przycisk „Zapytaj o ten kamper” (wraca do formularza, D80) |
| 11 | Stopka | | Jak na stronie głównej |

Bez sekcji promujących inne modele (D47) i bez przyklejonej kolumny bocznej (D46).

## Pola sekcji

### 5. Najważniejsze w skrócie
Zawsze te same pola i w tej kolejności: **Miejsca do jazdy · Miejsca do spania · Długość · Skrzynia biegów · Prawo jazdy · Rok produkcji**. Wartości z dokumentów auta (homologacja).
- **Dla kogo:** 2–3 sytuacje z życia, nie przymiotniki, np. „rodzina z dziećmi · dwie pary · para, która lubi przestrzeń”.
- **Inny model (opcjonalnie):** jedna linia, gdy inny kamper rozwiązuje typowy problem tego, np. „Potrzebujesz 5 miejsc? Zobacz Baron 65 →” (link ze strzałką, D64).

### 6. Cena i termin
- Ceny sezonów **z miesiącami** pod nazwą sezonu; po wpisaniu daty odbioru podświetla się sezon klienta z dopiskiem „Twój termin” (D45). Kaucja zwrotna.
- Notka na całą szerokość ramki: „Ceny takie same dla wszystkich kamperów…”, pod nią link „Zobacz cennik i warunki →”. Bez listy korzyści (ubezpieczenie, wyposażenie, odbiór): to powtórzenia z innych sekcji i stopki (D65).
- Formularz z wpisanym modelem („Kamper: … zmień”), „To zapytanie, a nie rezerwacja”, „Wolisz zadzwonić?”.

### 7. Wnętrze
Strefy **od przodu do tyłu**, w kolejności rzutu: **Część dzienna → Nad częścią dzienną / Nad kabiną (jeśli jest łóżko) → Kuchnia → Łazienka → Z tyłu**. Strefy, której auto nie ma, nie wpisujemy.
- Część dzienna: fotele obracane, stół, kto usiądzie.
- Łóżka zawsze z wymiarem i sposobem użycia (opuszczane, łączone, rozkładane z dinetki).
- Kuchnia i łazienka: urządzenia, bez marek.

### 8. Wyposażenie
Tylko to, **co doposażamy** i co klient w aucie znajdzie (klimatyzacja, ogrzewanie, garnki, markiza, krzesła…). Etykieta „W cenie, bez dopłat”.
- **W środku** / **Na zewnątrz**: dwie grupy według miejsca użycia (D43).
- Pod listą: „Ubezpieczenie jest w cenie najmu.” i „Na życzenie, za dopłatą” (pościel z ręcznikami, rowery…).
- Nie wpisujemy cech auta (okna, prąd, schowki) ani oczywistości (światło) (D51).

### 9. Parametry techniczne
Tabela, w tej kolejności: **Marka / model · Typ zabudowy · Silnik · DMC (z kategorią prawa jazdy) · Ogrzewanie · Zbiornik wody · Okna · Prąd · Schowki**. Pod tabelą notka o źródle, dopóki danych nie potwierdzą dokumenty.
- Prąd: „gniazdka 230 V (na kempingu)”, chyba że auto ma przetwornicę; wtedy to wpisujemy i pokazujemy.
- Schowki: z wymiarem otworu garażu.
- Nie wpisujemy kaucji, ceny ani warunków (to sekcje 6 i 10).

### 10. Warunki najmu w skrócie
**Wiek kierowcy · Prawo jazdy · Rezygnacja (bez kosztów do 30 dni przed wyjazdem) · Minimalny najem** (D63: zasady zwrotu, np. pełny bak, nie należą do skrótu). Limit km tylko w cenniku (D44). Link „Zobacz cennik i warunki →”.

## Jak piszemy

- Listy i pary „etykieta → wartość”; żadnych akapitów opisowych.
- Pogrubiamy to, co wyróżnia auto (np. osobna kabina prysznicowa, łóżko dla 3 osób), nie wszystko.
- Każda sekcja odpowiada na inne pytanie; ta sama informacja nie powtarza się w dwóch sekcjach.
- Sformułowania wspólne dla floty, bez obietnic, których nie da się sprawdzić w każdym aucie (źródło: Księga pokładowa, SOP, dokumenty auta).
- Nazwy linków mówią, dokąd prowadzą („Zobacz cennik i warunki”, „Zapytaj o ten kamper”).
- Linki „Zobacz …” prowadzące na inną stronę: rozmiar treści, pogrubienie, podkreślenie, strzałka →; ten sam link wszędzie wygląda tak samo (D64).
- Nagłówki sekcji krótkie: „Wnętrze”, „Wyposażenie”, „Parametry techniczne”, „Warunki najmu w skrócie”, „Cena i termin”.

## Dane na kartę nowego kampera (lista kontrolna)

1. Dokumenty auta: miejsca do jazdy i spania, długość, DMC, skrzynia, rok, silnik.
2. Rzut od producenta (obrócony poziomo, przód z lewej).
3. Strefy wnętrza i wymiary łóżek.
4. Odstępstwa od standardowego wyposażenia floty (czego brakuje, co jest ekstra).
5. Okna, prąd (przetwornica?), garaż z wymiarem otworu.
6. „Dla kogo” (2–3 sytuacje) i ewentualny link do innego modelu.
7. Zdjęcia: główne + 5 do galerii (dzienna, łóżka, kuchnia, łazienka, tył).
