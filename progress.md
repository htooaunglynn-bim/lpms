# Project: BIM-LPMS-BACKEND
History before 2026-12-20: docs/archive/progress-2026-12-20.md (read only if asked)
## Goal
Hospital loyalty SaaS (Myanmar), database-per-tenant. Keep contracts and verification current.
## Status
- [x] Phase 16 source work BL-01..19 partial (2026-12-20); see reports/phase-16/implementation-readiness.md
- [ ] Full isolated Pest: 45 environment failures; e2e scripts remain MANUAL-PENDING
- [ ] UAT/production deployment: UNVERIFIED
## Current task + next step
2026-12-24 · Aryu template and local aryu-local customers.below_age_limit = 0 for mobile and staff primary creation. Updated both guides. Existing remote tenants require separate configuration.
PASS focused Pest 2/24 after spacing OTP attempts in test time, syntax, Pint, guide JSON and local age GETs (Aryu 0, Pinlon 16). MANUAL-PENDING full suite and E2E.
2026-12-24 · [Aryu opt-in endpoints](docs/aryu-endpoint-implementation-plan.md#implementation-record) · MANUAL-PENDING. Nine routes, eight default-off switches, additive tenant migrations, OpenAPI. No shared migration or activation.
PASS Pinlon 136/15 skipped, OpenAPI grouping + isolation 25. Later mixed run 63 passed/8 parser failures during edits. Stable grouping + wallet rerun 22 passed. Syntax/Pint 41 and changed app PHPStan clean. Repository PHPStan still fails. Pending owner full suite, E2E, trusted adapter and recovery verification.
2026-12-22 · Central-only tenant promotional type assignments, revision checks, audit, opt-in notice, linked reads/writes and reconciliation. Migration preserves existing pairs. New pairs default off.
PASS scripts/pest-isolated.sh targeted Central, staff, customer, concurrency and OpenAPI 21/2755 after fixing keyed collection filtering, distinct auth fixtures and operation count. PHP syntax and Sail Pint --dirty --test passed 13 files. YAML parsed.
MANUAL-PENDING shared migration, full Pest and deployed E2E. Local missing SVG sanitizer still affects SVG creation and default seed tests. No release or shared data changes.
## Decisions
- 2026-12-07: Pest uses bim_lpms_central_test + test_ tenant DBs.
- API docs keep exactly 4 sections: Central, LPMS, Staff, Customer.
## Known issues
- Predis advisory PKSA-b567-hr8h-6y87 (low), deployed Redis client unverified.
- 21 existing Pest skips. Live E2E needs a seeded tenant.
### Phase 16 continuation — 2026-12-20
MANUAL-PENDING. Added a multi-chunk re-tier recovery regression and corrected synthetic phone fixtures after an HTTP validation failure. Full, focused and disposable HTTP verification were started separately. See `reports/phase-16/isolated-environment-verification.md` for source-snapshot limitations. Phase 16 remains open.
## Phase 16 final-source verification — 2026-12-20
Completed the authorized backend continuation and isolated verification described
in the [owner review](reports/phase-16/owner-review.md). Full Pest passed 2,023
tests with 15 intentional skips. Changed-domain Pest passed 327 tests.
Disposable HTTP passed 122 cases. Schema, exact-lock, Pint, syntax, OpenAPI,
Composer and diff checks were completed. The [verification record](reports/phase-16/isolated-environment-verification.md)
contains exact counts, durations, limitations and historical failures.
Production remains blocked. Real purge, destructive rebuild, live re-tier,
real impersonation, paid providers, production OTP test mode, real maintenance,
unapproved media origins and retention deletion remain gated. Phase 17 was not started.
[Redis test and CI verification history](docs/archive/progress-redis-2026-12-20.md)
### TD-BE — 2026-12-21 · MANUAL-PENDING
UAT remains on hold pending hosted CI, owner review and live preflight. Historical accepted evidence: Yangon 2,067 passed / 15 skipped; HTTP 122; UTC focused 39. D-18 unchanged; no shared Redis flush after the recorded incident.
### TD scheduled qualification verification — 2026-12-22
Local Sail setup completed with persistent volumes retained. Current isolated Yangon focused run: 35 passed, 4 environment/tooling failures (three missing `Cknow\\Money\\Money` dependency; one unsupported Pest option), 337 assertions. No product failure established; see `docs/tier-downgrade/scheduled-qualification/owner-review.md` and test evidence. UAT not changed.
### API-DOC — 2026-12-21 — IMPLEMENTED
Added host-scoped Scramble generation, fail-closed docs middleware, tenant component pruning and no-store responses. Central 214 and tenant 307 canonical operations match exactly; focused OpenAPI/POS, syntax, full Pint (1,117 files), cache and diff checks passed.
Full isolated Pest: 2,033 passed, 15 skipped, 45 failed from missing or mismatched existing vendor packages and command metadata. No dependencies changed; UAT deploy remains pending owner review.
### Local Docker setup for Central Vue integration — 2026-12-21
At owner request, started the existing Compose app/MySQL/Redis with persistent volumes retained; rebuilt the checked-in app image after supplying local UID/GID defaults. Owner authorized local migrations. `artisan migrate` applied all 15 pending migrations (7 older plus 8 latest); follow-up status showed 38 ran, 0 pending. No reset/reseed was run. A separate random disposable Phase 16 verification project passed HTTP smoke and was cleaned up; no Laravel source changed.

### PC-BE-01–12 · 2026-12-21 · [Owner review](reports/promotional-types/owner-review.md)
Global types, tenant reconciliation, v1 compatibility and media lifecycle. PASS focused, 42 HTTP, Vue integration, syntax and Pint.
Full isolated 2,083 passed, 15 skipped, 2 snapshot-copy errors. OpenAPI rerun with snapshot 29 passed. MANUAL-PENDING owner review, deployed clients, mapping and media.
2026-12-21 · PC-BE-02/04/06 Central defaults, 43 sanitized SVGs, deletion receipts, repair and visibility review.
PASS isolated Pest --filter=PromotionalContent 36 tests/589 assertions, 68 deprecations. Pint, PHP syntax and 602 gallery previews passed.
MANUAL-PENDING owner artwork and deployed media review. See docs/promotional-defaults.md and reports/promotional-types/owner-review.md.

2026-12-21 · Customer promotional content GET moved outside customer authentication. Tenant host and visibility scope remain. Tests not run.

2026-12-23 · TD-REC-01–09 implemented with tenant guard, atomic effect, receipt, status and audited recovery. See docs/tier-downgrade-reconciliation/owner-review.md.
PASS focused Tier, migrations, wallet, CLI, isolated crash, lost HTTP response and contention. MANUAL-PENDING release preflight, security advisories, Phase 17, D-18 and UAT.
Earlier full Pest 2,102 passed, 15 skipped, 68 deprecations. Initial Pint FAIL corrected. Final focused PASS 82 tests / 3,391 assertions, Pint and both exports.
2026-12-24 · Global Profile publishes emails and is_visible for visible contacts. Updated mobile/staff guides, API contract, Scramble, YAML and regression coverage. Owner verified Pinlon UAT publication 1 before this change.
PASS local SQLite in-memory service checks (5 baseline, 8 publication checks), PHP syntax, targeted Pint, OpenAPI schemas, guide JSON and links. No Pest or E2E per request. New code not deployed or verified via HTTP.

2026-12-25 · Local Docker setup: added ignored demo env and local Compose overlay; configured the separate root-only tenant-manager connection from TENANCY_DB_*.
PASS central and tenant migrations/seeds (Pinlon + Aryu), demo staff and reviewer customers; central health and tenant host routing; central/tenant admin login smoke checks returned HTTP 200.


## 2026-12-26 09:40 +0630 · Project governance · GOV-BE-01

**READY FOR HUMAN REVIEW** — Owner request “LPMS — Mandatory Project Agent Governance and Incremental Development Policy”, §§1 and 14. Scope limited to project instructions, developer documentation and progress.

- Updated AGENTS.md, CLAUDE.md, README.md, docs/local-development.md, docs/laravel-conventions.md, docs/review-checklist.md and progress.md. Moved Laravel and Scramble guidance into repository documentation and retained correction and refund rules. Per-task preflight replaces session-only checks. Full Pest, E2E and seeded verification stay human-run. Earlier disposable Sail instructions, automatic checkpoint commits and abbreviated progress limits are superseded. Preserve all recorded Phase 16 decisions and prior verification evidence.
- Preserved UUIDs, tenant and credential isolation, backend authority, exact ledger and review rules, independent expiry, tier policy, uncertain mutation and notification safeguards.
- Documentation checks passed for 61 local link references, Markdown fences, matching pinned Compose function, shell syntax, approval and reporting clauses, prior progress preservation and Git whitespace. No failed documentation checks. Application tests, live integration and environment changes excluded from this documentation step.
- Limits and risks — The private overlay and configuration must be located on each machine. Verify Sail target and schema cleanup before any runner use.
- Next proposed action is human review of these instructions for standalone use, consistent gates and accurate test ownership. Explicit acceptance required. No feature or subsequent implementation step approved.


## 2026-12-26 09:59 +0630 · Project governance · Documentation correction

[AGENTS.md](AGENTS.md#shared-project-history) and [README.md](README.md#recording-changes) clarify the format introduced in GOV-BE-01. Each approved change now requires a same-task history entry and relevant guide update so readers can trace implementation independently of planning and approval decisions. Existing approval gates, business rules, APIs and database structures are unchanged.

Verified local links and preservation of prior entries. Documentation only. Application behavior was not retested.

## 2026-12-28 · Staff financial permission discovery · AFD-01

Added optional `data.financial_permissions` in `PermissionResourceController` for the exact Aryu UAT domain configured in `config/staff-permissions.php`, matched to the resolved wallet tenant. Only the existing Aryu policy adds refund review. Preserved the seven general resources, authorization, role writes, provisioning and financial behavior. Updated [owner checks](docs/wallet-corrections.md#owner-checks-on-aryu-uat), [refund guide](docs/wallet-refund-reviews.md#access-and-api), endpoint index and OpenAPI snapshot, including the existing general level object shape. No schema or seeder changes. Deployed definitions remain unknown.

Added two cases to `PermissionResourceControllerTest`. Native PHP syntax passed for all three changed PHP files. Automated tests and runtime verification NOT RUN — owner instruction. BLOCKED for runtime evidence, MANUAL-PENDING owner UAT. No deployment or release verification.

## 2026-12-28 · AFD-01 · Frontend documentation

Updated [Aryu role editor guidance](docs/api-contract/aryu-frontend.md#financial-permissions-in-the-role-editor) with optional catalog discovery, role selection, top-level POST and PUT examples, omission behavior and Admin restrictions. Reviewed against the Staff catalog, role controller, requests and resource. Documentation only. Automated tests and runtime verification NOT RUN — owner instruction. Owner UAT remains pending.

## 2026-12-28 · Tenant provisioning · CI-01

GitLab failed during TestTenantSeeder with an unconfigured provisioning_catalog connection. TenantProvisioningService::databaseExists() now uses DB::build() to register the MySQL template configuration by name inside the existing cleanup boundary. Preserved the separate catalog read, non-MySQL fallback and connection purge. No API, schema or seeder changes. Updated [architecture](docs/architecture.md#tenancy-and-provisioning).

Git diff whitespace and source comparison checks passed. Docker, E2E and Pest excluded by request. Sail syntax, Pint and PHPStan checks were not run. BLOCKED for runtime verification pending GitLab seeding evidence.

## 2026-12-28 · Aryu Settings · Contact Support and Social Media documentation

Updated the [Aryu frontend guide](docs/api-contract/aryu-frontend.md#contact-support--global-profile) with Global Profile draft and publication rules, legacy contact compatibility, and separate promotional URL management. Recorded the earlier Aryu UAT empty profile list and verified Facebook and Viber entries. Profile creation and publication remain unverified. Reviewed Laravel routes, grants, requests and services. Six JSON examples, two relative links and Git whitespace checks passed. Documentation only. No API or schema changes, runtime tests or UAT writes in this step.

## 2026-12-28 · Hospital provisioning and financial policy retirement · AR-01–AR-09

- **AR-01 · Inventory.** Read-only local inspection found two tenants. One had an applied retired setup, 91 recorded split bills, one pending refund review, one approved correction, no handoff operations and no populated rolling deadlines. No automatic conversion, configuration overwrite, reconciliation, ledger rewrite or re-tiering. See [transition precautions](docs/architecture.md#tenancy-and-provisioning).
- **AR-02 · References.** WalletTransaction owns the existing wallet_pay_bill, invoice_bid, invoice_qr_code and pos_earn references. Correction aliases continue to resolve original postings.
- **AR-03 · Provisioning.** Removed the alternate setup from config/central-templates.php. Standard tiers, formula and settings are unchanged. Unsupported saved selections block provisioning and retry. AryuDemoSeeder skips existing tenants.
- **AR-04 · Availability and permissions.** Four wallet extensions remain unavailable independently of stored overrides. Preserved correction discovery, requester and reviewer separation, and existing wallet grants on admin reseed. New review grants are unavailable.
- **AR-05 · Wallet.** Removed the alternative settlement and handoff implementation. Preserved point_value_mmk, cash-based earnings, zero-point top-ups, ordinary refunds and [corrections](docs/wallet-corrections.md). Protected historical splits, reservations and [refund reviews](docs/wallet-refund-reviews.md) retain their evidence and independent confirmation requirements. No external settlement adapter is enabled.
- **AR-06 · Points and tiers.** Standard department formulas, configured expiry, FIFO lots, invoice and POS earning, cancellation, balance qualification and service thresholds remain. Historical splits cannot earn twice. Removed template-driven rolling scheduling. No independent rolling selector exists. Stored history remains available. See [tier rules](docs/tier-downgrade/business-rules.md).
- **AR-07 · Runtime removal.** Deleted AryuPolicy, WalletHandoff and RollingWindow. Two historical refund error codes remain compatible. No schema change.
- **AR-08 · Consumers.** Updated [Staff](docs/api-contract/aryu-frontend.md), [mobile](docs/api-contract/aryu-mobile.md), [endpoint index](docs/api-contract/endpoints.md), [OpenAPI](docs/api-documentation.yaml), feature and tier guides, fixtures and smoke scripts. The disposable wallet launcher refuses execution. Reserved routes remain unavailable.
- **AR-09 · Targeted verification.** Persistent local Sail and isolated test schemas only. Characterization initially passed 9/10 (26 assertions). First wallet run passed 39/52 (328 assertions). Restored the shared finishTier helper and refreshed stale fixture balances. Central and OpenAPI passed 29/29 (2,789 assertions), setup and stale-job checks 6/6 (32), services and APIs 112/112 (346). Expanded wallet and tier rerun passed 55/57 (503). Corrected the fully wallet-funded fixture to expect no earnings and explicitly enabled notifications for the expiry event assertion. Focused reruns passed 1/1 (18) and 1/1 (10), including one recorded downgrade. No remaining targeted Pest failures or skips. The first shell invocation consumed runner input without executing tests. Its empty, task-owned test schema was verified and cleaned up. Local aggregate ledger counts remained unchanged and the pending review retained its original and zero hold.
- Syntax and Pint passed on 50 PHP files. Git whitespace and runtime dependency searches passed. Live Scramble and the snapshot agreed on targeted wallet, POS and QR operations (427 paths). **VERIFICATION FAILED** for targeted PHPStan. The initial run identified the missing helper. After restoration and final scope updates, 26 diagnostics remained on lines unchanged from HEAD in six files. No suppression or unrelated fixes. Full suites, E2E, external providers and UAT were not exercised.

## 2026-12-28 · Unified hospital wallet policy · WP-01–WP-10

- **WP-01 · Context recovery.** Both pre-develop and feature/unified-wallet-policy point to 6405ce7. Reviewed ec177ac..6405ce7, the AR record and current source. Confirmed three retired classes deleted, no retired selectors in committed app/config, legacy 10000 fallback and cash-only bill earning. Found 35 modified and seven untracked Phase 2 files already present. Preserved them. Docker reported five running bim-lpms services. No historical tenant inspection, writes or Phase 1 suite rerun. See [handoff](docs/wallet-policy-implementation-handoff.md).
- **WP-02 · Rate resolution.** Reviewed recovered app/Services/Wallet/WalletPolicy.php and config/wallet.php. Shared inspection distinguishes installation defaults from stored rates and missing legacy settings. Syntax passed. Identified non-integral formula denominators as a conversion edge case for targeted coverage.
- **WP-03 · Migration.** Reviewed app/Console/Commands/WalletPolicyCommand.php and WalletPolicy::migrate. Tenant-scoped preview, fingerprint, transactional rename and missing rows only. Conflicts block. See docs/wallet-policy-uat.md. No historical migrations edited or operational migration run. Syntax passed, isolated tests pending.
- **WP-04 · Installation.** Reviewed TenantProvisioningService, TenantTemplateService, config/central-templates.php and SettingsSeeder. A new setup marker separates fresh settings from existing tenant reseeds. Syntax passed, provisioning tests pending.
- **WP-05 · Access.** Reviewed TenantFeatures, config/tenant-features.php, PermissionsSeeder, WalletPolicySettings and wallet:policy grant/revoke. Explicit feature opt-in, active Admin and explicit permission required. Other extensions remain unavailable. Syntax passed, authorization tests pending.
- **WP-06 · Staff and Central settings.** Reviewed partial GET/PUT, role and feature guards, settings change logs and atomic mixed writes. Added UpdateSettingsRequest rejection of misplaced flat and dotted wallet fields and a regression in WalletPolicySettingsTest. Updated Central TenantSettingController descriptions, endpoint index and YAML for stored rows, migration and deletion constraints. Controller syntax, Pint and four Central YAML checks passed. Pest pending.
- **WP-07 · Payments.** Reviewed WalletService, PointsService and FormulaEvaluator. Cash only, exact standard wallet calculation, existing minimum, effective tier once, no global formula rewrite. Adjusted WalletPolicy to keep valid non-integral or oversized formula denominators on the existing engine and block automatic conversion. Added WalletPolicyMigrationTest regression. No tenant data converted. Targeted tests pending.
- **WP-08 · Consumers.** Reviewed CustomerWalletController, Staff WalletController, WalletTransactionResource, WalletDocs and WalletExtensionDocs. Current and posted rates are separate. Historical responses use stored evidence only. Retained deprecated read-only aliases because deployed clients are unverified. OpenAPI and consumer checks pending.
- **WP-09 · Tests and contracts.** WalletPolicyMigrationTest, WalletPolicySettingsTest, WalletTest, WalletExtensionTest, AryuTenantTestCase, Central TenantConfig/TenantFeature/TenantCreateTemplate tests and ApiDocsGroupingTest cover migration, partial updates, denials, cash cases, history, provisioning and contracts. Updated docs/api-contract/{aryu-frontend,aryu-mobile,endpoints}.md, docs/api-documentation.yaml, architecture, features, Aryu endpoint plan, demo_review.json and phase16/http-smoke.php. No E2E execution. Updated docs/wallet-policy-uat.md to fail closed on preflight exceptions. Seven Bash blocks and three embedded PHP snippets passed syntax. Changed-file PHP syntax and Pint passed 34/34 after correcting one spacing issue. Git whitespace passed.
- **WP-08/09 follow-up.** The first isolated selection passed 56 tests and failed four OpenAPI checks (884 assertions overall, Scramble parser EOF during source changes). Found a separate customer receipt allowlist gap. Added optional stored rates, eligible cash, multiplier and formula to CustomerWalletController, WalletDocs, YAML and assertions in WalletTest and ApiDocsGroupingTest. Kept private notes excluded. Focused rerun pending.
- **WP-10 · VERIFICATION FAILED.** Pinned local Sail and protected synthetic schemas. Focused rerun passed 22/22 (2,510 assertions), including all four previously failing OpenAPI cases, fractional fallback, misplaced fields, scoped receipt history and standard provisioning. No skips reported. Six optional YAML fields matched. Four follow-up files passed syntax and Pint. Targeted PHPStan exited 1 with 68 findings across eight files. All matched the same messages on identical source lines in 6405ce7 samples (69 findings with current bootstrap). Initial static sample path corrected for the container mount. Four-file follow-up matched 23/23. No suppression. Git whitespace passed. See [handoff](docs/wallet-policy-implementation-handoff.md) and [human rollout guide](docs/wallet-policy-uat.md). No full suites, E2E, real providers, shared tenant migration, deployment or UAT access. Deployed-client verification remains open.
