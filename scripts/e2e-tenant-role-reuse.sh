#!/usr/bin/env bash
# Disposable tenant only. Requires an admin STAFF_TOKEN; never print the token.
set -euo pipefail
: "${HOST:?Set the loopback server URL}"
: "${TENANT_HOST:?Set the disposable tenant hostname}"
: "${STAFF_TOKEN:?Set a tenant admin token}"
[[ "${ROLE_TEST_DISPOSABLE:-}" == 1 && "$HOST" =~ ^http://127\.0\.0\.1(:[0-9]+)?$ ]] || {
  echo 'Refusing writes: use ROLE_TEST_DISPOSABLE=1 and a loopback HTTP server.' >&2
  exit 1
}
command -v jq >/dev/null
name="RoleReuse_$(date +%s)_$RANDOM"
request() {
  local method="$1" path="$2" payload="$3" expected="$4" response status
  response=$(curl --noproxy '*' --silent --show-error --max-time 20 \
    --request "$method" "$HOST/api/v1/staff$path" \
    -H "Host: $TENANT_HOST" -H 'Accept: application/json' \
    -H 'Content-Type: application/json' -H "Authorization: Bearer $STAFF_TOKEN" \
    --data "$payload" --write-out $'\n%{http_code}')
  status="${response##*$'\n'}"
  BODY="${response%$'\n'*}"
  [[ "$status" == "$expected" ]] || { echo "FAIL $method $path: HTTP $status" >&2; return 1; }
  if [[ "$expected" == 422 ]]; then
    jq -e '.success == false' <<< "$BODY" >/dev/null
  else
    jq -e '.success == true' <<< "$BODY" >/dev/null
  fi
  echo "PASS $method $path: HTTP $status"
}
payload=$(jq -nc --arg name "$name" '{name:$name,resources:{marketing_content:"view"}}')
request POST /roles "$payload" 201
id=$(jq -er '.data.id' <<< "$BODY")
payload=$(jq -nc --arg name "$name" '{name:$name,resources:{customer:"view"}}')
request POST /roles "$payload" 201
jq -e --argjson id "$id" '.data.id == $id and .data.resources.customer == "view" and .data.resources.marketing_content == "none"' <<< "$BODY" >/dev/null
request DELETE "/roles/$id" '{}' 200
request POST /roles "$(jq -c '.resources.customer = "invalid"' <<< "$payload")" 422
request POST /roles "$payload" 201
jq -e --argjson id "$id" '.data.id == $id and .data.resources.customer == "view" and .data.resources.marketing_content == "none"' <<< "$BODY" >/dev/null
request POST /roles "$(jq -c 'del(.resources)' <<< "$payload")" 201
jq -e --argjson id "$id" '.data.id == $id and (.data.resources | all(. == "none"))' <<< "$BODY" >/dev/null
request DELETE "/roles/$id" '{}' 200
echo 'PASS role overwrite/restore HTTP checks; owned fixture remains soft-deleted in the disposable tenant.'
