# Strona zapytania i potwierdzenie

- **Cele:** formularz `/zapytanie`, potwierdzenie `/zapytanie/wyslano`, zapis w bazie, podgląd w panelu (zgłoszenie #20; kryteria s04-1 do s04-6, s05-1 do s05-3, s05-5, s05-6, s05-8, srv-1, srv-2, srv-6, srv-9).
- **Specyfikacja:** `.ai/specs/implemented/2026-12-17-strona-zapytania.md`

Status: done

## Wpisy

2026-12-17. Całość z testami. Pola i reguły są w `InquiryFields` (dla #21 i #11 wspólne), zapis w `SubmitInquiry`. Numer zgłoszenia powstaje przy otwarciu formularza, więc podwójne wysłanie daje jedno zapytanie.
Błąd zapisu to odpowiedź 503 bez danych klienta w logu; komunikat z telefonem pokazuje przeglądarka, tak samo jak przy awarii całego serwera.
Czeka na inne zadania: status i wysyłka do Vanyard (#22), maile, zdanie o mailu i usuwanie danych po 90 dniach (#23), link do polityki prywatności (#27), strona bez sieci (#29).
Przed wdrożeniem: ustawić zaufany serwer pośredni, bo limit zapytań liczy się z adresu IP.
Zostaje przegląd kodu i odbiór przez właściciela.

2026-12-17. Po przeglądzie PR #39 (1 blocker, 5 major, 7 minor, wszystkie poprawione z testami): ponowna wysyłka zapisuje najnowsze dane, „wstecz” przywraca niewysłane pola, wygasła sesja i brak ciasteczek nie gubią zapytania, numery z twardą spacją przechodzą, nieudane próby nie zużywają limitu.
Przy okazji: data wpisywana z klawiatury nie kasuje się, gdy w tym czasie odpowie serwer.
Do ustalenia w #22: poprawka danych po tym, jak zapytanie poszło już do Vanyard.

2026-12-17. Po drugim sprawdzeniu PR #39 (1 blocker, 1 major, 8 minor): dane i zaszyfrowany numer zgłoszenia są razem w `sessionStorage`, więc odświeżenie w trakcie wysyłania nie daje drugiego zapytania, a po wysłaniu nic nie wraca. Ponowienie nie kasuje kampanii i nie zużywa limitu. Gdy skrypt się nie wczyta, po 8 sekundach widać komunikat z telefonem.
Zostaje bez zmian: dwie karty wysłane naraz pokazują podsumowanie tego samego, ostatniego zapytania (oba są zapisane, to ta sama osoba).
Do #22 i #23: ponowienie zapisanego zapytania nie może drugi raz uruchamiać wysyłki ani maili.

2026-12-17. Po trzecim sprawdzeniu PR #39: numer zgłoszenia idzie razem z `submit(token)`, bez osobnego żądania, które mogło się nie udać. Zapytanie z obejrzanym potwierdzeniem (`confirmed_at`) jest zamknięte, a kopia formularza dostaje numer wyliczony z poprzedniego. Dane wracają tylko pod tym samym adresem.
Zostaje: wysyłki dokładnie w tej samej chwili mogą nieco przekroczyć limit 5 (8 z 10 w próbie). Zwykłemu klientowi to nie szkodzi.

2026-12-17. Sprawdzenie końcowe PR #39 bez uwag blokujących. Numer zgłoszenia z przeglądarki musi być UUID, inaczej spreparowana wartość dawała błąd 500 i identyfikator sesji w logu.
Przyjęte bez zmian, bardzo mało prawdopodobne: pierwsza wysyłka, która utknie w sieci dłużej niż cała druga, tworzy duplikat; kopia karty wysłana po „Brak sieci” zastępuje niepotwierdzone zapytanie.

2026-12-17. Wygląd odebrany przez właściciela, zgoda na scalenie PR #39. Specyfikacja przeniesiona do `implemented/`. Dalej: #21, ten sam `InquiryForm` na karcie kampera.
