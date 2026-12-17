# Działanie bez sieci i ikona na telefonie

- **Data:** 2026-12-17
- **Zgłoszenie:** #29
- **Kryteria:** s16-1, s16-2, s13-3, s12-3, s04-7, s05-7, s01-7, s02-7, s06-6, s08-3, s09-6, s10-5, s11-3; brief § 7

## 📝 TLDR

Po pierwszej wizycie telefon ma w pamięci Księgę, kontakt i stronę „Jesteś offline”. Pozostałe strony otwierają się bez sieci, jeśli klient już na nich był. Stronę można dodać do ekranu telefonu. Formularz i panel nigdy nie trafiają do pamięci.

## 📝 Co działa bez sieci

| Strony | Bez sieci |
|---|---|
| Księga, kontakt, `/offline` | zawsze, od pierwszej wizyty |
| strona główna, lista i karty kamperów, cennik, „Jak to działa”, FAQ, „O nas”, dokumenty prawne | jeśli klient już na nich był |
| `/zapytanie`, potwierdzenie, porównanie, PDF umowy, nieznany adres | strona „Jesteś offline” |
| `/admin` | skrypt w ogóle się nie wtrąca |

## 📝 Jak to działa

- **Z siecią** klient zawsze dostaje świeżą stronę. Zapamiętaną widzi tylko, gdy serwer nie odpowiada przez 5 sekund, zwraca błąd 5xx albo nie ma sieci.
- **Strony „zawsze”** odświeżają się w tle najwyżej raz na godzinę, przy okazji zwykłej wizyty.
- **Lista stron do zapamiętania jest zamknięta.** Nowa strona sama do niej nie trafi.
- **Strony pobierane w tle idą bez ciasteczek.** Nie ma w nich nic z sesji klienta i nie nadpisują sesji w chwili wysyłania zapytania.
- **Adres z parametrami** (`?od=`, `utm_*`) nie jest zapamiętywany, tylko ta sama strona bez nich.
- **Zdjęcia** zostają te, które klient widział, najwyżej 80. Zdjęcia strony kontaktu zawsze.
- **Po wdrożeniu nowej wersji** przeglądarka pobiera zapamiętane strony od nowa i usuwa stare pliki.
- **Wyłącznik:** `SERVICE_WORKER=false` podaje pod `/sw.js` skrypt, który usuwa pamięć i się wyrejestrowuje. Przeglądarka sprawdza ten adres przy każdym wejściu, także gdy stronę ma z pamięci. Poza produkcją jest wyłączony, bo pod `127.0.0.1` przejąłby inne projekty.

## 📝 Ikona

`/manifest.webmanifest`: nazwa, kolory, ikony 192 i 512 px oraz skróty Księga, Telefon i Dojazd. Ikona otwiera Księgę.

## 📝 Risks & Impact Review

- **Zepsuty skrypt zostaje u klientów.** Dlatego jest wyłącznik, a `/sw.js` nie jest trzymany w pamięci podręcznej przeglądarki.
- **iPhone może wyczyścić pamięć** strony niedodanej do ekranu, gdy klient nie otwierał jej przez kilka dni. Dlatego Księga zachęca do dodania ikony.
- **Dane z pamięci mogą być stare**, np. numer telefonu zmieniony po ostatniej wizycie klienta.
- **Wymaga HTTPS.** Próba na prawdziwym Androidzie i iPhonie jest możliwa dopiero pod adresem z certyfikatem.

## 📝 Resolved assumptions

| Pytanie | Przyjęte | Dlaczego |
|---|---|---|
| Co otwiera ikona? | Księgę | brief F4: „ikona strony na telefonie → Księga”, a zachęta do dodania ikony jest w Księdze |
| Skrót „Zadzwoń” | prowadzi na kontakt, nazywa się „Telefon” | skrót nie może otworzyć numeru, tylko stronę |
| Ikona przed ostatecznym logo | znak z makiet | zgłoszenie: nie blokuje kodowania, blokuje publikację |
| Porównanie kamperów bez sieci | strona „Jesteś offline” | zależy od adresu; karty, które klient widział, działają |

## 📋 Implementation Plan

1. Strona `/offline`, manifest i ikony.
2. Skrypt `/sw.js` i rejestracja.
3. Testy: zakres i adresy w PHP, działanie bez sieci w przeglądarce.
