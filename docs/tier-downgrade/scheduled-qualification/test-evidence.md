# Test evidence

## Current local execution

Date: 2026-12-22. Started local backend Sail with `WWWGROUP=1000 WWWUSER=1000 docker compose up -d --build`; MySQL, Redis and Laravel containers started. Existing named volumes were retained. The runner used synthetic test tenant data, a randomized `test_<16 hex>_` SQL namespace, and private Redis Unix socket with `FLUSHDB` / `FLUSHALL` disabled. Cleanup reported `Disposable SQL namespace removed.` No UAT/customer mutation or real provider delivery occurred.

Command (temporary launcher adjustment used because copying the Alpine Redis binary into Ubuntu failed due its musl interpreter; launcher was restored and `git status` was clean):

```sh
WWWGROUP=1000 WWWUSER=1000 TD_APP_TIMEZONE=Asia/Yangon bash scripts/td/verify.sh focused
```

Result: **35 passed, 4 failed, 337 assertions**. Three wallet tests failed before product assertions with Class "Cknow\Money\Money" not found; the package is absent from the current vendor and composer.lock. The Horizon idle-timeout test failed before its test body with an unsupported --stop-when-empty-for option under installed Pest v3.8.6. These are environment/dependency blockers, not verified product regressions. The migration preservation test passed.

The 35 passing test methods reported by the current XML were:

- `rolling_redemption_does_not_promote_an_underassigned_member`
- `partial_review_fails_central_monitoring_and_recovers_only_due_members`
- `yangon_ledger_midnight_uses_utc_cycles_and_exact_rolling_boundaries`
- `immediate_rolling_age_out_and_spending`
- `activation_is_protective_and_idempotent`
- `inactivity_forces_lower_and_only_new_earn_restores`
- `disabled_and_stale_preview`
- `real_row_lock_prevents_stale_review_after_activity`
- `recovery_one_level_warning_and_replay`
- `scheduled_balance_and_lifetime_services_upgrade_reset`
- `rollback_no_activity_or_orphan_history`
- `central_authorization_preview_and_activation`
- `manual_and_transfer_flags_replay_and_repeated_cycles`
- `cancellation_respects_each_mode_and_never_advances_activity`
- `cli_status_checks_domain_session_and_target`
- `cli_manifest_preview_activation_execution_and_recovery`
- `validation_rejects_incompatible_settings`
- `early_lot_expiry_does_not_erase_rolling_loss_deadline`
- `active_policy_prevents_background_mismatch_sweep`
- `version_and_suspension_prevent_old_queued_work`
- `family_award_is_owned_by_primary_and_zero_does_not_move_its_clock`
- `migration_repeat_and_activation_preserve_existing_evidence`
- `real_competing_redemption_and_manual_plan_locks`
- `queued_review_worker_duplicate_delivery_and_wrong_tenant`
- `repeated_earn_does_not_reverse_inactivity_and_archived_tiers_are_skipped`
- `preview_expires_and_is_bound_to_configuration`
- `protected_review_keeps_deadline_through_debit_and_expiry`
- `disabled_suppresses_reductions_and_preserves_promotions`
- `worker_process_exit_before_and_after_commit`
- `advance_warning_rechecks_eligibility_and_leap_day_boundary`
- `immediate_notice_survives_deferred_dispatch_then_claims_once`
- `queue_failure_is_recovered_from_a_committed_intent`
- `two_inactivity_cycles_and_manual_credit_outside_activity_options`
- `uat_supervisor_consumes_review_and_notification_queues`
- `existing_tenant_and_fresh_schema_preserve_historical_records`

The four failed methods were rolling_redemption_only_wallet_bill_does_not_promote, pending_and_rejected_refund_leave_active_rolling_membership_intact, and actual_settlement_refund_and_ledger_identity (all stop at missing Cknow\Money\Money), plus horizon_worker_exposes_the_framework_idle_timeout (runner/tooling incompatibility: unsupported --stop-when-empty-for).

## Historical evidence, not rerun today

`../implementation-evidence.md` records an earlier verified dependency snapshot: UTC focused 39 passed / 358 assertions; Yangon full 2,067 passed, 15 skipped, 12,894 assertions; isolated HTTP 122 passed; private Redis/SQL cleanup; Pint pass. Source files for the backend tier feature were unchanged from merge `01f5207` to `HEAD` in the current checkout, while `progress.md` changed. These are historical results and do not replace today’s current-container run or resolve its dependency mismatch.

No full Pest suite, HTTP suite, Pint, live scheduler, frontend browser integration or provider delivery was run during this verification turn. No tests were weakened or source code edited.
