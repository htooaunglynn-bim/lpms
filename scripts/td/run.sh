#!/bin/sh
# Inner process, run only by verify.sh with an empty environment.
set -eu
umask 077
cd "$1"
test "$PWD" = "$HOME"
echo "$PWD" | grep -Eq '^/tmp/td-http\.[a-zA-Z0-9]{10}$'
echo "$2" | grep -Eq '^test_[a-f0-9]{16}_$'
IFS= read -r DB_USERNAME
IFS= read -r DB_PASSWORD
export DB_USERNAME DB_PASSWORD DB_HOST=mysql DB_DATABASE="${2}central" TENANT_DB_PREFIX="$2" DB_CONNECTION=mysql
export LPMS_TEST_DATABASE="$DB_DATABASE" APP_ENV=testing APP_DOMAIN=central.phase16.test CENTRAL_DOMAIN=central.phase16.test
export APP_URL=http://central.phase16.test SMS_DRIVER=log FCM_PUSH_ENABLED=false MAIL_MAILER=array SESSION_DRIVER=array
export AUTH_MODEL='App\Models\Tenant\User' FILESYSTEM_DISK=local LARAVEL_STORAGE_PATH="$PWD/runtime"
export QUEUE_CONNECTION=redis CACHE_STORE=redis REDIS_PREFIX="$2" CACHE_PREFIX="$2" HORIZON_PREFIX="$2"
export REDIS_HOST="$PWD/private.sock" REDIS_PORT=0 REDIS_DB=0 REDIS_CACHE_DB=1
export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
export QA_FIXTURE_PASSWORD="$(php -r 'echo bin2hex(random_bytes(32));')"
mkdir -p runtime/app/private runtime/app/public runtime/framework/cache runtime/framework/sessions runtime/framework/views runtime/logs results phase16
export VIEW_COMPILED_PATH="$PWD/runtime/framework/views"
# The source harness stays untouched. Fail on fixture drift before rewriting a private copy.
echo 'e5ac1019ac179a0c593ee983a9598781b5c592f3bf908f1873bb65894122cec1  scripts/phase16/retier-crash.php' | sha256sum -c -
for file in scripts/phase16/http-*.php scripts/phase16/*-crash.php; do
    sed "s|/qa/results/|$PWD/results/|g" "$file" > "phase16/${file##*/}"
done
sed -i '184,189c\    require __DIR__."/../scripts/td/cache-loss.php";' phase16/retier-crash.php
if grep -Eiq 'flush(db|all)' phase16/*.php; then exit 2; fi
cat > private.conf <<EOF
port 0
unixsocket $REDIS_HOST
unixsocketperm 700
save ""
appendonly no
rename-command FLUSHALL ""
rename-command FLUSHDB ""
EOF
./redis-server private.conf > results/server.log 2>&1 &
export TD_REDIS_PID=$!
children=""
finish() {
    for pid in $children; do kill "$pid" 2>/dev/null || true; done
    for pid in $children; do wait "$pid" 2>/dev/null || true; done
    kill "$TD_REDIS_PID" 2>/dev/null || true
    wait "$TD_REDIS_PID" || true
    test ! -S "$REDIS_HOST"
    echo "Private Redis socket closed."
}
trap finish EXIT
trap 'exit 130' INT
trap 'exit 143' TERM
for i in $(seq 1 50); do
    if [ -S "$REDIS_HOST" ]; then break; fi
    kill -0 "$TD_REDIS_PID"
    sleep 0.1
done
test -S "$REDIS_HOST"
if REDIS_HOST=redis php -d variables_order=EGPCS scripts/td/preflight.php >/dev/null 2>&1; then exit 2; fi
php -d variables_order=EGPCS scripts/td/preflight.php > results/preflight.txt
grep "^Private Redis PID" results/preflight.txt
if [ "$3" = pest ] || [ "$3" = focused ]; then
    export CACHE_STORE=array QUEUE_CONNECTION=sync CENTRAL_DOMAIN=test.loyalty.local APP_DOMAIN=test.loyalty.local APP_URL=http://test.loyalty.local
    touch .env.testing
    php -d variables_order=EGPCS artisan migrate --force > results/migrate.log
    mode=$3
    set --
    if [ "$mode" = focused ]; then
        set -- tests/Feature/Api/V1/aryu/TierDowngradeTest.php tests/Feature/TierPolicyMigrationTest.php
    fi
    php -d variables_order=EGPCS vendor/bin/pest "$@" --display-skipped --display-phpunit-deprecations --log-junit="$PWD/results/pest.xml" --compact
    test -s results/pest.xml
    exit 0
fi
test "$3" = http
php -d variables_order=EGPCS artisan migrate --force > results/migrate.log
for port in 8080 8081; do
    php -d variables_order=EGPCS -S "127.0.0.1:$port" -t public phase16/http-router.php > "results/router-$port.log" 2>&1 &
    children="$children $!"
done
for worker in 1 2; do
    php -d variables_order=EGPCS artisan queue:work redis --sleep=1 --timeout=90 > "results/worker-$worker.log" 2>&1 &
    children="$children $!"
done
sleep 1
for pid in $children; do kill -0 "$pid"; done
php -d variables_order=EGPCS phase16/http-smoke.php central.phase16.test
php -r '$xml=simplexml_load_file("results/http-smoke.xml"); if ((int)$xml["failures"] || (int)$xml["tests"] < 122) exit(1); echo $xml["tests"]." HTTP checks passed.\n";'
# Leave the default queue exclusively to the private Horizon master in the final drill.
for pid in $children; do kill "$pid" 2>/dev/null || true; done
for pid in $children; do wait "$pid" 2>/dev/null || true; done
children=""
REDIS_QUEUE=td-review php -d variables_order=EGPCS scripts/td/drill.php > results/drill.txt
cat results/drill.txt
grep -q "^Horizon worker killed after 100 commits" results/drill.txt
grep -q "^Pause preserved due state" results/drill.txt
grep -q "^UAT supervisor profile verified" results/drill.txt
