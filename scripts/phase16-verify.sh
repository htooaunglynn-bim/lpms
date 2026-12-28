#!/usr/bin/env bash
set -euo pipefail

if [[ $# -lt 3 || $1 != --vendor || ( $3 != smoke && $3 != full && $3 != focused && $3 != schema ) ]]; then
    echo "Usage: $0 --vendor /absolute/path/to/exact-lock/vendor smoke|focused|full|schema [tests/Feature/SomeTest.php ...]" >&2
    exit 2
fi

vendor=$(cd "$2" && pwd -P)
mode=$3
shift 3
if [[ $# -gt 0 && $mode != focused ]]; then
    echo "Explicit test files are accepted in focused mode only." >&2
    exit 2
fi
[[ -f "$vendor/composer/installed.json" && -f "$vendor/autoload.php" ]]
cd "$(dirname "$0")/.."
root=$PWD
for test_path in "$@"; do
    case "$test_path" in
        --stop-on-failure) ;;
        tests/*.php)
            [[ $test_path != *..* && -f "$test_path" ]] || exit 2
            ;;
        *) echo "Supply test files relative to tests/." >&2; exit 2 ;;
    esac
done
docker_endpoint=${DOCKER_HOST:-}
if [[ -n "${DOCKER_CONTEXT:-}" || -z "$docker_endpoint" ]]; then
    docker_context=$(docker context show)
    docker_endpoint=$(docker context inspect --format '{{.Endpoints.docker.Host}}' "$docker_context")
fi
case "$docker_endpoint" in
    unix:///*) ;;
    *) echo "Verification requires a local Docker Unix socket." >&2; exit 2 ;;
esac
umask 077
QA_RUN_DIR=$(mktemp -d "${TMPDIR:-/tmp}/lpms-phase16-verify.XXXXXXXX")
export QA_RUN_DIR
run_id=$(od -An -N8 -tx1 /dev/urandom | tr -d ' \n')
project="lpms-phase16-verify-$run_id"
database="test_${run_id}_central"
compose=(docker compose --project-name "$project" --env-file /dev/null --file "$root/scripts/phase16/compose.yaml")

docker info --format '{{.ServerVersion}}' >/dev/null
[[ -z $(docker container ls --all --filter "label=com.docker.compose.project=$project" --format '{{.ID}}') ]]
[[ -z $(docker network ls --filter "label=com.docker.compose.project=$project" --format '{{.ID}}') ]]
[[ -z $(docker volume ls --filter "label=com.docker.compose.project=$project" --format '{{.Name}}') ]]
mkdir "$QA_RUN_DIR/source" "$QA_RUN_DIR/results"
printf 'Disposable project %s. Evidence directory %s/results\n' "$project" "$QA_RUN_DIR"

# Copy an explicit list of source inputs. The application never sees the checkout's environment.
rsync -a --safe-links --exclude='.env*' --exclude='*.log' --exclude='*.pem' --exclude='*.key' \
    --exclude='/bootstrap/cache/*.php' --exclude='/public/storage' --exclude='/public/hot' \
    artisan composer.json composer.lock phpunit.xml app bootstrap config database public resources routes tests scripts/phase16 \
    "$QA_RUN_DIR/source/"
(
    cd "$QA_RUN_DIR/source"
    find . -type f -print0 | xargs -0 shasum -a 256
) > "$QA_RUN_DIR/results/source.sha256"
touch "$QA_RUN_DIR/source/.env"
mkdir "$QA_RUN_DIR/source/vendor"
rsync -a --safe-links "$vendor/" "$QA_RUN_DIR/source/vendor/"

random_hex() { od -An -N32 -tx1 /dev/urandom | tr -d ' \n'; }
password=$(random_hex)
cat > "$QA_RUN_DIR/mysql.env" <<MYSQL
MYSQL_DATABASE=$database
MYSQL_USER=qa
MYSQL_PASSWORD=$password
MYSQL_ROOT_PASSWORD=$(random_hex)
MYSQL
printf 'GRANT ALL PRIVILEGES ON `test\\_%s\\_%%`.* TO '\''qa'\''@'\''%%'\'';\n' "$run_id" > "$QA_RUN_DIR/grants.sql"
cat > "$QA_RUN_DIR/runtime.env" <<RUNTIME
APP_ENV=testing
AUTH_MODEL=App\Models\Tenant\User
APP_DEBUG=false
APP_PACKAGES_CACHE=/qa/storage/packages.php
APP_SERVICES_CACHE=/qa/storage/services.php
FCM_PUSH_ENABLED=false
APP_KEY=base64:$(openssl rand -base64 32)
APP_URL=http://central.phase16.test
APP_DOMAIN=central.phase16.test
CENTRAL_DOMAIN=central.phase16.test
DB_CONNECTION=mysql
DB_HOST=mysql
DB_DATABASE=$database
DB_USERNAME=qa
DB_PASSWORD=$password
LPMS_TEST_DATABASE=$database
TENANT_DB_PREFIX=test_${run_id}_
REDIS_HOST=redis
CACHE_STORE=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=array
MAIL_MAILER=array
SMS_DRIVER=log
FILESYSTEM_DISK=local
LOG_CHANNEL=stderr
LARAVEL_STORAGE_PATH=/qa/storage
VIEW_COMPILED_PATH=/qa/storage/framework/views
QA_FIXTURE_PASSWORD=$(random_hex)
RUNTIME
unset password

cleanup() {
    local code=$?
    trap - EXIT
    "${compose[@]}" logs --no-color >"$QA_RUN_DIR/results/services.log" 2>&1 || true
    if "${compose[@]}" --profile execution down --volumes >>"$QA_RUN_DIR/results/services.log" 2>&1; then
        rm -rf "$QA_RUN_DIR/source"
        rm -f "$QA_RUN_DIR/"{grants.sql,mysql.env,runtime.env}
    else
        echo "Disposable stack cleanup failed for $project. See services.log." >&2
        ((code != 0)) || code=1
    fi
    exit "$code"
}
trap cleanup EXIT
trap 'exit 130' INT
trap 'exit 143' TERM

"${compose[@]}" up --wait mysql redis http
network="${project}_default"
[[ $(docker network inspect --format '{{.Internal}} {{index .Labels "com.docker.compose.project"}}' "$network") == "true $project" ]]
assert_service() {
    local service=$1 id
    id=$("${compose[@]}" ps -q "$service")
    [[ -n "$id" ]]
    [[ $(docker inspect --format '{{range $name, $_ := .NetworkSettings.Networks}}{{$name}} {{end}}{{len .HostConfig.PortBindings}}' "$id") == "$network 0" ]]
}
for service in mysql redis http; do assert_service "$service"; done
[[ $(docker network inspect --format '{{len .Containers}}' "$network") == 3 ]]

qa() { "${compose[@]}" exec -T http "$@"; }
qa sh -ec '
    mkdir -p /qa/storage/app/private /qa/storage/app/public /qa/storage/framework/cache /qa/storage/framework/sessions /qa/storage/framework/views /qa/storage/logs
'
qa php phase16/verify-lock.php
qa php -d variables_order=EGPCS artisan migrate --force | tee "$QA_RUN_DIR/results/migrate.log"

if [[ $mode == schema ]]; then
    qa env QUEUE_CONNECTION=sync php -d variables_order=EGPCS phase16/schema-evidence.php \
        2>&1 | tee "$QA_RUN_DIR/results/schema-evidence.log"
elif [[ $mode != smoke ]]; then
    pest_targets=(--compact --colors=never)
    if [[ $# -gt 0 ]]; then
        pest_targets+=("$@")
    elif [[ $mode == focused ]]; then
        pest_targets+=(
            tests/Feature/Api/Central/CentralRoleTest.php
            tests/Feature/Api/Central/CentralSystemMaintenanceTest.php
            tests/Feature/Api/Central/SmsGatewayTest.php
            tests/Feature/Notifications/NotificationDeliveryReceiptTest.php
            tests/Feature/Api/Central/TenantPolicyAndRelationTypeTest.php
            tests/Feature/Api/Central/TenantRoleTest.php
            tests/Feature/Api/Central/TenantConfigTest.php
            tests/Feature/Api/Central/TenantRetierTest.php
            tests/Feature/Api/Central/TenantProvisioningRecoveryTest.php
            tests/Feature/Api/Central/TenantImpersonationSessionTest.php
            tests/Feature/Api/Central/TenantPurgePlanTest.php
            tests/Feature/Api/Central/TenantRewardAndAnnouncementTest.php
            tests/Feature/Api/V1/pinlon/frontend/PolicyAndTermFileUploadTest.php
            tests/Feature/Controllers/Staff/PolicyAndTermStaffControllerTest.php
            tests/Feature/Api/V1/pinlon/mobile/Rewards/RewardRedeemTest.php
            tests/Feature/Api/V1/pinlon/mobile/IdentityApiTest.php
            tests/Feature/Routes/StaffRouteMiddlewareTest.php
            tests/Feature/OpenApi/ApiDocsGroupingTest.php
        )
    fi
    qa env CACHE_STORE=array QUEUE_CONNECTION=sync APP_URL=http://test.loyalty.local APP_DOMAIN=test.loyalty.local CENTRAL_DOMAIN=test.loyalty.local \
        php -d variables_order=EGPCS vendor/bin/pest "${pest_targets[@]}" \
        --cache-directory=/qa/results/phpunit-cache --log-junit="/qa/results/$mode-pest.xml" \
        2>&1 | tee "$QA_RUN_DIR/results/$mode-pest.log"
    qa php vendor/bin/pint --test | tee "$QA_RUN_DIR/results/pint.log"
    qa php -d variables_order=EGPCS -d memory_limit=512M artisan scramble:export --path=/qa/results/openapi.json \
        2>&1 | tee "$QA_RUN_DIR/results/openapi.log"
    qa env QUEUE_CONNECTION=sync php -d variables_order=EGPCS -d memory_limit=512M phase16/export-tenant-openapi.php \
        2>&1 | tee "$QA_RUN_DIR/results/openapi-tenant-schema.log"
else
    "${compose[@]}" --profile execution up -d --scale worker=2 worker
    [[ $(docker network inspect --format '{{len .Containers}}' "$network") == 5 ]]
    qa php -d variables_order=EGPCS phase16/http-smoke.php central.phase16.test 2>&1 | tee "$QA_RUN_DIR/results/http-smoke.log"
    grep -Fxq "Disposable HTTP verification passed." "$QA_RUN_DIR/results/http-smoke.log"
fi
