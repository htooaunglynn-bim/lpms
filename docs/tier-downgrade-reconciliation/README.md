# Tier Downgrade activation reconciliation

Start with the [consolidated owner review](owner-review.md). All execution evidence refers to isolated environments. This is a write-control protocol, with no change to tier qualification.

| Question | Evidence |
|---|---|
| What was authorized and what preceded it? | [Decisions](owner-decisions.md), [original browser guard and existing services](current-state-review.md) |
| How does the journal work? | [Lifecycle](operation-state-machine.md), [storage](database-design.md), [serialization and duplicates](idempotency-design.md) |
| What if execution stops? | [Success, pre-commit exit, post-commit exit and response loss](transaction-and-recovery-design.md), [cross-device lookup and audited reconciliation](reconciliation-workflow.md) |
| Who can use the API? | [Contract](api-contract.md), [security](authorization-and-security.md), [retention](retention-policy.md) |
| What was tested? | [Plan](regression-test-plan.md), [concurrency](concurrency-evidence.md), [execution](implementation-evidence.md), [file list](changed-files.csv) |
| How is compatibility preserved? | [Migration](migration-plan.md), [matrix](compatibility-matrix.md), [rollout and rollback](rollout-and-rollback.md) |
| What does the operator see? | [Central review](../../../loyalty-central-dashboard/reports/tier-downgrade-reconciliation/owner-review.md) |
