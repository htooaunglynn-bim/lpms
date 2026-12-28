# Architecture reference

BIM-LPMS-BACKEND is a Laravel 12 backend with separate central and hospital
databases. See [progress.md](../progress.md) for locked versions and
[implemented features](features.md) for the domain overview.

## Tenancy and provisioning

[Tenancy configuration](../config/tenancy.php) enables database, cache,
filesystem, queue, and display-timezone bootstrappers. Requests resolve the
tenant from its domain before tenant model access. Tenant jobs need the same
context. Central records retain their central connection. Spatie permissions
use a tenant-specific cache key while tenancy is active and revert to the
central key at teardown.

The [TenancyServiceProvider](../app/Providers/TenancyServiceProvider.php)
dispatches [ProvisionTenant](../app/Jobs/Central/ProvisionTenant.php) after
tenant creation. The job prepares the database, applies tenant migrations and
seed data, and reports provisioning status. Central can inspect and retry it.
Archive preserves the database. Purge is a separate privileged operation.
Central migrations live at the root of `database/migrations`; per-hospital
migrations live in `database/migrations/tenant`.

### Hospital provisioning and financial behavior · AR-01–09

Central offers `hospital-standard` as the sole hospital template and default. The template applies at provisioning only. Silver, Gold, Platinum and Diamond start at 0, 50,001, 150,001 and 250,001 with 0.5 multipliers. Defaults are 365 days for point expiry, a 5,000 MMK minimum invoice, 1,000 minimum redemption balance, 10 daily transactions, minimum primary age 16 and default formula percent 100. Existing settings and tier overrides remain authoritative. Demo seeding must leave an existing tenant untouched.

A retired setup key is invalid for new requests. Recovery and queued provisioning must stop on unsupported saved keys before migrations or seeding. Before any separate transition, preserve the original metadata and configuration privately. Inventory jobs, active operations, reviews, corrections, grants, bill aliases, credit lots, rate snapshots and qualification state. Reconcile outstanding items against authoritative evidence. Obtain separate approval for any metadata change. Never reapply a template, replay unknown financial writes, re-tier customers or rewrite the ledger. For code rollback restore the prior backend revision and matching workers together after checking for outstanding operations. No schema rollback is required.

The read-only local AR inventory on 2026-12-28 found one historical assignment, 91 recorded split payments, one pending review, no wallet operations and no populated `rolling_at` values. Keep that assignment and its original metadata intact pending review. Verify the pending review and original payment links before any separately authorized transition. Do not infer remote state from this inventory.

[Wallet policy](api-contract/aryu-frontend.md#points-and-wallet-policy) resolves both rates and the active default formula together. Discount each redeemed point by `wallet.point_spend_mmk` MMK. Pass only the remaining cash after wallet and discount to `PointsService`. For the standard formula substitute `wallet.point_earn_unit_mmk` for `percent` in memory. Apply the effective primary tier multiplier once and floor the result. Invoice variables, threshold and tier rates remain independent. New installation defaults are 365 days, 100 MMK per redeemed point and a 10,000 MMK earning denominator. At the provisioned 0.5 multiplier, 100,000 MMK eligible cash earns 5 points.

Existing tenants retain their original redemption value (10,000 MMK when absent), effective denominator (built-in 100), existing expiry and tier overrides. A custom formula with no equivalent unit, including a positive fractional denominator or one above 999999999, continues through the existing engine. The returned unit is null and automatic conversion stops for review. Conflicting or invalid rates require reconciliation. For example, at a multiplier of 0.01, 100,000 MMK earns 10 points with denominator 100 and zero with 10,000. Changing existing rates requires separate approval. Read historical evidence from the posting. Never recalculate it from current policy.

### Wallet provisioning and existing installations

Only a newly created Central tenant receives the pending setup marker `install_wallet_defaults`. After tenant migrations and baseline seeders, provisioning adds the hospital template's installation settings once. SettingsSeeder recognizes the same marker and skips existing values. The existing expiry migration already supplies 365 days. The two new rates come from WalletPolicy defaults. ProvisionTenant replaces the pending setup record with its completed summary. Applying the template again or seeding an older tenant cannot opt it into new rates. Feature activation and direct Admin grants remain separate.

For existing installations, use the [scoped preview, migration and rollback procedure](wallet-policy-uat.md). Keep the previous rates and the approved preview. The migration only renames or inserts settings inside the tenant transaction. A bill reads the policy together under lock and records the effective formula, variables, multiplier, cash and rates alongside the existing posted amounts. Ordinary payments never acquire a historical settlement split. A replay returns the original posting. An unsupported formula continues through the existing points evaluator and blocks automatic migration.

For MySQL, [TenantProvisioningService](../app/Services/Central/TenantProvisioningService.php)
checks schema existence on a separate connection so the Central transaction's
snapshot cannot hide a newly created database. Each check uses `DB::build()`
to register `provisioning_catalog` from the current database template.
The `finally` block purges the live connection. Laravel retains the named
configuration in memory and the next check replaces it.

## Identity and clients

| Audience | Host | Access |
| --- | --- | --- |
| Central | Central domain | Central administrator login and Sanctum, with central roles and permissions |
| Staff | Tenant domain | Staff login and Sanctum, with tenant status and staff permissions |
| Customer | Tenant domain | Public content and OTP routes, then Sanctum for authenticated customer operations |
| LPMS | Tenant domain | Tenant-specific POS slug and integration bearer token |

Check [the API index](api-contract/endpoints.md) for individual routes. Tenants
can override feature defaults in [the registry](../config/tenant-features.php).
Check route middleware for per-operation access. The Filament panel is a
central administration surface separate from the API.

## Queues, notifications, and service settings

- Redis backs the local cache, sessions, and queues. Horizon runs Redis jobs.
  The [scheduler](../routes/console.php) covers points expiry and reminders,
  announcement and policy expiry, reward status sync, dependent unlinking,
  pruning of OTPs, POS scans, audits, SMS and monitoring records, and alerts.
- The notification registry supports tenant event and locale template
  configuration and routing to staff roles. FCM data messages use the tenant
  credential first, then the platform credential if sharing is allowed.
  Credentials are managed and validated through the Central API. Device
  registration and validation are exposed through the Customer API. See
  [TenantFirebase](../app/Services/Notifications/TenantFirebase.php).
  Central credential records use encrypted casts; see [credential security](credential-security.md)
  for legacy conversion, audit redaction and APP_KEY recovery requirements.
- SMSPoh settings are managed centrally and can have tenant overrides. The
  configured callback posts to `/webhook/smspoh-v3-delivery-receipt`.
  [SMS configuration](../config/sms.php) defines transport, OTP modes and
  retention. Mobile login and registration queue an SMSPoh Verify request
  using the effective account and the tenant's SMS template. The backend holds
  the provider request ID and verifies the submitted code before issuing the
  customer token. A credential change can require requesting a new code.
  The central SMS log shows provider acceptance for Verify requests. The
  regular SMS delivery receipt callback applies to REST SMS sends.
  See [SMSPoh Verify API v3](https://smspoh.com/developers/verify-api).
  Use the local log transport when no messages should be sent.
- Audit, application activity, and request records answer different operational
  questions. Central monitoring exposes fleet metrics, task runs, issues,
  alerts, and maintenance operations. Horizon and Telescope provide
  queue and application diagnostics according to their configuration.
- Proxy headers are trusted outside production. With `APP_ENV=production`,
  forwarded headers do not determine request IP/scheme. Explicit HTTPS URL
  generation from `APP_URL` remains unchanged. See [monitoring cleanup](monitoring-cleanup.md).
- Local storage and S3-compatible storage are configured in
  [filesystems.php](../config/filesystems.php). Use the
  [example environment](../.env.example) for local defaults and keep environment
  credentials outside the repository.

## Wallet corrections

Read the [wallet correction rules](wallet-corrections.md) before changing wallets, permissions, refunds or history. Never replace any existing row UUID. Keep original amounts, references and point links. Separate create and approve grants across roles and forbid self-review. Only approval posts a signed difference or zero-value information row. Respect original credit expiry, reserve both bill IDs and resolve either to one payment. Keep staff, mobile, POS and Central operator guides aligned.

## Historical refund reviews

Existing [full refund reviews](wallet-refund-reviews.md) use separate requester and supervisor roles. A zero hold preserves the original payment. Settlement restores valid redeemed points, recovers earnings and credits the original wallet share once. Counter payments require trusted confirmation.
