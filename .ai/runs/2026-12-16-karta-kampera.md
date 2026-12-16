# Karta kampera

- **Cele:** strona `/kampery/{slug}` według `docs/design/standard-karty-kampera.md`, jeden układ dla każdego modelu (zgłoszenie #18; kryteria s02-1, s02-3, s02-4, s02-6, s02-8, s07-1).
- **Specyfikacja:** osobnej nie ma, zakres opisują kryteria i prototyp.

Status: done

## Wpisy

2026-12-16. Strona z testami. Dane składa `App\View\CamperPage`: puste pole odpada razem z etykietą, a pusta sekcja z nagłówkiem. HTML z edytora wypisuje tylko `<x-rich-text>`, po oczyszczeniu.
Czeka na inne zadania: „Zapytaj o ten kamper” (#20, pojawi się sam z trasą `inquiries.create`), formularz obok cen (#21, przyciski mają wtedy prowadzić do `#zapytanie`), „Na życzenie, za dopłatą” (#19), „Dodaj do porównania” (#28).
Napis linku do cennika jest teraz w jednym miejscu, `pricing.link`; #19 zmieni go na „Zobacz cennik i warunki”.
Różnice wobec prototypu: zdjęcie główne kadrowane do środka i bez powolnego przybliżania, podpis rzutu pod ramką jak na liście, ceny bez formularza w kolumnie do 52rem.
Zostaje przegląd kodu i odbiór przez właściciela.

2026-12-16. Po przeglądzie PR #37: długi adres z panelu łamie się zamiast rozpychać stronę, z edytora zostają tylko pogrubienia, akapity i listy, staż 0 lat i spacja w polach wyszukiwarki liczą się jak puste. Test zdjęć sprawdza też galerię.
Zostaje odbiór przez właściciela.

2026-12-16. Odebrane przez właściciela i scalone (PR #37).
