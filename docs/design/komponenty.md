# Katalog komponentów EraCampera

Ten plik zastępuje Storybook. Mówi, którego komponentu użyć na nowym ekranie, a kiedy go nie używać. Zasady wyglądu są w `docs/design/zasady-strony.md` (dalej „§”), tokeny w `docs/design/tokeny.md`, kryteria ekranów w `docs/design/kryteria-ekranow.md`. Nowy komponent albo nową klasę dopisujesz tutaj w tym samym PR.

Zanim napiszesz własny znacznik, sprawdź, czy komponent już jest: powtórzony komponent to uwaga w przeglądzie (`.ai/specs/engineering-standards.md` § 4).

## Komponenty Blade

Pliki w `resources/views/components/`. Komponenty z klasą w `app/View/Components/` są oznaczone.

### Układ strony

#### `<x-layout>`
- **Do czego:** szkielet każdej strony: `<head>`, nagłówek, `<main id="tresc">`, stopka, link „przejdź do treści”.
- **Propsy:** `title` (wymagany), `description`, `noindex`.
- **Użycie:** wszystkie strony w `pages/` i `errors/404.blade.php`.
- **Kiedy nie używać:** w mailu (`mail/` ma własny HTML, bo programy pocztowe nie znają tokenów). Nie pomijaj `description` na stronie publicznej: każda strona ma własny tytuł i opis (s00-8). `noindex` tylko tam, gdzie wymaga go mapa: potwierdzenie (s05-8), porównanie, offline, 404, podgląd projektu dokumentu.
- Przykład: `<x-layout :title="__('pricing.title')" :description="__('pricing.description')">`

#### `<x-site-header>` (klasa `SiteHeader`)
- **Do czego:** przyklejony nagłówek z menu, telefonem i przyciskiem „Sprawdź wolny termin” (s17-1 do s17-3, D53).
- **Propsy:** brak; linki bierze z `App\View\Navigation`, telefon z `CompanySettings`.
- **Użycie:** tylko w `<x-layout>`.
- **Kiedy nie używać:** nigdy bezpośrednio na stronie. Nowy link w menu dodajesz w `Navigation`, nie w widoku (`engineering-standards.md` § 5).

#### `<x-site-footer>` (klasa `SiteFooter`)
- **Do czego:** stopka na `surface-alt` z hasłem, kolumnami linków, zatwierdzonymi dokumentami i danymi firmy (§ 8, D36, s17-4, s17-5).
- **Propsy:** brak; dane z `Navigation`, `LegalLinks` i `CompanySettings`.
- **Użycie:** tylko w `<x-layout>`.
- **Kiedy nie używać:** nigdy bezpośrednio. Tło `surface-alt` nie przechodzi na inne sekcje strony (§ 4).

### Nagłówki i sekcje

#### `<x-page-header>`
- **Do czego:** góra podstrony bez zdjęcia: okruszki, H1 w `text-h2`, opcjonalny wstęp ze slotu (DS-03).
- **Propsy:** `id` (id H1), `title`, `breadcrumb` (ostatnia pozycja okruszków), `parents` (etykieta => adres stron pośrednich).
- **Użycie:** `pages/pricing`, `pages/faq`, `pages/campers` i pozostałe podstrony.
- **Kiedy nie używać:** na stronie głównej i na karcie kampera: tam H1 stoi w hero albo pod zdjęciem w `text-display` (§ 2 „Poza skalą”). Drugi raz na tej samej stronie też nie, bo strona ma jeden H1 (s00-8).
- Przykład: `<x-page-header id="cennik-h1" :title="…" :breadcrumb="…">Wstęp</x-page-header>`

#### `<x-breadcrumbs>`
- **Do czego:** okruszki od strony głównej, w `text-small`.
- **Propsy:** `current`, `parents` (etykieta => adres).
- **Użycie:** w `<x-page-header>` i bezpośrednio w `pages/camper`.
- **Kiedy nie używać:** na podstronie z `<x-page-header>`, bo ten już je ma. Na stronie głównej okruszków nie ma.

#### `<x-page-section>`
- **Do czego:** sekcja podstrony z H2 i stałym odstępem 72/48 px nad treścią (§ 3, `space-section`). `anchor` daje adres sekcji, np. `/cennik#dodatki`.
- **Propsy:** `id` (id H2), `title`, `anchor`, `kicker`.
- **Użycie:** `pages/pricing`, `pages/faq`, `pages/handbook`, `pages/legal-document`, `pages/home` (flota, Instagram).
- **Kiedy nie używać:** do sekcji ze zdjęciem obok tekstu: użyj `<x-photo-text>`. Nie dodawaj dolnego paddingu ani tła sekcji, sekcje dzieli odstęp (§ 3, § 4). `kicker` tylko wtedy, gdy niesie treść, nigdy jako powtórzenie tytułu (§ 2).

#### `<x-photo-text>`
- **Do czego:** sekcja zdjęcie i tekst pół na pół (szachownica, § 5, DS-05). Na telefonie zdjęcie nad tekstem. Bez zdjęcia zostaje sam tekst.
- **Propsy:** `id`, `title`, `photo` (zdjęcie z panelu albo `null`), `photoRight`.
- **Użycie:** tylko `pages/about` (dwie sekcje).
- **Kiedy nie używać:** do zdjęcia na całą szerokość: użyj `<x-photo-figure>`. Do sekcji bez zdjęcia z założenia: użyj `<x-page-section>`. Tytułu nie kładź na zdjęciu (§ 5).

#### `<x-optional-text>`
- **Do czego:** opis z panelu pod tytułem, w `ink-muted`. Gdy pole jest puste, nie rysuje nic i nie zostawia odstępu.
- **Propsy:** `text`.
- **Użycie:** tylko `pages/home` (wstęp, cennik, pierwszy raz, finał, Instagram).
- **Kiedy nie używać:** do tekstu z edytora z pogrubieniami i listami: użyj `<x-rich-text>`. Do stałego tekstu z plików `lang/`: zwykły `<p>`.

### Treść i listy

#### `<x-rich-text>`
- **Do czego:** tekst z edytora w panelu, oczyszczony przez `EditorHtml` (albo już oczyszczony przez `ContentVariables::html`).
- **Propsy:** `html`.
- **Użycie:** `pages/faq`, `pages/legal-document`, `pages/about`, `pages/camper`, `livewire/inquiry-form` (zdanie o prywatności).
- **Kiedy nie używać:** do zwykłego tekstu bez znaczników: użyj `<x-optional-text>` albo `<p>`. Nigdy nie wypisuj HTML z panelu przez `{!! !!}` z pominięciem tego komponentu. Na karcie kampera nie ma akapitów opisowych (D40), więc tam tylko jako wartość w liście.

#### `<x-facts>`
- **Do czego:** fakty na rzut oka, „etykieta → wartość” w siatce (D38, w zasadach nazwane `key-facts`).
- **Propsy:** `facts` (etykieta => wartość).
- **Użycie:** tylko `pages/camper` („Najważniejsze w skrócie” i „Warunki najmu w skrócie”).
- **Kiedy nie używać:** do kwot z opisem po lewej: użyj `<x-amounts>`. Do pozycji z dłuższym opisem: użyj `<x-info-box>`. Tych samych danych nie powtarzaj w drugiej sekcji (D42).

#### `<x-amounts>`
- **Do czego:** lista „opis z lewej, kwota z prawej”, wartość może mieć kilka wierszy.
- **Propsy:** `rows` (opis => kwota albo lista kwot).
- **Użycie:** tylko `pages/pricing` (przykład tygodnia, opłaty dodatkowe).
- **Kiedy nie używać:** do cen sezonów: użyj `<x-season-prices>`. Do cech bez kwot: użyj `<x-facts>`. Kwotę formatuj przez `<x-price>` albo `Price::format()`, nie ręcznie.

#### `<x-info-box>`
- **Do czego:** jedna pozycja listy `<dl>`: pogrubiony tytuł i opis ze slotu pod nim.
- **Propsy:** `title`; opis w slocie jako `<dd>`.
- **Użycie:** `pages/pricing` (dodatki, zasady), `pages/about`.
- **Kiedy nie używać:** poza `<dl>` (komponent daje `<dt>`, więc bez `<dl>` znacznik jest błędny). Do krótkiej wartości: użyj `<x-facts>`.
- **Wyjątek od `list-row`:** to kafel w siatce (kolumny z odstępem `gap-y-6`), nie wiersz listy, więc ma tylko linię u góry i `pt-3`, bez odstępu pod spodem i bez linii zamykającej listę (§ 4).

#### `<x-check-list>`
- **Do czego:** lista z ptaszkami: wyposażenie „W cenie, bez dopłat” (D43), co jest w cenie, co spakować, lista kontrolna w Księdze.
- **Propsy:** `items` (lista tekstów).
- **Użycie:** `pages/camper`, `pages/pricing`, `pages/how-it-works`, `pages/handbook`.
- **Kiedy nie używać:** do kroków po kolei: użyj `<x-steps>`. Do ostrzeżeń: użyj klasy `msg msg-warning`. Do spisu linków: użyj `<x-contents>`. Ptaszek nie oznacza sukcesu wysyłki: do tego `<x-status-icon type="success">`.

#### `<x-steps>`
- **Do czego:** ponumerowane kroki na pionowej rdzawej osi („Krok 1”, tytuł, tekst).
- **Propsy:** `steps` (lista z `title` i `text`).
- **Użycie:** `pages/home` (cztery kroki), `pages/how-it-works` (te same cztery kroki, dokładniej), `<x-next-steps>`.
- **Kiedy nie używać:** do kroków po wysłaniu zapytania: użyj `<x-next-steps>`, żeby treść była ta sama na stronie, na potwierdzeniu i w mailu. Do list bez kolejności: użyj `<x-check-list>` albo zwykłej listy.

#### `<x-next-steps>` (klasa `NextSteps`)
- **Do czego:** trzy kroki po wysłaniu zapytania z liczbami z panelu (czas odpowiedzi, zadatek). Te same kroki obok formularza, na potwierdzeniu (s05-1, s04-6) i w mailu (`NextSteps::steps()`).
- **Propsy:** brak.
- **Użycie:** `pages/inquiry`, `pages/inquiry-sent`.
- **Kiedy nie używać:** do innych list kroków: użyj `<x-steps>`. Nie przepisuj tych kroków ręcznie w widoku.

#### `<x-contents>`
- **Do czego:** spis części strony z kotwicami: rozdziały Księgi, paragrafy dokumentu (DS-14, s13-1, s14-1).
- **Propsy:** `id` (id nagłówka spisu), `title`, `items` (lista z `anchor`, `number`, `title`).
- **Użycie:** `pages/handbook`, `pages/legal-document`.
- **Kiedy nie używać:** do linków na inne strony: użyj `tlink` ze strzałką. Do grup FAQ też nie jest użyty (FAQ ma własny spis w widoku).

#### `<x-accordion-item>`
- **Do czego:** pytanie z rozwijaną odpowiedzią na `<details>`; klawiatura i stan dla czytnika działają bez skryptu (s10-2, DS-12).
- **Propsy:** `title` (pytanie, renderowane jako H3).
- **Użycie:** tylko `pages/faq`.
- **Kiedy nie używać:** do treści, którą klient ma zobaczyć bez klikania, np. na karcie kampera, gdzie fakty są na rzut oka (D38). Poza FAQ nie jest użyty (patrz „Do potwierdzenia”).

### Zdjęcia i rzuty

#### `<x-photo>`
- **Do czego:** `<img>` dla zdjęcia z panelu: adres z dysku zdjęć, `alt` i wymiary, żeby strona nie skakała przy wczytywaniu.
- **Propsy:** `photo` (tablica z `path`, `alt`, `width`, `height`); reszta atrybutów idzie do `<img>`.
- **Użycie:** w `<x-photo-figure>`, `<x-photo-text>`, `<x-floor-plan>`, `<x-camper-card>`, `pages/contact`, `pages/camper` (galeria).
- **Kiedy nie używać:** do plików z `public/` (logo idzie przez `asset()`). Do zdjęcia sekcji z podpisem „zdjęcie poglądowe”: użyj `<x-photo-figure>`. Nie pisz własnego `<img>` dla zdjęcia z panelu.

#### `<x-photo-figure>`
- **Do czego:** zdjęcie na całą szerokość swojego miejsca, z podpisem „zdjęcie poglądowe” w rogu (klasa `credit`). Z `hero` wczytuje się od razu, lekko przybliża i zostaje w tyle przy przewijaniu.
- **Propsy:** `photo`, `illustrative` (pokazuje podpis), `image` (klasy kadru), `creditLeft`, `hero`.
- **Użycie:** `pages/home` (hero, kroki, pierwszy raz, finał), `pages/camper` (zdjęcie główne).
- **Kiedy nie używać:** `hero` tylko raz na stronie i tylko na stronie głównej i karcie kampera (standard karty, sekcja 1). Do zdjęcia pół na pół z tekstem: `<x-photo-text>`. Tytułu nie kładź na zdjęciu, poza hero strony głównej (§ 5). Kadr ustaw w `image` tak, żeby nie ucinał nóg i dachów (§ 5).

#### `<x-floor-plan>`
- **Do czego:** rzut wnętrza jako przycisk „Powiększ”, który otwiera podgląd (D77, s02-4, s06-5). `stretch`: na komputerze wysokość sąsiedniej kolumny (D47). `compact`: mały rzut bez podpisu.
- **Propsy:** `camper` (model `Camper` z `floor_plan`), `stretch`, `compact`.
- **Użycie:** `pages/camper` (`stretch`), `<x-camper-type>`, `pages/camper-comparison` (`compact`).
- **Kiedy nie używać:** bez `<x-floor-plan-dialog />` na tej samej stronie, bo przycisk nic nie otworzy. Dla kampera bez rzutu. Rzutu nie pokazuj jako zwykłego `<x-photo>`: rzut zawsze da się powiększyć (D77). `compact` tylko w tabeli porównania.

#### `<x-floor-plan-dialog>`
- **Do czego:** okno podglądu rzutu: na telefonie cały ekran, na komputerze duża ramka, przyciski „+”, „−” i zamknij. Obraz wstawia `resources/js/floor-plan.js`.
- **Propsy:** brak.
- **Użycie:** `pages/camper`, `pages/campers`, `pages/camper-comparison`.
- **Kiedy nie używać:** na stronie bez `<x-floor-plan>`. Więcej niż raz na stronie (id `rzut-h2` musi być jedno).

#### `<x-road-illustration>`
- **Do czego:** ozdobny rysunek kampera odjeżdżającego w dal, w kolorach z tokenów; czytnik ekranu go pomija.
- **Propsy:** brak; atrybuty idą do `<svg>`.
- **Użycie:** tylko `errors/404.blade.php` (decyzja właściciela 2026-12-16, #7).
- **Kiedy nie używać:** na zwykłych stronach treści. Strona nie dostaje ozdobników, „wow” daje zdjęcie i skala (§ 1), a `surface-alt` i `action` w rysunku są dopuszczone tylko na 404 (tokeny.md).

### Kampery i ceny

#### `<x-camper-fleet>`
- **Do czego:** kafle kamperów: na telefonie pasek przewijany w bok z licznikiem „1 z 2” i strzałkami, na komputerze siatka (D48, s01-5). Pod spodem stała notka o flocie.
- **Propsy:** `campers` (kolekcja), `priceFrom` (grosze), `comparable`.
- **Użycie:** `pages/home`, `pages/campers`.
- **Kiedy nie używać:** do jednego kampera na karcie innego modelu: karta nie promuje innych modeli (D47), wystarczy link „Zobacz Baron 65 →”. Do innych zestawów kart, które rosną, użyj tego samego wzoru (pasek w bok), a nie listy pod sobą (§ 5, D48).
- Przykład: `<x-camper-fleet :campers="$campers" :price-from="$priceFrom" />`

#### `<x-camper-card>`
- **Do czego:** kafel kampera. Zdjęcie i nazwa prowadzą na kartę tak jak „Zobacz kampera” (D49); obok link „Sprawdź termin”.
- **Propsy:** `camper`, `priceFrom`, `comparable` („Dodaj do porównania”, tylko na liście, D79).
- **Użycie:** tylko w `<x-camper-fleet>`.
- **Kiedy nie używać:** pojedynczo na stronie: wstawiaj kafle przez `<x-camper-fleet>`, bo on daje przewijanie i licznik. `comparable` nie na stronie głównej.

#### `<x-camper-type>`
- **Do czego:** typ zabudowy w „Dopasuj kampera do swojej podróży”: rzut, liczba osób i link z danych (przy jednym modelu „Zobacz <model>” prosto na kartę, D78, s06-2).
- **Propsy:** `type` (enum typu zabudowy), `campers` (kampery tego typu).
- **Użycie:** tylko `pages/campers`.
- **Kiedy nie używać:** poza listą kamperów. Tekstów linku nie wpisuj na sztywno, biorą się z danych (D78).

#### `<x-compare-toggle>`
- **Do czego:** pole „Dodaj do porównania” (D79, s02-5, s06-4). Wybór pamięta `compare.js`, więc bez skryptu pola nie ma.
- **Propsy:** `camper`.
- **Użycie:** w `<x-camper-card>` (lista) i w `pages/camper`.
- **Kiedy nie używać:** na stronie bez elementu `data-compare` (na liście daje go `<x-compare-tray>`, na karcie osobny blok w widoku), bo skrypt nie ma gdzie pokazać wyboru. Gdy w ofercie jest jeden model, porównania nie pokazujemy.

#### `<x-compare-tray>`
- **Do czego:** pasek „Porównaj (n)” na dole okna (s06-4). Stoi na końcu `<main>` i dzięki `sticky` zatrzymuje się nad stopką.
- **Propsy:** `campers` (wszystkie modele do porównania).
- **Użycie:** tylko `pages/campers`.
- **Kiedy nie używać:** w środku strony albo poza końcem `<main>` (zasłoni treść). Na karcie kampera: tam jest link „Zobacz porównanie (2)” w treści (s02-5). Paska z przyciskiem przyklejonego do dołu telefonu nie robimy do innych celów (kryteria § 6, L22).

#### `<x-season-prices>`
- **Do czego:** ceny sezonów w `text-h2` (waga 300) z terminami i najkrótszym najmem, jeden sezon w wierszu (D45, s09-1).
- **Propsy:** `seasons` (kolekcja `Season`).
- **Użycie:** `pages/home`, `pages/pricing`.
- **Kiedy nie używać:** do opłat dodatkowych i kaucji: użyj `<x-amounts>`. W formularzu na karcie ceny sezonów z oznaczeniem „Twój termin” rysuje widok karty, nie ten komponent. Ceny bez kontekstu (bez terminów) nie pokazujemy (§ 6, D45).

#### `<x-price>` (klasa `Price`, bez pliku Blade)
- **Do czego:** jedyne miejsce, które zamienia grosze na tekst, np. „5000 zł” (`engineering-standards.md` § 1).
- **Propsy:** `grosze` (int).
- **Użycie:** `<x-season-prices>`, `<x-camper-card>`, `pages/camper`, `pages/camper-comparison`; w PHP `Price::format()`.
- **Kiedy nie używać:** nie ma wyjątku po stronie kwot. Nie używaj `number_format` ani ręcznego „zł” w widoku.

#### `<x-schedule>`
- **Do czego:** terminy i to, co się wtedy dzieje: „kiedy” z lewej, pogrubiony skutek i krótki opis z prawej, na telefonie pod spodem.
- **Propsy:** `rows` (lista `when`, `what`, `note`; pusty `note` się nie pokazuje).
- **Użycie:** `pages/pricing` (płatności i rezygnacja).
- **Kiedy nie używać:** do kwot z opisem: użyj `<x-amounts>`.

### Formularz i komunikaty

#### `<x-inquiry-panel>`
- **Do czego:** formularz zapytania (`livewire:inquiry-form`) z komunikatami na wypadek, gdy skrypt nie działa, i z „Wolisz zadzwonić?” pod spodem (s03-16).
- **Propsy:** `phone`, `camper` (na karcie kampera; `null` na `/zapytanie`).
- **Użycie:** `pages/inquiry`, `pages/camper`.
- **Kiedy nie używać:** na stronie głównej: tam jest szybki formularz `livewire:quick-inquiry` (s01-2). Nie wstawiaj `livewire:inquiry-form` bez tego opakowania, bo zginą komunikaty bez skryptu. Na stronie kontaktu formularza nie ma (s12-1).

#### `<x-sending-failure>`
- **Do czego:** komunikat „zapytanie nie dotarło” z numerem telefonu (DS-01, D73, s03-13, s03-14). Klasa `msg`; przy braku sieci `msg-warning` i ikona ostrzeżenia.
- **Propsy:** `reason` (klucz z `inquiry.failure`, np. `network`, `script`, `not_loaded`), `phone`.
- **Użycie:** `<x-inquiry-panel>`, `livewire/inquiry-form`.
- **Kiedy nie używać:** do błędu jednego pola: użyj `<x-field-error>`. Do podpowiedzi: klasa `hint`. Do innych ostrzeżeń na stronie: `msg msg-warning` z `<x-status-icon>` bezpośrednio.

#### `<x-field-error>`
- **Do czego:** błąd pod polem z ikoną (klasa `err`), z id `blad-<pole>` do `aria-describedby` (D81, s03-4).
- **Propsy:** `field` (nazwa pola w walidacji); `id` można nadpisać.
- **Użycie:** `livewire/inquiry-form`, `livewire/quick-inquiry`.
- **Kiedy nie używać:** do podsumowania błędów przy wysłaniu (to osobny blok w formularzu, s03-5). Do błędu wysyłki: `<x-sending-failure>`. Pole z błędem musi mieć też `aria-invalid="true"`, sam komunikat nie wystarcza.

#### `<x-inquiry-cta>`
- **Do czego:** koniec podstrony: rdzawy przycisk „Sprawdź wolny termin” (na telefonie na całą szerokość), obok opcjonalnie jedno przejście ze slotu (zasady § 5 „Koniec podstrony”).
- **Propsy:** brak; slot na jedno drugorzędne przejście (`tlink` albo `<x-call-us>`).
- **Użycie:** `pages/pricing`, `pages/faq`, `pages/how-it-works`, `pages/about`, `pages/contact`, `pages/handbook`.
- **Kiedy nie używać:** na stronie głównej i karcie kampera (tam karta zapytania i „Zapytaj o ten kamper”), na `/zapytanie` i potwierdzeniu. Więcej niż jedno przejście w slocie.
- Przykład: `<x-inquiry-cta><x-call-us :phone="$company->phone" /></x-inquiry-cta>`

#### `<x-call-us>`
- **Do czego:** zdanie „Wolisz zadzwonić?” z klikalnym numerem (`tlink`). Bez numeru w panelu nie rysuje nic.
- **Propsy:** `phone`.
- **Użycie:** `<x-inquiry-panel>`, `pages/inquiry`, `pages/inquiry-sent`, `pages/how-it-works`.
- **Kiedy nie używać:** do samego numeru w tekście albo przycisku: użyj `<x-phone-link>`.

#### `<x-phone-link>`
- **Do czego:** link `tel:` z numerem w poprawnym formacie (`PhoneNumber::href`), opcjonalnie z ikoną słuchawki.
- **Propsy:** `phone`, `icon`; klasy decydują o wyglądzie.
- **Użycie:** `<x-site-header>`, `<x-site-footer>`, `pages/contact`, `pages/handbook` (telefon awaryjny), `pages/offline`, mail potwierdzenia, `ContentVariables`.
- **Kiedy nie używać:** nie składaj `tel:` ręcznie. Jako przycisk tylko `btn btn-dark btn-lg` (kontakt, awaria w Księdze), nigdy rdzawy `btn` (to tylko zapytanie, D35).

#### `<x-status-icon>`
- **Do czego:** ikona stanu w kolorze stanu: `error`, `warning`, `info`, `success` (D69).
- **Propsy:** `type`, `size` (domyślnie 20).
- **Użycie:** `<x-field-error>`, `<x-sending-failure>`, `pages/inquiry-sent`, `pages/handbook`, `pages/offline`.
- **Kiedy nie używać:** bez tekstu obok, bo stan zawsze ma ikonę i tekst (D69, s00-5). Nie jako ozdoba ani zamiast ptaszka w liście (`<x-check-list>`).

### Drobne elementy

#### `<x-arrow>`
- **Do czego:** strzałka → (albo ← z `left`) do linków i przycisków „Zobacz …”.
- **Propsy:** `size` (18), `stroke` (1.5), `left`.
- **Użycie:** wiele stron, np. `pages/home`, `<x-camper-card>`, `<x-compare-tray>`.
- **Kiedy nie używać:** w linku w obrębie strony („Najpierw zobacz kampery”) i w polu formularza („zmień”): tam bez strzałki (§ 6, D64). W rdzawym przycisku zapytania strzałki nie ma.

#### `<x-check>`
- **Do czego:** sam ptaszek do pozycji listy.
- **Propsy:** brak.
- **Użycie:** w `<x-check-list>` i raz w `pages/camper` (zdanie o ubezpieczeniu pod wyposażeniem).
- **Kiedy nie używać:** do całej listy: `<x-check-list>`. Do potwierdzenia sukcesu: `<x-status-icon type="success">`. Nie myl z klasą CSS `check` (pole wyboru).

## Klasy CSS

Klasy z `@layer components` w `resources/css/app.css`. Kolory i rozmiary w nich pochodzą z tokenów. W nowych ekranach nie wpisuj kolorów ani rozmiarów ręcznie (§ 9).

### `wrap`
- **Do czego:** kontener treści: szerokość `content-max` (1240 px) i margines `gutter`.
- **Kiedy nie używać:** do elementu na całą szerokość okna (zdjęcie hero, pas „Cena i termin”, pasek galerii): te stoją poza `wrap`, a w środku mają kolumny w szerokości treści (§ 5, D61). Nie zagnieżdżaj `wrap` w `wrap`.

### `tlink`
- **Do czego:** link drugorzędny i każdy link na inną stronę: pogrubiony, rdzawe podkreślenie, z `<x-arrow />` (§ 6, D64).
- **Kiedy nie używać:** do wysłania zapytania lub przejścia do niego: `btn`. Do głównego „Zobacz …” w sekcji: `btn btn-dark btn-lg`. Do zmiany widoku tej samej strony (filtr, „Pokaż wszystkie”, ten sam adres z innym parametrem): `qlink`. Bez strzałki zostają tylko kotwica w tekście („Najpierw zobacz kampery”) i „zmień” w formularzu. W stopce linki mają mały tekst stopki, nie `tlink`.

### `qlink`
- **Do czego:** spokojny link bez strzałki: podkreślenie `line-strong` (4 px pod tekstem), po najechaniu rdzawe (§ 6). Okruszki, stopka, spis grup FAQ, `<x-contents>`, „Wyczyść”, „Usuń” i „Dodaj” w porównaniu, „Zobacz <typy> (n)” w `<x-camper-type>`. Każda zmiana widoku tej samej strony (filtr, „Pokaż wszystkie”, ten sam adres z innym parametrem) to `qlink` (D134). Sama klasa daje wygląd; link stojący samodzielnie dostaje też `inline-flex min-h-11 items-center` (cel dotyku 44 px).
- **Kiedy nie używać:** do przejścia na inną stronę w treści (`tlink` ze strzałką). Do zapytania (`btn`).

### `list-row`
- **Do czego:** wiersz listy albo `<dl>` z linią `line-strong` u góry i odstępem `space-row` (12/20 px). Lista kończy się `border-b border-line-strong` (§ 4). Używają go `<x-facts>`, zasady najmu w cenniku, wymagania w „Jak to działa”, kontakt, strona offline.
- **Kiedy nie używać:** wewnątrz karty (tam `line`). Do ciasnych list kwot i spisu (`<x-amounts>`, `<x-contents>` mają `py-2`) i do cen sezonów (`<x-season-prices>`, większy odstęp). Do podziału sekcji (sekcje dzieli odstęp).

### `btn`
- **Do czego:** rdzawy pełny przycisk. **Tylko** zapytanie: „Sprawdź wolny termin”, „Wyślij zapytanie”, „Zapytaj o ten kamper” (§ 6, D35, s00-3). Kolor zmienia się płynnie tylko przy najechaniu i fokusie; po wczytaniu strony przycisk od razu ma kolor docelowy, a po zjechaniu kursorem wraca do niego bez przejścia (#110).
- **Kiedy nie używać:** do każdej innej akcji, nawet ważnej: „Zobacz …” to `btn btn-dark`, reszta to `tlink`. Klasa `btn` bez `btn-dark` daje kolor `action`, więc nie używaj jej jako bazy dla innego przycisku bez `btn-dark`.

### `btn-dark`
- **Do czego:** ciemny pełny przycisk „Zobacz …” do szczegółów; strzałka przesuwa się przy najechaniu (§ 6, D35). Zawsze razem z `btn`. Też telefon jako przycisk (kontakt, Księga), „Porównaj (n)”, „Spróbuj ponownie” offline.
- **Kiedy nie używać:** do zapytania (to `btn`). Do drugorzędnych przejść w tekście (to `tlink`).

### `btn-lg`
- **Do czego:** większy przycisk (56 px), para `btn btn-dark btn-lg` dla „Zobacz …” (§ 6, tokeny `btn-lg-min-h`).
- **Kiedy nie używać:** z rdzawym `btn` zapytania (ma 48 px). Na telefonie ważny przycisk i tak dostaje pełną szerokość (`max-sm:w-full`, § 6).

### `btn-sm`
- **Do czego:** mały przycisk (44 px, `text-small`): przycisk zapytania w nagłówku (tokeny `btn-sm-min-h`) i przycisk zapytania w tabeli porównania.
- **Kiedy nie używać:** w treści sekcji poza ciasną tabelą (decyzja 4 niżej). Ważne przyciski na telefonie mają pełną szerokość, a tekst przycisku to `text-body` (§ 2, § 6).

### `field`
- **Do czego:** pole formularza: obrys `line-strong`, tło `surface-raised`, `text-body`, min. 44 px. Błąd przez `aria-invalid="true"` (obrys 2 px `danger`).
- **Kiedy nie używać:** do pola wyboru (to `check`). Nie obrysowuj pól tokenem `line`: za słaby kontrast (tokeny.md). Błędu nie pokazuj samym kolorem: dodaj `<x-field-error>`.

### `check`
- **Do czego:** własny checkbox 24 px; zaznaczony ma tło `ink`. Zgoda w formularzu, „Dodaj do porównania”, „Pokaż tylko różnice”.
- **Kiedy nie używać:** jako ikona ptaszka w liście (to `<x-check>` / `<x-check-list>`). Do pól tekstowych i list wyboru (to `field`).

### `err`
- **Do czego:** komunikat błędu pod polem: `text-small`, pogrubiony, `danger`, z ikoną.
- **Kiedy nie używać:** bezpośrednio w widoku: użyj `<x-field-error>`. Do błędu wysyłki: `msg` przez `<x-sending-failure>`.

### `hint`
- **Do czego:** podpowiedź na polu `surface-alt` z ikoną „i” (D73): minimum dób, za dużo osób, „jak dodać Księgę do ekranu”, „nadal offline”.
- **Kiedy nie używać:** do błędu (`err`, `msg`) ani ostrzeżenia (`msg msg-warning`). Nie jako tło sekcji: `surface-alt` w treści tylko w komunikacie informacyjnym (§ 4).

### `msg`
- **Do czego:** ramka komunikatu z lewą krawędzią 4 px w kolorze `danger`, tekst w `ink`, ikona obok (D73, § 9).
- **Kiedy nie używać:** do błędu jednego pola (`err`). Do informacji (`hint`). Do sukcesu po wysłaniu: na potwierdzeniu jest ikona sukcesu i oś kroków (D73).

### `msg-warning`
- **Do czego:** odmiana `msg` z krawędzią `warning`: brak sieci, ostrzeżenia w Księdze i dokumentach, pasek projektu dokumentu.
- **Kiedy nie używać:** bez `msg`. Do błędu wysyłki, gdy serwer nie przyjął zapytania (tam `msg` z `danger`).

### `step-dot`
- **Do czego:** kropka na osi kroków; pozycja liczona do paddingu `<x-steps>`.
- **Kiedy nie używać:** poza `<x-steps>`. Kroki rób komponentem, nie ręcznie.

### `hero-photo`
- **Do czego:** animacja wejścia zdjęcia głównego (przybliżenie 2,8 s); przy ograniczonym ruchu stoi.
- **Kiedy nie używać:** bezpośrednio: daje ją `<x-photo-figure hero>`. Na innych zdjęciach niż główne.

### `hero-title`
- **Do czego:** wsunięcie tytułu od dołu przy wejściu.
- **Kiedy nie używać:** poza tytułem hero strony głównej i H1 karty kampera (`pages/home`, `pages/camper`). Tytuły sekcji nie mają animacji wejścia.

### `dot-list`
- **Do czego:** lista w jednym ciągu, pozycje dzieli „ · ” (jak sytuacje „Dla kogo”, D39).
- **Użycie:** tylko `pages/home` („Pierwszy raz kamperem?”).
- **Kiedy nie używać:** do listy, którą klient ma przejrzeć pozycja po pozycji (wyposażenie, kroki): użyj `<x-check-list>` albo `<x-steps>`.

### `credit`
- **Do czego:** podpis na rogu zdjęcia, np. „zdjęcie poglądowe”. Wymaga rodzica z `relative`.
- **Kiedy nie używać:** do zwykłego podpisu pod zdjęciem (`text-small text-ink-muted`). Przy zdjęciu w `<x-photo-figure>` i `<x-camper-card>` jest już wbudowany.

### `gallery-track`
- **Do czego:** pasek zdjęć na całą szerokość okna, który zaczyna się na krawędzi treści.
- **Użycie:** tylko galeria w `pages/camper`.
- **Kiedy nie używać:** do kafli kamperów (to `<x-camper-fleet>`, który ma własny pasek). Wewnątrz `wrap`.

### `kicker`
- **Do czego:** nadtytuł w `text-small`, `ink-muted`, który niesie treść (§ 2): „Wynajem kamperów Wrocław” (H1 strony głównej), „Pierwszy raz kamperem?”, „Prosto. Jasno. Po ludzku.”, numer rozdziału Księgi.
- **Kiedy nie używać:** jako ozdobny nadtytuł powtarzający tytuł („Cennik”): zakazane (§ 2). W `<x-page-section>` podaj go przez prop `kicker`.

### Klasy z dokumentów, których nie ma w kodzie

- `tag`: była w makietach; w kodzie jej nie ma (decyzja 5 niżej).
- `btn-outline` (§ 6): klasy nie ma. Zasada zostaje: obrysowany przycisk nie służy do ważnych akcji. Przyciski strzałek i zamknięcia (karuzela, podgląd rzutu) mają obrys z klas Tailwinda w komponencie.

## Odłożone do ekranu opinii (S12)

Decyzja właściciela 2026-12-18 po teście 06.12: powstaną razem z ekranem opinii, gdy w panelu będą co najmniej 2 prawdziwe opinie (s01-8), nie wcześniej.

- ocena 1–5 (wygląd i tekst dla czytnika),
- opinia jako cytat i podpis autora (imię i inicjał),
- filtr listy: wygląd, wybrana pozycja, pusty wynik („brak opinii dla kampera”) i odstęp filtra od listy (DS-07),
- pola opinii w panelu: `mapa-witryny.md` § 4.11 ma kierunek podróży i źródło, test 06.12 zakładał miesiąc wyjazdu i model; ustalić w specyfikacji.

Po drugim teście 06.12 (decyzja właściciela 2026-12-18) dochodzą:

- wygląd wybranej opcji filtra (dziś tylko: tekst bez linku z `aria-current`, § 6) i czy filtr ma widoczną etykietę,
- pusty wynik filtra jako jedno zdanie i jedno przejście `qlink`, bez powtarzania tej samej myśli,
- opinia bez treści (sama ocena): czy ją pokazujemy,
- opinia o kamperze, którego nie ma już na stronie: zostaje bez linku czy znika,
- domyślna kolejność opinii (np. od najnowszego wyjazdu) i od ilu opinii stronicowanie,
- cudzysłów wokół treści opinii,
- czy jest podstrona `/opinie` (mapa witryny zna tylko sekcję S12 na stronie głównej) i czy próg 2 opinii (s01-8) dotyczy też jej.

## Komponenty Livewire

Klasy w `app/Livewire/`, widoki w `resources/views/livewire/`. Pola i reguły zapytania są wspólne w `app/Livewire/Forms/InquiryFields.php`.

### `livewire:inquiry-form` (`InquiryForm`)
- **Do czego:** pełny formularz zapytania: walidacja pól po wyjściu z pola i przy wysłaniu (D81), podpowiedzi (L07, L08), blokada podwójnej wysyłki, zapis i przejście na potwierdzenie (s03, s04).
- **Parametry:** `camper` (model `Camper` na karcie kampera; bez niego klient wybiera model z listy, a `?pomoc=1` daje podpowiedź w wiadomości).
- **Użycie:** tylko przez `<x-inquiry-panel>` (`pages/inquiry`, `pages/camper`).
- **Kiedy nie używać:** bezpośrednio w widoku strony: zawsze przez `<x-inquiry-panel>`. Na stronie głównej: tam `quick-inquiry`. Nie dodawaj pól o dokumenty, dodatki ani cechy auta (s03-3, kryteria § 6). Reguł nie powtarzaj w przeglądarce: są tylko na serwerze.

### `livewire:quick-inquiry` (`QuickInquiry`)
- **Do czego:** ramka „Sprawdź wolny termin” w dwóch krokach: termin, potem kontakt. Dziedziczy po `InquiryForm` reguły, limit i zapis (s01-2 do s01-4, s01-11, s01-12, § 7).
- **Parametry:** `place` (przedrostek id pól, bo karta jest na stronie dwa razy), `row` (pola w jednym rzędzie na szerokim ekranie).
- **Użycie:** tylko `pages/home` (wstęp z `row` i finał).
- **Kiedy nie używać:** na karcie kampera i na `/zapytanie`: tam pełny formularz w `<x-inquiry-panel>`. Dwa razy z tym samym `place`.

## Decyzje właściciela do katalogu (18.12.2026)

1. Komponent wolno użyć na każdej stronie, gdy treść ma jego kształt, także jeśli dziś jest tylko w jednym miejscu: rozwijana odpowiedź `<x-accordion-item>` poza FAQ, lista „opis → kwota” `<x-amounts>` poza cennikiem, opcjonalny opis z panelu przez `<x-optional-text>` na każdej stronie.
2. Nowa sekcja pół na pół (zdjęcie i tekst) powstaje tylko przez `<x-photo-text>`. Ręczny układ „Pierwszy raz kamperem?” na stronie głównej to wyjątek z czasu budowy, nie wzór.
3. Granica `<x-facts>` (krótka wartość) i `<x-info-box>` (tytuł z opisem) obowiązuje tak, jak opisano wyżej.
4. `btn-sm`: przycisk w nagłówku i przycisk w ciasnej tabeli (porównanie kamperów).
5. Klasy `tag` nie ma; gdy będzie potrzebna, powstanie razem z wpisem w tym katalogu.
