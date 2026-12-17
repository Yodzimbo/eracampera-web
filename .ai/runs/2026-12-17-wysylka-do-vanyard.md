# Wysyłka zapytań do Vanyard

- **Cele:** zapisane zapytanie trafia z kolejki do Vanyard i nie ginie przy awarii; stan i „Wyślij ponownie” w panelu (zgłoszenie #22; kryteria srv-3, srv-4, srv-7, srv-8, srv-11, s03-12, s05-3).
- **Specyfikacja:** `.ai/specs/implemented/2026-12-17-wysylka-do-vanyard.md`

Status: done

## Wpisy

2026-12-17. Całość z testami. Zapis i dodanie do kolejki są w jednej transakcji, a treść wysyłki zapisuje się przed połączeniem. Poprawka po rozpoczęciu wysyłki to nowe zapytanie z numerem poprzedniego.
Próba z lokalną kopią Vanyard (osobna baza, oznaczenie testu): nowe, nieznana klasa („do sprawdzenia” po stronie Vanyard), wiadomość na granicy limitu, ponowienie tego samego numeru, zły klucz i wyłączony serwer. Wyniki zgodne ze specyfikacją.
Do #23: usuwanie danych po 90 dniach obejmuje też `vanyard_payload`, a maile dodajemy tam, gdzie wysyłkę, w `SubmitInquiry`.
Przed wdrożeniem: stale działający `queue:work`, `VANYARD_TEST=false`, klasy `baron-573` i `baron-65` w Vanyard.
Zostaje przegląd kodu i odbiór przez właściciela.

2026-12-17. Po przeglądzie PR #41 (bez uwag blokujących, 1 major, 5 minor, wszystkie poprawione z testami): test pilnuje, że treść zapisuje się przed połączeniem i poza transakcją; spóźniony błąd nie cofa „Wysłane”; wysyłkę, która utknęła, można ponowić po dwóch dobach; wiadomość do 5000 znaków nie jest skracana bez potrzeby; urwana odpowiedź liczy się według kodu; panel nie obiecuje wysyłki, której nie ma.
Blokad wierszy testy nie sprawdzają. Przegląd sprawdził je na prawdziwych procesach: worker zabity w trakcie, 25 równoległych zapisów i 10 równoczesnych „Wyślij ponownie” bez zgubionych i podwójnych wysyłek.
Zostaje odbiór przez właściciela.

2026-12-17. Drugie sprawdzenie PR #41 bez uwag blokujących. Trzy drobne poprawione: filtr „Do wysłania ponownie” pokazuje to, co liczy menu, testy pilnują progu dwóch dób i domyślnego stanu w bazie, komentarz mówi prawdę o zatrzymanej kolejce.
Zostaje odbiór przez właściciela.

2026-12-17. Wygląd i zasada poprawki po wysłaniu (nowe zgłoszenie z numerem poprzedniego) odebrane przez właściciela, zgoda na scalenie PR #41. Specyfikacja przeniesiona do `implemented/`. Dalej: #23, maile i usuwanie danych po 90 dniach.
