# Maile o zapytaniu i usuwanie danych po 90 dniach

- **Cele:** firma dostaje kopię zapytania, klient potwierdzenie, a dane osobowe znikają po 90 dniach (zgłoszenie #23; kryteria s05-4, srv-5, srv-10).
- **Specyfikacja:** `.ai/specs/implemented/2026-12-17-maile-i-usuwanie-danych.md`

Status: done

## Wpisy

2026-12-17. Całość z testami. Każdy mail ma własne zadanie `SendInquiryMail`, które trzyma tylko identyfikator. Gotowych maili Laravela nie dodajemy do kolejki wprost: adres klienta trafiłby do tabel `jobs` i `failed_jobs`.
Początek wysyłki maili (`mails_started_at`) zamyka zapytanie na poprawki tak samo jak wysyłka do Vanyard, inaczej mail i zapis mogłyby się różnić.
W mailu do klienta nie ma imienia ani wiadomości, żeby formularz nie służył do rozsyłania reklam na cudze adresy.
Przed wdrożeniem: `MAIL_*` i adres nadawcy, `schedule:run` co minutę, stale działający `queue:work`. Prawdziwego serwera poczty nie sprawdzono.
Zostaje przegląd kodu i odbiór przez właściciela.

2026-12-17. Po przeglądzie PR #42 (bez uwag blokujących, 2 major, 4 minor). Poprawione z testami: dłuższe limity czasu, żeby wolny serwer poczty nie dostał tego samego maila kilka razy; odpowiedź Vanyard nie zapisuje danych po ich usunięciu; spóźniony mail o poprawionym zapytaniu; adresy e-mail z dowolnym tekstem w nawiasach. Krótszy czas prób po przekroczeniu limitu zadania opisuje specyfikacja.
Blokady wiersza w `SendInquiryMail` testy nie sprawdzają. Wygląd odebrany przez właściciela, zgoda na scalenie po przeglądzie.

2026-12-17. Drugie sprawdzenie PR #42: poprawki potwierdzone, 1 major w samych limitach. Serwer, który zamilkł, przerywał zadanie, zamiast dać błąd i dłuższą przerwę. Limity są teraz 60, 180 i 300 s, a test pilnuje zależności między nimi. Specyfikacja przeniesiona do `implemented/`. Dalej: #24.
