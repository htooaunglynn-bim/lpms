# Durable state machine

```mermaid
stateDiagram-v2
  [*] --> prepared: server creates bound UUID
  prepared --> pending: exclusive tenant claim
  prepared --> rejected: stale or conflicting claim or expired unused fence
  pending --> committed: effect transaction
  pending --> rejected: proven rejection or fenced rollback
  pending --> unresolved: uncertain execution exception
  unresolved --> rejected: locked proof of no commit
  committed --> [*]
  rejected --> [*]
```

A prepared UUID has no slot. Expiry prevents its execution. Time alone cannot terminate a pending or unresolved claim. An interrupted process can leave a pending row. A successful commit includes the terminal row itself, so a crash after commit requires a read only. There is no transition from an uncertain state to committed by operator assertion. A contradictory receipt requires investigation and remains restricted. An unknown UUID, unavailable backend, permission denial or matching policy provides no terminal evidence.
