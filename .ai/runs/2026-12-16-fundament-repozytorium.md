# Fundament repozytorium

- **Cele:** zasady dla agentów, standardy inżynierskie, szkielet z Filamentem i PostgreSQL, sprawdzenia na GitHubie.
- **Specyfikacja:** `.ai/specs/engineering-standards.md` (powstanie w tym zadaniu)

Status: in-progress

## Wpisy

2026-12-16. Struktura `.ai/`, `AGENTS.md` i `CLAUDE.md` zamiast plików startowych Laravela. Zasady planowania, sprawdzania zmian i zapisywania wniosków dopisane na podstawie wskazówek Borisa Cherny'ego.
Decyzja: instrukcja instalacji Laravel Boost usunięta z `AGENTS.md`; Boost instalujemy razem z Filamentem, żeby dobrał zasady do zainstalowanych pakietów.
Zostało: standardy inżynierskie do zatwierdzenia, pakiety, PostgreSQL, CI.

2026-12-16. Standardy zatwierdzone. Doszły Filament, Livewire, Pest, Larastan, Boost, PostgreSQL w Dockerze i wzorcowy przykład `Season`: panel, uprawnienia, strona `/cennik`, testy.
Decyzje: jedna aplikacja bez monorepo. Prosty zapis w panelu nie ma osobnej akcji; akcje są dla operacji biznesowych, pierwsza będzie `SubmitInquiry`. Terminy sezonu to na razie tekst do wyświetlenia.
Do rozstrzygnięcia w specyfikacji formularza: formularz ma rozpoznać sezon po dacie (`s03.2`), więc potrzebne będą daty od–do, a tekst terminów trzeba będzie z nich wyprowadzić.
Zostało: sprawdzenia na GitHubie (CI), ochrona gałęzi `main`, nagłówek, stopka i pozostałe sekcje cennika w zadaniach z backlogu.
