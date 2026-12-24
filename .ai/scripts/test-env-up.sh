#!/bin/sh
# om-prepare-test-env: generated entrypoint (contract v2)
# regenerate with: om-prepare-test-env --regenerate
# history:
#   2026-12-19 generated: jednorazowy PostgreSQL w kontenerze + serwer PHP na wolnym porcie
#              (cold z budowaniem ok. 65 s, cold bez budowania 3 s, przebudowa po zmianie CSS 10 s, warm 0 s)
#   2026-12-19 repair: PID z deskryptora bez spacji (reuse i down go nie widziały), przy błędzie zatrzymanie też workerów
#   2026-12-19 repair: serwer PHP startuje z public/ (500: server.php szukał index.php w katalogu repo); sprzątanie kontenera przy błędzie startu
#   2026-12-20 repair: BUILD_INPUTS obejmuje resources/views, app i docs/design/tokens.css (#70: nowa klasa
#              Tailwinda tylko w widoku nie trafiała do stylów środowiska QA, bo build się nie powtarzał)
#   2026-12-24 repair: sondy ponownego użycia i pętla czekania na serwer bez curl -S (#71: każdy start
#              wypisywał „curl: (7) Failed to connect … port 8765”, zanim serwer PHP wstał)
#
# Środowisko do QA i testów integracyjnych: osobna baza (nie dotyka bazy z docker-compose),
# migrate:fresh --seed (konto obsługi z DatabaseSeeder), kolejka bez workera, więc zapytania
# nie wychodzą do Vanyard, maile do logu. Uruchom: sh .ai/scripts/test-env-up.sh [--force] [--force-rebuild]
set -eu

# --- zmienne projektu --------------------------------------------------------
PG_IMAGE="postgres:17-alpine"            # ta sama wersja co docker-compose.yml
PG_CONTAINER="eracampera-web-qa-postgres"
PG_PORT_PREFERRED=55432
PG_DB="eracampera_qa"
PG_USER="eracampera_qa"
PG_PASSWORD="eracampera_qa"              # jednorazowa baza, tylko 127.0.0.1
APP_PORT_PREFERRED=8765
HEALTH_PATH="/"
DEEP_PATH="/admin/login"
STAFF_EMAIL="obsluga@example.com"        # konto z DatabaseSeeder (fabryka, hasło demo)
STAFF_PASSWORD_DEMO="password"
PREP_CHAIN="composer install --no-interaction --no-progress && npm install --ignore-scripts --no-audit --no-fund && npm run build"
# Tailwind 4 czyta klasy z widoków Blade i klas PHP (Filament), a app.css importuje tokens.css.
BUILD_INPUTS="composer.lock package.json package-lock.json vite.config.js resources/css resources/js resources/views app docs/design/tokens.css"
BUILD_ENV_VARS=""
ARTIFACTS="vendor/autoload.php public/build/manifest.json"
FRESH_DIRS="app bootstrap config database lang resources routes"
TEST_ENV_CACHE_TTL_SECONDS=${TEST_ENV_CACHE_TTL_SECONDS:-600}

# --- ścieżki -----------------------------------------------------------------
ROOT=$(cd "$(dirname "$0")/../.." && pwd)
cd "$ROOT"
QA_DIR=".ai/qa"
DESCRIPTOR="$QA_DIR/test-env.json"
BUILD_CACHE="$QA_DIR/test-env-build-cache.json"
CREDS_FILE="$QA_DIR/test-env.env"
LOCK_DIR="$QA_DIR/test-env.lock"
LOG_FILE="$QA_DIR/test-env-app.log"
mkdir -p "$QA_DIR"

FORCE=0 FORCE_REBUILD=0
for arg in "$@"; do
  case "$arg" in
    --force) FORCE=1 ;;
    --force-rebuild) FORCE_REBUILD=1; FORCE=1 ;;
    *) echo "Nieznana opcja: $arg" >&2; exit 2 ;;
  esac
done

now() { date -u +%FT%TZ; }
json_get() { sed -n "s/.*\"$1\": *\"\{0,1\}\([^\",}]*\)\"\{0,1\}.*/\1/p" "$2" | head -1 | sed "s/ *$//"; }

free_port() {
  if command -v python3 >/dev/null 2>&1; then
    python3 -c 'import socket;s=socket.socket();s.bind(("127.0.0.1",0));print(s.getsockname()[1]);s.close()'
  elif command -v node >/dev/null 2>&1; then
    node -e 's=require("net").createServer();s.listen(0,"127.0.0.1",()=>{console.log(s.address().port);s.close()})'
  else
    awk 'BEGIN{srand();print 20000+int(rand()*20000)}'
  fi
}
port_free() {
  if command -v ss >/dev/null 2>&1; then [ -z "$(ss -Hltn "sport = :$1" 2>/dev/null)" ]
  else ! curl -s -o /dev/null --max-time 1 "http://127.0.0.1:$1/" 2>/dev/null; fi
}
pick_port() { if port_free "$1"; then echo "$1"; else free_port; fi; }

# --- blokada: jeden start naraz -------------------------------------------------
release_lock() { rm -f "$LOCK_DIR/owner.json"; rmdir "$LOCK_DIR" 2>/dev/null || true; }
take_lock() {
  waited=0
  while ! mkdir "$LOCK_DIR" 2>/dev/null; do
    owner=$(json_get pid "$LOCK_DIR/owner.json" 2>/dev/null || true)
    if [ -z "$owner" ] || ! kill -0 "$owner" 2>/dev/null; then release_lock; continue; fi
    [ "$waited" -ge 300 ] && { echo "Blokada $LOCK_DIR zajęta przez PID $owner ponad 5 min" >&2; exit 1; }
    sleep 2; waited=$((waited + 2))
  done
  printf '{ "pid": %s, "source": "test-env-up.sh", "acquiredAt": "%s" }\n' "$$" "$(now)" > "$LOCK_DIR/owner.json"
  trap release_lock EXIT INT TERM
}
take_lock

print_result() {
  echo "TEST_ENV_STATUS=running"
  echo "TEST_ENV_BASE_URL=$1"
  echo "TEST_ENV_DESCRIPTOR=$DESCRIPTOR"
  echo "TEST_ENV_REUSED=$2"
  echo "BROWSER_PROVIDER=$(json_get provider "$DESCRIPTOR")"
  echo "BROWSER_INSTALLED=$( [ "$(json_get installed "$DESCRIPTOR")" = true ] && echo 1 || echo 0 )"
}

# --- ponowne użycie: podłącz się zamiast startować od nowa -----------------------
reusable() {
  [ -f "$DESCRIPTOR" ] && [ "$(json_get status "$DESCRIPTOR")" = running ] || return 1
  pid=$(json_get pid "$DESCRIPTOR"); url=$(json_get baseUrl "$DESCRIPTOR")
  [ -n "$pid" ] && kill -0 "$pid" 2>/dev/null || return 1
  docker inspect -f '{{.State.Running}}' "$PG_CONTAINER" 2>/dev/null | grep -q true || return 1
  # Sondy po cichu: niedziałające środowisko oznacza tylko nowy start, nie błąd (#71).
  curl -fs -o /dev/null --max-time 10 "$url$HEALTH_PATH" || return 1   # strona główna czyta bazę
  curl -fs -o /dev/null --max-time 10 "$url$DEEP_PATH" || return 1
  started=$(json_get startedAt "$DESCRIPTOR")
  age=$(( $(date -u +%s) - $(date -u -d "$started" +%s 2>/dev/null || echo 0) ))
  [ "$age" -le "$TEST_ENV_CACHE_TTL_SECONDS" ] || return 1
  [ -z "$(find $FRESH_DIRS -type f -newer "$DESCRIPTOR" 2>/dev/null | head -1)" ] || return 1
  return 0
}
if [ "$FORCE" = 0 ] && reusable; then
  print_result "$(json_get baseUrl "$DESCRIPTOR")" 1
  exit 0
fi
[ -f .ai/scripts/test-env-down.sh ] && sh .ai/scripts/test-env-down.sh --quiet || true

# --- build cache ----------------------------------------------------------------
fp_file() { stat -c '%s:%Y' "$1" 2>/dev/null || stat -f '%z:%m' "$1" 2>/dev/null; }
fingerprint() {
  {
    for p in $BUILD_INPUTS; do
      if [ -d "$p" ]; then find "$p" -type f ! -path '*/node_modules/*'
      elif [ -f "$p" ]; then echo "$p"; fi
    done | LC_ALL=C sort | while IFS= read -r f; do printf '%s:%s\n' "$f" "$(fp_file "$f")"; done
    for v in $BUILD_ENV_VARS; do eval "printf 'env:%s=%s\n' \"$v\" \"\${$v:-}\""; done
  } | cksum | awk '{print $1"-"$2}'
}
build_needed() {
  [ "$FORCE_REBUILD" = 1 ] && return 0
  [ -f "$BUILD_CACHE" ] || return 0
  [ "$(json_get sourceFingerprint "$BUILD_CACHE")" = "$(fingerprint)" ] || return 0
  [ "$(json_get projectRoot "$BUILD_CACHE")" = "$ROOT" ] || return 0
  for a in $ARTIFACTS; do [ -s "$a" ] || return 0; done
  return 1
}
REBUILT=0
if build_needed; then
  echo "Przygotowanie: $PREP_CHAIN" >&2
  sh -c "$PREP_CHAIN" >&2
  printf '{ "builtAt": "%s", "sourceFingerprint": "%s", "projectRoot": "%s", "artifactPaths": "%s" }\n' \
    "$(now)" "$(fingerprint)" "$ROOT" "$ARTIFACTS" > "$BUILD_CACHE"
  REBUILT=1
fi
if [ -f bootstrap/cache/config.php ]; then
  echo "bootstrap/cache/config.php istnieje: konfiguracja z cache zignoruje zmienne środowiska. Uruchom php artisan config:clear." >&2
  exit 1
fi
[ -e public/storage ] || php artisan storage:link >&2

# --- baza: jednorazowy kontener ----------------------------------------------------
PG_PORT=$(pick_port "$PG_PORT_PREFERRED")
docker run -d --rm --name "$PG_CONTAINER" -p "127.0.0.1:$PG_PORT:5432" \
  -e POSTGRES_USER="$PG_USER" -e POSTGRES_PASSWORD="$PG_PASSWORD" -e POSTGRES_DB="$PG_DB" \
  --tmpfs /var/lib/postgresql/data "$PG_IMAGE" >/dev/null
tries=0
until docker exec "$PG_CONTAINER" pg_isready -U "$PG_USER" -d "$PG_DB" -h 127.0.0.1 >/dev/null 2>&1; do
  tries=$((tries + 1)); [ "$tries" -ge 60 ] && { echo "PostgreSQL nie wstał w 60 s" >&2; exit 1; }
  sleep 1
done

fail() { echo "$1" >&2; [ -n "${APP_PID:-}" ] && { pkill -P "$APP_PID" 2>/dev/null; kill "$APP_PID" 2>/dev/null; }; docker rm -f "$PG_CONTAINER" >/dev/null 2>&1; exit 1; }
APP_PORT=$(pick_port "$APP_PORT_PREFERRED")
BASE_URL="http://127.0.0.1:$APP_PORT"
export APP_ENV=local APP_URL="$BASE_URL" DB_CONNECTION=pgsql DB_URL="" DB_HOST=127.0.0.1 DB_PORT="$PG_PORT" \
  DB_DATABASE="$PG_DB" DB_USERNAME="$PG_USER" DB_PASSWORD="$PG_PASSWORD" \
  QUEUE_CONNECTION=database MAIL_MAILER=log SESSION_DRIVER=file CACHE_STORE=file PHP_CLI_SERVER_WORKERS=4
php artisan migrate:fresh --seed --force --no-interaction >&2 || fail "Migracja albo seedery nie przeszły"

# --- aplikacja ------------------------------------------------------------------------
# server.php Laravela szuka index.php w bieżącym katalogu, więc serwer startuje z public/.
(cd public && exec nohup php -S "127.0.0.1:$APP_PORT" ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php) \
  > "$LOG_FILE" 2>&1 &
APP_PID=$!
tries=0
# Bez -S: zanim serwer wstanie, każda próba kończy się odmową połączenia, a to nie błąd (#71).
until curl -fs -o /dev/null --max-time 5 "$BASE_URL$HEALTH_PATH"; do
  tries=$((tries + 1)); [ "$tries" -ge 60 ] && fail "Aplikacja nie odpowiada pod $BASE_URL (log: $LOG_FILE)"
  kill -0 "$APP_PID" 2>/dev/null || fail "Serwer PHP się zatrzymał (log: $LOG_FILE)"
  sleep 1
done
curl -fsS -o /dev/null --max-time 10 "$BASE_URL$DEEP_PATH" || fail "Panel nie odpowiada pod $BASE_URL$DEEP_PATH"

# --- przeglądarka: stan sprawdzony przy generowaniu ----------------------------------------
BROWSER_BIN=$(command -v agent-browser 2>/dev/null || ls "${XDG_CACHE_HOME:-$HOME/.cache}"/agent-tools/agent-browser/v0.41.2/agent-browser-* 2>/dev/null | head -1 || true)
BROWSER_OK=false BROWSER_VERSION=unknown
if [ -n "$BROWSER_BIN" ] && [ -x "$BROWSER_BIN" ]; then
  BROWSER_OK=true; BROWSER_VERSION=$("$BROWSER_BIN" --version 2>/dev/null || echo unknown)
fi

# --- deskryptor i hasło demo (plik poza gitem) ----------------------------------------------
umask 077
printf 'TEST_STAFF_PASSWORD=%s\n' "$STAFF_PASSWORD_DEMO" > "$CREDS_FILE"
umask 022
RUN_ID="$(date -u +%Y%m%d%H%M%S)-$$"
cat > "$DESCRIPTOR" <<JSON
{
  "version": 1,
  "runId": "$RUN_ID",
  "status": "running",
  "mode": "ephemeral",
  "baseUrl": "$BASE_URL",
  "startedByThisRepo": true,
  "startScript": ".ai/scripts/test-env-up.sh",
  "stopScript": ".ai/scripts/test-env-down.sh",
  "app": { "startCommand": "php -S 127.0.0.1:$APP_PORT -t public (server.php Laravela)", "port": $APP_PORT, "healthPath": "$HEALTH_PATH", "pid": $APP_PID },
  "services": [
    { "type": "postgres", "host": "127.0.0.1", "port": $PG_PORT, "container": "$PG_CONTAINER", "env": { "DB_HOST": "127.0.0.1", "DB_PORT": "$PG_PORT", "DB_DATABASE": "$PG_DB", "DB_USERNAME": "$PG_USER" } }
  ],
  "credentials": [ { "role": "staff", "username": "$STAFF_EMAIL", "passwordEnv": "TEST_STAFF_PASSWORD", "loginUrl": "$BASE_URL/admin/login" } ],
  "credentialsFile": "$CREDS_FILE",
  "browser": { "provider": "agent-browser", "installed": $BROWSER_OK, "command": "$BROWSER_BIN", "version": "$BROWSER_VERSION", "descriptor": ".ai/browsers/agent-browser.md", "notes": "" },
  "testRunner": { "name": "pest-browser", "config": "tests/Pest.php (composer test:browser, własna baza testowa)" },
  "platform": "linux",
  "startedAt": "$(now)",
  "notes": "Baza tymczasowa (tmpfs) z migrate:fresh --seed: każdy start ma czyste dane. Kolejka bez workera: zapytania zostają w bazie, nic nie idzie do Vanyard. Maile w storage/logs. Log serwera: $LOG_FILE. Zatrzymanie: sh .ai/scripts/test-env-down.sh. Przebudowa zasobów: $( [ "$REBUILT" = 1 ] && echo tak || echo nie )."
}
JSON
print_result "$BASE_URL" 0
