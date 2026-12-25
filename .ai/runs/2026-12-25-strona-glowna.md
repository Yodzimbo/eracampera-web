# Teksty strony głównej, Kamperów i „Jak to działa”

Status: in-progress

Cele: poprawki tekstów strony głównej zgłoszone przez właścicielkę 2026-12-25.

Specyfikacja: brak (zmiana tekstów).

- 2026-12-25: „wyposażenie kempingowe na start” → „na cały wyjazd”; migracja podmienia tylko pierwotne zdanie. Zostało: decyzja właścicielki o ramce zapytania i zdaniu o cenach brutto.
- 2026-12-25: krótsze cztery kroki. Krok może mieć sam tytuł: `ContentVariables::boxes()` chowa tylko pozycję, której zdania zniknęły z braku wartości, a panel nie wymaga tekstu w krokach strony głównej.
- 2026-12-25: zapytanie w dwóch krokach prosto z ramki na stronie głównej, nowe teksty ramki i „Podajemy ceny z VAT”. `QuickInquiry` dziedziczy po `InquiryForm`, więc zapis i limit są jedne. Nowe źródło `home_page`; do Vanyard dalej idzie `form_id` „zapytanie”, bo nowej wartości nikt tam nie potwierdził. Zostało: odbiór właścicielki.
- 2026-12-25: z ramki zniknęło „Nic nie płacisz i do niczego się nie zobowiązujesz.” (właścicielka).
- 2026-12-25: „Minimum” w cenniku, „Porównaj kampery” zamiast „Pomóżcie mi wybrać”, a „Jak to działa” ma te same 4 kroki co strona główna i część „Po powrocie”. Migracja przenosi obecne teksty kroków; adres `/zapytanie?pomoc=1` dalej działa. Zostało: PR i odbiór.
- 2026-12-25: po pierwszym CI (PR 159) z reguł dat zniknęło `bail`, a z listy elastycznych dni rzutowanie na tekst. Po połączeniu formularzy nic od nich nie zależało, więc testy mutacyjne ich nie zabijały (rzutowanie najpewniej jako `timeout`: tę listę pokazuje każdy test strony głównej). Zostało: zielone CI i odbiór.
