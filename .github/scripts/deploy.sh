#!/usr/bin/env bash
# Wdrożenie wersji z taga na serwer przez SSH i rsync (instrukcja docs/wdrozenie.md).
# Buduje paczkę lokalnie z taga (vendor bez dev, public/build), wysyła ją rsynkiem
# i na serwerze uruchamia migracje. Strona jest w tym czasie w trybie przerwy.
#
# Użycie (z katalogu repozytorium):
#   bash .github/scripts/deploy.sh <tag> [--seed] [--dry-run]
#     --seed     pierwsze wdrożenie: treści startowe z seederów (raz, nie przy kolejnych wersjach)
#     --dry-run  buduje paczkę i pokazuje, co rsync by zmienił; niczego nie zmienia na serwerze
#
# Ustawienia (nie trzymamy ich w repozytorium):
#   DEPLOY_TARGET  użytkownik@host (wymagane)
#   DEPLOY_SSH     ssh bez hosta, np. "ssh -i $HOME/.config/eracampera-deploy/klucz -o IdentitiesOnly=yes -p 22222"
#                  (słowa dzielone na spacjach, bez cudzysłowów: ścieżki w nim nie mogą mieć spacji)
#   DEPLOY_PATH    katalog aplikacji względem katalogu domowego na serwerze (domyślnie public_html/eracampera)
#   DEPLOY_PHP     PHP w nieinteraktywnej sesji SSH (domyślnie php; na home.pl /usr/local/bin/php)
#   DEPLOY_CONFIG  plik z tymi zmiennymi (domyślnie ~/.config/eracampera-deploy/deploy.conf, jeśli istnieje)
# Polskie cudzysłowy „…” w komunikatach są celowe.
# shellcheck disable=SC1111
set -Eeuo pipefail

fail() {
    echo "Odmowa: $*" >&2
    exit 1
}

usage() {
    fail "użycie: bash .github/scripts/deploy.sh <tag> [--seed] [--dry-run]"
}

tag=""
seed=0
dry_run=0
for argument in "$@"; do
    case "$argument" in
        --seed) seed=1 ;;
        --dry-run) dry_run=1 ;;
        -*) usage ;;
        *)
            [[ -z "$tag" ]] || usage
            tag="$argument"
            ;;
    esac
done
[[ -n "$tag" ]] || usage

config="${DEPLOY_CONFIG:-$HOME/.config/eracampera-deploy/deploy.conf}"
if [[ -f "$config" ]]; then
    # shellcheck disable=SC1090
    source "$config"
fi
[[ -n "${DEPLOY_TARGET:-}" ]] || fail "brak DEPLOY_TARGET (użytkownik@host), zob. docs/wdrozenie.md"
ssh_command="${DEPLOY_SSH:-ssh}"
# Polecenie ssh z opcjami: słowa bez rozwijania wzorców (`*`, `?`), tak jak dzieli je rsync dla -e.
read -r -a ssh_words <<<"$ssh_command"
app_path="${DEPLOY_PATH:-public_html/eracampera}"
# Ścieżka idzie do powłoki serwera, więc jest cytowana.
printf -v remote_path '%q' "$app_path"
php="${DEPLOY_PHP:-php}"

repository="$(git rev-parse --show-toplevel)"
git -C "$repository" rev-parse -q --verify "refs/tags/${tag}^{commit}" >/dev/null || fail "nie ma taga „${tag}”"

# Seedery treści startowych w kolejności z DatabaseSeeder (bez konta obsługi, które zakłada się ręcznie).
seeders=(SeasonSeeder IncludedItemSeeder AddonSeeder FaqItemSeeder HandbookChapterSeeder
    CompanySettingsSeeder RentalTermsSeeder CamperSeeder PageSeeder)

# Na serwer nie idą: kod pomocniczy repozytorium, testy, dokumentacja, narzędzia deweloperskie, zależności npm,
# konfiguracja środowiska i storage serwera (wykluczone nie są też kasowane przez --delete-after).
# Z prototypów idą tylko zdjęcia zastępcze, które czytają seedery kamperów i stron.
filters=(
    --exclude=/.git --exclude=/node_modules --exclude=/tests --exclude=/docs
    --exclude=/.ai --exclude=/.agents --exclude=/.claude --exclude=/.codex --exclude=/.github
    --exclude='/.env*' --exclude=/storage --exclude=/public/storage --exclude=/public/hot
    --exclude='*.md' --exclude=/skills-lock.json --exclude=/.mcp.json --exclude=/boost.json
    --exclude=/compose.yaml --exclude=/docker --exclude=/phpunit.xml --exclude=/phpstan.neon
    --include=/prototypes/ --include=/prototypes/makiety/ --include='/prototypes/makiety/foto/***'
    --exclude='/prototypes/**'
)

remote() {
    "${ssh_words[@]}" "$DEPLOY_TARGET" "cd ${remote_path} && $*"
}

build="$(mktemp -d)"
trap 'rm -rf "$build"' EXIT
# rsync -a przenosi prawa katalogu źródłowego na katalog aplikacji, a mktemp -d daje 700:
# serwer WWW działający jako inny użytkownik nie przeszedłby przez katalog aplikacji.
chmod 755 "$build"

echo "Buduję ${tag} w ${build}"
git -C "$repository" archive "$tag" | tar -x -C "$build"
(
    cd "$build"
    composer install --no-dev --optimize-autoloader --no-interaction --no-progress
    npm ci --no-audit --no-fund
    npm run build
)

if [[ "$dry_run" == 1 ]]; then
    echo "Próba bez zmian: co rsync zmieniłby w ${DEPLOY_TARGET}:${app_path}/"
    rsync -az --delete-after --dry-run --itemize-changes -e "$ssh_command" "${filters[@]}" \
        "${build}/" "${DEPLOY_TARGET}:${app_path}/"
    exit 0
fi

on_failure() {
    echo "Wdrożenie ${tag} przerwane. Jeśli strona jest w trybie przerwy, po naprawie uruchom na serwerze: cd ${remote_path} && ${php} artisan up" >&2
}
trap 'on_failure' ERR

echo "Tryb przerwy na czas wdrożenia"
remote "if [ -f artisan ]; then ${php} artisan down --retry=60; fi"

echo "Wysyłam ${tag} do ${DEPLOY_TARGET}:${app_path}/"
rsync -az --delete-after --stats -e "$ssh_command" "${filters[@]}" "${build}/" "${DEPLOY_TARGET}:${app_path}/"

echo "Migracje"
remote "mkdir -p storage/app/public storage/app/private storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs \
    && ln -sfn ../storage/app/public public/storage \
    && ${php} artisan migrate --force"

if [[ "$seed" == 1 ]]; then
    for seeder in "${seeders[@]}"; do
        echo "Seeder ${seeder}"
        remote "${php} artisan db:seed --class=${seeder} --force"
    done
fi

# Pliki z git archive mają datę commita, starszą niż skompilowane widoki: bez czyszczenia Blade ich nie przebuduje.
# Bez config:cache i optimize: PHP strony na home.pl widzi inne ścieżki niż PHP w SSH.
remote "${php} artisan view:clear && ${php} artisan up"
trap - ERR

echo "Braki z site:check (w demo oczekiwane, zob. docs/publikacja.md):"
remote "${php} artisan site:check" || true
echo "Wdrożono ${tag}."
