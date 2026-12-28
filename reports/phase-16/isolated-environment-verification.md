# Phase 16 — Isolated environment verification

Assessment date: 2026-12-20 (Asia/Yangon). Owner approval covered the Stage 0 disposable local baseline environment. No shared database rows or Redis keys were accessed.

## Repository and shared stack facts

- `compose.yaml` is present; the documented `compose.local.yaml` is missing. The Compose base alone names persistent volumes `sail-mysql` and `sail-redis` and defaults to shared DB credentials sourced from the local Compose environment. Therefore the existing project was not used for testing.
- Existing project label `bim-lpms` has healthy MySQL 8.4.13 and Redis 8.12.2 containers. The Laravel app container is absent/stopped. Existing MySQL port is loopback-only 3307. No existing service was started, stopped or rebuilt.
- The test harness `scripts/pest-isolated.sh` generates a cryptographically random 16-hex run id, central DB `test_<id>_central`, tenant DB prefix `test_<id>_`, sets `APP_ENV=testing`, clears DB URL/socket overrides, and cleans up only matching prefix schemas on exit. `tests/bootstrap.php` rejects any central DB name that does not match this pattern. Tenant tests provision synthetic test tenants and use the configured test prefix.
- The harness itself uses the MySQL service account for database creation/drop; it is safe only when that MySQL server is disposable or its grants are constrained. This was addressed by a fresh isolated DB server below.

## Isolated project evidence

The temporary override lives only in `/private/tmp/lpms-phase16.qRKu2a/`. Project `lpms-phase16-stage0` has separate volumes `lpms-phase16-stage0_phase16-mysql` and `lpms-phase16-stage0_phase16-redis`, a project-specific internal bridge network, and no published host ports. Only its Laravel sleep container, MySQL and Redis are attached. The Laravel container uses the existing local PHP 8.4 image and mounts the source read-only. Generated credentials are private to this temporary local Compose env file; none came from project `.env` or `credentials.txt`.

Inside its MySQL service, the disposable app account had grants limited to the bootstrap DB plus `testing%` and `test\_%` database patterns. The isolated server's `SHOW DATABASES` contained only its bootstrap DB, `testing`, and MySQL system schemas. The shared `bim-lpms-mysql-1` server/volume is on another Compose network and is not attached to the isolated project. Redis is similarly isolated by container, network and volume. The app environment has test-only local mail/cache/session/queue/filesystem settings. The Compose network has `internal: true`, preventing outbound provider calls; no test provider credentials were loaded into the container's environment.

## Safe baseline use and cleanup

Run the suite through the unchanged repository runner with the temporary environment:

```sh
COMPOSE_ENV_FILES=/private/tmp/lpms-phase16.qRKu2a/compose.env \
COMPOSE_PROJECT_NAME=lpms-phase16-stage0 \
SAIL_FILES='compose.yaml:/private/tmp/lpms-phase16.qRKu2a/isolated.override.yaml' \
./scripts/pest-isolated.sh --compact --colors=never
```

The test script's `EXIT` trap drops only generated random-prefix databases from the disposable MySQL server and removes its in-container temporary storage. After Stage 0 checks, only the temporary project's three containers were stopped with `docker compose ... stop`; its disposable volumes were retained. No `down -v` or shared stack teardown was used. See actual command results in [backend baseline verification](backend-baseline-verification.md).

## Limitation

This safely proves isolation for this temporary project, not the missing documented shared `compose.local.yaml`. The temporary app image is PHP 8.4.27, not the absent Sail PHP 8.5 image. A future standard local setup needs an owner-reviewed `compose.local.yaml` or an equivalent documented isolated override before relying on shared Sail test commands.

## Reusable Phase 16 verification runner

From the backend checkout, use a complete vendor installation from the
reviewed `composer.lock` and the local PHP 8.4, MySQL 8.4 and Redis images
listed in [the standalone Compose manifest](../../scripts/phase16/compose.yaml).

```sh
./scripts/phase16-verify.sh --vendor /absolute/path/to/reviewed/vendor smoke
./scripts/phase16-verify.sh --vendor /absolute/path/to/reviewed/vendor focused
./scripts/phase16-verify.sh --vendor /absolute/path/to/reviewed/vendor full
```

Each invocation generates a distinct `lpms-phase16-verify-*` project, a fresh
database prefix and test credentials. It copies source and dependencies to a
disposable directory, validates installed package metadata against the lock,
checks Docker ownership and network isolation, and runs migrations using an
account whose grants are scoped to that run’s database prefix. MySQL, Redis and
HTTP have no published ports. The PHP listener binds to loopback inside its own
container. The smoke client connects only to that listener with synthetic host
names, explicit address resolution and redirects disabled. The runner does not
use the repository’s application environment or the default targets in the
older E2E scripts.

Smoke mode starts two Redis-backed workers and provisions synthetic tenants.
Sign-in uses a test OTP. The router binds a counting fake SMS transport, fake
FCM validation and a signed receipt adapter. Mail uses the array transport and
background push is disabled. The HTTP suite exercises the POS, bill cancellation
and wallet contracts with explicit synthetic hosts and fixtures. The older
external-target scripts were left intact. Focused and full modes write Pest
JUnit XML, console output and PHPUnit cache to the private results directory
printed at startup. Smoke mode retains HTTP JUnit, the console log and
independent worker logs. Cleanup removes the generated project, its disposable
volumes and environment files and retains the evidence directory.

### Independent HTTP and recovery evidence

The verified disposable run recorded original POS and wallet balances,
identity and token decisions, and the worker interruption boundaries.
Synthetic recovery verification used real MySQL transactions and Redis
queue reservations inside the disposable Compose project:

| Case | Injected boundary or request | Observed effect |
| --- | --- | --- |
| Last super administrator | Held the Central serialization row while two independently authenticated HTTP processes attempted demotion | One demotion committed, one was refused, and the affected bearer was revoked. |
| Concurrent administrator deletion | Released two independently authenticated administrators attempting to delete one another | One deletion committed. The deleted operator's pending request received 403 and its bearer received 401. One eligible super administrator remained. |
| Stale bearer | Revoked the bearer after the independently authenticated request reached the Central lock | HTTP 401; no account mutation. |
| Reward archive vs. issuance | Archived the reward while a customer request waited on its catalogue row | Archive committed, zero new redemption rows, stock preserved. |
| Staff assignment vs. location archive | Released two HTTP processes from the same Central location lock | Archive committed and the new staff assignment was refused. |
| Archived location | Attempted customer registration and POS earning at archived locations. Replayed and reversed an already posted POS bill | No new customer or posting used the archived location. The original posting was returned by UUID on replay and the bill reversal preserved the location reference. |
| Tier archive vs. reward targeting | Released both tenant writes from the tier lock | Archive committed, the new audience write was refused and existing tier history remained. |
| POS and bill cancellation | Used a tenant-scoped token and customer scan codes to earn and redeem, then cancelled both legs | Original balance restored, with four ledger entries and two reversal legs. |
| Aryu-policy wallet | Tested top-up, requester denial, independent approval, synthetic trusted cash confirmation and replay | Preserved the zero hold and original UUIDs. Exactly one monetary refund, balance 100,000 MMK and 39 points. |
| Legal file and acceptance | Republished an immutable source revision, downloaded its retained PDF and repeated customer acceptance | Bytes matched; a fresh publication was recorded with one acceptance linked to that exact version. |
| Concurrent legal publication | Released two publishers from the same document-type lock | Both succeeded, one document remained active and the earlier accepted revision survived. The initial run exposed a stale MySQL snapshot in revision allocation. A locking read corrected it. |
| Concurrent synthetic impersonation | Released two exchange requests from the same Central lock with synthetic HTTPS metadata | One exchange succeeded. The isolated token could not authenticate to the standard staff API. Session attribution and termination were verified. |
| Synthetic SMS | Held the Central lock while two independent HTTP requests competed against each configured quota | One transport invocation in each rate and budget race. |
| Synthetic Firebase | Submitted an unowned device token, then validated a registered synthetic token | The unowned device was denied and the owned device reached the fake provider once. |
| Signed synthetic callbacks | Replayed a verified receipt, sent a delayed failure, and sent the original receipt to the other tenant | Two distinct receipt rows, no cross-tenant effect and confirmed receipt preserved. |
| Provisioning | Submitted the same recovery key concurrently for a populated migrated tenant | One operation, final ready provisioning state and original tenant identities retained. |
| Provisioning with duplicate delivery and termination | Held the tenant migration metadata lock, delivered a duplicate to a second worker and terminated the original process before releasing the lock | One migration attempt. A restarted worker marked the step and operation unknown, preserved tenant identities and blocked a distinct recovery. |
| Synthetic maintenance interruption | Terminated an independent process after a fake handler recorded entry | One handler invocation. HTTP replay and recovery refused to repeat the unknown effect. The unapproved command and run-all were also denied. |
| Purge | Submitted independent approvals concurrently using a fake evidence provider | Two recorded approvers, approval quorum reached, purge execution still denied. |
| Fake purge step interruption | Terminated a disposable process after recording a fake effect | Without probe evidence the step stayed unresolved. The fake probe then verified one effect and allowed the next step. The archived tenant remained. |
| Re-tier submission | Held the tenant's Central row while two independent HTTP requests submitted the same plan and key | Both requests returned the same durable run with one initial Redis delivery. |
| Re-tier before tenant commit | Stopped the disposable worker waiting on the customer row | No tier change, history or tenant receipt. |
| Re-tier after tenant commit | Stopped the worker waiting on the Central run row | One tier change, history and receipt; Central status remained running until reconciliation. |
| Re-tier cache loss | Cleared only the disposable application cache after the queue-worker interruption | Explicit recovery updated Central progress without another tier change. Total points, the complete original bill row and two registered service UUIDs stayed identical. |

The expanded smoke run recorded **96 JUnit cases** with zero
failures in `lpms-phase16-verify.yoetokYr/results`. Each invocation also
retains earlier evidence separately. Focused Pest passed **257 tests and 4,052
assertions** in `lpms-phase16-verify.N6hnD1sh/results`. A later role,
provisioning and legal suite passed **29 tests and 206 assertions** in
`lpms-phase16-verify.qI6du82x/results`. The Central sensitive-permission
review suite passed **18 tests and 99 assertions** in
`lpms-phase16-verify.XdPLpZYh/results`.

### Schema inspection and retained skips

The reuse runner exports separate OpenAPI evidence against freshly migrated
Central and tenant schemas. The Central schema run can inspect the Central
models but warns for tenant-local tables. The tenant schema run eliminates
those tenant-table warnings. Its two retained schema warnings concern
`CentralAdmin` and `TenantLocation`, whose model discovery follows the
application's current tenant connection during that export. Their tables
are inspected in the Central-context export. Scramble also reports annotation,
resource-shape and validation-inference diagnostics. These are retained in
`openapi.log` and `openapi-tenant-schema.log`; the route grouping tests and
checked-in YAML validation are separate checks.

The accepted post-BL-11 suite's 21 skips were reviewed against the current
route definitions. Five customer point-payment tests, ten customer POS scan
list/detail tests and six customer report attachment download tests are marked
skipped by their fixtures because those specific mobile routes are disabled.
The active POS QR, earn, redeem and cancellation routes are exercised by the
disposable HTTP runner.

### Continuation verification — 2026-12-20

The continuation HTTP run in `lpms-phase16-verify.S3MxDvDB/results`
failed at the new pre-dispatch re-tier fixture because its customers lacked
required phones. The fixture now supplies synthetic phones. The focused
re-tier test also covers recovery across the 500-item boundary and a newer
membership assignment. Earlier failed and interrupted evidence is retained.

The full run in `lpms-phase16-verify.orB2CXFL/results` started before
these fixture corrections. It cannot establish final-source acceptance.
The corrected focused and HTTP runs must finish and a full regression must
run against the corrected source before Phase 16 acceptance.

### Continuation verification — current source, 2026-12-20

The corrected re-tier focused run passed 17 tests and 111 assertions.
The corrected HTTP run passed 99 cases. The later domain-focused run
`lpms-phase16-verify.eKX85Ll9` failed one of 44 tests on a stale
authorization model. Recovery now reloads the actor before checking grants.
The earlier failed focused runs remain in their original evidence directories.

The legal and OpenAPI focused run `lpms-phase16-verify.8hR4Ho5y` passed
21 tests / 2,632 assertions. Pint passed 1,087 files. Scramble exported
Central and tenant contexts with 160 and 228 warnings respectively. The
runner subsequently reported a shell read error because its script was edited
while running. Its test and export evidence remains valid for its snapshot.

The schema run `lpms-phase16-verify.kWz4Kgxl` compared fresh and
pre-Phase-16 upgraded tenant schemas, preserved the original synthetic
customer and bill UUIDs and values, and recovered a synthetic interruption
after committed DDL. The effective Central and tenant columns, indexes and
foreign keys are in [the schema evidence](effective-schema-final.json).
Historical versions without image checksum evidence remain unverified.

### Skip audit and fixture corrections

The five `PointPaymentTest` cases target the commented-out customer point-payment routes.
The ten `PosScanListTest` cases target the commented-out list and detail routes.
The active current/create/QR POS scan routes are separate. These 15 skips remain.

The six `ReportAttachmentDownloadTest` cases had a stale skip reason. The
customer attachment download route is registered in `routes/tenant/mobile.php`.
Its ownership, authentication, missing-file and URL checks now run. The isolated
focused run passed all six cases with eight assertions.

The QR service and controller tests now create a tenant-owned active location
instead of assuming Central location IDs. The focused QR and attachment run
passed 60 tests and 292 assertions. The prior full run with 17 errors and
12 failures used the obsolete location fixtures and remains historical.

Private identity replacement now isolates post-commit cleanup failures from
the committed new files. Partial-upload cleanup preserves the original error.
The isolated failure-injection run passed 2 tests and 16 assertions. Cleanup
failures emit a redacted warning and require private operator reconciliation.


## Final-source acceptance — 2026-12-20

The four isolated runs share the [source manifest](final-source.sha256).
The manifest covers the runner's copied application, configuration, migrations,
routes, tests, resources and Phase 16 PHP scripts. The shell runner and reports
are outside that manifest. The manifest SHA-256 is
`b715571d29ef0964a5021f5fb604634e5faf99dd36341fae1e6c075d921f06ef`.
The shell runner SHA-256 is
`d80707c18b605cf413a2d573de7664c21649cd87259acd6cbf9ac02cb48331e8`.

| Verification | Tests | Assertions | Failures | Errors | Skips | Duration |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| [Full Pest](evidence/full-pest.xml) | 2,038 | 12,427 | 0 | 0 | 15 | 1,043.800938 s |
| [Changed-domain Pest](evidence/focused-pest.xml) | 327 | 4,471 | 0 | 0 | 0 | 286.760538 s |
| [Disposable HTTP](evidence/http-smoke.xml) | 122 cases | Not counted | 0 | Not counted | 0 | Not recorded |

Pest reported 68 PHPUnit deprecations in the full run. The HTTP case count
includes the final database-effect assertion. The runner verified 220 exact-lock
packages. Pint passed 1,089 files. PHP syntax validation passed 1,034 files.
Composer validation and staged and unstaged Git diff checks passed.

Central and tenant OpenAPI exports completed with 160 and 228 warnings.
The YAML parsed successfully. The Central generated inventory and YAML matched
511 operations across 50 groups with no missing, extra or tag-mismatched
operations. The grouping regression passed. Warnings remain relevant to schema
quality and require review before release.

The [effective schema](effective-schema-final.json) was captured from fresh and
upgraded disposable tenant databases. The schemas matched, historical rows and
UUIDs were preserved, and a synthetic interruption after DDL recovered.

Independent HTTP and Redis worker checks covered role deletion/assignment and
restoration, tenant session revocation, Central stale bearer authority, location
and reward races, publication/acceptance serialization, reward restoration versus tier archive, QR settlement versus location archive, fake provider receipts, provisioning
worker interruption, fake maintenance and purge drills, and re-tier interruption
before and after tenant commit. Re-tier recovery preserved original points, bills
and service UUIDs and skipped a newer membership assignment. The focused suite
also covered policy fingerprints, revoked actors, partial seed uncertainty and
private storage failure. Partial seed interruption was simulated in a feature
test. Its unresolved step stayed unknown and the tenant did not become ready.

The earlier full run with 17 errors and 12 failures used obsolete QR location
fixtures. The corrected fixture uses the actual tenant-owned location. An
additional focused run exposed a hard-coded controller location and was corrected.
Superseded disposable runs stopped after source corrections retained their logs
in the original temporary evidence directories. Earlier successful runs and
interrupted runs do not replace the final-source results above.
