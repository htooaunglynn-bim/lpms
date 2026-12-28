# LPMS domain rules

This index records existing approved policies. The linked specifications and owner decisions remain the authority.

## Identity and history

- Preserve existing UUIDs, bill references, service IDs and ledger relationships. Human-readable references belong in reference fields.
- Tenant capabilities depend on explicit configuration and permissions. Tenant names and industries confer no capabilities.
- Re-tiering preserves points, bills and historical service identifiers. Committed chunks are never automatically rolled back. See [Phase 16 implementation](../reports/phase-16/implementation-roadmap.md) and the re-tier regression and runtime evidence there.

## Financial rules

- Wallet arithmetic uses exact MMK values and atomic balance and ledger updates. Top-ups earn no points.
- Wallet and point expiries are independent. Preserve existing credit expiries and consume earliest-expiring credits first.
- [Wallet corrections](wallet-corrections.md) require separate request and approval grants, independent reviewers and sufficient unspent original funds.
- [Wallet refund reviews](wallet-refund-reviews.md) require independent approval. Restore valid redeemed points before recovering earned points. Reject shortfalls and self-review. Counter settlement requires trusted independent confirmation.

## Qualification and access

- Count distinct qualifying services over the customer's lifetime. Preserve service identity across renames. Apply each tenant's configured qualification policy.
- Central tenant writes require a reason of 3–500 characters. Notification is opt-in and its outcome remains separate from the committed change.
- Verify tenant identity, resource state, features, permissions and operation eligibility on the backend. See [API compatibility](../reports/phase-16/api-compatibility-matrix.md) and [operational restrictions](../reports/phase-16/operational-recovery-plan.md).
- Deleted role restoration must account for existing holders. Review the current dependency revision before restoring. See the tenant role service and its regression tests.

## Phase 17.16 verification references

The existing role restoration and financial separation rules are covered by
[archived assignment regression tests](../tests/Feature/Api/Central/TenantRoleTest.php)
and the [tenant role service](../app/Services/Central/TenantRoleService.php).
Archived reassignment preserves account history and requires a current review.

Legal media access is covered by
[asset access tests](../tests/Feature/Api/Central/LegalAssetAccessTest.php)
and the [tenant asset controller](../app/Http/Controllers/TenantAssetsController.php).
Current active document media remains publicly addressable. Historical downloads
use the authorized version endpoints and their integrity checks. Existing
acceptance records and immutable versions remain unchanged.
