# Działanie bez sieci i ikona na telefonie

- **Cele:** klient bez zasięgu otwiera Księgę, telefon awaryjny i dojazd (zgłoszenie #29; kryteria s16-1, s16-2, s13-3, s12-3, s04-7, s05-7, s01-7, s02-7, s06-6, s08-3, s09-6, s10-5, s11-3).
- **Specyfikacja:** `.ai/specs/implemented/2026-12-17-dzialanie-bez-sieci.md`

Status: in-progress

## Wpisy

2026-12-17. Całość z testami: `/offline`, `/manifest.webmanifest`, ikony, `/sw.js` i jego rejestracja, wyłącznik `SERVICE_WORKER`.
Lista zapamiętywanych stron jest zamknięta (`OfflinePages`), a test pilnuje, żeby każda nowa trasa była na niej albo w wyjątkach. Lokalnie wyłączone, bo skrypt przejąłby inne projekty pod tym samym adresem.
Ikony powstały ze znaku z makiet (`logo-badge-rdza.png`) na tle `--krem-100`; po ostatecznym logo trzeba je podmienić.
Znalezione przy okazji, do #30: każdy krój pisma pobiera się dwa razy, w woff2 i w woff.
Zostaje przegląd kodu, odbiór i zgoda na scalenie. Próba w trybie samolotowym na prawdziwym Androidzie i iPhonie wymaga adresu z HTTPS, więc czeka na hosting.
