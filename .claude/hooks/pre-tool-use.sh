#!/usr/bin/env bash
# Hook PreToolUse dla narzędzia Bash (faza 09, wzór z kursu 02.04).
# Claude Code podaje na stdin JSON, a kod wyjścia decyduje o losie komendy:
#   0 – komenda przechodzi,
#   2 – komenda zablokowana, treść stderr trafia do modelu jako błąd narzędzia,
#   inny – błąd hooka, komenda PRZECHODZI, a komunikat widzi tylko człowiek.
# Hook łapie wybrane wzorce i nie jest kompletny: znane obejścia są w raporcie fazy 09.
block() {
  echo "Zablokowane przez politykę projektu: $1. Nie próbuj obejść tej blokady innymi komendami; zapytaj właściciela." >&2
  exit 2
}

# Błąd hooka nie może przepuszczać komendy: bez jq albo przy nieczytelnym wejściu blokujemy.
command -v jq >/dev/null 2>&1 || block "brak jq, hook nie może sprawdzić komendy"
input=$(cat)
cmd=$(printf '%s' "$input" | jq -er '.tool_input.command | strings') || block "nieczytelne wejście hooka"

# .env.example nie zawiera sekretów, a test-env.env (plik skilli) i process.env
# to nie odczyt pliku .env, więc wycinamy je przed sprawdzeniem wzmianek o .env.
# Wyjątek działa tylko w prostej komendzie: z potoku, podstawienia ($, `), łączenia
# komend, xargs albo eval dałoby się złożyć z tych nazw ścieżkę do prawdziwego .env.
without_templates=$cmd
case "$cmd" in
  *'|'*|*';'*|*'&'*|*'$'*|*'`'*|*'<('*|*xargs*|*eval*|*$'\n'*) ;;
  *)
    without_templates=${without_templates//.env.example/}
    without_templates=${without_templates//.env.template/}
    without_templates=${without_templates//test-env.env/}
    without_templates=${without_templates//process.env/}
    ;;
esac

case "$cmd" in
  *"curl"*"|"*"sh"*|*"wget"*"|"*"sh"*) block "pobieranie skryptu prosto do powłoki" ;;
  *"rm -rf"*|*"rm -fr"*|*"rm -r "*|*"rm -R "*) block "rekursywne usuwanie (rm -r)" ;;
  *"~/.ssh"*|*"~/.aws"*|*'$HOME/.ssh'*|*'$HOME/.aws'*|*"$HOME/.ssh"*|*"$HOME/.aws"*) block "dostęp do kluczy i poświadczeń" ;;
esac

case "$without_templates" in
  *".env"*) block "odczyt pliku .env" ;;
esac

exit 0
