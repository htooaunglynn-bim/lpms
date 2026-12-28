# Stop, inspect and recover

```mermaid
flowchart TD
 A[Fault or uncertain response] --> B[Pause automated reviews and isolate affected writes]
 B --> C{Durable outcome}
 C -- No member commit --> D[New authorized pass over due records]
 C -- History and decision present --> E[Keep effect and check next deadline]
 C -- Processing or unknown notice --> F[Reconcile logs and receipts before any resend]
 C -- Divergent evidence --> G[Stop and escalate with sanitized references]
 D --> H[Check counts and health]
 E --> H
 F --> H
```

1. Contain automatic changes. Pause scheduling, stop affected writers through existing maintenance controls, and drain workers. Set LPMS_TIER_REVIEWS_PAUSED=true consistently on app, Horizon and scheduler via the deployment manager. Refresh configuration using the normal release procedure. Verify status.paused on each target. Configured loss execution stops. Legacy unconfigured tenants remain on their original rules. Pause does not undo a transaction or recreate an immediate loss skipped during containment.
2. Inspect version, activation UTC time, operator, reason, current tier, last posting, cycle deadlines, decision effect, history UUID and run state. Compare the financial posting with its original references read-only. Do not post a balancing transaction just to adjust membership.
3. Use tiers:policy run and recovery. A failed run or a queued/running record older than one hour with the current active version can be eligible. Ensure no worker still owns the operation. For partial work, restore processing only after review and start a new scoped pass with a reason. Re-read due members and reconcile previous decisions. A retained or already lowered member has a new deadline. Never backdate or execute all missed cycles.
4. An uncertain activation requires a fresh read of versions and active settings. A confirmed identical version needs no new activation. A new policy, including disabled, requires a fresh signed preview. Changed timed policies intentionally start a new period. Do not blindly reapply a prior file.
5. Pending notices are claimable. Processing or unknown notices may already have reached a provider. Check customer logs, job status, channel acceptance and delivery evidence. Never manually reset dispatch state or flush Redis as recovery. A delivery issue does not invalidate the tier.
6. Preserve additive tables and registry rows across a code rollback. A pre-feature application ignores the pause and protection and can resume legacy downgrades. Keep affected postings and expiry stopped if reverting to such a build. Prefer rolling forward with a compatible paused build. Use owner-approved recovery procedures on a separate restored copy if data diverges. No automatic restore of tiers, destructive database rollback, queue clearing, UUID rewrites, wallet reversals or edits to historical lots.

Before resuming traffic confirm operator review, scheduler ownership, no active re-tier conflict, matching version and expected deadline distributions. Document the incident, unresolved runs, notification uncertainty and any missed immediate triggers.
