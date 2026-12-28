# Monitoring cleanup rollout

The third-party Vigilance diagnostics package is removed. Application monitoring
continues using `tenant_task_runs`, `tenant_issues`, central alerts, their recorders,
and `monitoring:prune`. Horizon, Telescope, queues, scheduler and tenant watcher
restoration remain. The versioned Central/Staff/Customer/LPMS contracts are unchanged;
the removed dashboard routes were outside the four Scramble audiences.

## Proxy policy

At the owner's request, `APP_ENV=production` no longer trusts forwarded proxy
headers. Other environments retain proxy trust. This uses APP_ENV directly during
HTTP middleware configuration, before Laravel loads configuration; it no longer
depends on a diagnostics flag. Production request IP/scheme now reflect the direct
connection. Existing HTTPS URL generation when APP_URL starts with https remains.
No other middleware, authentication, tenancy or rate-limit policy is removed.

## Deployment order

1. Back up central and tenant databases, including any retained archived databases,
   before running the forward cleanup. Package telemetry/history loss is intended.
   APP_KEY is unchanged; follow the separate credential-security backup procedure.
2. Deploy source and the committed lockfile, then install from that lockfile using
   the deployment workflow. Exactly three packages are removed: `anousss007/vigilance`,
   `gehrisandro/tailwind-merge-laravel`, and `gehrisandro/tailwind-merge-php`.
   Remaining package blocks/versions are unchanged. No other package is upgraded.
3. Run central migration and then tenant migration for every tenant:

   ```bash
   # Local Sail; deployed servers use php artisan directly.
   ./vendor/bin/sail artisan migrate --force
   ./vendor/bin/sail artisan tenants:migrate --force
   ./vendor/bin/sail artisan optimize:clear
   ```

   The new `2026_12_08_000001_drop_vigilance_tables.php` files are self-contained,
   guarded and safe to repeat. Central cleanup pins the central connection; tenant
   cleanup uses the current tenant connection. No previously run migration is edited.
   Existing business/application monitoring tables are never included.
   Check the retained archived tenant inventory too: if an archive is excluded from
   normal tenant enumeration, apply this exact tenant migration file inside that
   tenant's context before declaring cleanup complete. Do not restore an archived
   account merely to migrate it. Missing/unavailable databases require investigation.
4. Restart the application's own Horizon/workers and scheduler through its existing
   supervisor/deployment workflow. Verify Central monitoring, OTP log transport,
   credential masking, device registration, domain boundaries and queue handling.
   Compare routes/schedules: only 28 package routes and four package scheduled
   entries should disappear. Keep `monitoring:prune` and `alerts:scan`.
5. Remove obsolete VIGILANCE_* deployment variables. Do not change APP_KEY or
   application provider credentials. Run `scripts/verify-vigilance-removal.php`
   only in its designated disposable local verification environment.

## Cleanup scope and rollback

The exact 20 table names are listed in each forward migration. The installed
package schema and disposable central inventory had no foreign keys; cleanup uses
child-before-parent ordering and never disables foreign-key checking globally.
The disposable tenant inventory contained no copies, but the guarded tenant
migration covers older installations that retained package tables there.

`down()` deliberately does nothing: empty replacement tables would not recover
history. To roll back, restore the pre-removal source/lockfile and install its
locked dependencies, then restore the removed monitoring tables from the protected
backup without overwriting newer business data. Restart workers and verify. Review
the old proxy-flag coupling if reverting bootstrap/app.php: production must retain
the owner's requested no-trust policy. No real deployment is performed by this task.

Changed areas: composer.json/lock; bootstrap/app.php and providers; config/audit.php;
removed package config/provider/auth middleware and 118 package-only Blade views;
routes/console.php; shared watcher/controller/provider comments; two new cleanup
migrations; ProxyTrustPolicyTest and VigilanceRemovalTest; verification script;
README, architecture/security documentation and progress.md.

## Local verification (2026-12-08, Asia/Yangon)

Disposable project `bim_lpms_verify_c288` only: central localhost, Pinlon,
Aryu and test-hospital. Pest: 1837 passed, 21 existing skips, 10206 assertions;
Pint: 948 files passed. API script: 188 passed / 0 failed / 4 fixture skips;
bill script: 28 passed / 0 failed / 1 reward fixture skip. Independent curl:
41 credential/device/tenant assertions, two sent log OTPs, zero credential hits
in scanned diagnostic records, and local/production proxy IP checks passed.
Central monitoring and Telescope HTTP, Horizon lifecycle, scheduler boot,
queue processing and optimize:clear passed. Route diff removes only 28 package
routes; schedule diff removes only four package entries. Diff artifacts are
`storage/verify-b-routes.diff` and `storage/verify-b-schedule.diff` (local only).
Owned disposable volumes were removed after verification. Production/UAT,
Redis eviction, real SMSPoh and FCM delivery remain unverified.
