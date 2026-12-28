# Membership transitions

```mermaid
flowchart TD
 A[Resolve current tenant version] --> B{Activated?}
 B -- No --> C[Existing reconciliation]
 B -- Yes --> D{Trigger}
 D -- Earn --> E[Track primary activity and check upgrade]
 D -- Debit --> F{Mode}
 F -- immediate --> G{Below current minimum?}
 F -- inactivity --> H[Keep until inactivity deadline]
 F -- scheduled_review --> I[Keep until review deadline]
 F -- disabled --> J[No automatic loss]
 D -- Due --> K{Recheck locked clock}
 K -- Scheduled --> G
 K -- Inactive --> L[Exclude current tier even if qualified]
 K -- Early or stale --> J
 G -- No --> M[Retain and renew timed review]
 G -- Yes --> L
 L --> N{Valid lower target?}
 N -- No --> M
 N -- Yes --> O[Assign and append history atomically]
 O --> P[Renew timed cycle from completion]
```

```mermaid
stateDiagram-v2
 [*] --> Protected: activation or initial assignment
 Protected --> Protected: promotion resets scheduled deadline
 Protected --> Due: deadline reached
 Due --> Protected: retain and renew
 Due --> Lower: eligible loss
 Lower --> Lower: no activity or stale replay
 Lower --> Protected: new earning qualifies
 Lower --> Due: next period
```

### Pinlon
```mermaid
flowchart LR
 A[Activation] --> B[365 days]
 B --> C{Actual promotion?}
 C -- Yes --> B
 C -- No --> D[Day 335 qualification check]
 D --> E[Day 365 locked reevaluation]
 E --> F[Retain or highest eligible lower]
 F --> B
```

### Historical rolling example · superseded by AR-06

Aryu now uses hospital-standard balance qualification. This diagram records prior behavior only. No current tier mode selects rolling earnings.

```mermaid
flowchart LR
 A[Preview legacy mismatches] --> B[Activation with no moves]
 B --> C[New reduction or newly aged earning]
 C --> D[Recompute eligible uncancelled 365 day earn total]
 D --> E{Still qualified?}
 E -- Yes --> F[Retain]
 E -- No --> G[Highest eligible lower]
```

Time comparisons include the deadline. Elapsed days use UTC. The rolling sum excludes the lower boundary. Disabled, stale generation, suspended or missing memberships cannot silently become automatic candidates.
