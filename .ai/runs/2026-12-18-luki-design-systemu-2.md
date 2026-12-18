# Luki design systemu z drugiego testu agentem (krok 06.12 pkt 4)

- **Cele:** zamknąć luki drugiego testu 06.12 potrzebne do bramki 06 (zasady § 1, § 5, § 6), resztę odłożyć do S12 w katalogu; widoki zgodne z nową zasadą linku zmieniającego widok.
- **Specyfikacja:** brak (design system i dwie klasy w widokach). Wynik testu jest w karcie projektu, poza repozytorium.

Status: done

## Wpisy

2026-12-18. Decyzje właściciela (okno pytań): zmiana widoku tej samej strony (filtr, „Pokaż wszystkie”, ten sam adres z innym parametrem) zawsze `qlink`, `tlink` bez strzałki tylko kotwica w tekście i „zmień”; wstęp prawdziwy także bez treści; pozycja listy bez tytułu bez nagłówka; powtórzony link w pozycjach zastępuje jeden pod listą; wstęp i opis SEO pisze agent do zatwierdzenia w PR.
Widoki: „Dodaj <model>” w tabeli porównania i „Zobacz <typy> (n)” w `<x-camper-type>` przechodzą z `tlink` na `qlink` (widoczna zmiana do odbioru). `<x-info-box>` opisany jako kafel w siatce (wyjątek od `list-row`), bez zmiany wyglądu.
Pułapka: test uznał `?typ=` za niedziałający filtr; to przewijanie z `camper-type.js` (s06-3), zgłoszenia nie ma.

2026-12-18. Właściciel odebrał zmiany (`qa-approved`) bez podglądu obu linków (lokalnie się nie pokazują) i zgodził się na scalenie PR 56. Uznał punkt bramki 06 o teście agentem za spełniony. Dziennik zamknięty.
