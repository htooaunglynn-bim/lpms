# Backend execution

Classes are under app/Services/Tiers/Downgrade. Policies owns validation, qualification-based assessment, activation and preview. Engine owns posting classification, time gates, mutation and evidence. RollingWindow tracks newly aging earnings independently of FIFO expiry. Reviews owns runs and notification attempts. Existing TierService and TierUpgradePolicy remain authoritative for promotion.

```mermaid
flowchart LR
 A[Selected tenant database] --> B[Check current version under shared lock]
 B --> C{Version}
 C -- Zero or absent --> D[Legacy behavior]
 C -- Active --> E[Validated settings]
 E --> F[Read live active tiers and Q]
```

```mermaid
flowchart TD
 A[Lock primary and post transaction] --> B{Nonzero success and new ID?}
 B -- No --> C[No clock movement]
 B -- Yes --> D{Qualifying operation?}
 D -- Yes --> E[Advance activity monotonically]
 D -- No --> F[Keep activity timestamp]
 E --> G[Evaluate final state]
 F --> G
 G --> H[Commit ledger and membership together]
 H --> I[Queue committed notice]
```

Immediate evaluation occurs in the same transaction as the posting so no observer can see an uncommitted move. Wallet bills defer membership reconciliation until both nested legs complete. Cancellation reads final flags. The posted transaction supplies the owner, type, creation time and immutable identifier. Legacy jobs still run their original paths when no policy is active.

```mermaid
sequenceDiagram
 participant W as Point writer
 participant M as Tenant MySQL
 participant R as Review worker
 W->>M: Lock customer, post and update cycle
 R->>M: Request customer lock
 W->>M: Commit
 M-->>R: Return current row
 R->>M: Lock cycle, recheck version, pending re-tier and due time
 R->>M: Skip or commit one decision and history
```

The reverse order is valid. The writer observes the committed new tier. Transfers lock customers in ID order. Re-tier claims use the source tier and revalidate planned qualification for configured tenants. Scheduled processing skips pending manual items. Activation takes an exclusive version lock and locks tiers and customer IDs before re-hashing. This can contend with financial writers. Use a quiet deployment window and retry stale previews only after fresh review.

```mermaid
flowchart LR
 A[Hourly Laravel schedule] --> B[Active provisioned tenants]
 B --> C[Durable queued run for configured tenant]
 C --> D[ReviewTiers on default queue]
 D --> E[TenantTaskRecorder and version recheck]
 E --> F[Indexed due and warning rows in batches of 100]
 F --> G[One transaction per member]
 G --> H[Drain pending notices and record outcome]
```

## Worker configuration and failure propagation

The Redis supervisor consumes otp, default and notifications. The explicit uat profile in config/horizon.php allows three processes, one per queue at minimum allocation. The production and local profiles are unchanged. The default timeout is 60 seconds. Confirm the actual Redis retry interval exceeds the worker timeout before rollout. No worker process or service on UAT was changed.

ReviewTiers calls Reviews::executeScheduled inside TenantTaskRecorder. The member loop retains independent commits and writes a failed run with failed_count and a sanitized code when any evaluation fails. The worker adapter then raises TierReviewFailed with the run UUID and code inside the recorder. Central records failure and the queue receives the exception. A failed run is inspected through run and recovery before a new pass. Already completed members have future deadlines. The CLI still uses Reviews::execute and prints the durable outcome with a nonzero exit on failure.

The installed Laravel worker reads stop-when-empty-for even when Horizon omits the option from its command signature. The console-only AppServiceProvider callback supplies an optional value with idle timeout zero when absent. It leaves a native option unchanged. Verify the installed pair again on dependency updates. The private verification drill runs the real horizon:work command on a dedicated queue. The isolated master separately verifies the uat supervisor on the default queue. No production queue or worker settings were changed.

Version checks, locked deadlines and unique decisions provide replay safety across restart. No separate Redis service or queue is required. Runs left queued/running after a crash are inspectable. Scan due work again in a fresh run instead of resuming at an unverified cursor. The scheduler mutex is an optimization.
