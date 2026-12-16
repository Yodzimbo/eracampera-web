# `composer setup` nie zmienia klucza aplikacji

- **Cele:** ponowne `composer setup` zostawia istniejący `APP_KEY` (zgłoszenie #6).
- **Specyfikacja:** brak, poprawka jednego wiersza

Status: done

## Wpisy

2026-12-16. Wiersz z `key:generate` w `composer.json` wykonuje się tylko wtedy, gdy `APP_KEY` w `.env` jest pusty. Test `tests/Feature/ComposerSetupTest.php` uruchamia ten wiersz w osobnym katalogu z atrapą `artisan`.
Pułapka: Composer zamienia `@php` na ścieżkę tylko na początku wiersza, dlatego po `||` jest zwykłe `php`.
Sprawdzone całym `composer setup`: bez `.env`, drugi raz z rzędu i z pustym kluczem.

2026-12-16. Po przeglądzie PR #9: sam komentarz w wierszu `APP_KEY=` nie jest już uznawany za klucz, doszły dwa przypadki w teście. Pułapka z `@php` dopisana do `.ai/lessons.md`.
Nic nie zostało do zrobienia.
