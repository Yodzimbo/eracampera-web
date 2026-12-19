#!/bin/sh
# om-prepare-test-env: generated entrypoint (contract v2)
# regenerate with: om-prepare-test-env --regenerate
# history:
#   2026-12-19 generated: zatrzymuje serwer PHP i usuwa kontener bazy QA
#   2026-12-19 repair: PID z deskryptora bez spacji na końcu i zatrzymanie workerów (serwery zostawały po restarcie)
#
# Zatrzymuje tylko to, co uruchomił test-env-up.sh: proces z deskryptora i kontener
# eracampera-web-qa-postgres. Bezpieczne przy ponownym uruchomieniu. Uruchom: sh .ai/scripts/test-env-down.sh
set -eu

PG_CONTAINER="eracampera-web-qa-postgres"
ROOT=$(cd "$(dirname "$0")/../.." && pwd)
cd "$ROOT"
DESCRIPTOR=".ai/qa/test-env.json"
QUIET=0
[ "${1:-}" = "--quiet" ] && QUIET=1

json_get() { sed -n "s/.*\"$1\": *\"\{0,1\}\([^\",}]*\)\"\{0,1\}.*/\1/p" "$2" | head -1 | sed "s/ *$//"; }

if [ -f "$DESCRIPTOR" ] && [ "$(json_get startedByThisRepo "$DESCRIPTOR")" = true ]; then
  pid=$(json_get pid "$DESCRIPTOR")
  if [ -n "$pid" ] && kill -0 "$pid" 2>/dev/null \
     && tr '\0' ' ' 2>/dev/null < "/proc/$pid/cmdline" | grep -q 'Foundation/resources/server.php'; then
    pkill -P "$pid" 2>/dev/null || true   # workery PHP_CLI_SERVER_WORKERS
    kill "$pid" 2>/dev/null || true
  fi
  sed -i 's/"status": "running"/"status": "stopped"/' "$DESCRIPTOR"
fi
docker rm -f "$PG_CONTAINER" >/dev/null 2>&1 || true
[ "$QUIET" = 1 ] || echo "TEST_ENV_STATUS=stopped"
