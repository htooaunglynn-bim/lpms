# Mobile migration to Global Profile

Use published Global Profile contacts for the pre-login emergency and customer support screens. Keep the existing source for each tenant until the published replacement has been checked and approved. The backend does not copy or synchronize legacy rows.

## Read contacts on the current tenant host

Send `Accept: application/json`. Both GETs are public. Keep emergency access available before login. This change does not affect a customer's personal emergency contact.

| Current GET under `/api/v1/customer` | Replacement |
| --- | --- |
| `/emergency-hotlines` | Read profile contacts with `type_key === "emergency"` |
| `/customer-supports` | Read profile contacts with `type_key === "support"` |

1. If the tenant has an approved profile UUID, call `GET /api/v1/customer/profiles/{profileUuid}` and read `data.contacts`. One request can serve both screens.
2. For multiple profiles, call `GET /api/v1/customer/profiles?page=1&per_page=20`. Read each `data[].contacts` through `meta.last_page`. Pagination counts profiles. Keep contacts grouped by profile and retain the tenant's approved selection. The first profile is alphabetically first by default. Use `is_primary=1` only if the tenant has verified a published primary.
3. Filter the nested contacts by exact type even when using `?contact_type=emergency` or `?contact_type=support`. The query selects matching **profiles** and returns their full public contact lists. Preserve the returned contact order. Do not send the legacy `sort_by=sort_order` on the profile list.

Example detail response, shortened with synthetic values. The phone strings illustrate formatting only.

```json
{
  "success": true,
  "data": {
    "uuid": "00000000-0000-4000-8000-000000000001",
    "publication_version": 3,
    "contacts": [
      {"uuid": "00000000-0000-4000-8000-000000000002", "type_key": "emergency", "title_en": "Emergency", "title_my": "အရေးပေါ်", "phones": ["001", "002"], "emails": [], "is_visible": true, "sort_order": 0},
      {"uuid": "00000000-0000-4000-8000-000000000003", "type_key": "support", "name": "Help desk", "phones": [], "emails": ["help@example.com"], "is_visible": true, "address": "Ground floor", "sort_order": 1}
    ]
  }
}
```

## Render safely

- Replace `phone_number` with `phones[]`. Keep strings, leading zeros and country prefixes. Offer each valid number separately. Hide the call action when none is usable.
- Use the contact's localized `title_en` or `title_my` and `description_en` or `description_my`. Fall back to the other language, then `name` or `label` for a missing title. Use the contact's own `address` for support.
- Both public endpoints return `emails[]` and `is_visible: true` for visible contacts after publication or republication. Offer each valid address separately. Hide the email action for an empty array. Support email-only contacts even when `phones` is empty.
- Hidden and deleted contacts are excluded at publication. Older snapshots may omit either field. Treat missing emails as `[]` and skip contacts explicitly marked `is_visible: false`. Refresh after republication. Use the UUIDs returned by the profile API. Pinlon UAT preserved both legacy contact UUIDs. Scope cached reads to the tenant and discard late results after a tenant change.

## Before switching

Have Central enable `tenant_global_profile` (default off) and publish the intended visible contacts. Compare the public result with both legacy lists, including numbers, language, order and location. Confirm the tenant supports the required categories. A draft save alone leaves the previous snapshot live.

- **404 with `error_code: FEATURE_DISABLED`** means Global Profile is unavailable. A missing or unpublished profile UUID also returns 404. Verify the tenant and publication before switching.
- **200 with empty data, missing category or no usable emergency phone** means the replacement is incomplete for that screen. Keep the migration on hold. After switching, show an explicit unavailable state and offer a refresh. Never substitute another category or silently resurrect removed numbers.
- **422** means check query parameters. For network or server failures, show a retryable read error separately from an empty list.

See the [API contract](tenant-global-profile.md) and [staff workflow](global-profile-frontend.md).
