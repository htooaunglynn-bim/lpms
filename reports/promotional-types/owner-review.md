# Central promotional types · implementation and owner review

21 December 2026. Work started on clean checkouts bim-lpms pre-develop at 79c1699 and loyalty-central-dashboard-vue-migration vue-v2 at 0f2ca6d. No commit, push, deployment, package change, real provider contact, shared migration or modification to excluded clients.

## Additional catalog authorization

[Installation, complete inventory, credits and recovery](../../docs/promotional-defaults.md) · [Review gallery](gallery.html) · [Rendered evidence](gallery.png)

The 43-code addition extends PC-BE-02, PC-BE-04 and PC-BE-06. The earlier implementation and test history below describes the original feature. A dedicated Central receipt migration, seeder, original-file repair command and explicit inactive reconciliation results now supplement it. No automatic deployment, tenant seed or live data changes. Verify any historical deletions no longer present in audit before first seed.

The fresh baseline, isolated Central, staff and customer API cases, idempotence, retained audit, receipt behavior, customization, repair, source and storage failures and inactive reconciliation passed in 19 tests with 502 assertions. The isolated run used the two PromotionalContent tests in Api/Central, PromotionalContentVisibilityTest and PromotionalContentCatalogTest. PHP syntax and scoped Pint passed.

Chrome decoded all 602 previews at 16, 24, 32, 40, 48, 64 and 128 CSS px on light and dark surfaces with zero external loads. Replaying the 43 sanitized public files produced a byte-identical full gallery screenshot. Visual review found no clipped, missing or stretched artwork. At small sizes, rely on adjacent titles to distinguish similar neutral category symbols, especially the two community symbols. Brand use is conditional on the destination. Owner review of the rendered evidence and production media routing remains open.

Vue lint, type checking, production build, 261 unit tests and 48 focused browser cases passed. Twelve of the browser cases used a fresh Laravel response and published SVGs with a local origin substitution and simulated pagination. They covered all three pages in both themes, Light, Dark and System, development and preview. This is isolated browser evidence, separate from the earlier HTTP bridge run.

## Implementation

| Phase | Evidence and limits |
|---|---|
| PC-BE-01 | Six original tenant operations retained. Source and baseline tests showed arbitrary and null kinds, mixed attachments, optional text, and a URL update requiring resubmission. The demo includes social and promotional strings. Tenant dashboard source search did not establish deployed compatibility. The legacy Central guide has endpoint references. Mobile source was unavailable. |
| PC-BE-02–05 | New indexed Central table and model, 43 seed definitions and durable receipts, global CRUD and status, uploaded icons, grouped dependency counts and operator audit. Five Central grants are defined by CentralPermissionCatalog and synchronized by CentralPermissionsSeeder. No direct grant added to built-in operations or support roles. New routes require a configured Central host. |
| PC-BE-06–09 | Additive tenant index and nullable reference, preview and resumable backfill by tenant, staff catalog and existing staff and customer endpoints. Explicit Central access, visibility before pagination, eager metadata and effective-record validation. |
| PC-BE-10 | Ordered Central row locks through the tenant commit, tenant row recheck, archived dependency checks and post-commit media cleanup. Unknown usage prohibits deletion and format change. Verify complete tenant registration before release. |
| PC-BE-11–12 | [Endpoint index](../../docs/api-contract/endpoints.md), [OpenAPI](../../docs/api-documentation.yaml), [rollout](../../docs/promotional-types.md), [consumer migration](../../docs/api-contract/promotional-clients.md), tests and this review. |
| PC-FE-01–04 | Typed contracts, runtime parsers, existing session and transport, permission-aware Governance navigation, catalog, totals, filters, server pagination, sorting and fallback images. |
| PC-FE-05–07 | Create, detail, edit and icon preview, reason and explicit confirmation, reviewed activation and deactivation, deletion restrictions, uncertain write hold. |
| PC-FE-08–10 | Theme, color, small-screen and keyboard checks, synthetic API tests, real disposable Laravel bridge, module guide and progress record. |

The Central workspace is **Governance → Promotional Content Types**. This avoids a selected tenant prerequisite. Frontend files are central-local-allowlist.ts, src/app/{navigation.ts,WorkspaceShell.vue}, src/platform/central.ts, src/session/session.ts, src/features/promotions/{contract.ts,usePromotions.ts,PromotionalTypesPage.vue}, tests/promotions.test.ts, tests/journeys/promotions.spec.ts, reports/promotional-types/workflows.md and progress.md.

## Contract inventory

| Audience | Method and path relative to audience root | Grant or condition |
|---|---|---|
| Central | GET /promotional-content-types and GET /promotional-content-types/{id} | promotional_content_types.view |
| Central | POST /promotional-content-types | promotional_content_types.create |
| Central | PUT /promotional-content-types/{id} | promotional_content_types.update |
| Central | PATCH /promotional-content-types/{id}/status | promotional_content_types.status |
| Central | DELETE /promotional-content-types/{id} | promotional_content_types.delete and verified zero |
| Staff | GET /promotional-content-types | marketing_content.view, create or update |
| Staff | GET /promotional-contents and GET /promotional-contents/{id} | marketing_content.view |
| Staff | POST /promotional-contents | marketing_content.create |
| Staff | PUT /promotional-contents/{id} | marketing_content.update |
| Staff | DELETE /promotional-contents/{id} | marketing_content.delete |
| Customer | GET /promotional-contents | tenant lifecycle, authenticated active customer |

## Verification ledger

All backend runs used disposable synthetic data. The local two-file Compose layout documented in older instructions is absent. Used the existing Sail services and the project's scripts/td/verify.sh isolation mechanism with the previously verified dependency copy and temporary fixture/filter adaptations. It uses the same random test namespaces as scripts/pest-isolated.sh with additional private storage, a private Unix-socket Redis child, shared host rejection and both flush commands disabled. No ordinary Pest invocation ran against the shared application database.

- Baseline promotional and grouping tests passed 30 with 2,659 assertions. Initial focused tests passed 20 with 157 assertions. Both report 68 PHPUnit deprecations.
- The expanded isolated filter passed 40 of 41 with 2,838 assertions and 68 deprecations. The single failure exposed an unknown hostname being accepted by legacy Central middleware. The feature now requires a configured Central host. The next run passed five of six because the same test client retained the unknown hostname for subsequent validation. Separated host verification. Final Central and OpenAPI run passed 21 with 2,698 assertions. These runs overlap in coverage and should not be summed.
- Full isolated Pest on the implementation snapshot ran 2,100 tests with 2,083 passes, 15 skips, 2 errors, 13,353 assertions and 68 PHPUnit deprecations. Both errors were missing-file errors from DocumentationDomainIsolationTest because the temporary TD runner copy omitted docs/api-documentation.yaml. After including that file in the temporary copy the entire OpenAPI directory passed 29 tests with 3,688 assertions, including both affected tests. No feature behavior failure remained in that run. The full suite preceded final writer, host, validation and documentation refinements. Those were covered by separate targeted and integration runs. There is no single all-green final-source full run.
- The isolated tests cover migration preview and repeated apply, unknown and deceptive domains, preserved timestamps, archived and unknown usage, validation, legacy compatibility, both tenant fixtures, media formats, rejected markup, replacement failures, effective partial updates, status visibility, duplicate use, and a separate MySQL connection attempting three changes before a pending tenant insert commits. The original image-upload regression cases explicitly run in legacy mode. The catalog tests separately reject arbitrary kinds.
- Scramble's initial export failed at the default memory ceiling. The higher-memory export completed with 161 warnings. Only relevant paths, tags and schemas were merged, with the same promotion schema corrections used by the live generator. All 13 operations were counted. PHP syntax and Pint passed on changed PHP files.
- Vue passed type checking, lint, production build and 261 unit tests. The full Playwright run passed 488 cases, with two optional unrelated evidence captures skipped. After validation feedback changes, 36 focused cases passed across development and production preview. Both theme preferences, Light, Dark and System, keyboard controls, 390 and 1380 pixel layouts, field validation, cancellation, access loss, unknown outcomes and HTTP errors were exercised. This is not a screen-reader or comprehensive visual audit.
- Earlier Vue failures included sandbox EPERM for the loopback proxy test, template expression parsing, an ESLint type global, a typed test helper and two dropdown locators. Corrected and reran. Changed-file formatting passes. The repository-wide format check still flags unrelated reports/tier-downgrade-frontend/{implementation-evidence,owner-review}.md, tests/journeys/{loyalty,retier}.spec.ts and tests/phase17-16-outcomes.test.ts.
- Real HTTP verification used isolated qa-alpha and qa-beta rather than real tenant hosts. The first 39 checks exercised a new Instagram type across two independent databases, scoped staff and customer credentials, cross-tenant token rejection, title-only editing, independent URLs, 409 conflicts, deactivation and restoration, and icon replacement. Status and icon scenarios used the same dynamic code. A production Vue preview used a restricted loopback bridge to actual Laravel responses, verified referenced deletion was blocked, created a type with SVG, edited order, deactivated, activated and deleted it. No mocked API result is counted here.

The final HTTP rerun passed 42 checks including retention of the archived tenant count, deletion conflict with an archive and rejection on the tenant domain. The production Vue workflow passed again after the host and field-feedback changes. The harness reported private Redis shutdown and disposable database cleanup. No production tokens, customer data or credentials were used.

## Release decision

**Implementation for review only.** No UAT or production readiness claim. Do not migrate shared databases, change v1 type semantics or enable strict mode based on this report. Review the rollout guide before any release. There is no verified deployed client inventory, live migration preview, restore drill, high-volume tenant scan measurement, actual public media origin test or full assistive technology audit. Existing operational holds remain unchanged.

Discretionary choices include numeric IDs matching promotional records, lowercase immutable codes, a 50-character limit, mandatory 3–500 character reasons on global changes, no notifications, fail-closed usage checks, default compat mode, deterministic host mappings, local SVGs including approved neutral fallbacks, 2 MiB icons with 2048-pixel raster bounds and PNG-only single-frame ICO decoding, 5 MiB tenant image limit, HTTPS same-origin deployment expectation and placement under Governance. Approval is pending for seed assets, actual tenant mapping and client migration, deployment prerequisites and any future versioned switch. The default transition preserves unlinked reads. Only strict mode removes them. Referenced/inactive types stay protected in either mode.

## Backend file inventory

```text
app/Console/Commands/ReconcilePromotions.php
app/Http/Controllers/Api/Central/V1/PromotionalTypeController.php
app/Http/Controllers/Api/V1/Customer/PromotionalContentController.php
app/Http/Controllers/Api/V1/Staff/PromotionalContentController.php
app/Http/Middleware/RequirePromotionalCatalogHost.php
app/Http/Requests/Central/V1/PromotionalTypeRequest.php
app/Http/Requests/V1/Staff/StorePromotionalContentRequest.php
app/Http/Requests/V1/Staff/UpdatePromotionalContentRequest.php
app/Http/Resources/Central/V1/PromotionalTypeResource.php
app/Http/Resources/V1/PromotionalContentResource.php
app/Models/Central/PromotionalContentType.php
app/Models/Tenant/PromotionalContent.php
app/Rules/PromotionIcon.php
app/Services/Promotions/ContentWriter.php
app/Services/Promotions/Mapping.php
app/Services/Promotions/Usage.php
app/Support/OpenApi/AudienceGenerator.php
app/Support/OpenApi/PromotionDocs.php
app/Support/Permissions/CentralPermissionCatalog.php
config/promotions.php
database/migrations/2026_12_21_000001_create_promotional_content_types.php
database/migrations/tenant/2026_12_21_000002_link_promotional_contents.php
database/seeders/CentralPermissionsSeeder.php
database/seeders/PromotionalContentTypeSeeder.php
docs/api-contract/endpoints.md
docs/api-contract/image-uploads.md
docs/api-contract/promotional-clients.md
docs/api-documentation.yaml
docs/archive/progress-redis-2026-12-20.md
docs/promotional-types.md
progress.md
routes/central.php
routes/tenant/frontend.php
tests/Feature/Api/Central/PromotionalContentTypeTest.php
tests/Feature/Api/V1/aryu/PromotionalContentVisibilityTest.php
tests/Feature/Api/V1/pinlon/frontend/PromotionalContentCatalogTest.php
tests/Feature/Api/V1/pinlon/frontend/PromotionalContentImageUploadTest.php
tests/Feature/OpenApi/ApiDocsGroupingTest.php
reports/promotional-types/owner-review.md
```

### Additional regression run

The final isolated Pest run with `--filter=PromotionalContent` passed 36 tests and 589 assertions including legacy uploads. PHPUnit reported 68 doc-comment metadata deprecations during discovery. The private Redis socket closed and the disposable SQL namespace was removed. No shared or deployed seeding was performed.
