# Specyfikacja zdania o mailu po wysłaniu zapytania (#101, faza 25.4)

Status: done

Cele: nowa specyfikacja wymagania z #101 według kroku 25.4 (relacja do starszych specyfikacji, „Prior spec drift”, „Delta”), skillem `om-spec-writing`. Sama specyfikacja, bez kodu; implementacja osobnym PR.

Specyfikacja: `.ai/specs/2026-12-23-zdanie-o-mailu-po-wyslaniu.md`

- 2026-12-23: szkic z trzema pytaniami, odpowiedzi właściciela: zdanie zostaje bez obietnicy wysyłki (Q1 a), brzmienie „…powinny przyjść też na adres …. Jeśli mail nie dotrze, nic straconego: zapytanie mamy i odpiszemy.” przyjęte (Q2), bez katalogu `.ai/specs/capabilities/` (Q3 a, wariant kursu). Relacje: `Extends` do `strona-zapytania` i `maile-i-usuwanie-danych`; drift: limit z #90 bez specyfikacji. Pułapka: strona wyświetla się przed wysyłką maila z kolejki, więc nie może wiedzieć, czy limit go zatrzyma. Zamknięty dziennik `status-specyfikacji` (PR 125). Zostało: przegląd specyfikacji, PR.
- 2026-12-23 (przegląd specyfikacji w świeżym kontekście, proceed, 1 Medium i 4 Low): test scenariusza ponad limitem wyczerpuje limit przez `handle()` jak T-06 i sprawdza zadanie czwartego zapytania (sam widok nie czyta limitu, więc test na samej stronie niczego by nie sprawdził); w drifcie brief :85 i s05-4 (audyt S4, decyzja w 25.7); `composer coverage` w sprawdzeniach; akapit w jednej linii widoku; opis zakresu zmian ujednolicony. Zostało: PR.
- 2026-12-23 (przegląd PR 126, APPROVED, 1 minor i 2 nity): odwołanie do drugiego testu T-06 (`SendInquiryMailTest.php:317`, nie `:297`); zdanie o prototypie, który zostaje ze starym brzmieniem; w dzienniku PR 125 „PR 126” bez `#`. Zostało: ponowny przegląd, CI, zgoda na scalenie.
- 2026-12-23 (w PR kroku 25.5, workflow utrzymaniowy): PR 126 scalony 2026-12-23 (`b3abeae`). Implementacja #101 osobnym PR z `needs-qa`. Zadanie zamknięte.
