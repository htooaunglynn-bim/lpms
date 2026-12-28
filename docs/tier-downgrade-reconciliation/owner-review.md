# LPMS owner review · 2026-12-23

**CSS-12 is OWNER ACCEPTED. Durable Tier Downgrade reconciliation is IMPLEMENTED BUT NOT FULLY VERIFIED. Release remains BLOCKED.** The storage and execution boundary is in the tenant database. A fresh browser can recover a committed receipt or see an interrupted write. The isolated checks found and corrected a notification duplication defect and a generated API schema omission. No live rollout was attempted.

## Decision and exit ledger

CSS-D01 approves Tailwind v4 first with tw: prefix, selective PrimeVue v4 unstyled, LPMS components and semantic tokens. Keep Minimal Enterprise and Modern Workspace, each with Light, Dark and System. CSS-D02 approves Command Center, CSS-D03 QR History, CSS-D04 Governance and CSS-D05 Operations. CSS-D06 retains documented native CSS exceptions. CSS-D07 authorizes the separate durable reconciliation feature. [Acceptance record](../../../loyalty-central-dashboard/reports/tailwind-first-migration/owner-decisions.md) and historical migration measurements remain available.

| Stage | Status | Exit evidence |
|---|---|---|
| TD-REC-01 | IMPLEMENTED AND VERIFIED | Server UUID, tenant, actor, authority, version, generation and canonical reviewed intent. Wrong actor, changed reason and changed opt-in refused. |
| TD-REC-02 | IMPLEMENTED AND VERIFIED | Unique open slot and locking. Separate PHP processes raced identical and different changes. A real Artisan activation and a separate Central PUT were blocked during unresolved work. |
| TD-REC-03 | IMPLEMENTED AND VERIFIED | One tenant transaction for version, applicable cycle updates, effect and terminal receipt. Exit 91 before commit and 92 after commit tested with fresh processes. |
| TD-REC-04 | IMPLEMENTED AND VERIFIED | Scoped lookup, revoked-role denial, missing and foreign 404, matching committed UUID recovered. |
| TD-REC-05 | IMPLEMENTED AND VERIFIED | Bounded tenant list exposes the single open slot and latest terminal summary to eligible viewers. |
| TD-REC-06 | IMPLEMENTED AND VERIFIED | Independent browser profiles and actors, real server contention and fresh profile recovery. Browser storage is a secondary guard. |
| TD-REC-07 | IMPLEMENTED AND VERIFIED | Explicit reason, locked proof of rollback, durable resolution and review invalidation. Conflict evidence preserves restriction. |
| TD-REC-08 | IMPLEMENTED AND VERIFIED | Existing Vue editor, explicit confirmation, reference search, recovery without replay, browser marker compatibility and real HTTP journeys. |
| TD-REC-09 | PARTIALLY VERIFIED | Results and remaining combinations below. No complete final-revision release qualification. |

These classifications apply to the stated isolated cases. See the [evidence index](README.md) and [Central review](../../../loyalty-central-dashboard/reports/tier-downgrade-reconciliation/owner-review.md).

## Source and storage

| Checkout | Actual branch and HEAD | Local remote reference |
|---|---|---|
| [Backend files](changed-files.csv) | pre-develop · 219e439d8c87b2472372d8a5240f1d0629a9fd83 | origin/pre-develop identical |
| [Central files](../../../loyalty-central-dashboard/reports/tier-downgrade-reconciliation/changed-files.csv) | vue-v2 · b197e1a613484a6e7d86951eefb9b7183bca78c6 | origin/vue-v2 0e1202128c37f9a56546a28442633b1e752103f3, one commit behind local HEAD |

Both candidates are unstaged. Backend has 34 changed paths and Central has 255 including the inherited changes. Manifests list all tracked deltas and untracked files, with hashes except self and deletions. Central started with 232 paths including the unrelated .gitignore preserved untouched. A starting path can include further changes, particularly the Tier editor, session guard, Central transport, proxy, journeys, progress and CSS reports. Shared owner memory updated in agent-memory/central-v2.md and agent-memory/business-rules.md. No legacy application changed.

The sole [additive migration](../../database/migrations/tenant/2026_12_23_000001_create_tier_activations.php) creates tier_activation_guard and tier_activations. It preserves prior UUIDs and history. Retain the existing operation_effect_receipts table. No destructive down migration or automatic pruning. [Upgrade procedure](migration-plan.md) and [retention](retention-policy.md).

## Contract and recovery

Under /api/central/v1/tenants/{tenant}/tiers/downgrade-policy, GET /preview returns the signed 900-second review. POST /operations accepts policy, fingerprint, reason and notify_tenant_admins. PUT on the base requires that same intent and operation_id. GET /operations returns outstanding, latest and paused. GET /operations/{operation} returns a scoped summary. POST /operations/{operation}/reconcile takes a reason and no notification opt-in. Read the [complete contract and failure codes](api-contract.md). Use Central authentication, current tenant_tier.view for operation reads and tenant_tier.update for review and writes. Vue also requires tenant.view.

The implementation uses current super-administrator authority in addition to update for reconciliation. This conservative choice permits only a locked proof of noncommit. It adds no discretionary override or separate new permission. Review metadata precedes server preparation so the UUID binds both reason and notification choice.

[Lifecycle](operation-state-machine.md) runs prepared → pending → committed. Invalidated reviews can be rejected. An execution interruption can leave pending or unresolved. The claim survives a process restart. Only proof under the writer lock can fence an open noncommit. Time, lost storage, missing records, matching settings or denied access cannot settle it. A terminal lookup resolves only its own reference. [Legacy boolean-only markers](../../../loyalty-central-dashboard/reports/tier-downgrade-reconciliation/browser-hold-transition.md) remain restricted for investigation.

[Independent MySQL tests](concurrency-evidence.md) observed one writer for identical and competing requests. [Real Vue and Laravel evidence](../../../loyalty-central-dashboard/reports/tier-downgrade-reconciliation/api-integration-evidence.md) includes deliberately discarded HTTP 200, one PUT, one positive version, one effect and one committed administrator intent. A separate rollback blocked another operator with 409 until audited reconciliation. One resolution was recorded. Ordered customer, tier history, point transaction, wallet and wallet transaction hashes were unchanged. This fixture cannot establish every historical production invariant.

The middleware defect originally allowed preparation and replay to invoke the notifier. The corrected regression demands exactly one notifier call even when it throws. Policy commit stands. [Intent, processing, acceptance and delivery](transaction-and-recovery-design.md) require distinct evidence. Follow-up can be missed after commit. Never resend an unknown outcome.

[Approved business rules](owner-decisions.md) remain unchanged. Pinlon scheduled 365-day review, actual promotion clock, spendable balance retention, qualifying service promotion conditions and 30-day warning remain distinct from Aryu immediate rolling qualification and preview-only historical mismatch handling. Both preserve highest eligible lower-tier selection and completion notice. Existing manifest tests use synthetic data only. No bulk downgrade, historical financial rewrite or membership restoration.

## Verification and residual risks

- Full Pest on the earlier snapshot passed 2,102 of 2,117 tests with 14,595 assertions, zero failures or errors, 15 disabled mobile-route skips and 68 PHPUnit deprecations. The harness exited 1 on two subsequent Pint findings. Both are fixed. The final focused harness exited 0, including exports with 162 and 234 warnings. All 13 final PHP hashes match the focused and fourth HTTP copies. The full suite has not been repeated against that final snapshot.
- [Backend ledger](implementation-evidence.md) records commands, toolchain, intermediate failures and snapshot boundaries. Final focused Pest passed 82 tests / 3,391 assertions without skips. Includes 24 wallet and refund cases, 41 Tier cases, three migration and worker checks, 14 OpenAPI cases. All 13 PHP files passed syntax and Pint. Four independent HTTP stacks completed the smoke and the last one exercised the final request class. Fresh and upgraded schema tests preserve the historical fixture.
- [Central ledger](../../../loyalty-central-dashboard/reports/tier-downgrade-reconciliation/regression-test-evidence.md) records lint, formatting, typecheck, production build, 264 unit tests, 570 browser passes and two opt-in skips. Separate overlapping fixture job passed 66 including both opt-ins. The 108-image comparison showed the expected policy panel, unchanged directory and one sign-in pixel difference. Network-disabled Nginx served all 73 matching assets. No new dependencies.
- Accessibility is PARTIALLY VERIFIED. Keyboard activation and synthetic browser workflows passed. Actual speech, announcement timing, device touch and soft keyboards, zoom, long translations and focus behavior across real nested overlays need device and assistive-technology evidence. No WCAG certification.
- [Phase 17 continuation](../../../loyalty-central-dashboard/reports/api-integration/final-integration-report.md) is PARTIALLY VERIFIED. Reconciled 231 verb/path pairs plus one multipart wire override. Of 5,277 historical branches, 13 have current status observations, 26 more have observed field keys, 5,238 have neither in that ledger. Additional route branches still need enumeration. Role, identity, lifecycle and financial probe results do not close conditional, persistence or financial mutation coverage. No full binding claim.
- Composer validation passed. Checkout vendor drift required the verified 220-package locked copy. CommonMark medium and Predis low advisories remain open. Scramble warnings need review. Outstanding verification includes simultaneous administrative changes while locks are held, a network failure at the exact commit boundary and a mixed-release rehearsal. The tests cover revocation and suspension between review and execution, abrupt process exits and real competing writes.

## Release decision

Keep writes frozen for any mixed backend or CLI deployment. Old/old retains browser-only risk. Old/new lacks the UUID and cannot activate. New/old cannot load the required capability and blocks activation. New/new is the intended pair. [Matrix and disablement](compatibility-matrix.md) and [operator instructions](rollout-and-rollback.md) describe the boundaries.

After separate authorization, freeze writes, preserve and investigate legacy markers, migrate additively, retire all old writers, verify backend and CLI, qualify the matching frontend and reopen only with owner approval. Rollback requires another freeze, receipt preservation and reconciliation, a retrievable compatible immutable release with digest, matching asset manifest and smoke evidence. Restore that complete image, index and assets together. Verify ingress, route fallback, session expiry, denials and API compatibility before traffic. Never reverse the journal migration, combine chunks, restore memberships or replay uncertain writes.

No tier qualification decision needs reopening. No terminal archival duration or automatic notification recovery was approved. Confirm operational ownership of elevated reconciliation and retention before release. Phase 17, D-18, backend preflight and advisory review, accessibility, UAT, production ingress, immutable rollback availability and explicit release approval remain open. No unauthorized UAT or production mutation, shared data reset, persistent volume deletion, real-provider contact, staging, commit, push or deployment occurred.
