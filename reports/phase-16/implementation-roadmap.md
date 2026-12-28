# Phase 16 — Implementation roadmap

Owner authorization (2026-12-20): D-01–D-18 defaults are approved, continuous implementation of BL-01–BL-19 is authorized in the order below, and targeted compatible Composer security remediation is authorized. Individual stage review gates are removed. Stage rows describe dependency order and required verification, not approval stops. Do not create parallel backlog identifiers.

| Stage | Work | Exit evidence / gate |
| --- | --- | --- |
| 0. Baseline and decisions | Record approved D-01–D-18 defaults; reconcile exact locked dependencies; capture effective schema/indexes from isolated Central and tenant databases; baseline full suite; assess and remediate security advisories. | Complete: exact-lock install, corrected full-suite results and skip groups, schema evidence, and targeted remediation. Audits now contain one low Predis advisory and zero critical/high findings. Historical Stage 0 failures remain preserved. |
| 1. Access and session invariants | BL-01–05: role assignment/restoration, financial separation, elevated Central targets, last-super serialization, token/session revocation. | Backend denial tests and concurrent database tests pass; React, Vue, tenant staff, mobile and POS compatibility confirmed. |
| 2. Mutation outcome foundation | BL-06: operation keys and reconciliation only for eligible high-impact/retryable endpoints; reason/audit preserved and notifications separate. | Lost-response/duplicate tests prove one business effect; retention and authorization agreed. |
| 3. Dependency-safe lifecycle | BL-07, BL-08, BL-12, BL-14: dependency previews; tier/location policies; legal publication state machine; reward archive rules. | Preview and mutation use same locked/revisioned eligibility; immutable history preserved; policy owners accept outcomes. |
| 4. Durable asynchronous work | BL-09, BL-10, BL-17: re-tier runs, provisioning recovery, maintenance records. | Queue/dispatch failure, worker crash, duplicate delivery and partial completion reconcile without duplicate effects; operator runbooks updated. Re-tier live execution remains disabled absent its explicitly approved run authorization. |
| 5. Destructive lifecycle | BL-11: archive/purge planning and backup evidence, durable steps/tombstone, partial failure repair. | Disposable database drills demonstrate backup verification and recovery; legal/retention and irreversible authorization approved. Never test against shared data. |
| 6. Impersonation and providers | BL-15, BL-16: trusted session exchange and explicit OTP/SMS test contract. | Origin/session isolation and production provider denial tests pass with fakes; separate approval for any real provider verification. |
| 7. Media, files and notifications | BL-13, BL-18, BL-19: immutable legal file versions, CSP/media compatibility and notification lifecycle/receipt. | Storage failure recovery; approved origins fit deployed CSP; test provider receipt separately from acceptance. Infrastructure changes reviewed separately. |
| 8. Cross-client regression and release review | Cross-cutting QA across BL-01–BL-19; see regression plan. | Isolated Pest/Pint, API/OpenAPI, consumer contracts, concurrency and authorized E2E pass; all skips and residual blockers recorded; owner explicitly approves release. |

## Priority ordering

P0 access, money separation and irreversible-operation safeguards precede functional parity. BL-06 precedes adopting client-side retry for high-impact writes, but operation records should be introduced only where the operation cannot be reconstructed safely. Lifecycle policy decisions precede migration design. Re-tier run persistence must retain existing tier qualification rules. Purge cannot precede backup and retention evidence. Real provider verification and production media validation are release evidence, not synthetic substitutes.

## Rollout pattern

For each approved work item: add additive schema; deploy compatible readers; backfill only when data ownership and counts are understood; verify without exposing sensitive values; enable backend enforcement; then expose client capability. Keep old read behavior while old consumers remain. Preserve audit/operation records during rollback. Do not roll back immutable financial or customer history to simulate application rollback.

## Current implementation status

The approved Phase 16 policies and continuous backend implementation
authorization remain in effect. The final-source isolated regression passed
2,023 tests with 15 skips. See the [verification record](isolated-environment-verification.md)
and [owner review](owner-review.md) for exact counts and scope. Earlier
regressions below are historical.

The production evidence column lists required evidence, not evidence already
received. Implementation status describes the authorized backend scope.
Consumer adoption and operational enablement remain separate decisions.

| BL | Backend implementation | Unit and feature verification | Independent runtime verification | Consumer compatibility | Operational enablement | Production release evidence | Remaining blockers |
| --- | --- | --- | --- | --- | --- | --- | --- |
| BL-01 | Implemented in the authorized scope. Retained primary and pivot assignments include soft-deleted staff and roles. Explicit reassignment can clear an archived holder without restoring the account. Built-in protection and revision-bound restore apply. | Role holder and restore | TenantRoleRestoreTest, TenantRoleTest; independent delete/assign/restore HTTP | Tenant role editors | Enforced | Deployed assignment inventory | Deployed role inventory and consumer evidence |
| BL-02 | Implemented in the authorized scope. Read-only inventory of effective wallet request and approval conflicts with direct and inherited sources. | Financial grant inventory | TenantRoleTest and wallet correction/refund regressions | Financial request and review clients | Unsafe assignments remain untouched | Owner remediation of unsafe grants | Effective grant and no-self-review races |
| BL-03 | Implemented in the authorized scope. Super administrator authority and revision-bound impact review for sensitive Central permission changes and assignments. Elevated-target guards and token revocation for affected role holders. | Central role and admin | Concurrent admin deletion and sensitive review HTTP | Central role and admin editors | Enforced | Deployed permission catalog | Consumer verification |
| BL-04 | Implemented in the authorized scope. Central singleton lock for last-super changes. | Central admin | Concurrent demotion and deletion HTTP | Central admin conflicts | Enforced | Production database locking | Deployed concurrency proof |
| BL-05 | Implemented in the authorized scope. Central actor and bearer token refreshed at sensitive commit boundaries. Staff role, password, deactivation and location changes revoke affected tokens. | Session revocation | Central stale bearer and tenant role/password/status revocation HTTP | Session reauthentication | Enforced | Deployed session topology | Additional tenant stale-session races |
| BL-06 | Partial. Durable scoped records and tenant effect receipts support re-tier; provisioning, synthetic maintenance and SMS test use durable identities. | Durable operation | Re-tier dispatch and replay HTTP | Operation lookup and unknown states | Selected operations only | Adoption and retention policy | Remaining adoption inventory |
| BL-07 | Implemented in the authorized scope. Tier dependency preview includes soft-deleted customers and retained re-tier plans. Customer and catalogue assignment, policy updates and re-tier targets coordinate with the tier lock. | Tier lifecycle | Tier archive versus reward targeting HTTP | Tier dependency displays | Enforced | Deployed writer inventory | Alternate writer and retained-plan coverage |
| BL-08 | Implemented in the authorized scope. Staff assignments, customer registration, QR onboarding and new invoice QR issuance use the Central location lock. That lock spans the tenant commit, including identity uploads during registration. The configured default remains protected. | Location and identity | Location archive versus assignment, POS and QR settlement HTTP | Location and QR history | Enforced | Deployed QR integration | Additional invoice and deployed QR integration evidence |
| BL-09 | Implemented in the authorized scope. Durable plan, run, checkpoints and receipts. Explicit recovery can reconcile a completed tenant chunk into Central progress. | Re-tier chunk and policy | Worker termination, dispatch recovery and cache loss HTTP | Progress and explicit recovery | Execution disabled by default | Explicit execution approval | Explicit live execution approval and deployed worker evidence |
| BL-10 | Partial. Revision-bound provisioning recovery assessment, plan, steps and nondestructive resume. | Provisioning recovery | Duplicate recovery and interrupted migration HTTP; partial-seed regression | Provisioning readiness | Nondestructive recovery only | Provisioning deployment evidence | Deployed provisioning evidence |
| BL-11 | Partial. Revision-bound approvals, evidence verifier contract, stable tombstone UUID and a fake-only step reconciliation drill. | Purge plans | Two approvals and fake purge interruption HTTP | Purge assessment and approval | Real purge disabled | Backup and retention evidence | Production evidence ingestion and real execution remain gated |
| BL-12 | Implemented in the authorized scope. Publication serializes by document type. Explicit version republish, duplicate-active inventory and exact customer acceptance records are implemented. | Legal publication and acceptance | Concurrent publication HTTP | Publication and acceptance | Explicit publication | Consumer acceptance | Concurrent acceptance/publication HTTP |
| BL-13 | Implemented in the authorized scope. Retained PDFs and images, checksum-verified historical PDF and image endpoints, missing/corrupt file handling, and rollback of partial uploads. | Legal file and image integrity | Historical PDF HTTP; image authorization and integrity focused | Versioned PDF and image downloads | Retention cleanup disabled | Retained storage and backup | Deployed storage and backup evidence |
| BL-14 | Implemented in the authorized scope. Expired reward archive and expiry-aware issuance/restoration; historical identities retained. | Reward lifecycle | Archive versus issuance and restore versus tier archive HTTP | Historical reward display | Enforced | Consumer history review | Additional independent issuance boundary evidence |
| BL-15 | Implemented in the authorized scope. Synthetic exact-origin one-use exchange, isolated short-lived session, actor and target attribution, expiry, termination and revocation. Legacy URL exchange removed. | Impersonation session | Concurrent synthetic exchange and termination HTTP | Isolated exchange and termination | Synthetic exchange only | Trusted origins and consumer integration | Legacy consumer adoption |
| BL-16 | Partial. Synthetic SMS tests enforce destination, dry-run, atomic reservation, rate and cost policy, idempotency and unknown outcome. Production test OTP remains denied. | SMS gateway | Synthetic rate and budget races HTTP | OTP and SMS outcomes | Fake provider only | Provider policy and budget | Real transport and provider policy evidence |
| BL-17 | Partial. Synthetic-only allowlisted maintenance, explicit command authorization and durable outcome recovery. Real commands and run-all remain disabled. | Maintenance | Synthetic handler termination HTTP | Command authorization and status | Real commands disabled | Operational command approval | Real execution remains gated |
| BL-18 | Partial. Tenant-scoped signed private identity download verifies image format and returns no-store attachment; historical legal PDFs require tenant- and version-scoped authorization. | Private identity media and IdentityStorageFailureTest | Private delivery and injected cleanup failures focused | Private media URL compatibility | Approved origins required | Deployed CSP and origin evidence | Failed cleanup requires private operator reconciliation; deployed storage evidence |
| BL-19 | Partial. Tenant-local receipt lifecycle and redacted status, test-only provider adapter boundary, verified event deduplication and out-of-order reconciliation. | Notification receipts | Signed synthetic callback replay and ordering HTTP | Acceptance versus delivery | Synthetic receipt adapter only | Provider receipt verification | Transport adoption inventory |

The disposable runner has verified Central, staff and fake-OTP customer
authentication, cross-tenant denial, selected independent database races, POS
earn/redeem and bill cancellation, and historical legal PDF retrieval. HTTP provisioning recovery and durable-operation lookup retained the original operation and tenant identities. See the [evidence and runner
guide](isolated-environment-verification.md). The existing external-target
scripts have not been executed.

## Recorded post-BL-11 regression — 2026-12-20

After BL-11 planning was added, the exact-source isolated full Pest run passed
**1,992 tests / 21 skipped / 12,078 assertions / 0 failures or errors** (2,013
total; 746.24 seconds). The retained skip groups are Mobile Point Payment (5),
POS Scan List (10) and Report Attachment Download (6). Focused purge/access
verification passed **21 tests / 61 assertions**. Pint passed **1,061 files**;
PHP syntax passed **1,003 files**; Composer manifest validation passed. The
fresh Stage 0.2 production and all-dependency audits remain the retained exact-
lock audit evidence: one low Predis advisory in each, zero critical/high/
medium/unspecified advisories. OpenAPI export included the purge paths; two
schema inspection warnings reflect unavailable `tenants` and
`tenant_purge_plans` schemas in that export context. Distributed concurrency,
crash/restart, cache-loss, storage-failure, disposable HTTP and provider
callback checks remain unrun. These results do not establish production
readiness.

## Historical implementation and verification milestones

### Early access and lifecycle work — 2026-12-20

Continuous implementation is authorized and does not pause for routine stage
reviews. The remediated exact-lock isolated run is green at 1,994 total (1,973
passed, 21 skipped, 0 failed/errors; 11,854 assertions); isolated effective
schema is captured. Stage 1 access changes currently cover BL-01 and initial BL-03–05
guards: role-holder preview and restore blocking, sensitive Central role
assignment denial, elevated-target denial, last-super demotion serialization,
and Central token revocation on password/role/super-admin changes or deletion.
The initial access suites passed 22 tests / 145 assertions. BL-07 now has a
permission-protected dependency preview and row-locked archive/delete behavior;
the focused lifecycle/OpenAPI suites pass 52 tests / 2,626 assertions.
Concurrent last-super stress and broader identity/session compatibility coverage
remain pending. Targeted dependency remediation cleared critical/high findings;
one low Predis advisory remains documented. Runtime allowlists, backup/retention values,
production topology, provider receipts and external origins remain
default-deny or release-evidence blockers where not supplied.

### Consolidated review rework — 2026-12-20

At this milestone, re-tier apply now requires an idempotency key and is guarded by
`LPMS_RETIER_EXECUTION_ENABLED` (default false). Isolated verification passed
51 focused tests / 252 assertions across legal file retention, staff legal
flows, tenant context, durable operations, re-tier and receipt handling. One
Redis-backed `queue:work --once` test processed a synthetic run, duplicate
delivery and recovery without duplicating tier history. This is not a full
suite or independent crash/restart/concurrency evidence. Other BL-01–BL-05,
BL-07–BL-08, BL-10–BL-11, BL-14–BL-19 workstreams remain open as stated in the
earlier table and the next-owner report; Phase 16 implementation continues.

### Acceptance rework update — 2026-12-20

The latest post-format focused run passed **115 tests / 2,913 assertions**.
BL-01 includes direct-grant holder inventory and revision-bound restoration;
Central admin and role changes refresh actor authority inside the serialized
mutation boundary. BL-10 includes a read-only revisioned assessment, durable
recovery plan and step evidence, and nondestructive resume through a real
isolated Redis worker while preserving tenant data. BL-17 persists individual
fake-command runs with actor-scoped idempotency, sanitized output and replay;
the global execution gate defaults off and run-all remains disabled.

This milestone left BL-01, BL-10 and BL-17 partially implemented. Independent multi-process
concurrency, worker restart/crash, storage failure, disposable HTTP and the
remaining BL-01–BL-19 lifecycle/provider contracts are still outstanding.

### BL-11 acceptance rework — 2026-12-20

BL-11 is partially implemented: read-only gate assessment, revision-bound
ordered plan, backup evidence record, independent approval quorum and tombstone
reservation. Its isolated purge/access suite passed 21 tests / 61 assertions.
Actual purge is always denied; verified backup evidence has no production
ingestion connector. The subsequent full regression is recorded in the post-BL-11 section above.

### Continuation disposition — 2026-12-20

The BL-01–BL-19 table above remains the current item inventory. The
post-BL-11 full regression is historical. Additional sensitive Central
permission review documentation and re-tier dispatch and partial-membership
fixtures are in the working tree. The initial continuation HTTP run failed
on missing synthetic phone values. Those fixtures were corrected and require
verification. See the isolated verification record for run evidence.

Phase 16 remains open. Full final-source regression, independent verification
of remaining access and lifecycle cases, migration and schema recovery, and
the item-specific gaps in the table remain to be established. Phase 17 and
production enablement remain unauthorized.
