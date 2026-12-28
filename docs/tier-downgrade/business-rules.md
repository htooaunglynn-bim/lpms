# Rule precedence for implementers

Consult [approved decisions](owner-decisions.md) first, then [timelines](business-requirements.md), [state transitions](policy-state-machine.md) and [source inventory](transaction-trigger-matrix.md).

- Identity, primary ownership and transaction validity come before policy. A failed or rolled-back posting cannot move a clock. Customer login and last visit are irrelevant.
- Existing promotion rules and point calculations remain authoritative. Current-tier retention follows the existing point-band semantics. Automatic loss permission comes from the active policy. The only forced removal despite sufficient points is inactivity.
- A real reduction prompts evaluation even when the customer started above current qualification. The same imbalance on a read, migration or activation is projection-only. A return of points is not an earn.
- A genuine activity timestamp is distinct from a system cycle anchor. Scheduled deadlines renew on actual promotion or completed evaluation. Inactivity deadlines renew on qualifying activity or completed cycles. A missed deadline is processed once.
- Recheck active status and membership under lock. Lower targets must be strictly below the current sort order. If no valid destination exists, retain the member and review configuration. No engine behavior depends on organization name.

## Qualification after template retirement

Hospital qualification uses spendable balance and the existing promotion service thresholds. Immediate, scheduled, disabled and inactivity decisions retain their own triggers, warnings and completion rules. Never infer rolling qualification from tenant identity, an immediate downgrade policy or an old template assignment. Preserve historical qualification evidence for separate review. No activation, reconciliation or bulk tier update is part of template removal.

## Historical rolling qualification and redemption

A rolling-qualification redemption can reveal that the current tier is too high under immediate mode. Evaluate that loss first. A pure redemption cannot promote a customer whose accumulated qualifying earnings already exceed the next band. This also covers a wallet settlement with redemption and no earning. A genuine new earning can still trigger promotion. The rule does not change the rolling calculation or the balance-based tenant paths.
