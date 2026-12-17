# Maile o zapytaniu i usuwanie danych po 90 dniach

- **Cele:** firma dostaje kopię zapytania, klient potwierdzenie, a dane osobowe znikają po 90 dniach (zgłoszenie #23; kryteria s05-4, srv-5, srv-10).
- **Specyfikacja:** `.ai/specs/2026-12-17-maile-i-usuwanie-danych.md`

Status: in-progress

## Wpisy

2026-12-17. Całość z testami. Każdy mail ma własne zadanie `SendInquiryMail`, które trzyma tylko identyfikator. Gotowych maili Laravela nie dodajemy do kolejki wprost: adres klienta trafiłby do tabel `jobs` i `failed_jobs`.
Początek wysyłki maili (`mails_started_at`) zamyka zapytanie na poprawki tak samo jak wysyłka do Vanyard, inaczej mail i zapis mogłyby się różnić.
W mailu do klienta nie ma imienia ani wiadomości, żeby formularz nie służył do rozsyłania reklam na cudze adresy.
Przed wdrożeniem: `MAIL_*` i adres nadawcy, `schedule:run` co minutę, stale działający `queue:work`. Prawdziwego serwera poczty nie sprawdzono.
Zostaje przegląd kodu i odbiór przez właściciela.
