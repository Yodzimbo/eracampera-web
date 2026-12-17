# Wysyłka zapytań do Vanyard

- **Cele:** zapisane zapytanie trafia z kolejki do Vanyard i nie ginie przy awarii; stan i „Wyślij ponownie” w panelu (zgłoszenie #22; kryteria srv-3, srv-4, srv-7, srv-8, srv-11, s03-12, s05-3).
- **Specyfikacja:** `.ai/specs/2026-12-17-wysylka-do-vanyard.md`

Status: in-progress

## Wpisy

2026-12-17. Całość z testami. Zapis i dodanie do kolejki są w jednej transakcji, a treść wysyłki zapisuje się przed połączeniem. Poprawka po rozpoczęciu wysyłki to nowe zapytanie z numerem poprzedniego.
Próba z lokalną kopią Vanyard (osobna baza, oznaczenie testu): nowe, nieznana klasa („do sprawdzenia” po stronie Vanyard), wiadomość na granicy limitu, ponowienie tego samego numeru, zły klucz i wyłączony serwer. Wyniki zgodne ze specyfikacją.
Do #23: usuwanie danych po 90 dniach obejmuje też `vanyard_payload`, a maile dodajemy tam, gdzie wysyłkę, w `SubmitInquiry`.
Przed wdrożeniem: stale działający `queue:work`, `VANYARD_TEST=false`, klasy `baron-573` i `baron-65` w Vanyard.
Zostaje przegląd kodu i odbiór przez właściciela.
