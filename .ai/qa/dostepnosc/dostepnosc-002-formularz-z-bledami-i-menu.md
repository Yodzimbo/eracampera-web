# dostepnosc-002: Otwarte menu i formularz zapytania z błędami przechodzą axe bez żadnego naruszenia

- **Priorytet:** średni
- **Rodzaj:** negatywny (stan błędów formularza)
- **Źródło oczekiwanego wyniku:** bramka 06 karty projektu (D127), zapis w `resources/views/AGENTS.md` i `tests/AGENTS.md`; `docs/design/kryteria-ekranow.md` s00-5 (błąd ma ikonę i tekst, kontrast co najmniej 4,5:1), s03-5 („Popraw zaznaczone pola (N)”), s17-2 (menu na telefonie)
- **Test:** [`tests/Browser/AccessibilityTest.php`](../../../tests/Browser/AccessibilityTest.php), test „formularz z błędami i otwarte menu nie mają błędów dostępności”
- **Uruchomienie:** `vendor/bin/pest --compact tests/Browser/AccessibilityTest.php --filter='formularz z błędami'`

## Given
Jest opublikowany kamper `baron-573`. Przeglądarka z ograniczonym ruchem, 390 px.

## When
Klient na `/zapytanie` otwiera menu, zamyka je, a potem wysyła pusty formularz.

## Then
Przy otwartym menu axe nie zgłasza naruszeń. Po wysłaniu pustego formularza widać „Popraw zaznaczone pola (5).”, a axe dalej nie zgłasza żadnego naruszenia, także drobnego.

## Kroki
| Krok | Działanie | Oczekiwany wynik |
|---|---|---|
| 1 | Otwórz `/zapytanie` przy 390 px z ograniczonym ruchem | formularz |
| 2 | Kliknij przycisk menu | menu otwarte; axe: brak naruszeń |
| 3 | Kliknij przycisk menu jeszcze raz | menu zamknięte |
| 4 | Kliknij „Wyślij zapytanie” bez wypełniania pól | „Popraw zaznaczone pola (5).”; axe: brak naruszeń |

## Przypadki brzegowe
- Test sprawdza stany, których nie widać po samym wejściu na stronę, więc `dostepnosc-001` ich nie obejmuje.
- Test nie sprawdza treści błędów pod polami, tylko podsumowanie i axe na stronie z błędami (axe widzi też błędy pod polami). Treść błędów sprawdzają testy s03-4 w `tests/Browser/InquiryTest.php` i `tests/Feature/Livewire/InquiryFormTest.php`.
- Test działa tylko przy 390 px. Przy ręcznym przejściu sprawdź też formularz z błędami przy 1440 px.
- Fokus na podsumowaniu błędów i linki do pól sprawdza osobny test „s03-5: podsumowanie błędów dostaje fokus i prowadzi do pola” w `tests/Browser/InquiryTest.php`. Ręcznie: posłuchaj, co ogłasza czytnik ekranu.
