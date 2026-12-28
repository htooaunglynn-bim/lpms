# Phase 16 — Consolidated backend implementation plan

## Owner review summary

Phase 15 frontend stabilization is conditionally accepted. It passed 195 unit tests, lint, formatting, type checking, production build and 444 browser cases across development and production preview; the final run had no skips. JavaScript was 478.79 kB / 146.40 kB gzip and CSS 25.89 kB / 6.35 kB gzip, with no Vite dynamic-import warnings. Accessibility remains partially verified: manual VoiceOver/NVDA, screen-reader table navigation, zoom and real-device touch testing are open. Live API compatibility, production authorization, provider receipt, media/CSP compatibility and production readiness remain unestablished.

The backend source confirms the main production limits: role restoration can reactivate retained grants without dependency checks; Central elevated-target and concurrent last-super protections are incomplete; session invalidation is inconsistent; cache-backed re-tier can leave partial work without durable reconciliation; provisioning retry drops an existing database; purge has a split destructive sequence; legal publication and file replacement lack a durable version lifecycle; expired reward history requires retention policy; impersonation and OTP/provider safeguards need deployment evidence; maintenance may partially complete; production media and actual notification receipt are unverified. Existing Phase 15 BL-01–BL-19 are carried forward unchanged in identifier and reconciled in the [architecture plan](backend-architecture-plan.md).

## Proposed architecture and priority

Use operation-specific durable run records only where execution is asynchronous, destructive or cannot be reconstructed safely. Keep Central records in Central storage, tenant business data in its tenant database, and use a recoverable dispatch/outbox boundary where cross-database transactions cannot be atomic. Recheck tenant, actor, feature, permission, resource state and operation eligibility at commit. Use durable constraints/locks for correctness, not expiring cache alone. Make queue chunks idempotent and expose sanitized status. Preserve current routes/envelopes during additive transition and keep business effects separate from audit, notification processing and provider delivery.

Implementation order: (1) baseline and decisions; (2) role/financial/Central access/session invariants BL-01–05; (3) scoped mutation reconciliation BL-06; (4) tier/location/legal/reward dependency and lifecycle BL-07/08/12/14; (5) durable re-tier/provisioning/maintenance BL-09/10/17; (6) purge safeguards BL-11; (7) impersonation and OTP/SMS controls BL-15/16; (8) legal file retention, media/CSP and notification receipt BL-13/18/19; (9) cross-client regression and release review.

## API and consumer implications

Central Vue and React Central need additive eligibility previews, durable operation status and explicit conflict/session outcomes. Tenant web must display retained role assignments, archived dependencies, legal versions and session exit. Mobile/customer clients must resolve immutable policy versions and retain existing OTP behavior outside approved test environments. POS and LPMS must retain existing tenant-scoped token, bill/reference and financial contracts. No API routes in this plan are asserted to exist; proposed operations need review before contracts are frozen. Maintain old response envelopes and identifiers, update Scramble endpoint grouping/index/snapshot, and avoid changing wallet or point semantics.

## Migration and security implications

Likely additive Central tables: scoped operation records; durable re-tier run/checkpoint; provisioning recovery steps; purge plan/tombstone; maintenance run/steps; impersonation nonce/audit; optionally serialized super-admin invariant. Legal document version/file records may live in the tenant DB. All are proposals pending actual schema/engine inspection. Never replace existing UUIDs or backfill uncertain relationships automatically. Add nullable structures before enforcement; verify drift and counts in isolated environment; backfill deterministic data only; enable server policy before client actions.

Principal risks are privilege reactivation, financial permission overlap, last-admin lockout, token survival after access loss, cross-tenant status leakage, duplicate queue effects, partial re-tier, data loss during retry/purge, legal consent ambiguity, provider cost/OTP bypass, and media exposure under a mismatched CSP. Required controls and recovery steps are in [security-hardening-plan.md](security-hardening-plan.md) and [operational-recovery-plan.md](operational-recovery-plan.md).

## Decisions, tests and release blockers

The owner approved the recommended safe defaults for D-01–D-18 on 2026-12-20. These recorded choices govern BL-01–BL-19 implementation; do not ask the owner to approve them again. Keep execution default-deny until each approved allowlist, backup, retention, origin or provider prerequisite can be enforced.

The regression plan requires unit, feature, database concurrency, queue failure, storage failure, API contract and consumer compatibility tests in isolated disposable environments. Stage 0 reported 1,919 passed, 41 failed, 21 skipped and 10,570 assertions in 672.26 seconds. Stage 0.1 found vendor drift: 217 packages were locked, while the existing vendor metadata contained 212 packages, with eight locked packages missing and three unexpected packages installed. A fresh locked install in an isolated copy passed platform checks; dependency-sensitive regression checks passed 62 tests and 3,615 assertions. Corrected pre-remediation exact-lock full Pest passed 1,960 tests, skipped 21, with 11,808 assertions; effective isolated schemas and full DDL/index evidence are captured. On the remediated 220-package exact lock and current BL-07 code, the fresh isolated full Pest passed 1,973 tests, skipped 21, with 11,854 assertions; Pint passed 1,037 files, PHP syntax passed 1,034 files and OpenAPI grouping passed 12 tests / 2,371 assertions. Focused tier lifecycle/OpenAPI checks passed 52 tests / 2,626 assertions. Targeted security updates resolved all critical/high production findings; fresh production/all-dependency audits each contain one low Predis advisory and no other findings. See the dependency report and full sanitized JSON. Keep historical Stage 0 results intact; do not reset or reseed shared databases.

## Existing release register reconciliation

The Phase 14 [production blocker register](../../../loyalty-central-dashboard-vue-migration/reports/phase-14/production-release-blockers.md) remains open. Existing BL-01–BL-19 address each listed item: media BL-18; live API/isolation through QA; notification BL-19; tenant roles BL-01/02; Central access BL-03/04/05; tier BL-07; legal lifecycle BL-12/13; re-tier BL-09; location BL-08; purge BL-11; provisioning BL-10; impersonation BL-15; OTP/SMS BL-16; maintenance BL-17; reward BL-14; unknown writes BL-06; token cleanup BL-05. No duplicate backlog entries were created. Production release remains blocked until required backend enforcement and separately authorized live integration/provider evidence are complete.

## Authorization boundary

The owner authorized continuous Laravel implementation of BL-01–BL-19 and targeted compatible dependency remediation on 2026-12-20; individual stage review gates are removed. This authorization does not cover shared or production database operations, live destructive actions, real provider calls, production infrastructure/security-header changes, commits, pushes or deployment. Do not begin Phase 17. BL-07 remains partially open pending complete reference inventory, cross-client compatibility and deployed-schema review; BL-06, BL-08/09/10/11/12/13/14/15/16/17/18/19 still have implementation or operational evidence gaps described in the readiness report.


## Final Phase 16 stop review — 2026-12-20

Final isolated regression passed 1,975 tests, skipped 21, and recorded 11,890
assertions; Pint passed 1,037 files; PHP syntax passed 979 application,
route, test and migration files; OpenAPI grouping, YAML parsing and diff checks
passed. The focused changed-flow rerun passed 65 tests / 2,755 assertions.
Review the current disposition matrix in `implementation-roadmap.md` and
`implementation-readiness.md`; the original baseline counts above remain
historical and are not substituted for final source verification.

Read-only compatibility review found the React Central code still models
re-tier apply as queued and does not consume the new tier/location dependency
preview contracts. The Vue Central loyalty page explicitly leaves tier deletion
unavailable pending dependency evidence; its backend adapter has no location
preview consumer. Tenant Dashboard V2 is in its Phase 3 authentication-only
scope and has no business workflow to integrate. The expected legacy
`dashboard/` and `aryu-dashboard/` directories are absent from this workspace;
mobile/POS client repositories were not present. Existing customer/mobile/POS
backend contracts were left unchanged. Phase 17 integration should adapt to
safe conflict/archive outcomes, preserve UUID and numeric identity/history,
handle a disabled re-tier `409`, consume legal document/file version history,
and render provider receipt as unknown until actually confirmed. These are
requirements only; no frontend source was edited and Phase 17 did not begin.

No disposable HTTP host/tenant fixture or worker-level distributed test was
available in the isolated stack. `e2e-api-full.sh` and `e2e-bill-cancel.sh`
default to the external Pinlon hostname and accept credentials, so they were
not run. Production DB schema, active Redis client, storage/CSP, backups,
trusted tenant origins and provider receipt contracts remain unverified.
