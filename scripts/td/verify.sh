#!/usr/bin/env bash
# Existing local Sail services only. Never target a remote Docker engine.
set -euo pipefail
cd "$(dirname "$0")/../.."
case "${DOCKER_HOST:-$(docker context inspect --format '{{.Endpoints.docker.Host}}')}" in
    unix://*) ;;
    *) echo "Local Docker socket required." >&2; exit 2 ;;
esac
[[ $(docker compose ps -q laravel.test | wc -l) -eq 1 ]]
[[ $(docker compose ps -q mysql | wc -l) -eq 1 && $(docker compose ps -q redis | wc -l) -eq 1 ]]
echo "Starting isolated backend verification."
mode=${1:-http}
zone=${TD_APP_TIMEZONE:-UTC}
[[ "$zone" == UTC || "$zone" == Asia/Yangon ]] || exit 2
echo "Test application timezone $zone"
[[ $# -le 1 && ( "$mode" == http || "$mode" == pest || "$mode" == focused ) ]] || exit 2
app() { docker compose exec -T laravel.test "$@"; }
root=$(app mktemp -d /tmp/td-http.XXXXXXXXXX)
[[ "$root" =~ ^/tmp/td-http\.[[:alnum:]]{10}$ ]]
# No bind-mounted configuration or environment files in this copy.
COPYFILE_DISABLE=1 tar --exclude='bootstrap/cache/*.php' --exclude='public/storage' --exclude='public/hot' \
    --exclude='.env*' --exclude='*.pem' --exclude='*.key' -cf - \
    artisan composer.json phpunit.xml app bootstrap config database public resources routes tests scripts/td scripts/phase16 |
    app tar -xf - -C "$root"
vendor_root=${TD_DEPENDENCY_ROOT:-/var/www/html}
[[ "$vendor_root" == /var/www/html || "$vendor_root" =~ ^/tmp/td-be\.[[:alnum:]]+$ ]]
app cp -a "$vendor_root/vendor" "$root/vendor"
# Reuse the installed Alpine binary, never the running service or its data.
docker compose exec -T redis sh -ec 'cat "$(command -v redis-server)"' |
    app sh -ec 'cat > "$1/redis-server"; chmod 700 "$1/redis-server"' sh "$root"
prefix="test_$(od -An -N8 -tx1 /dev/urandom | tr -d ' \n')_"
[[ "$prefix" =~ ^test_[a-f0-9]{16}_$ ]]
mysql_query() {
    docker compose exec -T mysql sh -ec 'MYSQL_PWD=$MYSQL_PASSWORD exec mysql --user="$MYSQL_USER" --batch --skip-column-names --execute="$1"' sh "$1"
}
# Same disposable namespace as scripts/pest-isolated.sh. Refuse any collision.
schemas() {
    mysql_query "SELECT SCHEMA_NAME FROM information_schema.SCHEMATA WHERE LEFT(SCHEMA_NAME,LENGTH('$prefix'))='$prefix'"
}
existing=$(schemas)
[[ -z "$existing" ]]
mysql_query "CREATE DATABASE \`${prefix}central\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
cleanup() {
    local name list
    list=$(schemas)
    while IFS= read -r name; do
        [[ "$name" =~ ^${prefix}[a-zA-Z0-9_-]+$ ]] || exit 2
        mysql_query "DROP DATABASE \`$name\`"
    done <<< "$list"
    list=$(schemas)
    [[ -z "$list" ]]
    echo "Disposable SQL namespace removed."
}
trap cleanup EXIT
trap 'exit 130' INT
trap 'exit 143' TERM
docker compose exec -T mysql sh -ec 'printf "%s\n%s\n" "$MYSQL_USER" "$MYSQL_PASSWORD"' |
    app env -i APP_TIMEZONE="$zone" PATH=/usr/local/bin:/usr/bin:/bin HOME="$root" sh "$root/scripts/td/run.sh" "$root" "$prefix" "$mode"
