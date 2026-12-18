#!/usr/bin/env bash
# Szuka w widokach, CSS i JS strony wartości spoza tokenów (docs/design/tokens.css), D127.
# Blokuje: kolory hex, rgb/hsl/oklch, klasy palety Tailwinda, white/black, rozmiary w [px].
# Dopuszcza: rozmiary układu w [rem], maile (resources/views/mail: klienci poczty nie czytają CSS),
# <meta name="theme-color"> (musi być wartością, nie zmienną). Uruchom: bash .github/scripts/tokens.sh
set -u

paths=(resources/views resources/css resources/js)
for path in "${paths[@]}"; do
    [ -d "$path" ] || { echo "Brak katalogu $path, popraw ścieżki"; exit 2; }
done

prefix='(bg|text|border(-[xytrblse])?|ring|outline|divide|decoration|fill|stroke|from|via|to|accent|caret|placeholder|shadow)'
palette='(slate|gray|zinc|neutral|stone|red|orange|amber|yellow|lime|green|emerald|teal|cyan|sky|blue|indigo|violet|purple|fuchsia|pink|rose)'
pattern="#[0-9a-fA-F]{3,8}\b|(rgba?|hsla?|oklch)\(|-\[[0-9.]+px\]|(^|[^-[:alnum:]_])${prefix}-${palette}-[0-9]{2,3}\b|(^|[^-[:alnum:]_])${prefix}-(white|black)\b"

status=0
found=$(grep -rnE "$pattern" "${paths[@]}" --include='*.php' --include='*.css' --include='*.js' --exclude-dir=mail) || status=$?
if [ "$status" -gt 1 ]; then
    echo "grep nie zadziałał, sprawdź ścieżki"
    exit 2
fi

found=$(printf '%s\n' "$found" | grep -v 'name="theme-color"' | grep -v '^$')
if [ -n "$found" ]; then
    printf '%s\n' "$found"
    echo
    echo "Znaleziono wartości spoza tokenów. Użyj tokenu z docs/design/tokeny.md albo rozmiaru w rem."
    exit 1
fi

echo "Brak wartości spoza tokenów."
