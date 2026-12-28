# Historical full wallet refund reviews

Existing reviews are protected records. Ordinary hospital refunds require an explicit credit amount and customer.update. They cannot replace a protected bill refund or complete a pending review. No new full-refund requests or staff counter confirmations are available.

## Historical origin of existing holds

The following diagram describes how these records were created and the independent decision boundary.

```mermaid
flowchart TD
    A[Request full refund with a stable receipt] --> B{Can earnings be reversed normally?}
    B -->|Yes| C[Existing full refund rules including counter checks]
    B -->|No| D[Zero refund hold and pending WRR review]
    D -->|Requester cancels| E[Cancelled]
    D -->|Supervisor rejects| F[Rejected]
    D -->|Supervisor approves| G{Enough valid points after restoration?}
    G -->|No| D
    G -->|Yes| H{Counter share?}
    H -->|Yes| I[Awaiting confirmation]
    I -->|Trusted confirmation and fresh checks| J[Post one refund and mark approved]
    H -->|No| J
```

## Access and API

Existing wallet-enabled tenants with historical reviews require the existing independent grants below. [Staff financial discovery](wallet-corrections.md#staff-financial-permission-discovery) retains the ordinary correction control. Omit `wallet_refund` from role writes. There is no automatic staff or Admin grant.

| Role level | Permission | Actions |
| --- | --- | --- |
| none | none | No review access |
| view | wallet.refund.review.view | List and inspect |
| request | wallet.refund plus view | Withdraw own pending requests |
| approve | wallet.refund.review.approve plus view | Approve or reject another staff member's pending request |

Existing holders of either working grant can read the queue. Combined direct or inherited grants block writes. A requester who later becomes a reviewer cannot review their own request. Admin cannot approve. Central operators do not decide refunds.

All routes below use `/api/v1/staff` and a tenant staff token.

- GET `/wallet/refund-reviews?status=pending&search=BILL-001&page=1&per_page=15`. Read `data.data` and `data.meta`. Search supports bill aliases, review, hold and completed refund references. Page size is 1–100. Omit status to include all outcomes.
- GET `/wallet/refund-reviews/{uuid}` for staff names, reasons, timestamps, payment, hold and posting links, point estimates, actual amounts and current balances.
- POST `/wallet/refund-reviews/{uuid}/approve`, `/reject` or `/cancel` with only `{"reason":"Receipt and split verified"}` (trimmed, 3–500 characters). Use the review UUID. Successful terminal actions return 200. Rejection and cancellation release the bill but retain the hold.
- 403 means denied, 404 means unavailable, 409 means closed or conflicting and 422 means invalid input or insufficient points. A failed approval rolls back and remains pending. No second settlement is possible.

The historical completion path preserves `ARYU_SETTLEMENT_NOT_FOUND` (404, missing original settlement) and `ARYU_COUNTER_REFUND_CONFIRMATION_REQUIRED` (409, missing or mismatched evidence) for existing integrations. These codes never select a calculation or grant access.

## Counter share

Approval with a counter share returns 202 and `awaiting_confirmation`. Neither balance moves. Only a trusted backend adapter may call `RefundReviewService::confirmCounterRefund($reviewUuid, ['reference' => 'CASH-R1', 'amount' => 35000, 'method' => 'cash'])` after verifying the external refund. The amount and method must match the full original counter share. Identical confirmation retries return the same result. A mismatched or reused receipt fails. Staff cannot supply confirmation. No live counter adapter is included. The public settlement and counter confirmation extensions are disabled.

Points are not reserved while waiting. Recheck the reviewer and live credits at confirmation. On failure the review remains awaiting confirmation. Reconcile any uncertain result against authoritative records before further action. Never pay the counter share again.

## Example and ledger rules

In a historical example using recorded rates, a customer starts with 100,000 MMK and 200 points. A 120,000 MMK bill uses 80,000 wallet, 50 points worth 5,000 and 35,000 cash. The customer earns 11 and later spends all 161 points.

| Event | Wallet MMK | Points | Wallet ledger |
| --- | ---: | ---: | --- |
| Before request | 20,000 | 0 | Original bill payment −80,000 |
| Pending or awaiting confirmation | 20,000 | 0 | REF-1 hold 0 |
| Rejected or cancelled instead | 20,000 | 0 | No additional posting |
| Confirmed and approved | 100,000 | 39 | WLT-REF-APR-… +80,000 |

`wallet_refund_reviews` stores a fresh UUID, WRR-… reference, original bill, requester, decision, estimates and outcome. Its original, hold and refund foreign keys link separate wallet rows. Both refund rows retain the original reversal link. The hold keeps its historical status. Read the separate review status for current state. Count signed postings once. The completed refund has `reference_type=wallet_refund_review`. All existing UUIDs, receipts, bill aliases and point links remain intact.

Restore only valid redeemed lots with their original expiry. Recover the live bill earning from its unused portion first, then usable FIFO credits including restored points. If the earning expired, recover only what was spent. Recalculate tier qualification. Wallet credit uses existing refund expiry and remaining-credit tracking. Never post a negative point balance.

## Historical deployment record · superseded

These original migration instructions describe the stored data. Do not execute them for AR-01–09.

Apply tenant migrations before enabling the routes. The review migration backfills existing supervisor holds and replaces the unique reversal index with a unique completed reversal and one reserved payment per active or approved review. Pause refund writes during migration. Rollback refuses to discard review history. Assign supervisor access via the staff role API. New tenants receive the permission definitions through PermissionsSeeder. Do not reseed an existing hospital to assign a supervisor.

