#!/usr/bin/env bash
# Made with Open Code (AI) for the world
set -euo pipefail

HERE="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
if [ -d "$HERE/Contingent" ]; then
    APP="$HERE"
else
    APP="/usr/lib/open-code-contingent"
fi

CONFIG="${XDG_CONFIG_HOME:-${HOME}/.config}/open-code-contingent/settings.json"
read_value() {
    php -r '$d = json_decode(@file_get_contents($argv[1]), true); $v = isset($d[$argv[2]]) ? $d[$argv[2]] : $argv[3]; echo is_scalar($v) ? $v : $argv[3];' \
        "$CONFIG" "$1" "$2"
}

PORT="$(read_value port 8094)"
SECURITY="$(read_value security local)"
BIND="127.0.0.1"
if [ "$SECURITY" = "public" ]; then
    BIND="0.0.0.0"
fi

exec php -S "$BIND:$PORT" -t "$APP/Contingent" "$APP/Contingent/router.php"
