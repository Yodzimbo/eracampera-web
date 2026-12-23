# Zdanie o mailu po wysłaniu zapytania (#101, faza 25.4)

Status: done

Cele: na `/zapytanie/wyslano` zdanie o mailu bez obietnicy wysyłki, takie samo poniżej i ponad limitem potwierdzeń (D173). Test zamrażający s05-4 i nowy test scenariusza ponad limitem. Przy okazji zamknięcie trzech dzienników z kroków 25.7 i 25.8.

Specyfikacja: `.ai/specs/2026-12-23-zdanie-o-mailu-po-wyslaniu.md`

- 2026-12-23: test s05-4 na starym kodzie zielony (charakteryzacja), potem czerwony z nowym brzmieniem; nowy test „ponad limit” czerwony na akapicie. Zmiana: `sent.mail` z nowym brzmieniem, nowy klucz `sent.mail_fallback` w tej samej linii akapitu (jedna spacja po kropce, inaczej `assertSeeText` na całym zdaniu nie trafia). Limit wyczerpany przez `handle()` jak w T-06, bez kopiowania klucza limitu do testu. Asercja w `tests/Browser/InquiryTest.php` na nowe brzmienie. Prototyp `prototypes/makiety/` zostaje ze starym tekstem (spec § Architecture). Zostało: bramka, PR, przegląd.
- 2026-12-23: zamknięte dzienniki `weekly-maintenance` (krok 25.8, PR 138), `poprawki-po-audycie-tygodnia` (PR 136) i `rotacja-wnioskow` (PR 137): `Status: done` i linia zamykająca. Zostało: bramka, PR, przegląd.
- 2026-12-23 (po przeglądzie i odbiorze): Codex APPROVE bez uwag na `5f716e1`, CI 7/7; odbiór QA agenta PASS (320/360/390/1440 px, z e-mailem, tylko telefon, długi adres, ponad limit wywołany naprawdę: 3 maile, czwarty pominięty, akapit identyczny). Specyfikacja przeniesiona do `.ai/specs/implemented/` z linią statusu (zasada 11). Wniosek o usuniętej przeglądarce Playwrighta w `.ai/lessons/srodowisko-agenta.md`. Scenariusz w `.ai/qa/` dla testu „dwa szybkie kliknięcia” do decyzji właściciela poza tym PR.
