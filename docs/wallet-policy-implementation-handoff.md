# Hospital wallet policy handoff · 2026-12-28

**VERIFICATION FAILED** for targeted PHPStan on feature/unified-wallet-policy, based on pre-develop 6405ce7. The owner authorized WP-01 through WP-10 continuously for this backend only. Preserve the uncommitted working tree including untracked files. No commit, push, deployment, remote contact, full suites, E2E or shared data changes.

WP-01 recovered the AR-01–09 baseline and existing Phase 2 edits. WP-02–09 implemented. WP-10 targeted verification executed and human instructions prepared. Release remains blocked. No tenant migration applied by this recovery. The AR record reports 26 historical PHPStan diagnostics in six files. Do not infer current results from those counts.

## Approved behavior

New hospital installations use expiry 365, redemption 100 and earning unit 10000. Preserve existing effective rates, UUIDs, tier multipliers, minimum invoice, FIFO, expiry, corrections and reviewer separation. Earn floor(eligible cash × effective tier multiplier / earning unit) once. Top-ups earn zero. Keep the three unavailable extensions disabled. No historical replay or reconciliation.

## Operations

Use the [scoped operator guide](wallet-policy-uat.md) only under human change control. Preview before migration. Stop on conflicts, changed evidence or custom formulas. Retain original setting identities and evidence. Disable access and revoke only newly assigned grants for rollback. Never downgrade binaries without proving rate equivalence. Deployed consumer support remains unconfirmed, so retain read-only aliases.

## Recovered files and checks

- WP-02–04 reviewed in app/Services/Wallet/WalletPolicy.php, config/wallet.php, app/Console/Commands/WalletPolicyCommand.php, app/Services/Central/Tenant{Provisioning,Template}Service.php, config/central-templates.php and database/seeders/SettingsSeeder.php.
- WP-05–06 use app/Support/Features/TenantFeatures.php, config/tenant-features.php, PermissionsSeeder, WalletPolicySettings, Staff SettingController and UpdateSettingsRequest, Central TenantConfigService and ValidatesSettingValue.
- WP-07–08 use PointsService, FormulaEvaluator, WalletService, both wallet controllers, WalletTransactionResource and app/Support/OpenApi/Wallet*Docs.php. Read the [Staff examples](api-contract/aryu-frontend.md#points-and-wallet-policy), [mobile history](api-contract/aryu-mobile.md) and [provisioning guide](architecture.md#wallet-provisioning-and-existing-installations).
- WP-09–10 include fractional denominator fallback, misplaced input rejection and optional original rates on scoped customer receipts. See final results below. Initial syntax passed 33 files. Fixed the initial Pint spacing failure in WalletPolicyMigrationTest. Initial PHPStan reported 68 diagnostics on unchanged lines.

## Reproduce the selected checks

Bash from the backend root with GNU sed. First verify the pinned project, provider isolation, grants and cleanup as in [local development](local-development.md). The in-memory runner adds explicit overrides because container environment variables can supersede phpunit.xml. Do not overlap runs.

```bash
export COMPOSE_PROJECT_NAME=bim-lpms COMPOSE_ENV_FILES=docker/local-demo.env SAIL_FILES=compose.yaml:compose.local.yaml APP_SERVICE=laravel.test
bash -c "$(sed '/^    -e APP_ENV=testing /i\    -e CACHE_STORE=array -e SESSION_DRIVER=array -e MAIL_MAILER=array -e QUEUE_CONNECTION=sync -e FILESYSTEM_DISK=local -e SMS_ENABLED=false -e FCM_PUSH_ENABLED=false -e BROADCAST_CONNECTION=null -e REDIS_PREFIX="${test_prefix}redis_" -e APP_URL=http://test.loyalty.local -e APP_DOMAIN=test.loyalty.local -e CENTRAL_DOMAIN=test.loyalty.local -e LOG_CHANNEL=single \\' scripts/pest-isolated.sh)" scripts/pest-isolated.sh --compact tests/Feature/Api/V1/aryu/{WalletPolicyMigrationTest,WalletPolicySettingsTest,WalletTest,WalletExtensionTest}.php tests/Feature/Api/Central/{TenantConfigTest,TenantCreateTemplateTest,TenantFeatureTest}.php tests/Feature/OpenApi/ApiDocsGroupingTest.php --filter='Wallet(PolicyMigration|PolicySettings|Extension)?Test::|TenantCreateTemplateTest::|Tenant(Config|Feature)Test::test_.*(wallet|template|standard_provisioning_defaults)|ApiDocsGroupingTest::test_.*(wallet|group)'
mapfile -t files < <({ git diff --name-only HEAD; git ls-files --others --exclude-standard; } | grep '\.php$')
./vendor/bin/sail php -l "${files[@]}"
./vendor/bin/sail pint --test "${files[@]}"
./vendor/bin/sail php ./vendor/bin/phpstan analyse --memory-limit=1G --no-progress --error-format=json "${files[@]}"
git diff --check
```

## Legacy redemption key inventory

Search backend sources, tests, documentation and progress for `point_value_mmk`. Retain only the following uses.

| Location | Reason |
|---|---|
| WalletPolicy | Detect, validate and rename existing rows, including an equal retired duplicate |
| UpdateSettingsRequest | Reject a misplaced legacy field |
| WalletService, WalletTransactionResource and CustomerWalletController | Read-only alias of the current balance rate or the original receipt snapshot respectively |
| WalletDocs and docs/api-documentation.yaml | Deprecated read-only contract |
| docs/api-contract/{aryu-frontend,aryu-mobile,endpoints}.md | Consumer migration instructions and response examples |
| docs/wallet-policy-uat.md, this handoff and progress.md | Inventory, recovery and historical AR evidence |
| TenantConfigTest, WalletPolicyMigrationTest, WalletPolicySettingsTest, WalletTest and ApiDocsGroupingTest | Negative writes, legacy conversion, historical responses and deprecation assertions |

No active editable legacy rate. Do not remove the aliases until deployed consumer support is established.

## Static verification evidence

Final syntax and Pint passed all 34 PHP files. Central contract checks passed on four operations. Seven human-run shell blocks and three PHP snippets passed syntax only. Targeted PHPStan exited 1 with 68 findings. Static analysis of the corresponding 28 tracked PHP source samples from 6405ce7 in the same local dependency environment returned 69 findings. All 68 current messages matched by file, source line text and message with multiplicity. No new findings identified. This comparison uses current dependencies and bootstrap, not an independent historical environment. The first sample invocation used an invalid container path and was corrected to a relative path.

| File | Existing findings |
|---|---:|
| WalletTransactionResource.php | 4 |
| TenantProvisioningService.php | 10 |
| WalletDocs.php | 1 |
| PermissionsSeeder.php | 2 |
| scripts/phase16/http-smoke.php | 23 |
| TenantConfigTest.php | 5 |
| WalletExtensionTest.php | 1 |
| WalletTest.php | 22 |

## Final targeted evidence and next safe action

The first selection above originally omitted standard_provisioning_defaults and preceded the two additional regressions. It returned 56 passed and four OpenAPI parser errors (884 assertions). PHP source changed during the run. The exact follow-up selection below passed 22/22 (2,510 assertions), including the four failed cases, the new regressions, the receipt round trip and provisioning defaults. No skips reported. Do not add the two run totals. The selections overlap. No outstanding targeted Pest failure. The six optional receipt fields also match the transaction schema in the YAML snapshot. Syntax, Pint and the PHPStan comparison were repeated on the four receipt follow-up files, with 23/23 existing diagnostics matched.

```bash
export COMPOSE_PROJECT_NAME=bim-lpms COMPOSE_ENV_FILES=docker/local-demo.env SAIL_FILES=compose.yaml:compose.local.yaml APP_SERVICE=laravel.test
bash -c "$(sed '/^    -e APP_ENV=testing /i\    -e CACHE_STORE=array -e SESSION_DRIVER=array -e MAIL_MAILER=array -e QUEUE_CONNECTION=sync -e FILESYSTEM_DISK=local -e SMS_ENABLED=false -e FCM_PUSH_ENABLED=false -e BROADCAST_CONNECTION=null -e REDIS_PREFIX="${test_prefix}redis_" -e APP_URL=http://test.loyalty.local -e APP_DOMAIN=test.loyalty.local -e CENTRAL_DOMAIN=test.loyalty.local -e LOG_CHANNEL=single \\' scripts/pest-isolated.sh)" scripts/pest-isolated.sh --compact tests/Feature/OpenApi/ApiDocsGroupingTest.php tests/Feature/Api/V1/aryu/{WalletPolicyMigrationTest,WalletPolicySettingsTest,WalletTest,WalletExtensionTest}.php tests/Feature/Api/Central/TenantFeatureTest.php --filter='ApiDocsGroupingTest::test_.*(wallet|group)|WalletPolicy(Migration|Settings)Test::|test_standard_payment_uses_the_cash_formula_once|test_reporting_and_receipts_are_scoped|test_standard_provisioning_defaults_are_preserved'
```

**Next safe action** is human review of the existing PHPStan blockers and the uncommitted files. Keep release blocked until the required static check is resolved. No human-run UAT evidence, deployed-client confirmation, full suite or E2E evidence is claimed. No schema DDL is required. The only data migrations exercised here were in isolated synthetic test schemas. Preserve the existing tenant inventory and historical ledgers.
