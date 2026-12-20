# kampery-001: Zapamiętane porównanie pokazuje cenę zmienioną w panelu po zapamiętaniu

- **Priorytet:** średni
- **Rodzaj:** graniczny
- **Źródło oczekiwanego wyniku:** kryteria s18-1 i s18-4 (pola i wybór z przeglądarki) oraz s00-6 (zmiana ceny sezonu zmienia ją na stronie) w `docs/design/kryteria-ekranow.md`
- **Test:** [`tests/Browser/CamperComparisonTest.php`](../../../tests/Browser/CamperComparisonTest.php), test „s18-4, s00-6: zapamiętane porównanie pokazuje cenę zmienioną w panelu po zapamiętaniu”
- **Uruchomienie:** `vendor/bin/pest --compact tests/Browser/CamperComparisonTest.php --filter='po zapamiętaniu'`

## Given
Klient zaznaczył dwa kampery do porównania; przeglądarka pamięta wybór. Najniższa cena sezonu to 400 zł za dobę.

## When
Obsługa zmienia w panelu cenę sezonu na 450 zł, a klient wraca na porównanie bez listy modeli w adresie.

## Then
Porównanie przywraca te same dwa kampery i pokazuje nową cenę „od 450 zł za dobę”, nie zapamiętaną.

## Kroki
| Krok | Działanie | Oczekiwany wynik |
|---|---|---|
| 1 | `/kampery`, zaznacz Baron 573 i Baron 65 do porównania | „Porównaj (2)” |
| 2 | Otwórz `/kampery/porownaj` | Dwa modele, „od 400 zł za dobę” |
| 3 | Panel: cena sezonu niskiego 450 zł | — |
| 4 | Otwórz ponownie `/kampery/porownaj` | Te same modele (`?modele=baron-573,baron-65`), „od 450 zł za dobę”, bez „od 400 zł” |

## Przypadki brzegowe
- Kamper ukryty w panelu wypada z zapamiętanego wyboru: osobny test w tym samym pliku.
