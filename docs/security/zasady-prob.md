# Zasady prób bezpieczeństwa

Gdzie i jak wolno sprawdzać bezpieczeństwo strony. Dotyczy ludzi i agentów.

## Gdzie wolno

- Aktywne próby (wysyłanie spreparowanych żądań, wywołania z cudzego konta, skanery aktywne) tylko na lokalnej instancji z danymi syntetycznymi: `sh .ai/scripts/test-env-up.sh` albo testy Pest. Dane zmyślone, adresy w domenie `example.com`.
- Produkcja, wspólne środowiska i Vanyard: żadnych aktywnych prób. Błędy z produkcji czytamy tylko do odczytu.
- Granice dostępu sprawdzamy testami Pest według zasady o trzech sprawdzeniach (`tests/AGENTS.md`).

## Skany

- SAST (Semgrep CE): lokalnie przed PR-em, docelowo w CI.
- DAST (ZAP Baseline, tylko pasywny): lokalnie przed PR-em, na instancji z `test-env-up.sh`.
- Każdy skan ma zapisane, czego nie sprawdził (np. panel za kodem z aplikacji, logika biznesowa).

## Model zagrożeń i raporty

- Model zagrożeń i raporty skanów trzyma właściciel poza tym publicznym repozytorium. Do repozytorium trafiają tylko zasady, testy i poprawki.
- Model przeglądamy od nowa (skill `threat-model`) po: nowym punkcie wejścia (strona, formularz, trasa, API), zmianie logowania lub uprawnień, nowej integracji.
