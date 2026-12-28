# Tenant schema

Only database/migrations/tenant/2026_12_21_000001_create_tier_downgrade_tables.php is new. The existing customer and history rows keep their identities. Version 0 carries empty settings and no business policy. The tenant database is the isolation boundary. Cross-database references to Central operators are UUID evidence only.

```mermaid
erDiagram
 CUSTOMERS ||--o| TIER_CYCLES : owns
 TIER_POLICIES ||--o{ TIER_CYCLES : governs
 TIER_POLICIES ||--o{ TIER_REVIEW_RUNS : schedules
 TIER_REVIEW_RUNS o|--o{ TIER_DECISIONS : evaluates
 CUSTOMERS ||--o{ TIER_DECISIONS : receives
 TIER_DECISIONS o|--o| TIER_HISTORIES : references
 POINT_TRANSACTIONS }o--|| CUSTOMERS : belongs
```

These are logical relationships. No cascade can remove history. tier_policies stores version, normalized settings, operator, trimmed reason, unique signed preview and activated_at. tier_cycles uses customer_id as primary key, last_posting_id for replay, version and nullable UTC activity_at, achieved_at, inactivity_at, review_at, downgraded_at, due_at, warning_at and rolling_at. Each deadline has a composite version, date, customer index. No synthetic historical timestamps.

tier_review_runs uses UUID, version, operator, reason, state, start/finish, failed count and sanitized code. tier_decisions holds an independent UUID, unique effect, member, version, optional run UUID, trigger, evidence, UTC time, event and dispatch state. Indexed customer, run and dispatch fields support diagnosis. A scheduled receipt key includes version, customer, phase and due time. A point-driven key includes version, trigger and immutable posting UUID.

The existing tier_histories.trigger_reason enum includes points_lost and manual, with no dedicated inactivity value. The compatibility row uses points_lost for a downward transition. Read tier_decisions.trigger and evidence.history_uuid for the precise cause. A drop never creates a point debit. No changes to point_transactions, point_ledger_entries, department mappings, wallet references, permissions or Central schema.

## Clock boundaries

Raw ledger and history aggregates have no offset. Activation interprets these using app.timezone before writing UTC activity_at, achieved_at and rolling_at. RollingWindow uses the same application-local 365-day cutoff as TierService::qualifyingPoints for the first and subsequent credits. The cycle clock stays in UTC regardless of the display timezone. The correction requires no migration, ledger rewrite or expiry change.
