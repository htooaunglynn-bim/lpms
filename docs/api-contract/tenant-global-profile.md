# Global Profile

The `tenant_global_profile` feature defaults off. Disabled requests return 404
`FEATURE_DISABLED`. Central uses `tenant_feature.view` and
`tenant_feature.update`. Staff uses `marketing_content.view` and
`marketing_content.update` for contact drafts only. Customer reads are public
and return published snapshots only. See the [endpoint index](endpoints.md).

## Writes

Central writes require a trimmed `reason` of 3–500 characters and accept
`notify_tenant_admins` (default false). Delivery is reported separately.
Create, contact create and publish require an `idempotency_key` of up to 100
characters. Retry the identical request with the same key after an uncertain
response. Reusing a key with a different body returns 409.

Core fields are `name`, `description_en`, `description_my`, `address` and
`is_primary`. Central create and core update accept optional multipart `cover_image` and
`logo` files. Supported formats are JPEG, PNG, GIF, BMP, WebP, AVIF and SVG.
SVG is sanitized. Omit a field to retain its current value or send JSON null
to clear it. Updates also accept `remove_cover_image` and `remove_logo` booleans.
Do not combine removal and replacement of the same image. For multipart updates
use POST with `_method=PATCH` and `1` or `0` for booleans. Uploaded
media is saved in the working draft and becomes public in the next publication.
Each upload receives a unique tenant-scoped path. Replacement and removal retain
files referenced by older snapshots. Preview includes `media.working` and
`media.published` with nullable `image_url` and `logo_url` values. Stale versions
return 409. Media changes require the same reason, permissions and audit history
as other Central writes. Contact fields are `type_key`,
`label`, bilingual titles and descriptions, `name`, `slug`, `phones`,
`emails`, `address` and `is_visible`. The types endpoint returns the
industry definition and version. Visibility takes effect after publication.
There can be 100 active contacts per profile, with 20 phones and 20 emails each.

All writes except profile creation require `expected_version`. Contact edits
and deletes use the contact version. Other operations use the aggregate profile
version. Reorder requires the complete active UUID list in `order`. A stale
version returns 409; reload before retrying. Independent contact edits can
succeed with their own versions. Aggregate conflicts can arise from unrelated
contact edits.

## Publication and history

Preview returns working and published public projections, pending changes,
authors and affected fields. Publishing atomically stores a new immutable
snapshot. New publications include `emails` (an array, possibly empty) and
`is_visible: true` for every visible contact in both public list and detail.
Hidden and deleted contacts, actors and reasons are excluded. Review contact
emails for public use before publishing. Older snapshots remain unchanged and
may omit these fields until republished. History is
paginated and restricted to Central operators. No legacy rows are migrated or
updated. Confirm legacy dependencies and obtain cutover approval before rollout.

## Key retention

Completed keys are retained for at least 24 hours. The tenant-scoped
`profiles:prune-keys {tenant}` command previews eligible keys. Add `--apply`
only when authorized to remove completed expired keys. In-flight keys are never
pruned.

## List queries

Both `GET /api/v1/staff/profiles` and `GET /api/v1/customer/profiles` accept
these query parameters. Responses include `data` and pagination `meta`.

- `q` searches profile text and contact fields using a case-insensitive substring.
  Staff search includes contact emails. Customer search excludes contact emails
  even when the published response contains them.
- Exact profile filters are `uuid`, `name`, `description_en`,
  `description_my`, `address`, `image_path`, `logo_path` and `is_primary`.
- Contact filters are `contact_uuid`, `contact_type`, `contact_slug`,
  `contact_name` and `contact_label`. All contact filters must match the same
  contact. Staff also supports `contact_visible` and `published`.
- `sort_by` accepts the profile text fields above, `uuid`, `is_primary` and
  `updated_at`. Staff additionally accepts `created_at` and `version`;
  customers accept `publication_version`. Customer update time is the
  publication time. Default sorting is `name` ascending.
- `sort_dir` accepts `asc` or `desc`. `page` starts at 1 and `per_page`
  defaults to 20 with a maximum of 100. Boolean filters accept `true`, `false`,
  `1` or `0`.

Example `/api/v1/customer/profiles?q=booking&contact_type=booking&sort_by=name&sort_dir=asc`.
Invalid parameters return 422. Customer filters and sorting never read working
drafts.

The response includes nullable `image_url` and `logo_url` for rendering.
Image uploads follow the [image upload policy](image-uploads.md).
