# Phase 16 owner review

## Decision

The final isolated backend regression and internal verification passed.
Production release remains blocked. Disabled operations remain separately gated
and are not classified as complete production capabilities. Phase 17 was not started.

The [roadmap](implementation-roadmap.md) contains the implementation detail.
The [verification record](isolated-environment-verification.md) links the final
JUnit results, source manifest, schema evidence and historical failures.

## BL-01–BL-19 disposition

Backend status covers the authorized implementation scope. Runtime evidence
uses disposable MySQL, Redis and fake providers. Production evidence listed
below is still required. Consumer contracts describe adoption needs where
runtime evidence is unavailable.

| BL | Backend implementation | Unit and feature verification | Independent runtime verification | Consumer compatibility | Operational enablement | Production release evidence required | Remaining blockers |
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

## Remaining boundaries

- Independent acceptance/publication, reward restoration/tier archive and QR settlement/location archive races passed.
- Financial grant inventory and wallet separation have feature coverage. Further independent grant combinations and deployed permission inventories remain unverified.
- Partial provisioning seed uncertainty was simulated in a feature test. The migration interruption used a separate worker process.
- Identity cleanup failure preserves committed files and emits a redacted warning. Private operator reconciliation remains necessary.
- Historical legal images without recorded checksums cannot be verified or republished from unverified evidence.
- Real purge, destructive provisioning rebuild, live re-tier, real impersonation, paid provider tests, production OTP test mode, real maintenance and run-all remain gated. Unapproved media origins and retention-based deletion remain prohibited.
- The synthetic receipt adapter does not establish real provider delivery. Transport adoption, signed provider contracts, budgets, credentials, deployed CSP and storage/backup evidence require separate review.

## Consumer evidence

Local read-only inspection covered Central Vue, React Central, the available
tenant dashboard and the Pinlon bill-cancel form. See the
[compatibility matrix](api-compatibility-matrix.md) for the observed callers.
Separate Pinlon and Aryu staff application repositories, mobile application
repositories, external POS integrations and deployed provider evidence were
unavailable. No consumer deployment or production adoption was verified.

## Verification

The [full](evidence/full-pest.xml) run recorded 2,038 tests, 12,427 assertions,
zero failures, zero errors and 15 skips in 1,043.800938 seconds.
The [focused](evidence/focused-pest.xml) run recorded 327 tests, 4,471 assertions,
zero failures, zero errors and zero skips in 286.760538 seconds.
The [HTTP](evidence/http-smoke.xml) run recorded 122 cases and zero failures.
The [source manifest](final-source.sha256) identifies the common snapshot.
The [effective schema](effective-schema-final.json) records the fresh and
upgraded schemas and preserved synthetic identities.

Pint, PHP syntax, exact-lock installation, Composer validation, OpenAPI grouping,
YAML parsing and operation reconciliation passed. OpenAPI exports reported
160 Central and 228 tenant warnings. The full run reported 68 PHPUnit
deprecations. The 15 skips cover disabled point-payment and POS scan list/detail
routes. The six previously skipped attachment tests now run against the
registered route.

No shared database, real provider, infrastructure or frontend application was
changed. No commit, push or deployment was performed.
