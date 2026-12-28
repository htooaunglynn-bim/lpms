# Staff frontend · Hospital overviews

Send requests to the hospital's tenant host. Include `Accept: application/json` and a staff bearer token. Use the overview UUID returned by the API in `{overview}`.

| Method and path | Permission | Result |
| --- | --- | --- |
| `GET /api/v1/staff/overviews` | `marketing_content.view` | Find an existing overview and its UUID. |
| `GET /api/v1/staff/overviews/{overview}` | `marketing_content.view` | Read the current overview and its active contacts, including draft and hidden contacts and staff emails. |
| `PUT /api/v1/staff/overviews/{overview}` | `marketing_content.update` | Replace contacts on an existing overview. Returns `200`. |

## Contacts editor

Load the existing overview, then save contact changes with **PUT**. Staff can add, remove, and edit contacts in this editor. The body accepts only `contacts`.

- **Add a contact** by adding an entry without a UUID. The server generates its UUID.
- **Edit a contact** by sending its existing UUID with the required `slug` and `type` and any fields to update. Keep the existing UUID if its slug or type changes.
- **Remove a contact** by omitting it from the submitted array. **Sending `contacts` replaces the active list. Include every contact you want to retain.**
- Send `"contacts": []` to remove all active contacts. Omitting `contacts` returns `422`.
- Read the latest staff detail before editing and use the saved response to refresh local state. This gives the editor the UUIDs assigned to newly added contacts.
- Give each phone number and email address its own editable input. Serialize the inputs as arrays of strings. Treat phone numbers as text so leading zeroes and the `+` sign are preserved.

The only staff write route is PUT for contacts on an existing overview. The
collection POST is disabled. Overview records have no publication status;
only individual contacts have a status.

## PUT · Update contacts

Send `Content-Type: application/json` to `PUT /api/v1/staff/overviews/{overview}`. Replace the sample contact UUID with the one returned by the staff API. This example keeps and edits the emergency contact and adds an appointments contact. Include any other existing contacts you want to keep.

```json
{
  "contacts": [
    {
      "uuid": "b3468db6-c7c9-4df5-a5c9-56ca3b6c44b6",
      "slug": "emergency-desk",
      "type": "emergency_hotline",
      "phones": ["+12025550101", "+12025550103"],
      "emails": ["er@example.com", "night-desk@example.com"]
    },
    {
      "slug": "appointment-desk",
      "type": "appointments",
      "name": "Appointment Desk",
      "phones": ["+12025550104"],
      "status": "draft",
      "is_show_mobile": false
    }
  ]
}
```

| Contact fields | Rules |
| --- | --- |
| `slug`, `type` | Required on each submitted contact. Slug is unique within the submitted list and uses lowercase letters, digits, and hyphens between segments. Type is a custom string such as `appointments`. Both have a 100-character limit. |
| `uuid` | Existing contact identifier on update only. It must belong to an active contact on this overview. |
| `phones`, `emails` | Up to 20 strings per array. Omit to keep the existing values. Use an empty array to clear. Emails are staff only. |
| `name`, `title_en`, `title_my`, `description_en`, `description_my`, `address` | Optional text fields. |
| `status`, `is_show_mobile`, `sort_order` | Status is `draft` or `published`. New contacts default to `draft`, `false`, and `0`. |

Send at most 100 contacts. Build the write payload from these approved fields. Sending response-only keys such as `id`, `creator_id`, or timestamps inside a contact returns `422`.

Handle `401` for missing or invalid authentication, `403` for insufficient permissions, `404` for a missing overview, `405` for unsupported methods, and `422` for validation errors. See the [mobile guide](mobile-overviews.md) for visibility rules.
