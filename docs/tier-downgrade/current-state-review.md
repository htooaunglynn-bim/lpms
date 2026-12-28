# Discovery · TD-BE-01

## Verified baseline

The clean backend checkout resolved to /Users/Shared/Developer/work/Pinlon/bim-lpms on pre-develop at d78ff08eb9423bbfb463050aa4270f776e0bab7b, the archived role review change. The work branch is codex/td-be-tier-downgrade. No checkpoint commit was authorized. The sibling Vue migration was on vue-v2 with modified Phase 17 records. Its progress records 17.16 open and Phase 18 unstarted. The backend [Phase 16 report](../../reports/phase-16/owner-review.md) predates that record. Neither is deployment approval.

[Schema evidence](../../reports/phase-16/effective-schema-final.json), tenant migrations and executable Laravel code establish the baseline. UAT data and deployed schema were not queried. Customer.last_visit_at is not a points clock. Tier history can supply an effective date when the destination matches the current tier. It does not cover every initial assignment. Success rows can evidence point activity. No old field represented a separate cycle, warning deadline, policy version or durable review receipt.

## Existing qualification

- TierService::qualifyingPoints reads points_balance except when AryuPolicy::applies selects the existing setup template. That path sums successful uncancelled earn rows on wallet_pay_bill, invoice_bid, invoice_qr_code and pos_earn in (now − 365 days, now]. Redemption does not lower that sum. A fully spent earning can age out. PointsExpiry::days also permits a tier-specific lot lifetime.
- TierService::tierForUpgrade orders active tiers by threshold. TierUpgradePolicy::current uses the existing upgrade policy row and legacy defaults. DepartmentServices::usedByCustomers counts distinct recognized lifetime bill services, merges aliases and historical links, excludes cancelled earns and default department. The current and lower tiers bypass service minima. No new policy uses a tenant name.
- TierReconciler::onLoss tries downward then upward including initial assignment. The baseline Aryu gain path also calls onLoss. ExpirationService::recheckRollingTiers scans primaries with a positive minimum. Those two paths would otherwise revoke grandfathered memberships.
- Customer::save guards active tiers. Membership belongs to the registered primary. Customer::staffStatus excludes unlinked, suspended and deleted accounts. The feature also checks active flags. The inspected customer write requests expose no general manual tier setter. Central re-tier is the explicit manual workflow. No independent production bulk customer import writer was found.
- The active Vue consumer uses src/features/loyalty/contract.ts, IsolatedRetier.vue, OperationInspector.vue and the tenant_tier grants. Its upgrade-policy and re-tier contracts stay unchanged. Staff, Customer and LPMS routes remain in routes/tenant.php. Central uses routes/central.php. Tenant features remain in config/tenant-features.php. No new feature switch is inferred from industry.
- Existing points:expire runs daily, wallet:expire hourly. Horizon monitors default and notifications. TenantTaskRecorder records operational results. The old tier_downgrade_warning is also used after losses. Configured drops need their own completed event.

See the [operation inventory](transaction-trigger-matrix.md) and [implementation evidence](implementation-evidence.md).
