# Notification verification

## Executable contract

Review decisions and notification intent are separate. Completed downgrade notices are emitted only when enabled; advance warning is evaluated at its configured lead time and eligibility is rechecked immediately before dispatch. Pending intent is claimed as `processing`; outcomes are `processed`, `filtered`, `suppressed`, or `unknown`. Dispatch job uses one attempt. A failed queue dispatch may be recovered from a committed pending intent, but the backend does not claim exactly-once SMS/FCM provider delivery.

## Current passing tests

- `advance_warning_rechecks_eligibility_and_leap_day_boundary`
- `immediate_notice_survives_deferred_dispatch_then_claims_once`
- `queue_failure_is_recovered_from_a_committed_intent`
- `queued_review_worker_duplicate_delivery_and_wrong_tenant`

These ran against fake/log providers in the private test process. No live SMS or FCM call was made.

## Gap

A worker can leave a notice in `processing` if it crashes after claim. `unknown` is intentionally excluded from automatic pending scans, which prevents duplicate external delivery but leaves operator reconciliation semantics to document. Add a safe operator-visible resolution process only after owner approval; do not blindly retry. No real provider delivery evidence exists.
