# Fundament repozytorium

- **Cele:** zasady dla agentów, standardy inżynierskie, szkielet z Filamentem i PostgreSQL, sprawdzenia na GitHubie.
- **Specyfikacja:** `.ai/specs/engineering-standards.md` (zatwierdzona 2026-12-16)

Status: done

## Wpisy

2026-12-16. Struktura `.ai/`, `AGENTS.md` i `CLAUDE.md` zamiast plików startowych Laravela. Zasady planowania, sprawdzania zmian i zapisywania wniosków dopisane na podstawie wskazówek Borisa Cherny'ego.
Decyzja: instrukcja instalacji Laravel Boost usunięta z `AGENTS.md`; Boost instalujemy razem z Filamentem, żeby dobrał zasady do zainstalowanych pakietów.
Zostało: standardy inżynierskie do zatwierdzenia, pakiety, PostgreSQL, CI.

2026-12-16. Standardy zatwierdzone. Doszły Filament, Livewire, Pest, Larastan, Boost, PostgreSQL w Dockerze i wzorcowy przykład `Season`: panel, uprawnienia, strona `/cennik`, testy.
Decyzje: jedna aplikacja bez monorepo. Prosty zapis w panelu nie ma osobnej akcji; akcje są dla operacji biznesowych, pierwsza będzie `SubmitInquiry`. Terminy sezonu to na razie tekst do wyświetlenia.
Do rozstrzygnięcia w specyfikacji formularza: formularz ma rozpoznać sezon po dacie (`s03.2`), więc potrzebne będą daty od–do, a tekst terminów trzeba będzie z nich wyprowadzić.
Zostało: sprawdzenia na GitHubie (CI), ochrona gałęzi `main`, nagłówek, stopka i pozostałe sekcje cennika w zadaniach z backlogu.

2026-12-16. CI na GitHubie dla każdego PR: build, lint, testy z wymaganym pokryciem 100%, testy w przeglądarce. Baza z tego samego `compose.yaml` co lokalnie, zamiast testcontainers.
Pest podniesiony z 4 do 5: wtyczka przeglądarki w wersji 4 zostawiała po testach działające procesy.
Decyzja do potwierdzenia przy scaleniu: testy w przeglądarce piszemy w Pest (pod spodem Playwright), a nie w agent-browser.
Zostało: ochrona gałęzi `main` z wymaganymi sprawdzeniami.

2026-12-16. PR 1 i PR 2 scalone. Gałąź `main` jest chroniona: zmiany tylko przez PR z zielonymi `Build`, `Lint`, `Testy` i `Testy w przeglądarce`, także dla administratora; bez nadpisywania historii i usuwania gałęzi.
Decyzja właściciela: testy w przeglądarce w Pest z Playwrightem, baza z `compose.yaml`.
Sprawdzone na świeżym klonie z osobną bazą: instalacja, dane przykładowe, lint, testy z pokryciem 100%, testy w przeglądarce, start aplikacji.
Dalej: nowe zadania w CI trzeba dopisać do wymaganych sprawdzeń gałęzi `main`.
