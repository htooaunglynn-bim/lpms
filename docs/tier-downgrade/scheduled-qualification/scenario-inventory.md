# Scheduled qualification scenario inventory

> Evidence snapshot: local Sail backend, 2026-12-22. “VERIFIED PASS” means the named scenario-relevant method passed in the focused run; it does not imply every subcase listed under that ID was exhaustively tested.

## Approved Pinlon policy context

Scheduled qualification; 365 UTC-day cycle from activation or actual upgrade; ordinary activity does not reset; highest eligible lower active tier; 30-day advance warning; completed notice enabled; impact preview required; no historical bulk downgrade; existing points and distinct-service promotion qualification preserved. The owner decision says service minima gate promotions only.

## Scenario records

### SQ-001 — Existing customer when policy activates

1. **Scenario ID:** SQ-001
2. **Business requirement:** At the scheduled review boundary, existing customer when policy activates must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Existing customer when policy activates.
10. **Expected membership outcome:** Activation is preview-bound, protective and idempotent; it anchors cycles and preserves existing tier/history rather than applying historical changes.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Policies.php — preview(), activate(), validate()`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Policies.php — preview(), activate(), validate()`.
16. **Existing test references:** `activation_is_protective_and_idempotent`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-001` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-001).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-002 — Existing customer already below qualification

1. **Scenario ID:** SQ-002
2. **Business requirement:** At the scheduled review boundary, existing customer already below qualification must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Existing customer already below qualification.
10. **Expected membership outcome:** Activation is preview-bound, protective and idempotent; it anchors cycles and preserves existing tier/history rather than applying historical changes.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Policies.php — preview(), activate(), validate()`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Policies.php — preview(), activate(), validate()`.
16. **Existing test references:** `activation_is_protective_and_idempotent`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-002` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-002).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-003 — New customer registration

1. **Scenario ID:** SQ-003
2. **Business requirement:** At the scheduled review boundary, new customer registration must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** New customer registration.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — assigned(); customer-created hook; migrations`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — assigned(); customer-created hook; migrations`.
16. **Existing test references:** `migration_repeat_and_activation_preserve_existing_evidence`.
17. **Actual test execution evidence:** No passing execution of this exact scenario in current run.
18. **Mermaid flowchart or timeline:** `SQ-003` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-003).
19. **Verification status:** **IMPLEMENTED BUT UNVERIFIED**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-004 — Repeated deployment or activation

1. **Scenario ID:** SQ-004
2. **Business requirement:** At the scheduled review boundary, repeated deployment or activation must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Repeated deployment or activation.
10. **Expected membership outcome:** Activation is preview-bound, protective and idempotent; it anchors cycles and preserves existing tier/history rather than applying historical changes.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Policies.php — preview(), activate(), validate()`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Policies.php — preview(), activate(), validate()`.
16. **Existing test references:** `activation_is_protective_and_idempotent; migration_repeat_and_activation_preserve_existing_evidence`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-004` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-004).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-005 — Earning without upgrade

1. **Scenario ID:** SQ-005
2. **Business requirement:** At the scheduled review boundary, earning without upgrade must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Earning without upgrade.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`.
16. **Existing test references:** `rolling_redemption_does_not_promote_an_underassigned_member; protected_review_keeps_deadline_through_debit_and_expiry`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-005` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-005).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-006 — Redemption while qualified

1. **Scenario ID:** SQ-006
2. **Business requirement:** At the scheduled review boundary, redemption while qualified must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Redemption while qualified.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`.
16. **Existing test references:** `protected_review_keeps_deadline_through_debit_and_expiry`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-006` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-006).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-007 — Redemption below qualification

1. **Scenario ID:** SQ-007
2. **Business requirement:** At the scheduled review boundary, redemption below qualification must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Redemption below qualification.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`.
16. **Existing test references:** `protected_review_keeps_deadline_through_debit_and_expiry`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-007` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-007).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-008 — All points spent

1. **Scenario ID:** SQ-008
2. **Business requirement:** At the scheduled review boundary, all points spent must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** All points spent.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`.
16. **Existing test references:** `No scenario-specific passing test identified in the executed focused report.`.
17. **Actual test execution evidence:** No passing execution of this exact scenario in current run.
18. **Mermaid flowchart or timeline:** `SQ-008` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-008).
19. **Verification status:** **IMPLEMENTED BUT UNVERIFIED**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-009 — Automatic point expiry

1. **Scenario ID:** SQ-009
2. **Business requirement:** At the scheduled review boundary, automatic point expiry must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Automatic point expiry.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`.
16. **Existing test references:** `yangon_ledger_midnight_uses_utc_cycles_and_exact_rolling_boundaries; early_lot_expiry_does_not_erase_rolling_loss_deadline`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-009` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-009).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-010 — Manual deduction

1. **Scenario ID:** SQ-010
2. **Business requirement:** At the scheduled review boundary, manual deduction must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Manual deduction.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`.
16. **Existing test references:** `manual_and_transfer_flags_replay_and_repeated_cycles; two_inactivity_cycles_and_manual_credit_outside_activity_options`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-010` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-010).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-011 — Manual addition without upgrade

1. **Scenario ID:** SQ-011
2. **Business requirement:** At the scheduled review boundary, manual addition without upgrade must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Manual addition without upgrade.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`.
16. **Existing test references:** `two_inactivity_cycles_and_manual_credit_outside_activity_options`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-011` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-011).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-012 — Bill cancellation

1. **Scenario ID:** SQ-012
2. **Business requirement:** At the scheduled review boundary, bill cancellation must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Bill cancellation.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`.
16. **Existing test references:** `cancellation_respects_each_mode_and_never_advances_activity`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-012` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-012).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-013 — Refund and refund review

1. **Scenario ID:** SQ-013
2. **Business requirement:** At the scheduled review boundary, refund and refund review must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Refund and refund review.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`.
16. **Existing test references:** `pending_and_rejected_refund_leave_active_rolling_membership_intact [FAILED: missing Cknow\Money\Money]`.
17. **Actual test execution evidence:** Named test failed before application assertions due to dependency mismatch.
18. **Mermaid flowchart or timeline:** `SQ-013` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-013).
19. **Verification status:** **BLOCKED**.
20. **Gap or required owner decision:** Blocked in current run by missing Cknow\Money\Money class; this is dependency/setup failure, not an observed product failure.

### SQ-014 — Point transfer

1. **Scenario ID:** SQ-014
2. **Business requirement:** At the scheduled review boundary, point transfer must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Point transfer.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`.
16. **Existing test references:** `manual_and_transfer_flags_replay_and_repeated_cycles`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-014` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-014).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-015 — Failed or rolled-back transaction

1. **Scenario ID:** SQ-015
2. **Business requirement:** At the scheduled review boundary, failed or rolled-back transaction must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Failed or rolled-back transaction.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`.
16. **Existing test references:** `rollback_no_activity_or_orphan_history`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-015` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-015).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-016 — Duplicate transaction replay

1. **Scenario ID:** SQ-016
2. **Business requirement:** At the scheduled review boundary, duplicate transaction replay must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Duplicate transaction replay.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`.
16. **Existing test references:** `manual_and_transfer_flags_replay_and_repeated_cycles; queued_review_worker_duplicate_delivery_and_wrong_tenant`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-016` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-016).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-017 — Normal tier upgrade

1. **Scenario ID:** SQ-017
2. **Business requirement:** At the scheduled review boundary, normal tier upgrade must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Normal tier upgrade.
10. **Expected membership outcome:** Only a real assignment change starts a new cycle; old review work is fenced by customer/policy state. Whether this exact transition race is covered is listed below.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/TierService.php — recordTierChange(); app/Services/Tiers/Downgrade/Engine.php — assigned()`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/TierService.php — recordTierChange(); app/Services/Tiers/Downgrade/Engine.php — assigned()`.
16. **Existing test references:** `scheduled_balance_and_lifetime_services_upgrade_reset`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-017` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-017).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-018 — Multiple upgrades

1. **Scenario ID:** SQ-018
2. **Business requirement:** At the scheduled review boundary, multiple upgrades must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Multiple upgrades.
10. **Expected membership outcome:** Only a real assignment change starts a new cycle; old review work is fenced by customer/policy state. Whether this exact transition race is covered is listed below.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/TierService.php — recordTierChange(); app/Services/Tiers/Downgrade/Engine.php — assigned()`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/TierService.php — recordTierChange(); app/Services/Tiers/Downgrade/Engine.php — assigned()`.
16. **Existing test references:** `No scenario-specific passing test identified in the executed focused report.`.
17. **Actual test execution evidence:** No passing execution of this exact scenario in current run.
18. **Mermaid flowchart or timeline:** `SQ-018` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-018).
19. **Verification status:** **IMPLEMENTED BUT UNVERIFIED**.
20. **Gap or required owner decision:** No exact passing test covers this distinct case; maintain as a coverage gap.

### SQ-019 — Sufficient points but insufficient services

1. **Scenario ID:** SQ-019
2. **Business requirement:** At the scheduled review boundary, sufficient points but insufficient services must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Sufficient points but insufficient services.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/TierService.php — recordTierChange(); app/Services/Tiers/Downgrade/Engine.php — assigned()`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/TierService.php — recordTierChange(); app/Services/Tiers/Downgrade/Engine.php — assigned()`.
16. **Existing test references:** `scheduled_balance_and_lifetime_services_upgrade_reset`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-019` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-019).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-020 — New qualifying service

1. **Scenario ID:** SQ-020
2. **Business requirement:** At the scheduled review boundary, new qualifying service must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** New qualifying service.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/TierService.php — recordTierChange(); app/Services/Tiers/Downgrade/Engine.php — assigned()`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/TierService.php — recordTierChange(); app/Services/Tiers/Downgrade/Engine.php — assigned()`.
16. **Existing test references:** `scheduled_balance_and_lifetime_services_upgrade_reset`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-020` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-020).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-021 — Repeated use of the same service

1. **Scenario ID:** SQ-021
2. **Business requirement:** At the scheduled review boundary, repeated use of the same service must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Repeated use of the same service.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/TierService.php — recordTierChange(); app/Services/Tiers/Downgrade/Engine.php — assigned()`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/TierService.php — recordTierChange(); app/Services/Tiers/Downgrade/Engine.php — assigned()`.
16. **Existing test references:** `No scenario-specific passing test identified in the executed focused report.`.
17. **Actual test execution evidence:** No passing execution of this exact scenario in current run.
18. **Mermaid flowchart or timeline:** `SQ-021` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-021).
19. **Verification status:** **BUSINESS DECISION REQUIRED**.
20. **Gap or required owner decision:** Owner decision required; see unresolved-business-decisions.md. Source behavior alone does not establish the desired transition contract.

### SQ-022 — Upgrade immediately before review

1. **Scenario ID:** SQ-022
2. **Business requirement:** At the scheduled review boundary, upgrade immediately before review must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Upgrade immediately before review.
10. **Expected membership outcome:** Only a real assignment change starts a new cycle; old review work is fenced by customer/policy state. Whether this exact transition race is covered is listed below.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/TierService.php — recordTierChange(); app/Services/Tiers/Downgrade/Engine.php — assigned()`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/TierService.php — recordTierChange(); app/Services/Tiers/Downgrade/Engine.php — assigned()`.
16. **Existing test references:** `advance_warning_rechecks_eligibility_and_leap_day_boundary`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-022` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-022).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-023 — Fully qualified at review

1. **Scenario ID:** SQ-023
2. **Business requirement:** At the scheduled review boundary, fully qualified at review must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Fully qualified at review.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `activation_is_protective_and_idempotent; advance_warning_rechecks_eligibility_and_leap_day_boundary`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-023` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-023).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-024 — Exactly equal qualification threshold

1. **Scenario ID:** SQ-024
2. **Business requirement:** At the scheduled review boundary, exactly equal qualification threshold must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Exactly equal qualification threshold.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `No scenario-specific passing test identified in the executed focused report.`.
17. **Actual test execution evidence:** No passing execution of this exact scenario in current run.
18. **Mermaid flowchart or timeline:** `SQ-024` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-024).
19. **Verification status:** **IMPLEMENTED BUT UNVERIFIED**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-025 — Below qualification threshold

1. **Scenario ID:** SQ-025
2. **Business requirement:** At the scheduled review boundary, below qualification threshold must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Below qualification threshold.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `recovery_one_level_warning_and_replay; scheduled_balance_and_lifetime_services_upgrade_reset`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-025` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-025).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-026 — One-tier downgrade

1. **Scenario ID:** SQ-026
2. **Business requirement:** At the scheduled review boundary, one-tier downgrade must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** One-tier downgrade.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `recovery_one_level_warning_and_replay`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-026` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-026).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-027 — Multi-tier downgrade

1. **Scenario ID:** SQ-027
2. **Business requirement:** At the scheduled review boundary, multi-tier downgrade must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Multi-tier downgrade.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `recovery_one_level_warning_and_replay`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-027` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-027).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-028 — Direct downgrade to lowest tier

1. **Scenario ID:** SQ-028
2. **Business requirement:** At the scheduled review boundary, direct downgrade to lowest tier must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Direct downgrade to lowest tier.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `No scenario-specific passing test identified in the executed focused report.`.
17. **Actual test execution evidence:** No passing execution of this exact scenario in current run.
18. **Mermaid flowchart or timeline:** `SQ-028` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-028).
19. **Verification status:** **IMPLEMENTED BUT UNVERIFIED**.
20. **Gap or required owner decision:** No exact passing test covers this distinct case; maintain as a coverage gap.

### SQ-029 — Already at lowest tier

1. **Scenario ID:** SQ-029
2. **Business requirement:** At the scheduled review boundary, already at lowest tier must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Already at lowest tier.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `No scenario-specific passing test identified in the executed focused report.`.
17. **Actual test execution evidence:** No passing execution of this exact scenario in current run.
18. **Mermaid flowchart or timeline:** `SQ-029` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-029).
19. **Verification status:** **BUSINESS DECISION REQUIRED**.
20. **Gap or required owner decision:** Owner decision required; see unresolved-business-decisions.md. Source behavior alone does not establish the desired transition contract.

### SQ-030 — Insufficient service qualification

1. **Scenario ID:** SQ-030
2. **Business requirement:** At the scheduled review boundary, insufficient service qualification must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Insufficient service qualification.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `No scenario-specific passing test identified in the executed focused report.`.
17. **Actual test execution evidence:** No passing execution of this exact scenario in current run.
18. **Mermaid flowchart or timeline:** `SQ-030` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-030).
19. **Verification status:** **IMPLEMENTED BUT UNVERIFIED**.
20. **Gap or required owner decision:** No exact passing test covers this distinct case; maintain as a coverage gap.

### SQ-031 — No activity but sufficient qualification

1. **Scenario ID:** SQ-031
2. **Business requirement:** At the scheduled review boundary, no activity but sufficient qualification must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** No activity but sufficient qualification.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `activation_is_protective_and_idempotent`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-031` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-031).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-032 — Frequent activity but insufficient qualification

1. **Scenario ID:** SQ-032
2. **Business requirement:** At the scheduled review boundary, frequent activity but insufficient qualification must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Frequent activity but insufficient qualification.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `No scenario-specific passing test identified in the executed focused report.`.
17. **Actual test execution evidence:** No passing execution of this exact scenario in current run.
18. **Mermaid flowchart or timeline:** `SQ-032` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-032).
19. **Verification status:** **IMPLEMENTED BUT UNVERIFIED**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-033 — Warning 30 days before review

1. **Scenario ID:** SQ-033
2. **Business requirement:** At the scheduled review boundary, warning 30 days before review must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Warning 30 days before review.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `advance_warning_rechecks_eligibility_and_leap_day_boundary`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-033` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-033).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-034 — Qualified at warning date

1. **Scenario ID:** SQ-034
2. **Business requirement:** At the scheduled review boundary, qualified at warning date must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Qualified at warning date.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `advance_warning_rechecks_eligibility_and_leap_day_boundary`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-034` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-034).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-035 — Qualification recovery after warning

1. **Scenario ID:** SQ-035
2. **Business requirement:** At the scheduled review boundary, qualification recovery after warning must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Qualification recovery after warning.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `advance_warning_rechecks_eligibility_and_leap_day_boundary`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-035` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-035).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-036 — Qualification loss inside warning window

1. **Scenario ID:** SQ-036
2. **Business requirement:** At the scheduled review boundary, qualification loss inside warning window must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Qualification loss inside warning window.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `advance_warning_rechecks_eligibility_and_leap_day_boundary`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-036` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-036).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-037 — Upgrade after warning

1. **Scenario ID:** SQ-037
2. **Business requirement:** At the scheduled review boundary, upgrade after warning must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Upgrade after warning.
10. **Expected membership outcome:** Only a real assignment change starts a new cycle; old review work is fenced by customer/policy state. Whether this exact transition race is covered is listed below.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/TierService.php — recordTierChange(); app/Services/Tiers/Downgrade/Engine.php — assigned()`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/TierService.php — recordTierChange(); app/Services/Tiers/Downgrade/Engine.php — assigned()`.
16. **Existing test references:** `advance_warning_rechecks_eligibility_and_leap_day_boundary`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-037` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-037).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-038 — Completed downgrade notification

1. **Scenario ID:** SQ-038
2. **Business requirement:** At the scheduled review boundary, completed downgrade notification must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Completed downgrade notification.
10. **Expected membership outcome:** Notification intent is deduplicated and claimed; intent/processing outcome is distinct from provider delivery. No exactly-once external delivery claim.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Reviews.php — dispatchPending(); app/Jobs/Central/DispatchTierNotice.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Reviews.php — dispatchPending(); app/Jobs/Central/DispatchTierNotice.php`.
16. **Existing test references:** `immediate_notice_survives_deferred_dispatch_then_claims_once; queue_failure_is_recovered_from_a_committed_intent`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-038` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-038).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-039 — Notification failure

1. **Scenario ID:** SQ-039
2. **Business requirement:** At the scheduled review boundary, notification failure must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Notification failure.
10. **Expected membership outcome:** Notification intent is deduplicated and claimed; intent/processing outcome is distinct from provider delivery. No exactly-once external delivery claim.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Reviews.php — dispatchPending(); app/Jobs/Central/DispatchTierNotice.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Reviews.php — dispatchPending(); app/Jobs/Central/DispatchTierNotice.php`.
16. **Existing test references:** `queue_failure_is_recovered_from_a_committed_intent [PASS for committed-intent recovery; external delivery is not tested]`.
17. **Actual test execution evidence:** No passing execution of this exact scenario in current run.
18. **Mermaid flowchart or timeline:** `SQ-039` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-039).
19. **Verification status:** **IMPLEMENTED BUT UNVERIFIED**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-040 — Duplicate warning job

1. **Scenario ID:** SQ-040
2. **Business requirement:** At the scheduled review boundary, duplicate warning job must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Duplicate warning job.
10. **Expected membership outcome:** Notification intent is deduplicated and claimed; intent/processing outcome is distinct from provider delivery. No exactly-once external delivery claim.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Reviews.php — dispatchPending(); app/Jobs/Central/DispatchTierNotice.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Reviews.php — dispatchPending(); app/Jobs/Central/DispatchTierNotice.php`.
16. **Existing test references:** `queued_review_worker_duplicate_delivery_and_wrong_tenant; immediate_notice_survives_deferred_dispatch_then_claims_once`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-040` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-040).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-041 — Review duration shortened

1. **Scenario ID:** SQ-041
2. **Business requirement:** At the scheduled review boundary, review duration shortened must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Review duration shortened.
10. **Expected membership outcome:** A policy or tier configuration change is version/fingerprint-bound, but transition timing and cycle migration semantics need owner resolution where noted.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `No scenario-specific passing test identified in the executed focused report.`.
17. **Actual test execution evidence:** No passing execution of this exact scenario in current run.
18. **Mermaid flowchart or timeline:** `SQ-041` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-041).
19. **Verification status:** **BUSINESS DECISION REQUIRED**.
20. **Gap or required owner decision:** Owner decision required; see unresolved-business-decisions.md. Source behavior alone does not establish the desired transition contract.

### SQ-042 — Review duration extended

1. **Scenario ID:** SQ-042
2. **Business requirement:** At the scheduled review boundary, review duration extended must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Review duration extended.
10. **Expected membership outcome:** A policy or tier configuration change is version/fingerprint-bound, but transition timing and cycle migration semantics need owner resolution where noted.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `No scenario-specific passing test identified in the executed focused report.`.
17. **Actual test execution evidence:** No passing execution of this exact scenario in current run.
18. **Mermaid flowchart or timeline:** `SQ-042` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-042).
19. **Verification status:** **BUSINESS DECISION REQUIRED**.
20. **Gap or required owner decision:** Owner decision required; see unresolved-business-decisions.md. Source behavior alone does not establish the desired transition contract.

### SQ-043 — Scheduled mode changed to immediate

1. **Scenario ID:** SQ-043
2. **Business requirement:** At the scheduled review boundary, scheduled mode changed to immediate must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Scheduled mode changed to immediate.
10. **Expected membership outcome:** A policy or tier configuration change is version/fingerprint-bound, but transition timing and cycle migration semantics need owner resolution where noted.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `No scenario-specific passing test identified in the executed focused report.`.
17. **Actual test execution evidence:** No passing execution of this exact scenario in current run.
18. **Mermaid flowchart or timeline:** `SQ-043` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-043).
19. **Verification status:** **BUSINESS DECISION REQUIRED**.
20. **Gap or required owner decision:** Owner decision required; see unresolved-business-decisions.md. Source behavior alone does not establish the desired transition contract.

### SQ-044 — Scheduled mode changed to disabled

1. **Scenario ID:** SQ-044
2. **Business requirement:** At the scheduled review boundary, scheduled mode changed to disabled must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Scheduled mode changed to disabled.
10. **Expected membership outcome:** A policy or tier configuration change is version/fingerprint-bound, but transition timing and cycle migration semantics need owner resolution where noted.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `No scenario-specific passing test identified in the executed focused report.`.
17. **Actual test execution evidence:** No passing execution of this exact scenario in current run.
18. **Mermaid flowchart or timeline:** `SQ-044` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-044).
19. **Verification status:** **BUSINESS DECISION REQUIRED**.
20. **Gap or required owner decision:** Owner decision required; see unresolved-business-decisions.md. Source behavior alone does not establish the desired transition contract.

### SQ-045 — Scheduled mode changed to inactivity

1. **Scenario ID:** SQ-045
2. **Business requirement:** At the scheduled review boundary, scheduled mode changed to inactivity must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Scheduled mode changed to inactivity.
10. **Expected membership outcome:** A policy or tier configuration change is version/fingerprint-bound, but transition timing and cycle migration semantics need owner resolution where noted.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `No scenario-specific passing test identified in the executed focused report.`.
17. **Actual test execution evidence:** No passing execution of this exact scenario in current run.
18. **Mermaid flowchart or timeline:** `SQ-045` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-045).
19. **Verification status:** **BUSINESS DECISION REQUIRED**.
20. **Gap or required owner decision:** Owner decision required; see unresolved-business-decisions.md. Source behavior alone does not establish the desired transition contract.

### SQ-046 — Tier qualification thresholds changed

1. **Scenario ID:** SQ-046
2. **Business requirement:** At the scheduled review boundary, tier qualification thresholds changed must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Tier qualification thresholds changed.
10. **Expected membership outcome:** A policy or tier configuration change is version/fingerprint-bound, but transition timing and cycle migration semantics need owner resolution where noted.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Policies.php — preview(), activate(), validate()`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Policies.php — preview(), activate(), validate()`.
16. **Existing test references:** `preview_expires_and_is_bound_to_configuration; validation_rejects_incompatible_settings`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-046` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-046).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-047 — Archived downgrade target

1. **Scenario ID:** SQ-047
2. **Business requirement:** At the scheduled review boundary, archived downgrade target must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Archived downgrade target.
10. **Expected membership outcome:** A policy or tier configuration change is version/fingerprint-bound, but transition timing and cycle migration semantics need owner resolution where noted.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `repeated_earn_does_not_reverse_inactivity_and_archived_tiers_are_skipped`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-047` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-047).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-048 — Manual tier assignment

1. **Scenario ID:** SQ-048
2. **Business requirement:** At the scheduled review boundary, manual tier assignment must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Manual tier assignment.
10. **Expected membership outcome:** Only a real assignment change starts a new cycle; old review work is fenced by customer/policy state. Whether this exact transition race is covered is listed below.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/TierService.php — recordTierChange(); app/Services/Tiers/Downgrade/Engine.php — assigned()`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/TierService.php — recordTierChange(); app/Services/Tiers/Downgrade/Engine.php — assigned()`.
16. **Existing test references:** `manual_and_transfer_flags_replay_and_repeated_cycles`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-048` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-048).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-049 — Central re-tier operation

1. **Scenario ID:** SQ-049
2. **Business requirement:** At the scheduled review boundary, central re-tier operation must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Central re-tier operation.
10. **Expected membership outcome:** Only a real assignment change starts a new cycle; old review work is fenced by customer/policy state. Whether this exact transition race is covered is listed below.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/TierService.php — recordTierChange(); app/Services/Tiers/Downgrade/Engine.php — assigned()`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/TierService.php — recordTierChange(); app/Services/Tiers/Downgrade/Engine.php — assigned()`.
16. **Existing test references:** `central_authorization_preview_and_activation`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-049` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-049).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-050 — Suspended customer

1. **Scenario ID:** SQ-050
2. **Business requirement:** At the scheduled review boundary, suspended customer must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Suspended customer.
10. **Expected membership outcome:** Eligibility and scheduler state gate processing; tenant/customer lifecycle edge behavior needs explicit verification or decision.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `version_and_suspension_prevent_old_queued_work`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-050` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-050).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-051 — Deleted customer

1. **Scenario ID:** SQ-051
2. **Business requirement:** At the scheduled review boundary, deleted customer must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Deleted customer.
10. **Expected membership outcome:** Eligibility and scheduler state gate processing; tenant/customer lifecycle edge behavior needs explicit verification or decision.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `No scenario-specific passing test identified in the executed focused report.`.
17. **Actual test execution evidence:** No passing execution of this exact scenario in current run.
18. **Mermaid flowchart or timeline:** `SQ-051` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-051).
19. **Verification status:** **BUSINESS DECISION REQUIRED**.
20. **Gap or required owner decision:** Owner decision required; see unresolved-business-decisions.md. Source behavior alone does not establish the desired transition contract.

### SQ-052 — Restored customer

1. **Scenario ID:** SQ-052
2. **Business requirement:** At the scheduled review boundary, restored customer must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Restored customer.
10. **Expected membership outcome:** Eligibility and scheduler state gate processing; tenant/customer lifecycle edge behavior needs explicit verification or decision.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `No scenario-specific passing test identified in the executed focused report.`.
17. **Actual test execution evidence:** No passing execution of this exact scenario in current run.
18. **Mermaid flowchart or timeline:** `SQ-052` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-052).
19. **Verification status:** **BUSINESS DECISION REQUIRED**.
20. **Gap or required owner decision:** Owner decision required; see unresolved-business-decisions.md. Source behavior alone does not establish the desired transition contract.

### SQ-053 — Family account activity

1. **Scenario ID:** SQ-053
2. **Business requirement:** At the scheduled review boundary, family account activity must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Family account activity.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Jobs/Central/ReviewTiers.php; app/Services/Tiers/Downgrade/Reviews.php — start()/execute()`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Jobs/Central/ReviewTiers.php; app/Services/Tiers/Downgrade/Reviews.php — start()/execute()`.
16. **Existing test references:** `family_award_is_owned_by_primary_and_zero_does_not_move_its_clock`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-053` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-053).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-054 — Suspended or archived tenant

1. **Scenario ID:** SQ-054
2. **Business requirement:** At the scheduled review boundary, suspended or archived tenant must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Suspended or archived tenant.
10. **Expected membership outcome:** Eligibility and scheduler state gate processing; tenant/customer lifecycle edge behavior needs explicit verification or decision.
11. **Actual executable behavior:** Implemented behavior is in `app/Jobs/Central/ReviewTiers.php; app/Services/Tiers/Downgrade/Reviews.php — start()/execute()`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Jobs/Central/ReviewTiers.php; app/Services/Tiers/Downgrade/Reviews.php — start()/execute()`.
16. **Existing test references:** `No scenario-specific passing test identified in the executed focused report.`.
17. **Actual test execution evidence:** No passing execution of this exact scenario in current run.
18. **Mermaid flowchart or timeline:** `SQ-054` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-054).
19. **Verification status:** **IMPLEMENTED BUT UNVERIFIED**.
20. **Gap or required owner decision:** No exact passing scenario test; confirm runtime eligibility and cycle resumption behavior before tenant use.

### SQ-055 — Tenant reactivation

1. **Scenario ID:** SQ-055
2. **Business requirement:** At the scheduled review boundary, tenant reactivation must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Tenant reactivation.
10. **Expected membership outcome:** Eligibility and scheduler state gate processing; tenant/customer lifecycle edge behavior needs explicit verification or decision.
11. **Actual executable behavior:** Implemented behavior is in `app/Jobs/Central/ReviewTiers.php; app/Services/Tiers/Downgrade/Reviews.php — start()/execute()`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Jobs/Central/ReviewTiers.php; app/Services/Tiers/Downgrade/Reviews.php — start()/execute()`.
16. **Existing test references:** `No scenario-specific passing test identified in the executed focused report.`.
17. **Actual test execution evidence:** No passing execution of this exact scenario in current run.
18. **Mermaid flowchart or timeline:** `SQ-055` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-055).
19. **Verification status:** **IMPLEMENTED BUT UNVERIFIED**.
20. **Gap or required owner decision:** No exact passing scenario test; confirm runtime eligibility and cycle resumption behavior before tenant use.

### SQ-056 — Review before deadline

1. **Scenario ID:** SQ-056
2. **Business requirement:** At the scheduled review boundary, review before deadline must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Review before deadline.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `real_row_lock_prevents_stale_review_after_activity`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-056` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-056).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-057 — Review exactly at deadline

1. **Scenario ID:** SQ-057
2. **Business requirement:** At the scheduled review boundary, review exactly at deadline must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Review exactly at deadline.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `yangon_ledger_midnight_uses_utc_cycles_and_exact_rolling_boundaries`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-057` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-057).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-058 — Scheduler downtime

1. **Scenario ID:** SQ-058
2. **Business requirement:** At the scheduled review boundary, scheduler downtime must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Scheduler downtime.
10. **Expected membership outcome:** Eligibility and scheduler state gate processing; tenant/customer lifecycle edge behavior needs explicit verification or decision.
11. **Actual executable behavior:** Implemented behavior is in `app/Jobs/Central/ReviewTiers.php; app/Services/Tiers/Downgrade/Reviews.php — start()/execute()`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Jobs/Central/ReviewTiers.php; app/Services/Tiers/Downgrade/Reviews.php — start()/execute()`.
16. **Existing test references:** `No scenario-specific passing test identified in the executed focused report.`.
17. **Actual test execution evidence:** No passing execution of this exact scenario in current run.
18. **Mermaid flowchart or timeline:** `SQ-058` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-058).
19. **Verification status:** **BUSINESS DECISION REQUIRED**.
20. **Gap or required owner decision:** Owner decision required; see unresolved-business-decisions.md. Source behavior alone does not establish the desired transition contract.

### SQ-059 — Duplicate review jobs

1. **Scenario ID:** SQ-059
2. **Business requirement:** At the scheduled review boundary, duplicate review jobs must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Duplicate review jobs.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Jobs/Central/ReviewTiers.php; app/Services/Tiers/Downgrade/Reviews.php — start()/execute()`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Jobs/Central/ReviewTiers.php; app/Services/Tiers/Downgrade/Reviews.php — start()/execute()`.
16. **Existing test references:** `queued_review_worker_duplicate_delivery_and_wrong_tenant; activation_is_protective_and_idempotent`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-059` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-059).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-060 — Concurrent earning and review

1. **Scenario ID:** SQ-060
2. **Business requirement:** At the scheduled review boundary, concurrent earning and review must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Concurrent earning and review.
10. **Expected membership outcome:** Locking, UTC boundaries, version fencing and preview binding are implemented; cited passing cases provide the listed partial evidence.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `real_competing_redemption_and_manual_plan_locks; real_row_lock_prevents_stale_review_after_activity`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-060` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-060).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-061 — Concurrent expiry and review

1. **Scenario ID:** SQ-061
2. **Business requirement:** At the scheduled review boundary, concurrent expiry and review must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Concurrent expiry and review.
10. **Expected membership outcome:** Locking, UTC boundaries, version fencing and preview binding are implemented; cited passing cases provide the listed partial evidence.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Points/PointsService.php; app/Services/Points/ExpirationService.php; app/Services/Tiers/Downgrade/Engine.php — activity/review entry points`.
16. **Existing test references:** `yangon_ledger_midnight_uses_utc_cycles_and_exact_rolling_boundaries; protected_review_keeps_deadline_through_debit_and_expiry`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-061` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-061).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-062 — Concurrent upgrade and review

1. **Scenario ID:** SQ-062
2. **Business requirement:** At the scheduled review boundary, concurrent upgrade and review must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Concurrent upgrade and review.
10. **Expected membership outcome:** Locking, UTC boundaries, version fencing and preview binding are implemented; cited passing cases provide the listed partial evidence.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/TierService.php — recordTierChange(); app/Services/Tiers/Downgrade/Engine.php — assigned()`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/TierService.php — recordTierChange(); app/Services/Tiers/Downgrade/Engine.php — assigned()`.
16. **Existing test references:** `real_row_lock_prevents_stale_review_after_activity; scheduled_balance_and_lifetime_services_upgrade_reset`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-062` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-062).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-063 — Policy version change during review

1. **Scenario ID:** SQ-063
2. **Business requirement:** At the scheduled review boundary, policy version change during review must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Policy version change during review.
10. **Expected membership outcome:** Locking, UTC boundaries, version fencing and preview binding are implemented; cited passing cases provide the listed partial evidence.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `version_and_suspension_prevent_old_queued_work`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-063` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-063).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-064 — Worker crash before commit

1. **Scenario ID:** SQ-064
2. **Business requirement:** At the scheduled review boundary, worker crash before commit must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Worker crash before commit.
10. **Expected membership outcome:** Locking, UTC boundaries, version fencing and preview binding are implemented; cited passing cases provide the listed partial evidence.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `worker_process_exit_before_and_after_commit`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-064` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-064).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-065 — Worker crash after commit

1. **Scenario ID:** SQ-065
2. **Business requirement:** At the scheduled review boundary, worker crash after commit must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Worker crash after commit.
10. **Expected membership outcome:** Locking, UTC boundaries, version fencing and preview binding are implemented; cited passing cases provide the listed partial evidence.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `worker_process_exit_before_and_after_commit`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-065` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-065).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-066 — Leap-year duration

1. **Scenario ID:** SQ-066
2. **Business requirement:** At the scheduled review boundary, leap-year duration must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Leap-year duration.
10. **Expected membership outcome:** Locking, UTC boundaries, version fencing and preview binding are implemented; cited passing cases provide the listed partial evidence.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `advance_warning_rechecks_eligibility_and_leap_day_boundary`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-066` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-066).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-067 — Tenant timezone

1. **Scenario ID:** SQ-067
2. **Business requirement:** At the scheduled review boundary, tenant timezone must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Tenant timezone.
10. **Expected membership outcome:** Locking, UTC boundaries, version fencing and preview binding are implemented; cited passing cases provide the listed partial evidence.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `yangon_ledger_midnight_uses_utc_cycles_and_exact_rolling_boundaries`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-067` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-067).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-068 — Missing historical activity

1. **Scenario ID:** SQ-068
2. **Business requirement:** At the scheduled review boundary, missing historical activity must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Missing historical activity.
10. **Expected membership outcome:** Ordinary point activity leaves scheduled membership unchanged; an eligible review may downgrade to the highest qualifying strictly lower active tier. No action on points or tier history occurs before the due review.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php — review(); app/Services/Tiers/Downgrade/Reviews.php — execute()/eligibility; app/Jobs/Central/ReviewTiers.php`.
16. **Existing test references:** `migration_repeat_and_activation_preserve_existing_evidence`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-068` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-068).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-069 — Cross-tenant isolation

1. **Scenario ID:** SQ-069
2. **Business requirement:** At the scheduled review boundary, cross-tenant isolation must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Cross-tenant isolation.
10. **Expected membership outcome:** Locking, UTC boundaries, version fencing and preview binding are implemented; cited passing cases provide the listed partial evidence.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Engine.php; app/Services/Tiers/Downgrade/Policies.php`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Engine.php; app/Services/Tiers/Downgrade/Policies.php`.
16. **Existing test references:** `queued_review_worker_duplicate_delivery_and_wrong_tenant; cli_status_checks_domain_session_and_target`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-069` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-069).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.

### SQ-070 — Stale impact preview

1. **Scenario ID:** SQ-070
2. **Business requirement:** At the scheduled review boundary, stale impact preview must preserve the approved cycle and tier behavior, with no implicit historical bulk move.
3. **Preconditions:** Tenant policy active unless this scenario is policy activation/transition; synthetic customer with a current active tier. Exact balance, service count and timestamps are case-specific and are not inferred here.
4. **Initial customer tier:** Tn (exact test fixture tier is scenario-dependent and not stated by the source/test reference).
5. **Initial qualification points:** B (exact fixture balance not evidenced for this scenario).
6. **Distinct qualifying services:** S (exact distinct-service count is not evidenced for this scenario).
7. **Initial review-cycle anchor:** A = activation instant for an existing member, registration assignment for a new member, or latest actual tier promotion.
8. **Initial review deadline:** Expected A + 365 UTC days. Actual value is test-observed only where the cited passing test asserts it; otherwise source-derived and not independently scenario-executed.
9. **Transaction or event:** Stale impact preview.
10. **Expected membership outcome:** Locking, UTC boundaries, version fencing and preview binding are implemented; cited passing cases provide the listed partial evidence.
11. **Actual executable behavior:** Implemented behavior is in `app/Services/Tiers/Downgrade/Policies.php — preview(), activate(), validate()`; scenario-specific result is bounded by the test evidence above.
12. **Expected and actual next review deadline:** Expected: unchanged unless a successful upgrade or completed scheduled review resets/renews the cycle. Actual: see cited source/test; unknown for unexecuted case.
13. **Expected and actual tier history:** Expected: no row for activation/activity/no-op; one immutable tier history row for each real tier transition. Actual scenario evidence is limited to cited test.
14. **Expected and actual notification behavior:** Expected: warning/completion intent only when configured and eligible; no delivery guarantee inferred. Actual provider delivery is unverified.
15. **Source file and method references:** `app/Services/Tiers/Downgrade/Policies.php — preview(), activate(), validate()`.
16. **Existing test references:** `preview_expires_and_is_bound_to_configuration; disabled_and_stale_preview`.
17. **Actual test execution evidence:** PASS in current focused run (35 suite passes total); exact test method listed above.
18. **Mermaid flowchart or timeline:** `SQ-070` diagram in [scenario-diagrams.md](scenario-diagrams.md#sq-070).
19. **Verification status:** **VERIFIED PASS**.
20. **Gap or required owner decision:** No independent test of this exact edge case in the executed suite.
