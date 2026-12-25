# Kryteria ekranów EraCampera (S5.2)

- **Status:** ZATWIERDZONE 2026-12-16 (D85). Zmiany z § 8 są wprowadzone.
- **Prototype:** `prototypes/makiety/` (`index.html`).
- **Z czego powstały:** mapa ekranów `docs/design/mapa-ekranow.md` (K01–K30, L01–L25), decyzje D1–D85, uwagi właścicieli i kontrakt zapytań Vanyard.
- **Test S5.1:** osoba spoza projektu wysłała zapytanie sama. Czasu, miejsc wahania i odpowiedzi na pytania po teście nie mamy zapisanych.
- **Po sprincie:** plik jest wejściem do specyfikacji w fazie 05 razem z briefem.

**Jak czytać.** Każde kryterium da się sprawdzić na „tak” albo „nie”. Numer kryterium zaczyna się od ekranu z mapy, np. `s03-5`. Kolumna „Gdzie”: **P** = działa już w prototypie, **S** = prototyp tylko to udaje albo opisuje, sprawdzimy dopiero w serwisie. Kryteria **P** sprawdzają testy automatyczne w Chromium (`prototypes/makiety/testy/`); prawdziwy iPhone i czytnik ekranu nie były sprawdzane. Wygląd opisują `docs/design/zasady-strony.md` i `docs/design/standard-karty-kampera.md`; tu go nie powtarzamy.

## 1. Rozstrzygnięte przy tym kroku

Cztery miejsca, w których zaakceptowane ekrany nie zgadzały się ze sobą albo z kontraktem Vanyard.

| # | Co się nie zgadzało | Ustalenie |
|---|---|---|
| Q1 | Od kiedy liczą się 3 dni na zadatek: raz „od potwierdzenia”, raz „od rezerwacji”. | **Od potwierdzenia terminu, wszędzie** (D82). Cennik, FAQ i „Jak to działa” poprawione w prototypie. |
| Q2 | Rezygnacja dokładnie 30 dni przed wyjazdem nie pasowała do żadnego progu w cenniku. | **„30 dni lub więcej” = zwrot całości** (D83). Od 2026-12-25 całość wraca od 31 dni, progi mówią, ile ceny najmu zatrzymujemy; ostatecznie po prawniku. |
| Q3 | Jak wysłać do Vanyard wybrany model: Baron 573 to 2 auta, a zapytanie dotyczy modelu, nie konkretnego auta. | **Jako `class`** z kluczem `baron-573` albo `baron-65` (D84). Klasy trzeba dodać w mapowaniu floty w Vanyard. |
| Q4 | Formularz ma ±1, ±3 i ±7 dni, a kontrakt przyjmuje tylko „termin elastyczny: tak/nie”. | **Wysyłamy `flexible: true`, a liczbę dni dopisujemy na końcu wiadomości** (D85), np. „Termin elastyczny: ±3 dni”. |

## 2. Kryteria wspólne dla wszystkich ekranów

| ID | Kryterium | Źródło | Gdzie |
|---|---|---|---|
| s00-1 | Przy 320, 360, 390 i 1440 px żaden ekran nie przewija się w bok i nie ucina treści. | zasady-strony § 11; D75 | P |
| s00-2 | W treści są 3 rozmiary pisma, a odstęp między sekcjami to 72 px na komputerze i 48 px na telefonie. | D32, D33 | P |
| s00-3 | Rdzawy pełny przycisk występuje tylko przy wysłaniu zapytania lub przejściu do niego. Przycisk do `/zapytanie/` nazywa się „Sprawdź wolny termin”, na karcie kampera „Zapytaj o ten kamper”, przy wysyłce „Wyślij zapytanie”, w ramce na stronie głównej „Dalej” i „Wyślij”; wyjątkiem jest „Sprawdź termin” na kaflu kampera. | K29, D35, L19 | P |
| s00-4 | Obie drogi do wysłanego zapytania (przez kartę kampera i przez szybki formularz) da się przejść samą klawiaturą; fokus jest zawsze widoczny (kontrast co najmniej 3:1). | K03, L01; audyt | P |
| s00-5 | Błąd, ostrzeżenie i sukces mają ikonę i tekst, nie sam kolor. Tekst ma kontrast co najmniej 4,5:1. | D69, D73 | P |
| s00-6 | Cena, kaucja, zadatek, wiek kierowcy i czas odpowiedzi mają po jednym polu w CMS. Zmiana pola zmienia wartość na wszystkich stronach. | brief § 3 cel 2 i 4; mapa-witryny § 4 | S |
| s00-7 | Na opublikowanej stronie nie ma żadnego `__X__`, „do potwierdzenia”, „szkic” ani „do decyzji”. | K30 | S |
| s00-8 | Każda strona ma jeden H1 i własny tytuł oraz opis dla wyszukiwarki. | K18; mapa-witryny § 4.6 | S |

## 3. Kryteria ekranów

### s01 Strona główna

| ID | Kryterium | Stan | Źródło | Gdzie |
|---|---|---|---|---|
| s01-1 | Kolejność: zdjęcie z tytułem, wstęp z kartą zapytania, kampery, cennik, cztery kroki, pierwszy raz kamperem, finał z kartą zapytania, Instagram (gdy jest, s01-9), stopka. | s01.1 | K18, D27–D29 | P |
| s01-2 | Karta zapytania ma odbiór, zwrot, termin elastyczny i osoby. Obie karty (pod wstępem i w finale) obiecują odpowiedź w ciągu 24 godzin. | s01.1 | K12, L03 | P |
| s01-3 | Odbiór w przeszłości i zwrot nie później niż odbiór dają błąd pod polem od razu po wyborze daty. Puste daty dają błąd dopiero po kliknięciu przycisku. | s01.2 | L12, D81 | P |
| s01-4 | Po „Dalej” poprawne daty odsłaniają w tej samej ramce imię, telefon, e-mail i zgodę. Nic nie jest jeszcze wysyłane. Bez skryptu i przy awarii daty przechodzą na `/zapytanie/`. | s01.3 | K12 | P |
| s01-5 | Na telefonie kampery przewijają się w bok, z licznikiem „1 z 2” i strzałkami; na komputerze stoją obok siebie. Zdjęcie, nazwa i „Zobacz kampera” otwierają kartę. | s01.4 | K17, D48, D49 | P |
| s01-6 | Menu na telefonie otwiera się z każdego miejsca strony głównej. | s01.5 | K19 | P |
| s01-7 | Bez sieci odwiedzona wcześniej strona główna otwiera się z pamięci, nieodwiedzona pokazuje stronę offline. | s01.6 | brief § 7 | S |
| s01-8 | Sekcji opinii nie ma, dopóki w CMS nie ma co najmniej 2 prawdziwych opinii. | s01.1 | K26 | S |
| s01-9 | Sekcji Instagram nie ma, dopóki w panelu nie ma adresu profilu (dane firmy) i tytułu sekcji (strona główna). Wtedy jest ostatnia przed stopką, po zakończeniu. | s01.1 | brief § 5, właściciel 2026-12-19 | S |
| s01-10 | Sekcja Instagram ma tytuł, opcjonalny tekst i link „@nazwa na Instagramie” (albo „Instagram”, gdy nazwy nie da się odczytać z adresu); bez zdjęć i skryptów z Instagrama. | s01.1 | właściciel 2026-12-19 | S |
| s01-11 | „Wyślij” zapisuje zapytanie prosto z ramki, z tymi samymi regułami, limitem i potwierdzeniem co pełny formularz. | s01.3 | właścicielka 2026-12-25 | P |
| s01-12 | Gdy sesja wygasła, wpisane dane przejmuje `/zapytanie/`; przy błędzie serwera i braku sieci zostają w ramce z telefonem. | s01.3 | właścicielka 2026-12-25 | P |

### s02 Karta kampera Elnagh Baron 573

| ID | Kryterium | Stan | Źródło | Gdzie |
|---|---|---|---|---|
| s02-1 | Sekcje idą w kolejności standardu karty: „Cena i termin” zaraz pod „Najważniejsze w skrócie”, na końcu przycisk „Zapytaj o ten kamper”. | s02.1, s02.6 | D52, D80 | P |
| s02-2 | Pod tytułem, przed galerią, są „od X zł za dobę” i „Zapytaj o ten kamper”. Oba takie przyciski na karcie przenoszą do formularza. | s02.2 | K13, D80 | P |
| s02-3 | Galerię da się przewinąć palcem, strzałkami i klawiaturą. | s02.3 | standard karty | P |
| s02-4 | Rzut wnętrza otwiera się po dotknięciu (na telefonie na cały ekran), powiększa się i przesuwa, a Escape albo zamknięcie wraca w to samo miejsce. | s02.8 | D77 | P |
| s02-5 | „Dodaj do porównania” zapamiętuje kamper; przy dwóch pojawia się „Zobacz porównanie (2)”. | s02.9 | D79 | P |
| s02-6 | Adres z nieznanym kamperem pokazuje stronę 404. | s02.5 | mapa-witryny § 1 | P |
| s02-7 | Bez sieci odwiedzona karta otwiera się z pamięci, nieodwiedzona pokazuje stronę offline. | s02.4 | brief § 7 | S |
| s02-8 | Nowy kamper dodany w CMS dostaje kartę w tym samym układzie bez zmian w kodzie. | s02.1 | D52 | S |

Stan s02.7 (dawna wersja C) jest wycofany decyzją D80 i nie ma kryterium.

### s03 Zapytanie w karcie kampera

| ID | Kryterium | Stan | Źródło | Gdzie |
|---|---|---|---|---|
| s03-1 | Formularz ma wpisany model z linkiem „zmień”. Na komputerze cena stoi z lewej, formularz z prawej; na telefonie to dwie ramki, cena nad formularzem. | s03.1 | K13, K15, L25 | P |
| s03-2 | Po wyborze daty odbioru właściwy sezon ma oznaczenie „Twój termin”, a czytnik ekranu podaje sezon i cenę. Kwoty za cały pobyt nie pokazujemy. | s03.2 | K14, D45 | P |
| s03-3 | Wymagane są: obie daty, imię i nazwisko, e-mail albo telefon (wystarczy jedno) i zgoda. Formularz nie pyta o dane dokumentów ani o dodatki. | s03.1 | K10, K27, L15 | P |
| s03-4 | Błąd pojawia się pod polem po wyjściu z niego, przy dacie od razu po wyborze, i znika, gdy wartość jest poprawna. Podczas pisania w pustym dotąd polu błędu nie ma. | s03.3 | D81 | P |
| s03-5 | Wysłanie z błędami pokazuje „Popraw zaznaczone pola (N)” z linkami do pól. N maleje z każdą poprawką. | s03.3 | K11, D81 | P |
| s03-6 | Telefon przechodzi, gdy ma 9 cyfr (także z +48) albo jest numerem zagranicznym z kierunkowym. Zły e-mail i zły telefon mają osobne komunikaty. | s03.3 | D81 | P |
| s03-7 | Odbiór przed dzisiejszym dniem (czas polski) daje „Data odbioru nie może być w przeszłości.” | s03.4 | K10 | P |
| s03-8 | Zwrot w dniu odbioru albo wcześniej daje „Data zwrotu musi być późniejsza niż data odbioru.” | s03.5 | K10 | P |
| s03-9 | 5 osób w Baron 573 pokazuje podpowiedź z linkiem do Baron 65. Zapytanie i tak da się wysłać. | s03.6 | L07 | P |
| s03-10 | Termin krótszy niż minimum sezonu pokazuje informację z wymaganą liczbą dób. Zapytanie i tak da się wysłać. Przy terminie na przełomie sezonów oznaczenie i minimum bierze sezon odbioru (decyzja właściciela 2026-12-20). | s03.7 | L08 | P |
| s03-11 | W czasie wysyłki przycisk jest zablokowany i pokazuje „Wysyłamy…”. Dwa szybkie kliknięcia tworzą jedno zapytanie. | s03.8 | L20 | P |
| s03-12 | Gdy serwer strony zapisał zapytanie, klient zawsze widzi zwykłe potwierdzenie, także gdy Vanyard nie odpowiada lub zwraca błąd. | s03.9, s03.10 | K07, D12, L05 | S |
| s03-13 | Gdy serwer strony nie przyjął zapytania, widać „Nie udało się wysłać zapytania. Zadzwoń:” z klikalnym numerem. Wpisane dane zostają, można wysłać ponownie. | s03.11 | L05 | P |
| s03-14 | Bez sieci widać „Brak sieci. Zadzwoń:” z klikalnym numerem. Wpisane dane zostają; nic nie wyśle się samo w tle. | s03.12 | K08, D11 | P |
| s03-15 | „zmień” otwiera `/zapytanie/` z przeniesionymi wszystkimi wpisanymi danymi. | s03.13 | L06 | P |
| s03-16 | Pod formularzem jest „To zapytanie, a nie rezerwacja.”, czas odpowiedzi i „Wolisz zadzwonić?” z numerem. | s03.1 | K13, L03 | P |
| s03-17 | Przy zgodzie jest link do zatwierdzonej polityki prywatności. Bez niej strona nie startuje. | s03.1 | L14, D74 | S |

### s04 Zapytanie `/zapytanie/`

Kryteria s03-3 do s03-14 oraz s03-16 i s03-17 obowiązują tu tak samo (stany s04.6–s04.15). Wyjątek: nie ma tu cen sezonów (s03-2).

| ID | Kryterium | Stan | Źródło | Gdzie |
|---|---|---|---|---|
| s04-1 | Pierwsze pole to „Kamper”: Bez znaczenia, Elnagh Baron 573, Elnagh Baron 65. Wejście z nagłówka ustawia „Bez znaczenia”. Pól z cechami auta nie ma. | s04.1 | L06, D71 | P |
| s04-2 | Po wejściu z szybkiego formularza daty, elastyczność terminu i osoby są wpisane, a kursor stoi na pierwszym pustym polu. Samo wejście nie pokazuje błędu. | s04.2 | K12, D81 | P |
| s04-3 | `?kamper=baron-573` ustawia Baron 573, a nieznany kamper w adresie ustawia „Bez znaczenia” bez komunikatu o błędzie. | s04.3, s04.5 | K09, L06 | P |
| s04-4 | Wejście z `?pomoc=1` (dawny link „Pomóżcie mi wybrać”) pokazuje w polu wiadomości podpowiedź, o czym napisać. | s04.4 | K04 | P |
| s04-5 | Walidacja, podpowiedzi i wynik wysyłki działają jak w karcie kampera. | s04.6–s04.15 | L12, D81 | P |
| s04-6 | „Co będzie dalej” (3 kroki) stoi na komputerze obok formularza, na telefonie pod nim. | s04.1 | D78 | P |
| s04-7 | Wejście bez sieci pokazuje stronę offline. | s04.16 | L13 | S |

### s05 Potwierdzenie `/zapytanie/wyslano/`

| ID | Kryterium | Stan | Źródło | Gdzie |
|---|---|---|---|---|
| s05-1 | Po wysłaniu z karty i z `/zapytanie/` klient trafia na tę samą stronę: „Dziękujemy, zapytanie dotarło.” i 3 kroki: odpowiedź w ciągu 24 godzin, zadatek 30% w ciągu 3 dni od potwierdzenia, odbiór w Kamieńcu Wrocławskim z instruktażem i Księgą. | s05.1 | K02, K23, L02, L03, D82 | P |
| s05-2 | Jest zdanie „Jeśli termin będzie zajęty, zaproponujemy inny albo drugi kamper.” | s05.1 | L09 | P |
| s05-3 | Ekran jest identyczny niezależnie od odpowiedzi Vanyard. | s05.2 | K07, L05 | S |
| s05-4 | Informacja o mailu pojawia się tylko, gdy klient podał e-mail. Mail zawiera podsumowanie zapytania i te same 3 kroki. | s05.3 | L04 | S |
| s05-5 | Podsumowanie pokazuje kamper, daty, liczbę dób, osoby i kontakt, bez numeru zgłoszenia. | s05.4 | L24 | P |
| s05-6 | Odświeżenie nie wysyła zapytania drugi raz. Powrót „wstecz” pokazuje pusty formularz. Wejście bez wysłanego zapytania prowadzi na `/zapytanie/`. | s05.5 | L20 | P |
| s05-7 | Bez sieci adres pokazuje stronę offline, bo potwierdzenia nie trzymamy w pamięci. | s05.6 | mapa-witryny § 1 | S |
| s05-8 | Strona ma `noindex`. | s05.1 | K23 | S |

### s06 Lista kamperów `/kampery/`

| ID | Kryterium | Stan | Źródło | Gdzie |
|---|---|---|---|---|
| s06-1 | Na górze „Dopasuj kampera do swojej podróży”, pod nim kafle modeli z liczbą aut. Dwa jednakowe auta to jeden kafel. | s06.1 | K16, L10 | P |
| s06-2 | Link pod typem powstaje z danych: przy jednym modelu „Zobacz Baron 573” prowadzi na kartę. | s06.1 | D78 | P |
| s06-3 | `?typ=` przewija do modelu. Nieznana wartość pokazuje całą listę, więc pustego wyniku nie ma. | s06.2, s06.3 | L10 | P |
| s06-4 | Jeden zaznaczony kamper pokazuje pasek „Zaznacz jeszcze jeden kamper.”, dwa pokazują „Porównaj (2)”. Pasek nie zasłania treści na końcu strony. | s06.6, s06.7 | D79 | P |
| s06-5 | Rzuty na liście powiększają się tak samo jak na karcie (s02-4). | s06.5 | D77 | P |
| s06-6 | Bez sieci odwiedzona lista otwiera się z pamięci, nieodwiedzona pokazuje stronę offline. | s06.4 | brief § 7 | S |
| s06-7 | „Nie wiesz, który wybrać?” prowadzi do porównania wszystkich modeli. Przy jednym modelu tej części nie ma. | s06.1 | właścicielka 2026-12-25 | P |

### s07 Karta kampera Elnagh Baron 65

| ID | Kryterium | Stan | Źródło | Gdzie |
|---|---|---|---|---|
| s07-1 | Karta spełnia s02-1 do s02-8; niczego w układzie nie zmieniamy pod ten model. | s07.1, s07.3, s07.4 | D52, D80 | jak s02 |
| s07-2 | Formularz spełnia s03-1 do s03-17 z modelem Baron 65. Przy 5 osobach podpowiedzi nie ma, bo auto ma 5 miejsc. | s07.2 | K13, L07 | jak s03 |
| s07-3 | Przed publikacją wszystkie pola „do potwierdzenia” są uzupełnione z dokumentów auta, a zdjęcia są własne albo z licencją. | s07.1 | L11, D74 | S |

### s08 Jak to działa

| ID | Kryterium | Stan | Źródło | Gdzie |
|---|---|---|---|---|
| s08-1 | Są te same 4 kroki co na stronie głównej, opisane dokładniej, część „Po powrocie” (zwrot kampera i kaucji, bez numerów), listy „W kamperze już jest” i „Spakuj ze sobą”, wymagania i „Sprawdź wolny termin” → `/zapytanie/`. | s08.1 | K05, D74 | P |
| s08-2 | Lista dokumentów na odbiór jest taka sama tutaj, w FAQ i w regulaminie. Dziś się różni: tu „dwa dokumenty tożsamości”, w projekcie regulaminu jeden. | s08.1 | nowe, z porównania ekranów | S |
| s08-3 | Bez sieci odwiedzona strona otwiera się z pamięci. | s08.2 | brief § 7 | S |

### s09 Cennik i warunki

| ID | Kryterium | Stan | Źródło | Gdzie |
|---|---|---|---|---|
| s09-1 | Każdy sezon ma cenę brutto za dobę, terminy i minimalną liczbę dób. Okres z nazwą (majówka) może mieć własne minimum, a Wielkanoc strona liczy sama. Pod cenami stoi limit kilometrów. Ceny są takie same dla wszystkich kamperów. | s09.1 | K25, D14 | P |
| s09-2 | Widać, co jest w cenie, kaucję ze sposobem zwrotu, opłaty dodatkowe oraz zadatek i rezygnację. Progi rezygnacji obejmują każdy dzień: 31 dni lub więcej, od 30 do 15, od 14 do 4, 3 i mniej. Opłaty dodatkowe są na końcu i mówią, co zrobić, żeby ich nie zapłacić. | s09.1 | K25, D83 | P |
| s09-3 | Adresy `#dodatki`, `#przyklad` i `#warunki` otwierają właściwą sekcję pod nagłówkiem. | s09.2, s09.4 | L17; mapa-witryny § 3 | P |
| s09-4 | Przykład tygodnia liczy się z cen w CMS i ma notkę „Przykładowy koszt najmu na 7 dób.”. | s09.3 | L16 | S |
| s09-5 | Linki do dokumentów w `#warunki` widać tylko przy zatwierdzonych dokumentach. | s09.4 | K20 | P |
| s09-6 | Bez sieci odwiedzona strona otwiera się z pamięci. | s09.5 | brief § 7 | S |

### s10 FAQ

| ID | Kryterium | Stan | Źródło | Gdzie |
|---|---|---|---|---|
| s10-1 | Jest 6 grup pytań, a każda ma własną kotwicę i link w spisie. | s10.1, s10.2 | K05 | P |
| s10-2 | Odpowiedź rozwija się dotknięciem i klawiaturą, a czytnik ekranu wie, czy jest rozwinięta. | s10.3 | DS-12 | P |
| s10-3 | Odpowiedź o zwierzętach zgadza się z cennikiem i regulaminem. Dziś czeka na decyzję. | s10.4 | Otwarte pytania S1 | S |
| s10-4 | Na końcu są „Sprawdź wolny termin” → `/zapytanie/` i „Zadaj pytanie” → `/kontakt/`. | s10.1 | D74 | P |
| s10-5 | Bez sieci odwiedzona strona otwiera się z pamięci. | s10.5 | brief § 7 | S |

### s11 O nas

| ID | Kryterium | Stan | Źródło | Gdzie |
|---|---|---|---|---|
| s11-1 | Strona mówi o 3 autach w 2 modelach, nigdzie o „5 kamperach”. | s11.1 | D10, D20 | P |
| s11-2 | Sekcja „Kto za tym stoi” jest ukryta, dopóki nie ma tekstu i prawdziwego zdjęcia. Pustych ramek na stronie nie ma. | s11.1 | K30, DS-21 | S |
| s11-3 | Bez sieci odwiedzona strona otwiera się z pamięci. | s11.2 | brief § 7 | S |

### s12 Kontakt i dojazd

| ID | Kryterium | Stan | Źródło | Gdzie |
|---|---|---|---|---|
| s12-1 | Są telefon i e-mail do kliknięcia, adres odbioru, dane firmy i przycisk → `/zapytanie/`. Formularza tu nie ma. | s12.1 | K09, D13 | P |
| s12-2 | `#dojazd` otwiera opis dojazdu ze zwykłym obrazem mapy. „Wyznacz trasę” otwiera nawigację w telefonie. | s12.2 | DS-13 | S |
| s12-3 | Po pierwszej wizycie na stronie kontakt działa bez sieci, nawet jeśli klient go nie otwierał. | s12.3 | K06 | S |

### s13 Księga Pokładowa

| ID | Kryterium | Stan | Źródło | Gdzie |
|---|---|---|---|---|
| s13-1 | Spis prowadzi do 10 rozdziałów, a ostrzeżenia są wyróżnione ikoną i tekstem. | s13.1, s13.3 | K22 | P |
| s13-2 | `#awaria` otwiera rozdział z telefonem awaryjnym do kliknięcia jednym dotknięciem. | s13.2 | K06 | P |
| s13-3 | Po pierwszej wizycie na stronie cała Księga działa w trybie samolotowym, na Androidzie i na iPhonie. | s13.4 | K06, K22 | S |
| s13-4 | Pod wstępem jest podpowiedź, jak dodać Księgę do ekranu telefonu (Android i iPhone). | s13.5 | L23, D74 | P |

### s14 Dokument prawny

| ID | Kryterium | Stan | Źródło | Gdzie |
|---|---|---|---|---|
| s14-1 | Zatwierdzony dokument ma H1, „Obowiązuje od”, spis paragrafów i link do każdego `§`. | s14.1 | K21 | P |
| s14-2 | Projekt widać tylko w podglądzie CMS, z paskiem „PROJEKT – nie publikować”. | s14.2 | K20 | S |
| s14-3 | Publiczny adres projektu zwraca stronę 404 i nie ma go w mapie witryny. | s14.3 | K20, L18 | S |
| s14-4 | Na stronie regulaminu najmu jest wzór umowy w PDF do pobrania, dopiero po zatwierdzeniu obu przez prawnika. | s14.1 | D66 | S |

### s15 Strona 404

| ID | Kryterium | Stan | Źródło | Gdzie |
|---|---|---|---|---|
| s15-1 | Nieznany adres pokazuje „Nie ma takiej strony” z przyciskami „Sprawdź wolny termin” i „Zobacz kampery” oraz telefonem. | s15.1 | L13, D71 | P |
| s15-2 | Serwer zwraca status 404, a nie 200. | s15.1 | mapa-witryny § 1 | S |

### s16 Strona offline

| ID | Kryterium | Stan | Źródło | Gdzie |
|---|---|---|---|---|
| s16-1 | Bez sieci widać „Jesteś offline”, telefon, telefon awaryjny, adres odbioru i działający link do Księgi. | s16.1 | K06, L13 | P |
| s16-2 | Po powrocie sieci „Spróbuj ponownie” otwiera stronę, na którą klient chciał wejść. | s16.2 | D71 | S |

### s17 Nagłówek, menu i stopka

| ID | Kryterium | Stan | Źródło | Gdzie |
|---|---|---|---|---|
| s17-1 | Na komputerze nagłówek ma 6 pozycji, telefon i „Sprawdź wolny termin”. Na telefonie ma logo, przycisk zapytania i menu. | s17.1, s17.2 | K19 | P |
| s17-2 | Menu na telefonie ma 6 pozycji, Księgę i telefon. Zamyka się Escape i po wyborze pozycji. | s17.3 | K19 | P |
| s17-3 | Nagłówek zostaje u góry przy przewijaniu i nie zasłania sekcji otwartej z linku. | s17.4 | D53 | P |
| s17-4 | Stopka ma kolumny Kampery, Przed podróżą, Warunki i Kontakt. | s17.5 | K19 | P |
| s17-5 | Kolumna „Warunki” pokazuje tylko zatwierdzone dokumenty, a gdy ich nie ma, zdanie „Dokumenty pojawią się po zatwierdzeniu”. | s17.6 | K20 | P |

### s18 Porównanie kamperów

Ekran doszedł 15.12 (D79).

| ID | Kryterium | Stan | Źródło | Gdzie |
|---|---|---|---|---|
| s18-1 | Wybrane modele stoją obok siebie z tymi samymi polami co karta kampera. Wiersze i kolumny biorą się z CMS. | s18.1 | D79 | S |
| s18-2 | „Pokaż tylko różnice” ukrywa wiersze z jednakowymi wartościami. | s18.2 | D79 | P |
| s18-3 | Przy jednym modelu strona prosi o drugi i pozwala go od razu dodać. | s18.3 | D79 | P |
| s18-4 | Wybór przetrwa zamknięcie strony na tym samym urządzeniu, a link `?modele=` pokazuje to samo porównanie innej osobie. | s18.1 | D79 | S |
| s18-5 | „Zapytaj o ten kamper” otwiera `/zapytanie/` z tym modelem. | s18.1 | D79 | P |

## 4. Zapytanie po stronie serwera (s03, s04, s05)

Prototyp tego nie robi, tylko opisuje. Sprawdzimy na środowisku testowym z `"test": true`.

| ID | Kryterium | Źródło |
|---|---|---|
| srv-1 | Serwer sprawdza wszystkie pola od nowa, tymi samymi regułami co przeglądarka. Wpisanie złych danych z pominięciem przeglądarki nie tworzy zapytania. | D81, K10 |
| srv-2 | Zapytanie najpierw zapisuje się w bazie strony, a dopiero potem idzie do Vanyard. | D12, K07 |
| srv-3 | Przy `429`, `503` i błędzie sieci strona ponawia wysyłkę z tym samym `external_ref`. W Vanyard powstaje jedno zgłoszenie. | K24, kontrakt V1 |
| srv-4 | Przy `400`, `401`, `413` i `422` strona nie ponawia w kółko, tylko oznacza zapytanie „błąd do sprawdzenia”. Obsługa może je wysłać ponownie z CMS. | L05, mapa-witryny § 4.10 |
| srv-5 | Kopia każdego zapytania idzie mailem do firmy, z `external_ref` i UTM, niezależnie od odpowiedzi Vanyard. | K24 |
| srv-6 | UTM z pierwszego wejścia trafia do zapytania także wtedy, gdy klient obejrzał po drodze kilka stron. | K28 |
| srv-7 | Wybrany model idzie jako `class`, „Bez znaczenia” jako `any`. | D20, D84 |
| srv-8 | Termin elastyczny idzie jako `flexible: true`, a liczba dni na końcu wiadomości. | D85 |
| srv-9 | Za długie wartości zatrzymuje formularz: imię i nazwisko do 200 znaków, telefon do 40, wiadomość do 5000. | kontrakt V1; nowe |
| srv-10 | Po 90 dniach dane osobowe w zapisanych zapytaniach są anonimizowane. | D15 |
| srv-11 | Klucz podpisu jest tylko w konfiguracji serwera, nigdy w przeglądarce, CMS ani repozytorium. | kontrakt V1 |

## 5. Co wzięliśmy z uwag i z testu

| Uwaga | Czy to problem | Co z nią robimy |
|---|---|---|
| Uwaga z 15.12: rzuty nieczytelne na telefonie | tak | s02-4, s06-5 (D77) |
| Uwaga z 15.12: „Zobacz alkowę” nie mówi, dokąd prowadzi | tak | s06-2 (D78) |
| Uwaga z 15.12: pusta prawa strona przy formularzu | tak | s04-6 (D78) |
| Uwaga z 15.12: porównanie wpisane na sztywno | tak | s06-4, s18-1 do s18-5 (D79) |
| Uwaga z 15.12: formularz wyżej na karcie (wersja B) | tak | s02-1, s02-2 (D80) |
| Uwaga z 16.12: walidacja pól nie działa | tak | s03-4 do s03-6, s01-3, srv-1 (D81) |
| Test S5.1, 16.12: osoba spoza projektu doszła do wysłanego zapytania bez podpowiedzi | nie | droga do zapytania działa (s00-4). Czas poniżej 2 minut (K01) i to, czy osoba wiedziała, co dalej (K02), nie są zapisane, więc ich nie potwierdzamy |

## 6. Czego świadomie nie robimy

| Czego | Dlaczego | Źródło |
|---|---|---|
| Kalendarza dostępności, stanu „termin zajęty”, rezerwacji i płatności na stronie | strona nie zna dostępności, odpowiada obsługa | D2, L09 |
| Blokady wysłania przy zbyt krótkim najmie albo zbyt wielu osobach | lepsze zapytanie do wyjaśnienia niż jego brak | L07, L08 |
| Pytania o dodatki i cechy auta w formularzu | dłuższy formularz to mniej zapytań | L06, L15 |
| Filtrów na liście kamperów | dwa modele widać od razu; wrócimy, gdy jeden typ będzie miał kilka modeli | L10, D78 |
| Paska z przyciskiem przyklejonego na dole telefonu | formularz jest teraz wysoko na karcie | L22, D80 |
| Kwoty za cały pobyt | stawka zależy od limitu km, którego jeszcze nie ma | D44, D45 |
| Numeru zgłoszenia na potwierdzeniu | klientowi nie jest potrzebny | L24 |
| Kolejki zapytań w przeglądarce bez sieci | prościej i uczciwiej: dane zostają, klient dzwoni | D11 |
| Banera cookies na razie | decyzja po spisaniu kodów reklamowych | L21 |

## 7. Co blokuje publikację, ale nie kodowanie

- **Właściciele:** ceny i terminy sezonów, minimum dób, limit km, zasada dotycząca zwierząt, opłata serwisowa, ceny dodatków, dane firmy, telefony i adres.
- **Prawnik:** polityka prywatności i zdanie zgody (bez nich strona nie startuje, D74), regulamin najmu, progi rezygnacji.
- **Materiały:** własne zdjęcia obu modeli, licencja zdjęcia głównego, większe rzuty, logo, dane Baron 65.
- **Do ustalenia w fazie 05:** ochrona formularza przed spamem (nie ma jej w żadnym materiale), cel szybkości strony. Przekierowań ze starej strony nie robimy (D122).

## 8. Zmiany wprowadzone w briefie i mapach (16.12)

| Miejsce | Było | Jest |
|---|---|---|
| brief § 1, § 3 | „zaliczka” | „zadatek” (L03) |
| brief § 4 F1 | wejście → lista → karta → formularz | wejście na stronę główną → karta albo szybki formularz → potwierdzenie; lista jest poboczna (L01) |
| brief § 4 F2 | kryterium „dowolny” albo cechy | „Bez znaczenia” albo model, bez cech (L06) |
| brief § 5 Ekrany | strona główna S01–S17 | krótka strona główna (D27–D29); dochodzi porównanie kamperów (D79) |
| brief § 5 CMS | cechy do filtra | bez filtra; te same dane zasilają kartę i porównanie (L10, D79) |
| brief § 8 | z karty idzie konkretne auto | idzie model jako `class` (D84); dochodzi mail do klienta (L04) |
| brief § 9, § 10 | „5 kamperów” w treściach i długa strona główna jako ryzyko | oznaczyć jako rozstrzygnięte (D10, D27) |
| brief, góra | źródła D1–D17 | ścieżka prototypu i odesłanie do tego pliku |
| mapa witryny § 1 | `/kampery/` z filtrami | bez filtrów; nowy adres `/kampery/porownaj/`, `noindex` |
| mapa witryny § 2, § 3 | „Sprawdź dostępność”, „Zobacz półintegry / alkowę” | „Sprawdź wolny termin” (L19), „Zobacz Baron 573” (D78) |
| mapa witryny § 4.5, § 5 | klucz auta, wybór według cech, pole dodatków | klucz klasy, wybór modelu, bez dodatków, dni elastycznego terminu w wiadomości (D84, D85, L06, L15) |
| mapa ekranów § 1 | 17 ekranów | dopisać s18 i stany dodane 15.12 |

## 9. Pokrycie

- **Ekrany bez kryterium:** brak. Wszystkie 18 ekranów (s01–s18) ma co najmniej dwa.
- **Stany bez kryterium:** tylko s02.7, wycofany.
- **Bez potwierdzenia z testu:** K01 (czas) i K02 (czy klient wie, co dalej).
