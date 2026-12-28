# Verification plan and acceptance criteria

Use only a provider-isolated test setup, existing project runner, private storage and generated test database prefix. Never run ordinary Pest concurrently. Do not run the Phase 16 crash script against shared Redis. Its cache-loss test issues a database-wide FLUSHDB even when a key prefix exists. A disposable MySQL prefix alone is insufficient.

Use [the private verification launcher](redis-isolation-review.md) for both HTTP and Pest. It rejects shared Redis, preserves all original fixture assertions, substitutes empty cache state in the local fixture copy and checks exit evidence. The repository Phase 16 fixture itself still assumes an entirely disposable service.

## Automated tests

- [Policy suite](../../tests/Feature/Api/V1/aryu/TierDowngradeTest.php) uses a distinct synthetic tenant. It switches the existing template for balance and service tests. Assert mandatory modes, optional activity, replay, zero amounts, family ownership, cycle renewal, one-level drops and protected requalification.
- Verify ordinary spending versus cancellation, rolling age-out of spent credits and tier-specific early expiry. Verify an above-threshold member can retain on redemption, while an existing historical mismatch is protected until a new debit. Preserve original wallet/bill/earn UUIDs and credit deadlines.
- Verify warnings at day 335, qualification recheck, failed delivery, once-only claiming, recovery after dispatch failure, UTC leap dates and Yangon display. Confirm refreshed activation leaves prior deadlines intact.
- Two distinct MySQL connections demonstrate row-lock timeout and current deadline recheck. Exercise earning, redemption and pending re-tier visibility. [Child process](../../tests/Concerns/td-review-interruption.php) exits after decision insert or immediately after the transaction commits. Before commit expect zero effects. After commit expect exactly one effect across recovery. The process test requires LPMS_TEST_DATABASE and a verified disposable prefix.
- [Migration](../../tests/Feature/TierPolicyMigrationTest.php) compares full fresh migrations and incremental upgrade with an existing synthetic member and bill. Repeat the migration and compare columns and indexes. No active version until explicit review.
- [OpenAPI](../../tests/Feature/OpenApi/ApiDocsGroupingTest.php) verifies all eight operations in the existing Central sub-group. CentralTenantWriteCoverageTest independently enforces the write boundary. Keep all legacy assertions, including WalletTest, TenantRetierTest, PointsServiceTest, BillCancelServiceTest and customer and staff HTTP suites.

## Additional local drills

- [Worker drill](../../scripts/td/drill.php) exercises Horizon against socket-only Redis, using one real tenant fixture in a disposable MySQL namespace. Verify one manual history when both writers are blocked on the same customer. Require one completion and one warning in the real synthetic in-app channel. Run the reconciliation CLI first in audit mode, then against a deliberately mismatched synthetic balance. Verify no activity is manufactured.
- Interrupt the worker after the first 100 of 251 commits. Inject an old start time only for the interrupted fixture record, check recovery eligibility and start two independent scheduler callbacks and two replacement workers. Check unique receipts, histories, deadline advancement and absence of failed runs.
- Start a fresh PHP process with LPMS_TIER_REVIEWS_PAUSED=true. Assert no new run. Resume and contend with actual uncommitted earn and redeem postings on independent connections. Require the new deadline, correct balance, unchanged history and no stale decision.
- [Worker option regression](../../tests/Feature/TierPolicyMigrationTest.php) checks that the installed Horizon signature supports Laravel's expected idle timeout. The separate HTTP drill requires a completed history transition through horizon:work.

## Independent review regressions

- Begin with a member whose rolling earnings qualify for a higher tier than the current assignment. A standalone redemption in each mode and a redemption-only wallet bill in immediate mode must leave membership and history unchanged. The debit and activity are real. A later eligible earning still upgrades. Ordinary loss evaluation for an above-band member remains covered separately.
- Fail the first member immediately after decision insertion. Require rollback for that member, one committed transition for the second, a sanitized failed Central task and an exception at the queue boundary. A new run must process just the remaining due member and finish successfully.
- Verify the uat supervisor list, Redis retry interval and worker timeout. After stopping substitute workers, start a real master with the uat profile on private Redis. Require all three queue names and a completed review dispatched to default.

## Ledger timezone regression

The CI template selects Asia/Yangon. The application defaults to UTC without an override. The policy suite tests a fixed Yangon midnight under either runner. It verifies UTC activity and tier achievement, a later redemption, fully spent earnings, eligibility one second before and at the first 365-day deadline, the next credit deadline and one final downgrade intent. The original three CI assertions remain in place.

```sh
TD_APP_TIMEZONE=Asia/Yangon bash scripts/td/verify.sh pest
TD_APP_TIMEZONE=UTC bash scripts/td/verify.sh focused
```

## Release checks

Confirm each approved UAT tenant's service aliases, actual thresholds, timezone and existing rolling template against a restored copy. Review historical counts, skipped records, previously misqualified members and expected dates. Check a real worker with configured retry and timeout values under representative load, including large preview locking time. Test simultaneous independent point writers, manual re-tier, tenant suspension and policy change. Test the actual UAT delivery configuration with providers disabled or separately approved test transports. Confirm no external provider is contacted by regression automation.

[Evidence](implementation-evidence.md) records which checks ran. Connection contention and controlled process exits do not prove every distributed race or runtime failure. UAT remains owner-managed.
