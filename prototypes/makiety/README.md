# Klikalny prototyp strony

Zatwierdzony 16.12.2026 wzór wyglądu i zachowania strony: 18 ekranów, telefon i komputer. To wzór, nie kod produkcyjny: komponenty Blade powstają od nowa na podstawie znaczników `component: …` i `LUKA DS-xx` w `index.html`.

## Jak otworzyć

Otwórz `index.html` w przeglądarce. Potrzebny jest internet (Tailwind i krój pisma ładują się z sieci).

- Przycisk „Symulacja” u góry otwiera panel: skróty do wszystkich stanów, notatki do ekranów, wynik wysyłki, brak sieci.
- Link do stanu: `index.html#s03-4` (kropka z numeru stanu zamieniona na myślnik).
- `index.html#test` włącza widok bez oznaczeń roboczych, `#test-koniec` go wyłącza.

## Co jest udawane

- Formularz nic nie wysyła. Wynik wysyłki, sieć i „dzisiejsza” data (3.02.2027) są ustawiane w panelu.
- Nie ma service workera, adresów z parametrami ani statusu 404: to robi serwer.
- Dane klientów, telefon i adres są zmyślone. Ceny, terminy sezonów i minimum dób są przykładowe.

## Czym różni się od wersji oglądanej przez właścicieli

- Zamiast zdjęć i rzutów są puste kadry w tych samych proporcjach. Tekst alternatywny opisuje zdjęcie, które ma tam trafić.
- Dokument prawny ma tylko tytuły paragrafów. Treść dodamy po zatwierdzeniu przez prawnika.

## Testy

Skrypty w `testy/` sprawdzają prototyp w Chromium: drogę do wysłania zapytania, wszystkie stany, klawiaturę, kontrast, brak przewijania w bok. Potrzebny jest pakiet `playwright-core` i Chromium:

```sh
NODE_PATH=<katalog z playwright-core> CHROMIUM=<ścieżka do chrome> node testy/test.js
```

Części testów `test2.js` i `test3.js` wybiera się numerami, np. `node testy/test3.js 247`. Nie sprawdzano prawdziwego iPhone'a ani czytnika ekranu.

Ekrany i stany opisuje `docs/design/mapa-ekranow.md`, a kryteria `docs/design/kryteria-ekranow.md`.
