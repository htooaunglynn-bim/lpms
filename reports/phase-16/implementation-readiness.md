# Phase 16 — Implementation readiness assessment

The approved D-01–D-18 decisions and continuous BL-01–BL-19 authorization
are recorded in [owner decisions](owner-decisions.md). The
[implementation roadmap](implementation-roadmap.md#current-implementation-status)
keeps the current workstream dispositions.

## Readiness by gate

| Gate | Current assessment | Next evidence / blocker |
| --- | --- | --- |
| Source and Phase 15 baseline | Phase 15 accepted within documented scope: 195 unit tests, 444 browser cases, lint/format/typecheck/build passed, zero build warnings and no final skipped checks. | Manual assistive technology verification and live integration remain release risks. |
| Docker access | OrbStack Docker 29.8.2. | Verification uses the separate disposable runner. |
| Shared Compose | The shared stack is outside this verification scope. | No shared-stack dependency for the disposable tests. |
| Isolated baseline environment | Environment B used PHP 8.4.27, project-scoped MySQL/Redis volumes, an internal-only network, no host ports, test-scoped DB grants, and a blank `.env` overlay. It received only the reviewed exact-lock vendor tree. | No production/shared database, provider, shared vendor or application credential was used. Runtime differs from declared Sail PHP 8.5. |
| Database schema | Effective isolated snapshot applied 23 Central and 68 tenant migrations; captured 28 Central and 65 tenant tables with indexes, FKs, engine/collation and migration state. | Shared, UAT and production schema drift remains unknown. |
| Dependency security | Targeted, solver-verified updates retained Laravel 12 / Filament 5 and changed 44 package versions; three transitive packages were added. Fresh production and all-dependency audits retrieved complete data with one low Predis advisory and zero critical/high/medium/unspecified findings. | Network blocker is closed. Review the remaining Predis ^2.0 compatibility and deployed Redis client. Security and production release remain open until deployment verification and other P0 BL evidence are complete. |
| Cross-database operation safety | Re-tier verified tenant-local receipts and independent worker failure on both sides of the tenant commit. Provisioning preserved a populated database and recorded unknown after interrupted migration. Maintenance replay refused to repeat a synthetic handler after interruption. | Complete remaining dispatch-interruption, partial seed and adoption cases. Existing profile and wallet idempotency remain domain-scoped. |
| Internal regression | Post-BL-11 Pest passed 1,992 tests, with 21 skipped and no failures or errors. | Repeat on the final Phase 16 source and review skips. |
| Independent recovery | Independent last-super, stale bearer, reward, tier and location races exercised database effects. Re-tier, provisioning and synthetic maintenance have worker-termination evidence. Independent rate and budget races recorded one fake send each. | Complete remaining fake purge interruption and other gaps in the per-item roadmap. |
| HTTP integration | Disposable HTTP passed Central, staff and customer authentication, cross-tenant denials, POS and cancellation, historical PDF access, scoped operation lookup and synthetic signed receipt replay. | Deploy-time TLS, provider contracts and consumer interoperability require separate external evidence. |
| Policy readiness | D-01–D-18 safe defaults are approved. BL-01–BL-19 continuous implementation is authorized. | Implement in the approved dependency order, preserving the stated operational restrictions and default-deny controls. |
| Parallel Central Error Tracking V2 | Existing Phase 0/0.1 planning entries remain unauthorized and preserved. | Do not implement or expand; only coordinate privacy/diagnostic implications in shared architecture reviews. |

## Historical assessments — 2026-12-20

These entries record implementation and verification at earlier milestones.
The current readiness gates are in the table above.

### First implementation rework — 2026-12-20

Focused isolated verification passed 51 tests / 252 assertions. It covers
Central durable operations and actor-scoped key lookup, re-tier durable plans,
the Redis queue worker/duplicate delivery path, tenant-local effect receipts,
legal PDF history/checksums and existing staff legal flows. Re-tier real
execution defaults off and recovery rechecks the gate. This evidence does not
replace a fresh full suite or independent worker crash/restart, concurrent
connection, storage failure, disposable live HTTP, provider or consumer tests.

This is the authorized sequencing. Required exit checks are implementation evidence, not individual owner review gates. Do not invent unresolved runtime allowlist, retention, backup, origin or provider values; keep those capabilities disabled until their approved defaults can be enforced safely.

### Historical environment and release blockers

1. Missing checked-in/documented `compose.local.yaml`; shared Sail app is not running.
2. Corrected full Pest passed. The earlier 41 failures were from a stale vendor tree. JUnit XML and complete console output remain in private temporary storage; the retained workspace report records counts and skip groups.
3. The disposable test runtime uses the available PHP 8.4 image rather than Sail 8.5.
4. Production DB engine, resulting schema drift, Redis/queue topology, storage/CSP, backups and provider receipt contracts are unknown.
5. Targeted Composer remediation cleared all critical/high findings. One low Predis advisory remains under the ^2.0 constraint; see the Stage 0.2 report and preserved JSON. The application defaults to phpredis, but the deployed client is unverified.
6. Production DB engine/schema drift, deployed CSP, backup, provider receipt and live consumer compatibility remain unverified; keep release blocked where evidence is required.
7. The live-tenant HTTP scripts `e2e-api-full.sh` and `e2e-bill-cancel.sh` were not run. Their documented workflows require a reachable seeded tenant and credentials/tokens; the isolated CLI test stack intentionally has no published HTTP port or live credentials. No external host or provider was contacted.

### Remediated-code verification — 2026-12-20

Fresh full Pest against the remediated 220-package exact lock passed 1,973
tests, skipped 21, with 11,854 assertions (1,994 total), 0 failures/errors,
749.09 seconds. Pint passed 1,037 files; PHP syntax passed 1,034 files;
OpenAPI grouping passed 12 tests / 2,371 assertions. Focused tier lifecycle and
OpenAPI checks passed 52 tests / 2,626 assertions. The suite emitted 68
pre-existing PHPUnit doc-comment metadata deprecations and a PHPUnit result
cache warning because the source mount was read-only. A standalone OpenAPI
export used the temporary 512 MB limit; the route-specific export succeeded
with one expected missing `tenants` schema warning. The checked-in OpenAPI YAML
parses with the new route present.


### Earlier consolidated disposition — 2026-12-20

The final source, including the location dependency/archive route, JSON tier
policy reference, expired reward soft archive and the exact remediated lock,
passed isolated Pest: 1,975 passed, 21 skipped, 11,890 assertions, 0
failures/errors (1,996 total; 733.36 seconds). Focused changed-flow/OpenAPI
rerun after a test-import cleanup passed 65 tests / 2,755 assertions. Pint
passed 1,037 files; PHP syntax passed 979 app/routes/tests/migration files;
OpenAPI grouping and YAML parse passed; `git diff --check` passed. The 21
existing skips are 5 Mobile Point Payment, 10 POS Scan List and 6 Report
Attachment Download. PHPUnit emitted 68 existing metadata deprecations and a
read-only result-cache warning.

BL-01–05 are partially implemented through retained-assignment previews,
permission boundary helpers, Central sensitive-target guards, a serialized
last-super invariant and transactional token revocation. Independent
multi-process last-super tests, unsafe-existing-assignment inventory and
stale-token request checks across deployed workers remain open. BL-06 is not
implemented. BL-07 and BL-08 have dependency previews and protective mutation
checks, but JSON/reference-writer concurrency, full schema inventory and
consumer behavior are not proven. BL-09 execution and BL-17 run-all remain
default-deny; BL-10 preserves an existing partial DB but has no durable recovery
plan. BL-11 purge remains default-deny. BL-12 has no complete explicit
publish/supersede state machine or immutable accepted version; BL-13 has no
retained file-version store. BL-14 expired reward soft archive is covered in
isolation with history retained. BL-15 has a 60-second one-use Stancl token but
no verified exact origin registry, tenant termination/revocation or consumer
integration. BL-16 denies OTP test mode in production but lacks approved
destination/rate/cost/deduplication/unknown-outcome controls. BL-18 media
storage is tenant-scoped, while deployed delivery origin/CSP and private-access
policy are unverified. BL-19 provider acceptance and delivery receipt are not
equivalent; callback authenticity, deduplication, ordering and receipt evidence
remain unverified. The canonical backlog records each item's category and
Phase 17 consumer requirements.

Composer audit evidence remains the fresh Stage 0.2 pair: one low Predis
advisory in each report, zero higher/unspecified findings. Predis 2.4.1 is
within root `^2.0`; advisory `PKSA-b567-hr8h-6y87` / `GHSA-8hxw-46gv-qcm9`
is fixed in 3.7.1, outside that constraint. Source's `phpredis` default,
Laravel Redis manager, Horizon's Redis integration, database cache/queue
defaults and disabled tenancy Redis bootstrapper were reviewed. The active
deployment's Redis client/topology is unknown. No broad dependency update or
major Predis change was attempted.

Distributed correctness was not verified by this run: test configuration
uses array cache and sync queue. No independent connection/process stress,
Redis lock test, worker crash/restart, cache loss, durable queue recovery or
cross-database commit-boundary test ran. No storage failure drill or disposable
HTTP integration fixture was completed. The documented live scripts default
to the external Pinlon host and require credentials/OTP; no such script was
run. No shared/UAT/production database, provider, frontend application or
production infrastructure was accessed. Production readiness remains blocked.

## Current rework — 2026-12-20

The post-format focused isolated suite passed **115 tests / 2,913 assertions**.
BL-01 now previews direct as well as role-based retained grants and binds
restoration to an inventory revision; Central admin/role writes refresh actor
authority under the serialized lock. BL-10 has a read-only revisioned recovery
assessment, durable recovery plan/step records and a nondestructive Redis-worker
resume test preserving existing tenant data. BL-17 has default-deny individual
command execution with durable scoped replay and sanitized outcomes; run-all
and real commands remain disabled. BL-06/09/12/13 are implemented as described
in the rework progress entry, with wider concurrency and failure-boundary
verification still open.

This result does not complete BL-01–BL-19. Missing production values remain
operational gates, not reasons to omit synthetic-testable backend contracts.
No production or shared service was used.

### BL-11 purge foundation — 2026-12-20

BL-11 now has additive verified-backup evidence, plan, approval and tombstone
tables; a read-only blocker assessment; revision-bound ordered plans; and
two-person reasoned approval with requester separation. Focused isolated purge
and access verification passed **21 / 61 assertions**. Actual destructive
execution remains explicitly disabled; no backup provider populates evidence
in production. Concurrent approval races, interrupted destructive-step
reconciliation and backup evidence ingestion integration remain open.

### Recorded post-BL-11 regression — 2026-12-20

After the BL-11 addition, full isolated Pest passed **1,992 tests / 21 skipped /
12,078 assertions / 0 failures or errors** (2,013 total, 746.24 seconds).
Focused purge/access verification passed **21 tests / 61 assertions**. Pint
passed **1,061 files** and PHP syntax passed **1,003 files**. Composer manifest
validation passed. Preserved fresh Stage 0.2 production and all-dependency
audits each contain one low Predis advisory and zero critical/high/medium/
unspecified advisories. Predis 2.4.1 remains within root `^2.0`; the advisory
fixed version 3.7.1 is outside that constraint. The deployed Redis client and
topology remain unknown. The OpenAPI export contains the new purge routes but
reported two schema inspection warnings because `tenants` and
`tenant_purge_plans` were unavailable in its export context. OpenAPI grouping
tests passed as part of full Pest. Existing skip groups remain Mobile Point
Payment (5), POS Scan List (10) and Report Attachment Download (6).

Current BL-01–BL-19 per-item disposition is the table in
`implementation-roadmap.md`; this review and the appended progress record
supersede the earlier pre-rework matrix. None of the incomplete or restricted
items is claimed complete. The recorded December 20 post-BL-11 suite used test configuration that
does not prove independent process/database concurrency, worker crash/restart,
cache-loss recovery, storage-failure recovery, disposable HTTP boundaries or
provider callback behavior. Production release remains blocked pending those
tests, deployed environment evidence, and required consumer integration.

### Current continuation — 2026-12-20

The [roadmap](implementation-roadmap.md) contains the current per-item
disposition. The corrected re-tier flow checks policy fingerprints at each
chunk and reloads actor authority on recovery. Archived tier targets cannot
be republished or restored. Legal image downloads require tenant policy
permission and verified retained bytes. The [verification record](isolated-environment-verification.md)
distinguishes earlier runs from current-source evidence. Production release
and Phase 17 remain unapproved.


## Final-source disposition

The [owner review](owner-review.md) and [verification record](isolated-environment-verification.md)
record the final isolated results. Full Pest passed 2,023 tests with 15 intentional
skips. The changed-domain suite passed 327 tests. Disposable HTTP passed 122
cases. Backend safeguards were verified within the synthetic scope.

Production readiness remains blocked by deployment-specific evidence, consumer
adoption, approved operational values and separately authorized real operations.
Private cleanup failures require restricted operator reconciliation. QR settlement versus location archive passed with safe replay.
Phase 17 remains unauthorized.
