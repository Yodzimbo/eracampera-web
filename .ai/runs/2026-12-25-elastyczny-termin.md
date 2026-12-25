# Elastyczny termin w szybkim formularzu na stronie głównej

Status: in-progress

Cele: klient wybiera na stronie głównej, o ile dni może przesunąć termin, tak samo jak w pełnym formularzu (prośba właścicielki 2026-12-25).

Specyfikacja: brak (jedno pole).

- 2026-12-25: pole „Termin elastyczny” w obu kartach strony głównej (nie, ±1, ±3, ±7 dni), przekazywane do `/zapytanie` parametrem `elastycznie`. Lista opcji jest jedna, w `InquiryFields::flexibleDaysOptions()`. Układ w jednym rzędzie włącza się dopiero od 56rem, bo pole daty węższe niż 146 px ucina rok. Zostało: odbiór właścicielki.
