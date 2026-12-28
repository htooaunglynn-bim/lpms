# Central API contract

Use the existing authenticated Central host and bearer, with base path `/api/central/v1/tenants/{tenant}/tiers/downgrade-policy`. Responses use the Central success, message and data envelope. Mutating middleware may append a separate notification summary. GET policy, validate, preview, versions, impact, runs and run details retain their routes. Preview accepts the existing policy query and returns its signed 900-second review, normalized policy and version. The signature is a check on selected evidence, not a guarantee that every possible customer fact is frozen.

| Method and relative path | Authority | Request | Successful data |
|---|---|---|---|
| POST /operations | tenant_tier.update | Reviewed intent | Prepared summary |
| PUT base | tenant_tier.update | Same intent plus required operation_id UUID | changed, replayed, operation and policy on first commit |
| GET /operations | tenant_tier.view | None | outstanding or null, latest terminal summary or null, paused |
| GET /operations/{operation} | tenant_tier.view | UUID path | One summary |
| POST /operations/{operation}/reconcile | tenant_tier.update and current super administrator | reason and false or omitted notify_tenant_admins | Evidence-based rejected summary |

All successful responses use HTTP 200. Interpret operation.state even for a successful HTTP response. A replay returns the recorded changed flag without dispatch. Reviewed intent contains policy, fingerprint, trimmed reason of 3–500 characters and boolean notify_tenant_admins default false. Preparation follows the existing mandatory tenant change metadata rule. It occurs after reason and notification entry and before confirmation because both fields must be bound. Never log the fingerprint.

Summary fields are operation_id, type (tier_policy_activation), tenant_id, state, previous_version, result_version, created_at, updated_at, completed_at, failure, can_reconcile and notification_requested. Times are ISO 8601 with offset. Unfinished timestamps and uncommitted result versions are null. The UUID doubles as the correlation reference. The closed failure vocabulary is tenant_busy, stale_preview, review_invalid, execution_interrupted and fenced_without_commit. Notification requested describes intent only.

The list is bounded by the one-slot invariant and one latest terminal row. It is not a complete audit archive. Retain the UUID for older receipts. Retrieve versions separately. Authentication loss returns 401, insufficient authority 403, unknown, foreign or wrong-actor execution references 404, stale review, unavailable tenant, conflicting intent, conflicting evidence or closed resolution 409 and invalid input or unprovisioned database 422. An unavailable service or malformed response has no evidentiary value. Only a matching terminal receipt resolves a dispatched browser hold.

See [endpoint index](../api-contract/endpoints.md) and [canonical OpenAPI](../api-documentation.yaml). The development proxy allowlist mirrors the specific routes, verbs and UUID segments.
