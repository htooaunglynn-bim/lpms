# Myanmar Hospital Loyalty SaaS - Implementation Checklist v4.0

> Historical implementation plan. Check [implemented features](features.md) and [current progress](../progress.md) for status. Phase, package, WSO2 and deployment notes reflect the original plan.

**Project:** Multi-tenant loyalty management platform for Myanmar hospitals
**Stack:** Laravel 12, PHP 8.4, stancl/tenancy 3.x, Filament 5.x, Sanctum, Redis, Azure
**Mobile:** White-label APK (Flutter)
**Languages:** Myanmar (Pyidaungsu font) + English
**Primary Consumer:** Claude Code (CC) -- this document is structured for AI-assisted development

---

## Changelog from v3.0

| Change                 | Description                                                        |
| ---------------------- | ------------------------------------------------------------------ |
| Simplified Auth        | Replaced WSO2 + firebase/php-jwt with Laravel Sanctum for all auth |
| Removed WSO2           | All WSO2 services, middleware, and config deferred to future phase |
| Filament Built-in Auth | Admin panels use Filament's native email/password authentication   |
| Mobile Auth            | Customers authenticate via OTP + Sanctum API tokens                |
| Document Structure     | Reorganized as Build Order + Layer Reference for CC consumption    |
| Timeline               | Compressed from 10 weeks to 6 weeks dev + 2 weeks buffer           |
| Priority Reorder       | API-first approach, then Filament admin panels                     |
| Phases Fleshed Out     | All phases now have full detail (no "same as vX" references)       |
| Mobile Framework       | Confirmed Flutter (was undecided between RN and Flutter)           |
| Packages Removed       | firebase/php-jwt, league/oauth2-client removed from MVP            |

---

## Architecture Decisions

### ADR-001: Customer Authentication -- OTP Only

**Context:** Mobile customers need to authenticate to access loyalty features.

**Decision:** Use OTP-only authentication for customers (no passwords).

**Rationale:**

1. Myanmar market has high mobile penetration but users prefer OTP over passwords
2. Reduces security risk of password storage and breaches
3. Simplifies user experience -- no password to remember
4. Phone number is already required for loyalty membership

**Consequences:**

- No "forgot password" flow needed for customers
- Must have reliable SMS delivery for OTP (SMS provider selected and has API)
- Sanctum API tokens issued after OTP verification

### ADR-002: Sanctum-First, WSO2 Later

**Context:** WSO2 Identity Server is a long-term requirement for enterprise SSO, but its custom grant type requires WSO2 team implementation and delays MVP.

**Decision:** Build MVP with Laravel Sanctum for all authentication. Add WSO2 as an integration overlay in a future phase.

**Rationale:**

- Sanctum handles session auth (Filament admin panels) and API tokens (mobile) out of the box
- Zero custom auth code needed for admin panels -- Filament's built-in auth works immediately
- Mobile API auth requires only OtpService + CustomerAuthController
- WSO2 integration becomes a swap (middleware + token issuer) not a rewrite
- Enables MVP launch without external dependency

**Migration Path:** When WSO2 is ready:

- Admin panels: Replace Filament login with WSO2 OIDC redirect
- Mobile API: Replace Sanctum tokens with WSO2-issued JWTs
- Add ValidateJwtToken middleware, swap auth:sanctum
- See "Deferred: WSO2 Integration Phase" at end of document

### ADR-003: API-First Development

**Context:** The platform serves both a Flutter mobile app and Filament admin panels.

**Decision:** Build API layer before Filament admin panels.

**Rationale:**

- Flutter team can start integration earlier
- API endpoints exercise the full service layer, surfacing bugs early
- Filament resources can reuse the same services already tested via API
- Admin panel is CRUD-heavy and scaffolds quickly with Filament once services exist

---

## Authentication Architecture (MVP)

### User Types & Auth Flows

| User Type       | Auth Method    | Token/Session     | Flow                                      |
| --------------- | -------------- | ----------------- | ----------------------------------------- |
| Central Admin   | Email/Password | Session (Sanctum) | Filament login page -> session            |
| Tenant Staff    | Email/Password | Session (Sanctum) | Filament login page -> session            |
| Mobile Customer | OTP            | Sanctum API Token | App -> Request OTP -> Verify -> API Token |

### Sanctum Token Behavior for Mobile

- Access: Sanctum `plainTextToken` returned on OTP verify, stored by Flutter app
- Sent as `Authorization: Bearer {token}` on all protected requests
- Token expiration configurable via `sanctum.expiration` config
- Logout revokes token via `$request->user()->currentAccessToken()->delete()`
- Token abilities can scope permissions if needed later

---

## MVP Feature Mapping

| #   | Feature                               | Priority | Build Order | Key Tasks                                   |
| --- | ------------------------------------- | -------- | ----------- | ------------------------------------------- |
| 14  | API-First Architecture                | P0       | Week 1      | Project setup, packages, config             |
| 12  | Role-Based Access Control             | P0       | Week 1      | Spatie permissions, seeder                  |
| 1   | Registration & Profile Management     | P0       | Week 1-2    | DB schema, OTP auth, customer CRUD          |
| 13  | Multi-Location Support                | P1       | Week 1      | tenant_locations table, location context    |
| 16  | Myanmar + English Language Support    | P0       | Week 1-2    | Translations table, SetLocale middleware    |
| 5   | Tiered Membership Levels (3-4 Tiers)  | P0       | Week 2      | Tiers table, TierService                    |
| 2   | Visit-Based Points Earning (QR Code)  | P0       | Week 2-3    | QR generation, PointsService, QrCodeService |
| 3   | Points Redemption                     | P0       | Week 3      | RewardsService, redemption flow             |
| 4   | Points Balance & Transaction History  | P0       | Week 2-3    | PointsService, API endpoints                |
| 10  | Manual Points Adjustment              | P0       | Week 3      | Permission-gated (customer.update), audit trail |
| 7   | Points Expiration with Grace Period   | P0       | Week 3      | ExpirationService, scheduled job            |
| 6   | Family/Household Accounts             | P1       | Week 3-4    | FamilyService, linking flow                 |
| 9   | White-Label Mobile App with QR Code   | P0       | Week 3-4    | API contract for Flutter                    |
| 11  | Basic Admin Dashboard                 | P0       | Week 4-5    | Filament central + tenant panels            |
| 15  | Tenant Configuration Interface        | P1       | Week 5      | Settings resource in Filament               |
| 8   | Email Notification System             | P1       | Week 5      | Mailables, notification jobs                |

**Priority Legend:** P0 = Must have for launch, P1 = Should have for launch

---

## Build Order

This section sequences all tasks for CC to follow top-to-bottom. Each task is designed to be small, testable, and self-contained. Reference sections in Part 2 provide the detailed specs.

### Week 1: Foundation

#### Task 1.1: Project Initialization

- Create Laravel 12 project
- Configure Git repository
- Generate app key
- Set timezone to `Asia/Yangon`
- **Test:** `php artisan --version` shows Laravel 12.x and `composer.json` requires PHP `^8.4`

#### Task 1.2: Package Installation

Install core packages:

- `stancl/tenancy ^3.10` (multi-tenancy)
- `filament/filament ^5.0` (admin panels)
- `spatie/laravel-permission ^7.0` (RBAC)
- `spatie/laravel-query-builder ^7.0` (API filtering/sorting)
- `laravel/horizon ^5.0` (queue management)
- `laravel/sanctum ^4.0` (session/API token auth)
- `predis/predis ^2.0` (Redis client)
- `chillerlan/php-qrcode ^5.0` (QR codes)
- `dedoc/scramble ^0.13.17` (API documentation)
- `laravel/telescope ^5.19` (local/debug observability)

Install dev dependencies:

- `pestphp/pest ^3.8` + `pestphp/pest-plugin-laravel ^3.2`
- `laravel/pint ^1.24`
- `laravel/sail ^1.41`
- `larastan/larastan ^3.9`

**Test:** `composer install` completes without errors

#### Task 1.3: Publish Configurations

- `php artisan tenancy:install`
- `php artisan filament:install --panels`
- `php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"`
- `php artisan vendor:publish --provider="Laravel\Horizon\HorizonServiceProvider"`
- **Test:** Config files exist in `config/` directory

#### Task 1.4: Environment Configuration

- Create `.env` with all variables
- See **Ref: Environment Variables** for complete list
- **Test:** `php artisan config:clear` runs without errors

#### Task 1.5: Directory Structure

Create project directories:

```
database/migrations/central/
database/migrations/tenant/
app/Models/Central/
app/Models/Tenant/
app/Services/Auth/
app/Services/Points/
app/Services/Tiers/
app/Services/Family/
app/Services/QR/
app/Services/Notifications/
app/Services/Translation/
app/Http/Controllers/Api/V1/Staff/
app/Http/Controllers/Api/V1/Customer/
app/Http/Resources/V1/
app/Http/Requests/V1/Staff/
app/Http/Requests/V1/Customer/
app/Http/Middleware/
app/Exceptions/
app/Traits/
app/Jobs/
```

- **Test:** All directories exist

#### Task 1.6: Configure Multi-Tenancy

- Update `config/tenancy.php` for subdomain identification
- Configure central domains in `config/tenancy.php`
- Set up tenant database creation settings
- Configure tenant route middleware
- **Test:** `php artisan tenancy:install` artifacts in place

#### Task 1.7: Configure Sanctum

- Set `sanctum.expiration` to 10080 (7 days in minutes) for API tokens
- Configure Sanctum stateful domains for admin panel sessions
- Add Sanctum middleware to API routes
- **Test:** Sanctum config present and loadable

#### Task 1.8: Configure CORS

- Create/update `config/cors.php` with tenant subdomain pattern
- See **Ref: CORS Configuration** for content
- **Test:** Config loads without errors

#### Task 1.9: Configure Rate Limiting

- Add OTP rate limiter in `AppServiceProvider::boot()`
- Add API rate limiter
- See **Ref: Rate Limiting** for implementation
- **Test:** Rate limiters registered

#### Task 1.10: Create API Response Trait

- Create `app/Traits/ApiResponse.php`
- See **Ref: API Response Trait** for method signatures
- **Test:** Trait file exists, methods defined

#### Task 1.11: Central Database & Migrations

- Create `loyalty_central` database (utf8mb4_unicode_ci)
- Create 4 central migrations
- See **Ref: Central Database Schema** for all table specs
- Run `php artisan migrate --path=database/migrations/central`
- **Test:** 4 central tables created; tenants table uses minimal stancl schema (id, data, timestamps, soft_deletes)

#### Task 1.12: Tenant Database Migrations

- Create 16 tenant migrations
- See **Ref: Tenant Database Schema** for all table specs
- **Test:** Migration files exist, syntax valid

#### Task 1.13: Central Models

- Create `CentralAdmin`, `Tenant`, `TenantLocation` models
- See **Ref: Central Models** for fields, relationships, traits
- **Test:** Models instantiate correctly

#### Task 1.14: Tenant Models

- Create all tenant models: `User`, `Customer`, `CustomerOtp`, `Tier`, `PointTransaction`, `Reward`, `Redemption`, `DeviceToken`, `QrScanLog`, `InvoiceQrCode`, `Setting`, `Translation`, `NotificationLog`
- See **Ref: Tenant Models** for fields, relationships, casts, scopes
- **Test:** Models instantiate correctly

#### Task 1.15: Create Test Tenant & Verify

- Create seeder for a test tenant
- Run `php artisan tenants:migrate` on test tenant
- **Test:** 16 tenant tables created, all foreign keys valid, all indexes present

### Week 2: Auth & Core Services

#### Task 2.1: OTP Service

- Create `app/Services/Auth/OtpService.php`
- See **Ref: OtpService** for method signatures
- **Test:** Can generate OTP, verify OTP, reject expired OTP, enforce max attempts, enforce cooldown

#### Task 2.2: Customer Auth Service

- Create `app/Services/Auth/CustomerAuthService.php`
- See **Ref: CustomerAuthService** for method signatures
- **Test:** Can register customer, request login OTP, verify OTP and issue Sanctum token, logout

#### Task 2.3: Customer Auth Controller & Routes

- Create `app/Http/Controllers/Api/V1/Customer/CustomerAuthController.php`
- Add public routes: register, otp/request, otp/verify
- Add protected routes: logout, me, profile update
- See **Ref: Customer Auth API** for endpoints
- **Test:** Full auth flow works via API: register -> OTP -> verify -> get token -> use token -> logout

#### Task 2.4: Auth Middleware Setup

- Create `CheckTenantStatus` middleware
- Create `SetLocale` middleware
- Create `CheckRole` middleware
- Register all middleware aliases in `bootstrap/app.php`
- See **Ref: Middleware** for specs
- **Test:** Middleware blocks suspended tenants, sets locale from header, checks roles

#### Task 2.5: Points Service

- Create `app/Services/Points/PointsService.php`
- See **Ref: PointsService** for method signatures
- **Test:** Can award points, redeem points, adjust points, get balance, get history, calculate from amount

#### Task 2.6: Tier Service

- Create `app/Services/Tiers/TierService.php`
- See **Ref: TierService** for method signatures
- **Test:** Tier auto-upgrade works, tier multiplier applied on points award

#### Task 2.7: QR Code Service

- Create `app/Services/QR/QrCodeService.php`
- See **Ref: QrCodeService** for method signatures
- **Test:** Generate member QR, generate invoice QR, validate and claim QR codes

#### Task 2.8: Tier Seeder

- Create seeder with default tiers: Bronze, Silver, Gold, Platinum
- Include both English and Myanmar names
- **Test:** Seeder runs, 4 tiers created with correct thresholds

### Week 3: API Controllers & Remaining Services

#### Task 3.1: Staff API Controllers

- Create all staff controllers
- See **Ref: Staff API Controllers** for endpoints and methods
- **Test:** All CRUD operations work for each resource with Sanctum auth

#### Task 3.2: Customer Mobile API Controllers

- Create all customer-facing controllers
- See **Ref: Customer API Controllers** for endpoints and methods
- **Test:** Customer can view points, rewards, tiers, family, notifications

#### Task 3.3: Staff API Routes

- Define all staff routes in `routes/tenant.php`
- Apply `auth:sanctum`, `tenant.status`, `locale` middleware
- Apply role-based middleware on admin-only endpoints
- See **Ref: API Routes** for full route definitions
- **Test:** All routes registered, middleware applied correctly

#### Task 3.4: Customer API Routes

- Define all customer routes in `routes/tenant.php`
- Apply `auth:sanctum`, `tenant.status`, `locale` middleware on protected routes
- Rate limit OTP endpoints
- See **Ref: API Routes** for full route definitions
- **Test:** Public routes accessible, protected routes require token

#### Task 3.5: Expiration Service

- Create `app/Services/Points/ExpirationService.php`
- See **Ref: ExpirationService** for method signatures
- **Test:** Expired points processed correctly, warnings generated for expiring points

#### Task 3.6: Family Service

- Create `app/Services/Family/FamilyService.php`
- See **Ref: FamilyService** for method signatures
- **Test:** Link/unlink family members, earn/redeem permissions respected

#### Task 3.7: Notification Service

- Create `app/Services/Notifications/NotificationService.php`
- See **Ref: NotificationService** for method signatures
- **Test:** Notification records created, correct channel and type

#### Task 3.8: Translation Service

- Create `app/Services/Translation/TranslationService.php`
- See **Ref: TranslationService** for method signatures
- **Test:** Get/set translations, locale switching works

#### Task 3.9: Form Request Validation

- Create all staff form requests
- Create all customer form requests
- See **Ref: Form Requests** for validation rules
- **Test:** Validation rejects invalid input, passes valid input

#### Task 3.10: API Resources

- Create all API resource classes
- See **Ref: API Resources** for fields
- **Test:** Resources transform models correctly, nested relationships included

### Week 4: Background Jobs, Notifications & Health

#### Task 4.1: Background Jobs

- Create all job classes
- Configure Horizon for tenant-aware queues
- See **Ref: Background Jobs** for job specs
- **Test:** Jobs dispatch and execute correctly within tenant context

#### Task 4.2: Scheduler Configuration

- Schedule recurring jobs in `routes/console.php`
- See **Ref: Scheduler** for schedule
- **Test:** `php artisan schedule:list` shows all scheduled jobs

#### Task 4.3: Email Templates & Mailables

- Create all mailable classes
- Create Blade email templates with Myanmar + English support
- See **Ref: Email & Notifications** for template list
- **Test:** Emails render correctly in both languages

#### Task 4.4: Health Controller

- Create `app/Http/Controllers/HealthController.php`
- Endpoints: `/health` (detailed), `/ready` (load balancer)
- Add to central routes
- **Test:** Returns correct status for DB, Redis, cache

#### Task 4.5: Central Admin Seeder

- Create `CentralAdminSeeder` with initial super admin
- Create `RoleAndPermissionSeeder` for default roles
- **Test:** Seeders run, admin can log in to Filament

### Week 5: Filament Admin Panels

#### Task 5.1: Central Admin Panel Setup

- Create central Filament panel: `php artisan make:filament-panel central`
- Configure panel: ID, path, domain, branding
- Use Filament built-in email/password auth with `central_admin` guard
- See **Ref: Central Admin Panel** for configuration
- **Test:** Panel accessible at central domain, login works

#### Task 5.2: Central Admin Resources

- Create TenantResource, TenantLocationResource, CentralAdminResource
- See **Ref: Central Filament Resources** for form fields, table columns, actions
- **Test:** CRUD operations work for all resources

#### Task 5.3: Central Dashboard Widgets

- Create StatsOverviewWidget, RecentTenantsWidget, TenantsByStatusWidget, SystemHealthWidget
- **Test:** Widgets render with correct data

#### Task 5.4: Tenant Admin Panel Setup

- Create tenant Filament panel: `php artisan make:filament-panel tenant`
- Configure for subdomain-based tenancy
- Dynamic branding from tenant settings
- Use Filament built-in email/password auth
- See **Ref: Tenant Admin Panel** for configuration
- **Test:** Panel accessible at tenant subdomain, login works

#### Task 5.5: Tenant Admin Resources

- Create CustomerResource, TierResource, RewardResource, PointTransactionResource, UserResource, SettingResource
- See **Ref: Tenant Filament Resources** for form fields, table columns, actions
- **Test:** CRUD operations work for all resources

#### Task 5.6: Tenant Dashboard Widgets

- Create StatsOverviewWidget, TierDistributionWidget, RecentTransactionsWidget, PointsTrendWidget, ExpiringPointsWidget
- **Test:** Widgets render with correct data

#### Task 5.7: Tenant Custom Pages

- Create QrScannerPage (for cashiers)
- Create ReportsPage
- **Test:** Pages load, QR scanner functional

#### Task 5.8: Auth Guards Configuration

- Configure `central_admin` guard for central panel
- Configure default guard for tenant panel
- See **Ref: Auth Guards** for config
- **Test:** Guards isolate central and tenant authentication correctly

### Week 6: Testing, Security & Deployment

#### Task 6.1: Test Setup

- Configure `phpunit.xml` for tenant testing
- Create `TenantTestCase` base class
- Create test helpers for Sanctum token generation
- **Test:** Base test class works, tenant context established in tests

#### Task 6.2: Feature Tests -- Auth

- test_customer_can_register
- test_customer_can_request_otp
- test_otp_rate_limiting_works
- test_customer_can_verify_otp_and_get_token
- test_otp_expires_after_timeout
- test_otp_max_attempts_enforced
- test_customer_can_logout
- test_token_required_for_protected_routes
- test_admin_can_login_to_central_panel
- test_staff_can_login_to_tenant_panel

#### Task 6.3: Feature Tests -- Business Logic

- test_points_award_with_tier_multiplier
- test_points_redemption_deducts_balance
- test_manual_adjustment_requires_admin_role
- test_tier_auto_upgrade_on_threshold
- test_points_expiration_processes_correctly
- test_qr_code_generate_and_claim_flow
- test_family_member_link_and_unlink
- test_family_earn_redeem_permissions
- test_reward_redemption_full_flow
- test_cross_tenant_access_blocked

#### Task 6.4: Feature Tests -- API

- test_all_staff_endpoints_require_auth
- test_all_customer_endpoints_require_auth
- test_api_response_format_consistent
- test_validation_errors_return_422
- test_not_found_returns_404
- test_tenant_status_middleware_blocks_suspended

#### Task 6.5: Unit Tests

- OtpServiceTest
- PointsServiceTest
- TierServiceTest
- QrCodeServiceTest
- ExpirationServiceTest
- FamilyServiceTest

#### Task 6.6: Security Hardening

- Verify tenant isolation (cross-tenant access impossible)
- Verify Sanctum token scoping to tenant
- Hash OTP codes before storage
- Verify rate limiting on all public endpoints
- Verify role-based access on admin endpoints
- File storage isolation per tenant
- Cache isolation per tenant

#### Task 6.7: Performance Optimization

- Add database indexes (verify all per schema)
- Cache tier data per tenant
- Cache settings per tenant
- Configure eager loading on all queries with relationships
- Configure queue worker count in Horizon

#### Task 6.8: Deployment Preparation

- Create Azure resources (App Service, MySQL, Redis, Blob Storage)
- Configure production `.env`
- Create deployment script
- Configure Supervisor for Horizon
- Configure backup strategy
- Set up Sentry error tracking
- See **Ref: Deployment** for details
- **Test:** Deployment script runs end-to-end

#### Task 6.9: Documentation

- API documentation (update `docs/api-contract/` for Sanctum auth)
- Central admin panel usage guide
- Tenant admin panel usage guide
- Mobile integration guide (OTP flow, Sanctum token handling, QR scanning)
- Tenant onboarding guide

#### Task 6.10: Pre-Launch Checklist

- Full regression test
- Test complete auth flow (register -> OTP -> login -> use -> logout)
- Load test with realistic transaction volume
- SSL certificates valid
- Create production tenant
- Seed default tiers and roles
- Verify health endpoints

---

## Part 2: Layer Reference

This section provides detailed specifications for each layer. CC should read the relevant section when implementing each task from the Build Order above.

---

## Ref: Environment Variables

```env
# ===========================================
# APPLICATION
# ===========================================
APP_NAME="Hospital Loyalty"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost
APP_TIMEZONE=Asia/Yangon
APP_LOCALE=en

# ===========================================
# DOMAINS
# ===========================================
CENTRAL_DOMAIN=admin.loyalty.local
APP_DOMAIN=loyalty.local

# ===========================================
# DATABASE - CENTRAL
# ===========================================
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=loyalty_central
DB_USERNAME=root
DB_PASSWORD=

# ===========================================
# DATABASE - TENANTS
# ===========================================
TENANCY_DB_HOST=127.0.0.1
TENANCY_DB_PORT=3306
TENANCY_DB_USERNAME=root
TENANCY_DB_PASSWORD=

# ===========================================
# REDIS
# ===========================================
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
REDIS_CLIENT=predis
REDIS_PREFIX=loyalty_

# ===========================================
# CACHE, SESSION & QUEUE
# ===========================================
CACHE_STORE=redis
CACHE_PREFIX=cache_

SESSION_DRIVER=redis
SESSION_LIFETIME=120
SESSION_CONNECTION=default

QUEUE_CONNECTION=redis

# ===========================================
# SANCTUM
# ===========================================
SANCTUM_STATEFUL_DOMAINS=admin.loyalty.local,*.loyalty.local
SANCTUM_TOKEN_EXPIRATION=10080

# ===========================================
# AZURE BLOB STORAGE
# ===========================================
AZURE_STORAGE_NAME=
AZURE_STORAGE_KEY=
AZURE_STORAGE_CONTAINER=loyalty-files
AZURE_STORAGE_URL=

# ===========================================
# MAIL (SMTP)
# ===========================================
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@hospital-loyalty.com
MAIL_FROM_NAME="${APP_NAME}"

# ===========================================
# SENTRY ERROR TRACKING
# ===========================================
SENTRY_LARAVEL_DSN=
SENTRY_TRACES_SAMPLE_RATE=0.1

# ===========================================
# OTP SETTINGS
# ===========================================
OTP_EXPIRY_MINUTES=5
OTP_LENGTH=6
OTP_MAX_ATTEMPTS=3
OTP_RESEND_COOLDOWN_SECONDS=60

# ===========================================
# RATE LIMITING
# ===========================================
RATE_LIMIT_OTP_PER_MINUTE=1
RATE_LIMIT_API_PER_MINUTE=60

# ===========================================
# SMS GATEWAY
# ===========================================
SMS_GATEWAY_URL=
SMS_GATEWAY_API_KEY=
SMS_GATEWAY_SENDER_ID=
```

---

## Ref: CORS Configuration

`config/cors.php`:

```php
return [
    'paths' => ['api/*'],
    'allowed_methods' => ['*'],
    'allowed_origins' => [env('APP_URL')],
    'allowed_origins_patterns' => [
        '#^https?://[a-z0-9\-]+\.' . preg_quote(env('APP_DOMAIN', 'loyalty.local')) . '$#',
    ],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => true,
];
```

---

## Ref: Rate Limiting

Add to `AppServiceProvider::boot()`:

```php
RateLimiter::for('otp', function (Request $request) {
    return Limit::perMinute((int) env('RATE_LIMIT_OTP_PER_MINUTE', 1))
        ->by($request->input('phone', $request->ip()))
        ->response(function ($request, $headers) {
            return response()->json([
                'success' => false,
                'message' => 'Too many OTP requests',
                'error_code' => 'RATE_LIMITED',
                'retry_after' => $headers['Retry-After'] ?? 60,
            ], 429, $headers);
        });
});

RateLimiter::for('api', function (Request $request) {
    return Limit::perMinute((int) env('RATE_LIMIT_API_PER_MINUTE', 60))
        ->by($request->user()?->id ?: $request->ip());
});
```

---

## Ref: API Response Trait

`app/Traits/ApiResponse.php`

Methods:

- `success($data = null, string $message = 'Success', int $code = 200): JsonResponse`
- `created($data = null, string $message = 'Created'): JsonResponse`
- `error(string $message, int $code = 400, string $errorCode = 'ERROR', ?array $errors = null): JsonResponse`
- `notFound(string $message = 'Resource not found'): JsonResponse`
- `unauthorized(string $message = 'Unauthenticated'): JsonResponse`
- `forbidden(string $message = 'Forbidden'): JsonResponse`
- `validationError(array $errors): JsonResponse`
- `paginated(LengthAwarePaginator $paginator, string $resourceClass): JsonResponse`

Success format:

```json
{
    "success": true,
    "message": "Success",
    "data": {}
}
```

Error format:

```json
{
    "success": false,
    "message": "Human-readable error message",
    "error_code": "MACHINE_READABLE_CODE",
    "errors": {}
}
```

Error codes: `UNAUTHENTICATED`, `TOKEN_EXPIRED`, `FORBIDDEN`, `TENANT_SUSPENDED`, `NOT_FOUND`, `VALIDATION_ERROR`, `RATE_LIMITED`, `OTP_INVALID`, `OTP_EXPIRED`, `OTP_MAX_ATTEMPTS`, `OTP_COOLDOWN`, `PHONE_ALREADY_REGISTERED`, `INSUFFICIENT_POINTS`, `REWARD_OUT_OF_STOCK`, `REWARD_TIER_REQUIRED`, `QR_INVALID`, `QR_ALREADY_CLAIMED`, `QR_EXPIRED`, `FAMILY_ALREADY_LINKED`, `FAMILY_REQUEST_PENDING`

---

## Ref: Central Database Schema

Directory: `database/migrations/central/`

### central_admins

`2024_01_01_000001_create_central_admins_table.php`

| Column         | Type          | Constraints   |
| -------------- | ------------- | ------------- |
| id             | bigIncrements | PK            |
| uuid           | uuid          | unique        |
| name           | string(255)   |               |
| email          | string(255)   | unique        |
| password       | string(255)   | hashed        |
| is_super_admin | boolean       | default false |
| last_login_at  | timestamp     | nullable      |
| last_login_ip  | string(45)    | nullable      |
| timestamps     |               |               |

Indexes: email (unique), uuid (unique)

### tenants

`2024_01_01_000002_create_tenants_table.php`

| Column     | Type       | Constraints                            |
| ---------- | ---------- | -------------------------------------- |
| id         | string(36) | PK (UUID)                              |
| data       | json       | nullable, stores all tenant attributes |
| created_at | timestamp  |                                        |
| updated_at | timestamp  |                                        |
| deleted_at | timestamp  | nullable                               |

> Note: Uses stancl/tenancy convention. The `data` JSON column stores: name, slug, status (active/suspended/pending), suspended_at, suspended_reason, contact_email, contact_phone, address, city, logo_path, settings. Access via `$tenant->name`, `$tenant->slug`, etc. — stancl auto-maps these.

Indexes: None needed (5-10 tenants max, no query performance concerns)

### domains

`2024_01_01_000003_create_domains_table.php`

| Column     | Type        | Constraints                      |
| ---------- | ----------- | -------------------------------- |
| id         | increments  | PK                               |
| domain     | string(255) | unique                           |
| tenant_id  | string(36)  | FK -> tenants.id, cascade delete |
| timestamps |             |                                  |

### tenant_locations

`2024_01_01_000004_create_tenant_locations_table.php`

| Column     | Type          | Constraints                      |
| ---------- | ------------- | -------------------------------- |
| id         | bigIncrements | PK                               |
| tenant_id  | string(36)    | FK -> tenants.id, cascade delete |
| name       | string(255)   | branch name                      |
| code       | string(20)    | short code for QR                |
| address    | text          | nullable                         |
| city       | string(100)   | nullable                         |
| phone      | string(20)    | nullable                         |
| is_active  | boolean       | default true                     |
| timestamps |               |                                  |

Indexes: (tenant_id, code) unique, (tenant_id, is_active)

---

## Ref: Tenant Database Schema

Directory: `database/migrations/tenant/`

### users (tenant staff)

`2024_01_01_000001_create_users_table.php`

| Column             | Type               | Constraints                              |
| ------------------ | ------------------ | ---------------------------------------- |
| id                 | bigIncrements      | PK                                       |
| uuid               | uuid               | unique                                   |
| name               | string(255)        |                                          |
| email              | string(255)        | unique                                   |
| password           | string(255)        | hashed                                   |
| phone              | string(20)         | nullable                                 |
| role               | enum               | admin, manager, cashier; default cashier |
| location_id        | unsignedBigInteger | nullable                                 |
| is_active          | boolean            | default true                             |
| last_login_at      | timestamp          | nullable                                 |
| preferred_language | enum               | en, my; default en                       |
| email_verified_at  | timestamp          | nullable                                 |
| remember_token     | string(100)        | nullable                                 |
| timestamps         |                    |                                          |

Indexes: uuid, email (unique), role, is_active

### sessions

`2024_01_01_000002_create_sessions_table.php`

| Column        | Type               | Constraints     |
| ------------- | ------------------ | --------------- |
| id            | string(255)        | PK              |
| user_id       | unsignedBigInteger | nullable, index |
| ip_address    | string(45)         | nullable        |
| user_agent    | text               | nullable        |
| payload       | longText           |                 |
| last_activity | integer            | index           |

### tiers

`2024_01_01_000003_create_tiers_table.php`

| Column            | Type                 | Constraints                             |
| ----------------- | -------------------- | --------------------------------------- |
| id                | bigIncrements        | PK                                      |
| name_en           | string(100)          |                                         |
| name_my           | string(100)          |                                         |
| slug              | string(50)           | unique (bronze, silver, gold, platinum) |
| min_points        | unsignedInteger      | default 0                               |
| points_multiplier | decimal(3,2)         | default 1.00                            |
| benefits_en       | json                 | nullable                                |
| benefits_my       | json                 | nullable                                |
| color             | string(7)            | nullable, hex color                     |
| icon              | string(50)           | nullable                                |
| sort_order        | unsignedSmallInteger | default 0                               |
| is_active         | boolean              | default true                            |
| timestamps        |                      |                                         |

Indexes: min_points, sort_order, is_active

### customers

`2024_01_01_000004_create_customers_table.php`

| Column                    | Type               | Constraints                        |
| ------------------------- | ------------------ | ---------------------------------- |
| id                        | bigIncrements      | PK                                 |
| uuid                      | uuid               | unique                             |
| member_code               | string(20)         | unique, for QR eg "ABC-123456"     |
| name                      | string(255)        |                                    |
| email                     | string(255)        | nullable, unique                   |
| phone                     | string(20)         | unique                             |
| phone_verified_at         | timestamp          | nullable                           |
| date_of_birth             | date               | nullable                           |
| gender                    | enum               | male, female, other; nullable      |
| address                   | text               | nullable                           |
| tier_id                   | unsignedBigInteger | nullable, FK -> tiers.id, set null |
| points_balance            | decimal(12,2)      | default 0                          |
| lifetime_points           | decimal(12,2)      | default 0                          |
| preferred_language        | enum               | en, my; default en                 |
| registered_at_location_id | unsignedBigInteger | nullable                           |
| is_active                 | boolean            | default true                       |
| last_visit_at             | timestamp          | nullable                           |
| primary_customer_id       | unsignedBigInteger | nullable, FK -> customers.id, set null; set on dependents |
| customer_relation_type_id | unsignedBigInteger | nullable, FK -> customer_relation_types.id, set null |
| family_linked_at          | timestamp          | nullable                           |
| can_earn_points           | boolean            | default true                       |
| can_redeem_points         | boolean            | default false                      |
| approved_at               | timestamp          | nullable                           |
| approved_by               | unsignedBigInteger | nullable, no FK; customers.id or users.id |
| approved_by_type          | enum               | customer, user, system; nullable   |
| timestamps                |                    |                                    |
| soft_deletes              |                    |                                    |

Indexes: uuid, member_code (unique), phone (unique), email (unique), tier_id, points_balance, is_active

Note: No password field. Customers authenticate via OTP only.

### customer_otps

`2024_01_01_000005_create_customer_otps_table.php`

| Column      | Type                | Constraints                             |
| ----------- | ------------------- | --------------------------------------- |
| id          | bigIncrements       | PK                                      |
| customer_id | unsignedBigInteger  | nullable, FK -> customers.id, cascade   |
| phone       | string(20)          | for registration before customer exists |
| otp_code    | string(255)         | hashed                                  |
| purpose     | enum                | registration, login, phone_change       |
| expires_at  | timestamp           |                                         |
| verified_at | timestamp           | nullable                                |
| attempts    | unsignedTinyInteger | default 0                               |
| created_at  | timestamp           |                                         |

Indexes: (phone, purpose), expires_at, customer_id

### device_tokens

`2024_01_01_000006_create_device_tokens_table.php`

| Column       | Type               | Constraints                 |
| ------------ | ------------------ | --------------------------- |
| id           | bigIncrements      | PK                          |
| customer_id  | unsignedBigInteger | FK -> customers.id, cascade |
| device_id    | string(255)        | unique                      |
| token        | string(500)        | FCM token                   |
| platform     | enum               | ios, android                |
| app_version  | string(20)         | nullable                    |
| device_name  | string(100)        | nullable                    |
| is_active    | boolean            | default true                |
| last_used_at | timestamp          | nullable                    |
| timestamps   |                    |                             |

Indexes: customer_id, device_id (unique), token, (platform, is_active)

### family_members

Removed. Family links live on the dependent's `customers` row (see above); the table is dropped by `2026_10_12_000001_drop_family_members_table.php`.

### point_transactions

`2024_01_01_000008_create_point_transactions_table.php`

| Column            | Type               | Constraints                                             |
| ----------------- | ------------------ | ------------------------------------------------------- |
| id                | bigIncrements      | PK                                                      |
| uuid              | uuid               | unique                                                  |
| customer_id       | unsignedBigInteger | FK -> customers.id, cascade                             |
| type              | enum               | earn, redeem, adjust, expire, transfer_out, transfer_in |
| points            | decimal(12,2)      |                                                         |
| balance_after     | decimal(12,2)      |                                                         |
| reference_type    | string(50)         | nullable, polymorphic type                              |
| reference_id      | string(100)        | nullable, polymorphic id                                |
| location_id       | unsignedBigInteger | nullable                                                |
| description_en    | string(500)        | nullable                                                |
| description_my    | string(500)        | nullable                                                |
| expires_at        | timestamp          | nullable                                                |
| expired_at        | timestamp          | nullable                                                |
| created_by        | unsignedBigInteger | nullable, staff user_id                                 |
| adjustment_reason | text               | nullable                                                |
| metadata          | json               | nullable                                                |
| timestamps        |                    |                                                         |

Indexes: (customer_id, type), (customer_id, created_at), (expires_at, expired_at), (reference_type, reference_id), created_by

### rewards

`2024_01_01_000009_create_rewards_table.php`

| Column                     | Type                 | Constraints                         |
| -------------------------- | -------------------- | ----------------------------------- |
| id                         | bigIncrements        | PK                                  |
| name_en                    | string(255)          |                                     |
| name_my                    | string(255)          |                                     |
| description_en             | text                 | nullable                            |
| description_my             | text                 | nullable                            |
| points_required            | unsignedInteger      |                                     |
| category                   | enum                 | discount, service, product, voucher |
| image_path                 | string(500)          | nullable                            |
| min_tier_id                | unsignedBigInteger   | nullable, FK -> tiers.id, set null  |
| stock_quantity             | unsignedInteger      | nullable, null = unlimited          |
| valid_from                 | date                 | nullable                            |
| valid_until                | date                 | nullable                            |
| is_active                  | boolean              | default true                        |
| sort_order                 | unsignedSmallInteger | default 0                           |
| redemption_instructions_en | text                 | nullable                            |
| redemption_instructions_my | text                 | nullable                            |
| timestamps                 |                      |                                     |
| soft_deletes               |                      |                                     |

Indexes: category, is_active, points_required, (valid_from, valid_until)

### redemptions

`2024_01_01_000010_create_redemptions_table.php`

| Column                   | Type               | Constraints                                             |
| ------------------------ | ------------------ | ------------------------------------------------------- |
| id                       | bigIncrements      | PK                                                      |
| uuid                     | uuid               | unique                                                  |
| customer_id              | unsignedBigInteger | FK -> customers.id, cascade                             |
| reward_id                | unsignedBigInteger | FK -> rewards.id, restrict                              |
| points_spent             | unsignedInteger    |                                                         |
| qr_code                  | string(100)        | unique                                                  |
| qr_expires_at            | timestamp          |                                                         |
| status                   | enum               | pending, validated, expired, cancelled; default pending |
| validated_at             | timestamp          | nullable                                                |
| validated_by             | unsignedBigInteger | nullable                                                |
| validated_at_location_id | unsignedBigInteger | nullable                                                |
| point_transaction_id     | unsignedBigInteger | nullable, FK -> point_transactions.id                   |
| notes                    | text               | nullable                                                |
| timestamps               |                    |                                                         |

Indexes: customer_id, status, qr_code (unique), qr_expires_at

### qr_scan_logs

`2024_01_01_000011_create_qr_scan_logs_table.php`

| Column         | Type               | Constraints                                        |
| -------------- | ------------------ | -------------------------------------------------- |
| id             | bigIncrements      | PK                                                 |
| scan_type      | enum               | member_lookup, claim_points, validate_redemption   |
| qr_content     | string(500)        |                                                    |
| customer_id    | unsignedBigInteger | nullable                                           |
| scanned_by     | unsignedBigInteger | nullable                                           |
| location_id    | unsignedBigInteger | nullable                                           |
| result         | enum               | success, invalid, expired, already_used, not_found |
| result_message | string(255)        | nullable                                           |
| ip_address     | string(45)         | nullable                                           |
| device_info    | json               | nullable                                           |
| timestamps     |                    |                                                    |

Indexes: scan_type, customer_id, scanned_by, created_at

### invoice_qr_codes

`2024_01_01_000012_create_invoice_qr_codes_table.php`

| Column                 | Type               | Constraints                                |
| ---------------------- | ------------------ | ------------------------------------------ |
| id                     | bigIncrements      | PK                                         |
| uuid                   | uuid               | unique                                     |
| qr_code                | string(100)        | unique                                     |
| invoice_number         | string(100)        |                                            |
| invoice_amount         | decimal(12,2)      |                                            |
| points_value           | unsignedInteger    |                                            |
| location_id            | unsignedBigInteger | nullable                                   |
| generated_by           | unsignedBigInteger | staff user_id                              |
| generated_at           | timestamp          |                                            |
| claimed_at             | timestamp          | nullable                                   |
| claimed_by_customer_id | unsignedBigInteger | nullable, FK -> customers.id               |
| point_transaction_id   | unsignedBigInteger | nullable, FK -> point_transactions.id      |
| expires_at             | timestamp          |                                            |
| status                 | enum               | pending, claimed, expired; default pending |
| timestamps             |                    |                                            |

Indexes: qr_code (unique), status, expires_at, invoice_number, location_id

### settings

`2024_01_01_000013_create_settings_table.php`

| Column     | Type          | Constraints                                             |
| ---------- | ------------- | ------------------------------------------------------- |
| id         | bigIncrements | PK                                                      |
| group      | string(50)    |                                                         |
| key        | string(100)   |                                                         |
| value      | text          | nullable                                                |
| type       | enum          | string, integer, decimal, boolean, json; default string |
| timestamps |               |                                                         |

Unique: (group, key)

### translations

`2024_01_01_000014_create_translations_table.php`

| Column     | Type          | Constraints |
| ---------- | ------------- | ----------- |
| id         | bigIncrements | PK          |
| group      | string(50)    |             |
| key        | string(100)   |             |
| locale     | enum          | en, my      |
| value      | text          |             |
| timestamps |               |             |

Unique: (group, key, locale)

### notification_logs

`2024_01_01_000015_create_notification_logs_table.php`

| Column        | Type               | Constraints                                     |
| ------------- | ------------------ | ----------------------------------------------- |
| id            | bigIncrements      | PK                                              |
| uuid          | uuid               | unique                                          |
| customer_id   | unsignedBigInteger | FK -> customers.id, cascade                     |
| channel       | enum               | email, push, sms                                |
| type          | string(50)         |                                                 |
| subject       | string(255)        | nullable                                        |
| content       | text               |                                                 |
| status        | enum               | pending, sent, failed, bounced; default pending |
| sent_at       | timestamp          | nullable                                        |
| error_message | text               | nullable                                        |
| metadata      | json               | nullable                                        |
| timestamps    |                    |                                                 |

Indexes: customer_id, channel, type, status, created_at

### permission tables (Spatie)

`2024_01_01_000016_create_permission_tables.php`

- Move Spatie's published migration to tenant directory
- Standard Spatie tables: roles, permissions, model_has_roles, model_has_permissions, role_has_permissions

---

## Ref: Central Models

### CentralAdmin

`app/Models/Central/CentralAdmin.php`

- Extends `Authenticatable`
- Implements `FilamentUser`
- Fillable: name, email, password, is_super_admin
- Hidden: password, remember_token
- Casts: is_super_admin -> boolean, last_login_at -> datetime
- Method: `canAccessPanel(Panel $panel): bool` -- returns true (all central admins can access)

### Tenant

`app/Models/Central/Tenant.php`

- Extends `Stancl\Tenancy\Database\Models\Tenant`
- Implements `TenantWithDatabase`
- Uses traits: `HasDatabase`, `HasDomains`, `HasFactory`
- Note: No `$fillable` needed — stancl handles attribute storage in the `data` JSON column
- Casts: settings -> array (optional, for array access within data JSON)
- Note: Attributes like name, slug, status are stored in `data` JSON and accessed via stancl's magic getters
- Relationships: `locations()` hasMany TenantLocation
- Scopes: `active()`, `suspended()`, `pending()` — use JSON queries e.g. `where('data->status', 'active')`
- Methods: `isActive(): bool`, `isSuspended(): bool`, `suspend(string $reason): void`, `activate(): void`

### TenantLocation

`app/Models/Central/TenantLocation.php`

- Fillable: tenant_id, name, code, address, city, phone, is_active
- Casts: is_active -> boolean
- Relationships: `tenant()` belongsTo Tenant
- Scopes: `active()`

---

## Ref: Tenant Models

### User (Staff)

`app/Models/Tenant/User.php`

- Extends `Authenticatable`
- Implements `FilamentUser`
- Uses traits: `HasRoles` (Spatie), `HasFactory`
- Fillable: uuid, name, email, password, phone, role, location_id, is_active, preferred_language
- Hidden: password, remember_token
- Casts: is_active -> boolean, last_login_at -> datetime
- Relationships: `location()` (via central `tenant_locations` table, resolved by location_id)
- Method: `canAccessPanel(Panel $panel): bool` -- returns `$this->is_active`

### Customer

`app/Models/Tenant/Customer.php`

- Uses traits: `HasApiTokens` (Sanctum), `HasFactory`, `SoftDeletes`
- Fillable: uuid, member_code, name, email, phone, phone_verified_at, date_of_birth, gender, address, tier_id, points_balance, lifetime_points, preferred_language, registered_at_location_id, is_active, last_visit_at
- Casts: phone_verified_at -> datetime, date_of_birth -> date, points_balance -> decimal:2, lifetime_points -> decimal:2, is_active -> boolean, last_visit_at -> datetime
- Relationships: `tier()` belongsTo Tier, `transactions()` hasMany PointTransaction, `redemptions()` hasMany Redemption, `primaryCustomer()` belongsTo Customer, `dependents()` hasMany Customer, `customerRelationType()` belongsTo CustomerRelationType, `deviceTokens()` hasMany DeviceToken, `notificationLogs()` hasMany NotificationLog
- Scopes: `active()`, `byPhone(string $phone)`, `byMemberCode(string $code)`
- Methods: `isPhoneVerified(): bool`, `generateMemberCode(): string` (static)

### CustomerOtp

`app/Models/Tenant/CustomerOtp.php`

- Fillable: customer_id, phone, otp_code, purpose, expires_at, verified_at, attempts
- Casts: expires_at -> datetime, verified_at -> datetime
- No `updated_at` column (only created_at)
- Relationships: `customer()` belongsTo Customer
- Scopes: `valid(string $phone, string $purpose)` -- not expired, not verified, attempts < max
- Methods: `isExpired(): bool`, `isVerified(): bool`, `incrementAttempts(): void`

### Tier

`app/Models/Tenant/Tier.php`

- Fillable: name_en, name_my, slug, min_points, points_multiplier, benefits_en, benefits_my, color, icon, sort_order, is_active
- Casts: benefits_en -> array, benefits_my -> array, points_multiplier -> decimal:2, is_active -> boolean
- Relationships: `customers()` hasMany Customer
- Scopes: `active()`, `ordered()`

### PointTransaction

`app/Models/Tenant/PointTransaction.php`

- Fillable: uuid, customer_id, type, points, balance_after, reference_type, reference_id, location_id, description_en, description_my, expires_at, expired_at, created_by, adjustment_reason, metadata
- Casts: points -> decimal:2, balance_after -> decimal:2, expires_at -> datetime, expired_at -> datetime, metadata -> array
- Relationships: `customer()` belongsTo Customer, `creator()` belongsTo User (created_by)
- Scopes: `ofType(string $type)`, `expiringSoon(int $days)`, `unexpired()`

### Reward

`app/Models/Tenant/Reward.php`

- Uses `SoftDeletes`
- Fillable: name_en, name_my, description_en, description_my, points_required, category, image_path, min_tier_id, stock_quantity, valid_from, valid_until, is_active, sort_order, redemption_instructions_en, redemption_instructions_my
- Casts: valid_from -> date, valid_until -> date, is_active -> boolean
- Relationships: `minTier()` belongsTo Tier, `redemptions()` hasMany Redemption
- Scopes: `active()`, `available()` (active + in stock + within validity), `forTier(int $tierId)`
- Methods: `isInStock(): bool`, `decrementStock(): void`

### Redemption

`app/Models/Tenant/Redemption.php`

- Fillable: uuid, customer_id, reward_id, points_spent, qr_code, qr_expires_at, status, validated_at, validated_by, validated_at_location_id, point_transaction_id, notes
- Casts: qr_expires_at -> datetime, validated_at -> datetime
- Relationships: `customer()` belongsTo Customer, `reward()` belongsTo Reward, `transaction()` belongsTo PointTransaction, `validator()` belongsTo User (validated_by)
- Scopes: `pending()`, `validated()`, `expired()`

### DeviceToken

`app/Models/Tenant/DeviceToken.php`

- Fillable: customer_id, device_id, token, platform, app_version, device_name, is_active, last_used_at
- Casts: is_active -> boolean, last_used_at -> datetime
- Relationships: `customer()` belongsTo Customer
- Scopes: `active()`

### QrScanLog

`app/Models/Tenant/QrScanLog.php`

- Fillable: scan_type, qr_content, customer_id, scanned_by, location_id, result, result_message, ip_address, device_info
- Casts: device_info -> array
- Relationships: `customer()` belongsTo Customer, `scanner()` belongsTo User (scanned_by)

### InvoiceQrCode

`app/Models/Tenant/InvoiceQrCode.php`

- Fillable: uuid, qr_code, invoice_number, invoice_amount, points_value, location_id, generated_by, generated_at, claimed_at, claimed_by_customer_id, point_transaction_id, expires_at, status
- Casts: invoice_amount -> decimal:2, generated_at -> datetime, claimed_at -> datetime, expires_at -> datetime
- Relationships: `generator()` belongsTo User (generated_by), `claimedBy()` belongsTo Customer, `transaction()` belongsTo PointTransaction
- Scopes: `pending()`, `expired()`, `claimable()` (pending + not expired)

### Setting

`app/Models/Tenant/Setting.php`

- Fillable: group, key, value, type
- Methods: `getCastValue()` -- casts value based on type column
- Static: `get(string $group, string $key, $default = null)`, `set(string $group, string $key, $value, string $type = 'string')`

### Translation

`app/Models/Tenant/Translation.php`

- Fillable: group, key, locale, value
- Static: `get(string $group, string $key, string $locale)`, `set(string $group, string $key, string $locale, string $value)`

### NotificationLog

`app/Models/Tenant/NotificationLog.php`

- Fillable: uuid, customer_id, channel, type, subject, content, status, sent_at, error_message, metadata
- Casts: sent_at -> datetime, metadata -> array
- Relationships: `customer()` belongsTo Customer
- Scopes: `ofChannel(string $channel)`, `sent()`, `failed()`

---

## Ref: Middleware

### CheckTenantStatus

`app/Http/Middleware/CheckTenantStatus.php`

- Check `tenant()->status === 'active'`
- If suspended: return 403 with error_code `TENANT_SUSPENDED`
- If pending: return 403 with error_code `TENANT_PENDING`

### SetLocale

`app/Http/Middleware/SetLocale.php`

- Check `Accept-Language` header (priority 1)
- Check authenticated user's `preferred_language` (priority 2)
- Default: `en`
- Set `app()->setLocale($locale)`
- Only accept `en` and `my`

### CheckRole

`app/Http/Middleware/CheckRole.php`

- Usage: `->middleware('role:admin')` or `->middleware('role:admin,manager')`
- Check authenticated user's role against allowed roles
- Return 403 with error_code `FORBIDDEN` if unauthorized

### Register in bootstrap/app.php

```php
$middleware->alias([
    'tenant.status' => \App\Http\Middleware\CheckTenantStatus::class,
    'locale' => \App\Http\Middleware\SetLocale::class,
    'role' => \App\Http\Middleware\CheckRole::class,
]);
```

---

## Ref: Services

### OtpService

`app/Services/Auth/OtpService.php`

| Method             | Signature                                                                | Description                                         |
| ------------------ | ------------------------------------------------------------------------ | --------------------------------------------------- |
| generateOtp        | `(string $phone, string $purpose, ?int $customerId = null): CustomerOtp` | Generate OTP, hash before storing, send via SMS     |
| verifyOtp          | `(string $phone, string $code, string $purpose): bool`                   | Verify OTP code against hashed value, mark verified |
| canRequestOtp      | `(string $phone): bool`                                                  | Check cooldown period                               |
| getCooldownSeconds | `(string $phone): int`                                                   | Remaining cooldown seconds                          |
| cleanupExpiredOtps | `(): int`                                                                | Delete expired OTPs, return count deleted           |

Business rules:

- OTP length: 6 digits (configurable)
- Expiry: 5 minutes (configurable)
- Max attempts: 3 (configurable)
- Cooldown: 60 seconds between requests per phone (configurable)
- OTP codes hashed with `Hash::make()` before storage
- Verification uses `Hash::check()`
- Dev mode consideration: Log OTP to console in local environment

### CustomerAuthService

`app/Services/Auth/CustomerAuthService.php`

| Method                | Signature                                                                           | Description                                                    |
| --------------------- | ----------------------------------------------------------------------------------- | -------------------------------------------------------------- |
| register              | `(array $data): Customer`                                                           | Create customer, generate member_code, send registration OTP   |
| requestLoginOtp       | `(string $phone): void`                                                             | Validate phone exists, generate login OTP                      |
| verifyOtpAndLogin     | `(string $phone, string $code, string $purpose, ?string $deviceName = null): array` | Verify OTP, create Sanctum token, return token + customer data |
| verifyRegistrationOtp | `(string $phone, string $code): Customer`                                           | Verify registration OTP, set phone_verified_at                 |
| logout                | `(Customer $customer): void`                                                        | Revoke current Sanctum token                                   |

Returns from verifyOtpAndLogin:

```php
[
    'access_token' => $token->plainTextToken,
    'token_type' => 'Bearer',
    'customer' => $customer,
]
```

### PointsService

`app/Services/Points/PointsService.php`

| Method                    | Signature                                                                                                                                                                                                                                 | Description                                                                               |
| ------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------- |
| awardPoints               | `(Customer $customer, int $points, string $descriptionEn, string $descriptionMy, ?int $locationId = null, ?int $createdBy = null, ?string $referenceType = null, ?string $referenceId = null, ?array $metadata = null): PointTransaction` | Award points with tier multiplier, update balance and lifetime_points, trigger tier check |
| redeemPoints              | `(Customer $customer, int $points, string $descriptionEn, string $descriptionMy, ?int $locationId = null, ?string $referenceType = null, ?string $referenceId = null): PointTransaction`                                                  | Deduct points, validate sufficient balance, update balance                                |
| adjustPoints              | `(Customer $customer, int $points, string $reason, int $adjustedBy): PointTransaction`                                                                                                                                                    | Manual adjustment (positive or negative), record adjustment_reason and created_by         |
| transferPoints            | `(Customer $from, Customer $to, int $points, string $reason): array`                                                                                                                                                                      | Create transfer_out and transfer_in transactions, returns both                            |
| getBalance                | `(Customer $customer): array`                                                                                                                                                                                                             | Return available balance, lifetime points, tier info                                      |
| getHistory                | `(Customer $customer, ?string $type = null, ?int $perPage = 15): LengthAwarePaginator`                                                                                                                                                    | Paginated transaction history with optional type filter                                   |
| getExpiringSoon           | `(Customer $customer, int $days = 30): Collection`                                                                                                                                                                                        | Points expiring within N days                                                             |
| calculatePointsFromAmount | `(decimal $amount, Customer $customer): int`                                                                                                                                                                                              | Convert invoice amount to points using tenant settings and tier multiplier                |

Business rules:

- Award triggers `TierService::checkAndUpgradeTier()` after balance update
- Redeem validates `$customer->points_balance >= $points`
- Adjust requires `created_by` (audit trail)
- Points earned have `expires_at` based on tenant setting (default 365 days)
- `balance_after` calculated and stored on every transaction

### TierService

`app/Services/Tiers/TierService.php`

| Method              | Signature                      | Description                                                                                  |
| ------------------- | ------------------------------ | -------------------------------------------------------------------------------------------- |
| checkAndUpgradeTier | `(Customer $customer): ?Tier`  | Check lifetime_points against tier thresholds, upgrade if qualified, return new tier or null |
| getTierForPoints    | `(int $lifetimePoints): ?Tier` | Find highest tier where min_points <= lifetimePoints                                         |
| getNextTier         | `(Customer $customer): ?array` | Return next tier info with points needed, null if at highest                                 |
| getAllTiers         | `(): Collection`               | All active tiers ordered by sort_order                                                       |

Business rules:

- Tier upgrade is one-directional (customers don't downgrade in MVP)
- Based on lifetime_points, not current balance
- Tier multiplier applies to future points earned
- Upgrade triggers notification

### ExpirationService

`app/Services/Points/ExpirationService.php`

| Method                 | Signature                                          | Description                                                                                                               |
| ---------------------- | -------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------- |
| processExpiredPoints   | `(): int`                                          | Find earn transactions past expires_at with expired_at null, create expire transaction, deduct from balance, return count |
| getExpiringPoints      | `(Customer $customer, int $days = 30): Collection` | Unexpired earn transactions expiring within N days                                                                        |
| sendExpirationWarnings | `(int $daysBeforeExpiry = 7): int`                 | Find customers with points expiring soon, send notifications, return count                                                |

Business rules:

- Only `type=earn` transactions have `expires_at`
- Grace period: configurable via tenant settings
- Warning sent at 30 days and 7 days before expiry
- Batch processing via scheduled job

### FamilyService

`app/Services/Family/FamilyService.php`

| Method                      | Signature                                                                                                                                                                                     | Description                                                          |
| --------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------- |
| getFamilyMembers            | `(Customer $customer): LengthAwarePaginator`                                                                                                                                                  | Dependents whose `primary_customer_id` is the customer               |
| getStaffCustomerFamilyLinks | `(Customer $customer): Collection`                                                                                                                                                            | For a primary, its dependents; for a dependent, its own link row     |
| linkFamilyMember            | `(Customer $primary, Customer $linked, bool $canEarn = true, bool $canRedeem = false, ?int $customerRelationTypeId = null, ?int $approvedBy = null, string $approvedByType = 'customer'): Customer` | Link and approve; approval defaults to the primary customer          |
| unlinkFamilyMember          | `(Customer $primary, Customer $linked): void`                                                                                                                                                 | Clear the link columns; ModelNotFoundException if not under primary  |
| approveFamilyLink           | `(Customer $linked, int $approvedBy, string $approvedByType = 'user'): Customer`                                                                                                              | Stamp the approval                                                   |
| requestFamilyLink           | `(Customer $requester, string $primaryPhone, ?int $customerRelationTypeId = null): Customer`                                                                                                  | Customer links itself to a primary by phone, approved by the primary |
| getFamilyPointsBalance      | `(Customer $primary): float`                                                                                                                                                                  | Primary plus approved dependents                                     |

Business rules:

- Links are approved when created. `approved_by_type` records who approved: `customer` (the primary), `user` (staff, `users.id`), or `system` (no actor)
- A customer belongs to at most one primary, must be below `customers.below_age_limit`, and cannot be its own primary
- Max family size from `family.max_size` (default 5); soft-deleted dependents still count
- `can_earn_points` / `can_redeem_points` are stored but not enforced: points always pool to the primary via `Customer::effectivePrimary()`

### QrCodeService

`app/Services/QR/QrCodeService.php`

| Method               | Signature                                                                                                                                                                   | Description                                           |
| -------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------- |
| generateMemberQr     | `(Customer $customer): string`                                                                                                                                              | Generate QR containing member_code, return base64 PNG |
| generateInvoiceQr    | `(string $invoiceNumber, decimal $amount, int $pointsValue, int $locationId, int $generatedBy): InvoiceQrCode`                                                              | Create invoice QR record, generate QR image           |
| generateRedemptionQr | `(Redemption $redemption): string`                                                                                                                                          | Generate QR for redemption validation                 |
| validateMemberQr     | `(string $qrContent, int $scannedBy, ?int $locationId = null): Customer`                                                                                                    | Decode QR, find customer, log scan                    |
| claimInvoiceQr       | `(string $qrCode, Customer $customer): PointTransaction`                                                                                                                    | Validate QR, award points, mark claimed               |
| validateRedemptionQr | `(string $qrCode, int $validatedBy, ?int $locationId = null): Redemption`                                                                                                   | Validate redemption QR, mark validated                |
| logScan              | `(string $scanType, string $qrContent, string $result, ?int $customerId = null, ?int $scannedBy = null, ?int $locationId = null, ?string $resultMessage = null): QrScanLog` | Record scan attempt                                   |

Business rules:

- Invoice QR expires in 24 hours (configurable)
- Redemption QR expires in 48 hours (configurable)
- Member QR is permanent (regeneratable)
- QR content format: `{type}:{tenant_slug}:{unique_code}`
- All scan attempts logged regardless of success/failure

### NotificationService

`app/Services/Notifications/NotificationService.php`

| Method               | Signature                                                                                  | Description                               |
| -------------------- | ------------------------------------------------------------------------------------------ | ----------------------------------------- |
| sendWelcome          | `(Customer $customer): NotificationLog`                                                    | Send welcome notification                 |
| sendPointsEarned     | `(Customer $customer, PointTransaction $transaction): NotificationLog`                     | Notify points earned                      |
| sendPointsRedeemed   | `(Customer $customer, Redemption $redemption): NotificationLog`                            | Notify redemption                         |
| sendTierUpgrade      | `(Customer $customer, Tier $newTier): NotificationLog`                                     | Notify tier upgrade                       |
| sendPointsExpiring   | `(Customer $customer, Collection $expiringTransactions): NotificationLog`                  | Warn about expiring points                |
| sendRedemptionReady  | `(Customer $customer, Redemption $redemption): NotificationLog`                            | Notify redemption is ready for collection |
| sendPushNotification | `(Customer $customer, string $title, string $body, ?array $data = null): ?NotificationLog` | Send push via FCM                         |

Business rules:

- All notifications logged to notification_logs
- Content in customer's preferred_language
- Email sent via queued jobs
- Push notifications sent to all active device tokens

### TranslationService

`app/Services/Translation/TranslationService.php`

| Method | Signature                                                                  | Description                     |
| ------ | -------------------------------------------------------------------------- | ------------------------------- |
| get    | `(string $group, string $key, ?string $locale = null): ?string`            | Get translation, fallback to en |
| set    | `(string $group, string $key, string $locale, string $value): Translation` | Set translation                 |
| getAll | `(string $group, ?string $locale = null): Collection`                      | All translations in group       |
| import | `(string $group, array $translations): int`                                | Bulk import, return count       |

---

## Ref: API Routes

### Central Routes

`routes/central.php`

```
GET  /health                              HealthController@check
GET  /ready                               HealthController@ready
```

### Tenant Routes

`routes/tenant.php`

#### Customer Auth (Public, rate limited)

```
POST /api/v1/customer/register            CustomerAuthController@register         throttle:otp
POST /api/v1/customer/otp/request         CustomerAuthController@requestOtp       throttle:otp
POST /api/v1/customer/otp/verify          CustomerAuthController@verifyOtp
```

#### Customer Protected (auth:sanctum + tenant.status + locale)

```
POST /api/v1/customer/logout              CustomerAuthController@logout
GET  /api/v1/customer/me                  CustomerAuthController@me
PUT  /api/v1/customer/profile             CustomerAuthController@updateProfile
GET  /api/v1/customer/qr                  CustomerAuthController@myQrCode

GET  /api/v1/customer/points              CustomerPointsController@balance
GET  /api/v1/customer/points/history      CustomerPointsController@history
GET  /api/v1/customer/points/expiring     CustomerPointsController@expiring

GET  /api/v1/customer/family              CustomerFamilyController@index
POST /api/v1/customer/family/request      CustomerFamilyController@requestLink

GET  /api/v1/customer/rewards             CustomerRewardController@index
GET  /api/v1/customer/rewards/{reward}    CustomerRewardController@show
POST /api/v1/customer/rewards/{reward}/redeem  CustomerRewardController@redeem
GET  /api/v1/customer/redemptions         CustomerRewardController@myRedemptions
GET  /api/v1/customer/redemptions/{redemption}      CustomerRewardController@showRedemption
GET  /api/v1/customer/redemptions/{redemption}/qr   CustomerRewardController@redemptionQr

GET  /api/v1/customer/tiers               CustomerTierController@index
GET  /api/v1/customer/tier/progress       CustomerTierController@myProgress

POST /api/v1/customer/devices             DeviceController@register
DELETE /api/v1/customer/devices/{deviceId} DeviceController@unregister

GET  /api/v1/customer/notifications       NotificationController@index
PUT  /api/v1/customer/notifications/{id}/read  NotificationController@markRead
```

#### Staff Protected (auth:sanctum + tenant.status + locale)

```
GET  /api/v1/staff/me                     StaffController@me

     /api/v1/staff/customers              CustomerController (apiResource)
GET  /api/v1/staff/customers/{customer}/qr       CustomerController@qrCode
POST /api/v1/staff/customers/search       CustomerController@search

     /api/v1/staff/customers/{customer}/family   FamilyMemberController (apiResource except show)

GET  /api/v1/staff/customers/{customer}/points          PointsController@balance
GET  /api/v1/staff/customers/{customer}/points/history   PointsController@history
POST /api/v1/staff/customers/{customer}/points/award     PointsController@award
POST /api/v1/staff/customers/{customer}/points/redeem    PointsController@redeem
POST /api/v1/staff/customers/{customer}/points/adjust    PointsController@adjust    permission:customer.update
GET  /api/v1/staff/customers/{customer}/points/expiring  PointsController@expiring

POST /api/v1/staff/qr/invoice/generate    QrController@generateInvoice
POST /api/v1/staff/qr/invoice/claim       QrController@claimInvoice
POST /api/v1/staff/qr/member/validate     QrController@validateMember
POST /api/v1/staff/qr/redemption/validate QrController@validateRedemption

     /api/v1/staff/rewards                RewardController (apiResource)

GET  /api/v1/staff/redemptions            RedemptionController@index
GET  /api/v1/staff/redemptions/{redemption}  RedemptionController@show

GET  /api/v1/staff/tiers                  TierController@index
GET  /api/v1/staff/tiers/{tier}           TierController@show

GET  /api/v1/staff/settings               SettingController@index           role:admin
PUT  /api/v1/staff/settings               SettingController@update          role:admin

GET  /api/v1/staff/reports/transactions   ReportController@transactions     role:admin,manager
GET  /api/v1/staff/reports/customers      ReportController@customers        role:admin,manager
GET  /api/v1/staff/reports/rewards        ReportController@rewards          role:admin,manager
GET  /api/v1/staff/reports/tiers          ReportController@tiers            role:admin,manager
```

---

## Ref: Staff API Controllers

`app/Http/Controllers/Api/V1/Staff/`

All controllers use `ApiResponse` trait.

### StaffController

- `me()` -- return authenticated user info from session

### CustomerController

- Standard apiResource: index, store, show, update, destroy
- `qrCode(Customer $customer)` -- generate and return member QR
- `search(SearchCustomerRequest $request)` -- search by phone, member_code, name

### FamilyMemberController

- apiResource except show: index, store, update, destroy
- Scoped to customer: `customers/{customer}/family`
- `{family}` is the linked customer's uuid; update/destroy return 404 unless it is a dependent of `{customer}`
- `store` goes through `FamilyService::linkFamilyMember()`, recording the staff user as approver (`approved_by_type = user`)

### PointsController

- `balance(Customer $customer)` -- current balance and tier info
- `history(Customer $customer)` -- paginated transactions
- `award(AwardPointsRequest $request, Customer $customer)` -- award points
- `redeem(RedeemPointsRequest $request, Customer $customer)` -- redeem points
- `adjust(AdjustPointsRequest $request, Customer $customer)` -- manual adjustment (requires `customer.update` permission)
- `expiring(Customer $customer)` -- points expiring soon

### QrController

- `generateInvoice(GenerateInvoiceQrRequest $request)` -- generate invoice QR
- `claimInvoice(ClaimInvoiceQrRequest $request)` -- claim invoice QR for customer
- `validateMember(ValidateMemberQrRequest $request)` -- scan member QR
- `validateRedemption(ValidateRedemptionQrRequest $request)` -- validate redemption QR

### RewardController

- Standard apiResource: index, store, show, update, destroy

### RedemptionController

- `index()` -- list all redemptions with filters
- `show(Redemption $redemption)` -- redemption detail

### TierController

- `index()` -- list all tiers
- `show(Tier $tier)` -- tier detail with customer count

### SettingController

- `index()` -- all settings grouped
- `update(UpdateSettingsRequest $request)` -- bulk update settings

### ReportController

- `transactions()` -- transaction summary with date range filter
- `customers()` -- customer stats (new, active, by tier)
- `rewards()` -- reward redemption stats
- `tiers()` -- tier distribution stats

---

## Ref: Customer API Controllers

`app/Http/Controllers/Api/V1/Customer/`

All controllers use `ApiResponse` trait.

### CustomerAuthController

- `register(RegisterRequest $request)` -- create customer, send OTP
- `requestOtp(RequestOtpRequest $request)` -- send OTP
- `verifyOtp(VerifyOtpRequest $request)` -- verify OTP, return Sanctum token
- `logout()` -- revoke current token
- `me()` -- return customer profile with tier
- `updateProfile(UpdateProfileRequest $request)` -- update editable fields
- `myQrCode()` -- generate member QR

### CustomerPointsController

- `balance()` -- current balance, lifetime, tier info
- `history()` -- paginated transaction history
- `expiring()` -- points expiring within 30 days

### CustomerFamilyController

- `index()` -- list family members
- `requestLink(RequestFamilyLinkRequest $request)` -- request link to primary account

### CustomerRewardController

- `index()` -- available rewards (filtered by tier eligibility)
- `show(Reward $reward)` -- reward detail
- `redeem(Reward $reward)` -- redeem reward, create redemption with QR
- `myRedemptions()` -- list customer's redemptions
- `showRedemption(Redemption $redemption)` -- redemption detail
- `redemptionQr(Redemption $redemption)` -- generate redemption QR image

### CustomerTierController

- `index()` -- all tiers with benefits
- `myProgress()` -- current tier, next tier, points needed

### DeviceController

- `register(RegisterDeviceRequest $request)` -- register FCM token
- `unregister(string $deviceId)` -- remove device token

### NotificationController

- `index()` -- paginated notification history
- `markRead(int $id)` -- mark notification as read

---

## Ref: Form Requests

### Staff Form Requests

`app/Http/Requests/V1/Staff/`

| Request                     | Key Rules                                                                                                                                                                                                                                                                       |
| --------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| StoreCustomerRequest        | name: required, max:255; phone: required, unique:customers, regex Myanmar format; email: nullable, email, unique:customers                                                                                                                                                      |
| UpdateCustomerRequest       | name: sometimes, max:255; phone: sometimes, unique:customers,{id}; email: nullable, email, unique:customers,{id}                                                                                                                                                                |
| SearchCustomerRequest       | query: required, min:2 (searches phone, member_code, name)                                                                                                                                                                                                                      |
| AwardPointsRequest          | points: required, integer, min:1; description_en: required, max:500; description_my: required, max:500; location_id: nullable, exists:tenant_locations,id                                                                                                                       |
| RedeemPointsRequest         | points: required, integer, min:1; description_en: required, max:500; description_my: required, max:500                                                                                                                                                                          |
| AdjustPointsRequest         | points: required, integer (can be negative); reason: required, max:1000                                                                                                                                                                                                         |
| StoreFamilyMemberRequest    | linked_customer_id: required, exists:customers,id; relationship: required, in:spouse,child,parent,sibling,other; can_earn_points: boolean; can_redeem_points: boolean                                                                                                           |
| GenerateInvoiceQrRequest    | invoice_number: required, max:100; invoice_amount: required, numeric, min:0.01; location_id: nullable, exists:tenant_locations,id                                                                                                                                               |
| ClaimInvoiceQrRequest       | qr_code: required, max:100; customer_id: required, exists:customers,id                                                                                                                                                                                                          |
| ValidateMemberQrRequest     | qr_content: required, max:500                                                                                                                                                                                                                                                   |
| ValidateRedemptionQrRequest | qr_code: required, max:100                                                                                                                                                                                                                                                      |
| StoreRewardRequest          | name_en: required, max:255; name_my: required, max:255; points_required: required, integer, min:1; category: required, in:discount,service,product,voucher; stock_quantity: nullable, integer, min:0; valid_from: nullable, date; valid_until: nullable, date, after:valid_from |
| UpdateSettingsRequest       | settings: required, array; settings._.group: required; settings._.key: required; settings.\*.value: required                                                                                                                                                                    |

### Customer Form Requests

`app/Http/Requests/V1/Customer/`

| Request                  | Key Rules                                                                                                                                                                                                                                            |
| ------------------------ | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| RegisterRequest          | name: required, min:2, max:100; phone: required, unique:customers, regex:Myanmar E.164 format; email: nullable, email; date_of_birth: nullable, date, before:today; gender: nullable, in:male,female,other; preferred_language: in:en,my, default:my |
| RequestOtpRequest        | phone: required, regex:Myanmar format; purpose: required, in:registration,login,phone_change                                                                                                                                                         |
| VerifyOtpRequest         | phone: required; code: required, digits:6; purpose: required, in:registration,login,phone_change; device_name: nullable, max:100                                                                                                                     |
| UpdateProfileRequest     | name: sometimes, min:2, max:100; email: nullable, email, unique:customers,{id}; date_of_birth: nullable, date; gender: nullable, in:male,female,other; preferred_language: in:en,my                                                                  |
| RequestFamilyLinkRequest | primary_phone: required, exists:customers,phone; relationship: required, in:spouse,child,parent,sibling,other                                                                                                                                        |
| RegisterDeviceRequest    | device_id: required, max:255; token: required, max:500; platform: required, in:ios,android; app_version: nullable, max:20; device_name: nullable, max:100                                                                                            |

---

## Ref: API Resources

`app/Http/Resources/V1/`

### CustomerResource

Fields: uuid, member_code, name, email, phone, phone_verified, date_of_birth, gender, tier (TierResource when loaded), points_balance, lifetime_points, preferred_language, is_active, last_visit_at, registered_at

### CustomerCollection

Wraps CustomerResource with pagination metadata

### TierResource

Fields: id, name_en, name_my, slug, min_points, points_multiplier, benefits_en, benefits_my, color, icon, sort_order

### PointTransactionResource

Fields: uuid, type, points, balance_after, description_en, description_my, location_id, reference_type, reference_id, expires_at, expired_at, adjustment_reason, created_by_name, created_at

### RewardResource

Fields: id, name_en, name_my, description_en, description_my, points_required, category, image_url, min_tier (TierResource when loaded), stock_quantity, valid_from, valid_until, is_active, redemption_instructions_en, redemption_instructions_my

### RedemptionResource

Fields: uuid, reward (RewardResource), points_spent, qr_code, qr_expires_at, status, validated_at, validated_at_location, notes, created_at

### FamilyMemberResource

Wraps the linked `Customer`. Fields: id, uuid, primary_customer (CustomerResource when loaded), linked_customer (CustomerResource), customer_relation_type, can_earn_points, can_redeem_points, approved, approved_at, approved_by_type, linked_at

### DeviceTokenResource

Fields: device_id, platform, app_version, device_name, is_active, last_used_at

### NotificationLogResource

Fields: uuid, channel, type, subject, content, status, sent_at, created_at

---

## Ref: Background Jobs

All tenant-aware jobs should use `Stancl\Tenancy\Jobs\TenantJob` or manually initialize tenant context.

### Job List

| Job                        | Queue         | Schedule                          | Description                                                                |
| -------------------------- | ------------- | --------------------------------- | -------------------------------------------------------------------------- |
| ProcessPointsExpirationJob | default       | Daily 2:00 AM                     | Run ExpirationService::processExpiredPoints() for each tenant              |
| SendExpirationWarningsJob  | notifications | Daily 9:00 AM                     | Run ExpirationService::sendExpirationWarnings() at 30 and 7 day thresholds |
| CleanupExpiredOtpsJob      | default       | Hourly                            | Run OtpService::cleanupExpiredOtps() for each tenant                       |
| SendWelcomeEmailJob        | notifications | Dispatched on registration        | Send welcome email to new customer                                         |
| SendPointsEarnedEmailJob   | notifications | Dispatched on points award        | Send points earned notification                                            |
| SendPointsExpiringEmailJob | notifications | Dispatched by warning job         | Send points expiring warning                                               |
| SendPushNotificationJob    | notifications | Dispatched by NotificationService | Send push notification via FCM                                             |
| ExpireRedemptionQrCodesJob | default       | Hourly                            | Mark expired redemption QR codes                                           |
| ExpireInvoiceQrCodesJob    | default       | Hourly                            | Mark expired invoice QR codes                                              |

### Horizon Configuration

Configure queues: `default`, `notifications`
Worker counts: 2 for default, 1 for notifications (adjustable)
Tenant-aware: Horizon must handle tenant context switching

---

## Ref: Scheduler

`routes/console.php` or `app/Console/Kernel.php`:

```
ProcessPointsExpirationJob    -> daily at 02:00
SendExpirationWarningsJob     -> daily at 09:00
CleanupExpiredOtpsJob         -> hourly
ExpireRedemptionQrCodesJob    -> hourly
ExpireInvoiceQrCodesJob       -> hourly
```

All scheduled jobs iterate over active tenants and dispatch tenant-specific instances.

---

## Ref: Email & Notifications

### Mailable Classes

`app/Mail/`

| Mailable            | Trigger                        | Data                                            |
| ------------------- | ------------------------------ | ----------------------------------------------- |
| WelcomeMail         | Customer registration verified | customer, tenant branding                       |
| PointsEarnedMail    | Points awarded                 | customer, transaction, new balance              |
| PointsRedeemedMail  | Points redeemed for reward     | customer, redemption, reward                    |
| TierUpgradeMail     | Tier upgrade                   | customer, old tier, new tier, benefits          |
| PointsExpiringMail  | Points expiring warning        | customer, expiring transactions, total expiring |
| RedemptionReadyMail | Redemption validated by staff  | customer, redemption, reward                    |

### Blade Templates

`resources/views/emails/`

Each template:

- Bilingual: check customer `preferred_language`, render in `en` or `my`
- Include tenant branding (logo, colors from tenant settings)
- Responsive HTML email layout
- Myanmar text uses Pyidaungsu font (web font or fallback)

Templates: `welcome.blade.php`, `points-earned.blade.php`, `points-redeemed.blade.php`, `tier-upgrade.blade.php`, `points-expiring.blade.php`, `redemption-ready.blade.php`

---

## Ref: Auth Guards

`config/auth.php`:

```php
'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],
    'central_admin' => [
        'driver' => 'session',
        'provider' => 'central_admins',
    ],
    'sanctum' => [
        'driver' => 'sanctum',
        'provider' => 'customers',
    ],
],

'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model' => App\Models\Tenant\User::class,
    ],
    'central_admins' => [
        'driver' => 'eloquent',
        'model' => App\Models\Central\CentralAdmin::class,
    ],
    'customers' => [
        'driver' => 'eloquent',
        'model' => App\Models\Tenant\Customer::class,
    ],
],
```

---

## Ref: Central Admin Panel

### Panel Configuration

`app/Providers/Filament/CentralPanelProvider.php`

- Panel ID: `central`
- Path: `/`
- Domain: `config('tenancy.central_domains')[0]`
- Auth guard: `central_admin`
- Use Filament built-in email/password login
- Branding: "Hospital Loyalty - Central Admin"
- Register resources: TenantResource, TenantLocationResource, CentralAdminResource
- Register widgets: StatsOverviewWidget, RecentTenantsWidget, TenantsByStatusWidget, SystemHealthWidget

### Central Filament Resources

#### TenantResource

- Form: name, slug (auto-generated from name), contact_email, contact_phone, address, city, logo (file upload to Azure), status (select), settings (JSON editor or key-value)
- Table: name, slug, status (badge), locations_count, created_at
- Actions: Edit, Suspend (with reason), Activate, Delete (soft)
- Filters: status

#### TenantLocationResource

- Form: tenant (select), name, code, address, city, phone, is_active (toggle)
- Table: tenant.name, name, code, city, is_active (badge)
- Filters: tenant, is_active

#### CentralAdminResource

- Form: name, email, password, is_super_admin (toggle)
- Table: name, email, is_super_admin (badge), last_login_at
- Filters: is_super_admin
- Note: Only super_admin can manage other admins

### Central Dashboard Widgets

- StatsOverviewWidget: total tenants, active tenants, total locations, total customers across all tenants
- RecentTenantsWidget: last 5 created tenants with status
- TenantsByStatusWidget: pie chart of tenant status distribution
- SystemHealthWidget: DB, Redis, cache, queue status

---

## Ref: Tenant Admin Panel

### Panel Configuration

`app/Providers/Filament/TenantPanelProvider.php`

- Panel ID: `tenant`
- Path: `/admin`
- Domain-based tenancy (subdomain routing via stancl/tenancy)
- Auth guard: `web` (default, uses tenant `users` table)
- Use Filament built-in email/password login
- Dynamic branding from tenant settings (logo, colors)
- Register all tenant resources and widgets

### Tenant Filament Resources

#### CustomerResource

- Form: name, email, phone, date_of_birth, gender (select), tier (select), preferred_language (select), is_active (toggle)
- Table: member_code, name, phone, tier.name (badge with color), points_balance, last_visit_at
- Actions: View, Edit, Award Points (modal), View QR (modal), View Transactions (relation manager)
- Filters: tier, is_active, registered date range

#### TierResource

- Form: name_en, name_my, slug, min_points, points_multiplier, benefits_en (key-value), benefits_my (key-value), color (color picker), icon, sort_order, is_active
- Table: name_en, slug, min_points, points_multiplier, customers_count, is_active
- Actions: Edit (no delete if customers exist)

#### RewardResource

- Form: name_en, name_my, description_en, description_my, points_required, category (select), image (file upload), min_tier (select), stock_quantity, valid_from, valid_until, is_active, sort_order, redemption_instructions_en, redemption_instructions_my
- Table: name_en, points_required, category (badge), stock_quantity, is_active
- Filters: category, is_active, tier eligibility

#### PointTransactionResource

- Read-only table with filters
- Table: customer.name, type (badge), points, balance_after, description_en, location, created_by, created_at
- Filters: type, date range, customer, location
- Action: Manual Adjustment (modal with customer select, points, reason)

#### UserResource (Staff)

- Form: name, email, password, phone, role (select), location (select), is_active, preferred_language
- Table: name, email, role (badge), location.name, last_login_at, is_active
- Filters: role, is_active, location

#### SettingResource

- Custom page with grouped settings (not standard CRUD)
- Groups: Points (default expiry days, points per currency unit), Branding (primary color, logo), Notifications (enabled channels, templates), QR (invoice expiry hours, redemption expiry hours), Family (max members, default permissions)

### Tenant Dashboard Widgets

- StatsOverviewWidget: total customers, active customers, total points issued (this month), total redemptions (this month)
- TierDistributionWidget: bar/pie chart of customers per tier
- RecentTransactionsWidget: last 10 transactions
- PointsTrendWidget: line chart of points earned/redeemed over past 30 days
- ExpiringPointsWidget: count and total of points expiring in next 7/30 days

### Custom Pages

#### QrScannerPage

- Camera-based QR scanner (JS library)
- Modes: Member Lookup, Claim Invoice Points, Validate Redemption
- After scan: shows result inline (customer info, points awarded, redemption validated)

#### ReportsPage

- Date range picker
- Report types: Transaction Summary, Customer Activity, Reward Redemptions, Tier Distribution
- Export to CSV

---

## Ref: Deployment

### Azure Resources Required

- Azure App Service or container runtime compatible with PHP 8.4
- Azure Database for MySQL (Flexible Server)
- Azure Cache for Redis
- Azure Blob Storage (container: loyalty-files)
- Azure Application Insights (optional, in addition to Sentry)

### Deployment Script

```bash
composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
php artisan tenants:migrate --force
# Seed the notification registry per tenant. Migrations create the empty
# notification_* tables; these seeders populate the event/template/role-route
# rows the NotificationEngine reads. Without them, every dispatch silently
# no-ops and notification_logs stays empty. Both are idempotent (updateOrCreate).
# PermissionsSeeder must run first — staff role routes depend on Spatie roles.
php artisan tenants:seed --class=PermissionsSeeder --force
php artisan tenants:seed --class=NotificationRegistrySeeder --force
php artisan storage:link
php artisan horizon:terminate
```

### Supervisor Configuration

- 1 process for `php artisan horizon`
- Auto-restart on failure

### Backup Strategy

- Central database: daily automated backup via Azure
- Tenant databases: daily automated backup via Azure
- Blob storage: Azure redundancy (LRS minimum)
- Retention: 7 daily, 4 weekly backups

### Monitoring

- Sentry for error tracking (all environments)
- `/health` endpoint for uptime monitoring
- `/ready` endpoint for load balancer health checks
- Horizon dashboard for queue monitoring
- Laravel Telescope for local debugging (disabled in production)

---

## Deferred: WSO2 Integration Phase

This section documents everything excluded from MVP that will be needed when integrating WSO2 Identity Server. This is a complete reference so no earlier checklist versions need to be consulted.

### Packages to Add

```bash
composer require firebase/php-jwt "^6.0"       # JWT validation for WSO2 tokens
composer require league/oauth2-client "^2.7"    # OAuth2 client for OIDC flows
```

### Config Files to Create

#### config/wso2.php

```php
return [
    'base_url' => env('WSO2_BASE_URL'),
    'endpoints' => [
        'authorize' => env('WSO2_AUTHORIZE_URL'),
        'token' => env('WSO2_TOKEN_URL'),
        'userinfo' => env('WSO2_USERINFO_URL'),
        'logout' => env('WSO2_LOGOUT_URL'),
        'jwks' => env('WSO2_JWKS_URL'),
        'revoke' => env('WSO2_REVOKE_URL'),
    ],
    'clients' => [
        'central' => [
            'client_id' => env('WSO2_CENTRAL_CLIENT_ID'),
            'client_secret' => env('WSO2_CENTRAL_CLIENT_SECRET'),
            'callback_url' => env('WSO2_CENTRAL_CALLBACK_URL'),
            'scopes' => env('WSO2_CENTRAL_SCOPES', 'openid profile email'),
        ],
        'tenant' => [
            'client_id' => env('WSO2_TENANT_CLIENT_ID'),
            'client_secret' => env('WSO2_TENANT_CLIENT_SECRET'),
            'callback_url' => env('WSO2_TENANT_CALLBACK_URL'),
            'scopes' => env('WSO2_TENANT_SCOPES', 'openid profile email'),
        ],
        'mobile' => [
            'client_id' => env('WSO2_MOBILE_CLIENT_ID'),
            'client_secret' => env('WSO2_MOBILE_CLIENT_SECRET'),
            'scopes' => env('WSO2_MOBILE_SCOPES', 'openid profile'),
        ],
    ],
    'jwt' => [
        'issuer' => env('WSO2_JWT_ISSUER'),
        'audience' => env('WSO2_JWT_AUDIENCE'),
        'leeway' => 60,
        'cache_jwks' => true,
        'jwks_cache_ttl' => 3600,
    ],
    'custom_grants' => [
        'otp_verified' => 'urn:custom:otp_verified',
    ],
];
```

#### config/customer_auth.php

```php
return [
    'driver' => env('CUSTOMER_AUTH_DRIVER', 'sanctum'),
    // Options: 'sanctum' (MVP), 'laravel_jwt' (intermediate), 'wso2' (full integration)
    'jwt' => [
        'secret' => env('JWT_SECRET'),
        'algo' => 'HS256',
        'access_ttl' => (int) env('JWT_ACCESS_TTL', 900),
        'refresh_ttl' => (int) env('JWT_REFRESH_TTL', 604800),
    ],
];
```

### Environment Variables to Add

```env
WSO2_BASE_URL=https://wso2.yourcompany.com
WSO2_AUTHORIZE_URL=${WSO2_BASE_URL}/oauth2/authorize
WSO2_TOKEN_URL=${WSO2_BASE_URL}/oauth2/token
WSO2_USERINFO_URL=${WSO2_BASE_URL}/oauth2/userinfo
WSO2_LOGOUT_URL=${WSO2_BASE_URL}/oidc/logout
WSO2_JWKS_URL=${WSO2_BASE_URL}/oauth2/jwks
WSO2_REVOKE_URL=${WSO2_BASE_URL}/oauth2/revoke

WSO2_CENTRAL_CLIENT_ID=central-admin-panel
WSO2_CENTRAL_CLIENT_SECRET=
WSO2_CENTRAL_CALLBACK_URL=${APP_URL}/auth/callback
WSO2_CENTRAL_SCOPES="openid profile email"

WSO2_TENANT_CLIENT_ID=tenant-admin-panel
WSO2_TENANT_CLIENT_SECRET=
WSO2_TENANT_CALLBACK_URL=/admin/auth/callback
WSO2_TENANT_SCOPES="openid profile email"

WSO2_MOBILE_CLIENT_ID=mobile-app
WSO2_MOBILE_CLIENT_SECRET=
WSO2_MOBILE_SCOPES="openid profile"

WSO2_JWT_ISSUER=${WSO2_BASE_URL}/oauth2/token
WSO2_JWT_AUDIENCE=hospital-loyalty-app

CUSTOMER_AUTH_DRIVER=wso2
JWT_SECRET=your-256-bit-secret-key-here
JWT_ACCESS_TTL=900
JWT_REFRESH_TTL=604800
```

### Services to Build

#### JwtValidationService

`app/Services/Auth/JwtValidationService.php`

- `getJwks(): array` -- fetch and cache JWKS from WSO2
- `validateToken(string $token): ?object` -- validate JWT signature and claims
- `getClaims(string $token): ?object` -- extract claims
- `isTokenExpired(object $claims): bool`
- `verifyIssuer(object $claims): bool`
- `verifyAudience(object $claims): bool`

#### LaravelJwtService (Intermediate Step)

`app/Services/Auth/LaravelJwtService.php`

- `generateTokens(Customer $customer, ?string $deviceId, ?string $deviceName): array`
- `validateAccessToken(string $token): ?object`
- `refreshTokens(string $refreshToken, ?string $deviceId): ?array`
- `revokeAllTokens(int $customerId): void`
- `revokeToken(string $tokenId): void`

#### Wso2OAuthService

`app/Services/Auth/Wso2OAuthService.php`

- `getAuthorizationUrl(string $clientType, array $state): string`
- `exchangeCodeForTokens(string $code, string $clientType): array`
- `refreshToken(string $refreshToken, string $clientType): array`
- `getUserInfo(string $accessToken): array`
- `otpVerifiedGrant(string $phone, string $otpToken, string $tenantId): array`
- `revokeToken(string $token, string $clientType): bool`
- `getLogoutUrl(string $idTokenHint, string $postLogoutRedirectUri): string`

#### UserSyncService

`app/Services/Auth/UserSyncService.php`

- `syncCentralAdmin(object $claims): CentralAdmin`
- `syncTenantUser(object $claims, string $tenantId): User`
- `syncCustomer(object $claims, string $tenantId): Customer`
- `mapRoles(array $wso2Roles): string`
- `getUserType(object $claims): string`

### Middleware Changes

#### ValidateJwtToken (replaces auth:sanctum on API routes)

`app/Http/Middleware/ValidateJwtToken.php`

- Extract Bearer token from Authorization header
- Try WSO2 JWT validation first (JwtValidationService)
- Fall back to Laravel JWT if CUSTOMER_AUTH_DRIVER=laravel_jwt
- Verify tenant_id in token claims matches current tenant context
- Load user from database based on claims
- Set authenticated user

### Database Additions

#### customer_refresh_tokens (for Laravel JWT intermediate step)

| Column       | Type               | Constraints                 |
| ------------ | ------------------ | --------------------------- |
| id           | bigIncrements      | PK                          |
| customer_id  | unsignedBigInteger | FK -> customers.id, cascade |
| token_id     | string(64)         | unique, JTI claim           |
| token_hash   | string(64)         |                             |
| device_id    | string(255)        | nullable                    |
| device_name  | string(100)        | nullable                    |
| is_revoked   | boolean            | default false               |
| expires_at   | timestamp          |                             |
| last_used_at | timestamp          | nullable                    |
| timestamps   |                    |                             |

### Database Changes

#### central_admins table

- Add: `wso2_user_id` string(255), nullable, unique
- Remove: `password` column (WSO2 handles auth)

#### users table (tenant staff)

- Add: `wso2_user_id` string(255), nullable, unique
- Remove: `password` column (WSO2 handles auth)

#### customers table

- Add: `wso2_user_id` string(255), nullable, unique

### Admin Panel Changes

#### Replace Filament Login with WSO2 OIDC

- Create `CentralAuthController` with redirect/callback/logout
- Create `TenantAuthController` with redirect/callback/logout (includes tenant context in state)
- Override Filament login page to redirect to WSO2
- Handle WSO2 callback: validate state, exchange code, validate JWT, sync user, create session

### WSO2 JWT Token Claims Structure

```json
{
    "sub": "user-uuid",
    "iss": "https://wso2.example.com/oauth2/token",
    "aud": "hospital-loyalty-app",
    "exp": 1234567890,
    "iat": 1234567890,
    "user_type": "staff|customer|central_admin",
    "tenant_id": "tenant-uuid",
    "tenant_slug": "hospital-abc",
    "email": "user@example.com",
    "phone": "+959123456789",
    "roles": ["admin", "manager", "cashier"]
}
```

### WSO2 Team Requirements

#### Service Providers to Create

| Name                | Type         | Grant Types                            | Callback URL                               |
| ------------------- | ------------ | -------------------------------------- | ------------------------------------------ |
| central-admin-panel | Confidential | authorization_code, refresh_token      | https://admin.loyalty.com/auth/callback    |
| tenant-admin-panel  | Confidential | authorization_code, refresh_token      | https://\*.loyalty.com/admin/auth/callback |
| mobile-app          | Public       | urn:custom:otp_verified, refresh_token | N/A                                        |

#### Custom Claims Configuration

| Claim       | Type   | Source                              |
| ----------- | ------ | ----------------------------------- |
| tenant_id   | String | User attribute or request parameter |
| tenant_slug | String | User attribute or request parameter |
| user_type   | String | central_admin, staff, customer      |
| roles       | Array  | User roles                          |

#### Custom Grant Type

| Name         | URN                     | Parameters                                      |
| ------------ | ----------------------- | ----------------------------------------------- |
| OTP Verified | urn:custom:otp_verified | phone, otp_token (signed by Laravel), tenant_id |

#### Token Configuration

| Setting                | Value                   |
| ---------------------- | ----------------------- |
| Access Token Lifetime  | 900 seconds (15 min)    |
| Refresh Token Lifetime | 604800 seconds (7 days) |
| ID Token Lifetime      | 900 seconds (15 min)    |
| Token Type             | JWT                     |

### Migration Strategy

1. Start with `CUSTOMER_AUTH_DRIVER=sanctum` (MVP)
2. Add `wso2_user_id` columns to central_admins, users, customers tables
3. Implement WSO2 services alongside existing Sanctum auth
4. Switch admin panels to WSO2 OIDC (test with `CUSTOMER_AUTH_DRIVER=sanctum` still)
5. Switch customer auth to WSO2 custom grant (`CUSTOMER_AUTH_DRIVER=wso2`)
6. Remove Sanctum tokens from customer flow
7. Remove password columns from central_admins and users tables (if fully on WSO2)

---

## Timeline Summary

| Week | Focus         | Key Deliverables                                                   |
| ---- | ------------- | ------------------------------------------------------------------ |
| 1    | Foundation    | Project setup, packages, DB schema, models                         |
| 2    | Auth & Core   | OTP auth, PointsService, TierService, QrCodeService                |
| 3    | API Layer     | All API controllers, routes, remaining services, form requests     |
| 4    | Jobs & Health | Background jobs, scheduler, email templates, health endpoints      |
| 5    | Admin Panels  | Central + Tenant Filament panels, resources, widgets, custom pages |
| 6    | Polish        | Testing, security hardening, performance, deployment prep          |
| 7-8  | Buffer        | Bug fixes, load testing, first hospital onboarding, documentation  |

**Total: 6 weeks development + 2 weeks buffer = 8 weeks to production**

---

**Document Version:** 4.0
**Created:** March 2026
**Stack:** Laravel 12, PHP 8.4, stancl/tenancy 3.x, Filament 5.x, Sanctum, Redis, Azure
**Authentication (MVP):** Sanctum sessions for admin panels, Sanctum API tokens with OTP for mobile customers
**Authentication (Future):** WSO2 Identity Server (see Deferred section)
