# Dependabot: cotygodniowe aktualizacje zależności

Status: in-progress

Cele: `.github/dependabot.yml` dla `composer`, `npm` i `github-actions` (wejście do fazy 25; krok 14.9 pominięty, Dependabot miał wrócić w fazie 25). Bez specyfikacji: zmiana jednego pliku konfiguracji. Zakres i częstotliwość wybrał właściciel (czat 23.12).

- 2026-12-23: konfiguracja tygodniowa (poniedziałek 6:00, Europe/Warsaw), etykieta `dependencies`, prefiksy `build(deps)` i `ci(deps)`. Minor i patch grupowane w jeden PR na ekosystem, wersje główne osobno; akcje jednym PR-em. `github-actions` obejmuje też akcję złożoną `.github/actions/setup` (sam `/` czyta tylko `.github/workflows/`). Plik przechodzi schemat `dependabot-2.0` ze SchemaStore. Tytuły PR-ów Dependabota będą po angielsku (SDLC zasada 7 tego nie obejmie). Zostało: przegląd, zgoda na scalenie, pierwszy przebieg Dependabota po scaleniu.
- 2026-12-23 (przegląd PR 120, minor): PR-y z grupy `akcje` zmieniają `.github/workflows/`, więc podlegają zasadzie 8 (przegląd Codexem przed scaleniem). Dopisane w komentarzu konfiguracji i w opisie PR. Zostało: CI, zgoda na scalenie.
