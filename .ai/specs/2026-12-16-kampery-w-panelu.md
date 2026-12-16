# Kampery w panelu

- **Data:** 2026-12-16
- **Zgłoszenie:** #16
- **Prototype:** `prototypes/makiety/` (dane ekranów s02, s06, s07 i s18)

## 📝 TLDR

Lista, karta, porównanie i strona główna potrzebują danych kamperów, a panel ma tylko sezony. Dodajemy model `Camper` i pozycję **Kampery** w panelu: dane karty, zdjęcia z opisami, rzut wnętrza oraz status szkic albo opublikowany. Strony kamperów powstaną w #17 i #18.

## 📝 Zachowanie

| Gdy | To |
|---|---|
| obsługa zapisze szkic | wystarczą marka, model, adres, klucz klasy, typ zabudowy i liczba aut |
| obsługa opublikuje kamper | panel wymaga też danych, bez których kafel i karta nie mają sensu: zdjęcia głównego, miejsc do jazdy i spania, długości, opisu łóżek i „Dla kogo” |
| pozostałe pole jest puste | strona nie pokaże ani wartości, ani etykiety (jak w #15) |
| flota ma dwa jednakowe auta | to jeden kamper z liczbą aut 2 |
| klucz klasy albo adres się powtarza | panel odrzuca zapis z komunikatem po polsku |
| obsługa doda zdjęcie | musi je opisać; serwer zmniejsza je do 2000 px, zamienia na WebP i usuwa dane z aparatu, w tym miejsce zrobienia |
| zdjęcie zostanie podmienione albo kamper usunięty | plik znika z dysku |
| konto bez uprawnień obsługi otworzy adres w panelu | dostaje odmowę (403) |

## 📝 Architektura

- **Jedna tabela `campers`.** Listy (wyposażenie, „dla kogo”, galeria) są w kolumnach `jsonb`, jak w warunkach najmu: zawsze czytamy je w całości i nic się do nich nie odwołuje.
- **Wnętrze to sześć stałych pól**, po jednym na strefę. Kolejność i nazwy stref są wtedy takie same na każdej karcie i w porównaniu, a pustej strefy nie ma.
- **Zdjęcie** to `{path, alt, width, height}`. Rozmiar jest potrzebny, żeby strona nie skakała przy wczytywaniu. Plik przygotowuje akcja `StorePhoto`, na rozszerzeniu GD, które już jest wymagane.
- **Pliki** leżą na dysku `public`, w katalogu `campers`. `composer setup` tworzy do niego link (`storage:link`).
- **Panel** przyjmuje tylko nowe pliki i te, które już należą do tego kampera. Inaczej podmieniona ścieżka pozwoliłaby usunąć cudzy plik.

Odrzucone: pakiety `spatie/laravel-medialibrary` i `intervention/image` (nowa zależność dla jednej operacji), osobna tabela zdjęć (nic poza kamperem do nich nie sięga), SVG jako dozwolony typ (może zawierać skrypt).

### Vanyard

Docelowo kampery mają przychodzić z Vanyard (D99), a zakres nie jest jeszcze ustalony. Ta tabela tego nie blokuje: kamper ma stały klucz klasy, a dane techniczne są w osobnych kolumnach, więc import może je później uzupełniać bez ruszania opisów i zdjęć.

## 📝 Dane: `campers`

„P” to pole wymagane do publikacji, „tak” wymagane zawsze.

| Pole w panelu | Kolumna | Wym. | Sprawdzanie |
|---|---|---|---|
| Marka, model | `brand`, `model_name` | tak | do 60 znaków |
| Adres strony | `slug` | tak | małe litery, cyfry i myślniki, bez powtórzeń; `porownaj` zajęte przez porównanie (s18) |
| Klucz klasy w Vanyard | `class_key` | tak | jw., bez powtórzeń (D84) |
| Typ zabudowy | `body_type` (enum `BodyType`) | tak | półintegra, alkowa |
| Liczba aut | `units_count` | tak | 1–99 |
| Status | `status` (enum `PublicationStatus`) | tak | szkic, opublikowany |
| Zdjęcie główne | `main_photo` | P | JPEG, PNG, WebP do 10 MB i 6000 px; opis wymagany |
| Galeria | `gallery` | nie | jw., najwyżej 12 zdjęć |
| Rzut wnętrza | `floor_plan` | nie | jw. |
| Zdjęcia poglądowe | `photos_are_illustrative` | nie | dopisek przy zdjęciach, dopóki nie są własne |
| Miejsca do jazdy, do spania | `seats`, `sleeps` | P | 1–9 |
| Długość | `length_cm` | P | w metrach na ekranie, w centymetrach w bazie |
| Skrzynia biegów, prawo jazdy | `gearbox` (enum `Gearbox`), `licence_category` (enum `LicenceCategory`) | nie | automatyczna, manualna; B, C1 |
| Rok produkcji | `production_year` | nie | od 2000 do przyszłego roku |
| Dla kogo | `best_for` | P | lista krótkich sytuacji |
| Łóżka w skrócie, atuty | `beds_summary`, `highlights` | P / nie | tekst i lista na kafel kampera |
| Inny model: pytanie i kamper | `alternative_question`, `alternative_id` | nie | oba albo żadne |
| Wnętrze | `living_area`, `above_living_area`, `above_cab`, `kitchen`, `bathroom`, `rear` | nie | tekst z pogrubieniem |
| Wyposażenie w cenie | `equipment_inside`, `equipment_outside` | nie | lista; panel podpowiada pozycje z innych kamperów |
| Parametry | `engine`, `gross_weight_kg`, `heating`, `water_tank_l`, `windows`, `power_supply`, `storage_space`, `specs_note` | nie | długość, zakres liczb |
| Wyszukiwarka | `seo_title`, `seo_description` | nie | do 70 i 160 znaków |
| Kolejność | `position` | — | przeciąganie na liście |

Dane lokalne z seedera to dwa modele z prototypu. Zamiast zdjęć mają zastępcze obrazki z `prototypes/makiety/foto/`, bo prawdziwe nie mają potwierdzonej licencji. Wartości „do potwierdzenia” bez podanej liczby zostają puste. Na serwerze seeder nic nie robi.

## 📝 Edge Cases & Failure Scenarios

- **Plik udaje zdjęcie albo nie da się go odczytać:** panel pokazuje komunikat przy polu, zanim zapisze którykolwiek plik. Uciętego JPEG-a GD nie odróżnia od całego; ubytek widać w podglądzie.
- **Zdjęcie zniknęło z formularza, a opis został** (np. po upuszczeniu nowego pliku na stary): panel nie zapisuje kampera. Żeby usunąć zdjęcie, trzeba usunąć też opis.
- **Dysk nie przyjmuje pliku:** zapis kończy się błędem, a stare zdjęcie zostaje.
- **Zdjęcie z telefonu zapisane bokiem** (obrót tylko w danych aparatu): serwer obraca je przed zapisem.
- **Usunięcie kampera wskazanego jako „inny model”:** odwołanie i pytanie znikają, kamper zostaje.

## 📝 Risks & Impact Review

- **Migracja** tylko dodaje tabelę. `down()` usuwa ją z wpisanymi danymi, a pliki zostają na dysku; przed cofnięciem na serwerze trzeba zrobić kopię bazy i `storage/app/public`.
- **Serwer** musi przyjmować pliki do 10 MB (`upload_max_filesize`, `post_max_size`). Panel zmniejsza zdjęcia już w przeglądarce, więc zwykle wysyła mniej.
- **Opisy wnętrza** to HTML z edytora. Karta (#18) musi je oczyścić w jednym komponencie, zgodnie ze standardami § 2, i zostawić tylko akapity i pogrubienie: edytor przepuszcza wklejone obrazki i nagłówki.
- **„Inny model” może być szkicem.** Karta (#18) pokazuje link tylko do opublikowanego.

## 📝 Resolved assumptions (autonomous defaults)

| Pytanie | Przyjęte | Dlaczego |
|---|---|---|
| Czy rok, skrzynia i parametry blokują publikację? | nie | brakuje ich dla Baron 65, a puste pole nie zostawia śladu; komplet sprawdzamy przed publikacją strony (s07-3, #30) |
| Marka i model w jednym polu? | osobno | linki mówią „Zobacz Baron 573”, a nowa marka ma nie wymagać zmian w kodzie (s02-8) |
| „Opis” i „Układ łóżka” z mapy witryny? | bez akapitu opisu; łóżka jednym zdaniem | standard karty jest nowszy i nie ma akapitów (D40, D52) |
| Wyposażenie: słownik czy tekst (S4.4)? | tekst z podpowiedziami | te same nazwy wystarczą do porównania pozycja po pozycji, a słownik można zrobić później |
| SEO wymagane? | nie | gdy puste, karta ułoży tytuł i opis z danych (#18) |

## 📋 Implementation Plan

### Phase 1: Dane

1. Tabela, model, enumy, polityka, fabryka; test migracji w obie strony.
2. Akcja `StorePhoto` i sprzątanie plików.
3. Dane lokalne dwóch modeli i link do plików w `composer setup`.

### Phase 2: Panel

1. Zasób „Kampery”: lista, formularz, testy zapisu, błędów i odmowy dostępu.
2. Test w przeglądarce i oględziny panelu.
3. Mapa witryny, standardy, zgodność wsteczna, README.
