# 02: Panel pobiera awatar obsługi z zewnętrznej usługi ui-avatars.com

- **Waga:** minor
- **Gdzie:** każda strona panelu `/admin/*` po zalogowaniu (menu użytkownika, prawy górny róg)
- **Tested head:** 6bf6c61 (PR #51, „bezpieczeństwo”)
- **Środowisko:** `test-env-up.sh` (127.0.0.1:8765), Chrome z agent-browser 0.41.2

## Kroki

1. Zaloguj się do panelu kontem obsługi (hasło i kod z aplikacji).
2. Otwórz dowolną stronę panelu, np. `/admin/seasons`, i sprawdź żądania sieciowe (DevTools → Network).

## Oczekiwane

Panel nie wysyła danych obsługi ani jej adresu IP do usług zewnętrznych, o których nie wie właściciel i których nie opisuje polityka prywatności. Inicjał może być rysowany lokalnie.

## Faktyczne

Przeglądarka wysyła `GET https://ui-avatars.com/api/?name=O&format=svg&color=FFFFFF&background=%2309090b` (200). W parametrze `name` idzie inicjał nazwy konta, a usługa dostaje adres IP i nagłówki przeglądarki obsługi przy każdym wejściu do panelu. To domyślny dostawca awatarów Filament; w projekcie nie ma ustawienia `defaultAvatarProvider` ani `img-src` w CSP, które by to ograniczały (CSP ma tylko `frame-ancestors`, `base-uri`, `object-src`, `form-action`).

## Zrzuty

Brak zrzutu ekranu, bo żądanie widać tylko w sieci. Dowód: lista żądań agent-browser po zalogowaniu (`network requests`), wiersz `GET https://ui-avatars.com/api/?name=O… (Image) 200`.

## Wpływ

Dotyczy tylko zalogowanej obsługi, nie klientów. Bez sieci albo przy blokadzie usługi zamiast inicjału jest pusty obrazek. Do decyzji właściciela: zostawić (i dopisać w polityce prywatności) albo ustawić lokalnego dostawcę awatarów. Stąd waga minor.
