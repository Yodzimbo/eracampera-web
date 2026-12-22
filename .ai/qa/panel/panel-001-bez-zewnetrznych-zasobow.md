# panel-001: Panel otwarty po zalogowaniu nie pobiera niczego z innych adresów, także awatara

- **Priorytet:** średni
- **Rodzaj:** negatywny
- **Źródło oczekiwanego wyniku:** decyzja właściciela z 22.12 w zgłoszeniu #113 (awatar rysowany lokalnie, bez żądań do ui-avatars.com ani innej zewnętrznej usługi)
- **Test:** [`tests/Browser/PanelAvatarTest.php`](../../../tests/Browser/PanelAvatarTest.php), test „panel po zalogowaniu nie pobiera niczego spoza swojego adresu, także awatara (#113)”
- **Uruchomienie:** `vendor/bin/pest --compact tests/Browser/PanelAvatarTest.php`

## Given
Konto obsługi „Obsługa Testowa” z aplikacją z kodami jest zalogowane.

## When
Obsługa otwiera pulpit panelu `/admin` na ekranie 1440 × 900.

## Then
Żaden obrazek ani zasób strony nie pochodzi spoza adresu panelu, a awatar w menu użytkownika to obrazek `data:image/svg+xml` z inicjałami.

## Kroki
| Krok | Działanie | Oczekiwany wynik |
|---|---|---|
| 1 | Zaloguj konto obsługi, otwórz `/admin` | Widać „Obsługa Testowa” |
| 2 | Zbierz adresy obrazków (`document.images`) i zasobów (`performance.getEntriesByType('resource')`) | Brak adresu z innego hosta niż panel |
| 3 | Odczytaj `src` awatara w menu użytkownika | Zaczyna się od `data:image/svg+xml;base64,` |

## Przypadki brzegowe
- Bez poprawki test pada na dwóch adresach `https://ui-avatars.com/api/?name=O+T…` (menu użytkownika i widżet konta); sprawdzone przez chwilowe wyłączenie `defaultAvatarProvider`.
- Inicjały, nazwa bez liter i znaczniki w nazwie konta: testy funkcji w `tests/Feature/Filament/AvatarTest.php`.
