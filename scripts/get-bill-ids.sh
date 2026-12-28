#!/usr/bin/env bash
#
# Produce a cancellable bill_id and redemption_id for testing POST /api/v1/public/${POS_SLUG}/bill/cancel.
#
# It does NOT cancel anything — it only creates the two legs and prints their references:
#
#   [register if needed] -> login (OTP)
#     -> POS scan earn    => bill_id        (reference_type pos_earn)
#     -> POS scan redeem  => redemption_id  (reference_type pos_redeem)
#
# Both legs are created today, so they are cancellable today only (Asia/Yangon calendar day).
#
# USAGE
#   export LPMS_TOKEN='...'                  # never commit this
#   export POS_SLUG=pos                     # tenant POS path slug; default tenants use lpms
#   export PHONE='+9591234567'              # optional — omit to register a brand-new customer
#   ./scripts/get-bill-ids.sh
#
# Optional:
#   export HOST='https://pinlon-lpms.bimats.com'
#   export PID='E2E-0001'        # only used when registering; must be unique
#   export EARN_AMOUNT=50000     # MMK spent on the earn leg
#   export REDEEM_POINTS=50      # points spent on the redeem leg
#
# The OTP is always the master code 000000, which only works when APP_ENV is local/uat/testing
# (OtpService.php:86). On any other host this script cannot log in.
#
# Requires: curl, and either jq or php.
#
# WARNING: this writes real data — a customer, an earn and a redeem. Point it at UAT.

set -uo pipefail

HOST="${HOST:-https://pinlon-lpms.bimats.com}"
LPMS_TOKEN="${LPMS_TOKEN:?set LPMS_TOKEN first — see the header of this file}"
POS_SLUG="${POS_SLUG:-pos}"   # tenant POS path slug (Pinlon: pos, default tenant: lpms)

STAMP="$(TZ=Asia/Yangon date +%H%M%S)"
OTP='000000'

# PHONE is optional: when it is absent we register a new customer under a random number.
PHONE="${PHONE:-}"
REGISTER=0
if [ -z "$PHONE" ]; then
  REGISTER=1
  PHONE="+9599$(printf '%07d' $((RANDOM * RANDOM % 10000000)))"
fi
PID="${PID:-E2E-${STAMP}}"

BILL_ID="E2EPOS-${STAMP}"
REDEMPTION_ID="E2EPOSR-${STAMP}"
EARN_AMOUNT="${EARN_AMOUNT:-50000}"
REDEEM_POINTS="${REDEEM_POINTS:-50}"

c_ok=$'\033[32m'; c_bad=$'\033[31m'; c_warn=$'\033[33m'; c_dim=$'\033[2m'; c_off=$'\033[0m'
step() { printf '\n%s=== %s ===%s\n' "$c_dim" "$*" "$c_off"; }
ok()   { printf '%s  OK%s   %s\n' "$c_ok"   "$c_off" "$*"; }
die()  { printf '%s  FAIL%s %s\n' "$c_bad"  "$c_off" "$*"; exit 1; }
note() { printf '%s  NOTE%s %s\n' "$c_warn" "$c_off" "$*"; }

command -v curl >/dev/null 2>&1 || die 'curl is required'

if command -v jq >/dev/null 2>&1; then
  JSON_ENGINE=jq
elif command -v php >/dev/null 2>&1; then
  JSON_ENGINE=php
else
  die 'need either jq or php to parse responses (apt-get install -y jq / apk add jq)'
fi

# Sets $HTTP and $BODY. Quiet by default; set VERBOSE=1 to echo bodies.
call() {
  local method="$1" path="$2"; shift 2
  local out
  out="$(curl -sS -X "$method" "${HOST}${path}" -H 'Accept: application/json' "$@" -w $'\n%{http_code}')"
  HTTP="${out##*$'\n'}"
  BODY="${out%$'\n'*}"
  printf '  %s %s -> %s\n' "$method" "$path" "$HTTP"
  [ "${VERBOSE:-0}" = 1 ] && printf '  %s\n' "$(printf '%s' "$BODY" | cut -c1-600)"
  return 0
}

pos()      { call "$1" "$2" -H "Authorization: Bearer ${LPMS_TOKEN}" "${@:3}"; }
customer() { call "$1" "$2" -H "Authorization: Bearer ${CUSTOMER_TOKEN}" "${@:3}"; }

# Scalar read by dotted path, e.g. jval data.access_token
jval() {
  local path="${1#.}"
  if [ "$JSON_ENGINE" = jq ]; then
    local v; v="$(printf '%s' "$BODY" | jq -r ".${path}" 2>/dev/null)"
    [ "$v" = 'null' ] && v=''
    printf '%s' "$v"
    return
  fi
  printf '%s' "$BODY" | php -r '
    $d = json_decode(stream_get_contents(STDIN), true);
    foreach (explode(".", $argv[1]) as $k) {
        if (is_array($d) && array_key_exists($k, $d)) { $d = $d[$k]; } else { $d = null; break; }
    }
    if (is_scalar($d)) { echo $d; }
  ' -- "$path" 2>/dev/null
}

printf 'host   %s\n' "$HOST"
printf 'phone  %s%s\n' "$PHONE" "$([ "$REGISTER" = 1 ] && printf ' (new)' || printf ' (existing)')"

# ---------------------------------------------------------------------------
step '0. POS token health'
# ---------------------------------------------------------------------------
pos GET /api/v1/public/${POS_SLUG}/health
[ "$HTTP" = 200 ] || die 'POS token rejected'
ok 'POS token accepted'

# ---------------------------------------------------------------------------
if [ "$REGISTER" = 1 ]; then
  step '1. Register a new customer'
  # 7 comma-separated fields: PID, NAME, FATHER_NAME, DOB, PHONE, GENDER(M|F), normal|baby
  call POST /api/v1/customer/qr/onboarding/create \
    --data-urlencode "qr_string=${PID},E2E Test Customer,U Test,1990-01-01,${PHONE},M,normal"
  case "$HTTP" in
    200|201) ok "customer registered (pid ${PID})" ;;
    *) die 'registration failed — pass an existing PHONE instead' ;;
  esac
else
  step '1. Using the supplied phone (no registration)'
fi

# ---------------------------------------------------------------------------
step '2. Login (OTP 000000)'
# ---------------------------------------------------------------------------
call POST /api/v1/customer/otp/request \
  --data-urlencode "phone=${PHONE}" --data-urlencode 'purpose=login'
[ "$HTTP" = 200 ] || die "OTP request failed — is ${PHONE} registered on this tenant?"

call POST /api/v1/customer/otp/verify \
  --data-urlencode "phone=${PHONE}" --data-urlencode "code=${OTP}" \
  --data-urlencode 'purpose=login' --data-urlencode 'device_name=get-bill-ids'
CUSTOMER_TOKEN="$(jval data.access_token)"
[ -n "$CUSTOMER_TOKEN" ] || die "login failed — the master OTP ${OTP} is only accepted on local/uat/testing"
ok 'logged in'

customer GET /api/v1/customer/points
BALANCE="$(jval data.points_balance)"
printf '  balance before = %s\n' "${BALANCE:-0}"

# ---------------------------------------------------------------------------
step '3. POS scan earn  ==>  bill_id'
# ---------------------------------------------------------------------------
# The POS scan QR is a single-use token, so a fresh one is requested for each process call.
customer POST /api/v1/customer/pos-scan
SCAN_QR="$(jval data.qr_string)"
[ -n "$SCAN_QR" ] || die 'no POS scan QR returned'

pos POST /api/v1/public/${POS_SLUG}/points/process \
  --data-urlencode "qr_content=${SCAN_QR}" \
  --data-urlencode 'type=earn' \
  --data-urlencode "amount=${EARN_AMOUNT}" \
  --data-urlencode "reference=${BILL_ID}"
[ "$HTTP" = 200 ] || die "POS earn failed: $(jval error_code) — raise EARN_AMOUNT above the tenant minimum"
# reference_id is echoed back uppercased/trimmed; take the server's spelling, not ours.
BILL_ID="$(jval data.transaction.reference_id)"
EARNED="$(jval data.transaction.points)"
BALANCE="$(jval data.points_balance)"
ok "earned ${EARNED} points under ${BILL_ID} (balance ${BALANCE})"

# ---------------------------------------------------------------------------
step '4. POS scan redeem  ==>  redemption_id'
# ---------------------------------------------------------------------------
if awk -v b="${BALANCE:-0}" -v p="$REDEEM_POINTS" 'BEGIN { exit (b >= p) ? 0 : 1 }'; then
  customer POST /api/v1/customer/pos-scan
  SCAN_QR="$(jval data.qr_string)"
  [ -n "$SCAN_QR" ] || die 'no POS scan QR returned for the redeem leg'

  pos POST /api/v1/public/${POS_SLUG}/points/process \
    --data-urlencode "qr_content=${SCAN_QR}" \
    --data-urlencode 'type=redeem' \
    --data-urlencode "points=${REDEEM_POINTS}" \
    --data-urlencode "reference=${REDEMPTION_ID}" \
    --data-urlencode 'reason=Paid with points'
  if [ "$HTTP" = 200 ]; then
    REDEMPTION_ID="$(jval data.transaction.reference_id)"
    BALANCE="$(jval data.points_balance)"
    ok "redeemed ${REDEEM_POINTS} points under ${REDEMPTION_ID} (balance ${BALANCE})"
  else
    note "POS redeem failed: $(jval error_code) — bill_id is still usable on its own"
    REDEMPTION_ID=''
  fi
else
  note "balance ${BALANCE} < ${REDEEM_POINTS} — skipping the redeem leg (raise EARN_AMOUNT)"
  REDEMPTION_ID=''
fi

# ---------------------------------------------------------------------------
printf '\n%s=== result ===%s\n' "$c_dim" "$c_off"
printf 'phone          %s\n' "$PHONE"
printf 'bill_id        %s\n' "$BILL_ID"
printf 'redemption_id  %s\n' "${REDEMPTION_ID:-<none>}"

printf '\ncancel both legs:\n'
printf "  curl -X POST '%s/api/v1/public/${POS_SLUG}/bill/cancel' \\\\\n" "$HOST"
printf "    -H \"Authorization: Bearer \$LPMS_TOKEN\" -H 'Accept: application/json' \\\\\n"
printf "    -d 'bill_id=%s'" "$BILL_ID"
[ -n "$REDEMPTION_ID" ] && printf " \\\\\n    -d 'redemption_id=%s'" "$REDEMPTION_ID"
printf " \\\\\n    -d 'reason=Bill voided at the counter'\n"

printf '\nexport them for another script:\n'
printf "  export BILL_ID='%s'\n" "$BILL_ID"
[ -n "$REDEMPTION_ID" ] && printf "  export REDEMPTION_ID='%s'\n" "$REDEMPTION_ID"
printf '\nBoth legs are only cancellable today (%s, Asia/Yangon).\n' "$(TZ=Asia/Yangon date +%Y-%m-%d)"
