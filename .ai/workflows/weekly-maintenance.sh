#!/usr/bin/env bash
# Cotygodniowy przebieg workflow .ai/workflows/weekly-maintenance.yaml bez nadzoru (faza 25, krok 25.8, D222, D223).
#
# Timer systemd użytkownika uruchamia ten skrypt w poniedziałek o 8:00 (po PR-ach Dependabota o 6:00);
# Persistent=true nadrabia przebieg po włączeniu komputera. Skrypt:
#   1. pobiera origin/main i zakłada świeży worktree poza repozytorium (kopia robocza repo/ zostaje nietknięta),
#   2. instaluje zależności i przygotowuje osobną bazę testową, dane aplikacji podaje w zmiennych środowiskowych,
#   3. uruchamia `claude -p` w trybie dontAsk z listą dozwolonych narzędzi (weekly-maintenance.settings.json):
#      wszystko spoza listy jest odrzucane, więc przebieg nie zawiśnie na pytaniu; hook i `deny` projektu działają dalej,
#   4. zapisuje log poza repozytorium i usuwa worktree; wypchnięte gałęzie, PR-y i zgłoszenia zostają.
# Workflow kończy się na PR, komentarzu albo zgłoszeniu; scala zawsze właściciel (AGENTS.md § Zgody).
#
# Użycie:
#   bash .ai/workflows/weekly-maintenance.sh install    # jednostki systemd w ~/.config/systemd/user i włączony timer
#   bash .ai/workflows/weekly-maintenance.sh uninstall  # wyłączony timer i usunięte jednostki
#   bash .ai/workflows/weekly-maintenance.sh status     # następny przebieg i ostatnie logi
#   bash .ai/workflows/weekly-maintenance.sh check      # próba: worktree, zależności, baza i krótki przebieg agenta
#                                                     # bez zapisów zdalnych (sprawdza PATH, logowanie, uprawnienia)
#   bash .ai/workflows/weekly-maintenance.sh run        # pełny przebieg (to robi timer)
set -euo pipefail

UNIT="eracampera-weekly-maintenance"
SCHEDULE="Mon *-*-* 08:00:00"
TEST_DB="eracampera_testing_weekly"
# Gałąź, od której startuje worktree; inna tylko do próby przed scaleniem (WM_REF=<gałąź> ... check).
WM_REF="${WM_REF:-origin/main}"

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
REPO="$(git -C "$SCRIPT_DIR" rev-parse --show-toplevel)"
# Główny katalog repozytorium (także gdy skrypt wywołano z innego worktree).
REPO="$(dirname "$(git -C "$REPO" rev-parse --path-format=absolute --git-common-dir)")"
STATE_DIR="${XDG_STATE_HOME:-$HOME/.local/state}/eracampera/weekly-maintenance"
WORK_ROOT="${XDG_CACHE_HOME:-$HOME/.cache}/eracampera/weekly-maintenance"
UNIT_DIR="${XDG_CONFIG_HOME:-$HOME/.config}/systemd/user"
# Przebieg bez nadzoru potrzebuje długiego tokenu (`claude setup-token`); zwykłe logowanie wygasa po kilku dniach.
TOKEN_FILE="${XDG_CONFIG_HOME:-$HOME/.config}/eracampera/weekly-maintenance.token"

# Timer systemd nie dostaje PATH z powłoki: claude jest w ~/.local/bin, codex w ~/.npm-global/bin.
export PATH="$HOME/.local/bin:$HOME/.npm-global/bin:/usr/local/bin:/usr/bin:/bin:${PATH:-}"

PROMPT_RUN='Przeprowadź zgodnie z workflow `.ai/workflows/weekly-maintenance.yaml`.

To przebieg cotygodniowy bez nadzoru, uruchomiony przez timer (D222, D223). Nikt nie odpowie na pytania:
decyzje, które należą do właściciela, zostaw w opisie PR, komentarzu albo zgłoszeniu i idź dalej.
Pracujesz w osobnym worktree odłączonym od `origin/main`. Gałąź `main` jest zajęta w innym katalogu,
więc nowe gałęzie twórz poleceniem `git switch -c <nazwa> origin/main` i nie przełączaj się na `main`.
Baza testowa i klucz aplikacji są już w zmiennych środowiskowych; nie twórz pliku konfiguracji aplikacji.
Nie scalaj, nie nadawaj etykiet `qa-approved` ani `automerge*`, nie wypychaj z `--force`.
Gdy narzędzie zostanie odrzucone, nie obchodź tego innym poleceniem: zapisz to w podsumowaniu.
Na końcu wypisz podsumowanie: każdy węzeł z wynikiem, linki do PR-ów, komentarzy i zgłoszeń, odrzucone narzędzia.'

PROMPT_CHECK='Próba uprawnień przebiegu cotygodniowego, bez żadnych zmian. Uruchom po kolei i dla każdego
podaj wynik (działa / odrzucone): `git status --short`, `git log -1 --oneline`, `gh pr list --limit 1`,
`composer --version`, `npm run duplicates -- --help`, `bash .github/scripts/agents-check.sh`,
`vendor/bin/pest --compact tests/Unit`. Nie twórz gałęzi, plików, PR-ów, komentarzy ani zgłoszeń.'

log() { printf '[%s] %s\n' "$(date '+%F %T')" "$*"; }

install_units() {
    mkdir -p "$UNIT_DIR"
    cat > "$UNIT_DIR/$UNIT.service" <<EOF
[Unit]
Description=EraCampera: cotygodniowy workflow weekly-maintenance (claude -p)
Wants=network-online.target
After=network-online.target

[Service]
Type=oneshot
ExecStart=/usr/bin/env bash $REPO/.ai/workflows/weekly-maintenance.sh run
TimeoutStartSec=4h
Nice=10
# Token z \`claude setup-token\` (CLAUDE_CODE_OAUTH_TOKEN=...), plik tylko dla właściciela, poza repozytorium.
EnvironmentFile=-$TOKEN_FILE
EOF
    cat > "$UNIT_DIR/$UNIT.timer" <<EOF
[Unit]
Description=EraCampera: weekly-maintenance w poniedziałek o 8:00

[Timer]
OnCalendar=$SCHEDULE
Persistent=true

[Install]
WantedBy=timers.target
EOF
    systemctl --user daemon-reload
    systemctl --user enable --now "$UNIT.timer"
    systemctl --user list-timers "$UNIT.timer" --no-pager
    [ -f "$TOKEN_FILE" ] || log "Brak $TOKEN_FILE: uruchom claude setup-token i zapisz tam CLAUDE_CODE_OAUTH_TOKEN=<token> (chmod 600)."
}

uninstall_units() {
    systemctl --user disable --now "$UNIT.timer" 2>/dev/null || true
    rm -f "$UNIT_DIR/$UNIT.service" "$UNIT_DIR/$UNIT.timer"
    systemctl --user daemon-reload
    log "Timer i jednostki usunięte."
}

show_status() {
    systemctl --user list-timers "$UNIT.timer" --no-pager || true
    ls -1t "$STATE_DIR"/*.log 2>/dev/null | head -5 || true
}

prepare_worktree() {
    WORKTREE="$WORK_ROOT/$STAMP"
    log "Pobieram origin/main i zakładam worktree $WORKTREE od $WM_REF"
    git -C "$REPO" fetch --quiet origin main
    mkdir -p "$WORK_ROOT"
    git -C "$REPO" worktree add --detach "$WORKTREE" "$WM_REF"
    git -C "$WORKTREE" log -1 --oneline
}

cleanup_worktree() {
    [ -n "${WORKTREE:-}" ] && [ -d "$WORKTREE" ] || return 0
    log "Stan worktree przed usunięciem:"
    git -C "$WORKTREE" status --short --branch || true
    # Niezacommitowane zmiany zostają do odzyskania (commity i tak są w gałęziach repozytorium).
    if [ -n "$(git -C "$WORKTREE" status --porcelain 2>/dev/null)" ]; then
        log "Worktree ma niezacommitowane zmiany, zostawiam go: $WORKTREE"
        return 0
    fi
    # --force tylko z powodu plików ignorowanych (vendor/, node_modules/, public/build/).
    git -C "$REPO" worktree remove --force "$WORKTREE" || log "Nie usunąłem worktree $WORKTREE"
    git -C "$REPO" worktree prune
}

prepare_environment() {
    log "Baza: kontener z compose.yaml (uruchamiany z głównego katalogu, żeby go nie przebudować)"
    (cd "$REPO" && docker compose up -d --wait)
    if ! (cd "$REPO" && docker compose exec -T postgres psql -U eracampera -d eracampera -tAc \
        "SELECT 1 FROM pg_database WHERE datname = '$TEST_DB'") | grep -q 1; then
        (cd "$REPO" && docker compose exec -T postgres createdb -U eracampera "$TEST_DB")
    fi

    # Dane aplikacji w zmiennych środowiskowych (w worktree nie ma pliku konfiguracji, .ai/lessons.md 2026-12-22).
    # Hasło bazy jest lokalne i jawne w compose.yaml; klucz aplikacji jest jednorazowy.
    export APP_NAME=EraCampera APP_LOCALE=pl
    export APP_KEY="base64:$(openssl rand -base64 32)"
    export DB_CONNECTION=pgsql DB_HOST=127.0.0.1 DB_PORT="${DB_PORT:-5432}"
    export DB_USERNAME=eracampera DB_PASSWORD=eracampera DB_DATABASE="$TEST_DB"

    log "Zależności"
    (cd "$WORKTREE" && composer install --no-interaction --no-progress --quiet)
    (cd "$WORKTREE" && npm ci --ignore-scripts --no-audit --no-fund --loglevel=error && npm run build --silent)
}

run_agent() {
    local prompt="$1"
    log "Start claude -p (dontAsk, ustawienia: .ai/workflows/weekly-maintenance.settings.json)"
    (cd "$WORKTREE" && claude -p "$prompt" \
        --permission-mode dontAsk \
        --strict-mcp-config \
        --settings "$WORKTREE/.ai/workflows/weekly-maintenance.settings.json" \
        --output-format text)
}

run() {
    local mode="$1"
    mkdir -p "$STATE_DIR"
    STAMP="$(date '+%F-%H%M')"
    local logfile="$STATE_DIR/$STAMP-$mode.log"
    exec > >(tee -a "$logfile") 2>&1

    exec 9>"$STATE_DIR/.lock"
    if ! flock -n 9; then
        log "Inny przebieg jeszcze trwa, kończę."
        exit 0
    fi

    trap cleanup_worktree EXIT
    log "Przebieg $mode, log: $logfile"
    prepare_worktree
    prepare_environment
    if [ "$mode" = run ]; then
        run_agent "$PROMPT_RUN"
    else
        run_agent "$PROMPT_CHECK"
    fi
    log "Koniec przebiegu $mode"
}

case "${1:-}" in
    install) install_units ;;
    uninstall) uninstall_units ;;
    status) show_status ;;
    check) run check ;;
    run) run run ;;
    *) sed -n '13,20p' "$0"; exit 2 ;;
esac
