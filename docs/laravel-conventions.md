# Laravel and Scramble conventions

Follow [project governance](../AGENTS.md) before changes and test execution.

## Overview

BIM-LPMS-BACKEND is a Laravel 12 multi-industry loyalty backend using
`stancl/tenancy` 3.10 for database-per-tenant isolation. Tenant-facing
requests resolve the tenant by hostname. Central administration uses the
central database. The stack includes MySQL, Redis, Horizon, Sanctum, Filament 5,
Firebase Cloud Messaging, SMSPoh, and Scramble. Storage supports local disks
and S3-compatible object storage. The application requires PHP 8.4 or above
within the Composer constraint. Local Sail uses PHP 8.5 and the application
image uses PHP 8.4. Verify package requirements and resolved versions in
[composer.json](../composer.json) and [composer.lock](../composer.lock).

See the [architecture guide](architecture.md), [feature guide](features.md),
and [README command reference](../README.md#command-reference) for current details.
The original implementation checklist is historical. UAT and production
deployment details are tracked in [progress.md](../progress.md). Local commands use Sail. Direct Artisan commands in deployed runtimes require separate operational authorization.

## Code Conventions

### Migrations

- Follow Laravel 12 conventions
- Use uuid for public-facing IDs, bigint auto-increment for internal IDs
- Include indexes for foreign keys
- Central (project-wide) migrations in `database/migrations/`
- Tenant migrations in `database/migrations/tenant/`

### Models

- Use HasUuids, SoftDeletes traits where appropriate
- Define relationships explicitly
- Cast attributes appropriately
- Customers authenticate with OTP. Staff (`App\Models\Tenant\User`) and
  central administrators (`App\Models\Central\CentralAdmin`) use email and
  hashed passwords. Authenticated API calls use Sanctum, while LPMS uses a
  separate token scoped to the tenant.
- Central models in `app/Models/Central/`
- Tenant models in `app/Models/Tenant/`

### Services

- Constructor dependency injection
- Type hints for all parameters and return types
- Throw specific exceptions, not generic Exception
- Single responsibility per method

### Controllers

- Use Form Requests for validation
- Return API Resources for responses
- Follow REST conventions
- Use ApiResponse trait for consistent responses

### API

- Central controllers: `app/Http/Controllers/Api/Central/V1/`
- Staff controllers: `app/Http/Controllers/Api/V1/Staff/`
- Customer controllers: `app/Http/Controllers/Api/V1/Customer/`
- LPMS: `routes/tenant.php` maps to `Api/V1/Pos` and selected `Staff\QrController` methods.
- Central requests and resources: `app/Http/{Requests,Resources}/Central/V1/`
- Tenant requests and resources: `app/Http/{Requests,Resources}/V1/`

### API Documentation (Scramble)

Any endpoint change (new, renamed, moved or removed route, controller, request or response) must keep the Scramble docs (`/docs/api`) correct in the same change.

- The docs have exactly four top-level sections, picked from the route URI by `App\Support\OpenApi\AudienceTagTransformer`:
  - **Central**: `api/central/v1/*` (central dashboard)
  - **LPMS**: `api/v1/public/{posSlug}/*` (the LPMS API: tenant POS integration). `posSlug` is per tenant, set in central (default `lpms`, Pinlon `pos`); auth is the tenant's LPMS token (`Authorization: Bearer lpms_…`). There is no shared env token. Opened on a tenant domain, the docs name this section after the slug in capitals (Pinlon `POS`, Aryu `ARYU`, default `LPMS`) and show the real path (`App\Support\OpenApi\PosDocs`).
  - **Staff**: `api/v1/staff/*` (tenant web dashboard)
  - **Customer**: `api/v1/customer/*` (tenant mobile app)
  - A route under any other prefix is left out of the docs. Never add a fifth section.
- Every controller needs a class-level `#[Group('<Sub-group>')]` naming the **sub-group only** (e.g. `Login`, `Notification`, `Report`, `SMS`), never the audience (`Staff`, `Customer`…). Reuse an existing sub-group where one fits; check the sidebar or `x-tagGroups` in the export.
- Scramble reads `#[Group]` from the class that **declares** the method, so tag abstract base controllers too. Use a method-level `#[Group]` only when one controller serves two sub-groups (e.g. the POS methods in `Staff\QrController`).
- Document request and response shapes with Form Requests, API Resources, or `#[Response]` / `#[QueryParameter]` where Scramble can't infer them.
- After changing endpoints, run `sail pest tests/Feature/OpenApi/ApiDocsGroupingTest.php`. It fails on an operation with no sub-group (`General`) or outside the four sections.
- The UI is Scalar, via `resources/views/vendor/scramble/docs.blade.php`. Don't give its mount element `id="api-reference"`: Scalar auto-mounts a second, default instance on that id.
