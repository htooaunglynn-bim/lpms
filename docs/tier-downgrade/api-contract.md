# Central HTTP contract

Prefix `/api/central/v1/tenants/{tenant}/tiers/downgrade-policy`. Resolve {tenant} using the existing Central route identity. Require a valid Central Sanctum session and the Central ability. Existing response envelope is success, message, data. Pagination is inside data. The eight operations stay under Central · Tenant Loyalty Setup. See [endpoint index](../api-contract/endpoints.md) and [snapshot](../api-documentation.yaml).

| Method and suffix | Grant | Request and data |
|---|---|---|
| GET | tenant_tier.view | policy (null before activation) and paused |
| GET /validate | tenant_tier.update | {policy}, returns normalized settings |
| GET /preview | tenant_tier.update | {policy}, returns [impact and signed fingerprint](historical-impact-preview.md) |
| PUT | tenant_tier.update | {policy, fingerprint, reason, notify_tenant_admins?}, returns changed and policy |
| GET /versions | tenant_tier.view | page, newest first, settings, operator UUID, reason, version and activated_at |
| GET /impact | tenant_tier.view | version, scheduled_members, rolling_due, due, skipped, retain, transitions, warning_window, intents by dispatch state |
| GET /runs | tenant_tier.view | page, 25 records per page, newest first |
| GET /runs/{run} | tenant_tier.view | UUID scoped to tenant, run, recovery_eligible and decisions grouped by trigger |

GET validation and preview accept nested query parameters, for example `policy[mode]=immediate&policy[downgrade_target]=highest_eligible`. Encode booleans as 0 or 1 and omit null options. Neither changes a tenant. Activation passes through RequireCentralTenantChange. Reason is trimmed to 3–500 characters. notify_tenant_admins defaults false. Set true only by explicit opt-in. Unchanged submissions skip the follow-up. Notification outcome is distinct from successful activation.

### Policy

| Key | Accepted values |
|---|---|
| mode | immediate, inactivity, scheduled_review or disabled |
| downgrade_target | one_level or highest_eligible |
| period_days | 1–3650 for timed modes, defaults to 365 there. Null for other modes. |
| warning_enabled, warning_days | Boolean, default false. A positive integer less than period_days when true, null otherwise. |
| downgrade_notification_enabled | Boolean, default false. Must be false for disabled. |
| adjust_add, adjust_deduct, transfer_in, transfer_out | Independent booleans, default false. True only for inactivity. |

Unknown policy fields are invalid. Version and UTC activation are server-managed. The [Pinlon](../../resources/tier-policies/uat/pinlon.json) and [Aryu](../../resources/tier-policies/uat/aryu.json) files are policy objects. Wrap one under policy for HTTP calls. Supply the unchanged proposal, the returned fingerprint and a reason to activate. No member IDs or bulk reconciliation option are accepted as policy fields.

Success is HTTP 200. Expect 401/403 for invalid authentication or permission, 404 for unknown target, 422 for invalid input and 409 for a stale preview, tenant mismatch or conflicting operation. Refresh on conflict. For an uncertain write, inspect current policy and version history before deciding what happened. Never replay a changed payload automatically.

Future dashboard flow: display status and version, validate the form, show distributions and timing, require review and reason, default administrator notification off, submit once and refresh runs. No frontend application is part of this release.
