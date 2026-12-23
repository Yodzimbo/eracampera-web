#!/usr/bin/env bash
# Hook PreToolUse (Bash) przebiegu weekly-maintenance bez nadzoru (krok 25.8, D223, przegląd Codexem PR 138).
# Reguły uprawnień dopasowują tylko początek polecenia, więc `git push origin maintenance/x main`
# przeszłoby jako dozwolone i wypchnęło też main. Hook przepuszcza `git push` wyłącznie w jednej postaci:
#   git push [-u] origin maintenance/<nazwa>
#   git push origin dependabot/<nazwa> | HEAD:dependabot/<nazwa>
# jako całe, pojedyncze polecenie (bez łączenia, potoku, podstawienia, innych opcji i drugiego refspecu).
# Kod 2 blokuje polecenie; treść stderr trafia do modelu.
block() {
  echo "Zablokowane przez politykę przebiegu cotygodniowego: $1. Nie obchodź tego innym poleceniem; zapisz w podsumowaniu." >&2
  exit 2
}

command -v jq >/dev/null 2>&1 || block "brak jq, hook nie może sprawdzić polecenia"
cmd=$(jq -er '.tool_input.command | strings') || block "nieczytelne wejście hooka"

# Polecenia bez `git … push` hook przepuszcza dalej do reguł uprawnień.
case "$cmd" in
  *git*push*) ;;
  *) exit 0 ;;
esac

name='[A-Za-z0-9][A-Za-z0-9._/-]*'
if [[ "$cmd" =~ ^git\ push\ (-u\ )?origin\ maintenance/${name}$ ]] \
  || [[ "$cmd" =~ ^git\ push\ origin\ (HEAD:)?dependabot/${name}$ ]]; then
  case "$cmd" in
    *..*) block "ścieżka gałęzi z '..'" ;;
  esac
  exit 0
fi

block "git push tylko jako 'git push [-u] origin maintenance/<nazwa>' albo 'git push origin [HEAD:]dependabot/<nazwa>', jedno polecenie"
