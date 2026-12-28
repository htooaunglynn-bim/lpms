# Phase 16 — Backend current state

Snapshot date: 2026-12-19. Backend revision inspected: `b5f4bf009c718a69dd810fd1895baaf8a27d09fc`. The checkout already contained an unrelated edit to `progress.md`; it was preserved. This is source inspection and planning, not an implementation report.

## Phase 15 frontend disposition

Phase 15 is conditionally accepted within frontend stabilization scope. The actual [final verification report](../../../loyalty-central-dashboard-vue-migration/reports/phase-15/final-verification-report.md) records the final `npm run check` as passing lint, formatting, type checking, build, 195 unit tests in 27 files, and 444 Playwright project cases across development and production preview. The focused Phase 15 evidence run passed six cases across both projects and captured 36 screenshots. No checks were skipped in the completed runs. Earlier failed/interrupted attempts and their corrections are recorded in that report; they are not open failures after the completed reruns.

| Measure | Phase 14 accepted baseline | Phase 15 final | Change |
| --- | ---: | ---: | ---: |
| Initial JavaScript | 478.58 kB / 146.28 kB gzip | 478.79 kB / 146.40 kB gzip | +0.21 / +0.12 kB |
| Initial CSS | 25.50 kB / 6.25 kB gzip | 25.89 kB / 6.35 kB gzip | +0.39 / +0.10 kB |
| Vite dynamic-import warnings | 2 | 0 | 2 removed |

These are local Vite build estimates. No Vite dynamic-import warnings remained. Manual VoiceOver/NVDA and screen-reader table navigation, zoom and real-device touch testing remain open; therefore no accessibility conformance claim is established. Live API compatibility, backend authorization, provider receipt and production delivery remain unverified. The standalone offline demo is discontinued; Help and Documentation remains excluded. Source: Phase 15 [performance review](../../../loyalty-central-dashboard-vue-migration/reports/phase-15/performance-review.md), [accessibility review](../../../loyalty-central-dashboard-vue-migration/reports/phase-15/accessibility-review.md), and final verification report.

## Runtime architecture verified from source

- `composer.json` requires PHP `^8.4`, Laravel `^12.0`, Sanctum `^4.0`, Horizon `^5.0`, stancl/tenancy `^3.10`, Spatie Permission `^7.0`, Scramble `^0.13.17`, and Laravel Auditing `^14.0`. Exact installed versions are lockfile data and must be read from the relevant package records before implementation.
- `config/tenancy.php` configures database, cache, filesystem, queue and display-timezone tenancy bootstrappers; tenant databases are separate. Tenant routes resolve the tenant by host; Central routes use `central.domain`, Sanctum, `central.admin`, permission middleware and, for tenant writes, `RequireCentralTenantChange` (`routes/central.php`). Central models use central connections.
- `config/cache.php` and `config/queue.php` default to database drivers; environment may select Redis. Re-tier uses Cache directly. The architecture guide describes Redis/Horizon in the shared deployment, but deployed cache/queue topology and lock guarantees are not verified by source alone.
- Tenancy-aware queued work is supported by the configured queue bootstrapper. `ProvisionTenant` creates/migrates/seeds tenant databases. Local and S3-compatible storage are configurable (`config/filesystems.php`). Actual production disks, backup policy, CSP and provider credentials are not inspected here.
- Authentication is separated: central admins and staff use email/password and Sanctum; customers use OTP then Sanctum; LPMS integrations use tenant-scoped bearer tokens. Tenant feature/permission checks and backend route middleware remain authoritative.
- Existing audit/change infrastructure includes `CentralAuditLogger`, `TenantContentWriter`, `RequireCentralTenantChange`, Laravel Auditing and activity logs. These systems do not themselves provide a general durable Central operation registry or prove external delivery. There are domain-specific idempotency mechanisms that must be preserved: `tenant_profile_idempotency` scopes key by target, actor, operation and key, stores request hash/state/result, and expires completed entries after 24 hours; `WalletService` uses transaction `reference` as the wallet write replay key. No generic central operation registry was found in migration sources.
- Central API is versioned at `/api/central/v1`; tenant surfaces include Staff, Customer and LPMS audiences. `docs/api-contract/endpoints.md` and `docs/api-documentation.yaml` are the maintained route/OpenAPI records.

## Verified high-risk behaviors

These source findings agree with the existing Phase 15 backlog and Phase 14 contract reviews. They are current source facts, not claims about a deployed environment.

| Existing ID | Current source behavior | Planning consequence |
| --- | --- | --- |
| BL-01 | `TenantRoleService::delete` checks primary `users_count`; `restore` restores the same soft-deleted role with retained permissions and does not inspect protected names, retained secondary pivots or financial separation. | Add server-side dependency/eligibility policy; restoration can restore access. |
| BL-02 | Financial request/approval separation is enforced in specific permission helpers and wallet domains, but role lifecycle/reuse paths need a complete common invariant. | Inventory every grant path and reject forbidden combinations at the backend. |
| BL-03 | Central administrator deletion checks self and last-super but not equivalent elevated-target authority; `CentralRoleService::restore` does not repeat sensitive-permission checks. | Enforce actor-to-target and restore policy in service layer. |
| BL-04 | `CentralAdminController::destroy` counts super admins before deletion; update may demote a super admin without the same last-super invariant. These checks are not serialized together. | Serialize all effective-super reductions and return a stable conflict. |
| BL-05 | Password change revokes other tokens; administrator deletion does not explicitly revoke token rows. Role and access changes do not establish consistent session revocation semantics. | Define and implement a shared revocation/revalidation contract. |
| BL-06 | `TenantContentWriter` records a change/audit context. This is not durable idempotency or a status API. Browser mutation holds do not survive reload. | Add operation identity and reconciliation only where needed; do not blindly create a generic framework. |
| BL-07 | `TenantConfigService::deleteTier` checks current memberships then deletes; complete historical and audience dependency policy is absent. | Preview and recheck dependencies atomically; archival may be safer. |
| BL-08 | `TenantLocationController::destroy` checks tenant ownership and deletes, without a full reference preview/check. | Inventory references; atomically enforce eligibility or archive. |
| BL-09 | Re-tier state and active-run guard use cache; job runs once and updates members in chunks. Cache TTL is 24h for status and 900s for the active guard; earlier chunks can persist on failure. | Durable run record, checkpoints and idempotent chunk behavior; no rollback promise. |
| BL-10 | `TenantProvisioningService::retry` deletes an existing tenant database before redispatch because provisioning starts with bare `CREATE DATABASE`. | Replace destructive retry with assessed recovery; no existing DB is assumed disposable. |
| BL-11 | `TenantPurgeService::purge` requires archived tenant and exact ID, logs before destruction, drops DB, then force-deletes tenant. Partial failure can leave split state. | Backup, retention, legal hold, durable steps and tombstone policy before enablement. |
| BL-12/13 | Legal create deactivates peer documents, but update/delete/restore do not enforce one-active invariant. File replacement removes the prior stored file after saving the new file. | Owner policy and atomic publish/version retention are prerequisites. |
| BL-14 | Reward deletion rejects expired rewards; soft-delete preserves ID, tier pivot and restrictive redemption references. | Define archival/deletion eligibility without changing redemption history. |
| BL-15 | Impersonation issues a short-lived one-use tenant URL; trusted destination and end-session isolation need proof across tenant applications. | Origin allowlist, audience binding, revocation and exit contract. |
| BL-16 | OTP mode is environment constrained; test SMS path can contact a provider. | Explicit environment/provider/destination/cost policy and fake-provider tests. |
| BL-17 | Maintenance service uses named commands; `runAll` can partially complete. | Per-operation auth and durable sanitized execution state. |
| BL-18 | Media relies on configured tenant storage and current production CSP; compatibility has not been verified. | Verify allowed origins and authorized delivery; separate backend and infrastructure work. |
| BL-19 | Notification request/processing/provider acceptance/receipt are distinct; current APIs may report a send count or provider acceptance, not actual receipt. | Expose truthful delivery states and verify using an approved provider. |

## Repository and verification limits

`bim-lpms` Git HEAD is the revision above; `git status` showed only a pre-existing modification to `progress.md` before this planning work. Docker access returned `permission denied` for the configured OrbStack socket. No tests, database access, provider call, HTTP mutation, maintenance operation or destructive action was performed. Environment-resolved PHP/package versions, database schema state, queue/cache topology, storage origins, CSP and production behavior remain unverified.

For the later Stage 0 runtime results and disposable schema inventory, see [runtime baseline](runtime-baseline.md), [isolated environment verification](isolated-environment-verification.md), [schema inventory](schema-inventory.md), and [backend baseline verification](backend-baseline-verification.md). The shared project database remains uninspected.

## Source index

Primary architecture: `docs/architecture.md`, `config/tenancy.php`, `routes/central.php`, `config/cache.php`, `config/queue.php`, `config/filesystems.php`, `composer.json`. Detailed contracts: Phase 14 [role lifecycle](../../../loyalty-central-dashboard-vue-migration/reports/phase-14/tenant-role-lifecycle-contract.md), [Central access](../../../loyalty-central-dashboard-vue-migration/reports/phase-14/central-access-lifecycle-contract.md), [re-tier](../../../loyalty-central-dashboard-vue-migration/reports/phase-14/retier-execution-review.md), [legal](../../../loyalty-central-dashboard-vue-migration/reports/phase-14/legal-document-contract.md), [reward](../../../loyalty-central-dashboard-vue-migration/reports/phase-14/reward-lifecycle-contract.md), and the Phase 15 [backend backlog](../../../loyalty-central-dashboard-vue-migration/reports/phase-15/backend-implementation-backlog.md) and [release blocker register](../../../loyalty-central-dashboard-vue-migration/reports/phase-14/production-release-blockers.md).
