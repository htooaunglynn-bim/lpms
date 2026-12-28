# Phase 16 — Dependency security remediation plan

Assessment date: 2026-12-20 (Asia/Yangon). This report preserves the original
Stage 0 advisory assessment and its historical proposal. The current disposition
and successful authorized remediation are recorded in the dated section at the
end. No credentials or environment values are included here.

## Audit disposition

`composer audit --locked --no-dev` found **182 production advisories in 33
packages**: 3 critical, 31 high, 98 medium, 28 low and 22 with unspecified
severity. Auditing all dependencies found 188 advisories in 35 packages. An
unspecified rating is not evidence that an issue is harmless. The reported
versions are from `composer.lock`; the production image/runtime and feature
configuration have not been independently compared to a deployment.

### Critical and high advisories

The fixed versions below are the first safe targets inferred from the
Composer advisory affected ranges. They are candidates, not a solver-verified
update plan. Verify the latest supported patched release, transitive
constraints and Composer resolution in a separate sanitized copy after update
authorization.

| Package (locked; dependency) | Advisory; affected locked range | Candidate minimum | LPMS exposure and prerequisites to verify |
| --- | --- | --- | --- |
| `dedoc/scramble` 0.13.17 (direct; production) | Critical CVE-2026-44262 / [GHSA-4rm2-28vj-fj39](https://github.com/dedoc/scramble/security/advisories/GHSA-4rm2-28vj-fj39), `>=0.13.2,<0.13.22`; evaluation of attacker-controlled validation rules | 0.13.22 | Scramble serves generated API documentation and analyzes validation rules. Verify docs route exposure, whether attacker-controlled rule input can reach evaluation, and patched behavior. Candidate is within root `^0.13.17` if lock constraints permit. Regression: Scramble generation, OpenAPI grouping, documented request validation. |
| `laravel/framework` v12.56.0 (direct; production) | Critical CVE-2026-114509 / [GHSA-f9x3-7vq9-cph6](https://github.com/laravel/framework/security/advisories/GHSA-f9x3-7vq9-cph6), `>=12.0.0,<12.68.0`; high CVE-2026-142610 / [GHSA-c25c-x5r7-2v5m](https://github.com/laravel/framework/security/advisories/GHSA-c25c-x5r7-2v5m), `<12.74.0`; high CVE-2026-142612 / [GHSA-8h64-cpq2-9h2g](https://github.com/laravel/framework/security/advisories/GHSA-8h64-cpq2-9h2g), `<12.74.0`; high CVE-2026-48019 / [GHSA-5vg9-5847-vvmq](https://github.com/laravel/framework/security/advisories/GHSA-5vg9-5847-vvmq), `<12.60.0` | 12.74.0 | Framework request/auth/validation/email paths are broadly used. CVE-2026-114509 requires the built-in token API guard and crafted credential behavior; confirm no such guard is enabled while treating the framework as exposed until patched. Numeric validation and JSON body issues require attacker-controlled requests; email rule issue requires applicable validation. Regression: all authentication guards, tenant host boundaries, request validation, JSON limits, mail validation, full suite. Candidate is within root `^12.0`. |
| `mtdowling/jmespath.php` 2.8.0 (transitive; production) | Critical CVE-2026-54133 / [GHSA-pcw8-m77r-2528](https://github.com/jmespath/jmespath.php/security/advisories/GHSA-pcw8-m77r-2528), `<2.9.1`; compiler code injection via unescaped function names | 2.9.1 | Present through AWS SDK dependency. Determine whether untrusted JMESPath expressions reach compilation; do not assume absence from a source search removes risk. Regression: S3/storage and AWS SDK call paths with safe and malformed expressions. |
| `filament/filament` v5.4.1 (direct; production) | High CVE-2026-48505 / [GHSA-mc5j-f6wx-h9qh](https://github.com/advisories/GHSA-mc5j-f6wx-h9qh), `>=5.0.0,<5.6.5`; CVE-2026-77567 / [GHSA-52xp-w8hr-xv3c](https://github.com/advisories/GHSA-52xp-w8hr-xv3c), `>=5.0.0,<5.7.0`; MFA recovery-code reuse/bypass | 5.7.0 | Relevant if Filament MFA and recovery codes are enabled; config and production authentication policy need verification. Update the coordinated Filament family together. Regression: admin login/MFA, recovery-code concurrency, panels, resource authorization and custom pages. Root `^5.0` appears to admit the candidate; solver verification required. |
| `guzzlehttp/guzzle` 7.10.0 (transitive; production) | High CVE-2026-69246 / [GHSA-v5mv-p594-2x33](https://github.com/guzzle/guzzle/security/advisories/GHSA-v5mv-p594-2x33), `<7.15.2`; PKSA-m2sm-vwsc-j9wy / [GHSA-jxpx-53gf-mvvw](https://github.com/guzzle/guzzle/security/advisories/GHSA-jxpx-53gf-mvvw), `<7.19.1`; host validation and proxy-header handling | 7.19.1 | Transitive HTTP client used by provider/AWS integrations. Exploitability depends on requests, untrusted hosts and CLI proxy environment. Regression: SMS/provider fakes, AWS client, redirect/host policy, proxy behavior. |
| `league/commonmark` 2.8.2 (transitive; production) | Nine high advisories: CVE-2026-71488 [GHSA-2q4p-g7hv-5rgv], CVE-2026-86428 [GHSA-8rr7-cvq3-gmfh], PKSA-1q6p-sqkj-8mmj [GHSA-jfm3-95jq-q3rf], PKSA-9q1p-3s19-bp1q [GHSA-j8pm-gj4c-rq4x], PKSA-cqd6-fg4n-nxpf [GHSA-mh25-x5hq-wrqp], PKSA-kr3s-894t-g5w2 [GHSA-f8fg-pg57-v4j8], PKSA-m4t9-vsgq-8khn [GHSA-3q6v-r5mr-hxv8], PKSA-mc58-w91n-f5gv [GHSA-g2gp-3wwq-f4ph], PKSA-nv44-1b4d-6gjg [GHSA-jjv6-8j6v-6j52]. Affected bounds range from `<2.8.4` through `<=2.10.1`; issues include parser denial of service and unsafe attribute filtering. | 2.10.2 | User-controlled rich text/Markdown processing may be reached through content features and Filament dependencies. Confirm actual extensions and output contexts. Regression: all enabled extensions, sanitization, tenant content rendering, malformed/large input bounds. |
| `symfony/cache` 8.1.0 (transitive; production) | High CVE-2026-149635 and CVE-2026-149637; Redis Sentinel/Cluster may connect without TLS and expose credentials; affected 8.1 `<8.1.15` | 8.1.15 (or compatible fixed branch) | Risk requires affected Redis topology and credentialed TLS configuration. Runtime topology is unverified. Regression: configured Redis adapter and TLS/Sentinel/Cluster connection options in isolated Redis. |
| `symfony/html-sanitizer` 8.0.7 (transitive; production) | High CVE-2026-151736 / [GHSA-q77m-ghh9-xjvj](https://symfony.com/cve/CVE-2026-151736), affected 8.0 `<8.1.0`, 8.1 `<8.1.15`, 8.2 `<8.2.2`; memory exhaustion from unclosed formatting elements on PHP 8.4+ | 8.1.15 (or compatible fixed branch) | Image/content sanitizer is present in application paths. Attacker-controlled markup and PHP 8.4+ meet the relevant preconditions. Regression: existing upload/media sanitization tests plus malformed nested markup and resource bounds. |
| `symfony/http-foundation` 7.4.7 (transitive; production) | Four highs: CVE-2026-108082 / [CVE page](https://symfony.com/cve/CVE-2026-108082), CVE-2026-149603 / [CVE page](https://symfony.com/cve/CVE-2026-149603), CVE-2026-149628 / [CVE page](https://symfony.com/cve/CVE-2026-149628), CVE-2026-151726 / [CVE page](https://symfony.com/cve/CVE-2026-151726); affected 7.4 ranges include `<7.4.19` and `<7.4.27` | 7.4.27 | Request header parsing, multipart upload handling, signed URI normalization and optional PostgreSQL session handling. Verify which features and DB/session drivers are deployed. Regression: upload boundaries, signed URLs, request headers and configured sessions. |
| `symfony/http-kernel` 7.4.7 (transitive; production) | Three highs: CVE-2026-133743 / [CVE page](https://symfony.com/cve/CVE-2026-133743), CVE-2026-149617 / [CVE page](https://symfony.com/cve/CVE-2026-149617), CVE-2026-45075 / [CVE page](https://symfony.com/cve/CVE-2026-45075); affected 7.4 ranges `<7.4.24`, `<7.4.27`, `<7.4.12` | 7.4.27 | Forwarded headers and optional HttpCache/ESI/attribute-based filters. Proxy trust and cache configuration are deployment-specific. Regression: trusted-proxy policy, HTTP method enforcement, cache handling. |
| `symfony/mime` 7.4.7 (transitive; production) | Four highs: CVE-2026-149604, -149605, -149606 and -45067; affected 7.4 ranges include `<7.4.27` and `<7.4.12`; email header parsing/rendering resource exhaustion and injection | 7.4.27 | Mailer builds and renders messages, including provider notifications. Regression: mail headers, address validation, Unicode and long whitespace inputs using a fake transport. |
| `ueberdosis/tiptap-php` 2.1.0 (transitive; production) | High CVE-2026-47110 / [GHSA-4595-7fjw-r3jh](https://github.com/advisories/GHSA-4595-7fjw-r3jh), `<2.1.1`; input-validation denial of service | 2.1.1 | Reachable if rich-text document parsing accepts untrusted input. Regression: document conversion with malformed and bounded inputs. |

The table includes all three critical and all 31 high production advisories.
The remaining two high counts for Symfony HttpFoundation/Kernel, etc., are
accounted for per package from the same private Composer payload; confirm IDs
and ranges from the regenerated audit before executing any update because
the report is time-sensitive.

## Medium, low and unspecified advisory inventory

This compact inventory records every remaining production package and its
severity counts. Advisory identifiers and full per-advisory ranges remain in
the private Composer JSON. Counts are package-scoped and may overlap a
package's critical/high rows above.

| Package (locked) | Severity counts (medium / low / unspecified) | Dependency |
| --- | ---: | --- |
| `cuyz/valinor` 2.4.0 | 0 / 1 / 0 | transitive |
| `filament/actions` 5.4.1 | 1 / 0 / 4 | transitive |
| `filament/filament` v5.4.1 | 4 / 1 / 6 | direct; also 2 high |
| `filament/forms` v5.4.1 | 0 / 0 / 7 | transitive |
| `filament/infolists` v5.4.1 | 1 / 0 / 0 | transitive |
| `filament/notifications` v5.4.1 | 0 / 0 / 1 | transitive |
| `filament/schemas` v5.4.1 | 0 / 0 / 1 | transitive |
| `filament/tables` v5.4.1 | 1 / 0 / 2 | transitive |
| `grpc/grpc` 1.81.0 | 0 / 0 / 1 | transitive |
| `guzzlehttp/guzzle` 7.10.0 | 10 / 3 / 0 | transitive; also 2 high |
| `guzzlehttp/psr7` 2.9.0 | 5 / 0 / 0 | transitive |
| `laravel/framework` v12.56.0 | 29 / 4 / 0 | direct; also 1 critical, 3 high |
| `lcobucci/jwt` 5.6.0 | 1 / 0 / 0 | transitive |
| `league/commonmark` 2.8.2 | 5 / 1 / 0 | transitive; also 9 high |
| `league/csv` 9.28.0 | 1 / 0 / 0 | transitive |
| `league/flysystem` 3.33.0 | 0 / 1 / 0 | transitive |
| `livewire/livewire` v4.2.2 | 2 / 0 / 0 | transitive |
| `nesbot/carbon` 3.11.3 | 2 / 0 / 0 | transitive |
| `nette/php-generator` v4.2.2 | 1 / 0 / 0 | transitive |
| `predis/predis` v2.4.1 | 0 / 1 / 0 | direct |
| `symfony/error-handler` v7.4.4 | 1 / 0 / 0 | transitive |
| `symfony/html-sanitizer` v8.0.7 | 6 / 6 / 0 | transitive; also 1 high |
| `symfony/http-foundation` v7.4.7 | 9 / 2 / 0 | transitive; also 4 high |
| `symfony/http-kernel` v7.4.7 | 5 / 1 / 0 | transitive; also 3 high |
| `symfony/mailer` v7.4.6 | 4 / 1 / 0 | transitive |
| `symfony/mime` v7.4.7 | 2 / 1 / 0 | transitive; also 4 high |
| `symfony/polyfill-intl-idn` v1.33.0 | 0 / 1 / 0 | transitive |
| `symfony/routing` v7.4.6 | 7 / 1 / 0 | transitive |
| `vlucas/phpdotenv` v5.6.3 | 1 / 3 / 0 | transitive |

The 33 audited packages are the union of the table above and the critical/high
packages. Do not treat missing severity metadata as low severity. Regenerate
the audit and review full identifiers, ranges, exploit preconditions and
runtime exposure before a remediation release.

## Proposed targeted update sequence

1. In a credential-free disposable copy, update the direct security roots
   `laravel/framework`, `filament/filament`, and `dedoc/scramble` within their
   existing major/minor constraints where possible; update the entire Filament
   5 component family consistently. Verify available fixed releases and run
   `composer why-not` before resolving.
2. Update affected transitive packages in compatibility groups: Symfony 7.4
   components to the fixed 7.4 patch line; `guzzlehttp/guzzle` and compatible
   `guzzlehttp/psr7`; `league/commonmark`; `mtdowling/jmespath.php`;
   `symfony/cache` and `symfony/html-sanitizer` on a mutually compatible line;
   `ueberdosis/tiptap-php`. Preserve current PHP 8.4 platform requirements.
3. Run Composer validation, exact platform checks, package discovery, complete
   Pest/Pint/OpenAPI, auth and tenant-isolation, media sanitization, mail,
   Redis/TLS, S3/AWS and provider-fake regressions. Review lockfile-only
   transitive changes and generated autoload/package manifests.
4. Rerun production and all-dependency audits. Require zero critical/high
   advisories or a separately documented, time-bounded exception with a
   compensating control; do not add blanket ignores.

This sequence is not yet dependency-solver verified. Composer root constraints
for Laravel `^12.0`, Filament `^5.0`, Scramble `^0.13.17` and Symfony 7.4
components appear compatible with the candidate fixed lines, but transitive
constraints, PHP constraints, Filament coordinated versions and latest
advisory data must be checked in a new isolated Composer run. Guzzle,
CommonMark, JMESPath and Tiptap are transitive and require identifying the
parent constraints with `composer why`. This was the pre-remediation
assessment. The owner authorized targeted updates on 2026-12-20; the subsequent
solver-verified remediation and fresh audits below supersede it.

## 2026-12-20 authorized remediation attempt (historical)

The owner explicitly authorized targeted compatible Composer security
remediation in the latest Phase 16 instruction. At the time of this historical
attempt, no dependency or manifest changes had been made. The later successful
remediation is recorded in the superseding section below.

A fresh `composer audit --locked --format=json --no-interaction` was attempted
in a credential-free copy at
`/private/tmp/lpms-phase16-recovery-20261220/results/dependency-work/` using the
isolated PHP 8.4.27 container and Composer 2.8.10. It exited 100 before
producing audit JSON because the container could not resolve
`repo.packagist.org` (curl error 6 / DNS lookup failure). Thus current production
and all-dependency advisories could not be refreshed, and Composer cannot fetch
patched package archives or current package metadata in this environment. The
old Stage 0 audit artifacts remain evidence of the previous lock snapshot only;
they are not represented as a current audit.

Public Packagist metadata did not replace Composer's solver or audit. This
blocked state was resolved by the later isolated bridge-network Composer run;
the final package resolution, audits, installation, and regression evidence
are in the superseding section below.

## 2026-12-20 authorized remediation result — superseding update

The owner authorized targeted, compatible security updates and full
verification in the latest Phase 16 instruction. The DNS failure was isolated
to the intentionally internal-only application QA network: host resolution and
HTTPS to Packagist worked with approved host access, and a separate disposable
Composer container on Docker's bridge resolved Packagist. No OrbStack or host
DNS defect was established. The QA app was never attached to an outbound
network. Environment A used a credential-free manifest copy, Composer home and
cache, TLS verification, no `.env`, provider credentials, database, Redis,
shared vendor, or Docker socket. Environment B remained internal-only with
project-scoped MySQL/Redis volumes and a blank `.env` overlay on the read-only
source mount.

The failed audit attempt used Composer 2.8.10 through the PHP 8.3 wrapper and
failed before advisory retrieval. Resolution and locked audits used the
installed Composer 2.11.4 PHAR with PHP 8.4.27. `composer diagnose`, strict
validation and locked platform checks passed. The resolved PHP 8.4-compatible
lock retains Laravel 12 and Filament 5. Targeted Composer updates changed 44
locked package versions and added three required transitive packages; no
packages were removed. `composer.json` is unchanged (SHA-256
`01457364cbf02257b4199371474016ba73e52e64cb18241528bc94ad2daa71c5`). The
updated `composer.lock` SHA-256 is
`0db69863dac3cc978feddf1d4babcdc3e72c7a5548df72b197b513bfb219ca7a`.

Fresh locked production and all-dependency audits each retrieved a complete
result containing one low advisory and zero critical, high, medium or
unspecified advisories. The remaining item is `predis/predis`
`PKSA-b567-hr8h-6y87` / `GHSA-8hxw-46gv-qcm9` (quadratic-time regex while
parsing Redis MONITOR events), affected `>=0.7.2,<=3.7.0`; fixed in 3.7.1.
The audit labels it low. The upstream GitHub advisory labels it moderate
(CVSS 5.9) and describes exposure only when an application consumes MONITOR
events containing attacker-controlled command arguments, especially with
affected PCRE/JIT configurations. The locked version is 2.4.1 and the direct
root constraint is `^2.0`, which excludes fixed 3.7.1 without a major-line
change. No source call to Predis MONITOR or direct Predis client construction
was found.

Redis configuration inspection found `config/database.php` defaults
`REDIS_CLIENT` to `phpredis`; `composer.json` has the PHP Redis extension only
as an optional runtime assumption, and Predis is a direct dependency so it can
be selected by deployment configuration. Laravel's Redis manager supports
both connectors; Laravel Horizon uses that manager for Redis-backed queue and
Horizon state and its locked metadata suggests Predis rather than requiring it.
The Redis tenancy bootstrapper is explicitly disabled in `config/tenancy.php`
with a source comment that it needs phpredis. Cache defaults to the database
store; queue defaults to the database connection. If deployment selects Redis,
the cache Redis store uses the `cache` connection and its lock connection
defaults to `default`; the Redis queue connection and Horizon use `default`.
The isolated Phase 16 test configuration used array/sync behavior, so it did
not exercise Redis locks or a Redis queue. Environment overrides, enabled
extensions, deployed Redis topology, active client selection and MONITOR use
remain unverified; source defaults are not production evidence. Do not remove
Predis or move to v3 until the deployed client/configuration is verified and
the major compatibility impact is reviewed. If Predis is selected, avoid
MONITOR consumption with untrusted Redis values and plan a reviewed `^3.7.1`
compatibility update. Full sanitized Composer audit JSON is preserved in
`security-audits/composer-audit-production.json` and
`security-audits/composer-audit-all.json`.

Environment A completed exact-lock production-only installation (165
packages) and full dev installation (220 packages), both without plugins or
scripts. Production platform checks and full-lock validation passed. Environment
B received only the vendor tree; Composer's dry-run reported nothing to install,
update or remove. PHP 8.4.27 full-lock platform checks, package discovery,
Pint (1,037 files), syntax (1,034 PHP files), full Pest (1,973 passed, 21
skipped, 11,854 assertions) and OpenAPI grouping (12 tests, 2,371 assertions)
passed. Pest emitted 68 existing PHPUnit doc-comment metadata deprecations and
a result-cache write warning because the source mount was read-only. The
network blocker is closed. Production release remains blocked by unfinished
BL controls and deployment/provider evidence; no production-ready claim is
made.


## Final application Redis review — 2026-12-20

The remaining audit result is Predis 2.4.1 advisory `PKSA-b567-hr8h-6y87`
(upstream `GHSA-8hxw-46gv-qcm9`), affected through 3.7.0 and patched in 3.7.1.
Composer classifies it low; the upstream advisory reports CVSS 5.9/moderate and
concerns MONITOR parsing under a specific exposure. The root requirement is
`predis/predis:^2.0`, so 3.7.1 requires a separate major-compatible decision;
no direct `Predis\Monitor` or direct Predis client construction was found.
Laravel's configured Redis client defaults to `phpredis`; Predis remains an
optional client package. Cache and queue defaults in source are database-backed.
When Redis is selected, Laravel cache/locks, queues and Horizon use Laravel's
Redis manager; Horizon suggests Predis but does not require it. The tenancy
Redis bootstrapper is disabled with a phpredis requirement comment. No claim is
made about the deployed `REDIS_CLIENT`, extension availability, Redis exposure,
lock topology or Horizon runtime. The isolated suite uses array cache/sync queue
and does not exercise distributed Redis locks. Verify these at deployment and
assess a supported patched major transition before considering the advisory
resolved. Preserve both fresh Composer audit JSON artifacts unchanged.
