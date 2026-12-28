#!/usr/bin/env bash
# Usage: PHONE_TEST_DISPOSABLE=1 HOST=http://127.0.0.1:18081
# TENANT_HOST=test-hospital.test.loyalty.local STAFF_TOKEN=... bash scripts/e2e-customer-phones.sh
# Writes two customers. Use only a disposable local tenant; do not log STAFF_TOKEN.
set -euo pipefail

: "${HOST:?Set the local server URL}"
: "${TENANT_HOST:?Set the tenant hostname}"
: "${STAFF_TOKEN:?Set a staff token with customer create/update permissions}"
[[ "${PHONE_TEST_DISPOSABLE:-}" == 1 && "$HOST" =~ ^http://127\.0\.0\.1(:[0-9]+)?$ ]] || {
  echo 'Refusing writes: use PHONE_TEST_DISPOSABLE=1 and a loopback HTTP server.' >&2
  exit 1
}

request() {
  local method="$1" path="$2" payload="$3" expected="$4" code="${5:-}" response
  response=$(curl --noproxy '*' --silent --show-error --max-time 20 \
    --request "$method" "$HOST/api/v1/staff$path" \
    -H "Host: $TENANT_HOST" -H 'Accept: application/json' \
    -H 'Content-Type: application/json' -H "Authorization: Bearer $STAFF_TOKEN" \
    --data "$payload" --write-out $'\n%{http_code}')
  local status="${response##*$'\n'}"
  BODY="${response%$'\n'*}"
  [[ "$status" == "$expected" ]] || { echo "FAIL $method $path: HTTP $status" >&2; return 1; }
  if [[ -n "$code" ]]; then
    jq -e --arg code "$code" '.success == false and .error_code == $code' <<< "$BODY" >/dev/null
    if [[ "$code" == PHONE_ALREADY_IN_USE || "$code" == PHONE_REQUIRES_SUPPORT ]]; then
      jq -e '.message == "You phone number are already exists so please contact admin." and (has("data") | not)' <<< "$BODY" >/dev/null
    fi
  else
    jq -e '.success == true' <<< "$BODY" >/dev/null
  fi
  echo "PASS $method $path: HTTP $status${code:+ $code}"
}

digits=$((100000000 + $(date +%s) % 800000000))
phone="+959$digits"
second_phone="+959$((digits + 1))"
payload=$(jq -nc --arg phone "$phone" '{name:"Phone E2E fixture",phone:$phone,date_of_birth:"1990-01-01",gender:"male"}')

request POST /customers "$payload" 201
uuid=$(jq -er '.data.uuid' <<< "$BODY")
jq -e --arg phone "$phone" '.data.phone == $phone' <<< "$BODY" >/dev/null
request POST /customers "$payload" 422 PHONE_ALREADY_IN_USE
request PUT "/customers/$uuid/change-phone" "{\"phone\":\"09 $digits\"}" 200
request POST /customers "$(jq -c '.phone = null' <<< "$payload")" 422 VALIDATION_ERROR
request POST /customers "$(jq -c '.phone = "bad-number"' <<< "$payload")" 422 VALIDATION_ERROR
request POST "/customers/$uuid/suspend" '{"reason":"Disposable phone test"}' 200
request POST /customers "$payload" 409 PHONE_REQUIRES_SUPPORT
jq -e '.message == "You phone number are already exists so please contact admin." and (has("data") | not)' <<< "$BODY" >/dev/null
request POST /customers "$(jq -c --arg phone "$second_phone" '.phone = $phone' <<< "$payload")" 201
second_uuid=$(jq -er '.data.uuid' <<< "$BODY")
request PUT "/customers/$second_uuid/change-phone" "{\"phone\":\"$phone\"}" 409 PHONE_REQUIRES_SUPPORT
request PUT "/customers/$second_uuid/change-phone" "{\"phone\":\"$second_phone\"}" 200
request PUT "/customers/$second_uuid/change-phone" '{"phone":null}' 422 VALIDATION_ERROR
echo 'PASS customer phone HTTP checks (11 requests); fixtures remain in the disposable tenant.'
