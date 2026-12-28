# Wallet corrections

Hospital staff can correct a top-up amount, a payment bill ID or the note on either transaction. A settled bill amount, payment split, linked points, refund and expiry are outside this workflow. Top-ups never earn points.

```mermaid
flowchart TD
  A[Staff selects original transaction UUID] --> B[Submit changed values and reason]
  B --> C[Pending WCR request]
  C --> D{Decision}
  D -->|Requester cancels| E[Cancelled, no posting]
  D -->|Reviewer rejects with reason| F[Rejected, no posting]
  D -->|Independent approval| G{Recheck funds and references}
  G -->|Conflict| C
  G -->|Valid| H[Append one signed wallet entry and mark approved atomically]
```

## Permissions and endpoints

The tenant must have the wallet feature enabled. Hospital admins use the staff roles API, for example `PUT /api/v1/staff/roles/{role}` with `{"wallet_correction":"create"}` for Support. Choose exactly one of `none`, `view`, `create` or `approve`. The last two include queue access. Seeded admin reviews only. A user with both grants across roles cannot act. A requester who later becomes a reviewer still cannot review their own request. Ordinary matrix edits preserve this separate grant. Replacing a non-admin role via POST clears omitted correction access.

All paths below start at `/api/v1/staff/wallet/corrections`. Customer and POS clients cannot submit requests.

| Method and suffix | Grant | Behavior |
| --- | --- | --- |
| GET | wallet.correction.view | Filter by status, transaction_uuid, search, page and per_page. Read records from data.data. |
| POST | wallet.correction.create | Supply original transaction_uuid, reason (3–500 characters) and at least one changed value. Only one pending request per original. |
| POST /{uuid}/approve | wallet.correction.approve | Use the request UUID. Approve exactly once. |
| POST /{uuid}/reject | wallet.correction.approve | Requires a reason of 3–500 characters. |
| POST /{uuid}/cancel | wallet.correction.create | Only the requester can withdraw a pending request. |

```json
{"transaction_uuid":"7dc011c7-6953-40e3-9624-32dda5e43b43","corrected_amount":5000,"reason":"Receipt confirms 5000 MMK"}
```

```json
{"transaction_uuid":"91afb487-4514-41c9-ab02-ecb3a49aa007","bill_reference":"BILL-002","reason":"Transposed invoice number"}
```

Send the final positive amount up to 999,999,999 MMK. Use up to two decimal places. A note may contain up to 500 characters. Send null to clear it. The request records the requester, reviewer, reason, timestamps and before/after values. Pending, cancelled and rejected requests never affect spendable funds. A failed approval rolls back and stays pending. Expect 403 for forbidden actions, 409 for conflicts and 422 for invalid values or insufficient funds.

## Ledger examples

Each line below has its own immutable UUID. Reference suffixes are abbreviated. The two examples are independent.

| Table | Type or state | reference_type | reference_id | bill_reference | Signed MMK |
| --- | --- | --- | --- | --- | ---: |
| wallet_transactions | topup | wallet_topup | RCPT-1 | null | +50,000 |
| wallet_corrections | pending → approved | wallet_transaction | WCR-A | null | −45,000 proposed |
| wallet_transactions | correction_deduct | wallet_correction | WLT-COR-DE-A | null | −45,000 |
| wallet_transactions | pay_bill | bill_payment | BILL-001 | BILL-001 | −1,000 |
| wallet_corrections | pending → approved | wallet_transaction | WCR-B | BILL-001 | 0 proposed |
| wallet_transactions | correction_info | wallet_correction | WLT-COR-INF-B | BILL-002 | 0 |

Only approval creates the third line in each example. The first top-up now contributes 5,000. Changing that to 8,000 later posts +3,000 as `correction_add` with a `WLT-COR-ADD-` reference. Compute totals from signed ledger amounts once. History exposes `is_corrected`, `effective_amount`, `effective_bill_reference`, `effective_note` and `latest_correction_reference`. Correction responses include original and posting UUIDs.

The original amount, receipt, bill ID, UUID and balance snapshot stay intact. Every positive top-up and refund tracks its unspent amount, even with expiry disabled. Payments consume the earliest expiry first, then non-expiring credits oldest first. An amount correction adjusts only its original credit. It never creates a second spendable credit or changes the expiry date. A deduction cannot use other top-ups or refunds. An expired top-up cannot be increased.

For example, spending 10,000 from a 50,000 receipt leaves 40,000. Correcting it to 5,000 requires a 45,000 deduction. Even with another 7,000 in the wallet, approval returns HTTP 422 WALLET_INSUFFICIENT_BALANCE. The request stays pending and history remains unchanged.

A refunded bill cannot be corrected. Old and approved bill IDs stay reserved. Searching staff wallet history by any of them returns the payment, posted corrections and refund together. Type, customer and date filters still apply. Both resolve to the same historical payment. Original point links stay unchanged.

## Storage and rollout

The tenant migration derives `reference_id` from the existing unique `reference` and `reference_type` from the ledger type. Client references remain intact. Generic generated top-ups and refunds use WLT-ADD and WLT-REF. Refunds use wallet_refund. Expiry uses wallet_transaction and WLT-EXP while retaining expired_credit_uuid.

Pause wallet writes, including expiry jobs, while migrating. The reference migration populates wallet_references. The subsequent credit migration replays each affected wallet in posting order using exact minor units. It fills missing non-expiring credit amounts and checks them against the stored balance. It preserves historic posted adjustments, including any previous deduction from pooled funds. It does not issue compensation. Investigate a reconciliation error before resuming writes. Re-running skips completed wallets. Rolling back does not remove tracked amounts. Run tenant migrations and PermissionsSeeder, refresh cached routes and workers, then assign the requester role. Run the permission seeder when enabling wallets on previously disabled tenants. Do not drop the correction trail. Rollback refuses to discard requests.

## Historical refund reviews

Existing [full refund reviews](wallet-refund-reviews.md) use separate requester and supervisor roles. A zero hold preserves the original payment. Settlement restores valid redeemed points, recovers earnings and credits the original wallet share once. Counter payments require trusted confirmation.

## Staff financial permission discovery

AFD-01 covers the Staff Admin catalog on `pre-develop`. An authenticated Admin on an active tenant calls `GET /api/v1/staff/permission-resources` without a body. Existing authentication and role failures remain 401 and 403. The seven general resources and their none, view, edit and full levels stay unchanged. Read the optional list separately from `data.resources`. An ordinary wallet on the configured UAT host receives this additional field under `data`.

```json
{
  "financial_permissions": [
    {"key":"wallet_correction","label":"Transaction Correction","levels":["none","view","create","approve"]}
  ]
}
```

The resolved domain record must belong to the current tenant and match an exact entry in `config/staff-permissions.php` under `financial_discovery_domains`. Only `aryu-uat-lpms.bimats.com` is listed. Omit the field for other hosts, including aliases, Pinlon and production, or when wallet is disabled. [Historical review](wallet-refund-reviews.md#access-and-api) grants remain separate. Do not request them through the role editor. Catalog visibility confers no authority. Central, mobile and POS contracts are unchanged.

Use these keys at the top level of the existing Staff role POST or PUT body. For example, send `{"name":"Correction desk","wallet_correction":"create"}` to `POST /api/v1/staff/roles` for a new role. POST can replace an existing role by name. Use PUT for edits and omit unchanged financial fields. Invalid levels and restricted Admin selections return 422. Keep independent reviewers, active staff checks and the self-review prohibition. No ledger, role or permission write occurs in discovery.

### Owner checks on Aryu UAT

After a separately approved rollout, run from the deployed Laravel root. Keep all output private. First verify the unique central record against the independently known Aryu UAT tenant ID and database. Stop on any discrepancy, inactive tenant or unexpected configuration.

```sh
php artisan tinker --execute='
$host = "aryu-uat-lpms.bimats.com";
$d = \Stancl\Tenancy\Database\Models\Domain::where("domain", $host)->sole();
$t = $d->tenant()->sole();
dump(["allowlist" => config("staff-permissions.financial_discovery_domains"), "domain" => $d->domain, "tenant" => $t->getTenantKey(), "database" => $t->database()->getName(), "status" => $t->status, "template" => $t->getAttribute("setup_template")["key"] ?? null, "wallet" => app(\App\Support\Features\TenantFeatures::class)->enabled("wallet", $t)]);
'
```

Enter the verified tenant ID when prompted. This lists matching definitions across guards and financial assignments by role. Compare the output before and after discovery. Expect three correction definitions under `web` for a provisioned wallet. Only a review-enabled wallet needs the three refund definitions. Historical definitions alone do not enable reviews.

```sh
printf 'Verified Aryu UAT tenant ID: '
read -r ARYU_ID
ARYU_ID="$ARYU_ID" php artisan tinker --execute='
$host = "aryu-uat-lpms.bimats.com";
$d = \Stancl\Tenancy\Database\Models\Domain::where("domain", $host)->sole();
$t = $d->tenant()->sole();
throw_unless($d->domain === $host && config("staff-permissions.financial_discovery_domains") === [$host] && $t->getTenantKey() === getenv("ARYU_ID") && $t->status === "active", "Check UAT identity");
$t->run(function ($tenant) {
    $db = \Illuminate\Support\Facades\DB::connection("tenant");
    throw_unless($db->getDatabaseName() === $tenant->database()->getName(), "Check tenant database");
    $names = ["wallet.correction.view", "wallet.correction.create", "wallet.correction.approve", "wallet.refund", "wallet.refund.review.view", "wallet.refund.review.approve"];
    dump($db->table("permissions")->whereIn("name", $names)->orderBy("name")->get(["name", "guard_name"]));
    dump($db->table("role_has_permissions as rp")->join("roles as r", "r.id", "=", "rp.role_id")->join("permissions as p", "p.id", "=", "rp.permission_id")->whereIn("p.name", $names)->orderBy("r.id")->orderBy("p.name")->get(["r.id", "r.name as role", "r.deleted_at", "p.name as permission", "p.guard_name"]));
});
'
```

With a private Staff Admin token already available in the shell, inspect the catalog. Keep shell tracing disabled. Expect HTTP 200 and the policy-specific response above.

```sh
printf 'Authorization: Bearer %s\n' "${STAFF_ADMIN_TOKEN:?Set a private UAT Staff Admin token}" |
  curl --silent --show-error --fail-with-body --header @- --header 'Accept: application/json' \
    --write-out '\nHTTP %{http_code}\n' https://aryu-uat-lpms.bimats.com/api/v1/staff/permission-resources
```

No seeder command applies to AFD-01. Do not rerun the general permission seeder for this check. Provisioning already defines eligible permissions and the existing Staff role writer uses `Permission::findOrCreate` for selected grants. If definitions are missing, reconcile the guard, policy and tenant evidence before considering a manual backfill. Any separately approved backfill must verify a single explicit tenant and its configured domain, insert only missing eligible web definitions, preserve all assignments and stay outside automated setup.

Rollback removes the allowlist entry through the existing release process. Refresh cached configuration through that process. No database rollback is required.
