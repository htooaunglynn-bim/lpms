# TD-BE workstream and evidence locations

| Stage | Implementation or evidence |
|---|---|
| 01 Source discovery | [Baseline](current-state-review.md) and [posting inventory](transaction-trigger-matrix.md) |
| 02 Reconciliation | [Decisions](owner-decisions.md), [rules](business-requirements.md) and [state machine](policy-state-machine.md) |
| 03 Schema | [Design](database-design.md) and [upgrade checks](migration-plan.md) |
| 04 Policy | Policies, Engine and TierService |
| 05 Activity | PointsService posting classification, member state and ledger ID replay barrier |
| 06 Integration | ExpirationService, RollingWindow, WalletService, BillCancelService and re-tier guards |
| 07 Scheduler | ReviewTiers, Reviews, routes/console.php and [recovery](rollback-and-recovery-plan.md) |
| 08 Central | [API contract](api-contract.md) and [consumer boundaries](compatibility-matrix.md) |
| 09 Artisan | [Command reference](artisan-command-reference.md) |
| 10 History and notification | [Events, queueing and suppression](notification-design.md) |
| 11 Impact | [Read-only projection](historical-impact-preview.md) |
| 12 Assignments | [Explicit UAT proposals](uat-tenant-policy-configuration.md) |
| 13 Tests | [Coverage](regression-test-plan.md) and [evidence](implementation-evidence.md) |
| 14 Deployment | [Owner procedure](uat-deployment-runbook.md) and [acceptance](owner-review.md) |

This index describes workstream boundaries. The final status and limitations are in the owner review.
