# Concurrency verification

## Current execution evidence

These test methods passed in the current focused run:

- `real_row_lock_prevents_stale_review_after_activity`: a member activity and review race is rechecked after locking; stale evaluation does not apply.
- `real_competing_redemption_and_manual_plan_locks`: independent DB connections contend for plan/redemption locks; competing work serializes.
- `worker_process_exit_before_and_after_commit`: recovery distinguishes rollback before commit from committed effects after worker exit.
- `queued_review_worker_duplicate_delivery_and_wrong_tenant`: duplicate queue delivery and cross-tenant work do not duplicate effects or cross tenant boundaries.
- `version_and_suspension_prevent_old_queued_work`: stale policy/customer state fences old jobs.
- `partial_review_fails_central_monitoring_and_recovers_only_due_members`: partial failure is recorded and a later run handles remaining due work.

The private test runner used a disposable SQL namespace and randomized prefix; shared DB schemas were not reset. Focused overall result had 35 passes and four environment failures (three absent Money class, one Pest option mismatch).

## Limits and gaps

- These tests prove specific lock and replay properties, not every earning/expiry/upgrade interleaving in SQ-060–063.
- No independent HTTP/Horizon worker drill was run today. The 122-check result in `implementation-evidence.md` is historical.
- Exact deadline inclusivity is source-backed (`due_at <= now` in UTC) and current Yangon boundary cases passed, but all scheduler timing permutations were not run.
- Lock retry/deadlock exhaustion behavior and operational alerting need an owner/operator runbook exercise.
- No unsafe retry should be attempted after a notification outcome is `unknown`; review run recovery and notification delivery are distinct.
