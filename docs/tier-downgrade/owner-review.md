# Backend tier downgrade · owner acceptance record

**Hold for CI confirmation.** The reported pipeline failure supersedes the earlier conditional recommendation. Require green CI on the corrected revision, owner approval and the [live preflight](uat-deployment-runbook.md#horizon-profile-gate) before UAT activation. D-18 remains in force.

## Independent review closure · 21 December 2026

| Finding | Resolution and evidence |
|---|---|
| TD-BE-04/06 · Aryu redemption could promote | [Engine](../../app/Services/Tiers/Downgrade/Engine.php) evaluates an immediate loss first, then stops a redemption or redemption-only wallet settlement from promoting on unchanged rolling earnings. All four modes preserve the lower assignment. Activity and balance still update. A new earning still promotes. The separate wallet regression covers payment entirely in points. |
| TD-BE-07 · partial review reported success | [Reviews](../../app/Services/Tiers/Downgrade/Reviews.php) preserves the failed run and independent successful commits. [ReviewTiers](../../app/Jobs/Central/ReviewTiers.php) now propagates a sanitized [TierReviewFailed](../../app/Exceptions/TierReviewFailed.php) inside TenantTaskRecorder. The test observed a failed Central task, one committed history, and one successful outstanding member on retry. The CLI keeps its durable result and exit status. |
| Horizon environment | [UAT Compose](../../docker-compose.uat.yml) starts Horizon without an explicit environment argument. [Horizon configuration](../../config/horizon.php) now defines uat with supervisor-1 on Redis, up to three processes and a 60-second timeout. A real isolated master selected this profile, reported otp, default and notifications, and completed a default-queue review with substitute workers stopped. Production and local profiles are unchanged. |

**Live verification boundary.** The available Docker context had no lpms_uat_horizon container. The master ran with APP_ENV=testing, --environment=uat and a private Unix socket. The live image, selected environment, consumer health, queue retry interval and tenant settings have not been verified. Before activating either manifest, confirm service identities and backups, inspect live supervisors and scheduler, check retry_after exceeds worker timeout, verify tenant IDs and review fresh impact counts. Stop if any check fails. Do not proceed from the staged subset alone.

**Redis verification remediated. Historical impact unknown.** I ran a crash test that flushed shared local Sail Redis DB 1 at 08:38:32 UTC on 21 December 2026. The original run failed isolation. Follow-up found no recoverable key inventory. A replacement run completed all 122 HTTP checks in private Redis with flush commands disabled and the shared flush count unchanged at one. [Read the incident assessment and safe commands](redis-isolation-review.md). Review this exception before acceptance. A clean rerun cannot undo prior loss.

## Source and scope

Discovery started at d78ff08eb9423bbfb463050aa4270f776e0bab7b. The timezone follow-up began from clean commit 1219796a425ad3d822138ad03e312d60b5336395 on codex/td-be-tier-downgrade. The follow-up is an unstaged backend change. No UAT, external provider, frontend, deployment, commit, index or push operations were performed during the correction.

## Verification summary

The timezone correction passed the **Asia/Yangon full suite with 2,067 passes, 12,894 assertions and zero failures** in 851.60 seconds. Fifteen disabled mobile route tests skipped and 68 PHPUnit deprecations remain. All 39 focused UTC tests and all 122 isolated Yangon HTTP checks passed. PHPStan retained the same 201 findings. The reported hosted CI failure had 19 skips. A new hosted result is pending. See [verification evidence](implementation-evidence.md).

Activation now interprets raw historical activity and achievement in application time and stores UTC cycle timestamps. The rolling selection and expiry queries use the same time basis as existing qualification. The three original CI failures reproduced before the fix. Their assertions now pass, along with a Yangon midnight and successive rolling deadlines regression. No historical records or expiry dates were rewritten.

The earlier Horizon compatibility fix remains in place. AppServiceProvider supplies the Laravel idle timeout option only when Horizon omits it. The isolated runs exercised both horizon:work and a Horizon master. No dependency changes or live service configuration changes were made.

Use the complete reviewed revision including the timezone correction. The earlier branch commit alone omits that fix. See [the verification record](implementation-evidence.md) for the distinction between the local runner and the reported CI job.

## Stage exits

Verified entries apply to the stated local scope only. [Detailed tests and limitations](implementation-evidence.md) and [remaining checks](regression-test-plan.md) are part of this report.

| TD-BE | Status | Exit evidence and gaps |
|---|---|---|
| 01 | IMPLEMENTED AND VERIFIED | [Source revision, qualification and conflicts](current-state-review.md), [posting inventory](transaction-trigger-matrix.md) |
| 02 | IMPLEMENTED AND VERIFIED | [Final TD-D01–06](owner-decisions.md) and [state transitions](policy-state-machine.md) |
| 03 | IMPLEMENTED AND VERIFIED | [Additive migration](database-design.md), fresh vs incremental comparison and repeat on synthetic data |
| 04 | IMPLEMENTED AND VERIFIED | Four modes and both target strategies exercised locally. [Rules](business-requirements.md) |
| 05 | IMPLEMENTED AND VERIFIED | Successful point postings, both signs, replay, family ownership and a separate inactivity cycle |
| 06 | IMPLEMENTED AND VERIFIED | [Posting integration](backend-architecture.md), corrective debit and dry run, settlement and refund, expiry, cancellation, family and service eligibility. Synthetic fixtures only |
| 07 | IMPLEMENTED AND VERIFIED | Separate MySQL sessions and Horizon workers. Manual and timed writers overlap. Earn and redemption locks invalidate stale work. Two scheduler invocations recover 251 unique transitions after a worker dies at 100 commits |
| 08 | IMPLEMENTED AND VERIFIED | [Eight Central operations](api-contract.md), grouping and write protection. [Existing clients](compatibility-matrix.md) unchanged |
| 09 | IMPLEMENTED AND VERIFIED | [Exact CLI commands](artisan-command-reference.md). Rehearsed both manifests against a synthetic tenant, including identity guards, signed preview, failed and duplicate activation, due, execute, run and recovery inspection |
| 10 | IMPLEMENTED AND VERIFIED | [Notification effects](notification-design.md), real synthetic in-app warning and completion, deduplication, simulated failure, stale suppression and retry. No paid provider or device delivery |
| 11 | IMPLEMENTED AND VERIFIED | [Historical preview](historical-impact-preview.md), stale and expired fingerprints, duplicate activation and unchanged historical membership on fixtures |
| 12 | IMPLEMENTED AND VERIFIED | [Reviewed environment-specific files](uat-tenant-policy-configuration.md). Actual IDs, domains and counts reserved for authorized deployment |
| 13 | IMPLEMENTED AND VERIFIED | [Private verification](redis-isolation-review.md), full regression, 122 HTTP checks, database and worker drills. No new static findings. Original local cache impact remains unknown |
| 14 | IMPLEMENTED AND VERIFIED | [UAT procedure](uat-deployment-runbook.md) and [recovery procedure](rollback-and-recovery-plan.md) prepared. Local pause, resume, partial recovery and duplicate activation rehearsed. No live execution |

## Acceptance decisions

- An absent policy preserves legacy behavior. Disabled explicitly blocks automatic losses. Immediate checks after a new loss, including rolling age-out. Scheduled review protects until the UTC deadline. Inactivity can demote even a qualified member. One level and highest eligible are independent choices. No valid destination means retain and flag the configuration.
- Count committed successful nonzero earns and redemptions. Manual add, deduct and each transfer direction are optional. Expiry, reversal, refund and correction never simulate activity. The primary owns family activity. Restart a completed inactivity cycle separately. Preserve the current upgrade metric and prevent automatic bounce-back after forced inactivity.
- Pinlon uses scheduled_review, highest eligible, 365 days from activation or actual promotion, a 30-day warning and completion notices. Balance and lifetime distinct services still govern promotion. Ordinary activity cannot extend protection. Aryu uses immediate, highest eligible and completion only. Rolling earnings survive spending. A completed reversal can remove qualification. Neither assignment is implicit.
- Review the [actual settings and request schema](api-contract.md) and signed projections first. Version zero has no customer effect. Exact reactivation preserves deadlines. A changed configuration restarts protection. No historical mass correction, points rewrite or UUID replacement.
- Hourly tiers:review uses onOneServer and withoutOverlapping(60), the existing default queue, tenant-scoped runs and member-level transactions. A decision references a history UUID when movement occurs. Use the decision trigger to distinguish forced inactivity from the legacy points_lost label. Retry a due scan after a crash. Never blindly retry an ambiguous delivery.

## Change inventory

Paths are relative to bim-lpms unless indicated. Use `git diff --name-status HEAD` and `git ls-files --others --exclude-standard` together.

| Area | Files |
|---|---|
| Tenant state | database/migrations/tenant/2026_12_21_000001_create_tier_downgrade_tables.php creates tier_policies, tier_cycles, tier_review_runs and tier_decisions, adds the manual-plan index and registers completion notifications. app/Models/Tenant/Customer.php |
| Evaluation | app/Services/Tiers/TierService.php and app/Services/Tiers/Downgrade/{Policies,Engine,RollingWindow,Reviews}.php |
| Posting and manual operations | app/Services/Points/{PointsService,ExpirationService,BillCancelService}.php, app/Services/Wallet/WalletService.php, app/Services/Central/TenantRetierService.php, app/Console/Commands/ReconcilePointsBalance.php |
| Execution | app/Providers/AppServiceProvider.php supplies the missing console option only when absent. app/Console/Commands/TierPolicyCommand.php, app/Jobs/Central/{ReviewTiers,DispatchTierNotice}.php, config/tier-downgrade.php, config/horizon.php, app/Exceptions/TierReviewFailed.php and routes/console.php |
| HTTP | routes/central.php, app/Http/Controllers/Api/Central/V1/TierDowngradeController.php, app/Http/Requests/Central/V1/TierPolicyRequest.php, docs/api-contract/endpoints.md and docs/api-documentation.yaml |
| Notifications | database/seeders/NotificationRegistrySeeder.php and app/Services/Notifications/NotificationRedirectResolver.php |
| Verification | scripts/td/{verify.sh,run.sh,preflight.php,cache-loss.php,drill.php}, tests/Feature/Api/V1/aryu/TierDowngradeTest.php, tests/Feature/TierPolicyMigrationTest.php, tests/Feature/OpenApi/ApiDocsGroupingTest.php and tests/Concerns/td-review-interruption.php |
| Operations and documentation | resources/tier-policies/uat/{pinlon,aryu}.json, [feature packet](README.md), progress.md and canonical ../agent-memory/business-rules.md |

## Owner gate

Local tests cover the authorized backend scenarios. The original Redis impact remains uncertain. Review the incident, baseline diagnostics and uncommitted inventory before accepting this work. Keep D-18 in force. During a separately authorized release, verify the actual artifact, backups, tenant IDs, thresholds, service mappings and distribution counts. Check duration and lock contention with representative volume. Activation rechecks customers under lock. A review uses indexed batches but processes one tenant per job. Confirm the largest tenant fits the configured worker timeout or revise the job design first. Preserve the additive schema and committed effects on rollback. Dashboard work remains outside scope.
