# Aryu mobile app · API integration guide

Use this guide for the patient-facing screens in `aryu-mobile-prototype/mobile/index.html`. It follows the Laravel tenant API in this checkout. All values are synthetic. Examples show selected fields. Verify deployment and feature availability on the target tenant.

**Only authorized staff post wallet payments.** The membership QR remains a display credential. Cashier QR validation, payment preview and settlement handoff are unavailable. The demo settings, balance editor and cashier forms in the HTML are local simulations. Remove them from the member build. A scan, app resume or alert is a reason to refresh, never proof of payment.

## 1. Connect to the correct tenant

Use the configured tenant origin plus `/api/v1/customer`. For example, local `GET http://aryu.localhost/api/v1/customer/features`. Use HTTPS outside local development. Every path below is relative to this base, including the identity lookups. Never supply a tenant ID in the body or silently switch to another domain.

```http
GET /api/v1/customer/me HTTP/1.1
Host: aryu.localhost
Accept: application/json
Authorization: Bearer <customer-access-token>
```

Send `Content-Type: application/json` for JSON writes. Let the HTTP client set the multipart boundary for file uploads. Use OS secure storage for the bearer token. Scope cached records by tenant and signed-in customer UUID. Never log OTPs, bearer tokens, document images, NRC values or QR contents. Cancel outstanding calls when the account or host changes.

**Reading the examples.** Unless marked public, requests need the customer token. A GET sends no body. Unless specified, success is HTTP 200. In tables and abbreviated examples, the response column shows the value inside `data`. The real envelope looks like this.

```json
{
  "success": true,
  "message": "Features retrieved.",
  "data": {
    "features": {
      "wallet": true,
      "wallet_activity": true,
      "wallet_alerts": true,
      "customer_company": true,
      "identity_verification": false,
      "announcements": true
    }
  }
}
```

Public `GET /features` returns that map. Treat a missing switch as disabled. Refresh on sign-in and when a feature becomes unavailable.

| Screen | Required capability | If unavailable |
|---|---|---|
| Home MMK card, top-up instructions, payment instructions, MMK history | `wallet` | Hide wallet amounts and actions. Keep points and membership available. |
| Receipt drill-down, wallet expiry, linked point entries | `wallet` and `wallet_activity` | Show only information already in the authorized history row. |
| Wallet inbox events | `wallet_alerts` | Other inbox notifications can still exist. |
| Registration company field | `customer_company` | Omit the field. |
| Identity documents | `identity_verification` | Omit the identity block when off. |
| Latest news and News tab | `announcements` | Hide announcement requests and entry points. |

## 2. Sign in and register

### Returning member

1. Public `POST /otp/request` with the following JSON. Normalize Myanmar mobile numbers to `+959…` and preserve them as strings. The sample phone is illustrative. Use an authorized test account for testing.
2. Start the countdown from `otp_expires_in`. Disable repeated sends while the request is pending.
3. Public `POST /otp/verify` with the same phone and purpose. Keep the six-digit code as a string so leading zeros survive.

**Request a login code**

```json
{"phone":"+95961000038","purpose":"login"}
```

**HTTP 200 response excerpt**

```json
{"success":true,"data":{"otp_expires_in":300}}
```

**Verify the code**

```json
{"phone":"+95961000038","code":"012345","purpose":"login","device_name":"Member phone"}
```

**HTTP 200 response excerpt**

```json
{
  "success":true,
  "data":{
    "access_token":"<customer-access-token>",
    "token_type":"Bearer",
    "customer":{
      "uuid":"11111111-1111-4111-8111-111111111111",
      "member_code":"ARY-000123",
      "name":"Example Member",
      "phone_verified":true,
      "points_balance":200,
      "tier":{"id":2,"name_en":"Gold","slug":"gold"}
    }
  }
}
```

Store the token only after successful verification. Reload `GET /me` before restoring protected screens. An unknown phone may return 404. Offer registration explicitly. Never automatically create an account or accept a phone number alone as authentication.

### New member

**Change the prototype order to phone → member details → registration → OTP verification.** The backend sends the registration OTP on account creation. `/otp/request` accepts login or phone change, not registration.

| Step | Public request | Response and client action |
|---|---|---|
| Validate age | `GET /settings/age-limit` | Read `data.below_age_limit` before setting the date picker maximum. |
| Create account | `POST /register` | 201, customer object and registration OTP message. Do not enter the signed-in state yet. |
| Verify | `POST /otp/verify` with `purpose=registration` | 200, same token and customer structure as login. |
| Expired registration code | `POST /otp/request` then `POST /otp/verify` with `purpose=login` on both calls | Obtain a new code for the existing account. Avoid repeating registration. |

**Primary accounts under 16**

The `hospital-standard` default for `customers.below_age_limit` is 16. Existing tenants keep their stored value until configured separately. The age endpoint returns an integer, for example

```json
{"success":true,"message":"Age limit retrieved.","data":{"below_age_limit":16}}
```

Read `data.below_age_limit` for the current tenant. Zero allows primary accounts at any age, including newborns. Preserve zero (avoid `value || 16`). A positive value requires that many completed years. Never send the age setting in the creation request.

Birth date is optional on mobile. Use a calendar date in `YYYY-MM-DD`. With zero, allow dates through today. Show HTTP 422 birth date errors inline. Use the normal primary account flow even when family accounts are disabled. Keep all identity and phone verification requirements.

**Create account, identity disabled**

```json
{
  "name":"Example Member",
  "phone":"+95961000038",
  "date_of_birth":"1996-06-18",
  "email":"member@example.invalid",
  "gender":"female",
  "preferred_language":"en",
  "company_name":"Example Company"
}
```

`name` is required, 2–100 characters. `phone` is required and unique under the tenant phone rules. Optional fields include email, eligible birth date in `YYYY-MM-DD`, gender (`male`, `female`, `other`), language (`en` or `my`), integer `registered_at_location_id` and gated nullable `company_name` up to 160 characters. Only submit a location from an approved source. Company is accepted at registration and exposed to staff. The mobile profile response does not promise it back.

**Registration response and verification request**

```json
{"success":true,"message":"Registration OTP sent.","data":{"uuid":"11111111-1111-4111-8111-111111111111","member_code":"ARY-000123","name":"Example Member","phone_verified":false}}
```

```json
{"phone":"+95961000038","code":"012345","purpose":"registration","device_name":"Member phone"}
```

### Identity-enabled registration and review

Send the same registration fields as multipart parts plus exactly one identity set. The prototype's single NRC text input is insufficient. Use JPEG, PNG or WebP file parts. Keep the selfie separate from the identity document.

| Document | Required parts beyond member details |
|---|---|
| Myanmar NRC | `id_type=nrc`, `id_number=12/LaMaNa(N)123456`, `nrc_front`, `nrc_back`, `selfie` |
| Passport | `id_type=passport`, `passport_number=AB123456`, `issuing_country=MM`, `expiry_date=2030-10-30`, `passport_photo`, `selfie` |

Public lookups are `GET /nrc/regions`, `GET /nrc/townships?region_id=12`, `GET /nrc/citizenship-types` and `GET /passport/countries`. Bind returned IDs to selections. For example, a township row has `{"id":"12-လမန","region_id":12,"en":"LaMaNa","mm":"လမန"}`. See [identity field and file contracts](identity.md).

| Authenticated request | Input | Response inside `data` |
|---|---|---|
| `GET /kyc/current` | None | `{"status":"not_submitted","can_resubmit":false}` or the current submission. |
| `POST /kyc` | One multipart identity set for an existing member | Submission UUID and review state. |
| `GET /kyc/{submission}` | Submission UUID | Status, document details and rejection reason when present. |
| `POST /kyc/{submission}/resubmit` | Replacement multipart set only when rejected and eligible | Updated submission awaiting review. |

Phone verification and document approval are separate. Show pending after registration verification until reviewed. When a 409 indicates the submission state changed, reload current status before offering another action.

## 3. Home, progress and member card

Fetch the independent reads below after sign-in. A wallet failure should leave the points and profile sections usable. Show a loading or unavailable state for missing data. A returned numeric zero is an actual value.

| Request | Response excerpt | Screen mapping |
|---|---|---|
| `GET /me` | `{"uuid":"…","name":"Example Member","member_code":"ARY-000123","phone":"+95961000038","tier":{"id":2,"name_en":"Gold"},"preferred_language":"en"}` | Greeting, membership number and profile. |
| `GET /points` | `{"points_balance":200,"lifetime_points":2500,"tier":{"name_en":"Gold","slug":"gold","multiplier":1}}` | Spendable points. Keep lifetime earnings separate. |
| `GET /wallet` | `{"balance":100000,"points_balance":200,"point_spend_mmk":10000,"point_earn_unit_mmk":100,"point_value_mmk":10000}` | MMK balance, effective primary wallet points and current redemption value. |
| `GET /tier/progress` | See below | Current tier, next tier and remaining qualification. |
| `GET /tiers` | `[{"id":2,"name_en":"Gold","name_my":"ရွှေ","min_points":2000,"color":"#B98B20","card_image_url":null}]` | Tier artwork and names. Use the provided card image when available. |
| `GET /qr` | `{"member_code":"ARY-000123","qr_content":"data:image/png;base64,<omitted>"}` | One server-rendered PNG for the card, top-up and payment screens. |

Read the effective MMK discount per point from `point_spend_mmk`. The temporary read-only alias `point_value_mmk` mirrors that value. `point_earn_unit_mmk` is the standard formula denominator. Only eligible cash earns `floor(cash × primary tier multiplier / earning unit)` after the minimum check. A null denominator indicates a custom formula. Show posted earnings and keep the wallet read-only. Never assume an earning rate from the installation defaults.

**Tier progress response excerpt**

```json
{
  "current_tier":{"id":2,"name_en":"Gold","slug":"gold"},
  "lifetime_points":2500,
  "distinct_services_used":0,
  "services_used":[],
  "next_tier":{"tier":{"id":3,"name_en":"Platinum","min_points":5000},"points_needed":2700}
}
```

Use `next_tier.points_needed` directly. A null next tier means no next target is supplied. If a service requirement is present, show the returned requirement and remaining services. Avoid calculating rolling qualification from spendable or lifetime points. If no rolling numerator is supplied, show remaining points as text. A linked customer's personal history can differ from the primary wallet totals.

Render the PNG returned by `qr_content` with its quiet zone intact. Use the same image for the enlarged modal. Never encode the base64 string into a second QR. Keep the member QR separate from POS scan tokens, invoice QR codes and redemption QR codes.

## 4. Top-up and payment screens

| Event | Member app behavior |
|---|---|
| Tap Top up | Show current MMK and member QR. Direct the member to the cashier. No customer top-up POST exists. |
| Tap Pay | Show balance, points, redemption value and the same QR. Staff select the customer and record the bill on the standard wallet endpoint. |
| Return to the app or tap Refresh | Refresh `/wallet`, `/points`, `/tier/progress`, the first page of each history and `/notifications`. Do not create a transaction locally. |
| No new posting yet | Keep the previous confirmed balance and show the last refresh time. Offer a manual refresh. Avoid telling the member to pay again. |
| New posting | Display the recorded transaction and open its receipt by UUID when permitted. A top-up earns zero points. |

**Example** With 100,000 MMK and 200 available points, a member pays 80,000 MMK from the wallet and redeems one point toward a 120,000 MMK bill. At an existing rate of 10,000 MMK per point, cash is 30,000 MMK. The default formula awards 150 points on cash at multiplier 0.5 and percent 100. Balances become 20,000 MMK and 349 points. Display the actual receipt because settings can differ. Never recalculate historical postings with current rates.

## 5. Activity, receipts and expiry

Use independent cursors for the two tabs. Request `page=1&per_page=15`, then use `meta.current_page` and `meta.last_page`. Merge by UUID within each list. Refresh page one after a mutation. Preserve timestamps and offsets supplied by the API.

**MMK tab** · `GET /wallet/transactions?page=1&per_page=15`

```json
{
  "success":true,
  "data":[{
    "uuid":"22222222-2222-4222-8222-222222222222",
    "type":"pay_bill",
    "amount":-80000,
    "balance_after":20000,
    "bill_reference":"BILL-1042",
    "points_redeemed":1,
    "points_earned":150,
    "created_at":"2026-12-24T10:00:00+06:30"
  }],
  "meta":{"current_page":1,"per_page":15,"last_page":1,"total":1,"from":1,"to":1}
}
```

**Points tab** · `GET /points/history?page=1&per_page=15`. Optional `type=earn`, `sort_by=created_at` and `sort_dir=desc`. Each row has its own UUID. Use signed `points`, or `point_earn` and `point_deducted` for separate columns.

```json
{
  "uuid":"33333333-3333-4333-8333-333333333333",
  "type":"earn",
  "status":"success",
  "points":150,
  "point_earn":150,
  "point_deducted":0,
  "balance_after":349,
  "description_en":"Points earned from bill BILL-1042",
  "reference_id":"BILL-1042",
  "wallet_transaction_uuid":"22222222-2222-4222-8222-222222222222",
  "created_at":"2026-12-24T10:00:00+06:30"
}
```

The earn and redemption rows may link to the same receipt. When the link is missing or null, show the point entry detail. Never infer the receipt from a timestamp, amount or display reference.

When available, show the receipt’s historical `point_spend_mmk`, `point_earn_unit_mmk`, `tier_multiplier`, `eligible_amount` and `formula`. On older receipts leave absent fields unavailable. Use the recorded discount and points directly.

**Receipt** · `GET /wallet/transactions/22222222-2222-4222-8222-222222222222` returns one object inside `data`.

```json
{
  "uuid":"22222222-2222-4222-8222-222222222222",
  "type":"pay_bill",
  "amount":-80000,
  "balance_after":20000,
  "bill_amount":120000,
  "bill_reference":"BILL-1042",
  "effective_bill_reference":"BILL-1042",
  "points_discount_amount":10000,
  "cash_amount":30000,
  "points_redeemed":1,
  "points_earned":150,
  "is_corrected":false,
  "effective_amount":-80000,
  "expires_at":null,
  "created_at":"2026-12-24T10:00:00+06:30"
}
```

| Wallet type | Display |
|---|---|
| `topup` | Positive amount received, expiry if supplied. |
| `pay_bill` | Total from `bill_amount`, discount, wallet paid from the magnitude of `amount` and counter from `cash_amount`. Zero wallet use is possible. |
| `refund` | Use history `refund_status` and `refund_review_status` when present. A zero hold awaiting review is not a completed refund. Show restored and reversed points only when returned. |
| `expire` | Expired amount, shown as a debit. |
| `correction_add`, `correction_deduct`, `correction_info` | Approved adjustment or information-only change. Use signed postings for totals and effective values for the corrected display. |

A posted top-up receipt can have null bill and cash fields. Hide unrelated rows. Do not display private notes, staff identity or internal review evidence, even if present in a legacy list response.

| Expiry request | Response and interpretation |
|---|---|
| `GET /wallet/expiring?days=30` | `data` is an unpaginated array such as `[{"expires_at":"2027-01-05T08:00:00+06:30","amount":15000}]`. Window 1–365 days, default 30. Only remaining positive timed amounts appear. |
| `GET /points/expiring?days=30&page=1&per_page=15` | Paginated point records with `uuid`, `points` and `expires_at`. Keep expiry schedules separate. |

## 6. News, alerts and help

| Request | Response inside `data` | UI action |
|---|---|---|
| `GET /announcements?page=1&per_page=20` | Array of published entries visible to the member's tier | Use `home_page_image_url` for Home when supplied. An empty eligible list is valid. |
| `GET /announcements/{announcement}` | `{"id":7,"title_en":"Member update","content_en":"New counter hours","image_url":null,"published_at":"2026-12-24T08:00:00+06:30"}` | Pass returned ID. Use `_my` fields for Myanmar with fallback. Render content safely. |
| `GET /notifications?page=1&per_page=20` | Paginated inbox, example below | `read_at=null` means unread. A current page count is not the global unread count. |
| `PUT /notifications/{uuid}/read` | `null` | Empty body. Update one row on success. |
| `PUT /notifications/read-all` | `null` | Empty body. Refresh loaded pages after success. |
| `GET /customer-supports`, public | Array of `{"uuid":"…","name":"Member Services","phone_number":"…","email":"help@example.invalid","address":"Main counter"}` | Use the tenant-approved support contact. |

**Example inbox item**

```json
{
  "uuid":"44444444-4444-4444-8444-444444444444",
  "channel":"in_app",
  "event_code":"wallet_payment",
  "subject":"Payment complete",
  "content":"Your 120000 MMK bill was paid.",
  "metadata":{"wallet_transaction_uuid":"22222222-2222-4222-8222-222222222222"},
  "status":"sent",
  "read_at":null
}
```

`wallet_topup` and `wallet_payment` are inbox events. Open the linked receipt only with `wallet_activity` and a valid UUID. A sent inbox record does not prove push delivery or that the member read it. The prototype's preferences and privacy rows are informational. No customer preference write is exposed for those rows.

If `tenant_global_profile` is enabled and the published source is approved, public `GET /profiles?contact_type=support&page=1&per_page=20` returns profiles with `contacts[]`. Select contacts whose `type_key` is `support`. Read `name`, `phones[]`, `emails[]` and `address`. Follow the [published profile guide](global-profile-mobile.md) for visibility, ordering and missing data.

## 7. Account and session lifecycle

| Request | Body | Result |
|---|---|---|
| `PUT /profile` | `{"name":"Example Member","preferred_language":"my"}` | Updated customer. May also send email, date of birth and gender. Do not send role, balances, tier, phone or company. |
| `POST /devices` | `{"device_id":"example-installation","token":"<device-token>","platform":"android","app_version":"1.0.0","device_name":"Member phone"}` | 201, `device_id`, `platform`, `is_active` and `last_used_at`. Required fields are device ID, token and platform (`ios` or `android`). Only register with appropriate consent. |
| `DELETE /devices/{deviceId}` | None | 200, null. Use the installation ID when removing a registered device. |
| `POST /logout` | None | 200, null. Clear secure credentials, QR image, member data and in-flight work. A network failure leaves server revocation unconfirmed. |

## 8. Errors and acceptance checks

```json
{"success":false,"message":"This feature is not available.","error_code":"FEATURE_DISABLED"}
```

| HTTP result | What to do |
|---|---|
| 401 | Clear expired credentials and require login. Do not replay writes after sign-in. |
| 403 | Show account restrictions. A closed account must not keep a visible QR. |
| 404 | Distinguish disabled feature, unavailable receipt, expired news and unknown phone by endpoint and code. Never switch tenants. |
| 409 | Reload identity or registration state. `PHONE_REQUIRES_SUPPORT` requires staff help. |
| 422 | Read `errors[field]` arrays when present, show the first useful message and retain safe input. `PHONE_ALREADY_IN_USE` directs the user to sign in. |
| 429 | Respect `Retry-After` or returned cooldown. No automatic OTP resend. |
| Timeout or 5xx | Retry reads deliberately. Resolve an uncertain registration, OTP, profile or read-status write before repeating it. |

**Release checks** Run both a wallet-enabled fixture and a wallet-disabled fixture. Verify login, registration with and without identity, blocked account, QR enlargement, top-up with zero earnings, the split-payment example, null receipt links, foreign receipt 404, empty news, inbox read state and sign-out. Use synthetic fixtures only. Full API schemas are in the [OpenAPI snapshot](../api-documentation.yaml), with [staff-side steps](aryu-frontend.md) in the companion guide.
