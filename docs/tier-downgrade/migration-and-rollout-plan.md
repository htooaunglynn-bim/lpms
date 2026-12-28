# Rollout decision sequence

Use [schema readiness](migration-plan.md), [manifest review](uat-tenant-policy-configuration.md), [deployment commands](uat-deployment-runbook.md) and [recovery](rollback-and-recovery-plan.md) together.

| Gate | Evidence required | Hold if |
|---|---|---|
| Source | Accepted revision, checksums, database rehearsal and verified dependencies | Working-tree content missing from the release artifact |
| Infrastructure | Backups, restore proof, worker drain, tenant identity and safe provider configuration | Unexpected migration, shared test target, active re-tier or mismatched domain |
| Compatibility | Existing version unmodified after schema installation | Any migration-only membership or ledger effect |
| Pinlon | Reviewed counts, matching signed projection, confirmed 365-day initial protection | Old customer age creates a due record or warning is misconfigured |
| Aryu | Reviewed mismatches, unchanged rolling metric, no historical membership moves | A spend is mistaken for a loss of rolling earnings or the old sweep processes mismatches |
| Monitoring | Scheduler, default and notification workers, tenant runs and provider-independent receipts | Duplicate effect, unresolved run, unexpected ledger movement or stale warning |

Stop at owner acceptance. UAT authorization is separate from implementing the feature. No automatic rollout to other tenants.
