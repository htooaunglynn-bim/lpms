# Phase 16 — Schema inventory

Assessment date: 2026-12-20 (Asia/Yangon). This inventory combines checked-in sources with the effective isolated Central and tenant schemas created from those migrations on MySQL 8.4.13. Actual shared schemas and row data were not accessed. Full `SHOW CREATE TABLE`, `SHOW INDEX`, table engine/collation, FK action and migration repository evidence is in [effective schema evidence](effective-schema-evidence.md).

## Central and tenant ownership from source

- Central tables reside in the configured central MySQL connection; tenant models use the tenant connection after host/domain resolution. `config/tenancy.php` uses database tenancy and database-per-tenant naming with configured prefix; cache, filesystem, queue and display timezone bootstrappers are enabled.
- Central `tenants.id` is a string primary key (36 chars); Central `domains` and `tenant_locations` reference it. Central `central_admins` has numeric `id` plus unique immutable UUID, unique email and `is_super_admin`. No UUID is to be rewritten.
- Central Sanctum `personal_access_tokens` uses numeric token row ID and polymorphic `tokenable_type/id`; token value is unique and hashed by Sanctum. Tenant databases have their own structurally similar token table, keeping guards/data isolated.
- Tenant staff `users` stores numeric ID, unique UUID, `role` string and nullable location ID. Spatie `roles` use numeric ID and unique `(name, guard_name)` plus soft-delete timestamp. `model_has_roles` is a polymorphic role pivot; `role_has_permissions` links role and permission IDs. The primary `users.role` representation and pivot are both in use and must be inventoried/reconciled separately.
- Tier and customer membership/history, location use and historical relationships are spread across the tenant `tiers`, `customers`, `tier_histories`, bill/point and content/audience tables; no single complete delete-dependency table exists. Exact FKs/columns are captured in the effective evidence file.
- Tenant `policies_and_terms` records are mutable rows with `type`, status and descriptive version/date fields. The effective migrated schema has no immutable legal document version table, customer legal acceptance table or acceptance FK.
- Tenant `rewards` is referenced from `redemptions` by a restrictive FK; redemptions retain unique UUID, QR code and bill ID, and a link to customer/point transaction. Physical reward deletion is therefore unsafe when redemption rows exist.
- Central one-time impersonation tokens are in `tenant_user_impersonation_tokens`, with token primary key, tenant/user IDs, redirect URL and created time. Source documents single-use deletion on redemption and 60-second expiry; trusted URL policy and session termination still need review.
- Current migration list includes a tenant-local `tenant_profile_idempotency` table, but no generic Central operation-run registry. Profile and wallet idempotency are domain-specific (details in architecture plan).

## Effective isolated schema findings

The disposable snapshot applied **23 Central and 68 tenant migrations** and contains **28 Central and 65 tenant tables**. All captured tables use InnoDB and `utf8mb4_unicode_ci`. There are **18 Central and 60 tenant foreign-key constraints**. The exact column definitions, nullability, unique and secondary indexes, storage engines, collations, FK update/delete actions and migration names are captured in the linked evidence file. Counts include the `migrations` repository table in each database.

- Central `central_admins.id` is `BIGINT UNSIGNED AUTO_INCREMENT`; UUID is `CHAR(36) NOT NULL UNIQUE`, and email is unique. `tenants.id` is `VARCHAR(36)` primary key with tenant metadata stored as JSON. `domains.domain` is unique and `domains.tenant_id` cascades on tenant delete/update. `tenant_locations` has a unique `(tenant_id, code)` and cascades on tenant delete/update.
- Tenant `users.id` is `BIGINT UNSIGNED AUTO_INCREMENT`; UUID is `CHAR(36) NOT NULL UNIQUE`, email is unique, primary `role` is non-null `VARCHAR(50)` defaulting to `cashier`, and `location_id` is nullable with **no FK**. `customers` has a unique UUID/member code and generated nullable unique primary phone/email keys. The effective DDL lists each customer and location reference and its actual constraint separately.
- Tenant role/permission tables use numeric IDs. `roles` has unique `(name, guard_name)` and nullable `deleted_at`; `permissions` has unique `(name, guard_name)`. `model_has_roles` and `model_has_permissions` are polymorphic pivots keyed by numeric model ID/type; their model IDs have no FK. `role_has_permissions` links role and permission rows. Role/permission FK deletes cascade.
- Central and tenant each have a separate Sanctum `personal_access_tokens` table with numeric row ID, unique hashed token value and polymorphic tokenable columns; no FK can bind the polymorphic subject. Identity conventions remain unchanged.
- `tier_histories.customer_id` cascades on customer deletion, `from_tier_id` is set null, and `to_tier_id` is restricted. `customers.tier_id` is set null. `rewards.category_id` is set null; `redemptions.reward_id` is nullable but restricts reward deletion, redemption customer deletion cascades, and point transaction deletion sets the reference null. Historical references must be assessed from both effective FKs and non-FK columns before deletion.
- `policies_and_terms` has nullable descriptive `version`, `type`, status/content/file fields and a creator FK; there is no immutable version table or customer acceptance record/FK in either captured schema. This is an effective finding for the checked-in migrations on this MySQL version, not proof about shared or production drift.
- `tenant_user_impersonation_tokens` uses token as primary key, tenant ID FK cascading on tenant deletion, user ID `VARCHAR(36)` without FK, nullable guard and a required redirect URL. It has no expiry column; source enforces the short lifetime in application logic.
- `tenant_profile_idempotency` has unique `(scope, actor, operation, key)`, request hash, state, JSON result and required expiry. No generic Central operation-run table is present.
- No `jobs`, `job_batches`, `cache` or `cache_locks` tables were created. Central has `failed_jobs`; tenant has none. This matches the test configuration’s sync queue and array cache and does not establish production topology.

No application/customer content was seeded. The only synthetic row was the Central tenant descriptor required by `tenants:migrate`; schema evidence contains no row values.

## Test/queue/cache and locking source facts

- Compose test override used local MySQL 8.4.13. This does not establish production DB version. In source, `config/queue.php` default is env-driven `database`, `config/cache.php` default env-driven `database`; active `APP_ENV=testing` config was observed as queue `sync` and cache `array` from PHPUnit config. The test stack did not run Horizon. `config/horizon.php` uses Redis connection `default`; this is configuration, not proof of a running worker.
- Central migration history does not define a general operation/idempotency table. Laravel base cache/job tables may be selected by environment; do not assume they exist in production or that they provide operation recovery. Queue table state and any schema are environment-specific.
- MySQL 8.4.13 is the only directly observed DB engine for the isolated baseline. Lock semantics and unique constraint behavior are compatible with target DB only if production uses a sufficiently compatible MySQL/MariaDB version; production is unverified.

## Schema verification limit

This is the effective schema produced by checked-in migrations on MySQL 8.4.13, not a comparison against shared, UAT or production drift. Test schemas created by Pest were cleaned by the harness. The named synthetic schema snapshot remains in the disposable Stage 0 stack through remaining isolated QA; stop and remove only that isolated stack after evidence and QA outputs are safely recorded. No shared Central, Pinlon or Aryu schema was queried.
