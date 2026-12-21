# Potwierdzenie zapytania: dane klienta tylko zaraz po wysłaniu (#89)

- **Cele:** `/zapytanie/wyslano` pokazuje podsumowanie z danymi klienta tylko sesji, która wysłała zapytanie, i tylko pod adresem z ważnym podpisem (10 minut). Później ta sama sesja, także z historii, trafia na formularz; inna sesja z ważnym adresem widzi samo podziękowanie. Odświeżenie zaraz po wysłaniu dalej pokazuje dane (s05-6, test przeglądarki).
- **Specyfikacja:** brak nowej, poprawka jednego miejsca (zgłoszenie #89). Źródła zachowania: `.ai/specs/implemented/2026-12-17-strona-zapytania.md` § „Architektura”, s05-5 i s05-6 w `docs/design/kryteria-ekranow.md`.

Status: done

## Wpisy

2026-12-21. `InquiryController::sent()` sprawdzał podpis adresu tylko wtedy, gdy w sesji nie było zapytania, więc identyfikator zapisany przez `InquiryForm` pokazywał dane przez całe 120 minut sesji. Teraz bez ważnego podpisu zawsze przekierowuje na `/zapytanie`, a dane z sesji czyta dopiero potem.
Decyzja: ograniczam czas (podpis 10 minut), nie liczbę wejść, bo odświeżenie zaraz po wysłaniu ma pokazywać podsumowanie. Klucza z sesji nie kasuję: bez ważnego podpisu nic nie pokazuje.
Testy: nowy test „#89” w `tests/Feature/Pages/InquiryTest.php` (sesja A, sesja B, sesja A po 11 minutach, stan zapytania); na kodzie sprzed poprawki pada na `assertDontSeeText('Anna Przykładowa')` po upływie czasu. Testy s05-1 i s05-4 wchodzą teraz pod podpisany adres (`sentInquiryUrl()` w `tests/Pest.php`). Opis scenariusza: `.ai/qa/zapytanie/zapytanie-004-potwierdzenie-po-czasie.md`.
Zostaje: bramka, PR, CI, dowód RED/GREEN na merge-base, QA w przeglądarce.

2026-12-21. PR #94. Przegląd `om-auto-review-pr` (ten sam model): jedna uwaga minor, test kryterium nie miał numerów w nazwie (`CODE_REVIEW.md` § Testy). Nazwa testu to teraz „s05-5, s05-6, #89: …”, treść testu bez zmian; opis scenariusza zaktualizowany. Filtr `--filter='#89'` dalej działa.
Zostaje: dowód RED/GREEN na pliku z nową nazwą, QA w przeglądarce, CI.

2026-12-21. Dowód RED/GREEN na pliku z ostateczną nazwą testu: merge-base `cd0febe` (osobny worktree, własne `composer install`, klasa z worktree RED) pada na `InquiryTest.php:110` (`assertDontSeeText('Anna Przykładowa')` po 11 minutach), `1d3bf87` przechodzi (20 asercji). QA w przeglądarce PASS 6/6 na `1d3bf87`, z prawdziwym oczekiwaniem na wygaśnięcie podpisu. CI na `1d3bf87`: 6/6 zielone.
Pułapka: `test-env-up.sh` w worktree potrzebuje `APP_KEY`, `APP_NAME` i `APP_LOCALE` w zmiennych środowiska (wniosek z 2026-12-19 dalej aktualny).
Zostaje dla właściciela: przegląd innym modelem, punkty „Do decyzji” w PR, odbiór (`qa-approved`) i scalenie. Ten commit zmienia tylko dziennik.
