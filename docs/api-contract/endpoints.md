# API endpoint index

See the [image upload policy](image-uploads.md) for formats, validation and mixed attachments.

Sensitive Central role creation, permission changes, restoration and role assignment require super administrator authority and a current permission-impact review. The first otherwise valid request returns HTTP 409 `PERMISSION_IMPACT_REVIEW_REQUIRED` with `errors.permission_impact`, including the revision, affected account count and changed permissions. After reviewing the result, submit the same change with the revision in `Permission-Impact-Revision`. Changes to the effective inputs or affected holders require a fresh review.

Tier creation and updates (staff and Central) accept optional multipart files `icon_image` and `card_image`. Use JPEG, PNG, GIF, BMP, WebP, AVIF or SVG. SVG uploads are sanitized. On update, omit a field to keep it or send JSON null to clear it. Tier responses expose nullable `icon_image_url` and `card_image_url`. The existing text `icon` and general `image` remain independent.

New point payments, expiries and transfers use PAY-DE, EXP-DE, TRF-OUT or TRF-IN prefixes. Historical references remain valid. Staff point history accepts both the new reference and the original source identifier in q. Bill cancellation still accepts the redemption UUID.

This index combines the running Sail route registry and Scramble export.
Hosts and authorization differ by audience. Use `/docs/api` on the relevant
host or the [OpenAPI snapshot](../api-documentation.yaml) for request and
response schemas. The registry may expose alternate methods that Scramble
documents under a primary method. Laravel also registers HEAD for GET routes.

Credential fields are write-only. SMS settings return configuration flags and
last-four hints (null when unset or four characters or fewer). Firebase endpoints
return project/status metadata; Customer endpoints never return server keys.
See [promotional content contracts](../promotional-types.md) for v1 compatibility, Central write reasons and lifecycle. See [credential security](../credential-security.md).

Customer phone writes normalize Myanmar mobile numbers to E.164 (`+959…`).
Primary accounts require a phone. New primary accounts and changed primary phones
must not match any other customer, including linked, unlinked, deleted, or suspended
records. Linked members may have no phone, share a non-primary number, or share their
own primary account's phone. Active primary conflicts return HTTP 422
`PHONE_ALREADY_IN_USE`; deleted/suspended primary conflicts and non-primary
conflicts for primary writes return HTTP 409 `PHONE_REQUIRES_SUPPORT`.
Both use "You phone number are already exists so please contact admin."
Checks are application-level; the original database index covers active primary
phones only. No historical backfill or new reservation constraint is applied.
The change-phone field must be present; linked members may explicitly send `null`.
Unchanged normalized phones are not revalidated. These rules apply within the
request's tenant database, including staff create/change-phone and QR onboarding.

[Opt-in wallet and member extensions](../aryu-endpoint-implementation-plan.md#implementation-record) cover company name, balances, history links and alerts. See the [current availability rules](../features.md#wallet-extension-availability).

## Global Profile

The additive profile API is disabled by default. See the [profile contract](tenant-global-profile.md)
for permissions, version checks, publication and notification behavior. Legacy overview,
hotline and support routes remain independent.

| Method and path | Purpose |
| --- | --- |
| GET, POST /api/central/v1/tenants/{tenant}/profiles | List or create working profiles |
| GET /api/central/v1/tenants/{tenant}/profiles/types | Read industry categories |
| GET, PATCH /api/central/v1/tenants/{tenant}/profiles/{profile} | Read or edit core draft |
| POST /api/central/v1/tenants/{tenant}/profiles/{profile}/contacts | Create a contact |
| PATCH, DELETE /api/central/v1/tenants/{tenant}/profiles/{profile}/contacts/{contact} | Edit or remove a contact |
| PUT /api/central/v1/tenants/{tenant}/profiles/{profile}/contacts/order | Reorder contacts |
| GET /api/central/v1/tenants/{tenant}/profiles/{profile}/preview | Preview pending changes |
| POST /api/central/v1/tenants/{tenant}/profiles/{profile}/publish | Publish a snapshot |
| GET /api/central/v1/tenants/{tenant}/profiles/{profile}/revisions | Read paginated history |
| GET /api/v1/staff/profiles, /api/v1/staff/profiles/{profile}, /api/v1/staff/profiles/types | Read working profiles and categories |
| POST /api/v1/staff/profiles/{profile}/contacts | Create a working contact |
| PATCH, DELETE /api/v1/staff/profiles/{profile}/contacts/{contact} | Edit or remove a working contact |
| PUT /api/v1/staff/profiles/{profile}/contacts/order | Reorder working contacts |
| GET /api/v1/customer/profiles, /api/v1/customer/profiles/{profile} | Read published profiles with visible contacts, including `emails` and `is_visible` on new publications |

## Central


Central tenant mutations require a trimmed `reason` of 3–500 characters in the
request body, including DELETE and action routes. Send
`notify_tenant_admins: true` to notify the hospital's configured recipients
after the write succeeds. The default is false. Notification status is returned
as `notification.status` (`not_requested`, `sent`, `pending`, or
`unavailable`) with `notified_count`. Bulk changes return it per successful
tenant in `data.results`. For tenant creation, opted-in delivery waits for the
first administrator. That request also reports the deferred outcome in
`creation_notification`. A purged tenant reports delivery as unavailable.

| Method and path | What it does | Route guards |
| --- | --- | --- |
| `GET /api/central/v1/alerts` | List central alert |  |
| `POST /api/central/v1/alerts/scan` | Runs `alerts:scan` inline instead of waiting for the five-minute schedule. Returns the counts it changed. |  |
| `GET /api/central/v1/alerts/summary` | Open alerts by severity, and how many are unacknowledged. Cheap enough to poll for the header badge. |  |
| `POST /api/central/v1/alerts/{alert}/acknowledge` | Records that an operator is handling it. The alert stays open until its condition clears or it is resolved. |  |
| `POST /api/central/v1/alerts/{alert}/resolve` | Closes the alert by hand. If its condition still holds, the next scan opens a new alert for it. |  |
| `GET /api/central/v1/audit-logs` | List audit log |  |
| `GET /api/central/v1/operations/{operation}` | Read a redacted durable operation and its steps. Only the creating Central actor can read it; other actors receive the same 404 as an unknown UUID. | Central authentication; actor scope |
| `POST /api/central/v1/operations/lookup` | Look up by the original idempotency key in the authenticated actor, tenant and operation-type scope. The key is accepted in the JSON body and is not stored in plaintext. | Central authentication; actor scope |
| `POST /api/central/v1/operations/{operation}/recover` | Explicitly resume an eligible operation. Currently supports `tenant.retier`; rechecks actor, current permission, tenant provisioning and the environment execution gate. | Central authentication; `tenant_tier.update` |
| `POST /api/central/v1/operations/recover` | Recover an operation by the original scoped key in the JSON body. Currently supports `tenant.retier`. | Central authentication; `tenant_tier.update` |
| `POST /api/central/v1/auth/login` | Returns a Sanctum token scoped to the `central` ability. loytal-admin keeps this token server-side in an httpOnly cookie and proxies calls; it is never exposed to the browser. |  |
| `POST /api/central/v1/auth/logout` | Logout (auth) |  |
| `GET /api/central/v1/auth/me` | Includes the roles and effective permissions the dashboard uses to decide which navigation and controls to render. |  |
| `PUT /api/central/v1/auth/password` | Atomically revokes every Central token belonging to this administrator, including the token used for the request. Reauthenticate with the new password. |  |
| `GET /api/central/v1/central-admins` | List central admin |  |
| `POST /api/central/v1/central-admins` | Create central admin |  |
| `DELETE /api/central/v1/central-admins/{centralAdmin}` | Delete an administrator while retaining audit history and revoking tokens in the same transaction. Only super admins may delete elevated targets. Self-delete is rejected; deleting the last super admin returns 409 `LAST_SUPER_ADMIN`. |  |
| `GET /api/central/v1/central-admins/{centralAdmin}` | View central admin |  |
| `PUT /api/central/v1/central-admins/{centralAdmin}` | Only super admins may change elevated admins, assign sensitive roles, or change super-admin status. Password, role and super-admin changes revoke existing Central tokens. Demoting the last super admin returns 409 `LAST_SUPER_ADMIN`. |  |
| `GET /api/central/v1/firebase` | View firebase |  |
| `POST /api/central/v1/firebase` | Create firebase |  |
| `GET /api/central/v1/firebase/tenants` | Tenants (firebase) |  |
| `POST /api/central/v1/firebase/validate` | Validate key (firebase) |  |
| `GET /api/central/v1/metrics/fleet` | One row per tenant (members, new members, points earned and redeemed, redemptions over the trailing window, last activity) plus fleet totals. A tenant whose database cannot be read reports `available: false` with a reason. Figures are cached per tenant (`central-fleet.cache_seconds`). |  |
| `GET /api/central/v1/metrics/overview` | Fleet-wide counts for the dashboard landing page: tenants by status, provisioning states worth acting on, the newest tenants, and the most recent audit entries. |  |
| `GET /api/central/v1/monitoring/issues` | Issues (tenant monitoring) |  |
| `POST /api/central/v1/monitoring/issues/{issue}/resolve` | Marks the issue resolved. It re-opens automatically if the same error happens again. |  |
| `GET /api/central/v1/monitoring/overview` | One row per tenant: the latest run of every scheduled task, failed runs in the last 24 hours, and open issue counts. `central` carries issues raised outside any tenant. |  |
| `GET /api/central/v1/monitoring/task-runs` | Task runs (tenant monitoring) |  |
| `GET /api/central/v1/roles` | The roles an administrator can be assigned, each with the permissions it grants. `is_built_in` marks the seeded roles, which cannot be changed. `deleted=1` lists the deleted roles instead. Not paginated. |  |
| `POST /api/central/v1/roles` | Create a custom role from catalog permissions. A name held by a deleted role returns 422 `ROLE_NAME_DELETED`; restore that role instead. Adding a sensitive permission without being a super admin returns 403 `SENSITIVE_PERMISSION`. |  |
| `GET /api/central/v1/roles/catalog` | Every permission a central role can hold, grouped by resource. `sensitive` permissions can only be granted or removed by a super admin. |  |
| `DELETE /api/central/v1/roles/{role}` | Soft delete: the role keeps its permissions and can be restored. Built-in roles return 422 `ROLE_LOCKED`; a role an administrator still holds returns 422 `ROLE_IN_USE`. |  |
| `PATCH /api/central/v1/roles/{role}` | Rename a custom role and/or replace its permissions (`permissions` is the full new set). Built-in roles return 422 `ROLE_LOCKED`. Adding or removing a sensitive permission without being a super admin returns 403 `SENSITIVE_PERMISSION`. |  |
| `POST /api/central/v1/roles/{role}/restore` | Bring a deleted role back with the permissions it had. A role that is not deleted returns 422 `NOT_DELETED`. |  |
| `GET /api/central/v1/setup-templates` | `hospital-standard` is the default and sole hospital template. Unsupported `setup_template` returns 422 on tenant creation. |  |
| `GET /api/central/v1/sms/balance` | Asks SMSPoh for the balance of the platform account, or of a tenant's own account with `tenant_id`. Cached for 60 seconds unless `refresh=1`. SMSPoh errors still return 200 with `available: false`. |  |
| `GET /api/central/v1/sms/messages` | Messages (sms gateway) |  |
| `GET /api/central/v1/sms/settings` | The global account and every tenant override. Secrets are never returned. |  |
| `PUT /api/central/v1/sms/settings` | Blank or omitted `api_key` / `api_secret` keep the stored value. |  |
| `GET /api/central/v1/sms/stats` | Counts by status for the last 7 and 30 days, by purpose (30 days), and the busiest tenants (30 days). |  |
| `POST /api/central/v1/sms/test` | Synthetic test only. Requires `Idempotency-Key`, a configured destination and quota policy. Dry run is the default. Returns the durable status and reserved cost units, and never treats provider acceptance as confirmed delivery. | `sms_gateway.update` |
| `PUT /api/central/v1/sms/webhook` | Update webhook (sms gateway) |  |
| `GET /api/central/v1/system/health` | Central database, cache, Redis and queue depth. Each probe is isolated: one failing dependency reports `down` with its error instead of taking the whole endpoint with it — this page is most needed exactly when something is broken. |  |
| `POST /api/central/v1/system/maintenance/run-all` | Returns 409 `MAINTENANCE_RUN_ALL_DISABLED` until every command has an approved scope and durable recovery record. Individual allowlisted commands remain separately callable. |  |
| `POST /api/central/v1/system/maintenance/{command}` | One allowlisted command with `Idempotency-Key` (1–100 characters). Returns a durable actor-scoped operation UUID, state, bounded sanitized output, and replay indicator. Duplicate keys replay a terminal result; unresolved operations return 409 and are not automatically retried. Execution is limited to explicitly authorized fake handlers in testing. Real commands remain disabled. | `system.maintain` |
| `POST /api/central/v1/system/maintenance/operations/{operation}/recover` | Actor-scoped recovery. Reconciles a finished step without repeating it, or starts an unclaimed operation with current synthetic execution authority. Unresolved handler effects return 409. | `system.maintain` |
| `GET /api/central/v1/tenants` | List tenant |  |
| `POST /api/central/v1/tenants` | Creates the tenant and queues creation of its database. Returns 202 — the tenant comes back with `provisioning.state` of `pending`; poll `GET tenants/{tenant}/provisioning` until it reaches `ready` or `failed`. The tenant is created with status `pending` and stays there until an operator activates it, which is only permitted once provisioning has succeeded. The first staff administrator is created separately, through `POST tenants/{tenant}/staff`, once the tenant is ready. That endpoint takes a password, and deferring it means no credential is ever parked in the database waiting for a queue worker. |  |
| `POST /api/central/v1/tenants/bulk/activate` | Activates each listed tenant. Outcomes are per tenant: `ok`, or `error_code` such as `TENANT_ALREADY_ACTIVE`, `TENANT_NOT_PROVISIONED` or `NOT_FOUND`. |  |
| `POST /api/central/v1/tenants/bulk/suspend` | Suspends each listed tenant with the same reason. Outcomes are per tenant: `ok`, or `error_code` such as `TENANT_ALREADY_SUSPENDED` or `NOT_FOUND`. |  |
| `GET /api/central/v1/tenants/export` | Every tenant matching the same filters and sort as the list (`q`, `status`, `provisioning`, `archived`, `sort_by`, `sort_dir`), unpaginated, as a CSV download. |  |
| `DELETE /api/central/v1/tenants/{tenant}` | A soft delete. The tenant stops appearing in the default listing; its database is left completely intact and it can be restored. Use the purge endpoint to destroy data. |  |
| `GET /api/central/v1/tenants/{tenant}` | View tenant |  |
| `PUT /api/central/v1/tenants/{tenant}` | Profile fields only. Status changes go through the suspend/activate endpoints, and the id and domain are immutable — the id names a live database, and the domain is how tenancy resolves requests. |  |
| `POST /api/central/v1/tenants/{tenant}/activate` | Lifts a suspension, or brings a newly provisioned tenant online for the first time. Refused while provisioning is anything other than `ready`. |  |
| `GET /api/central/v1/tenants/{tenant}/alert-routes` | Every staff alert with the roles it is routed to, whether it falls back to admins (no roles), and how many active staff receive it; plus every role in the hospital with its active staff count. |  |
| `PUT /api/central/v1/tenants/{tenant}/alert-routes/{event}` | Replace the alert's roles with `roles` (names of roles in this hospital). An empty list sends the alert to the `admin` role. Takes effect on the next alert. `reason` is required. |  |
| `GET /api/central/v1/tenants/{tenant}/announcements` | Paginated. `trashed=only` lists deleted announcements, `trashed=with` both; omitted lists live ones. `q` matches the title; `status` is draft, scheduled or published. |  |
| `POST /api/central/v1/tenants/{tenant}/announcements` | `status` defaults to `draft`. |  |
| `GET /api/central/v1/tenants/{tenant}/announcements/options` | The tenant's announcement categories and tiers, for the category and tier pickers. |  |
| `DELETE /api/central/v1/tenants/{tenant}/announcements/{announcement}` | Soft delete. It also appears in the hospital's own recycle bin. |  |
| `GET /api/central/v1/tenants/{tenant}/announcements/{announcement}` | Finds deleted announcements too; `deleted_at` says which. |  |
| `PUT / POST /api/central/v1/tenants/{tenant}/announcements/{announcement}` | Any subset of fields. A deleted announcement is refused with `CONTENT_DELETED`. |  |
| `POST /api/central/v1/tenants/{tenant}/announcements/{announcement}/restore` | An announcement that is not deleted is refused with `NOT_DELETED`. |  |
| `GET /api/central/v1/tenants/{tenant}/domains` | List tenant domain |  |
| `POST /api/central/v1/tenants/{tenant}/domains` | Attaches another hostname to the tenant. The first domain on a tenant is its primary one; additional domains all resolve to the same database. |  |
| `DELETE /api/central/v1/tenants/{tenant}/domains/{domain}` | Refused for a tenant's last remaining domain: with no domain, tenancy can no longer resolve any request and the tenant becomes unreachable through the API. |  |
| `GET /api/central/v1/tenants/{tenant}/promotional-content-types` | All Central definitions with tenant assignment flags and revision | tenant.view + promotional_content_types.view |
| `PUT /api/central/v1/tenants/{tenant}/promotional-content-types` | Reviewed changes to assignments for an active, ready tenant. Requires revision, changes, reason and optional notify_tenant_admins. Unassigning hides linked content without deletion. | tenant.view + promotional_content_types.view + promotional_content_types.update |
| `GET /api/central/v1/promotional-content-types` | Search and paginate global types including inactive | promotional_content_types.view |
| `POST /api/central/v1/promotional-content-types` | Multipart icon and immutable code | promotional_content_types.create |
| `GET /api/central/v1/promotional-content-types/{id}` | Definition and nullable usage_count | promotional_content_types.view |
| `PUT /api/central/v1/promotional-content-types/{id}` | Partial edit. Format changes require verified zero usage | promotional_content_types.update |
| `PATCH /api/central/v1/promotional-content-types/{id}/status` | Set is_active explicitly | promotional_content_types.status |
| `DELETE /api/central/v1/promotional-content-types/{id}` | Requires verified zero usage | promotional_content_types.delete |
| `GET /api/central/v1/tenants/{tenant}/faqs` | Paginated. `trashed=only` lists deleted FAQs (to restore), `trashed=with` lists both; omitted lists live FAQs only. `q` matches question or answer in either language. |  |
| `POST /api/central/v1/tenants/{tenant}/faqs` | `status` defaults to `draft`. |  |
| `DELETE /api/central/v1/tenants/{tenant}/faqs/{faq}` | Soft delete. Send `reason` (and optionally `notify_tenant_admins`) in the body. Returns the FAQ with `deleted_at` set. |  |
| `GET /api/central/v1/tenants/{tenant}/faqs/{faq}` | Finds deleted FAQs too; `deleted_at` says which. |  |
| `PUT /api/central/v1/tenants/{tenant}/faqs/{faq}` | Any subset of fields. A deleted FAQ is refused with `CONTENT_DELETED`; restore it first. |  |
| `POST /api/central/v1/tenants/{tenant}/faqs/{faq}/restore` | A FAQ that is not deleted is refused with `NOT_DELETED`. |  |
| `GET /api/central/v1/tenants/{tenant}/features` | Every feature in the registry with its default, the tenant's effective value and whether the tenant overrides the default. |  |
| `PUT /api/central/v1/tenants/{tenant}/features` | Send changed feature keys, a trimmed 3–500 character audit reason, and optional `notify_tenant_admins`. The response reports notification status and recipient count. Unknown keys and unmet dependencies return 422. Explicitly opt into `wallet_policy_settings` with `wallet` and `staff_settings` enabled. |  |
| `GET /api/central/v1/tenants/{tenant}/firebase-credentials` | View tenant firebase credential |  |
| `POST /api/central/v1/tenants/{tenant}/firebase-credentials` | Create tenant firebase credential |  |
| `PUT /api/central/v1/tenants/{tenant}/firebase-credentials/sharing` | Update sharing (tenant firebase credential) |  |
| `POST /api/central/v1/tenants/{tenant}/firebase-credentials/validate` | Validate key (tenant firebase credential) |  |
| `GET /api/central/v1/tenants/{tenant}/formula-health` | How department formulas resolved on this tenant's earns over the last `days` days (default 30, max 90): totals per `department_status`, and each department whose own formula did NOT run (`not_found`, `invalid_formula`, `inactive`) with how many earns, how many points, when it was last seen, and whether the setting covers it today (`configured_now`: `missing`, `active` or `inactive`). Those earns fell back to the default formula. |  |
| `GET /api/central/v1/tenants/{tenant}/locations` | List tenant location |  |
| `POST /api/central/v1/tenants/{tenant}/locations` | Create tenant location |  |
| `GET /api/central/v1/tenants/{tenant}/locations/{location}/dependencies` | Preview tenant-database references to a location before lifecycle changes; requires `tenant_location.view`. |  |
| `DELETE /api/central/v1/tenants/{tenant}/locations/{location}` | Archive the location while retaining its ID and historical references. An assigned or configured default location is refused. Staff assignment and archive serialize on the same Central location row. |  |
| `PUT /api/central/v1/tenants/{tenant}/locations/{location}` | Update tenant location |  |
| `GET /api/central/v1/tenants/{tenant}/logs/audit` | The tenant's own `customer_audit_logs` trail: phone changes, points adjustments, bill cancellations and support-ticket activity, each with the staff member who performed it, their IP, and the before/after values. Rows carry patient-identifying data — names, member codes, phone numbers, and the changed values themselves. Access is gated on `tenant.view`, the same permission that shows the tenant at all. Names on a row are the snapshot taken when it was written, not the customer's current name, so the trail reads as it did at the time. |  |
| `GET /api/central/v1/tenants/{tenant}/logs/changes` | Changes to the tenant's tiers and settings — what changed, on which record, from what to what, by whom, from where, and why. `subject` is the tier name for `source=tier` and `group.key` for `source=setting`. `from`/`to` are always strings; structured values are JSON-encoded. `actor_source` separates the two planes that write these tables: the tenant's own name for a change made by hospital staff, `BIM` for one made through the control-plane tier and setting endpoints. `reason` is mandatory on every control-plane write and null on the tenant's own, as it is on every entry recorded before either field existed. One limit worth knowing before treating this as an audit record: **the trail is erasable**. Tenant staff can clear a setting's history through their own API, and deleting a tier deletes its trail with it. This is a change log, not a tamper-evident audit log — deletions are recorded in the central audit log instead. A tier's creation is recorded as a single row with `field: created`. Timestamps and the date filters are both in the tenant's display timezone. |  |
| `GET /api/central/v1/tenants/{tenant}/logs/notifications` | Every email, SMS, push and in-app notification the tenant dispatched, with its delivery status and — for failures — the error. Answers "why did this hospital's customers not get notified?". The rendered message body is deliberately not returned. |  |
| `GET /api/central/v1/tenants/{tenant}/logs/notifications/{notification}/delivery` | Read tenant-local attempt states, including provider acceptance, confirmed receipt, and unknown outcomes. Recipient and provider identifiers are omitted. | `tenant.view` |
| `GET /api/central/v1/tenants/{tenant}/logs/qr-scans` | Every QR scan attempt at the tenant, successful or not, with the result and the staff member who scanned. Operational rather than audit — useful for diagnosing a till that keeps rejecting codes. |  |
| `GET /api/central/v1/tenants/{tenant}/lpms-integration` | View tenant lpms integration |  |
| `PUT /api/central/v1/tenants/{tenant}/lpms-integration/pos-slug` | The tenant's POS endpoints move to /api/v1/public/{pos_slug} immediately; the old path starts returning 404. Send `null` (or `lpms`) for the default. |  |
| `DELETE /api/central/v1/tenants/{tenant}/lpms-token` | The tenant's POS calls are rejected until a new token is issued. |  |
| `POST /api/central/v1/tenants/{tenant}/lpms-token/rotate` | Issues a new LPMS token and returns it once. Any previous token stops working immediately. |  |
| `GET /api/central/v1/tenants/{tenant}/metrics` | The same figures the tenant's own staff dashboard shows, read from inside its database. Returns `available: false` with a reason rather than an error when the tenant database cannot be read, so the rest of the tenant page still renders. |  |
| `GET /api/central/v1/tenants/{tenant}/notification-events` | Every customer and staff notification event with its channels (`effective_channels` applies the default when `channels` is null), configuration and templates keyed by locale. |  |
| `GET /api/central/v1/tenants/{tenant}/notification-events/{event}` | View tenant notification event |  |
| `PUT /api/central/v1/tenants/{tenant}/notification-events/{event}` | Send any of `is_active`, `channels` (customer: push, in_app, sms; staff: dashboard, push; null = default) and `configuration` fields. Takes effect on the next notification. `reason` is required. |  |
| `PUT /api/central/v1/tenants/{tenant}/notification-events/{event}/templates/{locale}` | Replace the title and body for one locale. Placeholders must be the event's own variables in `{{StudlyCase}}` (listed as `placeholders`); any other gives 422. Staff alerts have only an `en` template. `reason` is required. |  |
| `GET /api/central/v1/tenants/{tenant}/policies` | List tenant policy |  |
| `POST /api/central/v1/tenants/{tenant}/policies` | Create tenant policy |  |
| `DELETE /api/central/v1/tenants/{tenant}/policies/{document}` | Delete tenant policy |  |
| `GET /api/central/v1/tenants/{tenant}/policies/{document}` | View tenant policy |  |
| `PUT / POST /api/central/v1/tenants/{tenant}/policies/{document}` | Update tenant policy |  |
| `POST /api/central/v1/tenants/{tenant}/policies/{document}/restore` | Restore archived policy as inactive for review |  |
| `GET /api/central/v1/tenants/{tenant}/provisioning` | Poll this after creating a tenant. `state` is one of `pending`, `running`, `ready` or `failed`. Tenants created before provisioning was tracked report `ready`. | `tenant.view` |
| `GET /api/central/v1/tenants/{tenant}/provisioning/recovery-assessment` | Read-only tenant database, migration and setup-template inventory with a revision and nondestructive-resume eligibility. Populated databases without migration history and unknown applied migrations remain blocked. Unsupported saved template keys also block recovery. | `tenant.view` |
| `POST /api/central/v1/tenants/{tenant}/provisioning/retry` | Requires the latest `assessment_revision` and `Idempotency-Key`. Creates a durable recovery operation and resumes only recognized migrations and idempotent baseline/template steps. Existing database contents are preserved; uncertain steps are recorded for reconciliation. | `tenant.create` |
| `GET /api/central/v1/tenants/{tenant}/purge-assessment` | Read-only, revisioned report of archive retention, legal-hold and verified backup blockers. Requires `tenant.view`; no secrets or backup locations are returned. | `tenant.view` |
| `POST /api/central/v1/tenants/{tenant}/purge-plans` | Creates a durable ordered plan only for an eligible archived tenant and the submitted `assessment_revision`. Requires `tenant.purge` and a reason. | `tenant.purge` |
| `GET /api/central/v1/tenants/{tenant}/purge-plans/{plan}` | Reads an authorized tenant-scoped plan, ordered steps and independent decisions. | `tenant.view` |
| `POST /api/central/v1/tenants/{tenant}/purge-plans/{plan}/approval` | Records an independent approve/reject decision with reason. Requesters cannot approve their own plan; the configured quorum requires distinct operators. Approval does not execute purge. | `tenant.purge` |
| `DELETE /api/central/v1/tenants/{tenant}/purge` | Remains disabled. Returns 409 `PURGE_BACKUP_REQUIRED` while any policy/evidence blocker exists and `PURGE_EXECUTION_DISABLED` after planning gates pass. It never drops a database or deletes the tenant row. | `tenant.purge` |
| `GET /api/central/v1/tenants/{tenant}/relation-types` | Paginated. `trashed=only` lists deleted types, `trashed=with` both; omitted lists live ones. `related_count` is how many customers are linked with each relationship. |  |
| `POST /api/central/v1/tenants/{tenant}/relation-types` | A name already held by a live or deleted type is refused with `RELATION_TYPE_NAME_TAKEN`. |  |
| `DELETE /api/central/v1/tenants/{tenant}/relation-types/{relationType}` | Soft delete. Customers already linked with it keep it; it can no longer be picked for a new link. |  |
| `GET /api/central/v1/tenants/{tenant}/relation-types/{relationType}` | Finds deleted types too; `deleted_at` says which. |  |
| `PUT /api/central/v1/tenants/{tenant}/relation-types/{relationType}` | Customers already linked with it show the new name. Refused with `CONTENT_DELETED` for a deleted type, `RELATION_TYPE_NAME_TAKEN` for a taken name. |  |
| `POST /api/central/v1/tenants/{tenant}/relation-types/{relationType}/restore` | A type that is not deleted is refused with `NOT_DELETED`. |  |
| `GET /api/central/v1/tenants/{tenant}/report-reasons` | Every report reason in the tenant's database, active or not, ordered by `sort_order`. Not paginated: a hospital has a handful of reasons. Unlike the tenant's own staff endpoint, inactive reasons are included — an operator has to be able to see and re-activate one. |  |
| `POST /api/central/v1/tenants/{tenant}/report-reasons` | Create a report reason in the tenant's database. `reason` is required and is recorded on the control-plane audit entry this write produces. `key` is the stable machine value the mobile app submits and is snapshotted onto each report, so changing it later does not rewrite reports already filed under the old one. It must be lowercase letters, numbers and underscores, and unique within this tenant — including against reasons that have been deleted, which keep their key. |  |
| `DELETE /api/central/v1/tenants/{tenant}/report-reasons/{reportReason}` | Soft-delete a report reason. Reports already filed against it are unaffected — they store the key as a plain string, not a reference — so this only removes it from the picker. The row keeps its `key`, which stays unique, so the same key cannot be reused for a new reason afterwards. To bring one back into circulation, deactivate it instead of deleting it. Send `reason` in the request body. |  |
| `PUT /api/central/v1/tenants/{tenant}/report-reasons/{reportReason}` | Update any subset of the reason's fields. Anything omitted is left alone. `reason` is required. Setting `is_active` to false hides the reason from the tenant's staff and mobile apps without removing it, which is usually what you want — reports already filed against it keep displaying correctly either way, since they store the key rather than a reference. |  |
| `POST /api/central/v1/tenants/{tenant}/restore` | Restore (tenant) |  |
| `GET /api/central/v1/tenants/{tenant}/rewards` | Paginated. `trashed=only` lists deleted rewards, `trashed=with` both; omitted lists live ones. `q` matches name, reward id or description; `status` is pending, published, unpublished or expired. |  |
| `POST /api/central/v1/tenants/{tenant}/rewards` | Status follows the validity window: pending before `valid_from`, otherwise published. `reward_id` is generated. |  |
| `GET /api/central/v1/tenants/{tenant}/rewards/options` | The tenant's reward categories and tiers, for the category and tier pickers. |  |
| `DELETE /api/central/v1/tenants/{tenant}/rewards/{reward}` | Soft archive, including after expiry; retains reward identity, tier pivots and redemption history. |  |
| `GET /api/central/v1/tenants/{tenant}/rewards/{reward}` | Finds deleted rewards too; `deleted_at` says which. |  |
| `PUT / POST /api/central/v1/tenants/{tenant}/rewards/{reward}` | Any subset of fields. Refused with `REWARD_EXPIRED` for an expired reward and `CONTENT_DELETED` for a deleted one. An unpublished reward stays unpublished. |  |
| `POST /api/central/v1/tenants/{tenant}/rewards/{reward}/publish` | Only inside its validity window (`REWARD_OUTSIDE_WINDOW`), never once expired (`REWARD_EXPIRED`). |  |
| `POST /api/central/v1/tenants/{tenant}/rewards/{reward}/restore` | Restores an archived reward using its current validity window. Expired rewards are refused with `REWARD_EXPIRED`; rewards that are already in the catalogue are refused with `NOT_DELETED`. |  |
| `POST /api/central/v1/tenants/{tenant}/rewards/{reward}/unpublish` | Hides it from customers until published again. Same window rules as publish. |  |
| `GET /api/central/v1/tenants/{tenant}/roles` | Every staff role in the tenant's database with its permissions, both as raw permission names and as a per-resource level (`none`, `view`, `edit`, `full`), plus how many staff hold it. `catalog` describes the resources and the levels each one allows, exactly as the hospital's own role editor reads it from `GET /permission-resources`. `is_locked` marks `admin`, which always holds every permission. `is_protected` marks the built-in roles, which cannot be deleted. `trashed=only` lists the deleted roles instead, with `deleted_at`. Not paginated. |  |
| `POST /api/central/v1/tenants/{tenant}/roles` | Create a role in the tenant database. `resources` maps a resource key to a level; omitted resources get `none`. A level above what a resource allows is capped (there is no `customer.delete`). `reason` is required. An existing name (case-insensitive, within this tenant and web guard) reuses its ID and spelling, restores it if deleted, and replaces its permissions; omitted resources get `none`. The admin role remains locked. |  |
| `GET /api/central/v1/tenants/{tenant}/roles/financial-conflicts` | Paginated inventory of simultaneous effective request and approval grants for staff wallet correction or refund. Identifies direct and inherited grant sources without changing assignments. | `tenant_role.view` |
| `GET /api/central/v1/tenants/{tenant}/roles/{role}/holders/{staff}/assignment` | Review one archived holder of a deleted role. Requires tenant role view and staff update. Optional `destination_role_id` previews replacement. The response includes retained grants, financial conflicts and a revision. A primary assignment requires a destination. |  |
| `PUT /api/central/v1/tenants/{tenant}/roles/{role}/holders/{staff}/assignment` | Submit `destination_role_id` (nullable), `holder_revision`, `reason` and optional `notify_tenant_admins`. A stale revision or conflicting financial grants returns 409. The account remains archived. |  |
| `GET /api/central/v1/tenants/{tenant}/roles/{role}/dependencies` | Lists staff holding a tenant role through `users.role` or its permission pivot. Reassign listed holders explicitly before restoring a deleted role; restore does not reactivate retained grants. |  |
| `DELETE /api/central/v1/tenants/{tenant}/roles/{role}` | Soft-delete a custom role: it keeps its permissions and can be restored, but its alert routes are removed; creating that name again reuses and restores the same role. Built-in roles return 422 `ROLE_PROTECTED`; a role any staff member still holds returns 422 `ROLE_IN_USE`. Send `reason` (and optionally `notify_tenant_admins`) in the body. |  |
| `PUT /api/central/v1/tenants/{tenant}/roles/{role}` | Set the level of one or more resources. Resources not sent keep their current level. The role cannot be renamed. `admin` is locked and returns 422 `ROLE_LOCKED`. Unlike before, the deploy seeder no longer resets these edits. The hospital's change log gets one row per resource whose level changed. |  |
| `POST /api/central/v1/tenants/{tenant}/roles/{role}/restore` | Brings the role back with the permissions it had only after its staff holders have been explicitly reassigned. Its alert routes are not restored. Retained holders return 409 `ROLE_HAS_HIDDEN_HOLDERS`; preview them with the dependencies endpoint. A role that is not deleted returns 422 `NOT_DELETED`. |  |
| `GET /api/central/v1/tenants/{tenant}/department-services/{serviceId}/historical-codes` | List historical department codes manually linked to this service. | `tenant_setting.view` |
| `POST /api/central/v1/tenants/{tenant}/department-services/{serviceId}/historical-codes` | Link `department_code` from this tenant’s bill history to a configured service ID. Requires a reason and offers optional hospital notification. Repeat links are idempotent. Original bill and service rows are preserved. | `tenant_setting.update` |
| `GET /api/central/v1/tenants/{tenant}/settings` | Stored settings by group and key. The wallet group lists only stored canonical fields. Each entry carries both the `value`, already cast to its declared type, and the `type` itself — which the tenant's own endpoint does not return and which you need in order to update the setting correctly. |  |
| `POST /api/central/v1/tenants/{tenant}/settings` | Add a missing setting. Initialize wallet rates only through the scoped migration. Fails with 422 if the `group`/`key` pair already exists — update it instead. `type` declares how every reader casts the stored value, and `value` is checked against it: `settings.value` is a plain TEXT column, so an "integer" holding `"abc"` would read back as 0 forever with no error anywhere. Creating a setting the application does not read changes nothing on its own — settings are looked up by literal group and key from code. |  |
| `DELETE /api/central/v1/tenants/{tenant}/settings/{group}/{key}` | Permanently remove a setting row. Wallet settings cannot be deleted. Send `reason` in the request body. Deleting a setting the application still reads does not error — the reader falls back to whatever default it passes to `Setting::get()`, silently. Check that a default exists before removing anything. The row takes its own change log with it, so the durable record of the deletion is the `tenant.setting.deleted` entry in the central audit log. |  |
| `PUT /api/central/v1/tenants/{tenant}/settings/{group}/{key}` | Change a setting value. [Wallet policy](aryu-frontend.md#points-and-wallet-policy) accepts only the canonical integer fields and requires migrated rates. Other groups may re-declare `type`. Omitting `type` keeps the stored one. `group` and `key` are not accepted in the body: they identify the row and come from the URL. Renaming is not an update — code reads settings by literal group and key, so a rename would silently detach the value from every reader. Delete and re-create instead. The change is recorded in the setting's own trail with `reason` attached, readable by the hospital's own staff. Re-sending the identical value records nothing. Keep the existing `service_id` when renaming a department. Send null to explicitly replace a removed service with a different one. |  |
| `DELETE /api/central/v1/tenants/{tenant}/sms` | The tenant falls back to the global account. |  |
| `GET /api/central/v1/tenants/{tenant}/sms` | `effective_scope` says which account the tenant sends with right now: `tenant`, `global` or `none`. |  |
| `PUT /api/central/v1/tenants/{tenant}/sms` | Creates or updates the tenant's own SMS account. A disabled override falls back to the global account. |  |
| `PUT /api/central/v1/tenants/{tenant}/sms/otp-template` | Save a tenant's mobile OTP SMS template with `{code}` and optional `{brand}`. Send `null` to restore the default. Requires a reason and accepts `notify_tenant_admins`. | `sms_gateway.update` |
| `PUT /api/central/v1/tenants/{tenant}/sms/otp-mode` | Select `sms` or `test` outside production. Requires a reason and accepts `notify_tenant_admins`. Repeating the stored mode sends no notification. | Returns OTP settings and the hospital notification outcome. |
| `PUT /api/central/v1/tenants/{tenant}/sms/webhook` | Update tenant webhook (sms gateway) |  |
| `GET /api/central/v1/tenants/{tenant}/staff` | Reads the tenant's own `users` table. Not paginated: a hospital's staff list is small. |  |
| `POST /api/central/v1/tenants/{tenant}/staff` | Creates a staff user with the `admin` role inside the tenant database — the account a hospital uses to sign in for the first time. Idempotent on email: an existing account is returned untouched and its password is never overwritten. |  |
| `POST /api/central/v1/tenants/{tenant}/staff/{staff}/impersonate` | Issue a one-use, 60-second exchange credential for an exact registered synthetic origin. Requires `audience` and `reason`. Disabled outside testing. | `tenant.impersonate` |
| `DELETE /api/central/v1/tenants/{tenant}/impersonation/{session}` | Revoke this operator's tenant-scoped pending exchange or active isolated session. Requires `reason`. | `tenant.impersonate` |
| `PUT /api/central/v1/tenants/{tenant}/staff/{staff}/password` | Set a new password (12+ characters, letters and digits) and sign the staff member out everywhere. The password is never logged. `reason` is required. |  |
| `PUT /api/central/v1/tenants/{tenant}/staff/{staff}/role` | Give a staff member exactly one role, updating both `users.role` and their Spatie role. Moving the last active admin to another role returns 422 `LAST_ADMIN`. `reason` is required. |  |
| `PUT /api/central/v1/tenants/{tenant}/staff/{staff}/status` | Set `is_active`. Deactivating signs the staff member out everywhere (their tokens are revoked) and stops them signing in. Deactivating the last active admin returns 422 `LAST_ADMIN`. `reason` is required. |  |
| `POST /api/central/v1/tenants/{tenant}/suspend` | Every tenant API request then returns 403 `TENANT_SUSPENDED`. Data is untouched and the tenant can be reactivated. The reason is stored and is the only explanation staff receive. |  |
| `GET /api/central/v1/tenants/{tenant}/terms` | List tenant term |  |
| `POST /api/central/v1/tenants/{tenant}/terms` | Create tenant term |  |
| `DELETE /api/central/v1/tenants/{tenant}/terms/{document}` | Delete tenant term |  |
| `GET /api/central/v1/tenants/{tenant}/terms/{document}` | View tenant term |  |
| `GET /api/central/v1/tenants/{tenant}/terms/{document}/versions` | Read tenant-scoped immutable content snapshots, revision labels and PDF checksums. Internal storage paths are omitted and missing legacy files are marked unavailable. | `tenant_policy.view` |
| `PUT / POST /api/central/v1/tenants/{tenant}/terms/{document}` | Update tenant term |  |
| `POST /api/central/v1/tenants/{tenant}/terms/{document}/restore` | Restore archived terms as inactive for review |  |
| `GET /api/central/v1/tenants/{tenant}/tiers` | Every tier in the tenant's database, active or not, ordered by `sort_order`. Not paginated: a hospital has a handful of tiers. Unlike the tenant's own staff endpoint, inactive tiers are included — an operator has to be able to see and re-activate one. |  |
| `POST /api/central/v1/tenants/{tenant}/tiers` | Create a tier in the tenant's database. `reason` is required and is stored on the creation entry in the tier's own change log, where the hospital's staff can read it. Creating a tier does not re-tier anybody. Customers move when they next earn points, so a new tier stays empty until then. `slug` must be lowercase-hyphenated and unique within this tenant. `points_multiplier` is capped at 9.99999, with up to five decimal places, by the underlying column. |  |
| `GET /api/central/v1/tenants/{tenant}/tiers/downgrade-policy` | Read active tier policy. [Contract](../tier-downgrade/api-contract.md) | `tenant_tier.view` |
| `GET /api/central/v1/tenants/{tenant}/tiers/downgrade-policy/validate` | Validate proposed tier policy. [Contract](../tier-downgrade/api-contract.md) | `tenant_tier.update` |
| `GET /api/central/v1/tenants/{tenant}/tiers/downgrade-policy/preview` | Preview membership impact without writes. [Contract](../tier-downgrade/api-contract.md) | `tenant_tier.update` |
| `GET /api/central/v1/tenants/{tenant}/tiers/downgrade-policy/operations` | Read outstanding and latest terminal activation. | `tenant_tier.view` |
| `POST /api/central/v1/tenants/{tenant}/tiers/downgrade-policy/operations` | Prepare a bound activation. | `tenant_tier.update` |
| `GET /api/central/v1/tenants/{tenant}/tiers/downgrade-policy/operations/{operation}` | Inspect one activation. | `tenant_tier.view` |
| `POST /api/central/v1/tenants/{tenant}/tiers/downgrade-policy/operations/{operation}/reconcile` | Fence an uncommitted activation with audit evidence. | `tenant_tier.update` and super admin |
| `PUT /api/central/v1/tenants/{tenant}/tiers/downgrade-policy` | Activate reviewed policy with required operation_id. [Contract](../tier-downgrade/api-contract.md) | `tenant_tier.update` |
| `GET /api/central/v1/tenants/{tenant}/tiers/downgrade-policy/versions` | List policy versions. [Contract](../tier-downgrade/api-contract.md) | `tenant_tier.view` |
| `GET /api/central/v1/tenants/{tenant}/tiers/downgrade-policy/impact` | Read customer cycle counts. [Contract](../tier-downgrade/api-contract.md) | `tenant_tier.view` |
| `GET /api/central/v1/tenants/{tenant}/tiers/downgrade-policy/runs` | List membership review runs. [Contract](../tier-downgrade/api-contract.md) | `tenant_tier.view` |
| `GET /api/central/v1/tenants/{tenant}/tiers/downgrade-policy/runs/{run}` | Read review results and recovery eligibility. [Contract](../tier-downgrade/api-contract.md) | `tenant_tier.view` |
| `GET /api/central/v1/tenants/{tenant}/tiers/upgrade-policy` | Read the tenant’s upgrade mode and per-tier lifetime distinct service minimums. | `tenant_tier.view` |
| `PUT /api/central/v1/tenants/{tenant}/tiers/upgrade-policy` | Save `points_only` or `points_and_services` and update the supplied tier minimums. Requires a reason and accepts optional hospital notification. | `tenant_tier.update` |
| `GET /api/central/v1/tenants/{tenant}/tiers/retier` | Which customers would change tier if the current point ranges and upgrade rule were applied to everyone now, grouped by from → to tier with a direction (`up` or `down`), plus totals and the ranges used. Nothing is written. Pass `fingerprint` to the apply endpoint to apply exactly these moves. Only registered primaries are considered; linked family members and unlinked records are left alone, as earning leaves them. A balance below every active tier keeps its tier. |  |
| `POST /api/central/v1/tenants/{tenant}/tiers/retier` | Creates a durable, actor-scoped run from the reviewed fingerprint. Requires `reason` and `idempotency_key`; same-key/same-payload replays the same run, changed payload conflicts. The run snapshot and per-customer plan are persisted before dispatch, with tenant-local receipts committed alongside each tier/history effect. Returns 202 with stable run and operation UUIDs and progress counts. Re-tier execution and recovery require `LPMS_RETIER_EXECUTION_ENABLED=true`; absent configuration denies execution with 409 `RETIER_EXECUTION_DISABLED`. | `tenant_tier.update` |
| `GET /api/central/v1/tenants/{tenant}/tiers/retier/{run}` | Durable tenant-scoped run status with dispatch state, planned, attempted, updated, skipped and failed counts plus a sanitized failure summary. Unknown and other-tenant UUIDs both return 404. Status does not expire. | `tenant_tier.view` |
| `GET /api/central/v1/tenants/{tenant}/policies/{document}/versions` | Read tenant-scoped immutable legal content snapshots and PDF checksums. Internal storage paths are omitted; missing legacy files are marked unavailable. | `tenant_policy.view` |
| `DELETE /api/central/v1/tenants/{tenant}/tiers/{tier}` | Rechecks dependencies under a tenant-row lock. Refuses while customers remain assigned, an active re-tier plan references it or it is configured as the default. Archives the tier (`is_active=false`) when archived customers, tier history, reward/announcement audiences, upgrade policy or completed re-tier plans reference it; physically deletes only an unreferenced tier. Send `reason`. Audits use `tenant.tier.archived` or `tenant.tier.deleted`. | `tenant_tier.delete` |
| `GET /api/central/v1/tenants/{tenant}/tiers/{tier}/expiry` | Read the tier’s points and wallet durations. A null value uses the existing default. | `tenant_expiry.view` |
| `PUT /api/central/v1/tenants/{tenant}/tiers/{tier}/expiry` | Set one or both of `points_expiry_days` and `wallet_expiry_days`. Each value must be an integer from 1 to 3,650. Requires `reason` and accepts `notify_tenant_admins`. Applies to new credits. | `tenant_expiry.update` |
| `GET /api/central/v1/tenants/{tenant}/tiers/{tier}` | A single tier, plus `customer_count` — how many customers currently sit in it. That count is what blocks deletion, so it is worth reading before attempting one. |  |
| `GET /api/central/v1/tenants/{tenant}/tiers/{tier}/dependencies` | Read counts for current customers, tier-history edges, reward targeting, announcement targeting and tier-ID keys in `tier_upgrade_policies.minimums`, plus the server's current action (`reassign_customers`, `archive` or `delete`). The subsequent delete rechecks relational references under lock. | `tenant_tier.view` |
| `PUT / POST /api/central/v1/tenants/{tenant}/tiers/{tier}` | Update any subset of the tier's fields. Anything omitted is left alone, and only fields whose value genuinely changes produce a change-log entry — re-sending an identical value records nothing. `reason` is required and is stored on every entry the write produces. Two effects worth knowing. Changing `min_points` does NOT re-tier existing customers; they move when they next earn points. Changing `points_multiplier` applies to points earned from here on — transactions already awarded keep the multiplier they were calculated with. Send `image` as a file to replace the tier image, or as an explicit null to remove it. Accepts PUT with a JSON body, or POST with multipart/form-data when uploading an image. |  |
| `GET /api/central/v1/tenants/{tenant}/transaction-labels` | Every transaction type with its default label, the tenant's effective label and whether the tenant overrides it. |  |
| `PUT /api/central/v1/tenants/{tenant}/transaction-labels` | Send only the types to change, as `{labels: {type: string&#124;null}, reason}`. Null or blank resets a type to its default. Unknown types are rejected with 422. |  |
| `GET /api/central/v1/tenants/{tenant}/policies/active-conflicts` | Read IDs of existing duplicate active documents without changing them. | `tenant_policy.view` |
| `POST /api/central/v1/tenants/{tenant}/policies/{document}/versions/{version}/publish` | Review and republish an immutable version with an auditable reason. Creates a fresh revision and supersedes the prior active document. | `tenant_policy.update` |
| `GET /api/central/v1/tenants/{tenant}/policies/{document}/versions/{version}/file` | Download the verified historical policy PDF with `tenant_policy.view`. Missing files return 404 and checksum failures return 409. | |
| `GET /api/central/v1/tenants/{tenant}/policies/{document}/versions/{version}/image` | Download the verified historical policy image with `tenant_policy.view`. Missing evidence returns 404 and integrity failures return 409. | |
| `GET /api/central/v1/tenants/{tenant}/terms/active-conflicts` | Read IDs of existing duplicate active documents without changing them. | `tenant_policy.view` |
| `POST /api/central/v1/tenants/{tenant}/terms/{document}/versions/{version}/publish` | Review and republish an immutable version with an auditable reason. Creates a fresh revision and supersedes the prior active document. | `tenant_policy.update` |
| `GET /api/central/v1/tenants/{tenant}/terms/{document}/versions/{version}/file` | Download the verified historical terms PDF with `tenant_policy.view`. Missing files return 404 and checksum failures return 409. | |
| `GET /api/central/v1/tenants/{tenant}/terms/{document}/versions/{version}/image` | Download the verified historical terms image with `tenant_policy.view`. Missing evidence returns 404 and integrity failures return 409. | |

## LPMS

| Method and path | What it does | Route guards |
| --- | --- | --- |
| `POST /api/v1/public/{posSlug}/bill/cancel` | Reverse the points effect of a same-day bill by reference. An explicit location must belong to the tenant and may be archived for historical attribution. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/public/{posSlug}/wallet/settle` | Unavailable · Confirm a pending cashier payment | wallet_settlement, LPMS token and trusted bill source |
| `POST /api/v1/public/{posSlug}/wallet/refund-confirmation` | Unavailable · Confirm a counter refund by operation or review UUID | wallet_settlement, LPMS token and trusted refund source |
| `GET /api/v1/public/{posSlug}/customers/lookup` | Identify a customer from a POS scan QR with lifetime `distinct_services_used` and `services_used` (service_id, department) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/public/{posSlug}/health` | Check the tenant POS token and slug independently of tenant status | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/public/{posSlug}/point-payments/claim` | Claim a legacy point payment. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/public/{posSlug}/points/process` | Report a POS purchase to earn or redeem points. New postings require an active tenant-owned location when supplied. A previously committed reference still returns the original posting after location archival. A conflicting historical settlement returns 409 WALLET_REFERENCE_CONFLICT. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/public/{posSlug}/reward-discounts/apply` | Apply a reward discount using its redemption QR code | PreventAccessFromCentralDomains, InitializeTenancyByDomain |

## Staff

| Method and path | What it does | Route guards |
| --- | --- | --- |
| `GET /api/v1/staff/announcement-categories` | List announcement category | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/announcements` | List staff announcement | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/announcements` | Create staff announcement | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/announcements/chart` | Chart (staff announcement) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/announcements/{announcement}` | Delete staff announcement | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/announcements/{announcement}` | View staff announcement | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT / POST /api/v1/staff/announcements/{announcement}` | Update staff announcement | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/chat-management` | List staff chat management | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PATCH /api/v1/staff/chat-management/{customerUuid}` | Update staff chat management | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/customer-relation-types` | List customer relation type | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/customer-supports` | List customer support | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/customer-supports` | Create customer support | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/customer-supports/{customer_support}` | Delete customer support | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/customer-supports/{customer_support}` | View customer support | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT / PATCH /api/v1/staff/customer-supports/{customer_support}` | Update customer support | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/customers` | List customers with lifetime `distinct_services_used` and `services_used` (service_id, department) per row | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/customers` | Create staff customer | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/customers/suspended` | Suspended index (staff customer) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/customers/suspicious` | Suspicious index (staff customer) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/customers/{customer}` | View staff customer with lifetime `distinct_services_used` and `services_used` (service_id, department) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT / PATCH /api/v1/staff/customers/{customer}` | Update staff customer | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/customers/{customer}/audit-logs` | List customer audit log | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/customers/{customer}/change-phone` | Change phone (staff customer) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/customers/{customer}/family` | List family member | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/customers/{customer}/family` | Create family member | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/customers/{customer}/family/{family}` | Delete family member | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT / PATCH /api/v1/staff/customers/{customer}/family/{family}` | Update family member | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/customers/{customer}/points` | Balance (points) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/customers/{customer}/points/add` | Add (points) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/customers/{customer}/points/adjust` | Adjust (points) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/customers/{customer}/points/award` | Award (points) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/customers/{customer}/points/deduct` | Deduct (points) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/customers/{customer}/points/expiring` | Expiring (points) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/customers/{customer}/points/history` | History (points) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/customers/{customer}/qr-code` | Qr code (staff customer) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/customers/{customer}/suspend` | Suspend (staff customer) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/customers/{customer}/timeline` | List customer timeline | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/customers/{customer}/unsuspend` | Unsuspend (staff customer) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/customers/{customer}/wallet` | Read current `point_spend_mmk` and `point_earn_unit_mmk` with wallet and points balances. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/customers/{customer}/wallet/pay-bill` | Pay bill using wallet, points and remaining cash. Requires customer.update. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/customers/{customer}/wallet/refund` | Ordinary wallet refund by amount. Requires customer.update. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/customers/{customer}/wallet/topup` | Top up with zero earned points. Requires customer.update. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/customers/{customer}/wallet/transactions` | Transactions (wallet) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/dashboard` | List dashboard | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/overviews` | List and search overviews | PreventAccessFromCentralDomains, InitializeTenancyByDomain, marketing_content.view |
| `GET /api/v1/staff/overviews/{overview}` | View an overview by UUID | PreventAccessFromCentralDomains, InitializeTenancyByDomain, marketing_content.view |
| `PUT /api/v1/staff/overviews/{overview}` | Replace contacts on an existing overview | PreventAccessFromCentralDomains, InitializeTenancyByDomain, marketing_content.update |
| `GET /api/v1/staff/emergency-hotlines` | List staff emergency hotline | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/emergency-hotlines` | Create staff emergency hotline | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/emergency-hotlines/{emergency_hotline}` | Delete staff emergency hotline | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/emergency-hotlines/{emergency_hotline}` | View staff emergency hotline | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT / PATCH /api/v1/staff/emergency-hotlines/{emergency_hotline}` | Update staff emergency hotline | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/faqs` | List staff faq | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/faqs` | Create staff faq | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/faqs/export` | Export (staff faq) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/faqs/import` | Import (staff faq) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/faqs/import-template` | Import template (staff faq) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/faqs/{faq}` | Delete staff faq | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/faqs/{faq}` | View staff faq | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/faqs/{faq}` | Update staff faq | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/features` | Tenant feature map. Inactive opt-in extensions are omitted. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/live-chat` | List staff live chat | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/live-chat/unread-count` | Unread count (staff live chat) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/live-chat/{customerUuid}` | Messages (staff live chat) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/live-chat/{customerUuid}` | Create staff live chat | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/login` | Login (staff auth) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/impersonation/exchange` | Exchange the one-use bearer credential over the registered tenant origin for a five-minute isolated session. | Registered synthetic tenant origin and exchange bearer |
| `GET /api/v1/staff/impersonation` | Recheck actor and target eligibility and return their UUIDs plus session expiry. | Isolated session bearer |
| `DELETE /api/v1/staff/impersonation` | Terminate the isolated session. | Registered synthetic tenant origin and isolated session bearer |
| `POST /api/v1/staff/logout` | Logout (staff auth) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/logs` | Unified, read-only audit trail of every recorded change to tiers and settings — what changed, on which record, from what to what, by whom, and when. Rows come from two separate trails merged into one shape: `subject` is the tier name for `source=tier` and `group.key` for `source=setting`, and `field` is the changed column (always `value` for settings, which only ever store one). `from`/`to` are always strings; structured values are JSON-encoded. Newest first by default. `actor_source` says where the change came from — this hospital's own name for a change made here, or `BIM` for one made by the BIM control plane — and `reason` carries the justification the control plane requires on every write. Changes made here have no reason and leave it null, as do all entries recorded before either field existed. One limit worth knowing before relying on this as an audit record: **the trail is erasable**. `DELETE /settings/{group}/{key}/logs` clears a setting's history, and deleting a tier deletes its trail with it. This is a change log, not a tamper-evident audit log. Entries are recorded only when a value genuinely changes, so re-saving an identical value adds nothing. A tier's creation is recorded as a single row with `field: created`. `from_date`/`to_date` are interpreted in the tenant's display timezone, matching the timestamps returned here. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/logs/export` | Export the filtered change log as CSV or XLSX. Accepts the same filters as the index endpoint plus `export=csv&#124;xlsx` (defaults to csv). | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/me` | Get current staff | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/me` | Update the authenticated staff member's own account (name, email, phone, password). Available to every staff role. `role` and other administrative fields cannot be changed here. Send `password` + `password_confirmation` to change the password; omit or leave blank to keep the current one. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/mobile-login-screens` | List staff mobile login screen | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/mobile-login-screens` | Create staff mobile login screen | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/mobile-login-screens/{mobile_login_screen}` | Delete staff mobile login screen | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/mobile-login-screens/{mobile_login_screen}` | View staff mobile login screen | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT / PATCH /api/v1/staff/mobile-login-screens/{mobile_login_screen}` | Update staff mobile login screen | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/notifications` | List staff notification | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/notifications/{uuid}/read` | Mark read (staff notification) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/permission-resources` | Seven general resources and optional [financial permissions](../wallet-corrections.md#staff-financial-permission-discovery) | PreventAccessFromCentralDomains, InitializeTenancyByDomain, auth:sanctum, tenant.status, locale, role:admin |
| `GET /api/v1/staff/point-types` | List point type | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/point-types` | Create point type | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/point-types/{pointType}` | Delete point type | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/point-types/{pointType}` | Update point type | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/policy` | List staff policy | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/policy` | Create staff policy | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/policy/export` | Export (staff policy) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/policy/import` | Import (staff policy) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/policy/import-template` | Import template (staff policy) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/policy/{policyAndTerm}` | Delete staff policy | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/policy/{policyAndTerm}` | View staff policy | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/policy/{policyAndTerm}` | Update staff policy | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/promotional-content-types` | Active types assigned to the current tenant | marketing_content.view, create or update |
| `GET /api/v1/staff/promotional-contents` | List staff promotional content | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/promotional-contents` | Create staff promotional content | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/promotional-contents/{promotional_content}` | Delete staff promotional content | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/promotional-contents/{promotional_content}` | View staff promotional content | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/promotional-contents/{promotional_content}` | Update staff promotional content | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/receive-report` | Paginated list of customer-submitted reports with keyword, customer, status, priority, read state, and date filters. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/receive-report/reasons` | List all report reasons (including inactive), ordered for management. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/receive-report/unread-count` | Return the number of unread customer reports. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/receive-report/{uuid}` | Retrieve a single report by UUID. Marks the report as read on first view. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/receive-report/{uuid}/attachments/{attachment}/download` | Stream a report attachment file as a download. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/recycle-bin/announcements` | Recycle index (staff announcement) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/recycle-bin/announcements/force-all` | Recycle force delete all (staff announcement) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/recycle-bin/announcements/restore-all` | Recycle restore all (staff announcement) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/recycle-bin/announcements/{announcement}/force` | Recycle force delete (staff announcement) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/recycle-bin/announcements/{announcement}/restore` | Recycle restore (staff announcement) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/recycle-bin/customer-relation-types` | Recycle index (customer relation type) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/recycle-bin/customer-relation-types/force-all` | Recycle force delete all (customer relation type) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/recycle-bin/customer-relation-types/restore-all` | Recycle restore all (customer relation type) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/recycle-bin/customer-relation-types/{customerRelationType}/force` | Recycle force delete (customer relation type) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/recycle-bin/customer-relation-types/{customerRelationType}/restore` | Recycle restore (customer relation type) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/recycle-bin/customers` | Recycle index (staff customer) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/recycle-bin/customers/{customer}/restore` | Recycle restore (staff customer) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/recycle-bin/faqs` | Recycle index (staff faq) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/recycle-bin/faqs/force-all` | Recycle force delete all (staff faq) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/recycle-bin/faqs/restore-all` | Recycle restore all (staff faq) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/recycle-bin/faqs/{faq}/force` | Recycle force delete (staff faq) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/recycle-bin/faqs/{faq}/restore` | Recycle restore (staff faq) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/recycle-bin/policy` | Recycle index (staff policy) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/recycle-bin/policy/force-all` | Recycle force delete all (staff policy) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/recycle-bin/policy/restore-all` | Recycle restore all (staff policy) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/recycle-bin/policy/{policyAndTerm}/force` | Recycle force delete (staff policy) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/recycle-bin/policy/{policyAndTerm}/restore` | Recycle restore (staff policy) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/recycle-bin/terms-and-conditions` | Recycle index (staff terms and conditions) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/recycle-bin/terms-and-conditions/force-all` | Recycle force delete all (staff terms and conditions) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/recycle-bin/terms-and-conditions/restore-all` | Recycle restore all (staff terms and conditions) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/recycle-bin/terms-and-conditions/{policyAndTerm}/force` | Recycle force delete (staff terms and conditions) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/recycle-bin/terms-and-conditions/{policyAndTerm}/restore` | Recycle restore (staff terms and conditions) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/recycle-bin/users` | Recycle index (user) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/recycle-bin/users/restore-all` | Recycle restore all (user) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/recycle-bin/users/{user}/restore` | Recycle restore (user) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/redemptions` | List redemption | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/redemptions/{redemption}` | View redemption | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/report-management` | Paginated report queue ordered by priority for triage, with keyword, status, priority, and read-state filters. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PATCH /api/v1/staff/report-management/{uuid}` | Update a report's support ticket status and/or priority by UUID. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/report-reasons` | Create staff report reason | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/report-reasons/{reportReason}` | Delete staff report reason | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/report-reasons/{reportReason}` | Update staff report reason | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/reports/all-transactions` | Paginated report of all point transactions with date range, customer, type, status, and period filters. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/reports/all-transactions/export` | Export filtered rows as CSV or XLSX. Accepts the same filters as the index endpoint plus `export=csv&#124;xlsx` (defaults to csv). | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/reports/bill-cancel` | Paginated report of POS bill cancellations. One row per reversal leg — a bill cancelled with both an earn and a redeem leg produces two rows. Points earned/deducted describe the reversed original transaction; refund points is the magnitude given back. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/reports/bill-cancel/export` | Export filtered rows as CSV or XLSX. Accepts the same filters as the index endpoint plus `export=csv&#124;xlsx` (defaults to csv). | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/reports/customer-master` | Paginated master list of customers with points totals, tier, relationship, status, and date range filters. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/reports/customer-master/export` | Export filtered rows as CSV or XLSX. Accepts the same filters as the index endpoint plus `export=csv&#124;xlsx` (defaults to csv). | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/reports/expired-transactions` | Paginated report of expired point transactions with date range, customer, and status filters. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/reports/expired-transactions/export` | Export filtered rows as CSV or XLSX. Accepts the same filters as the index endpoint plus `export=csv&#124;xlsx` (defaults to csv). | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/reports/manual-adjustment` | Paginated report of manual point adjustments with date range, customer, adjustment type, and status filters. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/reports/manual-adjustment/export` | Export filtered rows as CSV or XLSX. Accepts the same filters as the index endpoint plus `export=csv&#124;xlsx` (defaults to csv). | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/reports/point-earning` | Paginated report of point-earning transactions with date range, customer, and status filters. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/reports/point-earning/export` | Export filtered rows as CSV or XLSX. Accepts the same filters as the index endpoint plus `export=csv&#124;xlsx` (defaults to csv). | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/reports/point-redemption` | Paginated report of point redemptions with date range, customer, redeem type/name, and status filters. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/reports/point-redemption/export` | Export filtered rows as CSV or XLSX. Accepts the same filters as the index endpoint plus `export=csv&#124;xlsx` (defaults to csv). | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/reports/points-expiry` | Paginated report of customers with points nearing expiry, filtered by date range, customer, and tier type. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/reports/points-expiry/export` | Export filtered rows as CSV or XLSX. Accepts the same filters as the index endpoint plus `export=csv&#124;xlsx` (defaults to csv). | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/reports/system-audit-log` | Paginated customer audit log report with date range, action, customer, performer, and free-text search filters. Use `action` to filter by audit event type (e.g. `phone_change`). Use `q` to search action codes, action labels, performer name, PLGH code, customer name, phone, and values inside `old_values` / `new_values`. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/reports/system-audit-log/export` | Export filtered system audit log rows as CSV or XLSX. Accepts the same query filters as the index endpoint plus `export=csv&#124;xlsx` (defaults to csv). | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/reports/tier-upgrades` | Paginated report of customer tier changes with date range, customer, tier category, and tier type filters. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/reports/tier-upgrades/export` | Export filtered rows as CSV or XLSX. Accepts the same filters as the index endpoint plus `export=csv&#124;xlsx` (defaults to csv). | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/request-logs` | Every state-changing HTTP request (POST/PUT/PATCH/DELETE) recorded against this tenant, including the ones the server rejected — which is what distinguishes this from the change log and the customer audit log. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/rewards` | List reward | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/rewards` | Create reward | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/rewards-categories` | List reward category | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/rewards/chart` | Chart (reward) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/rewards/{reward}` | Soft archive; allowed for expired rewards and retains reward identity and redemption history. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/rewards/{reward}` | View reward | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT / POST /api/v1/staff/rewards/{reward}` | Update reward | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/rewards/{reward}/publish` | Publish (reward) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/rewards/{reward}/unpublish` | Unpublish (reward) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/roles` | List role | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/roles` | Create or replace a tenant web role by case-insensitive name; reuse its ID and spelling, clear deleted_at if deleted, and replace all permissions from resources (omitted means none). Returns 201. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/roles/{role}` | Delete role | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/roles/{role}` | View role | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT / PATCH /api/v1/staff/roles/{role}` | Update role | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/settings` | Every setting, keyed by group and then by key, with each value already cast to its declared type (integers as integers, JSON as objects). Optionally narrowed by `group` and `key`, and the `department_formulas` rows optionally narrowed by `is_active`. Named department rows include a stable `service_id`. Authorized Admins can request `?group=wallet` with an optional canonical key. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/settings` | Update supported points fields or [wallet policy](aryu-frontend.md#points-and-wallet-policy). Wallet edits require Admin, `wallet.policy.update`, `wallet`, `staff_settings` and `wallet_policy_settings`. Supply only changed fields. Keep the existing `service_id` when renaming a department. Send null to explicitly replace a removed service with a different one. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/settings/age-limit` | The age below which a customer is treated as a minor. Falls back to 16 when the setting has not been configured. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/sms/balance` | View sms balance | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/terms-and-conditions` | List staff terms and conditions | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/terms-and-conditions` | Create staff terms and conditions | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/terms-and-conditions/export` | Export (staff terms and conditions) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/terms-and-conditions/import` | Import (staff terms and conditions) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/terms-and-conditions/import-template` | Import template (staff terms and conditions) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/terms-and-conditions/{policyAndTerm}` | Delete staff terms and conditions | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/terms-and-conditions/{policyAndTerm}` | View staff terms and conditions | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/staff/terms-and-conditions/{policyAndTerm}` | Update staff terms and conditions | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/tiers` | List staff tier | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/tiers` | Create tier management | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/tiers/{tier}` | Delete tier management | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/tiers/{tier}/expiry` | Read expiry durations for a tier in this tenant. | Staff admin or `expiry.view` |
| `PUT /api/v1/staff/tiers/{tier}/expiry` | Set one or both of `points_expiry_days` and `wallet_expiry_days`. Each value must be an integer from 1 to 3,650. Applies to new credits. | Staff admin or `expiry.update` |
| `GET /api/v1/staff/tiers/{tier}` | A single tier, plus the number of active customers currently in it. `max_points` is derived from the next tier's threshold and is not stored. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT / POST /api/v1/staff/tiers/{tier}` | Update staff tier | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PATCH /api/v1/staff/tiers/{tier}/min-points` | Update the tier's qualification threshold, and nothing else — any other key in the payload is ignored. Raising or lowering the threshold does NOT re-tier existing customers on its own: a customer moves only when they next earn points. The change is recorded in the tier's audit trail. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PATCH /api/v1/staff/tiers/{tier}/multiplier` | Update the tier's earn multiplier, and nothing else — any other key in the payload is ignored. The new multiplier applies to points earned from here on; transactions already awarded keep the multiplier they were calculated with. Capped at 9.99999, with up to five decimal places, by the underlying column. The change is recorded in the tier's audit trail. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/users` | List user | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/staff/users` | Create user | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/staff/users/{user}` | Delete user | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/users/{user}` | View user | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT / PATCH /api/v1/staff/users/{user}` | Update user | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/staff/wallet/refund-reviews` | [Historical review queue](../wallet-refund-reviews.md) with status, search, page and per_page | wallet.refund.review.view or either working grant |
| `GET /api/v1/staff/wallet/refund-reviews/{uuid}` | Inspect review, balances and posting links | Same as queue |
| `POST /api/v1/staff/wallet/refund-reviews/{uuid}/approve` | Reason required. 200 settled or 202 awaiting trusted counter confirmation | wallet.refund.review.approve |
| `POST /api/v1/staff/wallet/refund-reviews/{uuid}/reject` | Reject with reason | wallet.refund.review.approve |
| `POST /api/v1/staff/wallet/refund-reviews/{uuid}/cancel` | Withdraw own pending request with reason | wallet.refund |
| `GET /api/v1/staff/wallet/corrections` | [Correction queue](../wallet-corrections.md) with status, transaction_uuid, search and pagination | wallet.correction.view |
| `POST /api/v1/staff/wallet/corrections` | Request a top-up amount, payment bill ID or note correction with a reason | wallet.correction.create |
| `POST /api/v1/staff/wallet/corrections/{uuid}/approve` | Post the approved delta once | wallet.correction.approve, independent reviewer |
| `POST /api/v1/staff/wallet/corrections/{uuid}/reject` | Reject with a reason | wallet.correction.approve, independent reviewer |
| `POST /api/v1/staff/wallet/corrections/{uuid}/cancel` | Withdraw own request | wallet.correction.create |
| `POST /api/v1/staff/customers/qr/validate` | Unavailable · Tenant member QR lookup | wallet_cashier, customer.view and customer.update |
| `POST /api/v1/staff/customers/{customer}/wallet/preview-payment` | Unavailable · Read-only split and earnings estimate | wallet_cashier, customer.view and customer.update |
| `GET /api/v1/staff/wallet/operations/{uuid}` | Unavailable · Requester's own confirmation status | wallet_settlement and transaction.view |
| `GET /api/v1/staff/wallet/transactions/export` | Filtered CSV | wallet_reporting, transaction.view and wallet.export |
| `GET /api/v1/staff/wallet/transactions/{uuid}` | Transaction, corrections and review status | wallet_reporting and transaction.view |
| `GET /api/v1/staff/wallet/transactions` | List wallet | PreventAccessFromCentralDomains, InitializeTenancyByDomain |

### Wallet correction contract

Staff role create and update accept **wallet_correction** with one of **none**, **view**, **create** or **approve**. An ordinary update preserves an omitted grant. A role replacement clears omitted correction access for non-admin roles. The creator cannot review their own request, even after changing roles.

Filter the queue by **transaction_uuid**, **status**, **search**, **page** and **per_page**. Read **data.data** for queue rows. Use the original transaction UUID to request and the correction UUID to decide. Only approval produces a new ledger UUID. The **WCR-** reference identifies the request. **WLT-COR-ADD-**, **WLT-COR-DE-** and **WLT-COR-INF-** identify signed adjustment or zero-value information rows.

Staff wallet history supports **type**, **from**, **to**, **search** and pagination. Search by the original or any approved bill ID to return the payment, all posted corrections and the refund together. Request and posting references still find individual entries. Customer history supports pagination only. Both return a **data** array and **meta**. Display effective values beside the original and total only signed **amount**. See [examples and failure codes](../wallet-corrections.md).

### Tier expiry

The central tier list includes an `expiry` object for callers with
`tenant_expiry.view`. It contains the configured points and wallet-credit
durations in days or null for each unset override.

For an existing deployment, run `php artisan tenants:migrate` before enabling
expiry, then register permissions with
`php artisan db:seed --class=CentralPermissionsSeeder --force` and
`php artisan tenants:seed --class=PermissionsSeeder --force`. The scheduler
runs `wallet:expire` hourly. To catch up a single tenant, run
`php artisan wallet:expire --tenant=<id>`.

Configure each tier independently. Existing points keep their recorded expiry dates.
Existing wallet balances stay valid indefinitely. New top-ups and positive refunds
use the account tier at credit time. If the tier has no wallet expiry, they use
the tenant's integer `wallet.expiry_days` setting, initialized to 365 days. The setting accepts 0–3,650
days, with 0 or a missing setting meaning no expiry. Central operators manage
it through the tenant settings endpoints with a reason and optional notification. Payments spend the earliest-expiring credits first, then non-expiring credits oldest first. Corrections cannot draw on any other credit, even with expiry disabled. Insufficient original credit returns 422 WALLET_INSUFFICIENT_BALANCE and leaves the request pending. Wallet transaction history exposes `expires_at` on timed credits and an
`expire` debit linked by `expired_credit_uuid` when any amount remains at expiry.

### Standard wallet

With `wallet` and `customer.update`, staff can top up or refund a numeric `amount` (1–999,999,999 MMK). Optional `reference` and `bill_reference` accept up to 100 characters each and `note` up to 500. Use a stable receipt reference. Reconcile uncertain outcomes without replaying financial writes. Historical review holds and settled bills remain subject to [independent controls](../wallet-refund-reviews.md).

For pay-bill send `bill_reference`, `bill_amount`, and optional `wallet_amount`, whole `points` and `note`. HTTP 201 returns the wallet transaction. The discount is whole points × `point_spend_mmk`. Only remaining cash enters the standard earning formula with `point_earn_unit_mmk` as denominator. History uses recorded rates where available. The deprecated read-only `point_value_mmk` alias mirrors the redemption value for the returned balance or posting. Top-ups earn zero. See the [staff examples](aryu-frontend.md#4-pointsmodal--wallet-actions). The reserved cashier, opening-credit and settlement extensions are unavailable, even with saved overrides.

### Tenant overviews

See the [staff frontend guide](staff-overviews.md) for the contact PUT example and
the [mobile guide](mobile-overviews.md) for public fields and visibility.

Both overview lists accept `q`, `contact_type`, `sort_by`, `sort_dir`, `page`,
and `per_page`. A contact's `type` and the `contact_type` filter accept custom strings
up to 100 characters, such as `ambulance` or `patient_services`. Slugs are unique
within an overview and use lowercase letters, digits, and hyphens. The default
is newest created first, 20 per page. Every overview is public on mobile. Only
active contacts with `status: "published"` and `is_show_mobile: true` appear on
mobile. Mobile omits emails, creator IDs, and unknown contact keys. Only staff
can search contact emails. Both lists can search contact slugs.

Send the complete active `contacts` array in a JSON PUT request. Include the
UUID of each retained contact and omit UUID for new entries. An empty array
removes all active contacts. The collection POST is disabled.

## Customer

| Method and path | What it does | Route guards |
| --- | --- | --- |
| `GET /api/v1/customer/announcements` | List customer announcement. See [mobile notification delivery and redirect](../announcement-notifications.md). | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/announcements/{announcement}` | View customer announcement | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/customer-relation-types` | List customer relation type | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/customer-supports` | List customer support | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/customer/devices` | Register (device) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/customer/devices/{deviceId}` | Unregister (device) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/overviews` | List and search overviews | PreventAccessFromCentralDomains, InitializeTenancyByDomain, public |
| `GET /api/v1/customer/overviews/{overview}` | View an overview by UUID | PreventAccessFromCentralDomains, InitializeTenancyByDomain, public |
| `GET /api/v1/customer/emergency-hotlines` | List customer emergency hotline | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/family` | List customer family | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/faqs` | List customer faq | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/features` | Tenant feature map. Inactive opt-in extensions are omitted. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/customer/firebase/validate` | Handle firebase validation | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/live-chat` | List customer live chat | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/customer/live-chat` | Create customer live chat | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/live-chat/unread-count` | Unread count (customer live chat) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/customer/logout` | Logout (customer auth) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/me` | Get current customer auth with lifetime `distinct_services_used` and `services_used` (service_id, department) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/customer/me/mobile-delete` | Mobile self delete (customer auth) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/mobile-login-screens` | List customer mobile login screen | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/notifications` | List notification | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/customer/notifications/read-all` | Mark all read (notification) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/customer/notifications/{uuid}/read` | Mark read (notification) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/customer/otp/request` | Request otp (customer auth) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/customer/otp/verify` | Verify otp (customer auth) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/points` | Balance (customer points) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/points/expiring` | Expiring (customer points) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/points/history` | History (customer points) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/customer/legal/versions/{version}/accept` | Accept the exact published revision as the authenticated active customer. Repeating an existing acceptance returns the original record. | Customer authentication and active lifecycle |
| `GET /api/v1/customer/policy` | Policy index (customer policy and term) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/pos-scan` | With a customer Bearer token, return both image data URIs and the shared expiry. Issue a code if none is active. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/customer/pos-scan` | Create customer pos scan | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/pos-scan/{posScanToken}/qr` | Render an active owned token as a QR PNG data URI | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/pos-scan/{posScanToken}/barcode` | Render the same token as a Code 128 SVG data URI | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `PUT /api/v1/customer/profile` | Update profile (customer auth) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/promotional-contents` | Public list of tenant promotional content; no customer Bearer token required | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/qr` | My qr code (customer auth) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/customer/qr/invoice/earn` | Earn invoice points once. A conflicting historical settlement returns 409 WALLET_REFERENCE_CONFLICT. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/customer/qr/link/create` | Create link (customer qr) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `DELETE /api/v1/customer/qr/link/{familyMember}` | Destroy link (customer qr) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/customer/qr/onboarding/create` | Create onboarding (customer qr) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/rewards` | List customer reward | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/rewards/terms-and-conditions` | Terms and conditions (customer reward) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/rewards/{redemption}/qr` | Qr (customer reward) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/rewards/{redemption}/status` | Status (customer reward) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/rewards/{reward}` | View customer reward | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/customer/rewards/{reward}/redeem` | Redeem (customer reward) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/send-report` | Paginated list of the authenticated customer's own submitted reports. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `POST /api/v1/customer/send-report` | Submit a new customer report with a reason, issue text, and optional file attachments (multipart/form-data). | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/send-report/reasons` | List the available report reasons (key with English and Myanmar labels) for submitting a report. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/send-report/{uuid}` | Retrieve one of the authenticated customer's own reports by UUID. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/send-report/{uuid}/attachments/{attachment}/download` | Stream an attachment file from one of the authenticated customer's own reports as a download. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/settings` | The settings the mobile app is allowed to read without a token, keyed by group and then by key, each value cast to its declared type. Only `customers.below_age_limit` and `points.minimum_invoice_amount`, `points_per_amount`, `expiry_days`, `minimum_redemption_per_tier`, `minimum_redemption_balance` are exposed; filtering by any other `group` or `key` returns an empty object rather than an error. A setting with no stored row falls back to its default. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/settings/age-limit` | Age limit (customer setting) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/terms-and-conditions` | Terms index (customer policy and term) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/tier/progress` | Current and next tier progress. Top-level `distinct_services_used` and `services_used` show the customer’s lifetime count and list of `{service_id, department}`, including at the highest tier. The point account’s next-tier requirements appear when service qualification is enabled. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/tier/terms-and-conditions` | Terms and conditions (customer tier) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/tiers` | List customer tier | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/wallet` | Read current `point_spend_mmk` and `point_earn_unit_mmk` with wallet and points balances. | PreventAccessFromCentralDomains, InitializeTenancyByDomain |
| `GET /api/v1/customer/wallet/transactions/{uuid}` | Receipt for the authenticated wallet | wallet_activity |
| `GET /api/v1/customer/wallet/expiring` | Positive remaining credit grouped by expiry, days 1–365, default 30 | wallet_activity |
| `GET /api/v1/customer/wallet/transactions` | Transactions (customer wallet) | PreventAccessFromCentralDomains, InitializeTenancyByDomain |

## Customer identity

See [NRC and passport requests and responses](identity.md).

| Method and path | Purpose |
| --- | --- |
| `GET /api/v1/customer/nrc/regions` | Public NRC regions |
| `GET /api/v1/customer/nrc/townships` | Public NRC townships, optionally filtered by `region_id` |
| `GET /api/v1/customer/nrc/citizenship-types` | Public NRC citizenship types |
| `GET /api/v1/customer/passport/countries` | Public passport issuing countries |
| `POST /api/v1/customer/register` | Register and issue the registration OTP |
| `POST /api/v1/customer/kyc` | Submit an identity for an existing account |
| `GET /api/v1/customer/kyc/current` | Read the signed-in customer's current status |
| `GET /api/v1/customer/kyc/{submission}` | Read an owned identity submission |
| `POST /api/v1/customer/kyc/{submission}/resubmit` | Replace an owned, rejected identity |
| `GET /api/v1/customer/kyc/{submission}/documents/{kind}` | Download an owned document using a signed URL |
| `GET /api/v1/staff/kyc` | List pending tenant identities |
| `GET /api/v1/staff/kyc/{submission}` | Read a tenant identity |
| `POST /api/v1/staff/kyc/{submission}/decision` | Approve or reject a pending identity |
| `GET /api/v1/staff/kyc/{submission}/documents/{kind}` | Download a tenant document using a signed URL |

Staff forms also use `GET /api/v1/staff/nrc/regions`, `/nrc/townships`,
`/nrc/citizenship-types`, and `/passport/countries` under the staff prefix.
`POST /api/v1/staff/customers/{customer}` accepts multipart profile updates
with a complete identity. Staff customer detail reports `identity_status`
for enabled tenants.
