# Phase 16 — Baseline failure inventory

Assessment date: 2026-12-20 (Asia/Yangon). This preserves the failed Stage 0 result and records the exact-lock rerun separately. No test expectations were changed to make the suite pass.

## Stage 0 failed baseline (historical)

Stage 0 ran **1,919 passed, 41 failed, 21 skipped, 10,570 assertions** in **672.26 seconds**. The captured terminal output was truncated before retaining all 41 test method names. The available failure evidence identified these failure families:

| Test area / source | Expected | Actual | Exception / evidence | Classification | Root cause and correction |
|---|---|---|---|---|---|
| Aryu wallet tests and `WalletMoneyCast` (`tests/Feature/Api/V1/aryu/WalletTest.php`, wallet models/services/cast) | Locked `cknow/laravel-money` and `moneyphp/money` classes load and preserve exact MMK arithmetic. | `Cknow\\Money\\Money` could not be loaded. | `Class "Cknow\\Money\\Money" not found`. Stage 0 `vendor/composer/installed.json` omitted both locked money packages. | Environment: stale vendor/autoload tree. | Fresh `composer install` from lock loads both classes. No financial code or expectations changed. Corrected focused wallet tests pass. |
| Staff customer identity (`tests/Feature/Controllers/Staff/CustomerControllerTest.php`) | Country reference rules use Symfony Intl’s country list. | `Countries` class could not be loaded. | `Class "Symfony\\Component\\Intl\\Countries" not found`; locked `symfony/intl` absent from old vendor metadata. | Environment: stale vendor/autoload tree. | Exact-lock install loads the class. PHP `intl` was present in the isolated runtime and `composer check-platform-reqs` passed. |
| Upload policy (`tests/Feature/ImageUploadPolicyTest.php`) | SVG sanitizer class is available to the upload policy. | Sanitizer class could not be loaded. | `Class "enshrined\\svgSanitize\\Sanitizer" not found`; locked package absent from old vendor metadata. | Environment: stale vendor/autoload tree. | Exact-lock install loads the class; focused upload policy tests pass. |
| Vigilance removal (`tests/Feature/Tenancy/VigilanceRemovalTest.php`) | Removed Vigilance and Tailwind Merge packages are absent. | `InstalledVersions::isInstalled('anousss007/vigilance')` returned true. | Old installed metadata had `anousss007/vigilance` plus two `gehrisandro/tailwind-merge-*` packages, all absent from the lockfile. | Environment: stale vendor tree inconsistent with the lock. | Exact-lock install contains no such packages; the complete two-test removal class passes. |

The four causes above account for the reported failure families, but the exact 41 Stage 0 method names were not preserved by the earlier command capture. This report does not invent a complete method-by-method Stage 0 list. The machine-readable corrected rerun has no failures and is available at `/private/tmp/lpms-phase16-recovery-20261220/results/full-pest.xml`.

## Stage 0.1 focused setup error (not a source defect)

An initial dependency-focused wallet attempt against a sanitized project copy had **22** `GuardDoesNotMatch` errors because that copy omitted the local, nonsecret `AUTH_MODEL=App\\Models\\Tenant\\User` value. This was not the Stage 0 41-failure run. Supplying the documented model only in the isolated Compose override corrected the environment. The rerun passed the wallet, customer, sanitizer, Vigilance and OpenAPI selections: **62 tests, 3,615 assertions, 0 failures, 0 skips**.

## Corrected full baseline (exact lock, unchanged source)

| Reproduction | Result |
|---|---|
| `scripts/pest-isolated.sh --compact --colors=never --cache-directory=/tmp/lpms-stage0-cache --log-junit=/tmp/lpms-stage0-results/full-pest.xml` | **1,981 total tests; 1,960 passed; 21 skipped; 0 failures; 0 errors; 11,808 assertions; 738.27 seconds.** This matches the expected reference total of 1,981. |
| JUnit root suite (`phpunit.xml`) | 1,981 tests; 11,808 assertions; 21 skipped; 0 failures; 0 errors; 0 JUnit warning elements. |
| Console warning output | Pest printed 1,938 warning notices for PHPUnit metadata in doc-comments (deprecated before PHPUnit 12) and 43 plain passes. These notices did not become test failures; the XML result is authoritative for test status. |

The fresh install and test source were isolated under `/private/tmp/lpms-phase16-recovery-20261220`; the application source mount was read-only. Test schemas and temporary storage were cleaned by the script’s scoped trap. The original `composer.json`, `composer.lock`, shared `vendor/`, application source and expected behaviors were unchanged.

## Remaining baseline issues

- PHPUnit doc-comment metadata deprecations remain; migrate annotations to attributes in a separately scoped cleanup if desired, preserving meaning.
- The 21 skips are the existing skipped mobile Point Payment (5), POS Scan List (10) and report attachment download (6) selections. JUnit lists each skipped method.
- The Stage 0.1 dependency-focused run and full suite are the only corrected baseline verification in this report. No code modification was needed to achieve the passing locked baseline.
