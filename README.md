# EraCampera: strona wypożyczalni kamperów

Strona wypożyczalni kamperów EraCampera z Kamieńca Wrocławskiego: kampery, cennik, warunki najmu i formularz zapytania. Ma działać szybko na telefonie, dać się zainstalować jako aplikacja (PWA) i mieć własny CMS.

## Stan

Początek prac: szkielet Laravela oraz zatwierdzone (16.12.2026) makiety i kryteria ekranów.

- Brief: [`.ai/specs/product-brief.md`](.ai/specs/product-brief.md)
- Wygląd, mapy i kryteria: [`docs/design/`](docs/design/README.md)
- Klikalny prototyp: [`prototypes/makiety/`](prototypes/makiety/README.md)

## Zakres

- Strony z treścią zarządzaną w CMS: strona główna, kampery, porównanie, cennik, FAQ, poradnik dla najemców, dokumenty.
- Formularz zapytania o termin. Zapytania trafiają do osobnej aplikacji, która prowadzi flotę i rezerwacje.
- Poza zakresem: kalendarz dostępności i rezerwacja online.

## Technologie

- Laravel 13, PHP 8.3 lub nowszy
- Blade i Tailwind CSS 4, budowanie przez Vite
- Planowane: Filament (CMS) i Livewire
- Lokalnie baza SQLite

Projekt powstaje od zera jako nowy serwis; zastąpi dotychczasową stronę na WordPressie.

## Uruchomienie

Potrzebne: PHP z rozszerzeniami mbstring, xml, curl, intl, zip, sqlite3 i gd, Composer, Node.js 22.

```sh
git clone https://github.com/Yodzimbo/eracampera-web.git
cd eracampera-web
composer setup
composer dev
```

Strona działa pod adresem <http://localhost:8000>.

## Testy

```sh
composer test
./vendor/bin/pint --test
```

## Prawa

Kod, treści i zdjęcia należą do ich właścicieli. Repozytorium jest publiczne, ale nie ma licencji open source.
