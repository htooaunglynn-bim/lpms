# Mobile · Public hospital overviews

Call the hospital's tenant host with `Accept: application/json`. These endpoints are public and support reading before or after sign-in.

| Method and path | Result |
| --- | --- |
| `GET /api/v1/customer/overviews` | Hospital overview list in `data[]`, with pagination in `meta`. |
| `GET /api/v1/customer/overviews/{overview}` | One overview in `data`. Use its UUID. A missing overview returns `404`. |

## Visibility

Every overview is available on mobile. An overview has no `status` field. Each
contact must have `status: "published"` **and** `is_show_mobile: true`. Deleted
contacts are excluded. Overviews remain visible with `contacts: []` if none of
their contacts qualify.

The public contact schema includes `id`, `uuid`, `slug`, `type`, `name`, `phones`, localized titles and descriptions, `address`, visibility and sort fields, and timestamps. The response omits `emails`, `creator_id`, and unknown keys. Render every value in `phones` separately. Contact types and slugs are strings. Apps can use a known slug to locate a contact or render unknown types as general contacts.

## Read and filter

For the list endpoint, `contact_type` filters **overviews** by a matching visible contact. The resulting overview can still contain other visible contact types. Use `q` to search overview text or visible contact names, slugs, titles, and phone numbers. Contact emails are excluded from public search. List options also include `sort_by` (`name`, `created_at`, or `updated_at`), `sort_dir` (`asc` or `desc`), `page`, and `per_page` (1–100, default 20). The default order is newest created first.

```http
GET /api/v1/customer/overviews?contact_type=emergency_hotline
Accept: application/json
```

Example detail response:

```json
{
  "success": true,
  "message": "",
  "data": {
    "id": 1,
    "uuid": "e7160de0-77af-4bce-9065-a4d71865d9cf",
    "name": "Pinlon Hospital",
    "description_en": null,
    "description_my": null,
    "address": null,
    "image_url": null,
    "logo_url": null,
    "contacts": [
      {
        "id": 1,
        "uuid": "b3468db6-c7c9-4df5-a5c9-56ca3b6c44b6",
        "slug": "emergency-desk",
        "type": "emergency_hotline",
        "name": null,
        "title_en": "Emergency Desk",
        "title_my": null,
        "description_en": null,
        "description_my": null,
        "address": null,
        "phones": ["+12025550101", "+12025550103"],
        "status": "published",
        "is_show_mobile": true,
        "sort_order": 0,
        "created_at": "2026-12-18T10:00:00+06:30",
        "updated_at": "2026-12-18T10:00:00+06:30",
        "deleted_at": null
      }
    ],
    "created_at": "2026-12-18T10:00:00+06:30",
    "updated_at": "2026-12-18T10:00:00+06:30"
  }
}
```

Contacts appear in `sort_order` order, with numeric ID breaking ties. Use the overview's `image_url` and `logo_url` if present. For staff contact updates, see the [staff frontend guide](staff-overviews.md).
