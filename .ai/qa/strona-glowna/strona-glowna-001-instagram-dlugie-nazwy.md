# strona-glowna-001: Sekcja Instagram z najdłuższą nazwą profilu i długim tytułem nie rozpycha strony, link działa z klawiatury, axe bez naruszeń

- **Priorytet:** niski
- **Rodzaj:** graniczny (najdłuższa nazwa profilu i długie słowa z panelu)
- **Źródło oczekiwanego wyniku:** `docs/design/kryteria-ekranow.md` s01-9, s01-10, s00-1; `.ai/specs/implemented/2026-12-19-instagram-na-stronie-glownej.md` § „Zachowanie” i § „UI/UX”; bramka 06 karty projektu (D127, axe bez naruszeń)
- **Test:** [`tests/Browser/HomeTest.php`](../../../tests/Browser/HomeTest.php), test „s01-9, s01-10, s00-1: sekcja Instagram nie rozpycha strony, link działa z klawiatury i nie ma błędów dostępności”
- **Uruchomienie:** `vendor/bin/pest --compact tests/Browser/HomeTest.php --filter='sekcja Instagram'`

## Given
W danych firmy jest adres profilu z nazwą o długości 30 znaków (najdłuższa, jaką dopuszcza Instagram). Strona główna ma tytuł sekcji z jednego słowa o długości 77 znaków i tekst z jednego słowa o długości 132 znaków. Przeglądarka z ograniczonym ruchem.

## When
Klient otwiera stronę główną przy 320, 360, 390 i 1440 px i przechodzi klawiszem Tab z przycisku końcowego formularza.

## Then
Widać link „@{nazwa} na Instagramie”, konsola i strona są bez błędów. Strona nie jest szersza niż okno. Pierwszy Tab po przycisku końcowego formularza trafia na link do profilu. Axe nie zgłasza żadnego naruszenia.

## Kroki
| Krok | Działanie | Oczekiwany wynik |
|---|---|---|
| 1 | W panelu wpisz adres profilu z 30-znakową nazwą, tytuł i tekst sekcji z długich słów | zapisane |
| 2 | Otwórz `/` przy 320 px | „@{nazwa} na Instagramie”, brak przewijania w bok |
| 3 | Ustaw fokus na przycisku formularza przed sekcją i naciśnij Tab | fokus na linku do profilu |
| 4 | Uruchom axe | brak naruszeń |
| 5 | Powtórz przy 360, 390 i 1440 px | jak wyżej |

## Przypadki brzegowe
- Sekcja bez adresu profilu albo bez tytułu (s01-9) i rozpoznawanie nazwy z różnych postaci adresu (specyfikacja § „Edge Cases”) sprawdzają testy funkcjonalne strony głównej, nie ten test.
- Pomiar axe zaczyna się od `visitForAudit()`, bez przejść i animacji (#65).
- Ręcznie: link otwiera profil na Instagramie, a strona nie ładuje zdjęć ani skryptów z Instagrama (s01-10).
