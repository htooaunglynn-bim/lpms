# Migration plan

1. Freeze policy writers and inventory all Central nodes, scheduled commands and operator tools. Preserve outstanding browser markers and reconcile any pre-upgrade uncertain operations through the backend owner. Earlier browser-only attempts cannot be reconstructed automatically.
2. Verify backups, tenant database identity, Central admin security locks, tenant policy schema and the existing operation_effect_receipts migration. Use the approved release migration process per tenant. No shared migration was executed during development.
3. Apply the tenant migration to each approved tenant. Inspect columns and uniqueness, verify the guard row and ensure existing versions, UUIDs, balances and cycle anchors remain untouched. An idempotent table check cannot repair a partial schema. Stop for differences.
4. Qualify all writers on the new backend before permitting writes. Check read-only policy, list and lookup, role denial and synthetic recovery. Keep unqualified tenants frozen.
5. Preserve both tables on rollback. The down method explicitly refuses destructive rollback. Do not reverse a batch containing this migration. Use a separately reviewed forward repair if required.

Fresh and upgrade tests compare schema and prior customer and posting evidence. Disposable test names and the exact runner are documented in the execution record.
