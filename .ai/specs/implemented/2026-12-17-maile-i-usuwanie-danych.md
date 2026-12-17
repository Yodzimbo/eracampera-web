# Maile o zapytaniu i usuwanie danych po 90 dniach

- **Data:** 2026-12-17
- **Zgłoszenie:** #23
- **Kryteria:** s05-4, srv-5, srv-10

## 📝 TLDR

Po zapisaniu zapytania z kolejki wychodzą dwa maile: kopia do firmy i, jeśli klient podał e-mail, potwierdzenie dla niego. Raz dziennie strona usuwa dane osobowe z zapytań starszych niż 90 dni. Statystyki zostają.

## 📝 Maile

| | Do firmy | Do klienta |
|---|---|---|
| Kiedy | przy każdym zapytaniu, niezależnie od Vanyard | gdy podał e-mail |
| Adres | E-mail z „Danych firmy” w panelu | e-mail z zapytania |
| Treść | wszystkie dane, wiadomość, numer zgłoszenia, formularz, pierwsza strona, kampania, link do panelu | kamper, termin, osoby, kontakt, te same 3 kroki co na stronie, telefon firmy |
| „Odpowiedz” trafia do | klienta | firmy |

- Błąd wysyłki nie zmienia tego, co widzi klient. Każdy mail ma własne zadanie i 7 prób przez około 21 godzin, jak wysyłka do Vanyard. Po ostatniej próbie w logu jest błąd z numerem zgłoszenia, bez danych klienta.
- Bez adresu firmy w panelu kopia nie wychodzi, a w logu jest błąd. Zapytanie jest w panelu.
- Te same dane wysłane drugi raz nie wysyłają maili ponownie.
- Gdy maile zaczęły już wychodzić, poprawka klienta jest nowym zapytaniem, tak jak po rozpoczęciu wysyłki do Vanyard. Dostaje własne maile, a w nich jest informacja, że zastępuje poprzednie. Jeśli stary mail czekał na kolejną próbę, klient już go nie dostaje, a kopia do firmy ma tytuł „Nieaktualne zapytanie” i numer nowego.
- Potwierdzenie na stronie pokazuje zdanie o mailu tylko wtedy, gdy klient podał e-mail (s05-4).

**Ochrona przed spamem.** W mailu do klienta nie ma imienia ani wiadomości. Adres w formularzu może być cudzy, a to pola z dowolnym tekstem: ktoś mógłby przez nie rozsyłać reklamy z adresu firmy. Formularz nie przyjmuje też adresów e-mail z nawiasami i cudzysłowami, w których mieści się dowolny tekst. Dopisek po „+” w adresie zostaje, bo i tak jest w nagłówku maila.

## 📝 Usuwanie danych

Polecenie `inquiries:anonymize` działa codziennie o 3:00 i obejmuje zapytania przyjęte co najmniej 90 dni temu, także zaległe.

| Znika | Zostaje |
|---|---|
| imię i nazwisko, e-mail, telefon, wiadomość, kopia treści wysyłki, komunikat techniczny Vanyard | kamper, termin, osoby, formularz, pierwsza strona, kampania, daty, stan wysyłki, numer zgłoszenia i identyfikator w Vanyard |

Takiego zapytania nie można już wysłać do Vanyard ani mailem, nie liczy się jako błąd w menu, a w panelu widać datę usunięcia.

## 📝 Architektura

- `SubmitInquiry` dodaje do kolejki wysyłkę do Vanyard i dwa zadania `SendInquiryMail` (`InquiryRecipient::Company` i `Customer`), w jednej transakcji z zapisem.
- Zadanie trzyma tylko identyfikator. Blokuje wiersz, zapisuje `mails_started_at`, a potem wysyła. Adres odczytuje dopiero przy wysyłce. Błędy serwera poczty zawierają adres klienta, więc do logu idzie tylko klasa i kod.
- `AnonymizeInquiries` usuwa dane jednym zapytaniem do bazy.

## 📝 Dane i konfiguracja

- Nowe kolumny w `inquiries`: `mails_started_at` i `anonymized_at`. `name` może być puste.
- Serwer: `MAIL_MAILER` i reszta `MAIL_*`, adres nadawcy `MAIL_FROM_ADDRESS`, `queue:work` i `schedule:run` co minutę. `MAIL_MAILER=log` zapisuje całe maile do logu, więc nadaje się tylko do pracy lokalnej. Bez tej zmiennej strona próbuje wysyłać przez SMTP.

## 📝 Risks & Impact Review

- **Kopie poza stroną:** 90 dni obejmuje bazę strony. Maile w skrzynce firmy, dane w Vanyard i kopie zapasowe mają własne zasady. Opisze je polityka prywatności (#27).
- **Wolny serwer poczty:** limity rosną po kolei: serwer 60 s, zadanie 180 s, `retry_after` kolejki 300 s. Serwer, który zamilknie, daje zwykły błąd po 120 s i kolejne próby przez 21 godzin. Tylko gdy serwer odpowiada bardzo wolno na każdym kroku i zadanie przekroczy 180 s, wraca ono co 5 minut, więc 7 prób trwa wtedy około 35 minut.
- **Podwójny mail:** gdy serwer przerwie zadanie tuż po wysłaniu, mail może wyjść drugi raz. Lepsze to niż brak maila.
- **Migracja:** `down()` usuwa kolumny, a puste imiona zamienia na pusty tekst.

## 📝 Resolved assumptions

| Pytanie | Przyjęte | Dlaczego |
|---|---|---|
| Na jaki adres idzie kopia? | E-mail z „Danych firmy” | jeden adres, obsługa zmienia go sama |
| Od kiedy liczymy 90 dni? | od przyjęcia zapytania | D15 mówi o zapisanych zapytaniach |
| Czy numer zgłoszenia zostaje? | tak | pozwala wyjaśnić sprawę; do potwierdzenia przez prawnika w #27 |

## 📋 Implementation Plan

1. Kolumny, akcja i polecenie usuwające dane, panel.
2. Maile, zadanie w kolejce, zapis i poprawki.
3. Zdanie na potwierdzeniu.
