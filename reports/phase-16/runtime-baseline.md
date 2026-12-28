# Phase 16 — Runtime baseline

Assessment date: 2026-12-20 (Asia/Yangon). Backend revision: `b5f4bf009c718a69dd810fd1895baaf8a27d09fc`. This records source defaults separately from observed local runtime. No production system or shared application database was queried.

The package versions in this baseline describe the pre-remediation Stage 0
runtime. Use the final locked versions and checks recorded in the
[dependency remediation report](dependency-security-remediation-plan.md) for
the current disposable test environment.

## Docker and active shared Compose project

| Check | Result |
| --- | --- |
| Approved `docker info` | Docker server 29.8.2, OrbStack. Initial sandbox socket denial was resolved with approved read-only local access; socket permissions were not changed. |
| Compose files | `bim-lpms/compose.yaml` exists. The required `compose.local.yaml` is absent from the workspace. No project files were created to replace it. |
| Existing Compose project | `bim-lpms`, from container labels. The existing shared project has `bim-lpms-mysql-1` and `bim-lpms-redis-1` healthy. `laravel.test` is not running. |
| Existing shared service versions | MySQL 8.4.13; Redis 8.12.2. Only version commands were run inside these services; no DBs, rows, grants, Redis keys or shared volumes were inspected or changed. |
| Existing volume names | `bim-lpms_sail-mysql`, `bim-lpms_sail-redis`. This confirmed the Compose base targets persistent shared volumes; the baseline did not use them. |
| Published ports | Existing MySQL is bound to loopback port 3307; Redis is container-only. No app service is live. |

Base Compose declares a Sail app build on PHP 8.5, MySQL and Redis. The application [Dockerfile](../../Dockerfile) uses `serversideup/php:8.4` for production. The exact production image patch level and deployed PHP/Laravel/runtime configuration are unknown because no production image or running app is available.

## Disposable Stage 0 runtime

Because the documented local override is missing, Stage 0 used a temporary Compose override and generated credentials under `/private/tmp/lpms-phase16.qRKu2a/`; no override or credentials were added to the repository. It used fresh project-scoped MySQL/Redis volumes, project `lpms-phase16-stage0`, an internal-only network, no published ports, and only three project containers. The app container used the already available PHP 8.4.27 local image with project source mounted read-only. This is an isolated PHP 8.4 test runtime, not the absent Sail PHP 8.5 app service.

| Effective test setting | Observed value |
| --- | --- |
| PHP | 8.4.27 CLI; required extensions include PDO MySQL, intl, bcmath, gd, mbstring, pcntl and Redis. |
| Laravel | Framework 12.56.0 (`php artisan --version`). |
| MySQL / Redis images | MySQL 8.4.13; Redis 8.12.2. |
| Central DB / tenant DB prefix | MySQL / `test_` in test environment. |
| Cache / queue / session / mail / filesystem | array / sync / array / array / local (effective Laravel config). |
| Horizon | Configured Redis connection `default`; no Horizon worker runs in the test project. |
| Tenancy bootstrappers | Database, display timezone, cache, filesystem and queue; direct Redis tenancy bootstrapper is disabled in source. |

The separate MySQL test account was verified via `SHOW GRANTS` and had privileges for the exact bootstrap DB, Sail's `testing%`, and `test\_%` schemas. The isolated server held no Pinlon, Aryu or shared Central schema. Its private network attached only the Stage 0 app/MySQL/Redis containers. The test runner also pins the central database to a generated `test_<16 hex>_central` name and tenant DB prefix to `test_<16 hex>_`; `tests/bootstrap.php` rejects any other database name when `LPMS_TEST_DATABASE` is set. This establishes that this test environment could not reach or modify the existing shared databases.

## Installed Composer package versions

Read from the installed `vendor/composer/installed.php` in the read-only PHP 8.4 container (and cross-checked against `composer.lock`): Laravel Framework 12.56.0; Sanctum 4.3.1; Horizon 5.45.4; stancl/tenancy 3.10.0; Spatie Permission 7.2.4; Scramble 0.13.17; Laravel Auditing 14.0.6. `composer.json` requires PHP `^8.4` and Laravel `^12.0`.

## Limits and follow-up

The missing `compose.local.yaml` and stopped app service mean the documented shared Sail runtime cannot be fully verified as configured. The temporary isolated project provides a safe local test baseline but does not prove which `.env` values are effective for the shared app or production. No `.env`, credentials, rendered Compose config or environment dumps were printed. Actual shared DB schema/data, provider credentials/config, production queue/cache topology and production CSP remain unverified. See [isolated environment verification](isolated-environment-verification.md) and [baseline verification](backend-baseline-verification.md).
