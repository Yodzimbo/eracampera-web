# Zasady strony EraCampera (obowiązują w dalszej pracy)

Zebrane z przeglądu strony głównej i karty kampera z właścicielami, 13.12.2026 (decyzje D26–D36). Wzorzec: `prototypes/makiety/`. Każda nowa podstrona, komponent i poprawka ma się z nimi zgadzać. Odstępstwo tylko za zgodą właściciela.

## 1. Intencja

- **Prowadzimy klienta za rękę, przyjaźnie, krok po kroku.** Każda sekcja odpowiada na jedno pytanie klienta, w kolejności, w jakiej je sobie zadaje: gdzie i co (wstęp) → jakie kampery → ile kosztuje → jak to działa → czy dam radę za pierwszym razem → zapytaj.
- **Przejrzyście i łatwo w nawigacji.** Mało elementów na ekranie, jedna myśl na sekcję, wyraźna droga do zapytania z każdego miejsca strony.
- **Prosto, w ładnej szacie graficznej.** Premium minimal, ciepło i jasno: powietrze, mocne zdjęcia, oszczędna typografia. „Wow” daje kadr i skala, a nie ozdobniki.
- **Ważne elementy są wyróżnione:** ceny, wezwanie do zapytania, przejście do szczegółów (cennik, kamper). Wszystko inne jest spokojne.
- **Ton:** spokojny, konkretny, po ludzku („Prosto. Jasno. Po ludzku.”). Bez wymyślonych obietnic; treść z materiałów firmy.
- **Tekst, którego nie ma w materiałach** (pusty stan, komunikat, podpowiedź, wstęp podstrony, tytuł i opis dla wyszukiwarki): agent pisze go sam, w `lang/pl`, tonem strony, bez obietnic i bez liczb spoza panelu. Pusty stan i komunikat według wzoru „co się stało + co zrobić”. W opisie PR wypisuje takie teksty, a właściciel zatwierdza je przy odbiorze (2026-12-18). Ceny, zasady najmu i teksty prawne nadal tylko od właściciela.

## 2. Typografia: 3 rozmiary w treści (D32, D33)

| Rola | Token | Desktop / telefon | Gdzie |
|---|---|---|---|
| Tytuł | `text-h2` | 42 / 32 px, waga 400 (ceny: 300) | nagłówki sekcji, zdanie otwierające wstęp, duże liczby (ceny sezonów) |
| Tekst | `text-body` | 20 / 18 px | opisy pod tytułami, treść, tytuły kart i kroków (**pogrubione**, `font-semibold`), pola formularzy, przyciski |
| Drobny | `text-small` | 16 / 15 px | etykiety pól, przypisy, podpisy zdjęć, metadane kart, „Krok 1”, okruszki, nadtytuły |

- **Więcej rozmiarów w sekcjach treści nie dodajemy.** Hierarchię w obrębie rozmiaru robi waga (pogrubienie) i kolor (`ink` / `ink-muted`), nie nowy rozmiar.
- **Poza skalą:** hero strony głównej (marka „Era Campera.” `text-display` + hasło 56 px), H1 karty kampera (`text-display`), nagłówek strony i stopka.
- **Nie schodzimy poniżej 15 px.** Czytelność dla osób, które gorzej widzą, jest ważniejsza niż gęstość.
- **Zostają 3 rozmiary, nie 2** (D34): etykiety i przypisy muszą być mniejsze od treści, inaczej znika hierarchia.
- **Nadtytuły (kicker) tylko tam, gdzie niosą treść:** H1 „Wynajem kamperów Wrocław”, „Pierwszy raz kamperem?”, „Prosto. Jasno. Po ludzku.”. Ozdobne nadtytuły powtarzające tytuł („Cennik”) są zakazane.
- **Krój:** Albert Sans (nagłówki lekkie, `tracking-[-0.03em]`).
- **Sprawdzenie:** pomiar w przeglądarce musi pokazać dokładnie 3 rozmiary przy 1440 i 390 px.

## 3. Odstępy i rytm (D31, D33)

- **Między treścią kolejnych sekcji zawsze 72 px na desktopie i 48 px na telefonie** (`pt-12 lg:pt-[4.5rem]` na górze sekcji, bez dolnego paddingu). Tak samo od zdjęcia do tekstu pod nim (hero → wstęp, zdjęcie finału → tytuł) i od ostatniej treści do krawędzi stopki.
- **Wewnątrz sekcji odstępy są mniejsze** (tytuł → opis 16 px, opis → treść 40–56 px), żeby sekcja czytała się jako całość.
- **Sprawdzenie:** pomiar w przeglądarce przy 1440 i 390 px daje równe liczby między sekcjami.

## 4. Tła i podziały

- **Jedno jasne tło (`surface`) dla całej treści.** Bez pojedynczych zabarwionych pasów w środku strony: taki pas wygląda przypadkowo i podwaja odstęp (zdjęte pod cennikiem i w karcie kampera).
- **Inne tło (`surface-alt`) ma tylko stopka** (D36): oddziela nawigację od treści i zamyka stronę. Nagłówek zostaje jasny, z linią podziału (D53): jest przyklejony, więc ciemny pas byłby na każdym ekranie.
- **Sekcje dzieli odstęp, nie linie ani tła.** Cienkie linie tylko wewnątrz bloków.
- **Linie w listach i tabelach** (decyzja właściciela 2026-12-18): wiersze list i tabel (fakty, ceny, zasady najmu, kontakt, spis treści, FAQ, parametry) dzieli `line-strong`; wiersz to klasa `list-row` (linia u góry, odstęp `space-row`), a lista kończy się `border-b border-line-strong`. Jaśniejsza `line` tylko w kartach (obrys, podziały w kaflu kampera) i w menu. Ciasne listy kwot i spisu mają mniejszy odstęp (`py-2`), ceny sezonów większy (`py-4 lg:py-6`).
- **Karta** (`rounded-lg border border-line bg-surface-raised`) tylko dla elementów do działania: karta zapytania, kolumna ceny i zapytania, rzut kampera.

## 5. Układ i treść sekcji

- **Tytuły nie leżą na zdjęciach,** z wyjątkiem hero strony głównej (tytuł na niebie, kontrast zmierzony). Tekst stoi pod zdjęciem albo obok niego.
- **Opis pod tytułem sekcji idzie na pełną szerokość treści** (bez wąskiej kolumny). Tak samo treść podstron: Księga Pokładowa, odpowiedzi FAQ, kroki „Jak to działa”, teksty cennika i tabela parametrów na karcie kampera (decyzja właściciela, 2026-12-17), inaczej niż w prototypie.
- **Wyrównanie:** do lewej. Wyśrodkowane są tylko wstęp pod hero i tytuł finału (na środku pola obok karty zapytania). Wyjątek: strona 404 (s15) ma wyśrodkowany tekst i link, a pod nimi rysunek kampera na dole okna (decyzja właściciela, 2026-12-16, #7).
- **Hero na telefonie** (D73): wysoki kadr (ok. 3/4 ekranu) z tytułem na niebie, jak w K2.
- **Nagłówek poniżej 360 px** (D73): napis „Era Campera” ukryty wizualnie, zostaje znak logo, przycisk zapytania i menu.
- **Zdjęcia:** na całą szerokość okna albo pół na pół z tekstem (szachownica). Kadr ma pokazywać całą scenę: bez obciętych nóg i dachów. Na telefonie zdjęcie nad tekstem.
- **Strona główna jest krótka** (D27). Kolejność: hero → wstęp z kartą zapytania → nasze kampery → cennik → cztery kroki → pierwszy raz kamperem → finał (zdjęcie, tytuł, karta zapytania) → Instagram (tylko z adresem profilu i tytułem z panelu, s01-9) → stopka. Szczegóły (zasady najmu, dopasowanie kampera) są na podstronach.
- **Karta kampera** (D46, kolejność D80): zdjęcie → okruszki, H1, podtytuł (typ · liczba aut), skrót „od X zł za dobę” + przycisk „Zapytaj o ten kamper” → galeria → najważniejsze w skrócie → „Cena i termin” (komputer: cena | formularz z pionową kreską, w kolorze tła strony; telefon: dwie ramki; D59–D61) → wnętrze z rzutem → wyposażenie → parametry techniczne → warunki najmu w skrócie → przycisk „Zapytaj o ten kamper” (wraca do formularza) → stopka. Treść na pełną szerokość, jeden blok pod drugim, bez przyklejonej kolumny bocznej. To karta techniczna jednego auta (D47): inny model tylko jako link przy „Dla kogo”, bez osobnej sekcji.
- **Standard karty kampera (D52, obowiązujący):** pełny opis sekcji, pól i sposobu pisania jest w `standard-karty-kampera.md`. Każdą nową kartę robimy według niego.
- **Fakty na rzut oka, nie w akapicie** (D38): liczby i cechy podajemy jako listę „etykieta + wartość” (`key-facts`), bez powtarzania tych samych danych w kilku miejscach strony. Na karcie kampera nie ma akapitów (D40): układ wnętrza to lista „gdzie → co” w kolejności rzutu (obok rzutu), wyposażenie to lista z ptaszkami: „W cenie, bez dopłat” w dwóch grupach W środku / Na zewnątrz (D43; trzy grupy były nienaturalne), potem ubezpieczenie i „Na życzenie, za dopłatą”. Grup jak najmniej, tylko oczywiste; powiązane rzeczy łączymy w jedną pozycję. Każdą listę porządkujemy tak, jak klient z niej korzysta.
- **Każda sekcja karty odpowiada na inne pytanie, bez powtórzeń** (D42): skrót (co to za auto) → układ (jak się śpi i mieszka) → wyposażenie (co dostaję) → parametry techniczne (tylko o modelu auta) → warunki najmu w skrócie (czy mogę wynająć) → cena i zapytanie z boku. Te same dane nie pojawiają się w dwóch sekcjach (np. kaucja tylko przy cenie). Pary etykiet mówią wprost: „W cenie, bez dopłat” / „Na życzenie, za dopłatą”. W wartościach pogrubiamy najważniejsze słowa (np. „jedno duże łóżko dla 3 osób”).
- **„Dla kogo” jako sytuacje, nie jedna grupa** (D39): kilka krótkich sytuacji po kropce (np. „rodzina z dziećmi · dwie pary · para, która lubi przestrzeń”), żeby nikt nie poczuł się wykluczony; to łagodny lejek, który pomaga wybrać kampera.

- **Elementy obok siebie mają wspólną górną krawędź** (D47, D57): ilustracja obok listy ma wysokość listy (np. rzut wnętrza poziomo). Kolumn nie przyklejamy przy przewijaniu (nieintuicyjne, D57). Cena i formularz: na komputerze pas na całą szerokość okna w kolorze tła strony (D61), bez linii u góry i u dołu (D60), z kolumnami w szerokości treści i pionową kreską odsuniętą 20 px od krawędzi pasa, na telefonie dwie osobne ramki (D59). Pas ma kolor tła strony, więc „jedno tło” obowiązuje bez wyjątku (D61).

- **Rzut wnętrza zawsze da się powiększyć** (D77), na komputerze i na telefonie: rzut jest przyciskiem z „Powiększ”, podgląd z „+”/„−” i przesuwaniem; na telefonie na cały ekran.

- **Porównanie modeli jak w sklepie** (D79): „Dodaj do porównania” na liście i na karcie kampera, pasek „Porównaj (n)” na dole listy, strona porównania z danych modeli. Nic nie wpisujemy na sztywno: wiersze i kolumny biorą się z pól karty kampera w CMS.

- **Teksty linków z danych, nie z dawnej strony** (D78): typ z jednym modelem prowadzi linkiem „Zobacz <model>” prosto na kartę.

- **Na telefonie listy, które rosną, przewijamy w bok** (D48): flota (i podobne zestawy kart) jako pasek kart z brzegiem następnej, licznikiem „X z N” i strzałkami; strona nie wydłuża się z każdym nowym kamperem. Na komputerze siatka. Dotyczy zestawu kart w sekcji strony z inną treścią. Gdy lista jest całą treścią strony (np. przyszłe opinie), pozycje idą jedna pod drugą, także na telefonie (decyzja właściciela 2026-12-18).

- **Strona bez treści** (decyzja właściciela 2026-12-18): nagłówek i wstęp zostają, a w miejscu treści stoi jedno zdanie (`<p class="mt-(--space-content)">`), na końcu `<x-inquiry-cta>`. Strona i link w menu zostają. Tak robią cennik, lista kamperów, FAQ i Księga. Wstęp piszemy tak, żeby był prawdziwy także bez treści: nie mówi o filtrze ani o liczbie pozycji (jak w cenniku).

- **Parametr w adresie z nieznaną wartością** (np. `?typ=`, `?modele=`) nie daje błędu: strona pokazuje widok domyślny. 404 jest tylko dla nieznanego adresu (s02-6).

- **Lista na podstronie:** pozycja z własnym tytułem ma nagłówek o poziom niżej niż miejsce, w którym stoi (pod H1: H2, w `<x-page-section>`: H3), w `text-body font-semibold`. Treść bez własnego tytułu stoi pod H1 w jego sekcji (jak sezony w cenniku); `<x-page-section>` tylko dla części z tytułem H2. Pozycja bez własnego tytułu (np. opinia, podpis zamiast tytułu) nie dostaje nagłówka: lista to `<ul>`/`<li>`, a czytnik ogłasza liczbę pozycji.

- **Koniec podstrony:** `<x-inquiry-cta>` („Sprawdź wolny termin”), obok najwyżej jedno przejście, które odpowiada na następne pytanie klienta po tej stronie: FAQ „Zadaj pytanie”, O nas „kampery”, Jak to działa „Wolisz zadzwonić?”.

- **Zdjęcie i nazwa w karcie prowadzą tam, gdzie „Zobacz…”** (D49): klient klika w zdjęcie odruchowo. Po najechaniu lekkie przybliżenie zdjęcia i podkreślenie nazwy.

- **Opis kampera jako szablon** (D50, D51): układ wnętrza to strefy od przodu do tyłu (część dzienna → nad nią → kuchnia → łazienka → tył). „Wyposażenie” to tylko to, co doposażamy (klimatyzacja, ogrzewanie, garnki, markiza…). Cechy auta (okna, prąd, schowki) idą do parametrów technicznych. Oczywistości (światło) pomijamy. Bez obietnic, których nie da się sprawdzić w każdym aucie (np. 230 V tylko „na kempingu”, jeśli nie ma przetwornicy).

## 6. Przyciski i wyróżnienia (D35)

- **Rdzawy pełny** (`btn`) = wyślij zapytanie („Sprawdź wolny termin”, „Wyślij zapytanie”, „Zapytaj o ten kamper”). To jedyne wezwanie do działania w tym kolorze.
- **Ciemny pełny** (`btn btn-dark btn-lg` + strzałka) = zobacz szczegóły („Zobacz cennik i warunki”, „Zobacz Baron 65”).
- **Link w pozycji listy** (np. kamper przy pozycji): `tlink` ze strzałką w osobnym wierszu na końcu pozycji, tekst z danych „Zobacz <nazwa>” (D78), nie w wierszu metadanych. Gdy wszystkie pozycje albo wybrany filtr prowadzą w to samo miejsce, link znika z pozycji, a pod listą stoi jeden „Zobacz <nazwa>” ze strzałką.
- **Spokojny link** (`qlink`) = pomocnicze przejścia bez strzałki: okruszki, stopka, spis grup FAQ i rozdziałów, „Wyczyść”, „Usuń z porównania”. Podkreślenie w `line-strong`, po najechaniu rdzawe. Nie do przejść na inną stronę w treści (to `tlink`). **Zmiana widoku tej samej strony to zawsze `qlink`:** filtr listy, „Pokaż wszystkie”, „Dodaj do porównania” w tabeli, każdy link na ten sam adres z innym parametrem. Wybrana opcja filtra to tekst bez linku z `aria-current` (wygląd do ustalenia w S12).
- **Link z podkreśleniem** (`tlink`) = drugorzędne przejścia. **Jeden wygląd (D64):** każdy link prowadzący na inną stronę („Zobacz kampera”, „Zobacz cennik i warunki”, „Zobacz Baron 65”, „Poznaj Księgę Pokładową”) ma rozmiar tekstu treści (20/18 px), pogrubienie, podkreślenie i strzałkę →. Ten sam link w dwóch miejscach wygląda identycznie. Wyjątki: stopka (mały tekst stopki, też ze strzałką), kotwica w tekście („Najpierw zobacz kampery”) i link w polu formularza („zmień”) bez strzałki. Link na ten sam adres z innym parametrem to `qlink`, nie `tlink`.
- **Obrysowany przycisk** (`btn-outline`) nie służy do ważnych akcji (był za słaby).
- **Na telefonie** ważne przyciski zajmują całą szerokość. Pola dat (odbiór, zwrot) poniżej 384 px stoją jedno pod drugim (D75).

- **Ceny zawsze z kontekstem** (D45): przy sezonie podajemy miesiące; gdy klient poda daty, pokazujemy, który sezon go dotyczy. Klient nie powinien sam zgadywać, ile zapłaci.

- **Nazwy linków mówią, dokąd prowadzą** (D46): do podstrony cennika zawsze „Zobacz cennik i warunki”, nie „Cały cennik”.

## 7. Zapytanie (formularz)

- **Ramka „Sprawdź wolny termin”:** pod wstępem (na pełną szerokość) i w finale. Krok 1: odbiór, zwrot, termin elastyczny, osoby, „Dalej”. Krok 2 w tej samej ramce: imię, telefon albo e-mail, zgoda, „Wyślij” (właścicielka 2026-12-25).
- **Ta sama skala co reszta:** tytuł karty i opis w `text-body` (tytuł pogrubiony), etykiety i notka w `text-small`.
- **Błędy w trakcie wypełniania (D81):** pole sprawdzamy po wyjściu z niego (datę od razu po wyborze), nie w trakcie pisania; błąd pod polem znika, gdy wartość jest poprawna. Przy wysłaniu sprawdzamy wszystko i pokazujemy podsumowanie z linkami do pól. Telefon: 9 cyfr albo numer zagraniczny z kierunkowym. Te same reguły sprawdza serwer.
- **Uczciwie i bez lęku:** w ramce „Nic nie płacisz i do niczego się nie zobowiązujesz.”, w pełnym formularzu „To zapytanie, a nie rezerwacja.”, w obu czas odpowiedzi.

## 8. Stopka

- Kolejność: logo i „Era Campera” → hasło **„Ty wybierasz kierunek. / My przygotowujemy resztę.”** (`text-body`, pogrubione) → lokalizacja „Wynajem kamperów / Kamieniec Wrocławski, tuż pod Wrocławiem” (drobny, przygaszony) → kolumny linków → dane firmy.

## 9. Kolory

- **K2: krem i rdza z logo**, potwierdzone przez graficzkę 14.12 (D67). K3 odpadł.
- **Tokeny:** `docs/design/tokens.css`, opis, pochodzenie i kontrast w `tokeny.md` (D68–D70). W nowych ekranach używamy tylko tokenów znaczeniowych (`surface`, `ink`, `action`…), bez kolorów i rozmiarów wpisanych ręcznie.
- Kolory stanu (D69): `danger`, `success`, `warning`; informacja na `surface-alt`. Stan zawsze z ikoną i tekstem, nie samym kolorem.
- Komunikaty (D73): błąd i brak sieci w ramce z ikoną i kolorową lewą krawędzią 4 px (tekst ciemny), podpowiedzi na kremowym polu z ikoną „i”, „Co dalej” jako oś kroków z zieloną ikoną sukcesu.
- Kontrast liczony: tekst 4,5:1, duży tekst i elementy UI 3:1.

## 10. Daty

- Pełna data: `translatedFormat('j F Y')` → „1 lipca 2026”.
- Miesiąc z rokiem: `translatedFormat('F Y')` → „lipiec 2026” (mianownik, mała litera; wielka tylko na początku zdania).
- Pola dat w formularzu zostają natywne (`type="date"`). Kwoty tylko przez `<x-price>`, telefon przez `<x-phone-link>`.

## 11. Jak sprawdzamy wygląd

- **Najpierw mierzymy, potem zmieniamy.** Liczby (px, kontrast, rozmiary) podajemy z pomiaru w Chromium, nie na oko. Każda wersja: render 1440/390, brak przewijania w poziomie, brak błędów JS, test formularza.
- **Niczego nie dorysowujemy na zdjęciach i nie wymyślamy treści.**
