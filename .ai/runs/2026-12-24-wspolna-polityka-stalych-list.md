# Wspólna polityka stałych list (#135)

Status: done

Cele: wydzielić powtórzony zakaz dodawania, usuwania i przestawiania z `LegalDocumentPolicy`, `PagePolicy` i `InquiryPolicy` (klony jscpd z przeglądu utrzymaniowego 2026-12-23, PR 134) bez zmiany zachowania polityk. W tym PR także wpisy zamykające dzienniki #148 i #110.

Specyfikacja: brak (refaktor jednego obszaru, zakres w zgłoszeniu).

- 2026-12-24: klasa pośrednia `FixedListPolicy extends StaffPolicy` (`create`, `delete`, `deleteAny`, `reorder` zwracają `false`); `LegalDocumentPolicy` i `PagePolicy` to puste podklasy z opisem, `InquiryPolicy` zostawia własne `update` (`false`) i `resend`. Klasa zamiast cechy, bo `InquiryPolicy` i tak nadpisuje metody, a dziedziczenie po `StaffPolicy` już jest wzorcem. `RentalTermsPolicy` i `CompanySettingsPolicy` sprawdzone: nie dziedziczą po `StaffPolicy`, mają typowane rekordy (`RentalTerms`, `CompanySettings`) i jscpd ich nie zgłasza, więc zostają (przejście na `FixedListPolicy` wymagałoby `Model` zamiast typu rekordu). Zdanie o `FixedListPolicy` w `.ai/specs/engineering-standards.md` § 2. Testy bez zmian. Bramka: `composer lint` OK, `tokens.sh` OK, `npm run build` OK, `composer coverage` 873 testy, 100,0%, `composer test:browser` 305/305 (polityki działają w panelu), `npm run duplicates` bez klonów w `app/Policies`. Zostało: PR, przegląd, scalenie.
- 2026-12-24 (zamknięcie): PR 151 scalony `75f21dc` (squash, wyjątek administratora, D239), CI 7/7. Codex APPROVE bez uwag. Gałąź usunięta. Nic nie zostało.
