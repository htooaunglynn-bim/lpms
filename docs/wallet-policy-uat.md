# Wallet policy rollout and rollback · WP-10

Owner-run only after a separately approved UAT deployment. No schema DDL, seeding or global migration is needed for this change. Use Bash in the existing Laravel container, from the deployed Laravel root. Confirm the image, environment, database mapping, tenant ID and Central HTTPS host against the independent UAT inventory. The repository identifies the registered Aryu domain but does not establish an immutable UAT ID. Never use the demo slug as evidence. Stop on a mismatch, nonzero exit, unexpected response, stale preview or ambiguous write. Reconcile from fresh reads and the audit trail before considering another write. Keep the terminal and evidence private. No tracing or provider delivery.

## 1. Read-only identity and preflight

Use the actual existing Aryu UAT ID. The guard checks the registered tenant and configured Central host before either API is used. It deliberately rejects an environment other than literal `uat`. A different environment label requires independent verification before adapting this procedure.

```bash
set +x
set -euo pipefail
cd /var/www/html
export ARYU_DOMAIN=aryu-uat-lpms.bimats.com
read -r -p 'Independently verified Aryu UAT tenant ID: ' ARYU_ID
read -r -p 'Verified Central UAT hostname only: ' CENTRAL_HOST
read -r -p 'Authorized tenant Staff Admin UUID: ' STAFF_UUID
export ARYU_ID CENTRAL_HOST
[[ $ARYU_ID =~ ^[a-zA-Z0-9_-]+$ && $CENTRAL_HOST =~ ^[a-zA-Z0-9.-]+$ && $STAFF_UUID =~ ^[a-fA-F0-9-]{36}$ ]]
wallet_identity() {
  php -r '
  try {
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    throw_unless(app()->environment("uat") && in_array(getenv("CENTRAL_HOST"),config("tenancy.central_domains"),true));
    $domain = \Stancl\Tenancy\Database\Models\Domain::where("domain",getenv("ARYU_DOMAIN"))->sole();
    $tenant = $domain->tenant()->sole();
    throw_unless((string)$tenant->getTenantKey() === getenv("ARYU_ID") && $tenant->isActive() && $tenant->isProvisioned());
    throw_unless(($tenant->getAttribute("setup_template")["key"] ?? null) === "hospital-standard");
    dump(["tenant"=>$tenant->id,"host"=>$domain->domain,"template"=>"hospital-standard","database"=>$tenant->database()->getName()]);
  } catch (\Throwable $error) {
    fwrite(STDERR, "UAT identity or database check failed. Stop and verify the target.\n");
    exit(1);
  }'
}
wallet_identity
php artisan help wallet:policy
wallet_policy() {
  wallet_identity || return 1
  php artisan wallet:policy "$@" --target-env=uat --tenant="$ARYU_ID" --domain="$ARYU_DOMAIN" --staff="$STAFF_UUID"
}
wallet_policy preview
```

Enter a current Central super admin token only at the hidden command prompt. Compare the printed database with inventory. The command checks the effective connection and shows feature flags, the Staff UUID, active status, Admin role, direct and effective grants, the active default department entry and variables, effective wallet values, legacy row ID, planned rename and inserts, and per-tier estimates at 10,000, 100,000 and 1,000,000 MMK after the minimum. A null legacy ID means no active legacy key. Keep the preview, fingerprint and original values for rollback. For the complete department list and stored wallet rows, including type and identity, use this scoped read.

```bash
wallet_identity
php -r '
try {
  require "vendor/autoload.php";
  $app = require "bootstrap/app.php";
  $app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
  throw_unless(app()->environment("uat"));
  $t=\App\Models\Central\Tenant::findOrFail(getenv("ARYU_ID"));
  throw_unless($t->domains()->where("domain",getenv("ARYU_DOMAIN"))->exists());
  $t->run(function () use ($t) {
    throw_unless(\Illuminate\Support\Facades\DB::connection()->getDatabaseName()===$t->database()->getName());
    dump(\App\Models\Tenant\Setting::where("group","wallet")->whereIn("key",["expiry_days","point_value_mmk","retired_point_value_mmk","point_spend_mmk","point_earn_unit_mmk"])->get(["id","key","type","value"])->toArray());
    dump(\App\Models\Tenant\Setting::get("points","department_formulas",[]),\App\Models\Tenant\Tier::pluck("points_multiplier","id")->all());
  });
} catch (\Throwable $error) {
  fwrite(STDERR, "UAT identity or database check failed. Stop and verify the target.\n");
  exit(1);
}'
```

Stop for different duplicate values, invalid or out-of-range settings, unsupported custom formulas, missing evidence or identity differences. A custom formula keeps its original runtime calculation and reports a null earning unit. No approved transition exists for it. A stale fingerprint cannot authorize another plan.

## 2. Reviewed compatibility migration

Only after review, quiesce competing settings edits and payment traffic, preserve the preflight evidence and confirm the database backup. The fingerprint binds the tenant, formula and policy plan. Use a fresh preview after any intervening change.

```bash
wallet_identity
read -r -p 'Reviewed preview fingerprint: ' PLAN
[[ $PLAN =~ ^[0-9a-f]{64}$ ]]
wallet_policy migrate --fingerprint="$PLAN" --reason='Preserve verified wallet rates under canonical keys'
wallet_policy preview
```

Expect the original effective values, no outstanding inserts or rename and the original row IDs. A sole legacy key is renamed in place. An equal duplicate is renamed to `retired_point_value_mmk`. No row is deleted. Missing original rates use 10,000 MMK per point and the existing percent or built-in 100. A missing original expiry keeps the former no-expiry behavior. New installation values 365 / 100 / 10,000 are comparison data only. At 100,000 eligible MMK, a multiplier of 0.5 yields 500 points at 100 and 5 at 10,000. At 0.01 the change is 10 to 0. At 0.001 it is 1 to 0. All standard template tiers currently use 0.5. Do not adopt new business rates without separate approval.

## 3. Explicit access

Confirm both wallet and staff_settings already enabled. If either is off, stop for independent enablement approval. Send only the editor flag. This helper prompts separately for each short-lived credential, passes it over stdin and does not follow redirects. Use Central credentials only for Central and the selected active Staff Admin session only for Staff.

```bash
wallet_request() {
  wallet_identity >&2 || return 1
  local plane=$1 method=$2 path=$3 host token result
  local -a body=()
  case "$plane" in
    Central) host=$CENTRAL_HOST ;;
    Staff) host=$ARYU_DOMAIN ;;
    *) return 1 ;;
  esac
  if [[ $method == PUT ]]; then body=(--data "$4"); fi
  read -r -s -p "$plane UAT token: " token
  printf '\n' >&2
  [[ -n $token && $token != *$'\r'* ]] || return 1
  result=$(printf 'Authorization: Bearer %s\n' "$token" |
    curl --silent --show-error --fail-with-body --proto '=https' --header @- \
      --header 'Accept: application/json' --header 'Content-Type: application/json' \
      --request "$method" "${body[@]}" --write-out '%{http_code}' "https://$host$path") || return 1
  [[ ${result: -3} == 200 ]] || return 1
  printf '%s\n' "${result%???}"
}
FEATURES="/api/central/v1/tenants/$ARYU_ID/features"
SETTINGS=/api/v1/staff/settings
wallet_identity
wallet_request Central GET "$FEATURES"
wallet_request Central PUT "$FEATURES" '{"features":{"wallet_policy_settings":true},"reason":"Enable reviewed wallet policy administration","notify_tenant_admins":false}'
wallet_policy preview
```

Expect HTTP 200, no notification requested and all three features true. Confirm that opening credit, cashier and settlement remain unchanged. Verify the selected user's UUID, active status and Admin role. Skip the grant if already authorized. The command adds one direct web permission and records the operator and reason. It never synchronizes roles.

```bash
wallet_policy grant --reason='Authorize selected active Staff Admin for wallet configuration'
wallet_policy preview
```

## 4. Staff readback and no-change save

Expect HTTP 200 with the migrated values. Compare the no-change body with the reviewed preview before sending. Keep other administrators out of the settings screen during this check. A real rate change requires separate approval.

```bash
wallet_identity
CURRENT=$(wallet_request Staff GET "$SETTINGS?group=wallet")
printf '%s\n' "$CURRENT"
wallet_request Staff GET "$SETTINGS?group=wallet&key=point_spend_mmk"
BODY=$(printf '%s' "$CURRENT" | php -r '
$r=json_decode(stream_get_contents(STDIN),true,512,JSON_THROW_ON_ERROR);
$w=$r["data"]["wallet"] ?? [];
if (($r["success"] ?? false)!==true || count($w)!==3) exit(1);
foreach (["expiry_days","point_spend_mmk","point_earn_unit_mmk"] as $key) if (!is_int($w[$key] ?? null)) exit(1);
echo json_encode(["wallet"=>$w],JSON_THROW_ON_ERROR);')
printf '%s\n' "$BODY"
read -r -p 'Type SAME after confirming unchanged values: ' CONFIRM
[[ $CONFIRM == SAME ]]
wallet_request Staff PUT "$SETTINGS" "$BODY"
wallet_request Staff GET "$SETTINGS?group=wallet"
wallet_policy preview
```

Expect `Settings updated successfully.` with null data and identical values on refetch. No duplicate settings audit entry or customer alert should appear. Verify a separate ordinary Staff session gets 403. Do not perform financial transactions on existing customer records.

## 5. Rollback

Use only the commands corresponding to access newly enabled in this rollout. A role-derived permission is unaffected by direct revocation. Restore separately approved rate edits through the same Staff PUT with the verified prior values before removing access. Confirm by GET. Never recalculate prior bills or change credit dates.

```bash
wallet_identity
wallet_policy revoke --reason='Withdraw direct wallet policy grant from this rollout'
wallet_request Central PUT "$FEATURES" '{"features":{"wallet_policy_settings":false},"reason":"Disable wallet policy editing after review","notify_tenant_admins":false}'
wallet_policy preview
```

Keep the canonical configuration and compatible backend for an access rollback. For a binary downgrade, freeze traffic and compare the original preview, current rows and audit history. The old release reads only the legacy redemption setting and global formula. Under separately reviewed database change control, reverse the recorded rename by original row ID, including any retired equal duplicate. If the original had no legacy row, verify the old fallback is equivalent or restore an explicitly reviewed legacy value before switching binaries. Retain added canonical rows and unchanged UUIDs. Reconcile subsequent policy edits, differing percent values and new installations before allowing old code to settle bills. Do not delete rows, run a global rollback or restore a stale ledger backup. Stop if equivalence cannot be demonstrated.
