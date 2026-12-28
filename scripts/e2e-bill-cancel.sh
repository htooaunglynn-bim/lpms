#!/usr/bin/env bash
#
# End-to-end walkthrough of the bill-cancel feature against a live tenant.
#
# Order matters, and is deliberate:
#
#   register -> login
#     -> invoice earn                       (builds a balance to spend)
#     -> POS scan redeem                    (spends it -> redeem transaction)
#     -> cancel the POS redemption => RECHARGE
#     -> cancel the invoice bill   => REFUND   <-- only possible AFTER that recharge
#     -> POS scan earn -> cancel   => REFUND   (the other refund flavour)
#     -> reward redeem -> cancel               (expected refusal, see that step)
#     -> error cases, notifications, history
#
# The cancel takes a required `bill_id` (the reference the bill EARNED points under) and an
# optional `redemption_id` (the reference it SPENT points under). Each field searches only its own
# direction: bill_id alone refunds an earn leg, redemption_id alone (with bill_id still present as
# the bill's identity) recharges a redeem leg, and both together void both in one atomic call. A
# reference sent in the wrong field is rejected rather than silently reversed — see step 4b.
#
# Cancelling the invoice bill LAST is what makes the run work: the POS redemption consumed that earn's
# FIFO lot, so cancelling the earn at that moment is correctly rejected with
# BILL_POINTS_ALREADY_USED. The recharge writes compensating entries that net the lot back to zero,
# after which the refund is allowed — so this ordering exercises the consumed-then-restored path that a
# naive `=== 0.0` comparison would get wrong.
#
# NOTE: a repeated cancel is now 422 BILL_ALREADY_CANCELLED, not a 200 replay.
#
# USAGE
#   export LPMS_TOKEN='...'                  # never commit this
#   export POS_SLUG=pos                     # tenant POS path slug; default tenants use lpms
#   export HOST='https://pinlon-lpms.bimats.com'
#   ./scripts/e2e-bill-cancel.sh
#
# Optional:
#   export PHONE='+9591234567'   # defaults to a random unused number
#   export PID='E2E-0001'        # hospital patient id, must be unique per run
#   export OTP='000000'          # master OTP; only works when APP_ENV is local/uat/testing
#   export INVOICE_AMOUNT=300000 # MMK; must clear the tenant's redemption minimum
#   export PP_POINTS=100         # points to spend at POS
#   export DEPARTMENT=OPD        # invoice department
#
# Requires: curl, and either jq or php (php is used automatically when jq is absent)
#
# WARNING: this writes real data — it creates a customer, earns and redeems points, and cancels
# bills. Point it at UAT, not production.

set -uo pipefail

HOST="${HOST:-https://pinlon-lpms.bimats.com}"
# HOST="${HOST:-http://test-lpms.localhost}"
LPMS_TOKEN="${LPMS_TOKEN:?set LPMS_TOKEN first — see the header of this file}"
POS_SLUG="${POS_SLUG:-pos}"   # tenant POS path slug (Pinlon: pos, default tenant: lpms)

# Same-day rule: a bill is cancellable only on the calendar day it happened, in Asia/Yangon.
# Deriving the date in that zone stops a machine elsewhere from silently testing "yesterday".
TODAY="$(TZ=Asia/Yangon date +%Y-%m-%d)"
STAMP="$(TZ=Asia/Yangon date +%H%M%S)"

PHONE="${PHONE:-+9599$(printf '%07d' $((RANDOM * RANDOM % 10000000)))}"
PID="${PID:-E2E-${STAMP}}"
OTP="${OTP:-000000}"

INVOICE_BID="E2EINV-${STAMP}"
INVOICE_AMOUNT="${INVOICE_AMOUNT:-300000}"
PP_POINTS="${PP_POINTS:-100}"
PP_BILL_ID="E2EPP-${STAMP}"
POS_BILL_REF="E2EPOS-${STAMP}"
POS_EARN_AMOUNT="${POS_EARN_AMOUNT:-30000}"

pass=0; fail=0; skip=0

c_ok=$'\033[32m'; c_bad=$'\033[31m'; c_warn=$'\033[33m'; c_dim=$'\033[2m'; c_off=$'\033[0m'

step()   { printf '\n%s=== %s ===%s\n' "$c_dim" "$*" "$c_off"; }
ok()     { printf '%s  PASS%s %s\n' "$c_ok"   "$c_off" "$*"; pass=$((pass+1)); }
bad()    { printf '%s  FAIL%s %s\n' "$c_bad"  "$c_off" "$*"; fail=$((fail+1)); }
note()   { printf '%s  NOTE%s %s\n' "$c_warn" "$c_off" "$*"; }
skipped(){ printf '%s  SKIP%s %s\n' "$c_warn" "$c_off" "$*"; skip=$((skip+1)); }

command -v curl >/dev/null 2>&1 || { printf 'curl is required\n' >&2; exit 1; }

# JSON parsing: jq if present, otherwise php (this is a PHP app container, so php is a safe
# fallback). Do NOT let this degrade silently — with no parser at all every extraction returns
# empty, and the first visible symptom is a "login failed" that blames the OTP.
if command -v jq >/dev/null 2>&1; then
  JSON_ENGINE=jq
elif command -v php >/dev/null 2>&1; then
  JSON_ENGINE=php
  printf 'note: jq not found — using php to parse JSON (output will not be pretty-printed)\n'
else
  printf 'need either jq or php to parse responses. Install one:\n' >&2
  printf '  apt-get update && apt-get install -y jq     # debian/ubuntu container\n' >&2
  printf '  apk add jq                                  # alpine\n' >&2
  exit 1
fi

# Every call prints its status and body, so a failure is readable in context.
# Sets $HTTP and $BODY.
call() {
  local method="$1" path="$2"; shift 2
  local out
  out="$(curl -sS -X "$method" "${HOST}${path}" -H 'Accept: application/json' "$@" -w $'\n%{http_code}')"
  HTTP="${out##*$'\n'}"
  BODY="${out%$'\n'*}"
  printf '  %s %s -> %s\n' "$method" "$path" "$HTTP"
  if [ "$JSON_ENGINE" = jq ]; then
    printf '%s' "$BODY" | jq -C . 2>/dev/null | head -25 || printf '  %s\n' "$BODY"
  else
    printf '  %s\n' "$(printf '%s' "$BODY" | cut -c1-600)"
  fi
}

pos()      { call "$1" "$2" -H "Authorization: Bearer ${LPMS_TOKEN}" "${@:3}"; }
customer() { call "$1" "$2" -H "Authorization: Bearer ${CUSTOMER_TOKEN}" "${@:3}"; }

# Scalar read by dotted path, e.g. jval data.access_token
# A leading dot is tolerated ("​.data.x" == "data.x") so a jq-style path cannot silently build
# "..data.x" and match nothing — which is exactly how seven assertions came back empty once.
jval() {
  local path="${1#.}"
  if [ "$JSON_ENGINE" = jq ]; then
    # Deliberately no `// empty`: jq's alternative operator treats false as absent, so
    # `.data.replayed // empty` yields "" for a legitimate false. Map jq's "null" to empty here
    # instead, which keeps false readable as "false".
    #
    # Numeric segments become bracket indices: jq accepts `.reversals[0]`, not `.reversals.0`.
    # The php branch below needs no such translation.
    local jqpath
    jqpath="$(printf '%s' "$path" | sed -E 's/\.([0-9]+)/[\1]/g')"
    local v
    v="$(printf '%s' "$BODY" | jq -r ".${jqpath}" 2>/dev/null)"
    [ "$v" = 'null' ] && v=''
    printf '%s' "$v"
    return
  fi
  printf '%s' "$BODY" | php -r '
    $d = json_decode(stream_get_contents(STDIN), true);
    foreach (explode(".", $argv[1]) as $k) {
        if (is_array($d) && array_key_exists($k, $d)) { $d = $d[$k]; } else { $d = null; break; }
    }
    if (is_bool($d)) { echo $d ? "true" : "false"; } elseif (is_scalar($d)) { echo $d; }
  ' -- "$path" 2>/dev/null
}

# How many rows in .data[] have .type (or .event_code) equal to $1
jcount_type() {
  if [ "$JSON_ENGINE" = jq ]; then
    printf '%s' "$BODY" | jq "[.data[]? | select((.type // .event_code) == \"$1\")] | length" 2>/dev/null || echo 0
    return
  fi
  printf '%s' "$BODY" | php -r '
    $d = json_decode(stream_get_contents(STDIN), true)["data"] ?? [];
    $n = 0;
    foreach ((array) $d as $row) {
        if (is_array($row) && (($row["type"] ?? $row["event_code"] ?? null) === $argv[1])) { $n++; }
    }
    echo $n;
  ' -- "$1" 2>/dev/null || echo 0
}

# Distinct .data[].type values, comma separated
jtypes() {
  if [ "$JSON_ENGINE" = jq ]; then
    printf '%s' "$BODY" | jq -r '[.data[]?.type] | unique | join(", ")' 2>/dev/null
    return
  fi
  printf '%s' "$BODY" | php -r '
    $d = json_decode(stream_get_contents(STDIN), true)["data"] ?? [];
    $t = [];
    foreach ((array) $d as $row) { if (is_array($row) && isset($row["type"])) { $t[$row["type"]] = true; } }
    echo implode(", ", array_keys($t));
  ' 2>/dev/null
}

# First .data[].id — used to pick a reward
jfirst_id() {
  if [ "$JSON_ENGINE" = jq ]; then
    printf '%s' "$BODY" | jq -r '.data[0].id // empty' 2>/dev/null
    return
  fi
  printf '%s' "$BODY" | php -r '
    $d = json_decode(stream_get_contents(STDIN), true)["data"] ?? [];
    echo (is_array($d) && isset($d[0]["id"])) ? $d[0]["id"] : "";
  ' 2>/dev/null
}

expect_code() {
  local want="$1" got; got="$(jval error_code)"; got="${got:-none}"
  [ "$got" = "$want" ] && ok "error_code = $want" || bad "expected error_code $want, got $got"
}
# $1 is a dotted path, e.g. data.reversal_type
expect_path() {
  local path="$1" want="$2" got; got="$(jval "$path")"
  [ "$got" = "$want" ] && ok "$path = $want" || bad "expected $path = $want, got $got"
}

# Current balance, via the customer API.
balance() {
  local saved_body="$BODY" saved_http="$HTTP" out
  out="$(curl -sS "${HOST}/api/v1/customer/points" \
    -H 'Accept: application/json' -H "Authorization: Bearer ${CUSTOMER_TOKEN}")"
  BODY="$out"
  local v; v="$(jval data.points_balance)"
  BODY="$saved_body"; HTTP="$saved_http"
  printf '%s' "${v:-0}"
}

# Float-tolerant equality, since balances come back as JSON numbers.
same_num() { awk -v a="$1" -v b="$2" 'BEGIN { exit (a - b < 0.005 && b - a < 0.005) ? 0 : 1 }'; }

printf 'host      %s\n' "$HOST"
printf 'phone     %s\n' "$PHONE"
printf 'pid       %s\n' "$PID"
printf 'date      %s (Asia/Yangon)\n' "$TODAY"

# ---------------------------------------------------------------------------
step '0. POS token health'
# ---------------------------------------------------------------------------
pos GET /api/v1/public/${POS_SLUG}/health
[ "$HTTP" = 200 ] && ok 'POS token accepted' || { bad 'POS token rejected — stopping'; exit 1; }

# ---------------------------------------------------------------------------
step '1. Register a new customer (public onboarding QR)'
# ---------------------------------------------------------------------------
# 7 comma-separated fields: PID, NAME, FATHER_NAME, DOB, PHONE, GENDER(M|F), normal|baby
# DOB must clear the tenant's minimum age (customers.below_age_limit, default 16).
call POST /api/v1/customer/qr/onboarding/create \
  --data-urlencode "qr_string=${PID},E2E Test Customer,U Test,1990-01-01,${PHONE},M,normal"
case "$HTTP" in
  200|201) ok 'customer registered' ;;
  *) note 'registration failed — if this PID/phone already exists, re-run with PHONE= and PID= set to the existing pair' ;;
esac

# ---------------------------------------------------------------------------
step '2. Login (OTP request + verify)'
# ---------------------------------------------------------------------------
call POST /api/v1/customer/otp/request \
  --data-urlencode "phone=${PHONE}" --data-urlencode 'purpose=login'
[ "$HTTP" = 200 ] && ok 'OTP requested' || bad 'OTP request failed'

call POST /api/v1/customer/otp/verify \
  --data-urlencode "phone=${PHONE}" --data-urlencode "code=${OTP}" \
  --data-urlencode 'purpose=login' --data-urlencode 'device_name=e2e-script'
CUSTOMER_TOKEN="$(jval data.access_token)"

if [ -z "$CUSTOMER_TOKEN" ] && [ "$HTTP" = 200 ]; then
  # The login SUCCEEDED but the token could not be read. Prompting for another OTP here would be
  # wrong twice over: the problem is not the code, and the first verify already consumed it, so
  # every retry returns INVALID_OTP and hides the real cause.
  bad 'login returned 200 but the access_token could not be parsed out of the response'
  note "JSON engine in use: ${JSON_ENGINE}"
  note 'the OTP has already been consumed by that successful verify — re-run the script for a new one'
  exit 1
fi

if [ -z "$CUSTOMER_TOKEN" ]; then
  # 000000 is only accepted when APP_ENV is local/uat/testing (OtpService.php:86). Elsewhere the
  # code is SMS-only, so prompt rather than abandoning the run.
  note "master OTP '${OTP}' was not accepted — this host is probably not local/uat/testing"
  read -r -p '  Paste the OTP sent by SMS (or Enter to stop): ' MANUAL_OTP
  [ -z "${MANUAL_OTP:-}" ] && { bad 'no OTP supplied — stopping'; exit 1; }
  call POST /api/v1/customer/otp/verify \
    --data-urlencode "phone=${PHONE}" --data-urlencode "code=${MANUAL_OTP}" \
    --data-urlencode 'purpose=login' --data-urlencode 'device_name=e2e-script'
  CUSTOMER_TOKEN="$(jval data.access_token)"
fi
[ -n "$CUSTOMER_TOKEN" ] && ok 'logged in' || { bad 'login failed — stopping'; exit 1; }

customer GET /api/v1/customer/me
printf '  member_code = %s\n' "$(jval data.member_code)"

# ---------------------------------------------------------------------------
step '3. Invoice earn (builds the balance the POS redemption will spend)'
# ---------------------------------------------------------------------------
# 5 fields: PID, BID, DEPARTMENT, AMOUNT, DATE. The date must be today — invoice earn has its own
# INVOICE_DATE_NOT_TODAY guard, separate from the cancel rule.
customer POST /api/v1/customer/qr/invoice/earn \
  --data-urlencode "qr_string=${PID},${INVOICE_BID},${DEPARTMENT:-OPD},${INVOICE_AMOUNT},${TODAY}"
if [ "$HTTP" = 200 ]; then
  INVOICE_POINTS="$(jval data.transaction.points)"
  ok "invoice earned: ${INVOICE_POINTS} points (bid ${INVOICE_BID})"
else
  bad 'invoice earn failed — the rest of the run depends on this'
  INVOICE_POINTS=0
fi

BAL_AFTER_EARN="$(balance)"
printf '  balance after earn = %s\n' "$BAL_AFTER_EARN"

# ---------------------------------------------------------------------------
step '4. POS scan redeem'
# ---------------------------------------------------------------------------
if awk -v b="$BAL_AFTER_EARN" -v p="$PP_POINTS" 'BEGIN { exit (b >= p) ? 0 : 1 }'; then
  customer POST /api/v1/customer/pos-scan
  SCAN_QR="$(jval data.qr_string)"
  pos POST "/api/v1/public/${POS_SLUG}/points/process" \
    --data-urlencode "qr_content=${SCAN_QR}" \
    --data-urlencode 'type=redeem' \
    --data-urlencode "points=${PP_POINTS}" \
    --data-urlencode "reference=${PP_BILL_ID}" \
    --data-urlencode 'reason=E2E bill cancellation test'
  REDEMPTION_REF="$(jval data.transaction.reference_id)"
  [ "$HTTP" = 200 ] && [ -n "$REDEMPTION_REF" ] && ok "POS redemption recorded (${REDEMPTION_REF})" || bad 'POS redemption failed'
else
  REDEMPTION_REF=''
  bad "balance ${BAL_AFTER_EARN} < ${PP_POINTS} — cannot test recharge. Raise INVOICE_AMOUNT or lower PP_POINTS."
fi

if [ -n "$REDEMPTION_REF" ]; then
  BAL_AFTER_PP="$(balance)"
  printf '  balance after POS redemption = %s\n' "$BAL_AFTER_PP"
fi

# ---------------------------------------------------------------------------
step '4b. Sending the redemption reference as bill_id is rejected (direction checksum)'
# ---------------------------------------------------------------------------
# This is the request-side check the two-field split restores: a reference sent in the wrong
# field is named and refused, never silently reversed in the other direction.
if [ -n "$REDEMPTION_REF" ]; then
  pos POST /api/v1/public/${POS_SLUG}/bill/cancel \
    --data-urlencode "bill_id=${REDEMPTION_REF}" \
    --data-urlencode 'reason=E2E test: wrong field on purpose'
  [ "$HTTP" = 422 ] && ok 'redeem reference sent as bill_id was rejected (422)' \
    || bad "expected 422, got ${HTTP}"
  expect_code 'BILL_NOT_REVERSIBLE'
fi

# ---------------------------------------------------------------------------
step '5. Cancel the POS redemption  ==>  RECHARGE'
# ---------------------------------------------------------------------------
# A redemption-only bill has no earn leg of its own. bill_id still travels as the bill's
# identity (it is echoed in the response and in the logs); redemption_id carries the void.
if [ -z "$REDEMPTION_REF" ]; then
  bad 'no POS redemption to cancel — recharge NOT tested'
else
  pos POST /api/v1/public/${POS_SLUG}/bill/cancel \
    --data-urlencode "bill_id=${PP_BILL_ID}" \
    --data-urlencode "redemption_id=${REDEMPTION_REF}" \
    --data-urlencode 'reason=E2E test: POS redemption never completed at the counter'

  if [ "$HTTP" = 200 ]; then
    expect_path 'data.reversals.0.reversal_type' 'recharge'
    expect_path 'data.reversals.0.original_type' 'redeem'
    expect_path 'data.reversals.0.reference_type' 'pos_redeem'
    RECHARGED="$(jval data.reversals.0.points_reversed)"
    printf '  net_points_change = %s (signed)\n' "$(jval data.net_points_change)"

    BAL_AFTER_RECHARGE="$(balance)"
    printf '  balance %s -> %s (recharged %s)\n' "$BAL_AFTER_PP" "$BAL_AFTER_RECHARGE" "$RECHARGED"
    if same_num "$BAL_AFTER_RECHARGE" "$BAL_AFTER_EARN"; then
      ok 'balance restored to its pre-payment value'
    else
      bad "balance did not return to ${BAL_AFTER_EARN}"
    fi
  else
    bad 'RECHARGE failed'
    # The dependent repeat/balance assertions would be misleading, and set -u would abort on
    # BAL_AFTER_RECHARGE. Keep the failure visible and continue to independent checks instead.
    BAL_AFTER_RECHARGE="$(balance)"
  fi

  step '5b. Cancel the same POS redemption again -> refused, points untouched'
  # A repeat is refused rather than replayed. POS must read BILL_ALREADY_CANCELLED as success.
  pos POST /api/v1/public/${POS_SLUG}/bill/cancel \
    --data-urlencode "bill_id=${PP_BILL_ID}" \
    --data-urlencode "redemption_id=${REDEMPTION_REF}" \
    --data-urlencode 'reason=E2E test: retry after timeout'
  [ "$HTTP" = 422 ] && ok 'repeat call refused (422)' || bad "expected 422, got ${HTTP}"
  expect_code 'BILL_ALREADY_CANCELLED'
  if same_num "$(balance)" "$BAL_AFTER_RECHARGE"; then
    ok 'the refusal left the balance untouched'
  else
    bad 'the refused call still moved the balance — double recharge!'
  fi

fi

# ---------------------------------------------------------------------------
step '6. Cancel the invoice bill  ==>  REFUND (after the recharge restored its lot)'
# ---------------------------------------------------------------------------
# The POS redemption consumed this earn's FIFO lot. Before the recharge this refund would have
# been refused with BILL_POINTS_ALREADY_USED; the recharge's compensating entries net the lot
# back to zero, so it is allowed now.
pos POST /api/v1/public/${POS_SLUG}/bill/cancel \
  --data-urlencode "bill_id=${INVOICE_BID}" \
  --data-urlencode 'reason=E2E test: customer returned item'

if [ "$HTTP" = 200 ]; then
  expect_path 'data.reversals.0.reversal_type' 'refund'
  expect_path 'data.reversals.0.original_type' 'earn'
  printf '  balance after refund = %s   net_points_change = %s\n' "$(balance)" "$(jval data.net_points_change)"
  ok 'refund of a consumed-then-recharged lot succeeded'
else
  bad "REFUND failed: $(jval error_code)"
  note 'BILL_POINTS_ALREADY_USED here would mean the recharge did not restore the original lot'
fi

# ---------------------------------------------------------------------------
step '6b. The cancelled bills are flagged and stay refused'
# ---------------------------------------------------------------------------
# is_cancelled lives on the original row, so the only externally visible proof is that a further
# attempt is refused with the same code rather than reversing anything again.
pos POST /api/v1/public/${POS_SLUG}/bill/cancel \
  --data-urlencode "bill_id=${INVOICE_BID}" --data-urlencode 'reason=E2E test: second attempt'
expect_code 'BILL_ALREADY_CANCELLED'

# ---------------------------------------------------------------------------
step '7. POS scan earn, then cancel it  ==>  REFUND'
# ---------------------------------------------------------------------------
customer POST /api/v1/customer/pos-scan
SCAN_QR="$(jval data.qr_string)"

if [ -z "$SCAN_QR" ]; then
  skipped 'no POS scan QR returned — step 7 skipped'
else
  pos POST /api/v1/public/${POS_SLUG}/points/process \
    --data-urlencode "qr_content=${SCAN_QR}" \
    --data-urlencode 'type=earn' \
    --data-urlencode "amount=${POS_EARN_AMOUNT}" \
    --data-urlencode "reference=${POS_BILL_REF}"
  if [ "$HTTP" = 200 ]; then
    ok "POS scan earn recorded (${POS_BILL_REF})"
    pos POST /api/v1/public/${POS_SLUG}/bill/cancel \
      --data-urlencode "bill_id=${POS_BILL_REF}" \
      --data-urlencode 'reason=E2E test: wrong bill scanned'
    [ "$HTTP" = 200 ] && expect_path 'data.reversals.0.reversal_type' 'refund' || bad "pos_earn refund failed: $(jval error_code)"
  else
    note "POS scan earn failed: $(jval error_code) (minimum invoice amount?)"
  fi
fi

# ---------------------------------------------------------------------------
step '8. Reward redemption — and why it is NOT bill-cancellable'
# ---------------------------------------------------------------------------
customer GET /api/v1/customer/rewards
REWARD_ID="$(jfirst_id)"

if [ -z "$REWARD_ID" ]; then
  skipped 'no published rewards on this tenant'
else
  customer POST "/api/v1/customer/rewards/${REWARD_ID}/redeem"
  REWARD_UUID="$(jval data.uuid)"     # RedemptionResource is the whole data payload here
  if [ -n "$REWARD_UUID" ]; then
    ok "reward redemption intent created (${REWARD_UUID})"
    pos GET "/api/v1/public/${POS_SLUG}/reward-discounts/apply?redemption_uuid=${REWARD_UUID}&status=true"
    [ "$HTTP" = 200 ] && ok 'reward discount applied at POS' || note 'reward apply did not succeed'

    # QrCodeService::redeemCatalogReward() decrements stock and marks the redemption validated,
    # but never calls redeemPoints() — so a catalog reward writes NO point_transactions row.
    # Bill cancel reverses a point transaction, so BILL_NOT_FOUND is the correct answer here.
    pos POST /api/v1/public/${POS_SLUG}/bill/cancel \
      --data-urlencode "bill_id=${REWARD_UUID}" \
      --data-urlencode 'reason=E2E test: reward cancel attempt'
    expect_code 'BILL_NOT_FOUND'
    note 'expected: catalog rewards deduct no points, so there is nothing to reverse'
  else
    note "reward redeem refused: $(jval error_code) (points, tier or stock)"
  fi
fi

# ---------------------------------------------------------------------------
step '9. Error cases'
# ---------------------------------------------------------------------------
pos POST /api/v1/public/${POS_SLUG}/bill/cancel \
  --data-urlencode 'bill_id=DOES-NOT-EXIST' --data-urlencode 'reason=E2E'
expect_code 'BILL_NOT_FOUND'

pos POST /api/v1/public/${POS_SLUG}/bill/cancel --data-urlencode 'reason=E2E'
expect_code 'VALIDATION_ERROR'    # bill_id is required

pos POST /api/v1/public/${POS_SLUG}/bill/cancel \
  --data-urlencode "bill_id=${INVOICE_BID}" \
  --data-urlencode "reason=$(printf 'a%.0s' $(seq 1 501))"
expect_code 'VALIDATION_ERROR'    # reason over 500 chars

call POST /api/v1/public/${POS_SLUG}/bill/cancel --data-urlencode 'bill_id=X'
expect_code 'UNAUTHENTICATED'     # no bearer token

# ---------------------------------------------------------------------------
step '10. Notifications'
# ---------------------------------------------------------------------------
customer GET /api/v1/customer/notifications
BILL_NOTIFS="$(jcount_type bill_cancelled)"
if [ "${BILL_NOTIFS:-0}" -gt 0 ]; then
  ok "${BILL_NOTIFS} bill_cancelled notification(s) delivered"
else
  note 'no bill_cancelled notification — the event may not be seeded on this tenant:'
  note '  php artisan tenants:seed --class=NotificationRegistrySeeder'
  note '  or database/sql/2026_08_12_add_bill_cancelled_notification_event.sql'
fi

# ---------------------------------------------------------------------------
step '11. Transaction history — refund AND recharge rows should both appear'
# ---------------------------------------------------------------------------
customer GET '/api/v1/customer/points/history?per_page=25'
printf '  types present: %s\n' "$(jtypes)"
HAS_REFUND="$(jcount_type refund)"
HAS_RECHARGE="$(jcount_type recharge)"
[ "${HAS_REFUND:-0}"   -gt 0 ] && ok 'refund row visible in history'   || bad 'no refund row in history'
[ "${HAS_RECHARGE:-0}" -gt 0 ] && ok 'recharge row visible in history' || bad 'no recharge row in history'

printf '\n  final balance: %s\n' "$(balance)"

# ---------------------------------------------------------------------------
printf '\n%s=== summary ===%s\n' "$c_dim" "$c_off"
printf 'passed %d   failed %d   skipped %d\n' "$pass" "$fail" "$skip"
printf 'phone %s   pid %s\n' "$PHONE" "$PID"
printf 'invoice bid %s   pos ref %s   POS redemption %s (bill_id %s)\n' \
  "$INVOICE_BID" "$POS_BILL_REF" "${REDEMPTION_REF:-none}" "$PP_BILL_ID"
[ "$fail" -eq 0 ] || exit 1
