#!/usr/bin/env bash
# Pest liczy mutanta z przekroczonym czasem jako zabitego, więc --min=100 przepuściłby mutanta,
# którego żaden test nie zabił. Ten skrypt oblewa przebieg `composer test:mutate` z jakimkolwiek timeoutem (faza 17).
# Użycie: bash .github/scripts/mutation-timeouts.sh <plik z wyjściem composer test:mutate>
set -euo pipefail

log="${1:?Podaj plik z wyjściem composer test:mutate}"

if ! grep -Eq 'Mutations:' "$log"; then
    echo "Brak podsumowania mutacji w $log: przebieg się nie odbył." >&2
    exit 1
fi

if grep -Eq '[0-9]+ timeout' "$log"; then
    echo "Mutanty z przekroczonym czasem (Pest liczy je jako zabite):" >&2
    grep -E 'TIMEOUT|[0-9]+ timeout' "$log" >&2
    exit 1
fi

echo "Testy mutacyjne bez przekroczonego czasu."
