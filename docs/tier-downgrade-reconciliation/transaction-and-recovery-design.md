# Transaction and recovery design

Central access runs under a Central transaction to hold the authenticated administrator and bearer rows and a shared active tenant lock. The tenant journal claim commits separately. The effect transaction locks the pending row, validates the expected version, checks operational status and re-tier restrictions, locks policy inputs and customers, recomputes the fingerprint with the claimed generation and checks expiry again. Policy version, cycle changes, the existing registry effect receipt and final journal state share one tenant commit. No distributed commit is assumed. A later Central failure cannot undo that receipt. The receipt includes the notification choice, without claiming queue or delivery success.

```mermaid
sequenceDiagram
  participant API
  participant T as Tenant DB
  participant C as Central follow-up
  API->>T: Prepare then claim in dedicated transactions
  API->>T: Lock pending row and verify current review
  API->>T: Append policy and cycles when changed
  API->>T: Commit effect receipt and terminal journal together
  API->>C: Audit and optional administrator notification
  API-->>API: Return recorded outcome
```

```mermaid
flowchart LR
  A[Crash before commit] --> B[Transaction rolls back]
  B --> C[Claim remains pending or unresolved]
  C --> D[Lock writer row and inspect effect]
  D --> E[Proven uncommitted request fenced]
  D --> F[Conflicting evidence stays held]
```

```mermaid
flowchart LR
  A[Crash after commit] --> B[Terminal journal and effect persist]
  B --> C[Read committed version]
  B --> D[Check notification separately]
  D --> E[No automatic resend]
```

```mermaid
flowchart LR
  A[Commit] --> B[Response discarded]
  B --> C[Read UUID or discover latest]
  C --> D[Verify tenant and terminal state]
  D --> E[Refresh policy and history]
```

Before reservation there is no effect. An abandoned prepared operation cannot freeze a tenant. Loss of connection during COMMIT is never itself proof of rollback. Exception handling locks the record again, preserves terminal states and leaves ambiguous failures unresolved. A hard exit can skip exception handling entirely. The durable pending row remains discoverable.

## Notification outcome separation

```mermaid
flowchart TD
  A[Committed policy and tenant receipt] --> B{Changed and opted in}
  B -->|No| C[No notification requested]
  B -->|Yes| D[Durable intent]
  D --> E{First execution reaches follow-up}
  E -->|No| U[Unknown or unavailable]
  E -->|Yes| F[Existing administrator notifier]
  F --> G[Processing evidence]
  F --> U
  G --> H[Provider acceptance if known]
  H --> I[Delivery only with separate evidence]
  U --> J[Investigate without replay]
```

The middleware can report a notified count or unavailable. Neither establishes final delivery. A crash between the tenant commit and follow-up can leave outstanding intent. A duplicate, unchanged write or preparation suppresses the follow-up. No sender, retry job or provider reconciliation mechanism was added. Follow existing notification recovery rules. Central audit and tenant commit are independent. A missed Central audit callback requires investigation against the retained tenant evidence.
