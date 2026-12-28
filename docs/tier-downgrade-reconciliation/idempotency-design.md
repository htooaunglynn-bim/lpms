# Idempotency and ordering

The server creates a random UUID after checking the reviewed fingerprint against a newly computed preview. The existing registry canonicalizes type, tenant, update authority, actor, normalized policy, signed preview, trimmed reason and notification choice. The stored keyed digest binds intent. The signed preview also covers the policy version and guard generation. A valid operation reference does not replace identity or permissions. Changed actor returns 404 and changed intent returns 409. Invalid transport fields fail validation first.

The claimant locks guard row 1 then the journal row. A new claim advances the generation. Only one open slot exists per tenant. Concurrent attempts cannot share a claim. Known terminal duplicates return their recorded outcome even after preview expiry. A pending duplicate can wait for the writer and see its terminal result. Unresolved and rejected duplicates never dispatch. A different prepared request conflicting with the open slot is rejected with 409. New preparations fail during the hold. Stale unused preparations cannot overwrite another version.

```mermaid
sequenceDiagram
  participant A as First client
  participant DB as Tenant database
  participant B as Second request
  A->>DB: Claim bound UUID and unique slot
  B->>DB: Same actor and UUID
  DB-->>B: Pending or recorded terminal state
  A->>DB: Commit effect and terminal outcome
  B->>DB: Read receipt
  DB-->>B: Same version without another effect
```

The CLI has no browser operation reference. Its trusted synchronous path prepares internally and uses the same journal. Repeating the identical already-effective signed preview can return unchanged without a write. After an uncertain CLI outcome inspect tenant operations before taking any further action.
