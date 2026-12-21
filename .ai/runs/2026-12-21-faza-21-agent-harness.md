# Faza 21: konfiguracja harnessu wielomodelowego

- **Cele:** sekcja `agentHarness` w `.ai/agentic.config.json` ze składem ról z karty projektu (D180, D181): Claude jest hostem, orkiestratorem i implementatorem (wariant `multi`), Codex recenzuje. Hooki `om-harness` (blokada push i PR w trakcie runu, zamrożenie testów) i styl raportu rady w `.claude/`.
- **Specyfikacja:** brak, zmiana konfiguracji (krok 21.4 procesu). Zadanie, które przejdzie flow: #91.

Status: done

## Wpisy

2026-12-21. `om-setup-agent-harness --preset cross-model-jury`: z pięciu modeli zestawu gotowy tylko Codex (DeepSeek, Kimi, GLM, MiMo bez kluczy; właściciel nie chce dodatkowych kosztów). Codex `gpt-6-luna` (model z konfiguracji CLI), `xhigh`, timeout 20 min, `maxParallel` 1, `all-required` z Codexem. Profile: `standard`, `optimized`, `multi`, `multi-optimized`; bez `high-assurance` (wymaga recenzentów spoza rodziny workera). Próba review z pełną rubryką `om-code-review`: ✅ 19 s, znalazł podrzucony błąd, nic nie zmienił w katalogu.
Pułapka: `guard.mjs` z upstreamu rozpoznaje katalog spoza repozytorium po angielskim „not a git repository”; z polskim gitem blokował każdą komendę w karcie projektu. Lokalna kopia woła gita z `LC_ALL=C` (komentarz w pliku). Przy aktualizacji skilli nie nadpisywać tej linii.
Zostaje: flow `/om-implement-feature-multi` na #91 (krok 21.7).
