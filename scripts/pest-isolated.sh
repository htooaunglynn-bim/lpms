#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."
sail=./vendor/bin/sail

for argument in "$@"; do
    case "$argument" in
        --parallel|--parallel=*|-p)
            echo "Run separate invocations of this script for concurrent Pest runs." >&2
            exit 2
            ;;
    esac
done

run_id=$(od -An -N8 -tx1 /dev/urandom | tr -d ' \n')
test_prefix="test_${run_id}_"
test_database="${test_prefix}central"

mysql_query() {
    "$sail" exec -T mysql sh -c '
        MYSQL_PWD=$MYSQL_PASSWORD exec mysql --user="$MYSQL_USER" --batch --skip-column-names --execute="$1"
    ' sh "$1"
}

mysql_query "CREATE DATABASE \`$test_database\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

cleanup() {
    local status=$? statements

    if statements=$(mysql_query "
        SELECT CONCAT('DROP DATABASE IF EXISTS \`', REPLACE(SCHEMA_NAME, '\`', '\`\`'), '\`;')
        FROM information_schema.SCHEMATA
        WHERE LEFT(SCHEMA_NAME, LENGTH('$test_prefix')) = '$test_prefix';
    ") && mysql_query "$statements"; then
        exit "$status"
    fi

    echo "Unable to clean up test databases with prefix $test_prefix." >&2
    exit "$((status == 0 ? 1 : status))"
}

trap cleanup EXIT
trap 'exit 130' INT
trap 'exit 143' TERM

"$sail" exec -T \
    -e APP_ENV=testing \
    -e APP_CONFIG_CACHE="/tmp/$test_database.php" \
    -e DB_CONNECTION=mysql \
    -e DB_HOST=mysql \
    -e DB_PORT=3306 \
    -e DB_SOCKET= \
    -e DB_URL= \
    -e DB_DATABASE="$test_database" \
    -e LPMS_TEST_DATABASE="$test_database" \
    -e TENANT_DB_PREFIX="$test_prefix" \
    "${APP_SERVICE:-laravel.test}" sh -ec '
        test_storage=$(mktemp -d)
        trap '\''rm -rf "$test_storage"'\'' EXIT
        export LARAVEL_STORAGE_PATH="$test_storage"
        mkdir -p "$test_storage/app" "$test_storage/framework/views"

        php -d variables_order=EGPCS artisan migrate --force
        php -d variables_order=EGPCS vendor/bin/pest "$@"
    ' sh "$@"
