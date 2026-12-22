# Test PDF umowy w panelu czasem czeka 15 s na „Przesłano” (#75)

Status: done
Zgłoszenie: #75 (milestone 0.1.0, faza 22, krok 22.4); ta sama przyczyna co porażka `LegalDocumentTest` w CI PR 106 (krok 22.12)
Specyfikacja: brak (poprawka testów jednego obszaru)

## Cele

- Ustalić z przebiegów CI, dlaczego „obsługa dodaje w panelu PDF umowy i zatwierdza go” czasem pada po ok. 15 s.
- Poprawka u przyczyny, bez ponowień w teście i bez podnoszenia `pest()->browser()->timeout()`.

## Dziennik

- 2026-12-22: przyczyna to wyścig `attach()` z startem FilePond, nie czas generowania PDF (test niczego nie generuje, wysyła 30-bajtowy plik). 6 porażek w CI (18.12 ×2, 21.12 ×3, 22.12), zawsze ten sam test, zawsze `assertSee('Przesłano')` po 15,4–15,6 s; zrzut z CI pokazuje pusty FilePond bez pozycji i bez błędu wysyłki. Nocne testy: 2 przebiegi, oba zielone. FilePond startuje dopiero po odpowiedzi `getUploadedFiles` i wtedy usuwa pierwotne pole `input[type=file]`; Playwright w `setInputFiles` najpierw znajduje pole, potem w osobnym kroku ustawia plik, więc podmiana pomiędzy zostawia plik w usuniętym polu. Sonda (usunięta) z pauzą przed `attach()` 15–24 ms: stary selektor gubi plik w 18 z 33 prób, selektor pola FilePond w 0 z 41 (pauza 0–40 ms). Poprawka: `panelFileInput()` w `tests/Pest.php` celuje w `input.filepond--browser`, które powstaje dopiero po starcie FilePond, więc `attach()` na nie czeka; ten sam wyścig miał `CampersPanelTest` (zdjęcie kampera). Test `tests/Unit/BrowserFileUploadTest.php` pilnuje, żeby `attach()` w testach przeglądarki szło tylko przez `panelFileInput()`. Zostało: przegląd i scalenie przez właściciela.
