# Aryu endpoint implementation plan

**Superseded scope · 2026-12-28** AR-01–09 retire template-selected financial processing. Aryu uses `hospital-standard`. Opening credit, cashier and settlement are unavailable. WP supersedes the earlier wallet policy restriction with [explicit opt-in](features.md#wallet-extension-availability). The historical proposal and implementation record below do not authorize activation, migration, role changes or new rate settings. Use the current [staff](api-contract/aryu-frontend.md) and [mobile](api-contract/aryu-mobile.md) contracts.

2026-12-24 · Proposed backend work only. No migration, feature activation or release is authorized by this document.

The target is one tenant API with opt-in capabilities. An unchanged Pinlon tenant must retain its current routes, payloads, permissions, financial behavior and jobs. Capture the baseline before implementation. Use the [domain rules](domain-rules.md), [correction rules](wallet-corrections.md), [refund reviews](wallet-refund-reviews.md) and [owner decisions](../reports/phase-16/owner-decisions.md) as constraints.

The inputs are the mobile prototype in `aryu-mobile-prototype/mobile/index.html` and the staff prototype in `aryu-dashboard-prototype/src`. The mobile demo cashier is a staff workflow. Keep mobile wallets read-only. Retain OTP, identity review and existing authentication rules. Do not reproduce prototype shortcuts such as direct ledger edits, arbitrary refund amounts or a single shared earn and spend rate.

## 1. Establish isolation before adding routes

1. Snapshot staff, customer and LPMS responses, permissions, feature discovery, CSV headers, tenant docs and resulting ledger rows for disposable Pinlon and Aryu fixtures. Include a third tenant with `wallet` enabled and a different policy.
2. Register the proposed switches below in [tenant-features.php](../config/tenant-features.php), all defaulting to false. Use [TenantFeatures](../app/Support/Features/TenantFeatures.php) and existing Central `GET/PUT /api/central/v1/tenants/{tenant}/features`. Store explicit overrides only. Preserve defaults, templates, existing overrides and grants. Never switch features on by domain, ID, industry or seed migration.
3. Enforce dependencies at configuration time and again at request, service and job execution. The existing registry merges overrides with defaults. A stored true value alone cannot prove that its parents are active. Keep the original template condition as the existing financial policy check for the `aryu-standard` template. It does not activate endpoints. Reject incompatible configurations. Do not alter tier, points, POS or bill cancellation policy to enable these extensions.
4. Maintain tenant host initialization, active tenant, token scope, permission, ownership and operation eligibility checks. Use tenant-scoped model binding and cache, queue, file and idempotency keys. Disabled new routes return 404 `FEATURE_DISABLED` after the applicable authentication checks. Shared routes keep prior behavior, omit gated fields and retain all authorization checks. Ensure disabled inputs cannot persist data or trigger wallet queries. Keep existing staff/customer feature maps unchanged for tenants without these switches by omitting new inactive keys there. Central must see all configurable keys.

| Proposed switch | Required conditions | Scope |
|---|---|---|
| `customer_company` | Customer registration or authorized profile access | Optional company name |
| `wallet_reporting` | `wallet` | Staff balances, filters, details, dashboard and export |
| `wallet_activity` | `wallet` | Customer receipts, links and expiry |
| `wallet_alerts` | `wallet` | Top-up and payment notifications |
| `wallet_opening_credit` | `wallet`, current Aryu policy | Initial top-up on creation |
| `wallet_cashier` | `wallet`, current Aryu policy | QR lookup and split preview |
| `wallet_settlement` | `wallet_cashier`, `pos_integration`, trusted integration configured | Settlement and counter confirmation |
| `wallet_policy_settings` | `wallet`, `staff_settings`, current Aryu policy | Editable wallet policy |
| `customer_archival` | Separate owner decision and dedicated permission | Deferred soft deletion |

Do not expose a new capability through an existing permission alone. Reuse appropriate view and operation permissions, add explicit grants for new privileged actions such as export and policy changes, and leave those grants unassigned by default. Central changes require a trimmed 3–500 character reason, operator audit and an unchecked optional admin notice sent only after success. Verify those requirements on the existing Central writer before using it.

## 2. Deliver profile and read endpoints

All paths below are relative to `/api/v1`. Use [staff routes](../routes/tenant/frontend.php), [customer routes](../routes/tenant/mobile.php) and [LPMS routes](../routes/tenant.php). Each row is an implementation and test unit.

| Method and path | Change | Acceptance criteria |
|---|---|---|
| POST `/customer/register` | Extend | Optional trimmed `company_name` under `customer_company`. Do not change registration, OTP or identity requirements. |
| POST `/staff/customers` | Extend | Same company rule. Phase 3 adds independently gated initial credit. |
| PATCH / PUT `/staff/customers/{customer}` | Extend | Omission preserves company, explicit null clears it. Cover existing multipart updates too. |
| GET `/staff/customers` | Extend | Return company and MMK balance under their respective switches. Apply inclusive min/max balance filters before pagination. |
| GET `/staff/customers/{customer}` | Extend | Same fields and access rules as the list. No wallet creation on read. |
| GET `/staff/reports/customer-master/export` | Extend | Add MMK balance for authorized reporting tenants only. Match customer date and tier filters. |
| GET `/staff/wallet/transactions` | Extend | Add customer UUID and tier UUID filters alongside date, type and search. Document current tier as the proposed filter basis. |
| GET `/staff/wallet/transactions/export` | New | Stream CSV using exactly the list query and ordering. Authorize export separately, audit it and neutralize spreadsheet formulas. |
| GET `/staff/wallet/transactions/{uuid}` | New | Require transaction view. Return original and effective values, correction and refund state and authorized actor information. Register the literal export route first and constrain UUIDs. |
| GET `/staff/dashboard` | Extend | Bounded recent wallet activity only with transaction view. Reuse the history query and exclude private notes. |
| GET `/customer/wallet/transactions/{uuid}` | New | Scope to the authenticated customer's authorized wallet history before UUID lookup. Foreign records return 404. Show receipt amounts, split, earned and redeemed points, dates and safe references. Exclude staff-only fields. |
| GET `/customer/points/history` | Extend | Add nullable `wallet_transaction_uuid` for visible linked point entries. Resolve persisted earn/redeem links, never match by amount or timestamp. |
| GET `/customer/wallet/expiring` | New | Return remaining spendable MMK grouped by recorded expiry in a bounded date window, ordered by expiry. Exclude exhausted, expired and non-expiring lots. |

Add a nullable company column in a tenant migration, with no backfill. Use explicit request allowlists and resources. Follow existing primary and linked-account rules for wallet visibility. Use set-based queries with stable pagination, distinguish an authorized zero balance from withheld data and test query counts. Do not call `walletFor()` in a list loop. Reuse [WalletService](../app/Services/Wallet/WalletService.php) history and ledger semantics. Check actual query plans before adding tenant indexes.

## 3. Configure policy and cashier operations

| Method and path | Change | Acceptance criteria |
|---|---|---|
| GET / PUT `/staff/settings` | Extend | Under `wallet_policy_settings`, expose and validate `wallet.expiry_days` (0–3650), `wallet.point_spend_mmk` and `wallet.point_earn_unit_mmk` (positive whole MMK). Audit before/after values. Preserve existing unrelated settings and existing read access. |
| POST `/staff/customers` | Extend | Optional opening credit requires both creation and top-up authority, whole positive MMK and a unique receipt. Atomically create the customer and post through `WalletService::topUp`. Bind a stable operation key before creation so a duplicate cannot create a second customer. |
| POST `/staff/customers/qr/validate` | New | Validate the existing member QR format, tenant component, member status and cashier access. Rate limit and return minimal member data. QR possession never authorizes a payment. |
| POST `/staff/customers/{customer}/wallet/preview-payment` | New | Accept bill reference, line amounts and eligibility, wallet amount and points. Return provisional discount, wallet share, counter remainder and estimated earnings. No reservation, expiry posting, wallet creation, alert or ledger write. |

Extract a single pure calculator from settlement. Use exact MMK arithmetic. Require line totals to match the bill. Discount equals points times spend rate and cannot exceed eligible charges. Counter remainder equals bill less discount and wallet share. Earn whole points by flooring eligible charges after discount divided by the earn unit. Recheck fresh balances and policy under lock at settlement. Tier expiry overrides take precedence on new credits. Zero default wallet days means no expiry absent an override. Never retime existing credits or change point expiry implicitly.

## 4. Integrate trusted settlement and refunds

The existing staff pay-bill action cannot settle an Aryu bill from staff input. The internal service needs a staff actor and independently confirmed bill data. The following handoff is proposed pending agreement with the trusted bill source on authentication, references, actor binding and status reconciliation.

| Method and path | Change | Acceptance criteria |
|---|---|---|
| POST `/staff/customers/{customer}/wallet/pay-bill` | Extend only for opted-in settlement | Require explicit opt-in to the pending flow from updated clients. Record an authorized pending request bound to staff, customer, bill, split, policy version and expiry. Return 202 plus operation UUID. Never post funds here for Aryu. Preserve all legacy paths with the switch off. |
| POST `/public/{posSlug}/wallet/settle` | New | Load the pending request, verify trusted bill lines, eligibility, counter receipt and exact split. Reauthorize the stored staff actor. Call `WalletService::settleAryuBill` once. |
| POST `/staff/customers/{customer}/wallet/refund` | Extend only where needed | Retain full original-bill refunds and supervisor holds. Persist a pending request for an ordinary refund that needs independent counter proof. Never accept staff confirmation. |
| POST `/public/{posSlug}/wallet/refund-confirmation` | New | Match original payment, request or review UUID, unique external receipt, full counter amount and method. For approved reviews awaiting confirmation call `RefundReviewService::confirmCounterRefund`. For ordinary requests call `WalletService::refundAryuBill` with trusted proof and the original authorized requester. |

- Require matching domain, per-tenant slug, LPMS token, POS throttling and operation-specific trusted source authorization. An ordinary LPMS token alone must not attest payment. Never trust a caller-supplied staff ID. Reject stale, mismatched or out-of-order confirmations without posting.
- Persist tenant-local operation records with unique business references, normalized request fingerprints, actor, state and result links. Lock the operation and affected records in a consistent order. Commit the ledger, balance, linked points, tier effects and operation result together. Preserve original UUIDs and both original and corrected bill references. Identical replays return the recorded outcome, conflicting reuse returns 409.
- Provide read-only lookup by operation UUID through gated staff wallet history, including pending requests without ledger entries. Return pending status separately from posted rows. Agree on authenticated source-side status lookup before activation. On timeout reconcile by reference before any resubmission. If external money moved but local validation fails, flag reconciliation and prevent a second charge or refund.
- Preserve independent review, no self-approval, restoration of valid redeemed points before recovery, and no negative balances. Rejected or cancelled reviews post nothing. Do not bypass review through a callback. Do not change legacy POS processing or duplicate invoice earnings.

## 5. Notify and resolve deferred scope

- Extend GET `/customer/notifications` through its existing feed. With `wallet_alerts`, record one notification intent per committed top-up or payment and recipient. Dispatch after commit in the correct tenant. Deduplicate replays and retain read/read-all behavior. Separate processing, provider acceptance and delivery. A notification failure must not reverse a posting.
- Defer DELETE `/staff/customers/{customer}` until the owner defines retention, linked accounts, balances, unresolved operations, restoration and session invalidation. The current staff resource excludes destroy. Keep suspension available. If approved, use a dedicated permission and switch, soft deletion, reason and audit. Preserve every financial and identity reference. Do not reuse mobile self-deletion.

## 6. Verification and rollout

| Fixture or failure | Required evidence |
|---|---|
| Unchanged Pinlon, before and after tenant migrations | Same existing status codes, response keys, exports, permissions and feature maps. New routes unavailable. No new wallet records, notifications or settings writes. Run existing mobile, staff, POS, cancellation, point expiry and distinct-service tier tests. |
| Aryu with switches off, each switch alone, missing parent and revoked access | No access by template alone. Existing wallet history, top-ups, corrections, refund reviews and tier behavior continue unchanged. No dependency bypass. |
| Two tenant hosts with identical member codes and bill references | Reject foreign QR, tokens, slugs, UUIDs and callbacks. Alternate tenants in one worker and verify no leaked cached settings, exports or jobs. |
| Authorized Aryu cashier | Start at 200 points, top up 100,000 MMK, pay an eligible 120,000 bill using 50 points at 100 MMK and 80,000 wallet. Expect 35,000 counter, 11 earned at 10,000 MMK, 161 points and 20,000 wallet. Both receipt links resolve to one settlement. |
| Boundary and failure tests | Cover all-points and zero-wallet payments, ineligible lines, expired lots, changed rates, simultaneous spending, duplicate and conflicting callbacks, lost responses, refund shortfalls, correction aliases, failed delivery and disabled workers. Assert exact ledger counts and balances. |

For each slice add Pest coverage under `tests/Feature/Api/V1/aryu`, `pinlon` and Central tenant feature tests as applicable. Update [endpoint index](api-contract/endpoints.md), [OpenAPI snapshot](api-documentation.yaml), controller groups, tenant documentation pruning and audience guides as contracts land. Keep the four existing documentation sections.

Run PHP syntax checks, targeted Sail Pest suites, `./vendor/bin/sail pest tests/Feature/OpenApi/ApiDocsGroupingTest.php` and `./vendor/bin/sail pint --dirty --test`. Record results and skips. The owner runs the full isolated suite and E2E scripts including `scripts/e2e-aryu-wallet.sh` on designated disposable fixtures with synthetic confirmations. No real providers or shared data resets.

Release additive schema first with all switches off. Compare Pinlon against baseline before and after each activation. Enable reads first on an approved test tenant, then cashier preview, then trusted writes only after both settlement and refund reconciliation pass. Enable alerts separately. To roll back, stop new requests, reconcile pending external operations under controlled access, disable affected switches and retain all receipts, audit and ledger evidence. Never drop data or fall back to unconfirmed settlement. Production remains subject to D-18.

## Implementation record

2026-12-24 · Backend source and isolated fixtures. No tenant activation, shared migration or deployment. This section records the implemented contract where it differs from the proposal above.

### Central configuration and prerequisites

- Apply the two additive tenant migrations in an approved environment before activation. They add nullable `customers.company_name`, wallet operations and inbox intents. Existing row IDs and credit expiry dates are unchanged.
- The eight implemented switches in the phase 1 table default off. There is no archival switch or DELETE route. Central controls the overrides. Disabled extensions are absent from client discovery. Existing wallet routes retain their original parent gate.
- The permissions seeder defines `wallet.export` and `wallet.policy.update` without assigning them to built-in roles. Existing tenants need explicit permission provisioning and approved grants. Do not reseed shared data. Policy edits require an admin with the policy grant. The ordinary settings read contract remains available.
- The real settlement adapter is pending. Central rejects activation unless a server-side implementation of [TrustedWalletSource](../app/Services/Wallet/TrustedWalletSource.php) is bound and configured for the selected tenant. Never bind the test verifier outside tests. Require separate authenticated payment and refund evidence. Verify the actual operation, tenant, receipt, customer, item amounts and eligibility, points, MMK and counter share against the external system. Confirm source-side status and recovery procedures before enabling it. The LPMS token alone cannot satisfy this contract.

### Staff and customer clients

- `customer_company` accepts a nullable company name up to 160 characters on mobile registration and staff create/update. With `wallet_opening_credit`, staff create accepts `opening_credit.amount` and `opening_credit.reference`. Creation and top-up permissions are both required. The receipt serves as the business key. Duplicate creation can return phone validation or receipt conflict. Reconcile through customer and wallet history before taking further action.
- Staff customer list accepts inclusive `min_balance` and `max_balance`. List/detail expose `wallet_balance`. The customer master export includes balance for authorized staff. Wallet history and CSV accept `customer_uuid` and the existing numeric `tier_id` for current tier. Dashboard shows up to five recent postings with transaction access.
- Mobile points history includes nullable `wallet_transaction_uuid` under `wallet_activity`. Receipt and expiring-credit endpoints follow effective primary wallet ownership. `wallet_alerts` records one intent per new top-up or payment. After commit, publish only to the member inbox, honoring disabled preferences. Inbox publication does not establish reading, push acceptance or external delivery. Failed publication leaves the intent unprocessed for investigation. There is no scheduled replay worker.
- Cashier QR validation takes `qr_code` in the existing member format. Preview accepts `bill_reference`, `bill_amount`, ordered `items` with integer amount and boolean eligibility, optional `wallet_amount` and `points`. Staff pay-bill additionally requires `request_confirmation=true` to start a trusted handoff. Use the primary customer and a staff account with transaction view and customer view/update. The estimate reserves nothing.
- A counter refund uses the existing staff refund permission, reference, original bill reference and optional reason. Set `request_confirmation=true` to obtain an ordinary pending operation when counter evidence is required. Existing review holds take priority. Cashless refunds retain their existing behavior.
- On 202 distinguish an operation UUID from a supervisor review. Query `GET /api/v1/staff/wallet/operations/{uuid}` as the requesting staff member with transaction view. Pending requests expire after 15 minutes. Never re-charge, re-refund or automatically retry on a lost response, expiry or `reconciliation_required`. Preserve the reference and reconcile independently. No automatic release of an expired refund reservation is implemented.

### Trusted callbacks and verification

The [endpoint index](api-contract/endpoints.md) and [OpenAPI snapshot](api-documentation.yaml) list the nine additional routes including operation status. The callback uses the tenant's own slug and LPMS token plus independent verification. Settlement requires the operation UUID, customer UUID, bill reference in `reference`, unique receipt, wallet amount, points and confirmed bill with ordered items, total, counter amount and method. Refund confirmation requires either the operation UUID and refund reference or the awaiting review UUID and review reference, plus original bill reference, customer UUID, receipt, exact counter amount and method. A matching completed callback returns its previous result. Conflicting evidence must be investigated.

Before rollout, verify the signed production-source contract, review callback path, concurrent competing writers, crash recovery, expired reservation reconciliation, tenant permission provisioning, and mixed-version rollback on disposable fixtures. The test suite uses a synthetic source and does not prove these deployment properties. The project owner runs `./scripts/pest-isolated.sh --compact` from this checkout using the existing backend Compose project. Expect zero failures and review every skip. The existing Aryu E2E script assumes a separately designated disposable environment. Do not run it against shared tenants.
