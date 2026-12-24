# panel-005: Obsługa dodaje do kampera duże zdjęcie z telefonu, a serwer zapisuje je zmniejszone do 2000 px

- **Priorytet:** wysoki
- **Rodzaj:** graniczny (zdjęcie większe niż zapisywany rozmiar)
- **Źródło oczekiwanego wyniku:** `.ai/specs/implemented/2026-12-16-kampery-w-panelu.md` § „Zachowanie” (zdjęcie musi mieć opis, serwer zmniejsza je do 2000 px) i § „Dane: `campers`” (zdjęcie główne: JPEG, PNG, WebP do 10 MB i 6000 px)
- **Test:** [`tests/Browser/CampersPanelTest.php`](../../../tests/Browser/CampersPanelTest.php), test „obsługa dodaje do kampera duże zdjęcie z telefonu”
- **Uruchomienie:** `vendor/bin/pest --compact tests/Browser/CampersPanelTest.php --filter='duże zdjęcie'`

## Given
Obsługa jest zalogowana w panelu (konto z fabryki `staff()`). Istnieje kamper z fabryki. Plik `telefon.jpg` ma 2400 × 1800 px.

## When
Obsługa na stronie edycji kampera (1440 px) dodaje plik w polu „Zdjęcie główne” przez pole wyboru pliku, wpisuje opis „Kamper na łące” i zapisuje.

## Then
Pole pokazuje „Przesłano”, a po zapisie „Zapisano zmiany”. W bazie zdjęcie główne ma opis „Kamper na łące” i wymiary 2000 × 1500, a pliki zdjęcia są na dysku.

## Kroki
| Krok | Działanie | Oczekiwany wynik |
|---|---|---|
| 1 | Otwórz `/admin/campers/{id}/edit` | „Edytuj {nazwa modelu}” |
| 2 | Wybierz plik `telefon.jpg` (2400 × 1800) w polu zdjęcia głównego | „Przesłano” |
| 3 | Wpisz opis zdjęcia „Kamper na łące” | pole wypełnione |
| 4 | Kliknij „Zapisz” | „Zapisano zmiany” |
| 5 | Sprawdź kamper w bazie i na dysku | opis „Kamper na łące”, 2000 × 1500 px, pliki istnieją |

## Przypadki brzegowe
- Test czeka na „Przesłano” po dołączeniu pliku do pola FilePond, a nie na start samego pola: wcześniej wyścig z jego startem dawał przypadkowe błędy (#75).
- Obrót według danych aparatu i usunięcie tych danych (także miejsca zrobienia) sprawdza `tests/Feature/Actions/StorePhotoTest.php`.
- Za duży plik, ponad 6000 pikseli i zdjęcie bez opisu sprawdzają przypadki walidacji w `tests/Feature/Filament/CamperResourceTest.php`; zmniejszenie z zachowaniem proporcji i WebP: `tests/Feature/Actions/StorePhotoTest.php`, test „zmniejsza duże zdjęcie, zachowuje proporcje i zapisuje WebP”.
- Ręcznie: dodaj zdjęcie zrobione telefonem w pionie i sprawdź na karcie kampera, że nie stoi bokiem.
