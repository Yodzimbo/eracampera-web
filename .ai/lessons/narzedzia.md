# Narzędzia i budowanie

Wnioski o Composerze, Tailwindzie, krojach pisma, `package.json` i skryptach wdrożenia. Przeniesione z `.ai/lessons.md` przy rotacji 2026-12-23 (#132); najnowsze na górze.

- 2026-12-23: `rsync -a "$(mktemp -d)/" host:katalog/` ustawia katalogowi docelowemu prawa `700` z `mktemp -d` (przegląd PR 118). Katalog, z którego rsync wysyła zawartość (z ukośnikiem na końcu), dostaje `chmod 755` przed synchronizacją, a wykluczenia sprawdza test z prawdziwym rsync, nie atrapa.
- 2026-12-18: `laravel-vite-plugin/fonts` (3.2.1) z dostawcą zdalnym pisze osobne `@font-face` dla woff2 i woff, więc przeglądarka pobierała krój dwa razy, i wstępnie pobierał każdą grubość. Krój jest w `resources/css/fonts.css`; nie wracaj do wtyczki bez sprawdzenia, ile plików kroju pobiera strona.
- 2026-12-16: Composer zamienia `@php` na ścieżkę do PHP tylko na początku wiersza skryptu. Po `||` pisz zwykłe `php`, inaczej polecenie się nie uruchomi.
- 2026-12-16: Tailwind 4 czyta klasy ze wszystkich plików repozytorium, więc po instalacji skilli CSS strony urósł o 3 kB (`.agents/`, `.claude/`). Katalogi spoza aplikacji (makiety, dokumentacja, skille) i pliki `*.md` z głównego katalogu wyklucza `@source not` w `resources/css/app.css`; nowe dopisz tam. Porównując rozmiar CSS, najpierw uruchom `php artisan view:clear`, bo widoki z pamięci podręcznej też się liczą.
- 2026-12-16: `package.json` ma `"type": "module"`. Skrypty CommonJS (`require`) potrzebują własnego `package.json` z `"type": "commonjs"`, jak w `prototypes/makiety/testy/`.
