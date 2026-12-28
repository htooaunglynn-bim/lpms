# Backend execution ledger · 2026-12-23

Baseline pre-develop 219e439d8c87b2472372d8a5240f1d0629a9fd83, equal to the local origin/pre-develop reference. Started clean. The [manifest](changed-files.csv) lists the uncommitted candidate. No fetch or dependency update was needed.

## Provenance

Composer 2.11.4 and host PHP 8.4.29. composer validate --no-check-publish passed. The existing vendor contained 212 packages with 58 differences by name, version or reference against 220 locked packages. It was left untouched. The retained Phase 16 recovery vendor matched 220 including source and distribution references. The harness repeated lock verification before executing PHP. Locked versions include Laravel 12.77.0, Pest 3.8.6, PHPUnit 11.5.50, Pint 1.33.0 and Scramble 0.13.55.

composer audit --locked --format=json reported two advisories and no abandoned packages. league/commonmark 2.10.15 has medium PKSA-pfdn-kcbw-n4m7 concerning Markdown limits. predis/predis 2.4.1 has low PKSA-b567-hr8h-6y87 concerning MONITOR parsing. Security review and dependency remediation remain open. No waiver.

## Reproduction

Used the retained Phase 16 integration harness derived from scripts/phase16-verify.sh. The historical pinlon-php-browser:8.4 image was unavailable. The retained compose variant uses local sail-8.5/app PHP 8.5.13, isolated MySQL 8.4 and private Redis. Each run created a new random project and SQL prefix. Tests used fake providers. The temporary copy included the canonical YAML in the snapshot and scoped Pint to affected files. Short focused passes omitted repeated exports. Serve mode ran the existing smoke, isolated workers and a private loopback bridge.

Commands below use local names for the retained harness, exact vendor and compose file. Run inside the authorized private harness only. The stock script alone does not supply these temporary adaptations.

```sh
QA_COMPOSE_FILE="$compose" bash "$harness" --vendor "$locked_vendor" full
QA_COMPOSE_FILE="$compose" bash "$harness" --vendor "$locked_vendor" focused \
  tests/Feature/Api/V1/aryu/TierDowngradeTest.php tests/Feature/TierPolicyMigrationTest.php \
  tests/Feature/Api/V1/aryu/WalletTest.php tests/Feature/OpenApi/ApiDocsGroupingTest.php
QA_READY_DIR="$private_ready" QA_COMPOSE_FILE="$compose" bash "$harness" --vendor "$locked_vendor" serve
php -d variables_order=EGPCS -d memory_limit=512M artisan scramble:export --path=/qa/results/openapi.json
env QUEUE_CONNECTION=sync php -d variables_order=EGPCS -d memory_limit=512M phase16/export-tenant-openapi.php
php "$locked_vendor/bin/pint" --test --no-cache $(cat "$phpfiles")
xargs -n1 php -l < "$phpfiles"
git diff --check
```

## Results by snapshot

- Initial focused 39 tests, 373 assertions passed. Formatting findings were corrected. A separate Tier and OpenAPI run passed 68 tests and 4,096 assertions before a test file formatting finding. Subsequent focused runs passed Pint.
- The notifier failure regression initially failed with one error and a risky test. Form-request attributes did not reach middleware. Marking the original request unchanged fixed preparation and replay. Tier, migration and wallet then passed 68 tests and 727 assertions, increasing to 731 with the explicit competing Artisan assertion. No skips. [Concurrency and exits](concurrency-evidence.md) include independent processes and real MySQL.
- Three isolated HTTP environments completed the base smoke. The third smoke recorded 122 checks with no failures. [Vue and HTTP scenarios](../../../loyalty-central-dashboard/reports/tier-downgrade-reconciliation/api-integration-evidence.md) add independent actors, discarded response, real rollback and role denials. Each used its own disposable project. The first two preceded middleware correction. The third preceded request-class extraction.
- Central and tenant-schema CLI exports each contained 418 paths with 12 Tier operations. There were 162 and 234 warnings respectively. The tenant-schema CLI generates a complete document under initialized tenancy. It does not simulate host-specific route filtering. Despite a correct manual YAML and runtime 422, the generated PUT schema omitted operation_id. A dedicated activation request and generated-contract assertions address that omission.
- Final focused Pest with the separate activation request passed 82 tests and 3,391 assertions in 548.54 seconds. Zero failures, errors or skips. TierDowngradeTest 41/410, TierPolicyMigrationTest 3/29, WalletTest 24/292 and ApiDocsGroupingTest 14/2,660. These are overlapping snapshots. Do not sum them. Both isolated Pint and the host no-cache check passed all 13 PHP files. PHP syntax passed all 13. The generated schema assertion requires fingerprint and operation_id for PUT while excluding operation_id from preparation.
- A fourth fresh HTTP environment used the final request class and passed all 122 smoke checks plus the complete Vue and direct API flow. The separate field checks confirmed tenant identity, authorization arrays, pagination and no populated data on 13 denials. No raw auth or customer values are in the evidence CSV.

## Full Pest and final reconciliation

The full run started before the final guard hardening, middleware correction, request extraction and additional regression checks. JUnit recorded 2,117 tests, 2,102 passes, 14,595 assertions, 0 failures, 0 errors and 15 explicit skips. Elapsed 49m38.637s. PHPUnit reported 68 deprecations. Five PointPaymentTest cases and ten PosScanListTest cases explicitly skip disabled mobile routes. No tests were removed to make the run pass.

The earlier full harness exited 1 after Pest because Pint flagged ActivationOperations.php and TierDowngradeTest.php. The final focused harness exited 0, including all 13 files in Pint and both CLI exports. The full run and the focused run are separate evidence. The full suite was not rerun after the corrections.

Compared source.sha256 from each isolated snapshot with current PHP file hashes. The earlier full copy differs in ActivationOperations, TierDowngradeController, TierPolicyRequest, TierDowngradeTest, TierPolicyMigrationTest and ApiDocsGroupingTest and lacks ActivateTierPolicyRequest. All 13 current PHP hashes match the final focused and fourth HTTP snapshots. The harness copied the canonical YAML after generating source.sha256. Its working-tree hash appears in the file manifest.

The final exports completed with 162 Central and 234 tenant-schema warnings. Direct inspection of the fourth HTTP stack's CLI export confirmed PUT requires policy, fingerprint, reason and a UUID operation_id. Preparation requires the first three only. Reconciliation requires a reason. Schema presence does not establish every HTTP response branch.

Cleanup logs confirm removal of the private network and three temporary volumes per run, with five disposable containers per HTTP project and three per Pest project, including the preliminary failed test run. No shared service or persistent volume was removed.
