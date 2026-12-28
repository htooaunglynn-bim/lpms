# Staff frontend migration to Global Profile

Move tenant staff management of `/api/v1/staff/emergency-hotlines` and `/api/v1/staff/customer-supports` into the selected profile's contact editor. **Staff save drafts. Central publishes them.** Show “Saved draft” and use `has_pending_changes` to flag pending publication. Hiding, deleting or changing a number leaves the previous public snapshot live until Central republishes.

## Access and reads

Use the current tenant host, existing authenticated staff session and `Accept: application/json`. The tenant must have `tenant_global_profile` enabled (default off). Check the new permissions independently of legacy access.

| GET under `/api/v1/staff` | With `marketing_content.view` |
| --- | --- |
| `/profiles/types` | Read `data.types` and `data.version`. Only offer supported keys. |
| `/profiles?page=1&per_page=20` | Read working profiles in `data[]` through `meta.last_page`. Select the intended profile by UUID. |
| `/profiles/{profileUuid}` | Read `data.version`, `data.has_pending_changes` and `data.contacts[]`, including hidden contacts and their own versions. |

If no profile exists, ask Central to create one. Staff cannot create the profile, edit its core fields or publish. A profile list filter such as `contact_type=support` selects profiles. Filter their contacts separately for display.

## Map the two editors

| Legacy field or action | Global Profile draft |
| --- | --- |
| Emergency hotline | `type_key: "emergency"`, with `title_en`, `title_my`, `description_en`, `description_my` |
| Customer support | `type_key: "support"`, with `name`, `address` and optional `label` |
| `phone_number` and `email` | `phones[]` and `emails[]` as strings, up to 20 each. Every address on a visible contact becomes public when Central publishes. Enter only approved public addresses. |
| Hotline `status` and `is_show_mobile` | Set `is_visible` deliberately. New contacts default to hidden. Only approved published, mobile-visible hotlines should be carried over as visible. |
| `sort_order` | Reorder the full active contact list across categories. |

Check the types response first. Some definitions omit `emergency`. Do not substitute `custom` or `support` for a missing category. Require a usable emergency number in the editor because the API accepts empty phone lists. Keep phone strings up to 32 characters. Use a unique active slug per profile, up to 100 lowercase letters or digits with single hyphens between words. A profile supports 100 active contacts.

## Save contacts

Use `marketing_content.update` and JSON bodies. In the table, the base is `/api/v1/staff/profiles/{profileUuid}/contacts`. Use Global Profile UUIDs from the response. Leave legacy records and UUIDs intact.

| Method and path | Body |
| --- | --- |
| POST base | Profile `expected_version`, fresh `idempotency_key` (max 100 characters), `type_key`, `slug` and desired fields |
| PATCH base`/{contactUuid}` | Contact `expected_version` and changed fields only. Send `[]` to clear a phone or email list. |
| DELETE base`/{contactUuid}` | Contact `expected_version` in the JSON body |
| PUT base`/order` | Profile `expected_version` and `order` containing every active contact UUID exactly once, including hidden and other categories |

Example POST body for a draft. Replace the sample key, version and illustrative numbers before use.

```json
{
  "expected_version": 4,
  "idempotency_key": "example-create-emergency-01",
  "type_key": "emergency",
  "slug": "emergency-desk",
  "title_en": "Emergency desk",
  "phones": ["001", "002"],
  "emails": [],
  "is_visible": false
}
```

A successful write returns the updated working **profile** in `data`. Replace the editor state and versions from that response. An optional staff `reason` may be supplied. Omit `notify_tenant_admins`.

- **401/403** — clear unauthorized state and recheck session and grants. **404** — check `error_code` for `FEATURE_DISABLED`, then verify tenant and resource UUIDs.
- **409** — reload on `VERSION_CONFLICT` and review changes before resubmitting. `IDEMPOTENCY_CONFLICT` means a create key was reused with different input. After a timeout, reconcile first. Never auto-retry a write. A deliberate replay of the same create must retain the identical body and key.
- **422** — show field errors or handle `CONTACT_TYPE_UNKNOWN`, `CONTACT_SLUG_TAKEN`, `CONTACT_LIMIT` and `INVALID_ORDER`. Reload the full list before rebuilding an invalid order.

## Pinlon UAT verification

The public list returned HTTP 200 with one primary profile, one emergency contact and one support contact. Both phone comparisons passed. Publication 1 included `emails` and `is_visible`. These checks covered the existing snapshot.

## Check before republishing

Review every visible contact in Central preview, including previously saved emails. Both customer list and detail will expose `emails` (an empty array when cleared) and `is_visible: true` for each visible contact. Hidden and deleted contacts are omitted. Older snapshots remain unchanged until Central republishes. After publication, verify both customer endpoints against the preview.

## Coordinate the switch

There is no automatic import or synchronization. Reconcile both legacy lists with the tenant owner, account for older app versions, and agree on a final edit window. Prepare the contacts, confirm visibility and order, then have Central preview and publish. Verify the unauthenticated `GET /api/v1/customer/profiles/{profileUuid}` against the approved numbers and labels. Verify email-only support and resolve missing emergency coverage before retiring the old editors. Avoid dual writes.

See the [mobile guide](global-profile-mobile.md) and [API contract](tenant-global-profile.md).
