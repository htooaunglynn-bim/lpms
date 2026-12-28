#!/usr/bin/env bash
#
# Run one POS bill-cancel request against a chosen tenant host.
#
# Usage:
#   export LPMS_TOKEN='...'
#   export POS_SLUG=pos                     # tenant POS path slug; default tenants use lpms
#   export BILL_ID='YOUR-BILL-REFERENCE'
#   HOST=http://test-lpms.localhost ./scripts/run-bill-cancel-api.sh
#
# Optional:
#   REDEMPTION_ID='...'          # point-payment UUID or POS redeem reference; adds a recharge leg
#   REASON='Customer returned item'
#   LOCATION_ID=1

set -euo pipefail

HOST="${HOST:-http://test-lpms.localhost}"
LPMS_TOKEN="${LPMS_TOKEN:?set LPMS_TOKEN first}"
POS_SLUG="${POS_SLUG:-pos}"   # tenant POS path slug (Pinlon: pos, default tenant: lpms)
BILL_ID="${BILL_ID:?set BILL_ID to the earn reference or invoice BID first}"
REASON="${REASON:-Manual POS bill-cancel API test}"

args=(
  --silent
  --show-error
  --request POST
  "${HOST}/api/v1/public/${POS_SLUG}/bill/cancel"
  --header "Authorization: Bearer ${LPMS_TOKEN}"
  --header 'Accept: application/json'
  --data-urlencode "bill_id=${BILL_ID}"
  --data-urlencode "reason=${REASON}"
)

if [[ -n "${REDEMPTION_ID:-}" ]]; then
  args+=(--data-urlencode "redemption_id=${REDEMPTION_ID}")
fi

if [[ -n "${LOCATION_ID:-}" ]]; then
  args+=(--data-urlencode "location_id=${LOCATION_ID}")
fi

curl "${args[@]}"
printf '\n'
