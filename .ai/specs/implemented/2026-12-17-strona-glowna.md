# Strona główna

- **Data:** 2026-12-17
- **Zgłoszenie:** #11
- **Kryteria:** s01-1 do s01-6, s00-1, s00-2, s00-4, s00-6, s00-8; panel: `docs/design/mapa-witryny.md` § 4.6

## 📝 TLDR

Pod `/` jest cały ekran s01 z prototypu: zdjęcie z tytułem, wstęp z kartą zapytania, kampery, cennik, cztery kroki, pierwszy raz kamperem, finał z drugą kartą. Teksty i zdjęcia obsługa zmienia w panelu („Strony” → „Strona główna”). Kolejność sekcji jest stała.

## 📝 Strona

- Kampery, ceny sezonów, kaucja i czas odpowiedzi pochodzą z panelu. Sekcja kamperów bez opublikowanych modeli znika razem z linkiem „Najpierw zobacz kampery”.
- Sekcja bez zdjęcia pokazuje sam tekst. Strona wygląda poprawnie także wtedy, gdy nie ma żadnego zdjęcia.
- Pasek kamperów jest wspólny z listą `/kampery` (`<x-camper-fleet>`).

## 📝 Szybki formularz

- Komponent Livewire `QuickInquiry`, dwa razy na stronie, z osobnymi identyfikatorami pól.
- To zwykły formularz z adresem `/zapytanie` i polami `od`, `do`, `osoby`. Livewire tylko sprawdza daty tymi samymi regułami co pełny formularz (`InquiryFields::dateRules()`). Gdy skrypt albo serwer nie odpowiada, przeglądarka i tak przechodzi do `/zapytanie`, gdzie wszystko jest sprawdzane od nowa.
- Błąd daty widać od razu po wyborze, pustą datę dopiero po kliknięciu przycisku (s01-3). Niczego nie zapisujemy ani nie wysyłamy (s01-4).

## 📝 Dane i panel

- Nowy rekord `home` w tabeli `pages`, z tekstami z prototypu i bez zdjęć. Dodaje go migracja.
- Tytuły sekcji, które niosą treść, są w panelu i są wymagane. Nazwa marki, H1, „Nasze kampery”, „Ile kosztuje wynajem?” i zdania formularza są stałe.
- Jeden przełącznik podpisuje zdjęcia „zdjęcie poglądowe”. Na początku jest włączony.

## 📝 Risks & Impact Review

- **Zdjęcia.** Zdjęcia z prototypu nie mają potwierdzonej licencji, więc w repozytorium są tylko obrazki zastępcze (`PageSeeder`, lokalnie i w testach). Na serwerze zdjęcia dodaje obsługa. Blokuje to publikację, nie kodowanie.
- **Tytuł na zdjęciu.** Ciemny tekst wymaga jasnego nieba. Panel mówi o tym przy polu zdjęcia.
- **Migracja** tylko dodaje rekord. `down()` usuwa go razem ze zmianami obsługi.

## 📝 Resolved assumptions

| Pytanie | Przyjęte | Dlaczego |
|---|---|---|
| Ruch z prototypu | zdjęcie główne przybliża się przy wejściu i zostaje w tyle przy przewijaniu, tytuł się wsuwa; sekcje niżej bez animacji | uwaga właściciela przy odbiorze, 2026-12-17 |
| Terminy i minimum dób przy cenach | zostają | tak jest w odebranej prostej wersji (#12) i w D45 |

## 📋 Implementation Plan

1. Rekord `home`, klucz strony, pola w panelu, zdjęcia zastępcze.
2. Szybki formularz.
3. Widok strony i wspólny pasek kamperów.
4. Testy i dokumenty.
