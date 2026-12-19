#!/usr/bin/env bash
# Pilnuje instrukcji dla agentów (faza 10): długości plików AGENTS.md i wniosków oraz tras routera.
# Trasy: każda ścieżka w `...` w części pisanej przez nas (w głównym pliku do bloku Boost) musi istnieć.
# Pomija wzorce nazw (<...>, YYYY, *) i polecenia (ze spacją). Obok każdego AGENTS.md ma leżeć
# CLAUDE.md z samym importem `@AGENTS.md`. Uruchom: bash .github/scripts/agents-check.sh
set -u

root_lines_warn=120 root_lines_max=150   # nasza część głównego AGENTS.md (bez bloku Boost)
root_bytes_warn=24000 root_bytes_max=32768 # cały główny plik; Codex ucina instrukcje powyżej 32 KiB
unit_lines_warn=100 unit_lines_max=120   # AGENTS.md przy modułach
lessons_bytes_warn=16000 lessons_bytes_max=24000 # .ai/lessons.md czyta się przy każdym zadaniu

errors=0 warnings=0
fail() { echo "BŁĄD: $*"; errors=$((errors + 1)); }
warn() { echo "UWAGA: $*"; warnings=$((warnings + 1)); }

check_size() { # plik, wartość, ostrzeżenie, limit, jednostka
    if [ "$2" -gt "$4" ]; then fail "$1: $2 $5, limit $4"
    elif [ "$2" -gt "$3" ]; then warn "$1: $2 $5, ostrzeżenie od $3"
    fi
}

own_part() { # tekst pisany przez nas: w głównym pliku do bloku Boost, w pozostałych cały plik
    sed '/^<laravel-boost-guidelines>/,$d' "$1"
}

mapfile -t files < <(git ls-files --cached --others --exclude-standard -- '*AGENTS.md' | grep -v '^vendor/\|node_modules/')
[ "${#files[@]}" -gt 0 ] && [ -f AGENTS.md ] || { echo "Brak AGENTS.md, uruchom w katalogu repozytorium"; exit 2; }

for file in "${files[@]}"; do
    dir=$(dirname "$file")
    if [ "$file" = AGENTS.md ]; then
        check_size "$file (bez bloku Boost)" "$(own_part "$file" | wc -l)" $root_lines_warn $root_lines_max linii
        check_size "$file" "$(wc -c < "$file")" $root_bytes_warn $root_bytes_max bajtów
    else
        check_size "$file" "$(wc -l < "$file")" $unit_lines_warn $unit_lines_max linii
    fi

    claude="$dir/CLAUDE.md"
    if [ ! -f "$claude" ] || [ "$(cat "$claude")" != "@AGENTS.md" ]; then
        fail "$claude: ma zawierać tylko @AGENTS.md"
    fi

    while IFS= read -r ref; do
        case "$ref" in
            *' '* | *'<'* | *YYYY* | *'*'* | http*) continue ;;
        esac
        [[ "$ref" == */* || "$ref" =~ \.(md|php|json|sh|css|js|yml)$ ]] || continue
        path="${ref%%#*}"
        [ -e "$path" ] || fail "$file: trasa \`$ref\` nie istnieje"
    done < <(own_part "$file" | grep -o '`[^`]*`' | tr -d '`' | sort -u)
done

if [ -f .ai/lessons.md ]; then
    check_size .ai/lessons.md "$(wc -c < .ai/lessons.md)" $lessons_bytes_warn $lessons_bytes_max bajtów
fi

echo "Sprawdzono ${#files[@]} plików AGENTS.md: błędy $errors, uwagi $warnings."
[ "$errors" -eq 0 ]
