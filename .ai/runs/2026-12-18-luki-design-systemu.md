# Luki design systemu z testu agentem (krok 06.12)

- **Cele:** każdą z 22 luk z testu 06.12 zamienić w zasadę, klasę, komponent albo świadome odłożenie; spójne widoki z nowymi zasadami.
- **Specyfikacja:** brak (design system i drobne zmiany widoków). Wynik testu jest w karcie projektu, poza repozytorium.

Status: done

## Wpisy

2026-12-18. Decyzje właściciela: linie list i tabel `line-strong` (`line` tylko w kartach i menu), D48 nie dotyczy strony-listy, strona bez treści ma komunikat w miejscu treści, brakujące teksty pisze agent i wypisuje w PR, elementy opinii odłożone do S12.
Nowe: klasy `qlink` (spokojny link z 6 miejsc) i `list-row` z tokenem `space-row` (12/20 px), token `link-quiet-underline-offset`, komponent `<x-inquiry-cta>` (6 stron). FAQ i Księga pokazują wstęp także bez treści. Zasady: lista na podstronie, koniec podstrony, link w pozycji listy, link w obrębie strony, parametr z nieznaną wartością, daty, lista „nowa strona” w README.
Pułapka: wiersze `<x-facts>` i kontaktu zmieniły odstęp (12→20 px na komputerze, 16→12/20 px), a `<x-amounts>`, `<x-contents>` i tabela parametrów mają ciemniejsze linie; to widoczne zmiany do odbioru.

2026-12-18. Właściciel odebrał zmiany (`qa-approved`) i zgodził się na scalenie PR 55. Dziennik zamknięty; zostaje drugi test agentem (06.12 pkt 4) w nowej sesji.
