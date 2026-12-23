<div align="center">

<img src="public/images/logo-badge.png" alt="Logo EraCampera" width="120">

# EraCampera

**Strona wypożyczalni kamperów z Kamieńca Wrocławskiego**

Kampery, cennik, warunki najmu i zapytanie o termin. Szybka na telefonie, najważniejsze strony działają bez sieci, a treści zmienia obsługa w panelu.

</div>

## ✨ Co potrafi

- 🏠 **Strony z treścią z panelu:** strona główna z szybkim zapytaniem i sekcją Instagram, „Jak to działa”, „O nas”, „Kontakt”.
- 🚐 **Kampery:** lista z dopasowaniem do potrzeb i powiększanym rzutem, karta kampera ze zdjęciami, układem wnętrza, wyposażeniem i ceną.
- ⚖️ **Porównanie kamperów** obok siebie, z wyborem na liście i na karcie kampera.
- 💰 **Cennik i warunki najmu:** sezony, co jest w cenie, dodatki, kaucja, przykład kosztu, zadatek i opłaty dodatkowe.
- ✉️ **Zapytanie o termin** na osobnej stronie, na karcie kampera i na stronie głównej. Trafia do Vanyard, aplikacji, która prowadzi flotę i rezerwacje, z ponawianiem po błędzie po stronie Vanyard. Klient dostaje mail z potwierdzeniem.
- ❓ **FAQ** z pytaniami edytowanymi w panelu.
- 📖 **Księga Pokładowa** dla najemców. Razem z kontaktem i odwiedzonymi stronami działa bez sieci, a stronę można dodać jako ikonę na telefonie.
- 🔐 **Panel treści (Filament)** z logowaniem kodem z aplikacji i kodami odzyskiwania.
- 📄 **Dokumenty prawne:** regulamin, polityki, ogólne warunki najmu i PDF wzoru umowy. Klient widzi dokument dopiero po zatwierdzeniu w panelu.
- 🧹 **Dane osobowe z zapytań** znikają po 90 dniach.
- ✅ **`php artisan site:check`** przed publikacją sprawdza ustawienia serwera.

Poza zakresem są kalendarz dostępności i rezerwacja online. Serwis zastąpi dotychczasową stronę na WordPressie.

## 📸 Zrzuty

Dane przykładowe z seederów i zdjęcia zastępcze.

<table>
  <tr>
    <td colspan="2"><img src="docs/zrzuty/strona-glowna.webp" alt="Strona główna na komputerze: nagłówek, zdjęcie główne i szybkie zapytanie o termin"></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/zrzuty/karta-kampera-telefon.webp" alt="Karta kampera na telefonie: nazwa, cena od 400 zł za dobę, przycisk zapytania i parametry"></td>
    <td width="50%"><img src="docs/zrzuty/zapytanie-telefon.webp" alt="Formularz zapytania o wolny termin na telefonie"></td>
  </tr>
  <tr>
    <td colspan="2"><img src="docs/zrzuty/cennik.webp" alt="Cennik na komputerze: ceny trzech sezonów, co jest w cenie i dodatki"></td>
  </tr>
  <tr>
    <td colspan="2"><img src="docs/zrzuty/panel.webp" alt="Panel treści: lista kamperów"></td>
  </tr>
</table>

## 🚀 Uruchomienie

Potrzebne: PHP 8.5 z rozszerzeniami, Composer, Node.js 22 i Docker. Szczegóły w [`docs/uruchomienie.md`](docs/uruchomienie.md).

```sh
git clone https://github.com/Yodzimbo/eracampera-web.git
cd eracampera-web
docker compose up -d --wait   # PostgreSQL, także baza do testów
composer setup
php artisan db:seed           # konto i dane przykładowe
composer dev
```

Strona działa pod <http://localhost:8000>, panel pod <http://localhost:8000/admin>. Konto przykładowe opisuje [`docs/uruchomienie.md`](docs/uruchomienie.md#konto-lokalne).

## 📚 Dokumentacja

- [Uruchomienie, konfiguracja, sprawdzanie i technologie](docs/uruchomienie.md)
- [Brief produktu](.ai/specs/product-brief.md)
- [Wygląd, mapy i kryteria ekranów](docs/design/README.md)
- [Standardy kodu](.ai/specs/engineering-standards.md)
- [Klikalny prototyp](prototypes/makiety/README.md)
- [Publikacja](docs/publikacja.md), [wdrożenie](docs/wdrozenie.md), [wydania](docs/wydania.md)
- [Historia zmian](CHANGELOG.md)

## 🤝 Jak pracujemy

- [`SDLC.md`](SDLC.md): droga zmiany od zgłoszenia do scalenia
- [`CODE_REVIEW.md`](CODE_REVIEW.md): zasady przeglądu kodu
- [`BACKWARD_COMPATIBILITY.md`](BACKWARD_COMPATIBILITY.md): czego nie zmieniamy bez opisanej drogi
- [`AGENTS.md`](AGENTS.md): instrukcje dla agentów
- [Plan budowy strony](https://github.com/Yodzimbo/eracampera-web/issues/31)

## ⚖️ Prawa

Kod, treści i zdjęcia należą do ich właścicieli. Repozytorium jest publiczne, ale nie ma licencji open source.
