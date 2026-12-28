# Reconciliation runbook

1. Verify the Central host, tenant identity, current actor and eligibility. Stop conflicting activations across all clients. Keep the operation reference and any existing local marker.
2. Load the tenant outstanding slot and the matching operation. A terminal committed record supplies the resulting version. Verify version history separately and investigate any missing notification. A definitively rejected receipt permits a fresh review only.
3. For pending or unresolved state, refresh read-only evidence. An authorized super administrator can supply an auditable reason and explicitly request reconciliation. The database locks the guard then the same operation row as the writer. A concurrent writer must finish or roll back before the lock can be acquired. A late writer must re-read state under that lock.
4. The server checks the active slot, generation, locked version and absence of a conflicting effect receipt. The combination of the execution fence and atomic tenant commit proves no business commit happened. It records the resolution actor, previous state, reason, completion time, rejected state and category in the row identified by that UUID. A newly incremented generation invalidates previews created during the investigation.
5. A prepared record has never claimed the execution slot. An expired unused record may be fenced explicitly under its lock only with no effect evidence. Expiry alone never clears an executing request. A missing receipt row, inconsistent evidence or inaccessible database requires escalation. Preserve the hold. No force-unlock path exists.
6. After terminal resolution reload the policy and prepare a new review if a change is still needed. Do not repeat a mutation or send an uncertain notification.

```mermaid
flowchart LR
  A[Browser A loses response] --> S[Tenant journal]
  B[New device without storage] --> S
  S --> H[Pending or unresolved]
  H --> R[Reject competing activation]
  H --> V[Allow authorized reads]
```

```mermaid
flowchart LR
  A[Verify viewer and tenant] --> B[Read unique open slot]
  B --> C[Return zero or one open operation]
  B --> D[Latest terminal summary]
  C --> E[Lookup by UUID]
```

```mermaid
flowchart TD
  A[Reason and elevated authority] --> B[Lock guard and journal]
  B --> C{Terminal already}
  C -->|Yes| D[Read immutable outcome]
  C -->|No| E{Fence proves no effect}
  E -->|Yes| F[Audit rejection and invalidate review]
  E -->|No| G[Preserve restriction]
```
