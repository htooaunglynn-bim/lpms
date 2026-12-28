# Phase 16 — Operational recovery plan

Re-tier recovery also checks the persisted policy fingerprint before resuming.
Changed policy or missing historical fingerprint requires reconciliation.
Committed chunks remain intact and pending items are not counted as failed
effects. Restore the reviewed policy only through the authorized policy process.
Historical legal images require a retained checksum for download or republication.
Versions without checksum evidence remain unavailable for verified access.

This runbook records authorized recovery boundaries. A missing response or missing cache key is not evidence that the operation did not happen. Do not automatically retry uncertain mutations.

## Operation recovery inventory

| Operation | Durable facts to retain | Failure handling and recovery | Destructive boundary |
| --- | --- | --- | --- |
| Re-tier (BL-09) | Run UUID, tenant, actor, fingerprint and policy snapshot, dispatch state, chunk cursor, planned/attempted/updated/skipped/failed counts, timestamps, sanitized terminal code. | Inspect run record and chunk/member state; resume only an idempotent uncommitted chunk under current policy. If state cannot prove safe resume, freeze new runs and reconcile membership/history before owner decision. Do not roll back previous chunks by assumption. | Changes membership/tier history but not points or bills. |
| Provisioning recovery (BL-10) | Operation UUID, step attempts, tenant DB existence, schema and migration inventory, created resources, timestamps and outcome code. | Assess current schema and resources first. An independent MySQL session lock excludes duplicate workers and releases on termination. A later delivery can skip proven completed steps. A processing step left by a terminated worker becomes unknown and a distinct recovery remains blocked until reconciliation. | Nondestructive recovery preserves populated schemas. A rebuild requires a separate decision and backup evidence. |
| Tenant purge (BL-11) | Plan/run UUID, retention/hold checks, verified backup reference, approval actors, each deletion step and tombstone/audit. | If database drop succeeds but tenant-row delete fails, preserve tombstone and block re-run until ownership verifies state. If drop fails, retain tenant row and record failure. Restoration depends on tested backup, not UI state. | DB drop and tenant force delete; no automatic retry. |
| Maintenance (BL-17) | Command key, actor, permission policy, operation and step record, bounded redacted result. | Explicit recovery can finalize a committed step or claim a proven-unstarted operation. A processing step with no committed outcome remains unresolved. | Only synthetic handlers are bound in tests. Real commands and run-all remain disabled. |
| Legal file replacement (BL-13) | Document/version UUID, old/new object keys, checksum, promotion state and retention deadline. | Keep old version until new object and DB reference are confirmed. On failed replacement restore prior pointer; if old object already gone, use verified backup and report unrecoverable gap. | Storage object deletion is separate from DB rollback. |
| Notifications (BL-19) | Intent, payload class/template version, destination set reference, attempt, provider acceptance ID, receipt callback, delivery state. | Retry only with provider-supported idempotency and dedupe. Report provider acceptance separately from receipt/delivery. Never roll back committed mutation. | External send may incur cost or reach real users. |
| SMS/OTP test (BL-16) | Scoped durable key, approved destination policy, reserved cost, dry-run and synthetic transport outcome. | Same-key replay reads stored outcome. A timeout or ambiguous interruption keeps the reservation and reports unknown. | Real provider testing remains separately gated. |
| Impersonation (BL-15) | Exchange nonce hash, actor/target, exact origin/audience, expiry, consumed/revoked time and session termination. | Revoke outstanding nonce/session when uncertain. Confirm tenant session ended before issuing another. | Creates access to tenant staff data. Never establish a real session during this plan. |
| Idempotent mutation (BL-06) | Scoped operation key, canonical fingerprint, transaction/outbox state and redacted outcome. | Lookup authorized run. Same fingerprint returns recorded result; mismatch conflicts. If commit/outbox boundary is ambiguous, reconcile from authoritative resource and audit before deciding. | Depends on domain effect; avoid duplicate ledger or lifecycle change. |

## Operational controls

Every runbook needs operator role, tenant/environment verification, read-only assessment commands, expected state transitions, stop conditions, backup/restore owner, escalation path, customer impact and audit reference. Separate execution authority from approval for irreversible or financial actions. Log IDs and safe codes only; never include `.env`, credentials, raw provider payloads or customer content.

## Drills required before release

Use disposable databases and synthetic tenants to simulate queue publication failure, duplicate delivery, worker kill after a chunk, cache loss, partial migration, pre-existing tenant database, backup failure, DB drop failure, tenant-row delete failure, storage write/rename/delete failure, provider timeout before/after acceptance, duplicate callback and stale operator authorization. Capture timings and restoration proof. Never reset/reseed shared data or use production/provider systems for drills.

## Disposable migration evidence

The schema runner creates fresh and pre-Phase-16 upgrade databases inside its
own generated MySQL project. It compares effective columns, indexes and foreign
keys, checks historical synthetic identifiers and values, and resumes a
synthetic DDL interruption. Run `scripts/phase16-verify.sh --vendor
/absolute/path/to/exact-lock/vendor schema` to repeat it. The isolated
project owns cleanup. See the retained schema evidence in the verification
record.


## Final-source recovery boundaries

Provisioning migration interruption and duplicate delivery retained an unknown
step and preserved existing identities. A simulated partially completed seed
also retained an unknown step and prevented a second attempt. Operators must
reconcile the existing operation and database before any further action.

Identity file cleanup failure leaves committed replacement files intact.
A redacted warning indicates that private operator reconciliation is needed.
The warning does not identify document paths. No automatic retention deletion
or real storage cleanup is authorized.

Re-tier recovery rechecks authority and policy and reconciles committed receipts.
Previously committed chunks are never automatically rolled back. Live execution
remains disabled. See the [verification record](isolated-environment-verification.md).
