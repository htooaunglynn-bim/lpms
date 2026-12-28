# Owner-run UAT deployment

**Hold for acceptance.** This is a procedure for a later authorized deployment. No commands here were executed against UAT. Keep D-18 in force. Do not promote to production. Use only the UAT control plane and a protected terminal. No dashboard release is required.

## 1. Identify the release

The discovery commit is d78ff08eb9423bbfb463050aa4270f776e0bab7b. The later 1219796 branch commit predates the CI timezone correction. Require the corrected build and passing CI evidence. The owner must select a reviewed immutable artifact, record the final commit or signed archive digest, match source checksums to the evidence, verify dependency lock and migrations, and confirm the included resources/tier-policies/uat JSON files. Do not deploy the baseline SHA as if it included the feature. At the approved release checkout run

```sh
git rev-parse HEAD
git status --short
git diff --check
shasum -a 256 resources/tier-policies/uat/pinlon.json resources/tier-policies/uat/aryu.json
docker compose -f docker-compose.uat.yml ps
docker inspect --format '{{.Name}} {{.Image}}' lpms_uat_app lpms_uat_horizon lpms_uat_scheduler
docker exec lpms_uat_app php artisan env
docker exec lpms_uat_app php artisan tenants:list
docker exec lpms_uat_app php artisan migrate:status
docker exec lpms_uat_app php artisan horizon:status
docker exec lpms_uat_app php artisan schedule:list
```

Use these container names only if they match the existing [UAT Compose definition](../../docker-compose.uat.yml). Confirm the existing Compose project label and deployment manager. Never create a second project. Resolve the tenant IDs, exact registered domains, tenant databases, lifecycle, timezones, setup template and tier settings from the authorized Central inventory and operator records. Require two distinct active, provisioned tenants. Verify Pinlon service identities, qualifying minimums and active thresholds. Verify Aryu rolling setup, counter policy, credit expiry and refund authorization. Do not guess IDs from the filenames. Stop for a duplicate, unexpected environment, missing domain or policy mismatch.

### Clock compatibility gate

Confirm the app, workers and scheduler use the same application timezone as the existing ledger. A tenant display timezone controls presentation. Compare a historical credit and its UTC cycle deadline on a restored copy. Do not change historical timestamps, switch timezones or reactivate a policy to repair dates. If a pre-fix build activated policies outside UTC, inspect existing cycle evidence separately. This correction does not rewrite existing cycles retroactively.

### Horizon profile gate

The UAT Compose service starts php /var/www/html/artisan horizon without a profile flag. The release supports uat explicitly. The master was tested with --environment=uat and APP_ENV=testing on a private socket. That proves the profile works in this artifact. It does not identify the environment or active image of a remote container. In an authorized UAT window, verify the actual application labels and supervisor list before changing policy, and repeat after restarting the release.

```sh
docker exec lpms_uat_app php artisan env
docker exec lpms_uat_scheduler php artisan env
docker exec lpms_uat_horizon php artisan env
docker exec lpms_uat_horizon php artisan horizon:status
docker exec lpms_uat_horizon php artisan horizon:supervisors
```

Match all services to the intended UAT inventory and reviewed release. Check which Horizon environment is actually selected, including any runtime overrides. The uat profile uses supervisor-1, Redis, up to three processes, queues otp, default and notifications, one try and a 60-second worker timeout. Verify effective retry_after exceeds timeout (repository default 90 seconds). If the environment is production on a UAT host, the production profile has a different process limit. Reconcile it against the approved deployment record before proceeding. Never infer the target from an environment label alone. Stop if the label has no approved profile, if the supervisor is absent, if default or notifications lacks an active consumer, or if the scheduler and worker run different builds. A running master alone is insufficient. On the previous build, missing workers require diagnosis before cutover and prohibit activation until corrected and rechecked.

## 2. Prepare recovery and coordinate writers

- Record central and both tenant backup identifiers, UTC cutoff, immutable storage, checksums and a successful restore test to an isolated instance. Preserve the prior image digests and configuration. Compare representative customer, tier, service, original bill, point lots and wallet UUIDs, expiry dates, balances, pending reviews and history counts. Keep sensitive data outside tickets.
- Review pending central and tenant migrations, disk space, metadata-lock risk and MySQL compatibility on restored copies. The supplied UAT definition uses MySQL 8.0. Local Sail used 8.4. Do not run pending unrelated migrations without review.
- Freeze traffic that can post points, mutate tiers or change tenant eligibility during cutover. Confirm no live re-tier, expiry, queue recovery or overlapping deployment. Record queue depth, failed job metadata and active workers. Isolate paid providers for acceptance. Administrator notification remains off unless deliberately selected by an authorized API user.
- For the documented Compose environment, stop only the scheduler and drain Horizon through its normal lifecycle. Verify no active worker is still applying an effect. Keep the database, cache and storage online.

```sh
docker stop lpms_uat_scheduler
docker exec lpms_uat_app php artisan horizon:pause
docker exec lpms_uat_app php artisan horizon:status
```

## 3. Deploy and migrate

Use the existing UAT release manager to build or select the reviewed backend artifact and replace app, Horizon and scheduler with the same revision. Keep periodic work and writers held until the checks below succeed. If the manager starts either process automatically, coordinate the hold there. Verify image digests against the build records. The app container may automatically run **central** migrations on startup. It does not apply the tenant migration. Never run migration resets, seeds or destructive rollback.

From the operator terminal enter the independently verified values. TARGET must be the actual framework environment value returned by artisan env, including for a UAT stack using a different label. Use the UAT inventory and host identity as independent safeguards.

```sh
read -r -p 'Verified UAT environment label: ' TARGET
read -r -p 'Verified Pinlon tenant ID: ' PINLON_ID
read -r -p 'Registered Pinlon domain: ' PINLON_DOMAIN
read -r -p 'Verified Aryu tenant ID: ' ARYU_ID
read -r -p 'Registered Aryu domain: ' ARYU_DOMAIN
test -n "$TARGET" && test -n "$PINLON_ID" && test -n "$ARYU_ID" && test "$PINLON_ID" != "$ARYU_ID" || exit 1
test -n "$PINLON_DOMAIN" && test -n "$ARYU_DOMAIN" && test "$PINLON_DOMAIN" != "$ARYU_DOMAIN" || exit 1
docker exec lpms_uat_app php artisan help tiers:policy
docker exec lpms_uat_app php artisan migrate --force
docker exec lpms_uat_app php artisan tenants:migrate --tenants="$PINLON_ID" --force
docker exec lpms_uat_app php artisan tenants:migrate --tenants="$ARYU_ID" --force
docker exec lpms_uat_app sha256sum /var/www/html/resources/tier-policies/uat/pinlon.json /var/www/html/resources/tier-policies/uat/aryu.json
```

Stop after any nonzero exit, mismatched checksum or unexpected migration. Verify the new migration row, all four tables, timing indexes, active flag of both customer events, locale templates, preferences and the re-tier index. For first activation expect only version 0, no cycles or decisions, no changed UUIDs, balances, expiries or assignments. For an existing installation record the current versions and deadlines. Never reinitialize existing cycles during a redeployment.

## 4. Review each proposal

Each policy call prompts for an existing, authorized Central session token with echo disabled. Never paste a token in arguments, environment, logs or a ticket. Do not share fingerprints publicly. Use Bash in the same approved terminal.

```sh
pinlon_policy() {
  docker exec -it lpms_uat_app php artisan tiers:policy "$@" --target-env="$TARGET" --tenant="$PINLON_ID" --domain="$PINLON_DOMAIN"
}
aryu_policy() {
  docker exec -it lpms_uat_app php artisan tiers:policy "$@" --target-env="$TARGET" --tenant="$ARYU_ID" --domain="$ARYU_DOMAIN"
}
PINLON_FILE=/var/www/html/resources/tier-policies/uat/pinlon.json
ARYU_FILE=/var/www/html/resources/tier-policies/uat/aryu.json
pinlon_policy status
aryu_policy status
pinlon_policy validate --file="$PINLON_FILE"
aryu_policy validate --file="$ARYU_FILE"
pinlon_policy preview --file="$PINLON_FILE"
aryu_policy preview --file="$ARYU_FILE"
```

Compare each normalized policy, version, evaluated, qualified, below, skipped, distribution, transitions, missing_evidence, no_lower_target and protected values with the approved review. Qualified plus below equals evaluated. Pinlon has a proposed date 365 days after the preview, with initial protection for eligible members. Aryu has no scheduled date and no planned historical mutation. A projection is conditional. Stop on any unexplained count, missing target, evidence discrepancy or ongoing manual operation. Preserve the reviewed fingerprints and timestamps with restricted access. They expire after 15 minutes. Run a fresh preview after any drift.

## 5. Activate explicitly, one tenant at a time

Skip activation entirely when the reviewed settings are already effective. Verify status.paused is false before an activation. Use the reviewed operator reason and a correct tenant-specific fingerprint. A stale response requires review again. A timeout requires reading current version and audit first.

```sh
read -r -p 'Reviewed Pinlon fingerprint: ' PINLON_REVIEW
pinlon_policy activate --file="$PINLON_FILE" --fingerprint="$PINLON_REVIEW" --reason="Activate approved UAT annual membership retention policy"
pinlon_policy status
pinlon_policy due
```

Check the committed version, actual UTC activation instant, 365-day period, highest_eligible, 30-day warning and completed notices. Verify no historical moves and deadline = activation + 365 days on existing eligible customers. A fresh installation should have zero due customers. Compare retained membership, wallet and point evidence before continuing.

```sh
read -r -p 'Reviewed Aryu fingerprint: ' ARYU_REVIEW
aryu_policy activate --file="$ARYU_FILE" --fingerprint="$ARYU_REVIEW" --reason="Activate approved UAT immediate rolling qualification policy"
aryu_policy status
aryu_policy due
```

Check immediate, highest_eligible, period and warning_days null, warning disabled and completed notice enabled. Verify unchanged historical tiers, no ordinary scheduled deadlines and no new financial postings. No historical re-tier command belongs in deployment.

## 6. Resume and verify

Bring up the matching release of Horizon and the scheduler through the existing manager. With the verified container names and already replaced containers, use

```sh
docker restart lpms_uat_horizon
docker exec lpms_uat_app php artisan horizon:continue
docker start lpms_uat_scheduler
docker exec lpms_uat_app php artisan horizon:status
docker exec lpms_uat_app php artisan schedule:list
docker exec lpms_uat_horizon php artisan horizon:supervisors
docker exec lpms_uat_app php artisan queue:failed
pinlon_policy status
aryu_policy status
```

Confirm one scheduler, hourly tiers:review, existing points:expire and wallet:expire, default and notification workers, no unexpected queue growth, no processing failures, no unapproved provider traffic. Resume traffic gradually. Verify TenantTaskRecorder and the [Central read endpoints](api-contract.md) for each tenant with an authorized client. GET status, versions, impact and runs must return 200 for an authorized viewer. Verify rejection of unauthenticated reads, invalid policy and missing reason in a controlled test environment. Ensure existing Staff balance, Customer tier progress and LPMS scan contracts still work using separately approved synthetic fixtures.

After the first scheduled cycle inspect each run using its actual UUID from the runs endpoint.

```sh
pinlon_policy run --run="$PINLON_RUN_UUID"
aryu_policy run --run="$ARYU_RUN_UUID"
```

For Pinlon verify ordinary earning, spending and expiry do not move deadlines, an actual promotion restarts protection, qualification suppresses a stale warning and the deadline permits only one decision. Use disposable time-controlled tests for future boundaries. Never advance a shared clock. For Aryu verify redemption with sufficient rolling qualification retains membership and a qualifying cancelled earn can trigger a drop. Pending and rejected refunds must leave points and tier intact. Check exact splits, independent approval, counter confirmation and original UUIDs. Verify no advance warning and at most one completion intent per effect. Separate processing from provider delivery. Record operator acceptance and limitations or use the [recovery procedure](rollback-and-recovery-plan.md).
