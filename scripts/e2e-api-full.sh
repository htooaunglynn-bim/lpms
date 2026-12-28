#!/usr/bin/env bash
#
# Full API smoke test against a live tenant: Customer mobile, POS public, and Staff APIs.
# Every call prints PASS/FAIL, HTTP status, time, and the failing body. A summary table and a
# full log (every request + response body) are written at the end.
#
# DATA IT CREATES — all tagged with the run prefix so it can be removed:
#   * one customer, member_code = ${PID} (default E2E-API-<HHMMSS>), plus its points, chats,
#     reports, devices, notifications                      -> removed by scripts/e2e-cleanup.sh
#   * staff content: reward, announcement, FAQ, policy, terms, report reason, emergency hotline,
#     customer support, promotional content, mobile login screen
#                                                          -> removed by THIS script (API DELETE,
#                                                             then recycle-bin force delete)
#
# WHAT IT DELIBERATELY DOES NOT CALL (they change shared tenant config or real data):
#   PUT settings, tier updates, users/roles create/update/delete, any restore-all / force-all,
#   recycle-bin restore of other rows, FAQ/policy import, reward redeem (decrements stock;
#   opt in with REDEEM=1 and then run e2e-cleanup.sh with --restore-stock).
#
# USAGE
#   export HOST='https://pinlon-lpms.bimats.com'
#   export LPMS_TOKEN='...'                          # optional — POS section skipped if unset
#   export POS_SLUG=pos                     # tenant POS path slug; default tenants use lpms
#   export STAFF_EMAIL='...' STAFF_PASSWORD='...'   # optional — Staff section skipped if unset
#   ./scripts/e2e-api-full.sh
#
# Optional: RESOLVE=pinlon.com:80:127.0.0.1 (local: route the tenant domain to sail)
#           OTP=000000  PHONE=+9599xxxxxxx  PID=E2E-API-xxxx  VERBOSE=1 (print every body)
#           KEEP_DATA=1 (skip the API cleanup phase)  REDEEM=1
#           OVERVIEW_SMOKE_UUID=<disposable overview UUID; contacts are replaced>
#           CHECK_DISTINCT_SERVICES=1 (service-based tenant with a configured DEPARTMENT and a next tier)
#
# AFTER THE RUN, on the server (needs DB access — there is no API to delete point transactions):
#   ./scripts/e2e-cleanup.sh --prefix=<PID printed at the end> --apply
#
# Requires: curl and jq (or php as a fallback JSON parser).

set -uo pipefail

HOST="${HOST:-https://pinlon-lpms.bimats.com}"
HOST="${HOST%/}"
OTP="${OTP:-000000}"
LPMS_TOKEN="${LPMS_TOKEN:-}"
POS_SLUG="${POS_SLUG:-pos}"   # tenant POS path slug (Pinlon: pos, default tenant: lpms)
STAFF_EMAIL="${STAFF_EMAIL:-}"
STAFF_PASSWORD="${STAFF_PASSWORD:-}"
VERBOSE="${VERBOSE:-0}"
KEEP_DATA="${KEEP_DATA:-0}"
REDEEM="${REDEEM:-0}"

TODAY="$(TZ=Asia/Yangon date +%Y-%m-%d)"
STAMP="$(TZ=Asia/Yangon date +%H%M%S)"
PHONE="${PHONE:-+9599$(printf '%07d' $((RANDOM * RANDOM % 10000000)))}"
PID="${PID:-E2E-API-${STAMP}}"
TAG="E2E-API-${STAMP}"           # marker put into every staff-created title/name
LOG="${LOG:-./e2e-api-${STAMP}.log}"

CUSTOMER_TOKEN=''
STAFF_TOKEN=''
CUSTOMER_UUID=''

c_ok=$'\033[32m'; c_bad=$'\033[31m'; c_warn=$'\033[33m'; c_dim=$'\033[2m'; c_b=$'\033[1m'; c_off=$'\033[0m'

pass=0; fail=0; skip=0
RESULTS=()            # "STATUS|HTTP|METHOD PATH|label"
CLEANUP=()            # "label|METHOD|path" — staff DELETEs, run in reverse at the end

command -v curl >/dev/null 2>&1 || { echo 'curl is required' >&2; exit 1; }
if command -v jq >/dev/null 2>&1; then JSON_ENGINE=jq
elif command -v php >/dev/null 2>&1; then JSON_ENGINE=php
else echo 'need jq or php to parse JSON' >&2; exit 1; fi

: > "$LOG"

TMPD="$(mktemp -d -t e2e-api.XXXXXX)"
trap 'rm -rf "$TMPD"' EXIT

# 1x1 PNG for endpoints that require an image upload.
PNG="$TMPD/pixel.png"
printf '%s' 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==' \
  | base64 -d > "$PNG" 2>/dev/null || printf '%s' 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==' | base64 -D > "$PNG"

# ---------------------------------------------------------------------------
# helpers
# ---------------------------------------------------------------------------
section() { printf '\n%s━━━ %s ━━━%s\n' "$c_b" "$*" "$c_off"; printf '\n### %s\n' "$*" >> "$LOG"; }

jval() {
  local path="${1#.}"
  if [ "$JSON_ENGINE" = jq ]; then
    local jqpath v
    jqpath="$(printf '%s' "$path" | sed -E 's/\.([0-9]+)/[\1]/g')"
    v="$(printf '%s' "$BODY" | jq -r ".${jqpath}" 2>/dev/null)"
    [ "$v" = null ] && v=''
    printf '%s' "$v"; return
  fi
  printf '%s' "$BODY" | php -r '
    $d = json_decode(stream_get_contents(STDIN), true);
    foreach (explode(".", $argv[1]) as $k) {
      if (is_array($d) && array_key_exists($k, $d)) { $d = $d[$k]; } else { $d = null; break; }
    }
    if (is_bool($d)) { echo $d ? "true" : "false"; } elseif (is_scalar($d)) { echo $d; }
  ' -- "$path" 2>/dev/null
}

# First non-empty of several paths.
jany() { local p v; for p in "$@"; do v="$(jval "$p")"; [ -n "$v" ] && { printf '%s' "$v"; return; }; done; }

# t <label> <expected e.g. 200|201> <auth: none|customer|staff|pos> <METHOD> <path> [curl args...]
# Sets $HTTP and $BODY.
t() {
  local label="$1" want="$2" auth="$3" method="$4" path="$5"; shift 5
  local hdr=()
  case "$auth" in
    customer) hdr=(-H "Authorization: Bearer ${CUSTOMER_TOKEN}") ;;
    staff)    hdr=(-H "Authorization: Bearer ${STAFF_TOKEN}") ;;
    pos)      hdr=(-H "Authorization: Bearer ${LPMS_TOKEN}") ;;
  esac
  local out meta
  out="$(curl -sS ${RESOLVE:+--resolve "$RESOLVE"} -X "$method" "${HOST}${path}" -H 'Accept: application/json' \
          ${hdr[@]+"${hdr[@]}"} "$@" -w $'\n%{http_code} %{time_total}' 2>&1)"
  meta="${out##*$'\n'}"
  BODY="${out%$'\n'*}"
  HTTP="${meta%% *}"
  local secs="${meta##* }"
  local ms; ms="$(awk -v s="$secs" 'BEGIN{printf "%d", s*1000}')"

  local status valid_image=1 display_body="$BODY"
  case "$path" in
    /api/v1/customer/pos-scan)
      if [ "$method" = GET ]; then
        [[ "$(jval data.qr_image)" == data:image/png\;base64,* &&
           "$(jval data.barcode_image)" == data:image/svg+xml\;base64,* &&
           "$(jval data.qr_string)" == "$SCAN_QR" &&
           -n "$(jval data.expires_at)" ]] || valid_image=0
      fi ;;
    /api/v1/customer/pos-scan/*/qr)
      [[ "$(jval data.image)" == data:image/png\;base64,* ]] || valid_image=0 ;;
    /api/v1/customer/pos-scan/*/barcode)
      [[ "$(jval data.image)" == data:image/svg+xml\;base64,* ]] || valid_image=0 ;;
  esac
  case "$path" in
    /api/v1/customer/pos-scan|/api/v1/customer/pos-scan/*) display_body='[POS scan response omitted]' ;;
  esac

  if printf '%s' "$HTTP" | grep -qE "^(${want})$" && [ "$valid_image" = 1 ]; then status=PASS; pass=$((pass+1))
  else status=FAIL; fail=$((fail+1)); fi
  RESULTS+=("${status}|${HTTP}|${method} ${path}|${label}")

  local col="$c_ok"; [ "$status" = FAIL ] && col="$c_bad"
  printf '  %s%-4s%s %s %-6s %-58s %s%5sms%s  %s\n' "$col" "$status" "$c_off" "$HTTP" "$method" "$path" "$c_dim" "$ms" "$c_off" "$label"

  if [ "$status" = FAIL ] || [ "$VERBOSE" = 1 ]; then
    local msg; msg="$(jany message error_code)"
    [ -n "$msg" ] && printf '         %s→ %s%s\n' "$c_dim" "$msg" "$c_off"
    [ "$VERBOSE" = 1 ] && printf '%s\n' "$display_body" | LC_ALL=C cut -c1-400 | sed 's/^/         /'
  fi
  {
    printf '[%s] %s %s %s (%sms) expected=%s — %s\n' "$status" "$HTTP" "$method" "$path" "$ms" "$want" "$label"
    printf '%s\n\n' "$display_body" | LC_ALL=C cut -c1-4000
  } >> "$LOG"
}

skipt() {
  printf '  %sSKIP%s     %s\n' "$c_warn" "$c_off" "$*"
  skip=$((skip+1)); RESULTS+=("SKIP|-|-|$*")
  printf '[SKIP] %s\n' "$*" >> "$LOG"
}

# Queue a staff DELETE for the cleanup phase.
queue_delete() { CLEANUP+=("$1|$2|$3"); }

printf '%sAPI smoke test%s\n' "$c_b" "$c_off"
printf '  host     %s\n  phone    %s\n  pid      %s\n  date     %s (Asia/Yangon)\n  log      %s\n' \
  "$HOST" "$PHONE" "$PID" "$TODAY" "$LOG"
printf '  POS      %s\n  staff    %s\n' "$([ -n "$LPMS_TOKEN" ] && echo yes || echo 'skipped (no LPMS_TOKEN)')" \
  "$([ -n "$STAFF_EMAIL" ] && echo "$STAFF_EMAIL" || echo 'skipped (no STAFF_EMAIL)')"

# ===========================================================================
section 'RUNTIME — HTTP readiness'
t 'Laravel health endpoint'  200 none GET /up

# ===========================================================================
section 'CUSTOMER — public'
# ===========================================================================
t 'NRC regions'               200 none GET /api/v1/customer/nrc/regions
t 'NRC townships (Yangon)'    200 none GET '/api/v1/customer/nrc/townships?region_id=12'
t 'NRC invalid region'       422 none GET '/api/v1/customer/nrc/townships?region_id=99'
t 'NRC citizenship types'    200 none GET /api/v1/customer/nrc/citizenship-types
t 'passport countries'       200 none GET /api/v1/customer/passport/countries
t 'public settings'          200 none GET /api/v1/customer/settings
t 'age limit'                200 none GET /api/v1/customer/settings/age-limit
t 'mobile login screens'     200 none GET /api/v1/customer/mobile-login-screens
t 'policy'                   200 none GET /api/v1/customer/policy
t 'terms and conditions'     200 none GET /api/v1/customer/terms-and-conditions
t 'tier terms'               200 none GET /api/v1/customer/tier/terms-and-conditions
t 'customer supports'        200 none GET /api/v1/customer/customer-supports
t 'emergency hotlines'       200 none GET /api/v1/customer/emergency-hotlines

# Onboarding QR: PID, NAME, FATHER_NAME, DOB, PHONE, GENDER(M|F), normal|baby
t 'register (onboarding QR)' '200|201' none POST /api/v1/customer/qr/onboarding/create \
  --data-urlencode "qr_string=${PID},${TAG} Customer,U Test,1990-01-01,${PHONE},M,normal"

OTP_AT=$SECONDS
t 'OTP request'              200 none POST /api/v1/customer/otp/request \
  --data-urlencode "phone=${PHONE}" --data-urlencode 'purpose=login'
t 'OTP verify (login)'       200 none POST /api/v1/customer/otp/verify \
  --data-urlencode "phone=${PHONE}" --data-urlencode "code=${OTP}" \
  --data-urlencode 'purpose=login' --data-urlencode 'device_name=e2e-api'
CUSTOMER_TOKEN="$(jval data.access_token)"

t 'invalid OTP rejected'     '4[0-9][0-9]' none POST /api/v1/customer/otp/verify \
  --data-urlencode "phone=${PHONE}" --data-urlencode 'code=123987' --data-urlencode 'purpose=login'
t 'protected route w/o token' 401 none GET /api/v1/customer/me

# ===========================================================================
section 'CUSTOMER — authenticated'
# ===========================================================================
if [ -z "$CUSTOMER_TOKEN" ]; then
  skipt 'customer section — login failed, no token'
else
  t 'me'                     200 customer GET /api/v1/customer/me
  CUSTOMER_UUID="$(jval data.uuid)"
  t 'update profile'         200 customer PUT /api/v1/customer/profile \
    --data-urlencode "name=${TAG} Updated" --data-urlencode 'preferred_language=en'
  t 'my QR'                  200 customer GET /api/v1/customer/qr
  t 'invoice earn (QR)'      '200|201' customer POST /api/v1/customer/qr/invoice/earn \
    --data-urlencode "qr_string=${PID},E2EINV-${STAMP},${DEPARTMENT:-OPD},${INVOICE_AMOUNT:-300000},${TODAY}"
  t 'points balance'         200 customer GET /api/v1/customer/points
  t 'points history'         200 customer GET /api/v1/customer/points/history
  t 'points expiring'        200 customer GET /api/v1/customer/points/expiring
  t 'tiers'                  200 customer GET /api/v1/customer/tiers
  t 'tier progress'          200 customer GET /api/v1/customer/tier/progress
  if [ "${CHECK_DISTINCT_SERVICES:-0}" = 1 ]; then
    FIRST_SERVICE_COUNT="$(jval data.next_tier.distinct_services_used)"
    t 'invoice earn (repeat service)' '200|201' customer POST /api/v1/customer/qr/invoice/earn \
      --data-urlencode "qr_string=${PID},E2ESVC-${STAMP},${DEPARTMENT:-OPD},${INVOICE_AMOUNT:-300000},${TODAY}"
    t 'tier progress after repeat service' 200 customer GET /api/v1/customer/tier/progress
    if [ "$FIRST_SERVICE_COUNT" = 1 ] && [ "$(jval data.next_tier.distinct_services_used)" = 1 ]; then
      printf '  %sPASS%s      repeated service keeps lifetime count at one\n' "$c_ok" "$c_off"
      pass=$((pass+1))
    else
      printf '  %sFAIL%s      repeated service should keep lifetime count at one\n' "$c_bad" "$c_off"
      fail=$((fail+1))
      RESULTS+=("FAIL|-|GET /api/v1/customer/tier/progress|Repeated service should keep lifetime count at one")
    fi
  fi
  t 'family'                 200 customer GET /api/v1/customer/family
  t 'relation types'         200 customer GET /api/v1/customer/customer-relation-types

  t 'rewards T&C'            200 customer GET /api/v1/customer/rewards/terms-and-conditions
  t 'rewards list'           200 customer GET /api/v1/customer/rewards
  REWARD_ID="$(jany data.0.id data.data.0.id)"
  if [ -n "$REWARD_ID" ]; then
    t 'reward show'          200 customer GET "/api/v1/customer/rewards/${REWARD_ID}"
    if [ "$REDEEM" = 1 ]; then
      t 'reward redeem'      '200|201|422' customer POST "/api/v1/customer/rewards/${REWARD_ID}/redeem"
      RED_UUID="$(jany data.uuid data.redemption.uuid)"
      if [ -n "$RED_UUID" ]; then
        t 'redemption status' 200 customer GET "/api/v1/customer/rewards/${RED_UUID}/status"
        t 'redemption QR'    200 customer GET "/api/v1/customer/rewards/${RED_UUID}/qr"
      fi
    else
      skipt 'reward redeem (set REDEEM=1 — decrements stock)'
    fi
  else
    skipt 'reward show — no reward visible to this customer'
  fi

  t 'register device'        '200|201' customer POST /api/v1/customer/devices \
    --data-urlencode "device_id=${TAG}-device" --data-urlencode "token=${TAG}-fcm" \
    --data-urlencode 'platform=android' --data-urlencode 'app_version=0.0.0' --data-urlencode 'device_name=e2e'
  t 'unregister device'      '200|204' customer DELETE "/api/v1/customer/devices/${TAG}-device"

  t 'notifications'          200 customer GET /api/v1/customer/notifications
  NOTIF_UUID="$(jany data.0.uuid data.data.0.uuid)"
  if [ -n "$NOTIF_UUID" ]; then
    t 'mark notification read' 200 customer PUT "/api/v1/customer/notifications/${NOTIF_UUID}/read"
  else
    skipt 'mark notification read — no notifications yet'
  fi
  t 'mark all read'          200 customer PUT /api/v1/customer/notifications/read-all

  t 'announcements'          200 customer GET /api/v1/customer/announcements
  ANN_ID="$(jany data.0.id data.data.0.id)"
  [ -n "$ANN_ID" ] && t 'announcement show' 200 customer GET "/api/v1/customer/announcements/${ANN_ID}" \
                   || skipt 'announcement show — none published'
  t 'promotional contents'   200 customer GET /api/v1/customer/promotional-contents
  t 'faqs'                   200 customer GET /api/v1/customer/faqs

  t 'live chat send'         '200|201' customer POST /api/v1/customer/live-chat --data-urlencode "body=${TAG} hello"
  t 'live chat list'         200 customer GET /api/v1/customer/live-chat
  t 'live chat unread'       200 customer GET /api/v1/customer/live-chat/unread-count

  t 'report reasons'         200 customer GET /api/v1/customer/send-report/reasons
  REASON_KEY="$(jany data.0.key data.data.0.key)"
  if [ -n "$REASON_KEY" ]; then
    t 'send report'          '200|201' customer POST /api/v1/customer/send-report \
      --data-urlencode "reason=${REASON_KEY}" --data-urlencode "issue=${TAG} test report"
    REPORT_UUID="$(jany data.uuid data.report.uuid)"
  else
    skipt 'send report — no report reasons configured'; REPORT_UUID=''
  fi
  t 'report list'            200 customer GET /api/v1/customer/send-report
  [ -n "$REPORT_UUID" ] && t 'report show' 200 customer GET "/api/v1/customer/send-report/${REPORT_UUID}"

  t 'POS scan QR create'     '200|201' customer POST /api/v1/customer/pos-scan
  SCAN_QR="$(jval data.qr_string)"
  SCAN_UUID="$(jval data.uuid)"
  t 'POS scan QR and barcode' 200 customer GET /api/v1/customer/pos-scan
  if [ -n "$SCAN_UUID" ]; then
    t 'POS scan QR image'     200 customer GET "/api/v1/customer/pos-scan/${SCAN_UUID}/qr"
    t 'POS scan Code 128'     200 customer GET "/api/v1/customer/pos-scan/${SCAN_UUID}/barcode"
  else
    skipt 'POS scan images — no token UUID returned'
  fi
fi

# ===========================================================================
section 'POS — public (bearer POS token)'
# ===========================================================================
if [ -z "$LPMS_TOKEN" ]; then
  skipt 'POS section — LPMS_TOKEN not set'
else
  t 'POS health'             200 pos GET /api/v1/public/${POS_SLUG}/health
  t 'POS bad token rejected' '401|403' none GET /api/v1/public/${POS_SLUG}/health -H 'Authorization: Bearer nope'
  if [ -n "${SCAN_QR:-}" ]; then
    t 'POS customer lookup'  200 pos GET /api/v1/public/${POS_SLUG}/customers/lookup -G --data-urlencode "qr_content=${SCAN_QR}"
    t 'POS earn'             200 pos POST /api/v1/public/${POS_SLUG}/points/process \
      --data-urlencode "qr_content=${SCAN_QR}" --data-urlencode 'type=earn' \
      --data-urlencode 'amount=30000' --data-urlencode "reference=E2EPOS-${STAMP}"
    # The POS scan QR is single-use — the earn above consumed it — so redeem needs a fresh one.
    t 'POS scan QR (fresh, for redeem)' '200|201' customer POST /api/v1/customer/pos-scan
    REDEEM_QR="$(jval data.qr_string)"
    t 'POS used QR rejected' 422 pos POST /api/v1/public/${POS_SLUG}/points/process \
      --data-urlencode "qr_content=${SCAN_QR}" --data-urlencode 'type=redeem' \
      --data-urlencode 'points=1' --data-urlencode "reference=E2EPOSX-${STAMP}"
    if [ -n "$REDEEM_QR" ]; then
      t 'POS redeem'         200 pos POST /api/v1/public/${POS_SLUG}/points/process \
        --data-urlencode "qr_content=${REDEEM_QR}" --data-urlencode 'type=redeem' \
        --data-urlencode 'points=1' --data-urlencode "reference=E2EPOSR-${STAMP}"
    else
      skipt 'POS redeem — no fresh POS scan QR'
    fi
    t 'POS bill cancel (earn)' 200 pos POST /api/v1/public/${POS_SLUG}/bill/cancel \
      --data-urlencode "bill_id=E2EPOS-${STAMP}" --data-urlencode "reason=${TAG} cancel"
    t 'POS bill cancel again → 422' 422 pos POST /api/v1/public/${POS_SLUG}/bill/cancel \
      --data-urlencode "bill_id=E2EPOS-${STAMP}" --data-urlencode "reason=${TAG} cancel"
  else
    skipt 'POS lookup/earn/redeem/cancel — no POS scan QR from customer section'
  fi
  t 'POS lookup bad QR'      '404|422' pos GET /api/v1/public/${POS_SLUG}/customers/lookup -G --data-urlencode 'qr_content=garbage'
fi

# ===========================================================================
section 'STAFF'
# ===========================================================================
if [ -z "$STAFF_EMAIL" ] || [ -z "$STAFF_PASSWORD" ]; then
  skipt 'staff section — STAFF_EMAIL / STAFF_PASSWORD not set'
else
  t 'staff login'            200 none POST /api/v1/staff/login \
    --data-urlencode "email=${STAFF_EMAIL}" --data-urlencode "password=${STAFF_PASSWORD}" \
    --data-urlencode 'device_name=e2e-api'
  STAFF_TOKEN="$(jany data.access_token data.token)"
fi

if [ -n "$STAFF_TOKEN" ]; then
  S=/api/v1/staff
  t 'me'                     200 staff GET  $S/me
  t 'notifications'          200 staff GET  $S/notifications
  t 'dashboard'              200 staff GET  $S/dashboard

  section 'STAFF — customers & points'
  t 'customers index'        200 staff GET  $S/customers
  if command -v jq >/dev/null && ! printf '%s' "$BODY" | jq -e '
    all(.data[]; (.services_used | type == "array") and
      (.distinct_services_used == (.services_used | length)) and
      all(.services_used[]; (.service_id | type == "string") and (.department | type == "string")))
  ' >/dev/null; then
    printf 'FAIL invalid customer service counts or details\n'
    fail=$((fail+1))
  fi
  t 'customers suspended'    200 staff GET  $S/customers/suspended
  t 'customers suspicious'   200 staff GET  $S/customers/suspicious
  if [ -n "$CUSTOMER_UUID" ]; then
    C="$S/customers/${CUSTOMER_UUID}"
    t 'customer show'        200 staff GET  "$C"
    t 'customer qr-code'     200 staff GET  "$C/qr-code"
    t 'customer audit logs'  200 staff GET  "$C/audit-logs"
    t 'customer timeline'    200 staff GET  "$C/timeline"
    t 'customer family'      200 staff GET  "$C/family"
    t 'points balance'       200 staff GET  "$C/points"
    t 'points history'       200 staff GET  "$C/points/history"
    t 'points expiring'      200 staff GET  "$C/points/expiring"
    t 'points award'         '200|201' staff POST "$C/points/award" \
      --data-urlencode 'points=10' --data-urlencode "description_en=${TAG}" --data-urlencode "description_my=${TAG}"
    t 'points add'           '200|201' staff POST "$C/points/add" --data-urlencode 'points=5' --data-urlencode "reason=${TAG} add"
    t 'points deduct'        '200|201' staff POST "$C/points/deduct" --data-urlencode 'points=5' --data-urlencode "reason=${TAG} deduct"
    t 'points adjust'        '200|201' staff POST "$C/points/adjust" \
      --data-urlencode 'type=add' --data-urlencode 'points=1' --data-urlencode "reason=${TAG} adjust"
    t 'suspend customer'     200 staff POST "$C/suspend" --data-urlencode "reason=${TAG} suspend"
    t 'unsuspend customer'   '200|403' staff POST "$C/unsuspend"
    t 'live chat messages'   200 staff GET  "$S/live-chat/${CUSTOMER_UUID}"
    t 'live chat reply'      '200|201' staff POST "$S/live-chat/${CUSTOMER_UUID}" --data-urlencode "body=${TAG} staff reply"
    t 'chat-management patch' 200 staff PATCH "$S/chat-management/${CUSTOMER_UUID}" --data-urlencode 'status=resolved'
  else
    skipt 'customer-scoped staff calls — no test customer uuid'
  fi

  section 'STAFF — rewards'
  t 'rewards chart'          200 staff GET  $S/rewards/chart
  t 'rewards index'          200 staff GET  $S/rewards
  t 'reward create'          '200|201' staff POST $S/rewards \
    --data-urlencode "name_en=${TAG} reward" --data-urlencode "name_my=${TAG} reward" \
    --data-urlencode 'points_required=999999' --data-urlencode 'stock_quantity=0'
  ID="$(jany data.id data.reward.id)"
  if [ -n "$ID" ]; then
    queue_delete 'reward' DELETE "$S/rewards/$ID"
    t 'reward show'          200 staff GET  "$S/rewards/$ID"
    t 'reward update'        200 staff PUT  "$S/rewards/$ID" \
      --data-urlencode "name_en=${TAG} reward v2" --data-urlencode "name_my=${TAG} reward v2" --data-urlencode 'points_required=999999'
    t 'reward publish'       '200|422' staff POST "$S/rewards/$ID/publish"
    t 'reward unpublish'     '200|422' staff POST "$S/rewards/$ID/unpublish"
  fi

  section 'STAFF — announcements'
  t 'announcements chart'    200 staff GET  $S/announcements/chart
  t 'announcements index'    200 staff GET  $S/announcements
  t 'announcement create'    '200|201' staff POST $S/announcements \
    --data-urlencode "title_en=${TAG} ann" --data-urlencode "title_my=${TAG} ann" --data-urlencode "content_en=${TAG}"
  ID="$(jany data.id data.announcement.id)"
  if [ -n "$ID" ]; then
    queue_delete 'announcement' DELETE "$S/announcements/$ID"
    queue_delete 'announcement (recycle bin)' DELETE "$S/recycle-bin/announcements/$ID/force"
    t 'announcement show'    200 staff GET  "$S/announcements/$ID"
    t 'announcement update'  200 staff PUT  "$S/announcements/$ID" \
      --data-urlencode "title_en=${TAG} ann v2" --data-urlencode "title_my=${TAG} ann v2"
  fi

  section 'STAFF — promotional contents & mobile login screens & hotlines & supports'
  t 'promo index'            200 staff GET  $S/promotional-contents
  t 'promo create'           '200|201' staff POST $S/promotional-contents \
    --data-urlencode "title=${TAG} promo" --data-urlencode 'type=url' --data-urlencode 'url=https://example.com'
  ID="$(jval data.id)"
  if [ -n "$ID" ]; then
    queue_delete 'promotional content' DELETE "$S/promotional-contents/$ID"
    t 'promo show'           200 staff GET  "$S/promotional-contents/$ID"
    t 'promo update'         200 staff PUT  "$S/promotional-contents/$ID" \
      --data-urlencode "title=${TAG} promo v2" --data-urlencode 'type=url' --data-urlencode 'url=https://example.com/2'
  fi

  t 'login screens index'    200 staff GET  $S/mobile-login-screens
  t 'login screen create'    '200|201' staff POST $S/mobile-login-screens \
    -F "title=${TAG} screen" -F "description=${TAG}" -F "image=@${PNG};type=image/png"
  ID="$(jval data.id)"
  if [ -n "$ID" ]; then
    queue_delete 'mobile login screen' DELETE "$S/mobile-login-screens/$ID"
    t 'login screen show'    200 staff GET  "$S/mobile-login-screens/$ID"
    t 'login screen update'  200 staff POST "$S/mobile-login-screens/$ID" \
      -F '_method=PUT' -F "title=${TAG} screen v2" -F "description=${TAG}"
  fi

  t 'hotlines index'         200 staff GET  $S/emergency-hotlines
  t 'hotline create'         '200|201' staff POST $S/emergency-hotlines \
    --data-urlencode "title_en=${TAG} hotline" --data-urlencode "title_my=${TAG} hotline" \
    --data-urlencode 'phone_number=0900000000' --data-urlencode 'is_show_mobile=0'
  ID="$(jany data.uuid data.id)"
  if [ -n "$ID" ]; then
    queue_delete 'emergency hotline' DELETE "$S/emergency-hotlines/$ID"
    t 'hotline show'         200 staff GET  "$S/emergency-hotlines/$ID"
    t 'hotline update'       200 staff PUT  "$S/emergency-hotlines/$ID" \
      --data-urlencode "title_en=${TAG} hotline v2" --data-urlencode "title_my=${TAG} hotline v2" --data-urlencode 'phone_number=0900000001'
  fi

  t 'overviews staff index'  200 staff GET "$S/overviews?sort_by=name"
  t 'overview create disabled' 405 staff POST "$S/overviews" \
    -H 'Content-Type: application/json' -d '{"name":"must not be created"}'
  if [ -n "${OVERVIEW_SMOKE_UUID:-}" ]; then
    t 'overview staff detail'  200 staff GET "$S/overviews/$OVERVIEW_SMOKE_UUID"
    t 'overview contact update' 200 staff PUT "$S/overviews/$OVERVIEW_SMOKE_UUID" \
      -H 'Content-Type: application/json' \
      -d '{"contacts":[{"slug":"night-ambulance","type":"ambulance","status":"published","is_show_mobile":true,"phones":["+12025550103"],"emails":["private@example.com"]},{"slug":"hidden-desk","type":"ambulance","status":"published","is_show_mobile":false}]}'
    t 'overview public detail' 200 none GET "/api/v1/customer/overviews/$OVERVIEW_SMOKE_UUID"
    t 'overview public search' 200 none GET '/api/v1/customer/overviews?q=night-ambulance&contact_type=ambulance'
  else
    skipt 'overview contact update — set OVERVIEW_SMOKE_UUID to a disposable overview fixture'
  fi

  t 'customer supports index' 200 staff GET $S/customer-supports
  t 'customer support create' '200|201' staff POST $S/customer-supports \
    --data-urlencode "name=${TAG} support" --data-urlencode 'phone_number=0900000000' \
    --data-urlencode 'email=e2e-api@example.com' --data-urlencode "address=${TAG}"
  ID="$(jany data.uuid data.id)"
  if [ -n "$ID" ]; then
    queue_delete 'customer support' DELETE "$S/customer-supports/$ID"
    t 'customer support show'   200 staff GET "$S/customer-supports/$ID"
    t 'customer support update' 200 staff PUT "$S/customer-supports/$ID" \
      --data-urlencode "name=${TAG} support v2" --data-urlencode 'phone_number=0900000001' \
      --data-urlencode 'email=e2e-api@example.com' --data-urlencode "address=${TAG}"
  fi

  section 'STAFF — FAQ / policy / terms'
  t 'faqs index'             200 staff GET  $S/faqs
  t 'faqs export'            200 staff GET  $S/faqs/export
  t 'faqs import template'   200 staff GET  $S/faqs/import-template
  t 'faq create'             '200|201' staff POST $S/faqs \
    --data-urlencode "question_en=${TAG} q" --data-urlencode "question_my=${TAG} q" \
    --data-urlencode "answer_en=${TAG} a" --data-urlencode "answer_my=${TAG} a" --data-urlencode 'is_show_mobile=0'
  ID="$(jval data.id)"
  if [ -n "$ID" ]; then
    queue_delete 'faq' DELETE "$S/faqs/$ID"
    queue_delete 'faq (recycle bin)' DELETE "$S/recycle-bin/faqs/$ID/force"
    t 'faq show'             200 staff GET  "$S/faqs/$ID"
    t 'faq update'           200 staff PUT  "$S/faqs/$ID" \
      --data-urlencode "question_en=${TAG} q2" --data-urlencode "question_my=${TAG} q2" \
      --data-urlencode "answer_en=${TAG} a2" --data-urlencode "answer_my=${TAG} a2"
  fi

  for kind in policy terms-and-conditions; do
    t "$kind index"          200 staff GET  "$S/$kind"
    t "$kind export"         200 staff GET  "$S/$kind/export"
    t "$kind import template" 200 staff GET "$S/$kind/import-template"
    t "$kind create"         '200|201' staff POST "$S/$kind" \
      --data-urlencode "title_en=${TAG} $kind" --data-urlencode "title_my=${TAG} $kind" \
      --data-urlencode 'expire_date=2030-12-31' --data-urlencode 'status=inactive'
    ID="$(jval data.id)"
    if [ -n "$ID" ]; then
      queue_delete "$kind" DELETE "$S/$kind/$ID"
      queue_delete "$kind (recycle bin)" DELETE "$S/recycle-bin/$kind/$ID/force"
      t "$kind show"         200 staff GET  "$S/$kind/$ID"
      t "$kind update"       200 staff PUT  "$S/$kind/$ID" \
        --data-urlencode "title_en=${TAG} $kind v2" --data-urlencode "title_my=${TAG} $kind v2"
    fi
  done

  section 'STAFF — support tickets'
  t 'live chat index'        200 staff GET  $S/live-chat
  t 'live chat unread'       200 staff GET  $S/live-chat/unread-count
  t 'chat management index'  200 staff GET  $S/chat-management
  t 'receive report reasons' 200 staff GET  $S/receive-report/reasons
  t 'receive report index'   200 staff GET  $S/receive-report
  t 'receive report unread'  200 staff GET  $S/receive-report/unread-count
  if [ -n "${REPORT_UUID:-}" ]; then
    t 'receive report show'  200 staff GET  "$S/receive-report/${REPORT_UUID}"
    t 'report mgmt patch'    200 staff PATCH "$S/report-management/${REPORT_UUID}" --data-urlencode 'status=resolved'
  fi
  t 'report management index' 200 staff GET $S/report-management
  RR_KEY="e2e_api_${STAMP}"
  t 'report reason create'   '200|201' staff POST $S/report-reasons \
    --data-urlencode "key=${RR_KEY}" --data-urlencode "value_en=${TAG}" --data-urlencode "value_my=${TAG}" --data-urlencode 'is_active=0'
  ID="$(jval data.id)"
  if [ -n "$ID" ]; then
    queue_delete 'report reason' DELETE "$S/report-reasons/$ID"
    t 'report reason update' 200 staff PUT "$S/report-reasons/$ID" \
      --data-urlencode "value_en=${TAG} v2" --data-urlencode "value_my=${TAG} v2"
  elif [ "$HTTP" = 201 ]; then
    # The resource exposes no id, so PUT/DELETE /report-reasons/{id} cannot be reached by API.
    skipt "report reason update/delete — response has no id; row key=${RR_KEY} (inactive) must be removed in DB"
    RR_LEFTOVER="$RR_KEY"
  fi

  section 'STAFF — lookups, admin (read-only)'
  t 'redemptions'            200 staff GET  $S/redemptions
  t 'tiers'                  200 staff GET  $S/tiers
  TIER_ID="$(jany data.0.id data.data.0.id)"
  if [ -n "$TIER_ID" ] && command -v jq >/dev/null && ! printf '%s' "$BODY" | jq -e '(.data.data? // .data)[0] | has("icon_image_url") and has("card_image_url")' >/dev/null; then
    printf 'FAIL missing tier artwork URLs\n'
    fail=$((fail+1))
  fi
  [ -n "$TIER_ID" ] && t 'tier show' 200 staff GET "$S/tiers/$TIER_ID"
  [ -n "$TIER_ID" ] && t 'tier expiry' '200|403' staff GET "$S/tiers/$TIER_ID/expiry"
  t 'reward categories'      200 staff GET  $S/rewards-categories
  t 'announcement categories' 200 staff GET $S/announcement-categories
  t 'relation types'         200 staff GET  $S/customer-relation-types
  # role:admin — 403 is a valid answer for a non-admin staff account
  t 'settings'               '200|403' staff GET $S/settings
  t 'settings age limit'     '200|403' staff GET $S/settings/age-limit
  t 'change logs'            '200|403' staff GET $S/logs
  t 'change logs export'     '200|403' staff GET $S/logs/export
  t 'request logs'           '200|403' staff GET $S/request-logs
  t 'users'                  '200|403' staff GET $S/users
  t 'permission resources'   '200|403' staff GET $S/permission-resources
  t 'roles'                  '200|403' staff GET $S/roles
  for rb in customers users announcements faqs customer-relation-types policy terms-and-conditions; do
    t "recycle bin $rb"      '200|403' staff GET "$S/recycle-bin/$rb"
  done

  section 'STAFF — reports'
  for r in all-transactions customer-master point-earning point-redemption manual-adjustment \
           expired-transactions tier-upgrades points-expiry bill-cancel system-audit-log; do
    t "report $r"            '200|403' staff GET "$S/reports/$r"
    t "report $r export"     '200|403' staff GET "$S/reports/$r/export"
  done
fi

# ===========================================================================
section 'CLEANUP — staff-created content (API)'
# ===========================================================================
if [ "$KEEP_DATA" = 1 ]; then
  skipt 'API cleanup — KEEP_DATA=1'
elif [ "${#CLEANUP[@]}" -eq 0 ]; then
  printf '  nothing to delete\n'
else
  # Reverse order: soft delete first, then the recycle-bin force delete queued right after it.
  # The queue was built create-order, with each "(recycle bin)" entry after its delete, so walk
  # it forwards — that keeps delete -> force-delete per item.
  for entry in "${CLEANUP[@]}"; do
    IFS='|' read -r label method path <<< "$entry"
    t "delete $label" '200|204' staff "$method" "$path"
  done
fi

# Customer-side teardown last: the soft delete + logout end the customer's session.
if [ -n "$CUSTOMER_TOKEN" ] && [ "$KEEP_DATA" != 1 ]; then
  # Staff suspend revokes the customer's tokens, so log in again before self-delete.
  wait_s=$(( 65 - (SECONDS - OTP_AT) )); [ "$wait_s" -gt 0 ] && { printf '  waiting %ss for the OTP cooldown...\n' "$wait_s"; sleep "$wait_s"; }
  t 'OTP request (re-login)' 200 none POST /api/v1/customer/otp/request \
    --data-urlencode "phone=${PHONE}" --data-urlencode 'purpose=login'
  t 'OTP verify (re-login)'  200 none POST /api/v1/customer/otp/verify \
    --data-urlencode "phone=${PHONE}" --data-urlencode "code=${OTP}" \
    --data-urlencode 'purpose=login' --data-urlencode 'device_name=e2e-api'
  CUSTOMER_TOKEN="$(jval data.access_token)"
  t 'customer mobile self-delete' '200|204' customer POST /api/v1/customer/me/mobile-delete \
    --data-urlencode "reason=${TAG} cleanup"
  t 'customer logout'        '200|204|401' customer POST /api/v1/customer/logout
fi
[ -n "$STAFF_TOKEN" ] && t 'staff logout' '200|204' staff POST /api/v1/staff/logout

# ===========================================================================
# summary
# ===========================================================================
total=$((pass + fail))
printf '\n%s━━━ SUMMARY ━━━%s\n' "$c_b" "$c_off"
printf '  %sPASS %d%s   %sFAIL %d%s   %sSKIP %d%s   (of %d calls)\n' \
  "$c_ok" "$pass" "$c_off" "$c_bad" "$fail" "$c_off" "$c_warn" "$skip" "$c_off" "$total"

if [ "$fail" -gt 0 ]; then
  printf '\n  %sFailed calls:%s\n' "$c_bad" "$c_off"
  for r in "${RESULTS[@]}"; do
    IFS='|' read -r st code ep label <<< "$r"
    [ "$st" = FAIL ] && printf '    %s  %-62s %s\n' "$code" "$ep" "$label"
  done
fi

printf '\n  full log: %s\n' "$LOG"
printf '\n  %sRemove the test customer + points (run on the server, needs DB):%s\n' "$c_b" "$c_off"
printf '    ./scripts/e2e-cleanup.sh --prefix=%s            # dry run\n' "$PID"
printf '    ./scripts/e2e-cleanup.sh --prefix=%s --apply%s\n' "$PID" "$([ "$REDEEM" = 1 ] && echo ' --restore-stock')"
if [ -n "${RR_LEFTOVER:-}" ]; then
  printf '    ./vendor/bin/sail artisan tinker --execute='"'"'App\\Models\\Central\\Tenant::all()->runForEach(fn()=>App\\Models\\Tenant\\ReportReason::where("key","like","e2e_api_%%")->forceDelete());'"'"'   # report reasons\n'
fi
printf '  Leftovers not covered by either: change/activity log rows, request logs, staff notifications.\n'

[ "$fail" -eq 0 ]
