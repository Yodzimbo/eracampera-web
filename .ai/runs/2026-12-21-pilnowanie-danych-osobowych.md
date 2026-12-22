# Pilnowanie danych osobowych w konfiguracji serwera (#91)

- **Cele:** `site:check` zgłasza adres Vanyard bez HTTPS, logi bez rotacji albo z retencją spoza 1–90 i zapytania, z których dane osobowe powinny już zniknąć; klient Vanyard nie wysyła na adres bez `https://`; harmonogram czyści `failed_jobs` po 90 dniach; test pilnuje, że błąd poczty nie zapisuje adresu klienta w logu ani w `failed_jobs`.
- **Specyfikacja:** `.ai/specs/implemented/2026-12-21-pilnowanie-danych-osobowych.md`
- **Sposób pracy:** faza 21, `/om-implement-feature-multi` (kod pisze Claude, rada: świeży Claude + Codex), stage bez commita.

Status: done

## Wpisy

2026-12-21. Specyfikacja po 4 rundach rady (wszystkie uwagi prawdziwe; runda 2 bez werdyktu z winy orkiestratora, zob. wniosek). Decyzje właściciela: odstępstwa 1–5 od #91 (alarm po danych, logi w `site:check` i dokumentacji, HTTPS także w trybie testowym, retencja 0 i ujemna zgłaszana, granicę 90 dni dla logów domyka cron `find … -mtime +86`), komentarz w `.env.example` dopisuje właściciel.
Kod: stałe `Inquiry::PERSONAL_DATA_KEEP_DAYS` i `ANONYMIZATION_GRACE_DAYS`, zakres `overdueForAnonymization()`, `HttpVanyardClient::isSecureEndpoint()`, punkty w `FindPublicationGaps`, `queue:prune-failed --hours=2160` o 3:00. Charakteryzacja przed zmianą: zgłoszenie szło pod `http://`, `site:check` przechodził z domyślnymi logami.
Pułapka: test W7 sprawdzony odwrotnie (wyjątek poczty przekazany jako `previous` → test pada na adresie w `failed_jobs`).
Bramka zielona (build, lint, tokeny, 777 testów, pokrycie 100%, mutacje 9/9), ręczne sprawdzenie `site:check` zgodne z promptem. Rada implementacji r1: Claude approve, Codex blocker o `.env.example` (krok właściciela); poprawione: test `https://` w środku adresu (regresja `str_contains` przechodziła), komunikat o liczbie plików, kod wyjścia w teście HTTPS wielkimi literami.
Zostaje: rada implementacji r2, stage; potem komentarz w `.env.example` (właściciel), PR z `risk-high` i notą „Zmiana niezgodna wstecznie”.

2026-12-21, przed PR. Rada implementacji r2 i r3: ostatnia runda Claude approve bez uwag, Codex tylko o komentarzu w przykładowej konfiguracji (dopisał właściciel). Bramka r3 zielona (780 testów, pokrycie 100%, mutacje 9/9).
Ocena uwag (faza 21.8): 38 prawdziwych, 1 halucynacja (Codex: przekierowanie HTTP; `withoutRedirecting()` był poza diffem, próba odwrotna na srv-4 to potwierdza). Delta zostaje w specyfikacji bez pliku capability (decyzja właściciela).
Ręczne przypadki (21.9): 21 przejść, 20 zgodnych; `LOG_STACK=stack` kończy się segfaultem samego Laravela przy zapisie do logu (poza zakresem, regułę pilnuje test konfiguracji). Klient na `http://` nie otwiera połączenia (nasłuch na gnieździe, kontrola z `https://`).
Zostaje: review PR i odbiór właściciela.

2026-12-22. Wpis zamykający, w PR porządkowym (decyzja właściciela D183). PR 104 scalony 21.12 (`284f523`) po odbiorze agenta na polecenie właściciela (komentarz „Odbiór PR 104: przeszedł”). `Status: done` stał tu już od PR 104, czyli przed review i odbiorem (nit z przeglądu); teraz zadanie jest skończone. Specyfikacja przeniesiona do `.ai/specs/implemented/`, pozostałe nity z przeglądu poprawione w tym samym PR; `"30.0"` dalej zgłaszane jako zła retencja (fałszywy alarm po bezpiecznej stronie, decyzja właściciela). Nic nie zostało w tym zadaniu.
