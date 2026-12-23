# Testy w przeglądarce

Wnioski o testach Pest z Playwright (`tests/Browser/`) i pomiarze axe. Zasady ogólne są w `tests/AGENTS.md`. Przeniesione z `.ai/lessons.md` przy rotacji 2026-12-23 (#132); najnowsze na górze.

- 2026-12-22: axe w CI czasem liczył kontrast przycisku formularza w trakcie przejścia `background-color` (od szarego tła przeglądarki `#efefef` do `--color-action`), stąd 4,22 zamiast 5,2. Przejście startuje, gdy przeglądarka policzy styl przycisku, zanim dojdzie CSS. Pomiar axe zaczynaj od `visitForAudit()` (ograniczony ruch); dziwny kolor w raporcie axe porównaj z mieszanką kolorów stanu przed i po przejściu.
- 2026-12-22: test PDF umowy w panelu czasem czekał 15 s na „Przesłano”, bo `attach()` trafiał w pierwotne `input[type=file]` w chwili, gdy FilePond je usuwał, i plik ginął (#75). Plik w panelu wysyłaj przez `attach(panelFileInput('pole'), …)`; porażkę „po limicie” sprawdź na zrzucie z CI, zanim uznasz ją za powolność.
- 2026-12-17: test „pasek nie zasłania fokusu” ustawiał fokus przez `focus()` i przechodził bez zabezpieczenia. Przejdź elementy klawiszem `Tab`, a rezerwę pod paskiem licz z jego wysokości, bo rośnie z treścią.
- 2026-12-17: test adresu z `#` sam przewijał stronę, więc przeszedłby także przy zepsutym linku. Wtyczka Pest gubi część po `#` w `visit()`, więc używaj `visitAnchor()` i niczego nie przewijaj.
- 2026-12-17: w testach przeglądarki `keys()` za każdym razem ustawia fokus na podanym polu, więc kilka razy `Tab` trzeba wysłać z kolejnych pól. `script()` uruchamia zwróconą funkcję: po podmianie `window.fetch` dopisz `; null`.
- 2026-12-16: w teście przeglądarki wysyłanie pliku wymaga `Storage::fake('tmp-for-tests')`, pliku z rozszerzeniem i pola bez wcześniejszego zdjęcia. Bez tego plik znika bez komunikatu.
- 2026-12-16: w testach przeglądarki `keys('body', …)` i `keys('a', …)` czeka do limitu czasu, bo samą nazwę znacznika Pest traktuje jak tekst. Podaj selektor z `#`, `.` albo `[`, np. `#tresc`.
- 2026-12-16: Playwright 1.66 wyłącza się zaraz po starcie, gdy uruchamia go wtyczka Pest (pestphp/pest#2125). Wersja jest przypięta do 1.65.2; podnieś ją dopiero po poprawce wtyczki.
- 2026-12-16: w testach przeglądarki `press('tekst')` trafia w pierwszy element z tym napisem, także w nagłówek. Przy powtórzonym napisie użyj selektora.
- 2026-12-16: w teście przeglądarki formularz Livewire wypełniaj po wejściu pod adres (`navigate`), nie zaraz po kliknięciu linku. Inaczej wartość wpisze się, zanim formularz zacznie działać, i zapis pójdzie ze starą.
