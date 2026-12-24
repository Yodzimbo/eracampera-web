# panel-006: Obsługa dodaje w panelu PDF wzoru umowy i go zatwierdza, a link pojawia się w ogólnych warunkach najmu

- **Priorytet:** średni
- **Rodzaj:** pozytywny
- **Źródło oczekiwanego wyniku:** `.ai/specs/implemented/2026-12-17-dokumenty-prawne.md` § „Strony” (wzór umowy widać dopiero, gdy zatwierdzone są oba dokumenty: umowa i ogólne warunki najmu) i § „Dane i panel” (PDF na dysku prywatnym w katalogu `legal`, zatwierdzenie wymaga pliku, obu dat i potwierdzenia prawnika); `docs/design/kryteria-ekranow.md` s14-4
- **Test:** [`tests/Browser/LegalDocumentTest.php`](../../../tests/Browser/LegalDocumentTest.php), test „obsługa dodaje w panelu PDF umowy i zatwierdza go”
- **Uruchomienie:** `vendor/bin/pest --compact tests/Browser/LegalDocumentTest.php --filter='PDF umowy'`

## Given
Ogólne warunki najmu są zatwierdzone. Wzór umowy ma obie daty (obowiązuje od, data przeglądu), ale nie ma pliku i nie jest zatwierdzony. Obsługa jest zalogowana w panelu.

## When
Obsługa na stronie edycji wzoru umowy (1440 px) dodaje plik `umowa.pdf`, ustawia status „Zatwierdzony przez prawnika”, zaznacza „Prawnik zatwierdził dokładnie tę wersję” i zapisuje.

## Then
Pole pokazuje „Przesłano”, a po zapisie „Zapisano zmiany”, bez błędów JavaScriptu. Dokument jest zatwierdzony, a plik leży w katalogu `legal/`. Na `/ogolne-warunki-najmu` jest link „Wzór umowy najmu (PDF)”.

## Kroki
| Krok | Działanie | Oczekiwany wynik |
|---|---|---|
| 1 | Otwórz `/admin/legal-documents/{id}/edit` dla wzoru umowy | formularz dokumentu |
| 2 | Wybierz plik `umowa.pdf` | „Przesłano” |
| 3 | Ustaw status „Zatwierdzony przez prawnika” i zaznacz „Prawnik zatwierdził dokładnie tę wersję” | pola ustawione |
| 4 | Kliknij „Zapisz” | „Zapisano zmiany”, konsola bez błędów |
| 5 | Otwórz `/ogolne-warunki-najmu` | link „Wzór umowy najmu (PDF)” |

## Przypadki brzegowe
- Test czeka na „Przesłano” po dołączeniu pliku do pola FilePond, a nie na start samego pola (#75).
- Wzór umowy bez zatwierdzonych warunków najmu jest niewidoczny: `tests/Feature/Pages/LegalDocumentTest.php`, test „s14-4: wzór umowy da się pobrać dopiero po zatwierdzeniu obu dokumentów”.
- Nowe potwierdzenie przy każdym zapisie i podmianę pliku sprawdzają testy w `tests/Feature/Filament/LegalDocumentResourceTest.php`.
- Ręcznie: kliknij link i sprawdź, że pobiera się ten sam plik, który dodała obsługa.
