# Verification record · 21 December 2026

## CI timezone correction · 21 December 2026

The clean starting revision for this follow-up was 1219796a425ad3d822138ad03e312d60b5336395 on codex/td-be-tier-downgrade. The user reported 3 failures, 19 skips and 2,059 passes in hosted CI. GitLab copies the repository template, which sets APP_TIMEZONE=Asia/Yangon. The previous private runner inherited no environment and used UTC. The new TD_APP_TIMEZONE input explicitly selects UTC or Asia/Yangon inside the private process without importing other environment values.

The pre-fix Yangon reproduction failed the same three tests among 38 with 330 assertions. A raw local activity timestamp appeared 6h29m ahead of a UTC redemption posted a minute later. Rolling lookups also compared local credit times with UTC query bounds. The correction normalizes historical evidence and converts cutoff instants to application time before SQL comparison. The migration test now compares the same instant in UTC and still verifies unchanged historical attributes.

After the fix the original failures cleared in both timezones. The first extended runs each failed one new assertion among 39 tests because the new fixture expected a notification without enabling it. Enabling the completion flag fixed the setup. No assertion from the reported failures was changed.

```sh
TD_DEPENDENCY_ROOT=/tmp/td-be.s2RwmRAy TD_APP_TIMEZONE=UTC bash scripts/td/verify.sh focused
TD_DEPENDENCY_ROOT=/tmp/td-be.s2RwmRAy TD_APP_TIMEZONE=Asia/Yangon bash scripts/td/verify.sh pest
TD_DEPENDENCY_ROOT=/tmp/td-be.s2RwmRAy TD_APP_TIMEZONE=Asia/Yangon bash scripts/td/verify.sh http
```

| Final local check | Result |
|---|---|
| UTC focused | 39 passed, 358 assertions, 66.68 seconds |
| Yangon full | 2,082 tests, 2,067 passed, 0 failed, 12,894 assertions, 851.60 seconds. Five disabled point-payment and ten disabled POS list/detail cases skipped. 68 PHPUnit metadata deprecations |
| Yangon HTTP | 122 passed. Independent posting locks, manual overlap, partial recovery, pause and private Horizon master with uat profile passed |
| Integrity | Changed source, test and launcher hashes matched all three runs. PHP syntax, Bash syntax, Pint and whitespace passed. PHPStan exited 1 with the same 201 diagnostics as the prior application check |
| Isolation | Private sockets closed and disposable SQL namespaces removed. Shared Redis flush count unchanged at one. No live CI, tenant mutation or deployment was initiated |

The temporary dependency root is local to this verification environment. Hosted CI and the isolated runner have different service availability. The four additional hosted skips were not identified in the supplied output. The records below describe earlier revisions and are retained for traceability.

## Earlier independent review fixes · 21 December 2026

These results describe the pre-timezone working tree based on d78ff08eb9423bbfb463050aa4270f776e0bab7b. The isolated launcher used the previously verified exact-lock dependency copy inside laravel.test. Commands below used private Redis with both flush commands disabled, disposable SQL namespaces and fake providers.

```sh
TD_DEPENDENCY_ROOT=/tmp/td-be.s2RwmRAy bash scripts/td/verify.sh focused
TD_DEPENDENCY_ROOT=/tmp/td-be.s2RwmRAy bash scripts/td/verify.sh http
TD_DEPENDENCY_ROOT=/tmp/td-be.s2RwmRAy bash scripts/td/verify.sh pest
./vendor/bin/sail pint --dirty --test
bash -n scripts/td/verify.sh
sh -n scripts/td/run.sh
git diff HEAD --check
```

| Record | Result |
|---|---|
| red.log | 37 tests, 305 assertions, 3 expected failures before correction. Rolling redemption promoted the member, partial failure returned normally, uat supervisor configuration was absent |
| green.log | 38 tests, 344 assertions, one failed wallet fixture. The in-memory member still carried its old tier after the earning service changed the database. Refresh and assert the higher assignment, then assert the deliberately lower starting tier before settlement |
| green2.log | 38 passed, 347 assertions, 56.19s. Includes all four modes, points-only settlement, failed Central task, isolated retry and profile timeout checks |
| horizon1.log | 122 HTTP checks passed. Manual overlap, pause, real earning and redemption conflicts, notification deduplication and crash recovery passed. Preview plus activation for 251 additional members took 0.132s. Two workers reconciled 251 unique effects after interruption at 100 commits in 2.89s. An isolated Horizon master then passed the profile and default queue smoke test |
| blockers-full.log | PHP 8.4.27, PHPUnit 11.5.50. Exit 0. 2,081 discovered, 2,066 passed, 12,883 assertions, 0 failed, 15 skipped (five disabled point-payment and ten disabled POS scan list/detail cases), 68 PHPUnit metadata deprecations. Duration 820.45s. Compose emitted unset WWWUSER and WWWGROUP warnings |
| stan-blockers.log | Repository PHPStan level 5 and the 512 MB invocation below. Exit 1. Same 201 findings as stanbase2.log with no additions or removals after normalization. No PHPStan baseline or suppression changes |
| Integrity and cleanup | All 33 PHP files passed Pint and php -l. Both shell launchers passed syntax checks. SHA-256 digests for all 35 changed PHP and shell files matched both final isolated copies. SQL namespaces removed, private sockets gone. Shared Redis reported the same single historical FLUSHDB and no FLUSHALL entry |

The [worker drill](../../scripts/td/drill.php) stops the original HTTP workers before using the private Horizon master. It starts php artisan horizon --environment=uat under APP_ENV=testing, checks horizon:supervisors for supervisor-1 and all three queues and requires a new review to reach completed on default. The master receives SIGTERM at the end. The available Docker context had no live UAT Horizon container. [Preflight](uat-deployment-runbook.md#horizon-profile-gate) distinguishes the release profile from the deployed runtime.

## Earlier follow-up verification · isolated Redis

[Incident assessment and launcher](redis-isolation-review.md) supersede the original HTTP procedure. The historical failure below remains part of the record. The new launcher works only against the local stack, uses a private process and socket, requires the negative and positive Redis checks, and refuses a changed crash fixture. All acceptance assertions in the original HTTP scenario remain in force. The loss simulation switches only the recovery observer to an empty database. It never runs the original flush.

Commands from the repository root, using an existing exact-lock dependency copy inside the Sail container.

```sh
TD_DEPENDENCY_ROOT=/tmp/td-be.s2RwmRAy bash scripts/td/verify.sh http
TD_DEPENDENCY_ROOT=/tmp/td-be.s2RwmRAy bash scripts/td/verify.sh pest
```

### Full regression and static checks before independent review fixes

- socket-pest.log supersedes the earlier full-run counts. Exit 0, PHP 8.4.27, PHPUnit 11.5.50, 2,077 discovered, 2,062 passed, zero failures, 12,835 assertions, 805.17 seconds. All 15 skips were existing disabled mobile routes (five point payment and ten POS scan list/detail tests). There were 68 PHPUnit metadata deprecations. Compose reported unset WWWUSER and WWWGROUP. Both private runs checked the socket and SQL namespace cleanup. No passwords or real provider credentials are included here.
- Confirmed by SHA-256 that all 28 changed application and test PHP files matched the full Pest, HTTP and static analysis snapshots. The later pause and live posting drills and their marker were added to the HTTP-only branch after Pest started. The final HTTP copy matched all five files under scripts/td as well. Application and test files were unchanged between these runs.
- The app provider compatibility option and its regression test are included. Syntax verification used php -l, bash -n scripts/td/verify.sh and sh -n scripts/td/run.sh. Formatting of the new worker drill required one Pint cleanup. The final ./vendor/bin/sail pint --dirty --test passed all 31 PHP files.
- The level-5 PHPStan command below ran on this exact application snapshot with isolated storage, an unavailable local Redis socket, array cache and provider-disabled test settings. stanpost.log and the original stanbase2.log each contained 201 findings. The normalized multiset comparison found zero additions and zero removals. Exit 1 is a pre-existing project issue, not a passing static analysis run.
- Follow-up Redis INFO confirmed one successful shared FLUSHDB throughout, the same duration, no FLUSHALL entry, DB 0 still at 135 keys and no remaining private Redis sockets. No live UAT records, real delivery or actual deployment were used as evidence.

### HTTP and worker results

| Local log | Outcome |
|---|---|
| isolate-1.log | 122 HTTP checks passed on the private socket. Negative shared-host probe rejected. Queue canary survived simulated cache loss. No additional shared flush |
| isolate-2.log | 122 passed. Added drill **failed** at overlap. The installed Horizon worker terminated before taking the lock because the Laravel worker expected the missing stop-when-empty-for option. The standalone framework exception handler allowed a zero shell exit. Rejected this result and added explicit exception exits and positive output checks |
| isolate-3.log | Console-only compatibility fix allowed worker execution and recovery. Editing the outer launcher while this invocation was running produced an unbound mode warning. Excluded from acceptance |
| isolate-4.log | Startup failed closed before HTTP because the readiness loop had been inadvertently edited during a cleanup message change. Corrected the condition and repeated |
| isolate-5.log | 122 checks, in-app notifications, manual overlap and interruption drill passed. SQL and private socket cleanup confirmed |
| isolate-6.log | Extended run passed, including pause and independent earning and redemption transactions. Corrected a literal newline in the final output |
| isolate-7.log | Exit 0. **122 HTTP checks passed**, no failed cases. Additional assertions below are separate from that count. Verified cleanup and matching SHA-256 digests for the 28 changed backend/test PHP files and all five verification files |

The final exercise used the repository's HTTP fixture with synthetic providers and real MySQL and Horizon workers. It verified all of the following.

- A dry-run reconciliation preserved the synthetic 600 balance. Applying the corrective debit produced a base-tier assignment with no activity timestamp. Two dispatch passes resulted in one completion in the in-app channel. A separate scheduled member produced one in-app warning.
- A real manual plan and a queued review blocked concurrently on one customer. The harness required two matching MySQL statements in that tenant before releasing the lock. One manual history resulted.
- Preview plus activation with 251 additional synthetic members took 0.106 seconds. After 100 durable commits, a SIGKILL interrupted horizon:work while customer 101 was locked. The 100 effects survived. The fixture aged only the interrupted run timestamp to check recovery eligibility. Two fresh scheduler processes and two replacement Horizon workers reconciled the population in 2.124 seconds, with 251 distinct histories and decisions and no remaining due member in this population.
- A fresh process with LPMS_TIER_REVIEWS_PAUSED=true consumed no due work. After resumption two separate workers waited on real postings. Earning 600 and redeeming 150 moved the clock and left 450 points and the same tier. Neither stale review moved the member.
- The test used an isolated Redis queue named td-review and actual Horizon worker processes. The scheduler callback was invoked directly in independent processes. The test did not wait for a wall-clock cron occurrence or start a deployed Horizon supervisor. Measurements apply only to this local synthetic population.

## Original safety exception · HTTP isolation failed

I ran the existing HTTP crash scenario with a disposable SQL namespace and a Redis key prefix. At scripts/phase16/retier-crash.php:188 it called FLUSHDB on the shared local Sail Redis cache connection (DB 1). One successful flush was observed in Redis command statistics. A key prefix cannot bound that operation. Unrelated cache keys, locks or sessions stored there may have been lost. Prior contents and impact are unknown. The default queue uses DB 0. No recovery or repeat flush was attempted. The HTTP functional assertions passed, but this run **failed isolation**. Retain this incident as an exception. The original cache contents remain unknown. Review local cache consumers, in-flight locks and task receipts before relying on prior local state. Avoid blind job replays. Require a genuinely disposable Redis boundary before repeating any cache-loss exercise. No change to the Phase 16 or Phase 17 scripts.

## Execution boundary

- Existing Sail project, MySQL and Redis, PHP 8.4.27, PHPUnit 11.5.50. Checked Docker and started the existing mysql, redis and laravel.test services. No new stack. The default checkout lacked Cknow Money. Used a pre-existing dependency copy checked with scripts/phase16/verify-lock.php (220 packages) in temporary container worktrees. No installs or lock changes.
- Host scratch directory `/private/tmp/td-be.s2RwmRAy`. The temporary isolated and retest launchers are adaptations of scripts/pest-isolated.sh for the temporary working directories /tmp/td-be.s2RwmRAy and /tmp/td-check.s2RwmRAy. They supply test-only app settings, tenant User authentication model, test host, random app key, log SMS, disabled FCM, array mail/cache, synchronous queue and isolated storage. Queue tests explicitly simulate failures and invoke workers. The HTTP fixture uses its own loopback servers and worker. No real delivery test.
- Disposable, randomized test databases and storage use runner exit cleanup. Evidence and temporary source copies remain for inspection. No shared SQL reset, reseed or UAT command. The existing Sail services were left running. Do not reuse the temporary HTTP launcher against shared infrastructure.

## Execution history

Counts overlap. A rerun supersedes its earlier result only within the repeated scope.

| Check | Result |
|---|---|
| Isolated OpenAPI baseline | 12 passed, 2,525 assertions |
| First policy smoke | 4 passed, 19 assertions |
| Checkout dependencies, combined wallet, re-tier and OpenAPI | 37 passed, 20 failed, 2,746 assertions. Money class unavailable |
| Temporary harness bring-up | First connection lacked test credentials. After connection repair, 22 errors among 57 tests with 2,717 assertions due to authentication model mismatch. Matched the existing harness model and supplied a synthetic empty testing environment file for missing-file warnings |
| Service-minimum fixture | One failure among 33 tests, 347 assertions. The service fixture lacked active status. Corrected it and reran the policy tests, 13 passed with 83 assertions |
| Early expiry fixture | Guarded expiry field did not persist, failure at 14 tests and 85 assertions. Explicit fixture assignment and assertion, then 31 passed with 2,687 assertions including grouping |
| Combined policy, wallet, bill cancellation, points, re-tier and OpenAPI | 156 passed, 3,315 assertions in 266.81s (latest.log) |
| Lock, interruption and recovery subset | 9 passed, 64 assertions in 39.24s (crash.log) |
| Fresh and incremental migration | 1 passed, 17 assertions in 21.07s (migration.log) |
| Initial full run | 2,040 passed, 1 failed, 15 skipped, 12,492 assertions, 68 PHPUnit deprecations in 1,328.22s. CentralTenantWriteCoverageTest correctly rejected unguarded POST reads. Converted validation and preview to GET and retained the write guard and test |
| Central write coverage and grouping rerun | 15 passed, 2,769 assertions in 33.07s (coverage.log) |
| Dispatch failure and repeated cycles | 2 passed, 14 assertions in 15.16s (queue.log) |
| Local HTTP integration | 122 functional passes via the temporary http launcher, scripts/phase16/http-router.php and phase16/http-smoke.php central.phase16.test. Isolation failed as detailed above. No live external provider |
| PHPStan bring-up | Initial cache path and memory failures. With private storage and 512 MB, 217 diagnostics, then 202. The unchanged base had 201. The remaining feature finding concerned repeated checks of mutable tenant status |

## Earlier local results before the Horizon change

| Check | Result |
|---|---|
| Intermediate full isolated rerun, final.log | Exit 0. 2,072 tests, 2,057 passed, 0 failed, 15 skipped, 12,731 assertions in 2,287.45s. PHPUnit reported 68 doc-comment metadata deprecations. Five disabled customer point-payment cases and ten disabled customer POS scan list and detail cases skipped |
| Additional active-policy cases, added.log | Cancellation passed across all four modes. Refund assertion failed once in 2 tests with 32 assertions. A prior redemption had correctly recorded retention. Asserted the exact retained receipt, unchanged ledger count and zero downgrade events across pending and rejected requests |
| Latest focused suite, poststan.log | 46 passed, 2,994 assertions in 214.42s. Includes cancellation, pending and rejected refund, protected deduction and expiry, OpenAPI grouping, Central write coverage and incremental migration. No skips or failures |
| Static comparison, stanlatest.log vs stanbase2.log | Both exit 1 with 201 application diagnostics. No additions or removals after normalization. Declared the tenant-status query impure to preserve the second suspension check. Repository PHPStan remains red |
| Local file checks | Pint passed all 27 changed PHP files. All 27 passed php -l. Git whitespace check passed. Checked both JSON modes, 25 feature documents, local links and 12 Mermaid blocks. Compose emitted unset WWWUSER and WWWGROUP warnings |
| CLI rehearsal, cli.log | One test passed with 60 assertions in 12.81s. Validated both approved JSON files against a synthetic tenant, matched the fingerprint, rejected invalid input, activated twice per file, inspected due work, executed and checked run and recovery status. Confirmed audit identity, trimmed reason and no historical moves |
| Pre-Horizon complete isolated suite, accepted-snapshot.log | Exit 0. 2,076 tests, 2,061 passed, zero failures, 15 disabled mobile route skips, 12,833 assertions, 68 PHPUnit deprecations in 827.00s. This supersedes the earlier PHP test snapshots |

After the 2,072-test run, Policies.php and Reviews.php received static analysis corrections and TierDowngradeTest.php gained four scenarios. All 27 changed PHP files matched the 2,076-test full snapshot byte for byte by SHA-256 before and after the run. Pint passed again. The first unsafe HTTP run predates these changes. See the newer isolated runs above.

## Earlier commands and scope

From the repository root, the primary verification commands were as follows. The scratch runners are local evidence, not release tooling.

```sh
./vendor/bin/sail pint --dirty --test
git diff HEAD --check
git diff HEAD --name-only | grep '\.php$' | xargs -n1 php -l
d=/private/tmp/td-be.s2RwmRAy
bash "$d/resnapshot"
bash "$d/retest" --display-skipped --display-phpunit-deprecations --log-junit=/tmp/td-check.s2RwmRAy/td-result.xml --compact
bash "$d/isolated" tests/Feature/Api/V1/aryu/TierDowngradeTest.php tests/Feature/Routes/CentralTenantWriteCoverageTest.php tests/Feature/OpenApi/ApiDocsGroupingTest.php tests/Feature/TierPolicyMigrationTest.php --compact
bash "$d/isolated" tests/Feature/Api/V1/aryu/TierDowngradeTest.php --filter=cli_manifest --compact
bash "$d/isolated" --display-skipped --display-phpunit-deprecations --log-junit=/tmp/td-be.s2RwmRAy/td-final.xml --compact
php ./vendor/bin/phpstan analyse --memory-limit=512M --no-progress --error-format=raw
```

The PHPStan command ran inside the Sail container in each isolated source directory with the repository level-5 configuration. Compare diagnostics by file and message with multiplicity, excluding temporary roots and line numbers. For a provisioned checkout the canonical full command remains `COMPOSE_FILE=../compose.yaml:../compose.local.yaml ./scripts/pest-isolated.sh --compact`.

## Evidence boundaries

- [Migration test](../../tests/Feature/TierPolicyMigrationTest.php) compares incremental and fresh schemas and repeats the migration with synthetic historical records. [Policy tests](../../tests/Feature/Api/V1/aryu/TierDowngradeTest.php) project one underqualified existing member, preserve the tier and activate twice without moving the deadline. At day 365 duplicate review produces one history row. No actual UAT distribution was measured.
- The balance fixture earns 110 then 10 across two qualifying services. A 50-point redemption leaves 70 available and 120 lifetime. The protected tier survives until review. Rolling qualification survives spending all 100 earned points, then changes at age-out. Wallet settlement and completed reversal preserve the original member and payment identities and earning expiry.
- Independent MySQL connections contend for locks and exercise stale review checks. A separate child exits before or after commit. Tests inspect membership, history and receipts across recovery. The later independent process and Horizon tests above supplement these initial checks. No exactly-once external provider claim is made.
