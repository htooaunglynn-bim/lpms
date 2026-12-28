# Historical preview and activation

```mermaid
sequenceDiagram
 participant O as Operator
 participant P as Tenant policy service
 participant D as Tenant database
 O->>P: Validate proposal and request preview
 P->>D: Read policy, rules and customer evidence
 P-->>O: Aggregates, projected dates and signed fingerprint
 O->>P: Same policy, reviewed fingerprint, identity and reason
 P->>D: Serialize activation and recompute evidence
 alt Stale or conflicting
 P-->>O: Reject and require review
 else Matching proposal
 P->>D: Append version and initialize cycles without moving tiers
 P-->>O: Effective UTC activation and version
 end
```

Rows are streamed in ID order. Distribution counts current tier IDs including unassigned records. evaluated counts eligible members. qualified plus below must equal evaluated. skipped includes inactive, suspended, unlinked, linked or unavailable membership. missing_evidence is a subset missing tier achievement or activity evidence. transitions groups current → proposed tier IDs. no_lower_target reports potential losses without valid destinations. protected counts timed members. A projection is neither a planned debit nor permission to apply historical moves.

issued and expires are epoch seconds. proposed_due_utc and proposed_due_local assume activation at preview time and are null outside timed policies. Real deadlines use the activation instant. Signatures bind the environment, tenant, current version, normalized settings, tier rules and member evidence, including eligibility and qualification. The server checks the signature again under lock. Review within 900 seconds. A new posting, another activation or window drift can invalidate the projection. A replay of the exact already-applied proposal is a no-op.

Pinlon starts a new cycle at activation. Aryu mismatches remain unchanged until a future applicable loss. Preview writes no membership, cycle, notification or ledger row. No live UAT counts were collected. Review the [test evidence](implementation-evidence.md) separately.
