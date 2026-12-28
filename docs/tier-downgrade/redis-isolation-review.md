# Local Redis incident and replacement verification

## What happened

On 21 December 2026 at 08:38:32 UTC (15:08:32 in Yangon), the original adapted HTTP fixture reached [retier-crash.php](../../scripts/phase16/retier-crash.php) line 188. I ran that fixture on the existing Sail stack. Its guard accepted a hostname of redis and different cache and default database numbers. The cache connection executed FLUSHDB against the shared local service. That command disregards key prefixes. The SQL test prefix and temporary filesystem provided no protection here.

The intended scenario was to lose transient cache between a worker failure and explicit recovery. The existing code assumes a wholly disposable Redis service. Never run the unadapted fixture on shared Sail. Its original code and the independent Phase 16 and 17 records are unchanged.

## What the evidence supports

| Observation | Limit |
|---|---|
| Read-only Redis command statistics showed one successful FLUSHDB, 30,683 microseconds, no failed or rejected calls and no FLUSHALL entry. The slow log timestamp was filtered to this command. | The slow log cannot reconstruct prior keys. No unrelated command arguments or key values are retained in this record. |
| [Database defaults](../../config/database.php) separate DB 0 and DB 1. The affected fixture used DB 1 for the cache. During follow-up INFO keyspace listed only DB 0 with 135 keys, five expiring. | DB 1 was empty at observation time. Its earlier contents are unknown. The count does not prove no loss. |
| [Queue](../../config/queue.php) uses the default Redis connection. [Redis cache locks](../../config/cache.php) use default unless overridden. [Sessions](../../config/session.php) and cache stores default to database. | DB 0 was outside this flush. Any local process using DB 1 for cache, rate limits, session data, locks or other transient coordination could have been affected. Overrides and historical consumers were not inferred from secrets. |
| AOF was disabled. The reported last RDB save was 10:06:05 UTC, after the incident. | There is no known pre-event inventory or recovery image in this evidence. No restore, replay, forced unlock, cache clear or shared configuration change was attempted. |

The verification defect is reproducible and the replacement path can be tested. Historical collateral impact cannot be quantified retrospectively. Retain the incident as an exception in acceptance records. If a local consumer reports missing coordination state, compare its authoritative SQL records, delivery receipts and job state before deciding whether recovery is warranted. Do not manufacture missing locks or replay a financial operation based only on a cache miss.

## Safe verification path

Run [verify.sh](../../scripts/td/verify.sh) from the backend checkout against the already-running **local** Sail app, mysql and redis services. Use a local Docker Unix socket, an Alpine-compatible redis-server binary in the existing Redis service, matching PHP extensions and dependency versions, and free loopback ports 8080 and 8081 for HTTP. No Composer install, image pull, new Compose project, Redis container or external credentials are needed.

```sh
bash scripts/td/verify.sh focused
bash scripts/td/verify.sh http
bash scripts/td/verify.sh pest
```

The checkout dependency copy lacked Money during this investigation. For these runs the commands above used the environment assignment `TD_DEPENDENCY_ROOT=/tmp/td-be.s2RwmRAy` before bash. That temporary path was inside laravel.test and contained the previously verified exact-lock dependencies. It is local evidence only. The normal default is /var/www/html inside the application service. No dependency version in the checkout was changed.

1. The launcher checks local Docker and active services, copies application source without environment files, uses a fresh private directory, and borrows only the installed server executable from the Redis container. MySQL uses random test namespaces following scripts/pest-isolated.sh. Refuse collisions and restrict cleanup to matching generated database names. Database credentials pass privately between containers. The test process starts with an empty inherited environment.
2. [run.sh](../../scripts/td/run.sh) starts a disposable child in laravel.test with TCP shut off, an owner-only Unix socket, no AOF or snapshot writes and **both flush commands disabled**. Each invocation has its own process and private filesystem. No shared Redis socket or network endpoint is configured for the fixture.
3. [Preflight](../../scripts/td/preflight.php) rejects a shared hostname before framework boot. The negative check runs on every invocation. The positive check verifies test DB ownership, synthetic transports, the resolved default and cache sockets, server PID, TCP port, database identities, empty starting state and absence of both commands. The shell requires the success marker. A credential, override or service problem is a failed test, never a reason to use shared Redis.
4. HTTP mode pins the source crash fixture by SHA-256 and adapts a temporary copy only. Artifact paths are private. The generated fixtures are rejected if a flush call remains. [Cache loss](../../scripts/td/cache-loss.php) selects empty DB 2 for the recovery observer, verifies the previous cache canary is absent and the queue canary is intact. This exercises recovery without cached state. It does not erase other clients' data or simulate an outage of all Redis connections.
5. HTTP uses the existing fixture assertions and the [additional worker drill](../../scripts/td/drill.php). Read both the JUnit counts and drill success markers. The drill stops the initial HTTP workers and exercises a dedicated Horizon master with the uat profile under APP_ENV=testing on that same private socket. Focused mode selects the policy and migration suites. Pest uses array cache, synchronous jobs by default and the same private socket for explicit Redis integration. Neither mode permits a production push, mail or SMS transport.
6. The inner exit trap stops its own children and checks socket removal. The outer trap verifies disposable SQL namespace cleanup. Inspect failures before repeating. If the host is forcibly terminated, a trap may not run. Identify the exact generated namespace and owner before any separate cleanup. No shared cleanup command is appropriate. Temporary source, dependencies and diagnostic files may remain under private /tmp/td-http.* directories inside the Sail container. Treat them as local test evidence and do not publish logs.

See [verification evidence](implementation-evidence.md) for measured outcomes and [owner review](owner-review.md) for the acceptance boundary.
