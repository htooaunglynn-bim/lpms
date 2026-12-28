# Phase 16 — Backend baseline verification

Assessment date: 2026-12-20 (Asia/Yangon). Source revision: `b5f4bf009c718a69dd810fd1895baaf8a27d09fc`. No application source was changed to make baseline checks pass.

This report preserves the pre-remediation baseline. The current exact-lock
security and regression results are in the final section of
[implementation readiness](implementation-readiness.md) and the
[dependency remediation report](dependency-security-remediation-plan.md).

## Results

| Check | Command/environment | Result |
| --- | --- | --- |
| Historical Stage 0 Pest | `scripts/pest-isolated.sh --compact --colors=never`, isolated Stage 0 MySQL 8.4.13, PHP 8.4.27 with pre-existing vendor tree | **1,919 passed, 41 failed, 21 skipped; 10,570 assertions; 672.26s.** Preserve this failed result. Root cause was vendor metadata drift against the lockfile; exact Stage 0 failure-family details are in [baseline failure inventory](baseline-failure-inventory.md). |
| Corrected full Pest | Exact locked 217-package install in fresh sanitized copy; `scripts/pest-isolated.sh --compact --colors=never --cache-directory=/tmp/lpms-stage0-cache --log-junit=/tmp/lpms-stage0-results/full-pest.xml`; isolated MySQL 8.4.13, PHP 8.4.27 | **1,981 total; 1,960 passed, 21 skipped, 0 failed, 0 errors; 11,808 assertions; 738.27s.** JUnit root suite records 1,981 tests, 11,808 assertions and 21 skips. This matches the expected 1,981 total. The complete XML and output log are retained in private `/private/tmp/lpms-phase16-recovery-20261220/results/`. |
| Dependency-focused regression | Wallet, customer identity, image upload sanitizer, Vigilance removal and OpenAPI classes | **Passed, 62 tests, 3,615 assertions, 0 failures, 0 skips.** |
| Pint | `./vendor/bin/pint --test` on exact-locked isolated project copy | **Passed, 1,034 files.** |
| PHP syntax | `find app routes database tests -type f -name '*.php' -print0 | xargs -0 -n1 php -l` on PHP 8.4.27 | **Passed, 994 PHP files.** |
| API documentation | `scripts/pest-isolated.sh ... tests/Feature/OpenApi/ApiDocsGroupingTest.php` as part of focused regression | **Passed, 12 tests, 2,366 assertions.** |
| Composer audit | `composer audit --locked --no-dev` with Composer 2.11.4 and isolated temporary Composer cache | **182 advisories across 33 production packages:** 3 critical, 31 high, 98 medium, 28 low, 22 unspecified. Command returned 1 because advisories were found. The all-dependencies audit found 188 advisories across 35 packages. High/critical production exposure includes Laravel Framework 12.56.0, Symfony HttpFoundation/HttpKernel/Mime/Cache, Filament, Guzzle, CommonMark, Scramble, JMESPath and Tiptap PHP. See `security-hardening-plan.md`; audit JSON remains in private temporary storage. |
| Git/source integrity | `git diff --check`; application source tracked changes | `git diff --check` passed after documentation edits. No Laravel/application source or migration files changed; Stage 0 test source mount was read-only. |

## Test warnings and stability

The corrected console printed 1,938 PHPUnit deprecation warnings about metadata in doc-comments (deprecated ahead of PHPUnit 12) and 43 plain passes; JUnit reports zero failures/errors and 21 skipped methods. The corrected isolated vendor mount and writable cache directory removed the earlier Pest cache write warning. Skips are 5 Mobile Point Payment, 10 POS Scan List and 6 Report Attachment Download tests. The Stage 0 count is retained separately from the corrected baseline.

No E2E API scripts, live HTTP checks, provider operations or real maintenance commands were run during baseline recovery. No production/shared DB changes occurred. The effective schema was separately migrated and captured from synthetic Central and tenant schemas; see [schema inventory](schema-inventory.md) and [effective schema evidence](effective-schema-evidence.md). Production schema drift and runtime configuration remain unknown.
