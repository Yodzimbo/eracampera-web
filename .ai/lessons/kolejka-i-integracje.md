# Kolejka, poczta i Vanyard

Wnioski o zadaniach w kolejce, wysyłce poczty i połączeniu z Vanyard. Przeniesione z `.ai/lessons.md` przy rotacji 2026-12-23 (#132); najnowsze na górze.

- 2026-12-17: `queue:work` w teście kończył się kodem 12, gdy cały zestaw z pokryciem przekroczył 128 MB, choć sam test przechodził. W testach podawaj `--memory`, bo limit liczy pamięć całego procesu.
- 2026-12-17: krótki limit czasu poczty uznawał przyjęty mail za błąd i wysyłał go znowu. Limity ustawiaj po kolei: dwa limity serwera < zadanie < `retry_after`, i sprawdź wolną odpowiedź, nie tylko odmowę.
- 2026-12-17: kolejka `sync` w testach wykonuje zadanie w środku zapisu, a na serwerze działa ono później. Testy mają `QUEUE_CONNECTION=database`; wysyłkę uruchamiaj w teście świadomie.
- 2026-12-17: Vanyard liczy znaki jak JavaScript (emoji to dwa), a PHP inaczej. Limit długości dla innego systemu licz jego sposobem i sprawdź emoji.
