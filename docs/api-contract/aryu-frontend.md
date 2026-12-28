# Aryu dashboard frontend · API integration guide

For the React dashboard in `aryu-dashboard-prototype/src`. This guide maps the mock `AppContext` methods to Laravel requests. It describes the backend source in this checkout. The examples use synthetic values. Confirm migrations, feature activation and permissions in the target environment before enabling controls.

Aryu uses `hospital-standard`. Read effective features, balances and grants from the tenant API. A wallet payment uses the ordinary staff bill endpoint. Never submit a pending settlement, staff confirmation or counter refund through this workflow.

## 1. Client setup and access

Base URL = configured tenant origin + `/api/v1/staff`. For local development an example is `http://aryu.localhost/api/v1/staff`. Use HTTPS outside local development. All paths below are relative to this base unless they start with `/api/`. A customer UUID from another host is invalid even when the member code looks identical.

```http
GET /api/v1/staff/customers?page=1&per_page=20 HTTP/1.1
Host: aryu.localhost
Accept: application/json
Authorization: Bearer <staff-access-token>
```

Use JSON bodies with `Content-Type: application/json` except file uploads. For multipart use `FormData` and let the browser set the boundary. GET requests have no body. The only unauthenticated staff request in this guide is login. Keep tokens out of URLs, logs and persisted mock state. Key caches by tenant, staff UUID, resource and filters. Clear them on account or host change.

### LoginPage and Layout

**POST /login** · required email and password, optional `device_name` up to 100 characters.

```json
{"email":"operator@example.invalid","password":"<entered-password>","device_name":"Cashier browser"}
```

**HTTP 200 response excerpt**

```json
{
  "success":true,
  "data":{
    "access_token":"<staff-access-token>",
    "token_type":"Bearer",
    "user":{
      "uuid":"aaaaaaaa-aaaa-4aaa-8aaa-aaaaaaaaaaaa",
      "name":"Example Operator",
      "role":"cashier",
      "is_active":true,
      "permissions":{"customer":"edit","transaction":"view","dashboard":"view"}
    },
    "permission_resources":{"actions_by_resource":{"customer":["view","create","update","delete"]}}
  }
}
```

| Request | Response and purpose |
|---|---|
| `GET /me` | Staff fields and `permission_resources` directly inside `data`. Login nests the staff record under `data.user`. Rehydrate the session and refresh permissions. |
| `GET /features` | `data.features` is a boolean map. Missing optional keys mean disabled. Fetch before requesting gated data. |
| `PUT /me` | Send changed self-service fields such as `{"name":"Example Operator"}`. Returns the updated user. Changing a password requires matching confirmation. |
| `POST /logout` | Empty body. HTTP 200 with `data:null`. Clear the session and sensitive state. A network failure leaves revocation unconfirmed. |

Use the returned resource catalog and levels to calculate ordinary actions. `view`, `edit` and `full` apply to the actions supported for that resource. Do not translate prototype “manager” into Laravel admin. Dedicated wallet grants can be absent from the general resource matrix. Never infer an approval, export or policy grant from a role label. Use explicitly available grants or an authorized role configuration, fail closed when unknown, and handle 403 even when an action was visible.

**Example feature response excerpt**

```json
{
  "features":{
    "wallet":true,
    "customer_company":true,
    "identity_verification":false,
    "wallet_reporting":true,
    "staff_settings":true,
    "wallet_policy_settings":true
  }
}
```

| Capability | Dashboard behavior |
|---|---|
| `wallet` | Core member wallet, history, top-up, refund and correction APIs. Check the actor's permissions for each action. |
| `wallet_reporting` | Balance columns, min/max filters, staff transaction detail and CSV, dashboard activity and customer export balance. |
| `customer_company` / `identity_verification` | Company and identity fields operate independently. |
| `wallet_policy_settings` | Opt-in policy editor. Also requires `wallet`, `staff_settings`, Admin and `wallet.policy.update`. |
| `wallet_opening_credit`, `wallet_cashier`, `wallet_settlement` | Unavailable even with stored overrides. Treat omitted keys as disabled. Hide the corresponding inputs and actions. |
| `wallet_activity` / `wallet_alerts` | Mobile receipts and inbox events. They grant no staff authority. |

Central owns these switches. The staff app must not call Central to enable them. Never choose rates or permission rules by hostname. Existing Pinlon clients must continue using their existing paths and settings.

### Response conventions

Unless stated, success is HTTP 200. Examples abbreviated to `data` omit the outer `success` and `message` fields. Response objects show the fields used by the screen. Use `error_code` and HTTP status for branching, never localized message text.

```json
{
  "success":true,
  "message":"Customers retrieved.",
  "data":[{"uuid":"11111111-1111-4111-8111-111111111111","name":"Example Member"}],
  "meta":{"current_page":1,"per_page":20,"total":1,"last_page":1,"from":1,"to":1}
}
```

Ordinary lists use `data[]` and `meta`. Corrections and refund reviews use nested paging described below. Some unpaginated collections return `meta:null`. Reset page to one when filters change. Cancel stale reads. Never automatically retry a write after a timeout or a new login.

## 2. DashboardPage

**GET /dashboard?year=2026** · `dashboard.view`. Year is optional. Sample `data` excerpt follows.

```json
{
  "summary":{"total_patients":140,"total_available_points":"12500","total_redeemed_points":"900","total_expired_points":"70"},
  "enrollment_growth":[{"month":1,"month_name":"January","count":12}],
  "tier_segmentation":{"total":140,"tiers":[{"id":2,"name_en":"Gold","slug":"gold","count":35,"percentage":25}]},
  "redemption_trend":{"yearly_total":"900","monthly":[{"month":1,"month_name":"January","points":"80"}]},
  "recent_wallet_transactions":[{"uuid":"22222222-2222-4222-8222-222222222222","type":"pay_bill","amount":-80000,"created_at":"2026-12-24T10:00:00+06:30"}]
}
```

- Label `total_patients` as the returned member total. If the prototype requires active and suspended counts, use `meta.total` from the corresponding authorized customer lists and label the exact scope. Never subtract populations with different filters.
- Display points separately from MMK. Summary totals may be formatted strings. Use `GET /tiers` for the tier catalog count.
- Recent postings are limited to five, require reporting and `transaction.view`, and omit notes. Missing means unavailable. An empty list means no rows.

## 3. CustomersPage, customer drawer and forms

### Browse and inspect

| Request | Access | Data |
|---|---|---|
| `GET /customers?page=1&per_page=20&q=Example&tier_id=2&min_balance=1000&max_balance=150000` | `customer.view` | Non-suspended list. Report filters are inclusive and applied before pagination. |
| `GET /customers/suspended?page=1&per_page=20` | Admin and `customer.view` | Separate suspended list. |
| `GET /customers/{customer}` | `customer.view` | One staff customer. Historical access can include deleted records. Never assume they are writable. |
| `GET /customers/{customer}/wallet` | `customer.view` and wallet | `{"balance":100000,"points_balance":200,"point_spend_mmk":10000,"point_earn_unit_mmk":100,"point_value_mmk":10000}`. Use fresh values before a cashier action. |
| `GET /customers/{customer}/qr-code` | `customer.view` | `{"member_code":"ARY-000123","qr_image":"data:image/png;base64,<omitted>"}`. Staff uses `qr_image`, mobile uses `qr_content`. |
| `GET /customers/{customer}/points/history?page=1&per_page=15` | `customer.view` | Point rows with signed `points`, `balance_after`, descriptions, references and dates. |

Use the customer UUID for `{customer}`. Supported list filters include `q`, `member_code`, `name`, `phone`, numeric `tier_id`, `gender`, `min_points`, `max_points`, `from_registered_date`, `to_registered_date`, `from_date_of_birth`, `to_date_of_birth`, `from_last_visit` and `to_last_visit`. Use `YYYY-MM-DD` and `sort_by=created_at&sort_dir=desc`. Omit empty filters. Do not send balance filters without reporting access.

**Customer detail excerpt**

```json
{
  "uuid":"11111111-1111-4111-8111-111111111111",
  "member_code":"ARY-000123",
  "name":"Example Member",
  "phone":"+95961000038",
  "email":"member@example.invalid",
  "date_of_birth":"1994-06-18",
  "company_name":"Example Company",
  "status":"active",
  "is_suspended":false,
  "deleted_at":null,
  "points_balance":200,
  "wallet_balance":100000,
  "tier":{"id":2,"name_en":"Gold","slug":"gold"}
}
```

Map prototype `id → uuid`, `point_balance → points_balance` and `balance → wallet_balance`. Display `member_code` instead of generating a sequence. A missing balance is unavailable, never a default zero. A linked member can share the primary wallet. The trusted payment handoff requires the primary owner.

### Add customer

**Primary accounts under 16**

The `hospital-standard` default for `customers.below_age_limit` is 16. Existing tenants keep their stored value until configured separately. The age endpoint returns an integer, for example

```json
{"success":true,"message":"Age limit retrieved.","data":{"below_age_limit":16}}
```

Read `data.below_age_limit` for the current tenant. Zero allows primary accounts at any age, including newborns. Preserve zero (avoid `value || 16`). A positive value requires that many completed years. Never send the age setting in the creation request.

Birth date is required for staff creation. Use a calendar date in `YYYY-MM-DD`. With zero, allow dates through today. Show HTTP 422 birth date errors inline. Use the normal primary account flow even when family accounts are disabled. Keep all identity and phone verification requirements.

**POST /customers** · `customer.create`. Required name (2–255 characters), unique Myanmar phone, eligible birth date and gender (`male`, `female` or `other`). Add the gender field if the prototype omits it. Optional fields include `father_name`, email, address, `preferred_language` (`en` or `my`), integer `registered_at_location_id`, emergency contact name and phone. Admins can read `GET /settings/age-limit` for `data.below_age_limit`. Other staff can use the public `GET /api/v1/customer/settings/age-limit`. The server validates eligibility.

```json
{
  "name":"Example Member",
  "phone":"+95961000038",
  "gender":"female",
  "date_of_birth":"1996-06-18",
  "email":"member@example.invalid",
  "company_name":"Example Company"
}
```

**HTTP 201** returns a staff customer object. Read `data.uuid` then refresh the wallet and history. Omit `opening_credit`. Use the separate top-up action for a new receipt. Reconcile uncertain registration and payment outcomes before taking any further action.

### Identity and edits

When `identity_verification` is enabled, use multipart on creation and when identity is required for an existing record. Upload real file parts instead of browser object URLs or filenames. Use `opening_credit[amount]` and `opening_credit[reference]` for nested multipart values.

| Choice | Fields |
|---|---|
| NRC | `id_type=nrc`, `id_number=12/LaMaNa(N)123456`, `nrc_front`, `nrc_back`, `selfie` |
| Passport | `id_type=passport`, `passport_number=AB123456`, `issuing_country=MM`, `expiry_date=2030-10-30`, `passport_photo`, `selfie` |

Use JPEG, PNG or WebP. Public lookup paths start at `/api/v1/customer` and end in `/nrc/regions`, `/nrc/townships?region_id=12`, `/nrc/citizenship-types` or `/passport/countries`. Staff identity submissions are immediately approved. Mobile submissions require review. Use `GET /kyc?status=pending`, `GET /kyc/{submission}` and `POST /kyc/{submission}/decision` with `{"status":"approved"}` or `{"status":"rejected","rejection_reason":"The image is unreadable."}`. Review requires `customer.identity_review`. Use the returned status and protected document links as described in the [identity guide](identity.md).

| Action | Request | Expected result |
|---|---|---|
| Edit profile | `PATCH /customers/{customer}` with `{"name":"Updated Member","company_name":null}` | Updated customer. Omit company to preserve it. Null clears it. Other supported fields are email, date of birth, gender and language. |
| Upload identity during edit | `POST /customers/{customer}` with multipart profile and identity fields | Updated customer. Fetch review status again. |
| Change phone | `PUT /customers/{customer}/change-phone` with `{"phone":"+95961000039"}` | Updated customer. Display returned canonical number. Null is allowed only for eligible linked members. |
| Suspend | `POST /customers/{customer}/suspend` with `{"reason":"Member requested temporary suspension"}` | Updated customer with `is_suspended=true`. Reason is required, max 255. |
| Reactivate | `POST /customers/{customer}/unsuspend` with no body | Updated customer with `is_suspended=false`. Requires admin and `customer.update`. |

These edits require `customer.update`. Do not send balances, tier IDs or password data through profile edit. The prototype's **Delete customer** action has no staff endpoint. Hide it. Neither suspension nor mobile self-deletion is a substitute.

## 4. PointsModal · wallet actions

### A. Select a member

Use the authorized customer search and wallet read above. The cashier QR lookup and payment preview are unavailable. Verify the selected account before any write.

### B. Top up

**POST /customers/{customer}/wallet/topup** · wallet and `customer.update`. Collect money first. Send a numeric MMK amount from 1 to 999,999,999. The reference is optional but a stable receipt reference (up to 100 characters) supports reconciliation. The optional note accepts up to 500 characters. Top-ups earn zero points.

```json
{"amount":100000,"reference":"COUNTER-1041","note":"Cash at front counter"}
```

**HTTP 201 data excerpt**

```json
{
  "uuid":"55555555-5555-4555-8555-555555555555",
  "type":"topup",
  "amount":100000,
  "balance_after":100000,
  "points_earned":0,
  "reference":"COUNTER-1041",
  "expires_at":null,
  "is_corrected":false
}
```

A replay can return the already recorded posting. Deduplicate by UUID. A different customer or transaction type using that reference returns 409. For the same customer and type compare the original amount and note before accepting a replay. Do not invent a second receipt to escape a conflict.

### C. Pay a bill

**POST /customers/{customer}/wallet/pay-bill** · wallet and `customer.update`. Send a unique bill reference (up to 100 characters), bill amount (1–999,999,999 MMK), optional nonnegative wallet amount, optional whole points and optional note (up to 500 characters).

```json
{"bill_reference":"BILL-1042","bill_amount":120000,"wallet_amount":80000,"points":1}
```

HTTP 201 returns the recorded transaction. With a 10,000 MMK point value the remaining cash is 30,000 MMK. The standard formula at a 0.5 multiplier and percent 100 awards 150 points on the cash share. Use the posted amounts. Never apply the multiplier twice. See the example row below. On a lost response look up the original bill before taking further action.

### D. Ordinary refund

**POST /customers/{customer}/wallet/refund** · wallet and `customer.update`. Send the positive amount to credit (1–999,999,999 MMK), optional stable reference and bill reference (up to 100 characters each), and optional note (up to 500 characters).

```json
{"amount":80000,"reference":"REF-1042","bill_reference":"BILL-1042"}
```

HTTP 201 returns a wallet transaction. Never convert a historical hold, settlement or pending operation into a new credit. Preserve the original links and use the [historical review controls](../wallet-refund-reviews.md) for existing cases only.

## 5. TransactionsPage, history modal and transaction corrections

| Request | Parameters and response |
|---|---|
| `GET /wallet/transactions?type=pay_bill&from=2026-12-01&to=2026-12-31&search=BILL-1042&page=1&per_page=15` | `transaction.view`. Paginated signed wallet movements. Reporting adds `customer_uuid` and numeric current `tier_id`. |
| `GET /customers/{customer}/wallet/transactions?page=1&per_page=15` | `customer.view`. Same posting structure, scoped to the member's effective wallet. |
| `GET /wallet/transactions/{uuid}` | Reporting and transaction view. One posting with corrections and review references. |
| `GET /wallet/transactions/export?from=2026-12-01&to=2026-12-31&tier_id=2` | Reporting, transaction view and `wallet.export`. Same filters, all matching rows. Response is a streamed CSV attachment. |

**Payment row excerpt**

```json
{
  "uuid":"22222222-2222-4222-8222-222222222222",
  "type":"pay_bill",
  "amount":-80000,
  "balance_after":20000,
  "bill_reference":"BILL-1042",
  "bill_amount":120000,
  "points_discount_amount":10000,
  "points_redeemed":1,
  "points_earned":150,
  "cash_amount":30000,
  "reference_id":"BILL-1042",
  "is_corrected":false,
  "effective_amount":-80000,
  "effective_bill_reference":"BILL-1042",
  "created_by_name":"Example Operator",
  "customer":{"uuid":"11111111-1111-4111-8111-111111111111","member_code":"ARY-000123","name":"Example Member"}
}
```

Use `amount` for signed MMK and `balance_after` for historical balance. The prototype's `points` property represented money. Replace it. Positive `points_earned` and `points_redeemed` are distinct. `cash_amount` is the posted counter share. `reference_id` is a display and search value. Always use the UUID for record links.

Supported wallet types are `topup`, `pay_bill`, `refund`, `expire`, `correction_add`, `correction_deduct` and `correction_info`. Use `effective_amount`, `effective_bill_reference` and `effective_note` for corrected display. Sum only signed postings. Never add corrected effective amounts to adjustment rows.

### TransactionEditModal becomes a correction request

**POST /wallet/corrections** · non-admin requester with `wallet.correction.create` and no approval permission. Send original posting UUID, 3–500 character reason and at least one changed value. Only top-up amounts, payment bill references and notes on eligible originals may change. Never revise a settled split or earned points.

```json
{"transaction_uuid":"55555555-5555-4555-8555-555555555555","corrected_amount":95000,"reason":"Receipt shows 95000 MMK"}
```

**HTTP 201 data excerpt**

```json
{"uuid":"88888888-8888-4888-8888-888888888888","reference_id":"WCR-EXAMPLE1041","status":"pending","original_amount":"100000","corrected_amount":"95000","difference_amount":"-5000"}
```

- `GET /wallet/corrections?status=pending&search=COUNTER-1041&page=1&per_page=15` also accepts `transaction_uuid`. Rows are `data.data[]`, with `data.current_page` and `data.last_page`. Read-only staff need `wallet.correction.view`.
- `POST /wallet/corrections/{uuid}/approve` or `/reject` requires an independent approver with `wallet.correction.approve`. Use `POST /wallet/corrections/{uuid}/cancel` for requester withdrawal. Send `{"reason":"Checked cashier receipt"}`. Rejection requires the reason. Other decisions accept an optional 3–500 character reason.
- HTTP 200 returns the updated correction. Only approval creates a difference or zero-value information posting. A reduction beyond unspent original credit can return 422 and remain pending. Original expiry and UUID persist. Search either original or corrected bill reference. See [correction rules](../wallet-corrections.md).

## 6. SettingsPage

### Points and wallet policy

Use the active tenant's Staff session. The paths below are relative to `/api/v1/staff`. Keep the two settings sections independent.

| Section | Control | API field | Accepted value |
|---|---|---|---|
| POINTS CONFIGURATION | Point Expiry (days) | `points.expiry_days` | Integer 1–3,650 |
| POINTS CONFIGURATION | Auto-expire enabled | `points.auto_expire_enabled` | Boolean |
| WALLET CONFIGURATION | Balance Expiry (days) | `wallet.expiry_days` | Integer 0–3,650. Zero disables default expiry. |
| WALLET CONFIGURATION | Point Redemption Value (MMK per point) | `wallet.point_spend_mmk` | Integer 1–999,999,999 |
| WALLET CONFIGURATION | Point Earning Unit (MMK) | `wallet.point_earn_unit_mmk` | Integer 1–999,999,999 |

Point controls require `staff_settings` and an active Admin. For example, send `{"points":{"expiry_days":365,"auto_expire_enabled":true}}` to update both. For wallet policy also require effective `wallet`, `wallet_policy_settings` and the explicit `wallet.policy.update` permission. A correction grant alone gives no policy access. Central must explicitly opt in. Omitted flags count as disabled.

**Load.** Use `GET /settings` for all available groups, `GET /settings?group=wallet` to refresh just this section or `GET /settings?group=wallet&key=point_spend_mmk` for one field. A full read omits inaccessible wallet policy. Hide the editor if absent. Never fill missing fields with zero or installation defaults. A null earning unit signals an incompatible custom formula. Leave it unchanged and request a reviewed transition.

Example group response for a new installation with access enabled

```json
{"success":true,"message":"Settings retrieved.","data":{"wallet":{"expiry_days":365,"point_spend_mmk":100,"point_earn_unit_mmk":10000}}}
```

**Save.** Confirm the old and proposed rates in MMK before sending `PUT /settings`. The complete wallet body below illustrates new installation values. Existing tenants can have substantially different rates.

```json
{"wallet":{"expiry_days":365,"point_spend_mmk":100,"point_earn_unit_mmk":10000}}
```

Prefer a partial body such as `{"wallet":{"point_spend_mmk":200}}`, `{"wallet":{"point_earn_unit_mmk":20000}}` or `{"wallet":{"expiry_days":0}}`. Omitted values stay unchanged. Send JSON integers. Empty objects, strings, null, fractions, out-of-range values, unknown fields and the legacy key fail validation. A failed save changes none of the submitted settings.

- HTTP 200 returns `{"success":true,"message":"Settings updated successfully.","data":null}`. Refetch the group and confirm the effective values before displaying success. For an uncertain outcome, read back first and reconcile changes before retrying.
- HTTP 401 requires a new Staff session. On 403 hide unauthorized actions. On 404 `FEATURE_DISABLED` refresh effective features and hide the disabled section.
- Use a nested wallet object. Bare rate fields, dotted wallet keys and wallet rows in the legacy settings list are rejected. On 422 display `errors.wallet` or the relevant dotted field error, preserve entered values and correct them before resubmitting. A migration or custom-formula conflict needs operator review.

**Effect on payments.** Changes apply to future transactions. Tier wallet expiry overrides the default. Existing lots keep their original dates. Point expiry stays separate. The discount in MMK equals points redeemed × `point_spend_mmk`. Only remaining cash after wallet payment and discount enters the usual minimum check. For the standard formula, `point_earn_unit_mmk` supplies the denominator before applying the effective primary customer's multiplier once. Earned points are `floor(cash × tier_multiplier / point_earn_unit_mmk)`. Leave non-wallet invoice variables unchanged.

For a 100,000 MMK bill, 40,000 MMK from the wallet and 100 points at 100 MMK each leave 50,000 MMK cash. With the minimum satisfied and a 10,000 MMK earning unit, multipliers 1, 1.5 and 0.01 yield 5, 7 and 0 points respectively. A wallet top-up earns zero.

**History and compatibility.** Show posted cash, discount, points and the receipt's own rates, eligible amount, multiplier and formula when available. Leave missing historical evidence unavailable. Both balance and transaction reads temporarily expose `point_value_mmk` as a read-only alias of their respective `point_spend_mmk`. Never send the alias. Remove it from responses only after deployed Staff, mobile, Central and POS clients confirm migration or a breaking change is separately approved.

### Membership tiers

Use the returned numeric tier ID for `{tier}`.

| Request | Body or filter | Result |
|---|---|---|
| `GET /tiers?page=1&per_page=20` and `GET /tiers/{tier}` | Optional `q` on list | Page or one tier with `id`, localized names, slug, `min_points`, computed `max_points`, color, multiplier and artwork URLs. |
| `POST /tiers` | `{"name_en":"Gold","name_my":"ရွှေ","min_points":2000,"color":"#B98B20","points_multiplier":1}` | 201, created tier. Admin and `staff_settings`. Unique active threshold. |
| `PUT /tiers/{tier}` | `{"benefits_en":["Member benefit"],"terms_and_conditions_en":"Terms apply"}` | Updated tier. Use supported benefits and terms fields. Use multipart POST on the same route for artwork. |
| `PATCH /tiers/{tier}/min-points` | `{"min_points":2000}` | Updated tier. Refetch affected thresholds. |
| `PATCH /tiers/{tier}/multiplier` | `{"points_multiplier":1}` | Updated tier. Do not apply this again to posted earnings. |
| `GET /tiers/{tier}/expiry` | None | `{"points_expiry_days":null,"wallet_expiry_days":90}`. Null means no override. Admin or `expiry.view`. |
| `PUT /tiers/{tier}/expiry` | `{"points_expiry_days":365,"wallet_expiry_days":90}` | Updated durations. Admin or `expiry.update`. Supply at least one valid duration from 1–3650. |
| `DELETE /tiers/{tier}` | No body | Admin and `staff_settings`. HTTP 200 null on success. Respect dependency errors for tiers in use. |

### Contact Support · Global Profile

Save the contact and social links separately. **Contact Support** edits a Global Profile draft. **Social Media** edits promotional content directly. Track success and errors for each operation independently. If one save fails, keep the unsaved fields and avoid resubmitting successful writes.

1. Check `data.features.tenant_global_profile` from `GET /features`. This feature works with `hospital-standard`. Its setting is independent of wallet policy. If disabled, leave the profile editor unavailable.
2. With `marketing_content.view`, call `GET /profiles/types` and confirm `data.types` includes `support`. Load `GET /profiles?page=1&per_page=20` through `meta.last_page`. If the list is empty, show “Central must create a profile before you can add support contacts.” Social links remain available with their own permissions.
3. Select the intended profile by UUID. Read `GET /profiles/{profileUuid}` and filter `data.contacts[]` by `type_key === "support"`. Let the user select an existing contact when several match. Bind Contact Name to contact `name`, Address to contact `address`, Phone to `phones[]` and Email to `emails[]`. Preserve additional entries when editing a single field. Profile name and address are separate Central-managed fields.

All contact writes require `marketing_content.update`. Use the **profile version** for creation and ordering, and the **contact version** for edits and removal.

| Method and path | JSON body |
|---|---|
| `POST /profiles/{profileUuid}/contacts` | Use the example below with the current profile version, a fresh idempotency key and a unique active slug in this profile. |
| `PATCH /profiles/{profileUuid}/contacts/{contactUuid}` | Send changed fields only, for example `{"expected_version":2,"phones":["+95 1 234 5678"]}`. Arrays replace the whole list. Send `[]` to clear it. |
| `DELETE /profiles/{profileUuid}/contacts/{contactUuid}` | Send the contact version in the body, for example `{"expected_version":3}`. |
| `PUT /profiles/{profileUuid}/contacts/order` | Send `expected_version` and `order` containing every active contact UUID once, including hidden contacts and other types. |

Example support draft using the prototype values. New contacts default to hidden. Set `is_visible` only for details intended for public display.

```json
{
  "expected_version": 1,
  "idempotency_key": "example-support-create-01",
  "type_key": "support",
  "slug": "contact-support",
  "name": "Aryu Hospital",
  "phones": ["+95 1 234 5678"],
  "emails": ["info@aryuhospital.com"],
  "address": "No. 1, Aryu Street, Yankin Township, Yangon, Myanmar",
  "is_visible": true
}
```

HTTP 200 returns the updated working profile in `data`. Replace local versions and contacts from that response. Show **Saved draft** and check `has_pending_changes`. Central must publish before customers see changes, including removals. On 409, reload and reconcile the draft before saving again. See the [Global Profile staff guide](global-profile-frontend.md).

**Legacy compatibility.** Keep existing `/customer-supports` records and UUIDs intact. The separate `support_helpdesk` API supports GET list/detail, POST, PATCH and DELETE. Both POST and PATCH require `phone_number`, `email` and `address`. Name is optional. Never mirror Global Profile writes to legacy contacts or send `social_media[]` to either API.

### Social Media · Promotional Contents

| Method and path | Permission | Dashboard behavior |
|---|---|---|
| `GET /promotional-content-types` | Any of `marketing_content.view`, `marketing_content.create` or `marketing_content.update` | Build the selector from assigned active URL types. Match `code` such as `facebook` or `viber` and use the returned numeric `id`. |
| `GET /promotional-contents?page=1&per_page=20&sort_by=sort_order&sort_dir=asc` | `marketing_content.view` | Read `data[]` through `meta.last_page`. Use `content_format` for rendering and `type_code` for the platform. Preserve unrelated content such as banners. |
| `GET /promotional-contents/{id}` | `marketing_content.view` | Load one content row by its own numeric ID. Multiple rows may share a type. |
| `POST /promotional-contents` | `marketing_content.create` | Send one JSON object per new link. HTTP 201 returns the created row. |
| `PUT /promotional-contents/{id}` | `marketing_content.update` | Send changed fields, for example `{"url":"https://facebook.com/aryuhospital"}`. HTTP 200 returns the updated row. |
| `DELETE /promotional-contents/{id}` | `marketing_content.delete` | Remove only the selected content row. HTTP 200 returns `data:null`. |

**Aryu UAT check · 2026-12-28.** Global Profile was enabled, `support` was available and the profile list was empty. The following two promotional entries were created separately with HTTP 201 and verified by detail and ordered list reads. Load existing rows before adding links. Use their content IDs for edits. The type IDs below came from that UAT catalog and must be resolved again for the current tenant.

```json
{"promotional_content_type_id":1,"title":"Facebook","url":"https://facebook.com/aryuhospital","sort_order":1}
```

```json
{"promotional_content_type_id":7,"title":"Viber","url":"https://viber.com/aryuhospital","sort_order":2}
```

Accept HTTP(S) destinations only. Omit catalog fields such as `type`, `type_code`, `content_format` and `icon_url` from writes. Refresh the catalog and list on 404 or 422. Reconcile uncertain saves with a fresh read before any retry. Promotional links have no Global Profile publication step. See the [promotional content guide](promotional-clients.md).

### Customer export

The customer master and system audit reports require `analytics_report.view`.

**GET /reports/customer-master/export?from_date=2026-12-01&to_date=2026-12-31&tier_id=2&export=csv** returns a file. Use `export=xlsx` for Excel. `GET /reports/customer-master` previews the filtered report. Use `type=active`, `inactive` or `suspended` for status. Reporting plus customer view adds the MMK balance column. Use server headers rather than fixed column positions. For all exports, verify content type and status before downloading. Parse a JSON error instead of saving it as a CSV.

## 7. AdminUsersPage and AuditLogsPage

These are administrative capabilities. Do not expose passwords in user tables or attempt to prefill existing passwords.

| Action | Request | Response |
|---|---|---|
| Discover role options | `GET /permission-resources` | Seven general resources and optional [financial permissions](#financial-permissions-in-the-role-editor). |
| List roles | `GET /roles?page=1&per_page=20` | `data[]` with role ID, name, resources and currently assigned wallet levels. Send the selected role name for a staff user. |
| List or inspect staff | `GET /users?page=1&per_page=20` or `GET /users/{user}` | Staff page or one user. Use user UUID for writes. |
| Create staff | `POST /users` with the body below | 201, new user with `uuid`, name, email, role and `is_active`. |
| Edit or suspend | `PATCH /users/{user}` with `{"is_active":false}` or changed fields | Updated user. Send true to reactivate. Respect self-management and last-admin protections. |
| Remove staff | `DELETE /users/{user}` | 200, null. This staff account operation must never be used for members. |
| Restore staff | `PUT /recycle-bin/users/{user}/restore` | Restored user when allowed. Recheck active state and grants. |

```json
{
  "name":"Example Operator",
  "email":"operator@example.invalid",
  "role":"cashier",
  "password":"<entered-password>",
  "password_confirmation":"<entered-password>",
  "is_active":true,
  "preferred_language":"en"
}
```

Password minimum is eight characters. Omit unchanged passwords on edit. Phone and integer `location_id` are optional. Never assign correction creation and approval or refund request and approval to the same actor across roles.

### Financial permissions in the role editor

**Load the options.** As a Staff Admin, request the catalog when opening the role editor.

```http
GET /api/v1/staff/permission-resources HTTP/1.1
Host: aryu-uat-lpms.bimats.com
Accept: application/json
Authorization: Bearer <staff-access-token>
```

The following 200 response excerpt shows the correction control. The seven general resources still use `data.resources`.

```json
{
  "data": {
    "financial_permissions": [
      {"key":"wallet_correction","label":"Transaction Correction","levels":["none","view","create","approve"]}
    ]
  }
}
```

Render a selector for the returned correction entry in `data.financial_permissions ?? []`. Hide the section when empty. The server checks the resolved Aryu UAT domain, tenant and effective wallet feature. Other hosts receive no financial section. Grant no authority by hostname in React. Keep ordinary Staff Refund independent.

**Load the selection.** For an edit, fetch `GET /roles/{role}` using the role ID. Read each displayed value from `data[entry.key]`. For example, this role has correction Maker access. A role can return `wallet_refund` even when the catalog omits it. Keep that field hidden and omit it from the update.

```json
{"data":{"id":17,"name":"Correction desk","wallet_correction":"create","wallet_refund":"none"}}
```

| Control | Maker | Checker | Admin restriction |
|---|---|---|---|
| Transaction Correction | `create` submits corrections | `approve` approves or rejects | Approve only |

Correction supports `view` for read-only access and `none` to remove access where permitted. Lock the Admin control. Keep Maker and Checker separate across roles. Discovery grants no authority and self-approval remains forbidden.

**Save the role.** Send financial keys at the top level. Never send the catalog array or nest financial keys in `resources`. For a new role, use `POST /roles` (201). Check the name first because POST can replace an existing role and clear omitted grants.

```json
{"name":"Correction desk","resources":{"transaction":"view"},"wallet_correction":"create"}
```

For a financial-only edit, send only changed, visible fields. For example, `PUT /roles/17` (200) changes correction access to read-only.

```json
{"wallet_correction":"view"}
```

Omit `resources` entirely to preserve general permissions. An empty object clears the general matrix. Omitted financial keys retain their values on PUT. Send `"none"` only for an intentional removal. Use the returned role to refresh the selection. On 422, keep the draft and show the validation error. If the outcome is unknown, reload the role before deciding what to do. Never automatically replay the write.

### Audit sources

| Audit source | Screen use |
|---|---|
| `GET /customers/{customer}/audit-logs?from=2026-12-01&to=2026-12-31` | Paginated customer actions. Fields include `uuid`, `action`, `old_values`, `new_values`, `performed_name`, references and `created_at`. |
| `GET /customers/{customer}/timeline?page=1` | Customer field changes and actions together, `data[]` plus `meta`. |
| `GET /logs?page=1` | Tier and setting changes. Read `source`, `subject`, `field`, `from`, `to`, `actor_source` and optional `reason`. The history is erasable. |
| `GET /request-logs?method=POST&status_min=400` | Admins can inspect failed HTTP attempts in `data[]` with pagination in `meta`. Verify the business outcome separately before taking further action. |
| `GET /reports/system-audit-log?page=1` | Authorized report rows with `date_time`, `customer_name`, `action_label`, `performed_by` and references. `GET /reports/system-audit-log/export` downloads the report. |

Keep the sources distinct. No single source proves complete staff activity. Mask contacts, allowlist displayed changes, render free text safely and omit IPs, secrets, QR content, identity files and raw metadata.

## 8. Errors, refresh rules and QA

```json
{"success":false,"message":"This feature is not available.","error_code":"FEATURE_DISABLED"}
```

| Result | Frontend handling |
|---|---|
| 401 | End the local session. Never replay a financial write on login. |
| 403 | Refresh actor permissions and disable the forbidden action. Do not offer a bypass. |
| 404 | Check tenant, feature and resource scope. Clear invalid QR selections. |
| 409 | Preserve references. Reconcile `WALLET_REFERENCE_CONFLICT`. `PHONE_REQUIRES_SUPPORT` goes to support. |
| 422 | Map `errors[field]` and dotted keys such as `items.0.amount` to inputs. Handle `PHONE_ALREADY_IN_USE`, `INSUFFICIENT_POINTS` and `WALLET_INSUFFICIENT_BALANCE`. Refresh balances when stale. |
| 429 | Respect cooldown and throttle scanner reads. |
| Lost response or 5xx | Freeze duplicate submission. Record the reference, operation UUID if available and time. Reconcile through authorized reads. A matching balance alone proves neither authorship nor completion. |

**Acceptance checks** Use synthetic fixtures for enabled and disabled wallets, missing permissions, duplicate receipts, mixed payments, independent corrections, protected historical reviews and CSV filters. Ensure dormant extension overrides grant no access. Live provider and deployment verification are separate.

[Mobile guide](aryu-mobile.md) · [Endpoint index](endpoints.md) · [OpenAPI snapshot](../api-documentation.yaml)
