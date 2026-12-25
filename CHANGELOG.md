# 0.1.2 (2026-12-25)

## Najważniejsze
Teksty na stronie nie obiecują już jazdy z otwartym gazem ani zakresu polisy, których nikt nie potwierdził: Księga Pokładowa każe zakręcić gaz przed jazdą i mówi, co robić, gdy go czuć. Do tego poprawka bezpieczeństwa w zależnościach i drobne poprawki formularza zapytania. Migracja zmienia teksty w bazie i nie da się jej cofnąć (`UPGRADE_NOTES.md`).

## 🔒 Bezpieczeństwo
- 🔒 Poprawka luki SQL injection w `eloquent-power-joins` (4.3.6 → 4.4.1). (#153) *(@Yodzimbo)*
- 🔒 HSTS bez `includeSubDomains`, bo poddomeny na hostingu mogą nie mieć HTTPS, i poprawki po audycie tygodnia. (#136) *(@Yodzimbo)*
- 🔒 Audyt zależności w nocnych testach (fixes #92). (#154) *(@Yodzimbo)*

## 🐛 Poprawki
- 🐛 Teksty o gazie w czasie jazdy i o ubezpieczeniu zgodne z ustaleniami, także w bazie. (#157) *(@dulembaagata-cyber)*
- 🐛 Przycisk formularza od razu w swoim kolorze, bez przejścia z szarego przy wczytaniu (fixes #110). (#150) *(@Yodzimbo)*
- 🐛 Zdanie o mailu po wysłaniu zapytania nie obiecuje już, że mail na pewno dojdzie (fixes #101). (#140) *(@Yodzimbo)*
- 🐛 Rozmiar CSS niezależny od skompilowanych widoków i progi rozmiaru zasobów w CI (fixes #99). (#145) *(@Yodzimbo)*
- 🐛 Start środowiska QA bez mylących komunikatów o błędzie połączenia (fixes #71). (#152) *(@Yodzimbo)*

## 🛠️ Usprawnienia
- 🛠️ Wspólna polityka stałych list w panelu zamiast trzech kopii zakazu usuwania (fixes #135). (#151) *(@Yodzimbo)*
- 🛠️ Usunięty nieużywany stan fabryki `unverified`. (#134) *(@Yodzimbo)*

## 🧪 Testy
- 🧪 Bramka mutacyjna obejmuje formularz zapytania; żądanie bez adresu IP dostaje 503 (fixes #98). (#146) *(@Yodzimbo)*
- 🧪 Bramka mutacyjna obejmuje reguły pól formularza zapytania (fixes #148). (#149) *(@Yodzimbo)*
- 🧪 Scenariusz QA dla testu „dwa szybkie kliknięcia” w formularzu zapytania (fixes #141). (#143) *(@Yodzimbo)*
- 🧪 Scenariusze QA dla zmienionych testów przeglądarki (fixes #142). (#144) *(@Yodzimbo)*

## 📝 Specyfikacje i dokumentacja
- 📝 Krótki README ze zrzutami, szczegóły w `docs/uruchomienie.md`. (#119) *(@Yodzimbo)*
- 📝 Audyt wiedzy w repozytorium. (#124) *(@Yodzimbo)*
- 📝 Status specyfikacji to katalog. (#125) *(@Yodzimbo)*
- 📝 Specyfikacja zdania o mailu po wysłaniu zapytania (#101). (#126) *(@Yodzimbo)*
- 📝 Odświeżony blok Laravel Boost w `AGENTS.md`. (#129) *(@Yodzimbo)*
- 📝 Poprawki nieaktualnej dokumentacji po audycie tygodnia. (#133) *(@Yodzimbo)*
- 📝 Wnioski z `.ai/lessons.md` podzielone na tematy (fixes #132). (#137) *(@Yodzimbo)*
- 📝 Zakres bramki mutacyjnej w `AGENTS.md` i `ci.yml`. (#147) *(@Yodzimbo)*
- 📝 Zasady pracy współpracownika z prawem zapisu. (#156) *(@Yodzimbo)*

## 🚀 CI/CD i infrastruktura
- 🚀 Skrypt wdrożenia wersji z taga i opis procesu. (#118) *(@Yodzimbo)*
- 🚀 Dependabot co tydzień dla Composera, npm i akcji. (#120) *(@Yodzimbo)*
- 🚀 Workflow `weekly-maintenance` i `jscpd`. (#127) *(@Yodzimbo)*
- 🚀 Akcje i skrypty CI w `CODEOWNERS` i zasadzie 8. (#128) *(@Yodzimbo)*
- 🚀 Workflow agentów w `CODEOWNERS` i zasadzie 8. (#131) *(@Yodzimbo)*
- 🚀 Cotygodniowy timer systemd dla przeglądu utrzymaniowego. (#138) *(@Yodzimbo)*

## 📦 Zależności
- 📦 `shivammathur/setup-php` w nowszej wersji. (#121) *(@dependabot)*
- 📦 Drobne aktualizacje Composera, 3 pakiety. (#123) *(@dependabot)*
- 📦 Aktualizacja zależności Composera i npm w granicach wersji (fixes #79). (#155) *(@Yodzimbo)*

## 👥 Autorzy

- @Yodzimbo
- @dulembaagata-cyber

# 0.1.1 (2026-12-22)

## Najważniejsze
Dwie poprawki w panelu treści po odbiorze wersji 0.1.0 i pierwsze wydanie przez akcję GitHub Actions. Strona dla klientów się nie zmienia.

## 🐛 Poprawki
- 🐛 Kod odzyskiwania loguje do panelu po jednym kliknięciu „Potwierdź logowanie” (fixes #112). (#116) *(@Yodzimbo)*
- 🔒 Awatar obsługi w panelu rysowany lokalnie, bez wysyłania danych do ui-avatars.com (fixes #113). (#115) *(@Yodzimbo)*

## 🚀 CI/CD i infrastruktura
- 🚀 Ręczna akcja „Wydanie”: sprawdza wersję, `CHANGELOG.md` i wymagane sprawdzenia, potem tworzy tag i GitHub Release. (#114) *(@Yodzimbo)*

## 👥 Autorzy

- @Yodzimbo

# 0.1.0 (2026-12-22)

## Najważniejsze
Pierwsza wersja strony EraCampera, kompletna technicznie, przed publikacją. Klient przegląda kampery (lista, karta, porównanie), cennik i warunki, FAQ i Księgę Pokładową. Zapytanie z formularza trafia do Vanyard, a klient dostaje mail z potwierdzeniem. Obsługa zmienia treści w panelu. Strona działa bez sieci i można ją dodać do ekranu telefonu. Dane osobowe z zapytań znikają po 90 dniach, a `site:check` przed publikacją sprawdza ustawienia serwera.

## ✨ Funkcje
- ✨ Panel treści na PostgreSQL i wzorcowa funkcja: sezony i ceny edytowane w panelu. (#1) *(@Yodzimbo)*
- ✨ Polska strona 404 w wyglądzie EraCampery (fixes #7). (#10) *(@Yodzimbo)*
- ✨ Prosta strona główna z cenami sezonów (fixes #12). (#13) *(@Yodzimbo)*
- ✨ Nagłówek, menu na telefonie i stopka na wszystkich stronach (fixes #14). (#33) *(@Yodzimbo)*
- ✨ Dane firmy i warunki najmu w panelu, kontakt na każdej stronie (fixes #15). (#34) *(@Yodzimbo)*
- ✨ Kampery w panelu ze zdjęciami (fixes #16). (#35) *(@Yodzimbo)*
- ✨ Lista kamperów z dopasowaniem do potrzeb i powiększaniem rzutu (fixes #17). (#36) *(@Yodzimbo)*
- ✨ Karta kampera ze zdjęciami, układem wnętrza, wyposażeniem i ceną (fixes #18). (#37) *(@Yodzimbo)*
- ✨ Pełny cennik i warunki najmu (fixes #19). (#38) *(@Yodzimbo)*
- ✨ Strona zapytania i potwierdzenie wysłania (fixes #20). (#39) *(@Yodzimbo)*
- ✨ Formularz zapytania na karcie kampera (fixes #21). (#40) *(@Yodzimbo)*
- ✨ Zapytania z formularza trafiają do Vanyard, z ponawianiem po błędzie po stronie Vanyard (fixes #22). (#41) *(@Yodzimbo)*
- ✨ Maile o zapytaniu i usuwanie danych osobowych z zapytań po 90 dniach (fixes #23). (#42) *(@Yodzimbo)*
- ✨ Strony „Jak to działa”, „O nas” i „Kontakt” (fixes #24). (#43) *(@Yodzimbo)*
- ✨ FAQ: strona i pytania edytowane w panelu (fixes #25). (#44) *(@Yodzimbo)*
- ✨ Księga Pokładowa: strona i rozdziały edytowane w panelu (fixes #26). (#45) *(@Yodzimbo)*
- ✨ Treść podstron na całą szerokość strony. (#46) *(@Yodzimbo)*
- ✨ Strona główna jak w makiecie, z tekstami edytowanymi w panelu (fixes #11). (#47) *(@Yodzimbo)*
- ✨ Dokumenty prawne: strony, PDF umowy i panel ze statusem dokumentu (fixes #27). (#48) *(@Yodzimbo)*
- ✨ Porównanie kamperów z wyborem na liście i na karcie kampera (fixes #28). (#49) *(@Yodzimbo)*
- ✨ Strona działa bez sieci i można ją dodać jako ikonę na telefonie (fixes #29). (#50) *(@Yodzimbo)*
- ✨ Przygotowanie do publikacji: dane dla wyszukiwarek, logowanie do panelu z kodem z aplikacji, nagłówki bezpieczeństwa i polecenie `site:check` (fixes #30). (#51) *(@Yodzimbo)*
- ✨ Sekcja Instagram na stronie głównej (fixes #62). (#66) *(@Yodzimbo)*

## 🔒 Bezpieczeństwo
- 🔒 Testy granic dostępu, zasada trzech sprawdzeń i zasady prób bezpieczeństwa. (#93) *(@Yodzimbo)*
- 🔒 Dane klienta na stronie potwierdzenia widać tylko pod ważnym podpisem adresu (fixes #89). (#94) *(@Yodzimbo)*
- 🔒 Bramka „Testy mutacyjne” w CI na kodzie potwierdzenia zapytania. (#96) *(@Yodzimbo)*
- 🔒 Najwyżej 3 maile z potwierdzeniem na godzinę na jeden adres e-mail (fixes #90). (#100) *(@Yodzimbo)*
- 🔒 Skład modeli do pracy wielomodelowej i hooki `om-harness`. (#103) *(@Yodzimbo)*
- 🔒 `site:check` pilnuje HTTPS adresu Vanyard, rotacji logów i anonimizacji, a klient Vanyard nie wysyła danych bez HTTPS (fixes #91). (#104) *(@Yodzimbo)*

## 🐛 Poprawki
- 🔧 Ponowne `composer setup` nie zmienia klucza aplikacji (fixes #6). (#9) *(@Yodzimbo)*
- 🔧 Skrypt środowiska QA przebudowuje style po zmianie widoków i klas PHP (fixes #70). (#81) *(@Yodzimbo)*
- 🐛 Daty z linku do zapytania przechodzą te same reguły co formularz (fixes #83). (#84) *(@Yodzimbo)*
- 🔧 „Nocne testy” ruszają o 2:17 UTC, bo harmonogramy o pełnej godzinie GitHub opóźnia albo pomija. (#105) *(@Yodzimbo)*
- 🐛 Testy wysyłki do Vanyard: ponowienie po odpowiedzi 500, pusty identyfikator i ścisłe dekodowanie klucza (fixes #97). (#106) *(@Yodzimbo)*
- 🐛 Test dostępności mierzy kontrast bez przejść i animacji (fixes #65). (#108) *(@Yodzimbo)*
- 🖼️ Test pliku w panelu wysyła plik przez pole FilePond, bez wyścigu z jego startem (fixes #75). (#109) *(@Yodzimbo)*

## 🛠️ Usprawnienia
- 🛠️ Skille `open-mercato/skills` dla agentów. (#4) *(@Yodzimbo)*
- 🛠️ Usunięta nieużywana kolumna `seasons.dates_label`. (#52) *(@Yodzimbo)*
- 🛠️ Bezpieczeństwo pracy agentów: lista zakazów, hook i `CODEOWNERS`. (#59) *(@Yodzimbo)*
- 🛠️ Testy integracyjne: skill `om-integration-tests` dopasowany do projektu i cztery nowe scenariusze. (#69) *(@Yodzimbo)*
- 🛠️ Skrypty testów Composera z `--compact` (fixes #72). (#82) *(@Yodzimbo)*
- 🛠️ Skille `open-mercato/skills` zaktualizowane do `c8bc540`. (#95) *(@Yodzimbo)*

## 🧪 Testy
- 🧪 Środowisko testowe dla QA (`om-prepare-test-env`). (#63) *(@Yodzimbo)*
- 🧪 Środowisko testowe zatrzymuje też serwer i workery. (#64) *(@Yodzimbo)*

## 📝 Specyfikacje i dokumentacja
- 📝 Zamknięcie fundamentu repozytorium: dziennik i zasada ochrony `main`. (#3) *(@Yodzimbo)*
- 📝 Dokumenty procesu: SDLC, przegląd kodu, zgodność wsteczna. (#5) *(@Yodzimbo)*
- 📝 Skill `om-prepare-issue` dopasowany do projektu. (#8) *(@Yodzimbo)*
- 📝 `AGENTS.md` i README prowadzą do dokumentów procesu. (#32) *(@Yodzimbo)*
- 📝 Warstwa produktowa w SDLC, backlog i zasady działania w briefie. (#53) *(@Yodzimbo)*
- 📝 Katalog komponentów, sprawdzanie wartości spoza tokenów i test dostępności wszystkich stron. (#54) *(@Yodzimbo)*
- 📝 Zasady design systemu po teście agentem: klasy `qlink` i `list-row`, komponent `<x-inquiry-cta>`. (#55) *(@Yodzimbo)*
- 📝 Zasady design systemu po drugim teście agentem: link zmiany widoku, puste strony, listy. (#56) *(@Yodzimbo)*
- 📝 Specyfikacja przygotowania do publikacji przeniesiona do wdrożonych. (#57) *(@Yodzimbo)*
- 📝 Router zadań w `AGENTS.md` i check instrukcji agentów w CI. (#60) *(@Yodzimbo)*
- 📝 Specyfikacja sekcji Instagram na stronie głównej. (#61) *(@Yodzimbo)*
- 📝 Baza wiedzy QA po sesji odbioru PR 100. (#102) *(@Yodzimbo)*
- 📝 Specyfikacja #91 przeniesiona do wdrożonych, porządki po PR 104. (#107) *(@Yodzimbo)*

## 🚀 CI/CD i infrastruktura
- 🚀 CI: build, lint, testy z pokryciem i testy w przeglądarce. (#2) *(@Yodzimbo)*
- 🚀 Nocny przebieg wszystkich testów i workflow z checkiem. (#80) *(@Yodzimbo)*

## 👥 Autorzy

- @Yodzimbo
