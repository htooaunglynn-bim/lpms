# Phase 16 — Stage 0.1 dependency reconciliation

Assessment date: 2026-12-20 (Asia/Yangon). All actions used a sanitized project copy and a separately isolated PHP 8.4.27 environment. The shared `vendor/` tree, Composer manifests, lockfile and application source were not modified.

## Finding: existing installed metadata did not match the lockfile

The checked-in `composer.lock` contains **217** package records (runtime and development). Existing `vendor/composer/installed.json` contained **212** packages: **eight locked packages were missing**, **three packages were unexpectedly present**, and every package name present in both sets had the exact locked version.

Missing from the existing vendor tree:

- `cknow/laravel-money` v8.5.0
- `moneyphp/money` v4.10.0
- `symfony/intl` v7.4.26
- `enshrined/svg-sanitize` 1.1.1
- `composer/semver` 3.6.0
- `laravel/boost` v2.10.4
- `laravel/mcp` v1.3.0
- `laravel/roster` v1.1.0

Unexpected in the existing vendor tree, absent from the lockfile:

- `anousss007/vigilance` v0.9.4
- `gehrisandro/tailwind-merge-laravel` v1.4.0
- `gehrisandro/tailwind-merge-php` v1.2.0

The unexpected Vigilance package explains the removal test failure. The four absent classes were caused by package/autoload drift, not missing PHP extensions.

## Isolated exact-lock install

The fresh copy excluded `.env`, credentials, shared `vendor/`, `.git`, storage data and node modules. Composer ran with PHP 8.4.27 and its own temporary home/cache. Results:

| Command/check | Result |
|---|---|
| `composer validate --strict` | Passed: `composer.json` is valid. |
| `composer install --no-interaction --prefer-dist --no-progress` | Passed: **217 installs, 0 updates, 0 removals** from `composer.lock`, including dev dependencies. Post-autoload package discovery and `filament:upgrade` completed in the disposable copy. |
| `composer check-platform-reqs` | Passed all locked requirements on PHP 8.4.27, including `bcmath`, `dom`, `fileinfo`, `intl`, `pcntl`, `session`, `simplexml`, `sodium` and `tokenizer`. |
| `composer show --locked`; `composer show` | Both report the same 217 locked package versions after the clean install. Programmatic set comparison found no missing packages, extras or version mismatches. |
| Fresh `vendor/composer/installed.json` | **217/217 exact package names and versions.** |
| Autoload checks | `Cknow\\Money\\Money`, `Money\\Money`, `Symfony\\Component\\Intl\\Countries` and `enshrined\\svgSanitize\\Sanitizer` all load. |
| Package-state checks | `anousss007/vigilance` and both `gehrisandro/tailwind-merge-*` packages are absent; Laravel Horizon and Telescope remain installed. |

The PHP image’s `/usr/bin/composer` wrapper invokes PHP 8.3 even though PHP 8.4.27 is available. The first install attempt therefore correctly rejected PHP 8.3.36 and missing extensions. The successful exact-lock install invoked `/usr/bin/composer.phar` through `/usr/local/bin/php` (PHP 8.4.27). No `--ignore-platform-reqs`, update, constraint change or security-control bypass was used.

## Image and vendor-mount behavior

- `compose.yaml` bind-mounts the project at `/var/www/html`; it does not declare a separate vendor volume. The documented `compose.local.yaml` is absent, so its intended local vendor behavior remains unverified.
- The production `Dockerfile` installs `--no-dev` in a PHP 8.4 CLI vendor stage, enables `bcmath`, `intl` and `gd`, then copies that vendor tree into the final image. This is distinct from the development/test dependency set required for Pest and Pint.
- Stage 0 mounted the existing shared vendor tree read-only. Its metadata drift explains the four missing classes and extra package. The corrected run used the fresh vendor directory in `/private/tmp`, mounted separately from the read-only project source. No shared filesystem permissions changed.

## Focused verification and environment correction

The first focused run against the secret-free copy produced 22 `GuardDoesNotMatch` errors in `WalletTest`: the copy intentionally omitted the local `.env`, and therefore lacked its nonsecret `AUTH_MODEL=App\\Models\\Tenant\\User` setting. The temporary Compose override then supplied that exact model; application source and test expectations were not changed.

The corrected dependency-focused selection passed **62 tests, 3,615 assertions, zero failures and zero skips** across Aryu wallet, staff customer identity, image upload sanitizer, Vigilance removal and API-doc grouping. No provider or live endpoint was contacted.

## Conclusion

The Stage 0 failures were caused by a stale/incomplete installed vendor tree that did not correspond to the checked-in lockfile. A new exact locked installation resolves the reported class-load and Vigilance package-state failures. The corrected full-suite result is recorded in [baseline verification](backend-baseline-verification.md); the historical 41-failure Stage 0 result remains preserved there and in `progress.md`.
