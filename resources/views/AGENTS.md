# Widoki strony

Dotyczy `resources/views/`, komponentów Blade (`app/View/`) i tekstów w `lang/pl/`.

## Zanim zmienisz widok

- Przeczytaj `docs/design/zasady-strony.md` (obowiązuje w każdym widoku) i kryteria danego ekranu w `docs/design/kryteria-ekranow.md` (szukaj numeru ekranu, np. `s03`).
- Zanim napiszesz nowy element, sprawdź `docs/design/komponenty.md`: tam jest, do czego służy każdy komponent i kiedy go nie używać.
- Kolory, pisma i odstępy tylko z tokenów (`docs/design/tokens.css`, opis w `docs/design/tokeny.md`). Pilnuje tego `bash .github/scripts/tokens.sh`.
- Wzór wyglądu i zachowania to `prototypes/makiety/`. Nie kopiuj z niego kodu JS.
- Teksty na stronie piszesz według `docs/design/zasady-strony.md` § 1. Treści i liczb od właściciela nie wymyślasz.

## Po zmianie

- Obejrzyj stronę w przeglądarce przy 320, 360, 390 i 1440 px: bez przewijania w bok i bez błędów w konsoli.
- `npm run build`, potem `composer test:browser`. Sprawdza też dostępność każdej strony (axe).
- Ważna ścieżka użytkownika ma test w `tests/Browser/`.
