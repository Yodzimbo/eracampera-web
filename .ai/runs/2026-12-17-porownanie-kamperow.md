# Porównanie kamperów

- **Cele:** klient zaznacza modele na liście albo karcie i widzi je obok siebie (zgłoszenie #28; kryteria s18-1 do s18-5, s02-5, s06-4).
- **Specyfikacja:** osobnej nie ma, zakres opisują kryteria i prototyp.

Status: done

## Wpisy

2026-12-17. Całość z testami: strona `/kampery/porownaj`, „Dodaj do porównania” na liście i karcie, pasek na dole listy.
Bez Livewire: tabelę składa serwer z `?modele=`, a wybór pamięta przeglądarka (`localStorage`). Cudzy link nie zmienia własnego wyboru, dopóki klient czegoś nie doda albo nie usunie.
Pasek jest `sticky` na końcu treści, więc na dole strony stoi nad stopką zamiast ją zasłaniać (w prototypie zasłaniał i strona dostawała odstęp).
Najwyżej 4 modele, jak w `mapa-witryny.md`. Na telefonie trzeci model dodaje się z listy kamperów, jak w prototypie.
Zostaje przegląd kodu, odbiór wyglądu i zgoda na scalenie. Politykę cookies warto uzupełnić o zapamiętany wybór (treść należy do prawnika).

2026-12-17. Po pytaniu właściciela o 3–4 kampery: na telefonie widać dwa całe modele i brzeg następnego, a nazwa modelu stoi przy każdej wartości, bo po przewinięciu nagłówka nie widać. Przy dwóch modelach bez zmian.
Właściciel odebrał wygląd i zgodził się na scalenie po poprawkach z przeglądu. Zostaje przegląd kodu.

2026-12-17. Po przeglądzie (1 major, 6 minor, drobiazgi): rezerwa pod paskiem liczona z jego wysokości i test klawiszem Tab przy czterech modelach, wybór działa także przy zablokowanym zapisie, przywrócenie wyboru od razu, kolejność „Dla kogo” to nie różnica, `headers` w tabeli dla czytnika.
Zostawione świadomie: środkowy przycisk myszy na „Dodaj” nie zapamiętuje wyboru, a po dodaniu z pustego porównania „Wstecz” trzeba nacisnąć dwa razy.
Wygląd odebrany, właściciel zgodził się na scalenie. Zadanie zamknięte.
