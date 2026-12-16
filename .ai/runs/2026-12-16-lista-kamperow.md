# Lista kamperów

- **Cele:** strona `/kampery` według ekranu s06 bez porównania: „Dopasuj kampera”, kafle modeli, powiększanie rzutu, `?typ=`, pozycje w menu i stopce (zgłoszenie #17; kryteria s06-1, s06-2, s06-3, s06-5).
- **Specyfikacja:** osobnej nie ma, zakres opisują kryteria i prototyp.

Status: in-progress

## Wpisy

2026-12-16. Strona z testami. Linki do karty kampera (#18) i zapytania (#20) powstają przez `Navigation::urlTo()`: do czasu tych stron nie ma ich na ekranie, potem pojawią się same.
Różnice wobec prototypu: bez słowa „szacunek” przy cenie i bez „Zdjęcia poglądowe” pod listą (mówi o tym podpis na zdjęciu), w opisie alkowy nie ma liczby miejsc, bo „do 5 osób” bierze się z danych.
Opis alkowy był w prototypie oznaczony „szkic do akceptacji” (D19), więc czeka na zgodę właściciela.
Zdjęcie na kaflu jest kadrowane do środka; prototyp miał kadr ustawiony ręcznie dla każdego zdjęcia.
Specyfikacja #16 przeniesiona do `implemented/`. Zostaje przegląd kodu i odbiór przez właściciela.

2026-12-16. Po przeglądzie PR #36: pasek kafli nie przejmuje skrótów przeglądarki (Alt+←), a `?typ=` nie przewija strony po odświeżeniu i po „Wstecz”. W CI doszedł `storage:link`, bo bez niego zdjęcia się nie wczytywały.
Zostaje odbiór przez właściciela.
