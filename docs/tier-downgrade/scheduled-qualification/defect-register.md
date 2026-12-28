# Defect register

| ID | Severity | Finding | Evidence | Status / next action |
|---|---|---|---|---|
| SQ-ENV-01 | Blocker | Current local `vendor` is missing `Cknow\Money\Money`; three focused wallet tests fail before product assertions. The package is also absent from `composer.lock`. | Current focused run; `composer show cknow/money` reports package not found. | Resolve dependency provenance/lock mismatch with backend owner. Do not silently install or alter dependencies in this verification. |
| SQ-ENV-02 | Blocker | Installed Pest v3.8.6 rejects `--stop-when-empty-for`, so `TierPolicyMigrationTest` fails before body. | Current focused run. | Align local test dependencies or adjust approved runner after owner review; rerun migration test. |
| SQ-OPS-01 | Review item | Notification crash can strand `processing`; `unknown` is not auto-retried. | `Reviews::dispatchPending`; fake queue tests. | Decide operator reconciliation path; do not blindly retry. |
| SQ-COV-01 | Coverage gap | The 70 scenarios are not each independently asserted; today’s focused suite has 35 passes and 4 environment failures. | Inventory and test report. | Add/reuse tests for every marked unverified scenario, particularly threshold equality, transition semantics, lifecycle and scheduler outage. |
| SQ-FE-01 | Integration gap | V2 frontend compatibility has not been exercised against current API responses. | Contract docs reviewed only. | Run contract-level frontend integration review before tenant activation. |

No product behavior was observed to fail in the four failed test executions; all failed before relevant product assertions due test environment/dependency conditions.
