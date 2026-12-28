# Global promotional types · implementation review

Central owns the numeric ID, lowercase immutable code, title, required icon, URL/image/text format, order and availability. The Central migration adds a unique code, enum, active and ordering indexes. The tenant migration adds one nullable indexed bigint with no foreign key or uniqueness constraint. No UUID or legacy column changes. Many records can share a master. V1 still returns the saved legacy type. See [consumer handoff](api-contract/promotional-clients.md) and [route inventory](api-contract/endpoints.md).

## Central

At /api/central/v1/promotional-content-types use GET for the collection or /{id}, POST multipart for creation, PUT /{id} for partial edits (POST multipart with _method=PUT for replacement), PATCH /{id}/status with is_active and DELETE /{id}. All writes require a 3–500 character reason, including DELETE JSON. Central operator activity records the target, reason, safe definition fields, hashed icon reference and usage. No tenant notifications. Only the super administrator built-in role gets new grants from CentralPermissionsSeeder. Review the existing built-in role sync before running it. For custom roles assign promotional_content_types.view and required create, update, status or delete grants explicitly.

List supports q, type, is_active (0/1), page, per_page 1–100, sort_by (id/code/title/type/sort_order/is_active/created_at/updated_at), sort_dir asc/desc. Defaults to order then ID. Standard data and meta plus unfiltered summary.total/active/inactive. Create requires code (1–50 alphanumeric lowercase segments joined by hyphen or underscore), title (1–255), type and icon. Order defaults to 0 and status to active. Success 201 on create, otherwise 200. Invalid fields 422. A null usage_count means unknown. Positive or unknown usage blocks delete and format changes with 409. Deactivation only hides linked records. Reactivation restores visibility. The catalog has no application cache.

Master writes and tenant assignments acquire Central row locks before the tenant commit. Usage scans every registered database including soft-deleted tenants, grouped per page. Confirm all retained databases are still registered and accessible before release. Do not restore unregistered tenant backups or write references directly while catalog operations run. Reconcile restored databases before enabling access. A scan failure blocks destructive operations. Load test high tenant counts before rollout.

## Media

Central public disk promotional-content-types/icons uses random filenames. Set the public disk URL to the Central HTTPS origin and verify the storage link, MIME headers and existing CSP. The Vue client accepts only same-origin matching paths. Up to 2 MiB for icons, raster at most 2048 per dimension, re-encoded PNG from JPEG/PNG/WebP or a single PNG-backed ICO. SVG accepts a restricted static subset through the existing sanitizer. No external downloads. Tenant images use the existing public tenant disk and domain folder with a 5 MiB ceiling. Old managed files are checked for references after commit. On cleanup warnings compare DB references with disk inventory before removing any orphan. Preserve external URLs.

## Rollout and recovery

1. Obtain approval for each target and take verified DB and media backups. Inventory each registered tenant with artisan promotions:reconcile TENANT before schema changes. No --apply. Pause content writes during migration. Keep new code out of traffic until both schemas exist.
2. Run the forward Central migration, review the [43 defaults, artwork conditions and recovery procedure](promotional-defaults.md), then use the catalog-only seeder once approved. Reruns skip existing codes, including customized entries. Run the additive tenant migration for each database, including archives. Provision the Central permissions separately.
3. Repeat preview. Match only single-field content, verified social host boundaries and known legacy kinds. Generic HTTP(S) links of kind url map to website. Check image files locally. Review null, invalid, unknown, mixed, missing or ambiguous rows manually. The report contains IDs, legacy kinds, proposed codes and outcomes. Nonzero exit means unresolved rows or changed totals. Run with --apply only on an approved, stable dataset. Per-row locks, unchanged-row comparison and direct reference-only updates preserve timestamps. Repeat after interruption. Compare IDs, counts, full fields and media checksums to backups.
4. Default PROMOTIONAL_CONTENT_MODE=compat permits unlinked reads and deterministic legacy writes. Use legacy only for pre-catalog compatibility testing, as it permits the old arbitrary kinds. Do not enable it once types are in use. Switch to strict only after all rows and consumers are reconciled. Strict hides unlinked records and rejects legacy type input. Neither mode repurposes v1 type.
5. On issues freeze writes, restore compat for unlinked reads, retain both schemas, and reconcile audit and media against backups. Avoid rolling back to code ignoring inactive status. No destructive down migration. No deployment authorized.

## Data review evidence

Read-only inspection of the seven bundled database/data/demo_review.json entries used image_url as the fixture equivalent of image_path. The mapping function returned the following candidates. These are examples, not verification of deployed tenants.

| IDs | Stored kinds | Candidate |
|---|---|---|
| 5, 19 | promotional, social | youtube |
| 14 | social | facebook |
| 4, 3, 21 | promotional, promotional, social | tiktok |
| 27 | social | instagram |

Backfill never rewrites the saved type. For example a row with legacy social maps to the Facebook URL definition only after an exact host or subdomain match. A later title edit leaves social intact. Use the new content_format for rendering. A future code-based type response remains blocked.

### Owner review checklist

- Review legacy deletions and branding before the first installation. Central receipts preserve intentional deletions on subsequent runs. Inspect inactive_would_hide and inactive_hidden results before enforcement.
- Confirm the registry covers every retained database, the Central media origin and icon directory are reachable under the existing CSP, and the size limits and single-frame ICO subset suit operations.
- Verify that staff and mobile versions handle the new write restrictions. Check legacy null kinds, arbitrary kinds, mixed attachments and offline drafts. The existing reviewer demo middleware returns static fixture data, outside the live catalog workflow.
- Review grants, especially any existing wildcard or super administrator roles. No unrelated role receives direct grants through the new catalog seeder.
- Confirm final reconciliation results, restore drill and client rollout before strict enforcement. Production, shared local data and UAT are outside the verification evidence.
