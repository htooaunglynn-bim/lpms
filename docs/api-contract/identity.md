# Tenant customer identity API

In Central, send `PUT /api/central/v1/tenants/{tenant}/features` with
`{"features":{"identity_verification":true},"reason":"Enable identity collection"}`. The switch defaults to off.
Use the existing staff or customer `GET /features` response to decide whether
to collect identity fields. Run tenant migrations and refresh the tenant's
`PermissionsSeeder` before activation. Grant `customer.identity_review` to
staff who handle the review queue. The seeder includes it in the built-in
administrator role.

In Central, the confirmation trims the audit reason and requires 3–500
characters. The audit trail records the operator, tenant, and reason.
The **Notify hospital admins** option starts unchecked. To opt in through the
API, set `notify_tenant_admins: true`. Notification is attempted after a saved
change. The response includes `notification.status` (`sent`, `unavailable`,
or `not_requested`) and `notification.notified_count`. Saving the same value
again sends no notification.

## Reference endpoints

All four lists are public on tenant hosts, even with the switch off. Each
returns the standard `{"success":true,"message":"…","data":[…]}` envelope.

| GET path under `/api/v1/customer` | Example item |
| --- | --- |
| `/nrc/regions` | `{"id":12,"en":"12","mm":"၁၂"}` |
| `/nrc/townships?region_id=12` | `{"id":"12-လမန","region_id":12,"en":"LaMaNa","mm":"လမန"}` |
| `/nrc/citizenship-types` | `{"id":"N","en":"N","mm":"နိုင်"}` |
| `/passport/countries` | `{"id":"MM","en":"Myanmar (Burma)","mm":"မြန်မာ"}` |

Omit `region_id` for all townships. Invalid region IDs return 422. Region and
township values are the codes printed on the card. IDs are independent of
list position and English spelling.

The supplied NRC config is the source for the tenant acceptance list. Its
399 rows include two repeated region/code pairs, `3/ကဆက` and `11/ကဖန`.
The local config keeps 397 distinct pairs and normalizes the Myanmar digit
zero used in a township code to the letter Wa. English township codes come
from the supplied transliteration table. A comparison with the
[bilingual community dataset](https://github.com/chuuhtetnaing/myanmar-nrc-format-dataset)
found 354 matching pairs, 43 supplied-only pairs and 70 community-only pairs.
The acceptance list follows the supplied codes for those differences. These
lists validate format and known codes. They do not verify that a card was
issued. Passport countries come from Symfony Intl's ICU-backed ISO country
catalog. The list and the validator share the same country IDs.

## Customer and staff workflows

Send `multipart/form-data` with the usual customer fields on
`POST /api/v1/customer/register` or `POST /api/v1/staff/customers`.
When the switch is on, include exactly one of the following sets. Each file
must be a JPEG, PNG or WebP image. Application validation has no image size or
dimension limit. HTTP runtime limits still apply.

| Type | Multipart fields |
| --- | --- |
| NRC | `id_type=nrc`, `id_number=12/LaMaNa(N)123456`, `nrc_front=@front.jpg`, `nrc_back=@back.jpg`, `selfie=@selfie.jpg` |
| Passport | `id_type=passport`, `passport_number=AB123456`, `issuing_country=MM`, `expiry_date=2030-10-30`, `passport_photo=@passport.jpg`, `selfie=@selfie.jpg` |

On mobile, finish registration through `POST /api/v1/customer/otp/verify`
with `{"phone":"+95961000038","purpose":"registration","code":"123456"}`.
Phone verification makes the identity visible to reviewers with status
`pending`. If the registration code expires, request a new login code
through `/otp/request` and verify with purpose `login`.
Staff creation records identity approval immediately.

Existing customers can submit the same identity fields to
`POST /api/v1/customer/kyc` with their bearer token. Use
`GET /current` under that prefix to discover the record, `GET /{submission}`
for detail, and `POST /{submission}/resubmit` to replace a rejected identity.
The current endpoint returns `{"status":"not_submitted","can_resubmit":false}`
in `data` until the first submission. A pending or approved submission
cannot be replaced and conflicts return 409.

Staff with review permission use `GET /api/v1/staff/kyc` for the pending
queue, `GET /{submission}` for detail and `POST /{submission}/decision`
to approve with `{"status":"approved"}` or reject with
`{"status":"rejected","rejection_reason":"The photo is unreadable."}`.

Identity response example, with the document URLs shortened:

```json
{
  "success": true,
  "message": "Identity submitted.",
  "data": {
    "id": "019b0034-fc9c-772c-894e-9ad205e871e8",
    "status": "pending",
    "can_resubmit": false,
    "id_type": "passport",
    "masked_number": "****3456",
    "issuing_country": "MM",
    "expiry_date": "2030-10-30",
    "reviewed_at": null,
    "rejection_reason": null,
    "documents": {"passport_photo": "<signed URL>", "selfie": "<signed URL>"}
  }
}
```

Download each signed URL with the same role's API bearer token within five
minutes. A replaced document invalidates its previous URL. Disabled KYC
routes return 404. Staff reviews do not change customer sign-in access.

Staff forms can use the public staff paths `GET /api/v1/staff/nrc/regions`,
`/nrc/townships`, `/nrc/citizenship-types`, and `/passport/countries`.
The staff customer detail includes `identity_status` when the switch is on.
Use the existing JSON update for profile edits that retain a current identity.
When there is no submission or it was rejected, submit the profile fields and
a complete identity together with multipart `POST /api/v1/staff/customers/{customer}`.
The same multipart endpoint replaces an approved identity. Review a pending
submission before replacing it. Staff identity uploads are recorded as approved.
