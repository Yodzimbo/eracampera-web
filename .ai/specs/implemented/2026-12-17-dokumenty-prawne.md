# Dokumenty prawne

- **Data:** 2026-12-17
- **Zgłoszenie:** #27
- **Kryteria:** s14-1 do s14-4, s17-5, s09-5, s03-17, s00-1, s00-4, s00-8; panel: `docs/design/mapa-witryny.md` § 4.9

## 📝 TLDR

Pięć dokumentów w panelu, każdy ze statusem „Projekt” albo „Zatwierdzony przez prawnika”. Klient widzi tylko zatwierdzone. Cztery są stronami, a wzór umowy to PDF do pobrania (D66).

## 📝 Strony

| Dokument | Adres |
|---|---|
| Ogólne warunki najmu | `/ogolne-warunki-najmu` |
| Wzór umowy najmu (PDF) | `/wzor-umowy-najmu`, link w `/ogolne-warunki-najmu#wzor-umowy` |
| Regulamin serwisu | `/regulamin` |
| Polityka prywatności | `/polityka-prywatnosci` |
| Polityka cookies | `/polityka-cookies` |

- Strona ma tytuł, „Obowiązuje od”, spis paragrafów i adres każdego paragrafu (`#par-1`).
- Projekt pod publicznym adresem zwraca 404.
- Wzór umowy widać i da się pobrać dopiero, gdy zatwierdzone są oba dokumenty: umowa i ogólne warunki najmu.
- Linki pojawiają się same po zatwierdzeniu: kolumna „Warunki” i dolny pasek w stopce, `/cennik#warunki`, zgoda w formularzu zapytania.

## 📝 Dane i panel

- Tabela `legal_documents`: `key` (z `LegalDocumentKey`), `title`, `content` (Markdown), `file_path`, `status`, `effective_from`, `reviewed_at`. Pięć wierszy bez treści tworzy migracja. Dokumentów nikt nie dodaje ani nie usuwa.
- PDF leży na dysku prywatnym, w katalogu `legal`.
- Zatwierdzenie wymaga treści (albo pliku), obu dat i potwierdzenia, że prawnik zatwierdził właśnie tę wersję. Potwierdzenie jest potrzebne przy każdym zapisie zatwierdzonego dokumentu.
- Nie da się zatwierdzić treści, w której zostały `__POLA__`, `{zmienne}`, notatki dla prawnika, warianty albo dopisek „PROJEKT”, ani zapisu, który strona pokazałaby inaczej (HTML, skreślenie, obrazek).
- Dodany PDF można tylko zastąpić nowym. Gdy pliku brakuje na dysku, klient widzi 404, a błąd jest w logu.
- Podgląd jest w panelu, po zalogowaniu. Projekt ma tam pasek „PROJEKT – nie publikować”.

## 📝 Risks & Impact Review

- **Treści dokumentów nie ma w repozytorium.** Obsługa wkleja je w panelu.
- **Zmiana zatwierdzonego dokumentu jest od razu widoczna.** Poprzednich wersji panel nie przechowuje, więc obsługa trzyma je poza stroną.
- **Liczby w dokumencie nie zmieniają się razem z cennikiem.** To celowe: zatwierdzonego tekstu nie wolno zmieniać bez prawnika. Po zmianie zasad najmu trzeba poprawić oba miejsca.
- **Mapa witryny i blokada startu bez polityki prywatności** powstają w #30.
- **Migracja** tylko dodaje tabelę. `down()` usuwa ją razem z treścią.

## 📝 Resolved assumptions

| Pytanie | Przyjęte | Dlaczego |
|---|---|---|
| Adres dokumentu jako pole w panelu | stały w kodzie | do dokumentów prowadzą linki ze strony i z umów |
| „Obowiązuje od” w przyszłości | dokument jest widoczny od razu, z datą | klient może poznać nowe zasady wcześniej |
| Szerokość tekstu | cała szerokość treści | `zasady-strony.md` § 5, decyzja z 2026-12-17 |
| Polityka prywatności w dolnym pasku stopki | tak, obok danych firmy | `mapa-witryny.md` § 2 |

## 📋 Implementation Plan

1. Tabela, model, polityka dostępu.
2. Strony, plik PDF i linki.
3. Panel z podglądem.
4. Testy.
