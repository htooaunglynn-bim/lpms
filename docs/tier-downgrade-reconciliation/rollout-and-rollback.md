# Owner-managed rollout and rollback

No deployment is authorized. Review the [migration plan](migration-plan.md), [compatibility matrix](compatibility-matrix.md) and [frontend instructions](../../../loyalty-central-dashboard/reports/tailwind-first-migration/deployment-and-rollback.md). Verify immutable release and rollback digests, manifests, retrieval and compatibility before release.

```mermaid
flowchart LR
  F[Freeze activation writers] --> M[Add tenant tables]
  M --> B[Replace every backend and CLI writer]
  B --> Q[Qualify isolated API and frontend]
  Q --> V[Authorized compatible frontend]
  V --> W[Owner permits writes]
  W --> R[Rollback freeze and reconcile]
  R --> C{Previous release compatible}
  C -->|No| S[Stop]
  C -->|Yes| I[Restore one matching image and asset set]
```

Preserve markers, operation rows, effect receipts, audit evidence and provider state. Reconcile unknown writes before rollback. No automatic replay or notification resend. Never roll back the database or restore historical memberships or financial records. Do not mix old and new chunks. Validate index revalidation, deep links, missing assets, real ingress, session expiry, 403 and API compatibility before reopening traffic. Older clients lacking the UUID contract remain read only. A Git archive or an uncommitted tree cannot stand in for an immutable previous release.
