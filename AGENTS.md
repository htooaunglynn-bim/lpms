# LPMS backend · Laravel

## Mandatory workflow for developers and agents · 2026-12-26

This file is the canonical project entry point. Start each development task with `docker info`. If Docker is stopped, immediately inform the human, request Docker or OrbStack and stop until available. Report access denial and request access without bypassing controls. Read [progress](progress.md), [Claude guidance](CLAUDE.md), applicable local instructions, current approvals and the [local runbook](docs/local-development.md). When the LPMS parent exists, also read its AGENTS.md, original workspace rules and relevant agent-memory files including business-rules.md, security.md, environment.md and workflow.md. A standalone checkout uses the local references below. Ask for missing evidence or connection details. Never guess.

### Approval gates

1. A feature request authorizes analysis and planning only. Before proposing work and again before implementation, review the request, approved requirements, owner decisions, feature docs, progress, relevant source, services, migrations, relationships, contracts, policies and regression tests. Identify affected modules, dependencies, consumers and API, data, security and compatibility impacts. Stop for human clarification if business rules conflict or evidence is insufficient.
2. Present a step-by-step plan. Split large features into small independently reviewable steps. For **each step** give an ID, objective, proposed scope and authorization boundaries, rules, files/modules, dependencies, expected behavior, acceptance criteria, tests, documentation, risks and rollback. Stop for explicit human plan approval.
3. Plan approval alone authorizes no implementation. Obtain and record explicit human approval naming the individual step and scope before editing. Implement only that step. Never batch features, start another module or phase, refactor unrelated code, upgrade dependencies or redesign outside scope. If scope is insufficient, stop and explain the change needed. Record extra work as a proposed follow-up requiring approval.
4. Verify, document and report the step, then stop for human review and fresh approval before the next step. Silence, passing checks, acceptance, prior decisions and historical continuous authorization never authorize subsequent steps. Only a new explicit owner exception naming the task can change these gates.

### Business and security boundaries

- LPMS serves multiple industries. Neither UI behavior, tenant name nor industry establishes entitlement. Verify host, identity, tenant, feature, permission, resource state and operation eligibility. Backend authorization is authoritative. Isolate tenant data, sessions, caches and jobs. Keep Central, Staff, Customer/mobile and POS credentials separate.
- Existing UUIDs are immutable across all tables. Preserve bills, references, service IDs and historical relationships. Put readable prefixes only in reference fields. Maintain exact MMK arithmetic and atomic wallet, points and balance records. Top-ups earn no points. Keep expiry policies independent and preserve prior credit dates.
- Enforce separate requester/reviewer grants across roles and forbid self-review. Preserve correction and refund rules and approved tenant upgrade/downgrade policies. Review authorization and safety explicitly for high-impact actions including purge, impersonation, re-tiering, bulk writes, credentials and providers.
- Never automatically retry or compensate for an unknown mutation outcome. Reconcile using authoritative evidence. Separate notification intent, processing, provider acceptance and delivery. Never weaken rules or security to make tests pass.
- Preserve unrelated edits. Never overwrite or revert another developer’s work. Require explicit human authorization for commits, pushes, merges, branch deletion, destructive Git actions, deployment, production infrastructure changes, production migrations and real provider contact. Keep credentials, private records and environment dumps out of tracked docs, code, logs, prompts and screenshots.

### Persistent local backend

All agents must ensure development readiness before coding. Reuse the one persistent Docker project `bim-lpms`, private configuration, key, volumes and demo data. Perform only standard nondestructive setup per the [runbook](docs/local-development.md), including starting stopped services or creating missing ones. Leave the backend running. Never create or use disposable backend stacks or substitute external environments. Never reset, truncate or reseed development databases. Verify provider isolation, runner behavior, effective database, tenant and cleanup boundaries before testing. Use protected schemas in persistent MySQL, designated synthetic tenants or scoped fixtures only.

### Verification and documentation after every step

Run applicable approved unit, feature, API contract, integration, browser, business regression, permission and tenant isolation tests plus formatting, lint, type checks and builds. Respect human-run checks. Inspect scripts first. Report unsafe or incompatible runners as blocked until reconciled. Never weaken, remove or skip tests for a pass. Record actual counts, failures, reruns, skips, blockers and unverified behavior. Failed required checks mean VERIFICATION FAILED. Missing or unsafe required evidence means BLOCKED. Stop in either case.

Update affected feature documentation in the same step. Reuse existing documents, preserve decisions and evidence and avoid duplicate guides. Maintain objective, approved requirements, rules, workflow, permissions, contracts, validation, database effects, errors, edge cases, integration dependencies, test evidence, limitations and pending decisions. Add diagrams when they clarify behavior.

### Shared project history

[progress.md](progress.md) is this repository’s canonical chronological record of implementation and changes. Before planning and again before implementing, read this AGENTS.md, the relevant feature guides, business rules and progress entries. Check current source and API contracts to verify what still works. Use history to identify previous solutions, regressions and conflicting changes. Historical claims alone cannot establish current behavior.

Append a dated entry in the same task for every approved change, including features, enhancements, fixes, refactoring, API changes, migrations, business rules, UI, security, configuration, dependencies, documentation corrections and tests. Update both the relevant repository-local feature documentation and progress after each approved step. Never wait for feature completion. Preserve earlier entries verbatim. Explain corrections and subsequent changes in new entries referencing the earlier date or step where useful.

Keep each entry concise, factual and proportionate. Include the following where applicable.

- Date, feature or module, change type and step ID.
- What changed, why, affected files and related documentation paths.
- Business rules affected or preserved, API and database changes, security and compatibility implications.
- Actual verification results, failures, skipped checks, unresolved issues and limitations. For a blocked attempt, state what changed, if anything, and which checks remain open. Clearly label proposals and unverified behavior. Never present either as complete.

Exclude developer and agent names, assignments, personal ownership, individual activity, working hours, performance metrics, employee evaluation, sprint management and personal task lists. Never include credentials, secrets, authentication tokens or sensitive customer data.

Keep plans, proposed next steps and human approval decisions in separate feature planning or decision records. Use existing repository-local records where available. A progress entry never authorizes work.

### Step status outside the change history

For planning, decision records and step reports, use PLANNED, AWAITING APPROVAL, APPROVED, IN PROGRESS, IMPLEMENTED, VERIFICATION FAILED, BLOCKED, READY FOR HUMAN REVIEW or ACCEPTED. IMPLEMENTED records work performed. Use READY FOR HUMAN REVIEW only with supporting verification. Only explicit human acceptance permits ACCEPTED. Complete a feature only after all required steps are accepted and final feature verification passes.

### Step report and stop

Report feature and ID, approved scope, changes, rules preserved and files. Give test commands and actual results, failures, skips and unverified behavior. Identify feature/API documentation and progress updates, risks, blockers, unresolved decisions and scope changes. Propose the next objective, scope, acceptance criteria and required approval. On failure or blockage state the actual status and stop. On success end with this exact sentence and stop.

> Step completed within the approved scope. Awaiting human review and explicit approval before starting the next step.

## Hard rules
- Never modify, regenerate, prefix, or repurpose an existing row UUID in any table.
  Preserve UUID generation for new rows and every existing UUID relationship.
- Except for missing locked dependencies during standard setup, no package install/remove/update (`composer require/remove`, `npm install/remove`) without explicit request.
- All Central tenant writes: require trimmed Reason (3-500 chars) in UI and API; opt-in "Notify hospital admins"
  (default off); record operator + reason; notify only after success; never roll back on delivery failure.
- Wallet, refund-review, tier rules: docs/wallet-corrections.md, docs/wallet-refund-reviews.md,
  docs/domain-rules.md. Read before touching those areas.
- Endpoint change: update docs/api-contract/endpoints.md, docs/api-documentation.yaml, `#[Group('<Sub-group>')]`,
  then run `sail pest tests/Feature/OpenApi/ApiDocsGroupingTest.php`. Only 4 doc sections; never add a fifth.

## Backend step review

Check `.claude/context/active/` if present and summarize active work. Read [architecture](docs/architecture.md), [Laravel and Scramble conventions](docs/laravel-conventions.md), [features](docs/features.md), [domain rules](docs/domain-rules.md), relevant [tier decisions](docs/tier-downgrade/owner-decisions.md), [reconciliation decisions](docs/tier-downgrade-reconciliation/owner-decisions.md) and [Phase 16 decisions](reports/phase-16/owner-decisions.md). Preserve D-01–18, BL restrictions and the [release checklist](docs/production-readiness-checklist.md). Historical BL-01–19 continuous approval does not transfer to new work.

For every step inspect routes, middleware, controllers, Form Requests, validation, services, models and relationships, permissions and policies, Central versus tenant databases, transactions, locking and concurrency, jobs, schedules, audit logs, notifications, compatibility and regression tests. Present proposed code changes or focused snippets before editing. Keep changes small and specific. Do not create a new project or change packages outside explicit approval. Do not modify frontend repositories automatically.

Obtain explicit contract-change approval after reviewing affected Central, Tenant/Staff, Customer/mobile and POS consumers. Verify their compatibility. Update feature and consumer guides, endpoint index, Scramble/OpenAPI snapshot, request/response examples, validation and errors, permission requirements, regression tests and progress together. Keep operator, staff, mobile and POS guidance aligned.

## Verification ownership

Use Laravel Sail for local PHP, Composer and Node commands. `sail` means `./vendor/bin/sail`. First verify it selects the [pinned project](docs/local-development.md), files and intended test schemas. If it cannot, block the command. Check migration status before reviewed `sail artisan migrate` or `sail artisan tenants:migrate --tenants=<id>` for the verified target only.

- Agent checks include syntax, `sail pint --dirty --test`, applicable `sail php ./vendor/bin/phpstan analyse`, targeted `sail pest tests/Feature/X.php` or `sail pest --filter=Name` and the endpoint grouping test above. Add coverage in tests and applicable scripts. Use the [review checklist](docs/review-checklist.md). Stop after at most three in-scope fix attempts per failure.
- **Human runs** full Pest, E2E scripts and any check requiring a seeded tenant. Record MANUAL-PENDING as an evidence label under BLOCKED until required results are reported. Supply exact safe commands and expected results only after inspection. Validate `./scripts/pest-isolated.sh --compact` schema prefix, grants, cleanup and Sail target. Never overlap plain Pest runs or use `--parallel` with this script. The historical parent-directory Compose override is obsolete.
- For full verification, review Pest results, check Pint, then verify `scripts/e2e-api-full.sh`, `scripts/e2e-bill-cancel.sh` and relevant workflows with explicit local host, tenant slug, private tokens and scoped fixtures. Inspect skipped sections. Independently exercise the changed flow over HTTP and verify tenant boundaries under the same ownership rules. Rerun affected checks after fixes.

## Code style
- PHP 8.4+, Laravel 12, constructor DI, type hints on all params/returns, specific exceptions in app/Exceptions/.
- Models: HasUuids for public IDs; central in app/Models/Central, tenant in app/Models/Tenant.
- Migrations: central database/migrations, tenant database/migrations/tenant; index foreign keys.
- Controllers: Form Requests, API Resources, ApiResponse trait. Each controller has class-level #[Group('<Sub-group>')].
- Stay in scope. No unrelated refactors. Ask a focused question when ambiguity affects scope or safety.

## Working safely

Use focused searches and small patches. Avoid dumping dependencies, logs, generated files or entire lockfiles. Inspect only necessary dependency metadata. Work on an authorized branch off main. Ask before deletion, elevated commands, destructive resets, force pushes, table drops or running downloaded scripts. Never make automatic checkpoint commits. Do not read or edit `.env` outside explicitly authorized private setup. Never prune Docker or remove shared resources.

## Wallet corrections

Track the remaining funds of each top-up and positive refund even without expiry. Spend earliest-expiring credits first, then non-expiring credits oldest first. Apply approved amount differences only to the original top-up. If its unspent amount is insufficient, return 422 and leave the request pending, even when other credits cover the difference.

Read the [wallet correction rules](docs/wallet-corrections.md) before changing wallets, permissions, refunds or history. Never replace any existing row UUID. Keep original amounts, references and point links. Separate create and approve grants across roles and forbid self-review. Only approval posts a signed difference or zero-value information row. Respect original credit expiry, reserve both bill IDs and resolve either to one payment. Keep staff, mobile, POS and Central operator guides aligned.

## Aryu wallet refund reviews

Read [Aryu refund reviews](docs/wallet-refund-reviews.md) before changing wallet refunds, roles, history or point recovery. Keep wallet.refund (request, including Admin) separate from wallet.refund.review.approve across all roles. Never allow self-review. Use wallet.refund.review.view for read-only staff. Preserve every existing UUID, reference, point link and zero hold. Only a completed review adds a new refund posting. Restore valid redeemed points before recovering spent earnings. Never waive a shortfall or go negative. Rejection and requester cancellation move no funds. Counter refunds require independent trusted confirmation. Never accept staff confirmation. Keep tenant staff, POS, mobile and Central guides aligned.
