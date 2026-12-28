# Starting point

Central controller and tiers:policy activate both called Policies::activate. The tenant service locked the policy, tiers and customers, rechecked a signed impact preview, then appended a version and updated cycle anchors. Repeating the current preview could return unchanged. That check lacked a tenant-wide outcome reference. No independent pause, resume or replacement writer was found. The existing configuration pause is a process-wide operational control. Review workers and ordinary loyalty flows read policy and do not issue activations.

The Central DurableOperationRegistry uses actor-scoped keys on mysql. Its re-tier coordinator durably plans asynchronous chunks. A Central accepted record alone cannot prove that another database committed. This synchronous operation reuses the registry canonicalizer and tenant effect writer. The small tenant journal is specific to this policy and owns the effect boundary. Central audit and notification hooks remain separate. A generic Central operation lookup cannot supply these tenant receipts.

```mermaid
flowchart LR
  A[Original browser] --> B[Reserve tenant marker]
  B --> C[Submit activation]
  C --> D[Response lost]
  D --> E[Same profile held]
  F[Other profile] --> G[No local marker]
  G --> H[Previously no shared hold]
```
