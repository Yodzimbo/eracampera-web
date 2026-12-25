# Gaz w czasie jazdy i zakres ubezpieczenia w tekstach

Status: done

Cele: usunąć z tekstów startowych niepotwierdzone obietnice: jazdę z otwartym gazem oraz zakres polisy (OC, AC, assistance). Teksty według ustaleń właścicielki z 2026-12-14 i 2026-12-25.

Specyfikacja: brak (poprawka tekstów).

- 2026-12-25: poprawione seedery, `lang/pl/pricing.php` i etykieta pola w panelu; migracja `2026_12_25_120000_correct_gas_and_insurance_texts` podmienia w bazie tylko zdania w pierwotnym brzmieniu, więc zmiany z panelu zostają. `down()` celowo puste. Do Księgi doszły „Kiedy zakręcić gaz”, „Czujesz gaz? Zrób to od razu” i punkt checklisty. Testy, Pint i PHPStan nieuruchomione: na komputerze nie ma PHP. Zostało: testy, przegląd, PR, potwierdzenie na aucie, czy reduktor ma czujnik zderzeniowy, i modeli urządzeń w Księdze.
- 2026-12-25: CI pokazało, że bez telefonu awaryjnego znika całe ostrzeżenie „Czujesz gaz?”: `ContentVariables::text()` usuwa cały wiersz, w którym zmienna nie ma wartości. Zdanie z telefonem ma teraz własny wiersz, a test sprawdza ostrzeżenie z numerem i bez niego. Zostało: zielone CI, przegląd, odbiór.
- 2026-12-25 (w PR wydania 0.1.2): PR 157 zatwierdzony i scalony przez właściciela (`306e9c4`). Migracja sprawdzona na treściach startowych z `main`: wynik identyczny ze świeżą bazą. Po wdrożeniu zostaje przejrzenie tekstów zmienionych w panelu oraz pytania o czujnik w reduktorze i model ogrzewania.
