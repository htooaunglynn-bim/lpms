# Persistent local development

Follow [AGENTS.md](../AGENTS.md) for approval, test ownership and reporting. Start each development task with `docker info`. If unavailable, notify the human and stop. Never change socket permissions. Use the approved local Docker engine only.

## Locate the existing project

Inspect local configuration, `docker compose ls -a`, container labels, mounts, network, volumes and ports. Match project `bim-lpms`, network `bim-lpms_sail` and existing `bim-lpms_sail-mysql` and `bim-lpms_sail-redis` data volumes. A missing container does not imply an empty database. Locate the approved Laravel checkout and its private configuration. If unavailable or inconsistent, ask the human for the approved checkout, overlay and secure connection details. Do not guess, copy secrets into the repository or create a second stack.

From the verified backend directory, use both Compose files and the approved private interpolation file. The local overlay and private file may be absent from a fresh clone. Check ignore rules. Never print rendered configuration.

```sh
lpms_compose() {
  docker compose \
    --project-name bim-lpms \
    --env-file docker/local-demo.env \
    -f compose.yaml \
    -f compose.local.yaml \
    "$@"
}
lpms_compose config --services
lpms_compose ps -a
```

## Establish readiness before coding

1. Docker availability only confirms engine access. Running means the correct `laravel.test`, `mysql` and `redis` services and mounts are present. Reuse healthy services unchanged.
2. All development agents may perform necessary standard nondestructive setup. Inspect provider isolation and pending work first. Use `lpms_compose start` for stopped containers or `lpms_compose up -d --no-recreate` with only missing service names. Install missing locked dependencies only. Configure a genuinely new local installation using supported procedures. Never regenerate an existing key. Inspect the backend’s commands, migrations, provisioning and seeders before use. Apply only reviewed necessary safe migrations and add only missing synthetic tenants and data using repeatable scoped procedures. Stop and notify the human if commands are unsupported, source changes are needed, data changes are uncertain or operations are destructive.
3. Health requires Laravel response and working app connections to MySQL and Redis. Verify the actual port before checking `http://localhost:8080/up`. HTTP 200 alone is insufficient. Development readiness also requires locked dependencies, Central and relevant tenant migration status, synthetic data, domain routing, safe provider configuration, required worker/Horizon processing and scheduler operation, storage/media access and relevant frontend settings. Verify effective configuration privately. A local hostname does not guarantee fake providers.
4. For authenticated integration, additionally prove test isolation and verify authorized local demo login, Central and tenant routing, permissions and tenant isolation. Confirm the actual Central origin and `/api/central/v1`, and tenant-specific hosts for `/api/v1/staff`. Preserve project login and API restrictions. Report unverified levels separately.

## Protect shared state

Inspect all runner defaults, subprocesses, setup and teardown, actual databases and tenant scope. Isolate Redis keys, queues, storage and fake providers. Use only synthetic fixtures, designated test tenants or protected test schemas within persistent services. Clean up only identified test-owned records. Never use disposable stacks, temporary backend copies, host PHP, UAT or production as substitutes. Never remove volumes, reset, truncate, broadly delete or reseed development data, flush Redis or run destructive cleanup. Block incompatible checks without weakening assertions or release gates. Leave services, keys, private settings, demo accounts and volumes intact and running.
