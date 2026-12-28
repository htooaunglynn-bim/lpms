# Tenant tier downgrade policy

Backend workstream TD-BE-01–14. Begin with the [owner review](owner-review.md) for current status and unresolved verification risks. No deployment or tenant activation is implied.

| Question | References |
|---|---|
| What did the owner approve? | [Decisions](owner-decisions.md), [business requirements](business-requirements.md), [rule precedence](business-rules.md) |
| What did the old code do? | [Source review](current-state-review.md), [transaction matrix](transaction-trigger-matrix.md), [compatibility](compatibility-matrix.md) |
| How do reviews work? | [State machine](policy-state-machine.md), [backend](backend-architecture.md), [schema](database-design.md), [notifications](notification-design.md) |
| How does a tenant opt in? | [Preview](historical-impact-preview.md), [HTTP contract](api-contract.md), [CLI](artisan-command-reference.md), [dashboard handoff](central-dashboard-workflow.md) |
| What was verified? | [Roadmap](implementation-roadmap.md), [regression plan](regression-test-plan.md), [Redis incident and isolated runner](redis-isolation-review.md), [evidence](implementation-evidence.md) |
| How should operations proceed? | [Migration](migration-plan.md), [rollout gates](migration-and-rollout-plan.md), [approved UAT files](uat-tenant-policy-configuration.md), [deployment](uat-deployment-runbook.md), [recovery](rollback-and-recovery-plan.md) |
