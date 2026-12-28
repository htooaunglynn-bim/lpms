#!/usr/bin/env bash
#
# Removes the data created by scripts/e2e-bill-cancel.sh from a tenant.
#
# WHAT IT MATCHES
#   Customers whose member_code starts with a prefix (default "E2E-"). The onboarding QR's PID
#   becomes the customer's member_code (QrCodeService::createOnboardingCustomer), so that is the
#   exact, unambiguous handle on test accounts — no name or phone guessing.
#
# WHAT IT DELETES
#   The matched customers, force-deleted so the FK cascades actually fire. That takes care of
#   point_transactions, redemptions, tier_histories, customer_audit_logs, notification_logs,
#   notification_preferences, customer_otps, device_tokens, pos_scan_tokens, family_members,
#   chat_threads and reports.
#
#   point_ledger_entries is deleted explicitly, BEFORE the customer. That table has no foreign
#   key (only indexes), so a cascade leaves its rows behind pointing at transaction ids that no
#   longer exist. Getting this wrong is the one way this cleanup could quietly corrupt the FIFO
#   ledger for everyone else, so it is done first and counted.
#
# WHAT IT LEAVES ALONE
#   * Reward stock. A reward applied at POS decremented stock_quantity; pass --restore-stock to
#     add it back for the redemptions being deleted.
#   * pos_scan_logs and invoice_qr_codes rows, whose customer_id/claimed_by_customer_id are
#     SET NULL by their FKs. They are audit trails, not customer data.
#   * Every customer whose member_code does not match the prefix.
#
# USAGE
#   ./scripts/e2e-cleanup.sh                        # dry run — counts only, changes nothing
#   ./scripts/e2e-cleanup.sh --apply                # delete, with a confirmation prompt
#   ./scripts/e2e-cleanup.sh --apply --yes          # delete without prompting (CI)
#   ./scripts/e2e-cleanup.sh --prefix=E2E-1435      # narrow to one run
#   ./scripts/e2e-cleanup.sh --tenant=pinlon        # one tenant instead of all
#   ./scripts/e2e-cleanup.sh --apply --restore-stock
#
# Run it where artisan runs (the server or the sail container) — it needs database access, not
# just the POS token. There is no API for deleting point transactions.

set -euo pipefail

PREFIX='E2E-'
TENANT=''
APPLY=0
ASSUME_YES=0
RESTORE_STOCK=0
ARTISAN="${ARTISAN:-}"

for arg in "$@"; do
  case "$arg" in
    --apply)          APPLY=1 ;;
    --yes|-y)         ASSUME_YES=1 ;;
    --restore-stock)  RESTORE_STOCK=1 ;;
    --prefix=*)       PREFIX="${arg#*=}" ;;
    --tenant=*)       TENANT="${arg#*=}" ;;
    -h|--help)        sed -n '2,40p' "$0"; exit 0 ;;
    *) printf 'unknown option: %s (try --help)\n' "$arg" >&2; exit 2 ;;
  esac
done

# A short or wildcard prefix could match real customers. Refuse rather than risk it.
if [ "${#PREFIX}" -lt 3 ]; then
  printf 'refusing to run: --prefix must be at least 3 characters (got "%s")\n' "$PREFIX" >&2
  exit 2
fi
case "$PREFIX" in
  *%*|*_*[!-]*) : ;;
esac
if printf '%s' "$PREFIX" | grep -q '%'; then
  printf 'refusing to run: --prefix must not contain %% (got "%s")\n' "$PREFIX" >&2
  exit 2
fi

# Pick how to invoke artisan: explicit override, sail if present, else bare php.
if [ -z "$ARTISAN" ]; then
  if [ -f ./vendor/bin/sail ] && docker info >/dev/null 2>&1; then
    ARTISAN='./vendor/bin/sail artisan'
  else
    ARTISAN='php artisan'
  fi
fi

PHP_FILE="$(mktemp -t e2e-cleanup.XXXXXX)"
trap 'rm -f "$PHP_FILE"' EXIT

# The heredoc is quoted, so nothing here is expanded by bash — the three settings are injected
# as PHP literals on the first lines instead.
{
  printf '$prefix = %s;\n' "'$(printf '%s' "$PREFIX" | sed "s/'/\\\\'/g")'"
  printf '$onlyTenant = %s;\n' "$([ -n "$TENANT" ] && printf "'%s'" "$(printf '%s' "$TENANT" | sed "s/'/\\\\'/g")" || printf 'null')"
  printf '$apply = %s;\n' "$([ "$APPLY" = 1 ] && echo 'true' || echo 'false')"
  printf '$restoreStock = %s;\n' "$([ "$RESTORE_STOCK" = 1 ] && echo 'true' || echo 'false')"
  cat <<'PHP'

$tenants = \App\Models\Central\Tenant::all();

if ($onlyTenant !== null) {
    $tenants = $tenants->filter(fn ($t) => (string) $t->id === $onlyTenant);
    if ($tenants->isEmpty()) {
        echo "tenant not found: {$onlyTenant}\n";
        return;
    }
}

if ($tenants->isEmpty()) {
    echo "no tenants registered\n";
    return;
}

$grand = ['customers' => 0, 'transactions' => 0, 'ledger' => 0, 'redemptions' => 0, 'audit' => 0, 'notifications' => 0, 'stock' => 0];

foreach ($tenants as $tenant) {
    $tenant->run(function () use ($tenant, $prefix, $apply, $restoreStock, &$grand) {
        // withTrashed: the e2e run may have soft-deleted a customer via mobile-delete.
        $customers = \App\Models\Tenant\Customer::withTrashed()
            ->where('member_code', 'like', $prefix.'%')
            ->get(['id', 'member_code', 'name', 'phone', 'points_balance']);

        if ($customers->isEmpty()) {
            echo "  {$tenant->id}: nothing matching '{$prefix}%'\n";
            return;
        }

        $ids = $customers->pluck('id')->all();

        $txIds = \App\Models\Tenant\PointTransaction::whereIn('customer_id', $ids)->pluck('id')->all();

        // No FK on point_ledger_entries, so these have to be found by hand — a cascade would
        // leave them orphaned.
        $ledgerCount = $txIds === [] ? 0 : \App\Models\Tenant\PointLedgerEntry::query()
            ->whereIn('debit_tx_id', $txIds)
            ->orWhereIn('credit_tx_id', $txIds)
            ->count();

        $redemptions = \App\Models\Tenant\Redemption::whereIn('customer_id', $ids)->get(['id', 'reward_id', 'status']);
        $auditCount = \App\Models\Tenant\CustomerAuditLog::whereIn('customer_id', $ids)->count();
        $notifCount = \App\Models\Tenant\NotificationLog::whereIn('customer_id', $ids)->count();

        // Stock was decremented only when a catalog reward actually validated.
        $stockBack = $redemptions
            ->filter(fn ($r) => $r->reward_id !== null && $r->status === 'validated')
            ->groupBy('reward_id')
            ->map->count();

        echo "  {$tenant->id}:\n";
        foreach ($customers as $c) {
            printf("    - %-16s %-22s %-14s balance %s\n", $c->member_code, $c->name, (string) $c->phone, (string) $c->points_balance);
        }
        printf("      point_transactions %d, ledger_entries %d, redemptions %d, audit_logs %d, notifications %d\n",
            count($txIds), $ledgerCount, $redemptions->count(), $auditCount, $notifCount);

        if ($stockBack->isNotEmpty()) {
            $desc = $stockBack->map(fn ($n, $id) => "reward {$id} x{$n}")->implode(', ');
            echo '      reward stock to restore: '.$desc.($restoreStock ? '' : '  (pass --restore-stock)')."\n";
        }

        $grand['customers'] += $customers->count();
        $grand['transactions'] += count($txIds);
        $grand['ledger'] += $ledgerCount;
        $grand['redemptions'] += $redemptions->count();
        $grand['audit'] += $auditCount;
        $grand['notifications'] += $notifCount;

        if (! $apply) {
            return;
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($ids, $txIds, $stockBack, $restoreStock, &$grand) {
            if ($txIds !== []) {
                \App\Models\Tenant\PointLedgerEntry::query()
                    ->whereIn('debit_tx_id', $txIds)
                    ->orWhereIn('credit_tx_id', $txIds)
                    ->delete();
            }

            if ($restoreStock) {
                foreach ($stockBack as $rewardId => $qty) {
                    $reward = \App\Models\Tenant\Reward::find($rewardId);
                    if ($reward !== null && $reward->stock_quantity !== null) {
                        $reward->increment('stock_quantity', $qty);
                        $grand['stock'] += $qty;
                    }
                }
            }

            // forceDelete so the cascades fire; a soft delete would leave every child row.
            foreach (\App\Models\Tenant\Customer::withTrashed()->whereIn('id', $ids)->get() as $customer) {
                $customer->forceDelete();
            }
        });

        echo "      deleted\n";
    });
}

echo "\n";
echo $apply ? "APPLIED\n" : "DRY RUN — nothing was changed\n";
printf("customers %d, transactions %d, ledger entries %d, redemptions %d, audit logs %d, notifications %d, stock restored %d\n",
    $grand['customers'], $grand['transactions'], $grand['ledger'], $grand['redemptions'], $grand['audit'], $grand['notifications'], $grand['stock']);
PHP
} > "$PHP_FILE"

printf 'prefix    %s%%\n' "$PREFIX"
printf 'tenant    %s\n' "${TENANT:-all}"
printf 'mode      %s\n\n' "$([ "$APPLY" = 1 ] && echo 'APPLY (deletes data)' || echo 'dry run')"

if [ "$APPLY" = 1 ] && [ "$ASSUME_YES" != 1 ]; then
  # Show the dry run first so the confirmation is informed, not blind.
  printf 'Listing what would be deleted...\n'
  sed 's/^\$apply = true;/$apply = false;/' "$PHP_FILE" > "${PHP_FILE}.dry"
  $ARTISAN tinker --execute="$(cat "${PHP_FILE}.dry")"
  rm -f "${PHP_FILE}.dry"
  printf '\nThis permanently deletes the customers listed above and all their data.\n'
  read -r -p 'Type DELETE to proceed: ' answer
  [ "$answer" = 'DELETE' ] || { printf 'aborted\n'; exit 1; }
  printf '\n'
fi

$ARTISAN tinker --execute="$(cat "$PHP_FILE")"
