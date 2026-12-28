# Hospital Loyalty SaaS - ER Diagram

> This diagram shows the original schema design. For the current table inventory below and all columns and relations, use the migrations.

## How to Read

- **Central Database**: `tenants`, `domains`, `central_admins`, `tenant_locations`
- **Tenant Database** (one per hospital): all other entities
- Cross-database references are noted but not enforced at DB level
- Spatie RBAC and Laravel Sessions are shown as summary boxes

```mermaid
erDiagram

    %% =========================================
    %% CENTRAL DATABASE
    %% =========================================

    central_admins {
        bigint id PK
        uuid uuid UK
        string email UK
        string name
        string password
        boolean is_super_admin
        timestamp last_login_at
    }

    tenants {
        string id PK "UUID"
        json data "name, slug, status, contact_*, settings, etc."
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    domains {
        int id PK
        string domain UK
        string tenant_id FK
    }

    tenant_locations {
        bigint id PK
        string tenant_id FK
        string name
        string code "unique per tenant"
        string city
        boolean is_active
    }

    tenants ||--o{ domains : "has"
    tenants ||--o{ tenant_locations : "has"

    %% =========================================
    %% TENANT DATABASE (per hospital)
    %% =========================================

    users {
        bigint id PK
        uuid uuid UK
        string email UK
        string name
        string password
        enum role "admin | manager | cashier"
        bigint location_id "refs central tenant_locations"
        boolean is_active
        enum preferred_language "en | my"
    }

    customers {
        bigint id PK
        uuid uuid UK
        string member_code UK "e.g. ABC-123456"
        bigint primary_customer_id FK "nullable, set on dependents"
        bigint customer_relation_type_id FK "nullable"
        timestamp family_linked_at "nullable"
        boolean can_earn_points
        boolean can_redeem_points
        timestamp approved_at "nullable"
        bigint approved_by "customers.id or users.id, per approved_by_type"
        enum approved_by_type "customer | user | system"
        string phone UK
        string name
        string email UK "nullable"
        date date_of_birth
        enum gender "male | female | other"
        bigint tier_id FK
        decimal points_balance
        decimal lifetime_points
        enum preferred_language "en | my"
        bigint registered_at_location_id
        boolean is_active
        timestamp last_visit_at
        timestamp deleted_at
    }

    tiers {
        bigint id PK
        string name_en
        string name_my
        string slug UK "bronze | silver | gold | platinum"
        int min_points
        decimal points_multiplier
        json benefits_en
        json benefits_my
        string color
        int sort_order
        boolean is_active
    }

    customer_otps {
        bigint id PK
        bigint customer_id FK "nullable"
        string phone
        string otp_code "hashed"
        enum purpose "registration | login | phone_change"
        timestamp expires_at
        timestamp verified_at
        int attempts
    }

    device_tokens {
        bigint id PK
        bigint customer_id FK
        string device_id UK
        string token "FCM"
        enum platform "ios | android"
        string app_version
        boolean is_active
    }

    customer_relation_types {
        bigint id PK
        string name UK
        bigint creator_id FK "nullable, users.id"
        timestamp deleted_at
    }

    point_transactions {
        bigint id PK
        uuid uuid UK
        bigint customer_id FK
        enum type "earn | redeem | adjust | expire | transfer_out | transfer_in"
        decimal points
        decimal balance_after
        string reference_type "polymorphic"
        string reference_id "polymorphic"
        bigint location_id
        string description_en
        string description_my
        timestamp expires_at
        timestamp expired_at
        bigint created_by "staff user_id"
        text adjustment_reason
        json metadata
    }

    rewards {
        bigint id PK
        string name_en
        string name_my
        text description_en
        int points_required
        enum category "discount | service | product | voucher"
        string image_path
        bigint min_tier_id FK "nullable"
        int stock_quantity "null = unlimited"
        date valid_from
        date valid_until
        boolean is_active
        int sort_order
        timestamp deleted_at
    }

    redemptions {
        bigint id PK
        uuid uuid UK
        bigint customer_id FK
        bigint reward_id FK
        int points_spent
        string qr_code UK
        timestamp qr_expires_at
        enum status "pending | validated | expired | cancelled"
        timestamp validated_at
        bigint validated_by "staff user_id"
        bigint validated_at_location_id
        bigint point_transaction_id FK
    }

    invoice_qr_codes {
        bigint id PK
        uuid uuid UK
        string qr_code UK
        string invoice_number
        decimal invoice_amount
        int points_value
        bigint location_id
        bigint generated_by "staff user_id"
        timestamp generated_at
        bigint claimed_by_customer_id FK "nullable"
        bigint point_transaction_id FK "nullable"
        timestamp expires_at
        enum status "pending | claimed | expired"
    }

    qr_scan_logs {
        bigint id PK
        enum scan_type "member_lookup | claim_points | validate_redemption"
        string qr_content
        bigint customer_id FK "nullable"
        bigint scanned_by "staff user_id"
        bigint location_id
        enum result "success | invalid | expired | already_used | not_found"
        string result_message
        json device_info
    }

    settings {
        bigint id PK
        string group
        string key
        text value
        enum type "string | integer | decimal | boolean | json"
    }

    translations {
        bigint id PK
        string group
        string key
        enum locale "en | my"
        text value
    }

    notification_logs {
        bigint id PK
        uuid uuid UK
        bigint customer_id FK
        enum channel "email | push | sms"
        string type
        string subject
        text content
        enum status "pending | sent | failed | bounced"
        timestamp sent_at
        text error_message
        json metadata
    }

    SPATIE_RBAC {
        note roles
        note permissions
        note model_has_roles
        note model_has_permissions
        note role_has_permissions
    }

    LARAVEL_SESSIONS {
        note standard_sessions_table
    }

    %% =========================================
    %% RELATIONSHIPS
    %% =========================================

    %% Tier - Customer
    tiers ||--o{ customers : "tier_id"

    %% Customer - OTP
    customers ||--o{ customer_otps : "customer_id"

    %% Customer - Device Tokens
    customers ||--o{ device_tokens : "customer_id"

    %% Customer - Point Transactions
    customers ||--o{ point_transactions : "customer_id"

    %% Customer - Redemptions
    customers ||--o{ redemptions : "customer_id"

    %% Customer - Notification Logs
    customers ||--o{ notification_logs : "customer_id"

    %% Customer - Family (a dependent row points at its primary)
    customers ||--o{ customers : "primary_customer_id"
    customer_relation_types ||--o{ customers : "customer_relation_type_id"

    %% Customer - Invoice QR (claimed by)
    customers ||--o{ invoice_qr_codes : "claimed_by_customer_id"

    %% Customer - QR Scan Logs
    customers ||--o{ qr_scan_logs : "customer_id"

    %% Rewards
    tiers ||--o{ rewards : "min_tier_id"
    rewards ||--o{ redemptions : "reward_id"

    %% Redemption -> Point Transaction
    point_transactions ||--o| redemptions : "point_transaction_id"

    %% Invoice QR -> Point Transaction
    point_transactions ||--o| invoice_qr_codes : "point_transaction_id"

    %% Staff references (created_by, scanned_by, validated_by, generated_by, approved_by)
    users ||--o{ point_transactions : "created_by"
    users ||--o{ redemptions : "validated_by"
    users ||--o{ invoice_qr_codes : "generated_by"
    users ||--o{ qr_scan_logs : "scanned_by"

    %% RBAC
    users ||--o{ SPATIE_RBAC : "model_has_roles"
```

## Notes

1. **Cross-database references** (not FK-enforced):
    - `users.location_id` references `tenant_locations.id` in the central database
    - `customers.registered_at_location_id` references `tenant_locations.id` in the central database
    - `point_transactions.location_id`, `redemptions.validated_at_location_id`, `invoice_qr_codes.location_id`, `qr_scan_logs.location_id` all reference `tenant_locations.id` in the central database

2. **Polymorphic reference** on `point_transactions`: `reference_type` + `reference_id` can point to `invoice_qr_codes`, `redemptions`, or other sources of point changes.

3. **Sanctum tokens**: Stored in Laravel's `personal_access_tokens` table (standard Sanctum migration). Not shown -- infrastructure concern.

4. **Family members**: Stored on the dependent's own `customers` row. `primary_customer_id` points at the group owner; primaries have it null, and dependents cannot have dependents. The link's relation type, link time, earn/redeem flags and approval (`approved_by` + `approved_by_type`) live on the same row. A customer can belong to only one primary.

5. **Soft deletes**: Applied to `tenants`, `customers`, `rewards`.

6. **Tenants table**: Uses stancl/tenancy convention — all tenant attributes stored in `data` JSON column. Accessed via `$tenant->name`, `$tenant->slug`, etc.

## Tables declared by current migrations

- [Central or framework](../database/migrations) — `telescope_entries`, `telescope_entries_tags`, `telescope_monitoring`.
- [Hospital](../database/migrations/tenant) — .

## Wallet corrections

~~~mermaid
erDiagram
    wallets ||--o{ wallet_transactions : contains
    wallet_transactions ||--o{ wallet_references : reserves
    wallet_transactions ||--o{ wallet_corrections : original_transaction_id
    wallet_transactions ||--o{ wallet_refund_reviews : original_transaction_id
    wallet_transactions ||--o| wallet_refund_reviews : hold_transaction_id
    wallet_transactions o|--o| wallet_refund_reviews : refund_transaction_id
    users o|--o{ wallet_refund_reviews : requested_by
    users o|--o{ wallet_refund_reviews : reviewed_by
    wallet_corrections ||--o| wallet_transactions : correction_id
    users ||--o{ wallet_corrections : requested_by
    users o|--o{ wallet_corrections : reviewed_by
~~~

See [approval and ledger examples](wallet-corrections.md). The posting link uses a unique nullable correction_id.
