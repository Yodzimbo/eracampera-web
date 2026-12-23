#!/usr/bin/env bash
# Wydanie wersji (spec .ai/specs/implemented/2026-12-22-akcja-wydawnicza.md, instrukcja docs/wydania.md).
# Ten sam skrypt podbija wersję w wydaniowym PR i sprawdza ją w workflow „Wydanie”.
#
# Użycie (z katalogu repozytorium):
#   bash .github/scripts/release.sh next  <patch|minor|major|własny> [X.Y.Z]  # wersja docelowa od ostatniego taga vX.Y.Z
#   bash .github/scripts/release.sh bump  <patch|minor|major|własny> [X.Y.Z]  # jak next, i wpisuje ją do package.json/package-lock.json
#   bash .github/scripts/release.sh check <X.Y.Z>   # wersja w plikach npm i wpis „# X.Y.Z (RRRR-MM-DD)” w CHANGELOG.md
#   bash .github/scripts/release.sh notes <X.Y.Z>   # treść wpisu z CHANGELOG.md bez nagłówka (opis Release)
#   bash .github/scripts/release.sh ci    <sha>     # wymagane sprawdzenia gałęzi main zielone na commicie (gh, GH_TOKEN)
# Polskie cudzysłowy „…” w komunikatach są celowe, a skrypt node w apostrofach nie ma czego rozwijać.
# shellcheck disable=SC1111,SC2016
set -euo pipefail

# Bez zer wiodących (01.2.3), których npm nie przyjmie jako wersji.
semver='^(0|[1-9][0-9]*)\.(0|[1-9][0-9]*)\.(0|[1-9][0-9]*)$'

fail() {
    echo "Odmowa: $*" >&2
    exit 1
}

cd "$(git rev-parse --show-toplevel)"

# Najwyższy tag vX.Y.Z albo 0.0.0, gdy żadnego nie ma.
latest_version() {
    local latest
    latest=$(git tag --list 'v*' | sed -n 's/^v\([0-9][0-9]*\.[0-9][0-9]*\.[0-9][0-9]*\)$/\1/p' | sort -V | tail -n 1)
    echo "${latest:-0.0.0}"
}

next_version() {
    local kind="${1:-}" custom="${2:-}" last major minor patch target
    last=$(latest_version)
    IFS=. read -r major minor patch <<<"$last"

    case "$kind" in
        patch | minor | major)
            [ -z "$custom" ] || fail "numer „$custom” podaje się tylko z rodzajem „własny”."
            case "$kind" in
                patch) target="$major.$minor.$((patch + 1))" ;;
                minor) target="$major.$((minor + 1)).0" ;;
                major) target="$((major + 1)).0.0" ;;
            esac
            ;;
        własny)
            [[ "$custom" =~ $semver ]] || fail "własny numer musi mieć postać X.Y.Z (podano: „$custom”)."
            target="$custom"
            ;;
        *) fail "rodzaj podbicia to patch, minor, major albo własny (podano: „$kind”)." ;;
    esac

    if git rev-parse -q --verify "refs/tags/v$target" >/dev/null; then
        fail "tag v$target już istnieje."
    fi
    if [ "$(printf '%s\n%s\n' "$last" "$target" | sort -V | tail -n 1)" != "$target" ] || [ "$last" = "$target" ]; then
        fail "wersja $target nie jest wyższa od ostatniej ($last)."
    fi

    echo "$target"
}

# package.json i package-lock.json aplikacji; prototypes/ to makiety z własnym przełącznikiem modułów, bez wersji.
version_files() {
    git ls-files -- 'package.json' '*/package.json' 'package-lock.json' '*/package-lock.json' | grep -v '^prototypes/' || true
}

require_version() {
    [[ "${1:-}" =~ $semver ]] || fail "wersja musi mieć postać X.Y.Z (podano: „${1:-}”)."
}

changelog_entry() {
    local version="$1"
    [ -f CHANGELOG.md ] || fail "brak pliku CHANGELOG.md."
    awk -v heading="# $version (" '
        index($0, heading) == 1 && $0 ~ /^# [0-9.]+ \([0-9][0-9][0-9][0-9]-[0-9][0-9]-[0-9][0-9]\)$/ { found = 1; inside = 1; next }
        inside && /^# / { inside = 0 }
        inside { print }
        END { if (!found) exit 3 }
    ' CHANGELOG.md
}

command="${1:-}"
shift || true

case "$command" in
    next)
        next_version "$@"
        ;;
    bump)
        target=$(next_version "$@")
        for file in $(version_files | grep -E '(^|/)package\.json$'); do
            (cd "$(dirname "$file")" && npm version "$target" --no-git-tag-version --ignore-scripts --allow-same-version >/dev/null)
        done
        echo "$target"
        ;;
    check)
        require_version "${1:-}"
        version="$1"
        files=$(version_files)
        [ -n "$files" ] || fail "brak package.json w repozytorium."
        for file in $files; do
            node -e '
                const [file, version] = process.argv.slice(1);
                const data = JSON.parse(require("fs").readFileSync(file, "utf8"));
                const found = [data.version];
                if (file.endsWith("package-lock.json")) found.push((data.packages?.[""] ?? {}).version);
                if (found.some((value) => value !== version)) {
                    console.error(`Odmowa: ${file} ma wersję ${found.map(String).join(" / ")}, a wydanie to ${version}. Podbij ją w wydaniowym PR: bash .github/scripts/release.sh bump …`);
                    process.exit(1);
                }
            ' "$file" "$version"
        done
        changelog_entry "$version" >/dev/null || fail "w CHANGELOG.md brakuje wpisu „# $version (RRRR-MM-DD)”."
        echo "Wersja $version zgodna w: $(echo "$files" | tr '\n' ' ')i CHANGELOG.md."
        ;;
    notes)
        require_version "${1:-}"
        entry=$(changelog_entry "$1") || fail "w CHANGELOG.md brakuje wpisu „# $1 (RRRR-MM-DD)”."
        # Bez pustych wierszy na początku i na końcu.
        entry=$(printf '%s\n' "$entry" | sed -e '/./,$!d')
        [ -n "$entry" ] || fail "wpis „# $1” w CHANGELOG.md jest pusty."
        printf '%s\n' "$entry"
        ;;
    ci)
        sha="${1:-}"
        [[ "$sha" =~ ^[0-9a-f]{40}$ ]] || fail "podaj pełny SHA commita (podano: „$sha”)."
        required=$(gh api 'repos/{owner}/{repo}/branches/main' --jq '[.protection.required_status_checks | (.contexts[]?), (.checks[]?.context)] | unique | .[]') ||
            fail "nie da się odczytać wymaganych sprawdzeń gałęzi main."
        [ -n "$required" ] || fail "gałąź main nie ma listy wymaganych sprawdzeń, więc nie wiadomo, co ma być zielone."
        runs=$(gh api --paginate "repos/{owner}/{repo}/commits/$sha/check-runs?per_page=100" \
            --jq '.check_runs[] | [(.id | tostring), .name, .status, (.conclusion // "")] | @tsv') ||
            fail "nie da się odczytać sprawdzeń commita $sha."
        problems=0
        while IFS= read -r name; do
            # Najnowszy przebieg o tej nazwie (ponowione zadanie ma większe id).
            latest=$(printf '%s\n' "$runs" | awk -F '\t' -v name="$name" '$2 == name' | sort -t "$(printf '\t')" -k1,1n | tail -n 1)
            status=$(printf '%s' "$latest" | cut -f3)
            conclusion=$(printf '%s' "$latest" | cut -f4)
            if [ -z "$latest" ]; then
                echo "„$name”: brak przebiegu na $sha." >&2
                problems=1
            elif [ "$status" != completed ] || [ "$conclusion" != success ]; then
                echo "„$name”: $status${conclusion:+ / $conclusion}." >&2
                problems=1
            fi
        done <<<"$required"
        [ "$problems" = 0 ] || fail "wymagane sprawdzenia na $sha nie są zielone."
        echo "Wymagane sprawdzenia zielone na $sha: $(echo "$required" | paste -sd ',' | sed 's/,/, /g')."
        ;;
    *)
        fail "polecenie to next, bump, check, notes albo ci (podano: „$command”)."
        ;;
esac
