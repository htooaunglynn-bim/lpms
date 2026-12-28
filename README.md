# BIM-LPMS-BACKEND

Laravel backend for Myanmar hospital loyalty programs. Laravel Tenancy
(`stancl/tenancy`) resolves each hospital by hostname and uses a separate
database for its customer, staff, and loyalty records. The central database
holds platform administration, tenant configuration, and shared operations.

The stack uses Laravel 12, PHP 8.5 in Sail and PHP 8.4 in the app image,
MySQL 8.4 locally, Redis, Horizon, Sanctum, Filament, and Scramble.
Use [progress.md](progress.md) for chronological project history and [composer.lock](composer.lock) for locked PHP package versions.

See [credential security](docs/credential-security.md) for SMS/Firebase encryption,
legacy conversion, opt-in history redaction, APP_KEY backup and rollout/rollback.

See [monitoring cleanup](docs/monitoring-cleanup.md) for the removed diagnostics
package, guarded database cleanup, and production/nonproduction proxy policy.

## Local domains

With the local settings below, use `localhost:8080` for the Central API and
`test-hospital.localhost:8080` for the seeded test hospital after running
`LocalDevDomainsSeeder`. Browsers resolve these names to loopback without a
hosts-file entry. The test tenant also has `test-lpms.loyalty.local`, which
requires a hosts-file entry. Include the configured HTTP port in URLs.

## Development entry point

Start with [AGENTS.md](AGENTS.md) and the [persistent Docker runbook](docs/local-development.md). The older bootstrap notes below are historical reference only. Do not execute them as a setup sequence. Use the pinned project, preserve existing keys and data, and follow current approval and test ownership rules.

<details>
<summary>Historical Quick Start and original example settings</summary>


### Step 0 - Clone

```bash
git clone {REPO_URL} bim-lpms
cd bim-lpms
cp .env.example .env
```

Set these values in `.env` before starting Sail. Replace the example password
with a local password and use the same value for all three password settings.
Replace the mail placeholders too: Sail sources this file as shell syntax.

```dotenv
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8080
APP_PORT=8080
CENTRAL_DOMAIN=localhost
APP_DOMAIN=loyalty.local
DB_HOST=mysql
DB_DATABASE=bim_lpms_central
DB_USERNAME=sail
DB_PASSWORD=change-this-local-password
DB_ROOT_PASSWORD=change-this-local-password
TENANCY_DB_HOST=mysql
TENANCY_DB_PASSWORD=change-this-local-password
REDIS_HOST=redis
FORWARD_DB_PORT=3307
FORWARD_REDIS_PORT=6380
WWWUSER=1000
WWWGROUP=1000
FILESYSTEM_DISK=public
SMS_ENABLED=true
SMS_DRIVER=log
FCM_PUSH_ENABLED=false
MAIL_MAILER=log
MAIL_HOST=localhost
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=noreply@example.test
REVIEWER_DEMO_ACCOUNTS=
```

For ordinary Docker, set `WWWUSER` and `WWWGROUP` to your host UID and GID
(`id -u` and `id -g`). For **rootless Docker**, also set `APP_USER=root` and
`SUPERVISOR_PHP_USER=root` in `.env`: container root maps to your unprivileged
host user and can write the mounted project. Keep `.env` private (`chmod 600 .env`).

### Step 1 — Install Composer dependencies

Run this once before starting containers. It uses a temporary Docker container so no local PHP or Composer is needed. Sail runs PHP 8.5. The application container uses PHP 8.4.

**Linux / macOS:**

```bash
docker run --rm -u "$(id -u):$(id -g)" -v "$(pwd):/app" -w /app composer install --ignore-platform-reqs --no-scripts
```

**Windows (PowerShell):**

```powershell
docker run --rm -v "${PWD}:/app" -w /app composer install --ignore-platform-reqs --no-scripts
```

> On Windows the `-u` flag is not needed — Docker Desktop handles file permissions automatically.

With rootless Docker, omit `-u` from the bootstrap command. Platform checks and
Composer lifecycle scripts run inside Sail in the next step.

### Step 2 — Start and initialise

> **Tip:** Set up a `sail` alias before running the commands below.
>
> - Linux/macOS: `alias sail="./vendor/bin/sail"` (add to `~/.bashrc` or `~/.zshrc` to persist)
> - Windows: use `.\vendor\bin\sail` directly, or add `vendor\bin` to your PATH

```bash
# Start containers
sail up -d

# Validate dependencies and run Composer lifecycle scripts with Sail's PHP
sail composer install --no-interaction

# Generate app key
sail artisan key:generate

# Grant the local Sail user access to databases with the example tenant prefix
sail exec mysql mysql -u root -p -e "GRANT ALL PRIVILEGES ON \`lpms\_%\`.* TO 'sail'@'%';"

# Run migrations
sail artisan migrate

# Prepare the dedicated test database (enter the local MySQL root password)
sail exec mysql mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS bim_lpms_central_test; GRANT ALL PRIVILEGES ON bim_lpms_central_test.* TO 'sail'@'%';"
sail exec mysql mysql -u root -p -e 'GRANT ALL PRIVILEGES ON `test\_%`.* TO "sail"@"%";'
sail exec -e APP_ENV=testing -e DB_DATABASE=bim_lpms_central_test laravel.test php artisan migrate --force

# Seed test tenant
sail artisan db:seed --class=TestTenantSeeder
sail artisan queue:work --stop-when-empty --tries=1
sail artisan db:seed --class=LocalDevDomainsSeeder
sail artisan tenants:seed --tenants=test-hospital --class=TierSeeder
sail artisan tenants:seed --tenants=test-hospital --class=SettingsSeeder
sail artisan storage:link

# Install declared frontend dependencies and build assets (no lockfile is shipped)
sail npm install --package-lock=false
sail npm run build

# Run tests with disposable databases
./scripts/pest-isolated.sh
```

Run `sail artisan horizon` in a separate terminal to process queued tenant
provisioning and notifications. The isolated Pest runner uses the local
`test_*` database grant and removes its databases and temporary storage on
exit. Pass Pest arguments after the script name to run a file or filter. Use
separate invocations for concurrent runs. Plain `sail pest` uses shared database
defaults, so run it only
when no other process is using those test databases. Use
`sail artisan central-admin:create --help` to see how to create a local
control-plane account.

</details>

## Command reference

Commands describe capabilities. Use only approved operations after checking the pinned project and database scope. Keep services running. Full Pest, seeded verification and E2E are human-run. Never clear shared caches, regenerate existing keys or run broad seeds.

Run the following from the repository root. Use `./vendor/bin/sail` if the
`sail` alias is unavailable. To discover every framework and package command
in the running build, use `sail artisan list`. To inspect a command's arguments
and defaults, use `sail artisan help <command>`.

### Development and verification

| Command | Purpose |
| --- | --- |
| `docker info` | Confirm Docker is reachable before starting changes. |
| `sail up -d` / `sail stop` | Start or stop the local containers. |
| `sail ps` / `sail logs -f laravel.test` | Check the container state or follow the app logs. |
| `sail artisan key:generate` | Generate the application key for a new local environment. |
| `sail composer install` | Install locked PHP dependencies once Sail is available. For missing Sail tooling, verify a supported bootstrap under the local runbook first. |
| `sail npm run dev` / `sail npm run build` | Start Vite for local development or build production assets. |
| `sail pest` | Run the complete repository test suite. |
| `sail pest --filter=<name>` / `sail pest <test-file>` | Run a specific test or file while diagnosing a failure. |
| `sail pint --test` / `sail pint` | Check formatting or apply formatting fixes. |
| `sail php ./vendor/bin/phpstan analyse` | Run PHP static analysis. |
| `sail artisan route:list --path=api --json` | Inspect active API registrations and middleware. |
| `sail artisan scramble:export --path=storage/app/openapi.json` | Export the current OpenAPI contract to JSON. |
| `sail artisan config:clear` / `sail artisan route:clear` | Clear cached configuration or routes after changing local settings or route declarations. |
| `sail artisan cache:clear` | Clear the configured application cache for the selected environment. |

Repository Composer scripts are declared in [composer.json](composer.json).
`sail composer run-script --list` lists the callable scripts and lifecycle
hooks. `setup` bootstraps dependencies, environment, migrations and assets.
`dev` runs the bundled development process stack. `test` clears config
before running Artisan tests. `pint`, `pint:test`, and `phpstan:analyze`
are shortcuts for formatting and static analysis. Use the Sail workflow above
for the repository's required verification order.

### Databases, queues, and scheduling

| Command | Purpose |
| --- | --- |
| `sail artisan migrate` / `sail artisan migrate:status` | Apply or inspect central migrations. |
| `sail artisan tenants:list` | List tenant IDs and domains before targeting a tenant. |
| `sail artisan tenants:migrate --tenants=<id>` | Apply tenant migrations to the selected hospital database. |
| `sail artisan db:seed --class=<Seeder>` | Run a specific central or local demo seeder. Inspect the class first. |
| `sail artisan tenants:seed --tenants=<id> --class=<Seeder>` | Run a named seeder inside the selected tenant. |
| `sail artisan tenants:run <command> --tenants=<id>` | Run a tenant-context command for a selected hospital. Pass command options through `--option=key=value`. |
| `sail artisan horizon` / `sail artisan horizon:status` | Start Horizon or inspect its state. |
| `sail artisan horizon:terminate` | Gracefully stop Horizon so its supervisor can start it with refreshed settings. |
| `sail artisan queue:work` / `sail artisan queue:failed` | Start a standalone queue worker or inspect failed jobs. |
| `sail artisan schedule:list` / `sail artisan schedule:work` | Inspect the scheduler or run it locally in the foreground. |
| `sail artisan schedule:run` | Execute tasks that are due. See [the schedule](routes/console.php). |

For a read-only reconciliation preview in one hospital:

```bash
sail artisan tenants:run points:reconcile-balance --tenants=test-hospital
sail artisan tenants:run customers:reconcile-linked --tenants=test-hospital
```

### Application Artisan commands

These examples cover every class in [app/Console/Commands](app/Console/Commands).
Replace `test-hospital` with your tenant ID from `sail artisan tenants:list`.
For account creation, set `LOCAL_ADMIN_PASSWORD` in your shell first.
Configure `REVIEWER_DEMO_ACCOUNTS` before running `reviewer:seed-demo`.

Keep the tenant selector to avoid an all-tenant run where applicable.
The reconciliation commands preview by default. Add `--option=apply=1` to
their `tenants:run` invocation to write corrections. For balance reconciliation
of one customer, add `--option=customer=<id>`. For examples using
`--dry-run`, review the output before removing the flag to apply changes.
Expiry and status commands write changes immediately. Alert scans and points
expiry reminders can send notifications. Use `sail artisan help <command>`
for all options and defaults.

| Example | What it does |
| --- | --- |
| `sail artisan admin:create --tenancy=test-hospital --name="Local Test Admin" --email=admin@example.test --password="$LOCAL_ADMIN_PASSWORD" --phone=+959123456789` | Create an admin user for a tenant. Idempotent – existing email is not overwritten. |
| `sail artisan alerts:scan` | Evaluate platform alert conditions, update central_alerts (emailing newly opened alerts) and prune old resolved ones. |
| `sail artisan announcements:expire --tenant=test-hospital` | Expire past-due published announcements across tenants. Idempotent – safe to re-run. |
| `sail artisan audit:backfill --tenant=test-hospital --dry-run` | Copy central_audit_logs, customer_audit_logs and the tiers/settings logs columns into activity_log |
| `sail artisan audit:doctor --tenant=test-hospital` | Report audit/activity log health – config, tables, and live vs backfilled row counts – across all databases |
| `sail artisan credentials:encrypt --dry-run` | Count legacy central SMS/Firebase fields before resumable in-place encryption. See the credential security rollout guide. |
| `sail artisan credentials:redact-history --dry-run` | Count secret-key values in central and tenant audit/activity history, including archived tenants; omit dry-run only after reviewing backups and counts. |
| `sail artisan audit:prune --dry-run` | Delete activity_log and audits rows older than the retention window, across all databases |
| `sail artisan central-admin:create --name="Local Test Admin" --email=admin@example.test --password="$LOCAL_ADMIN_PASSWORD" --role=ops_admin` | Create a control-plane administrator. Idempotent – an existing email is not overwritten. |
| `sail artisan tenants:run customers:reconcile-linked --tenants=test-hospital` | Move stray points_balance/lifetime_points from linked customers to their primary, and clear linked tier_id. Runs in the current tenant context. |
| `sail artisan customers:unlink-over-age --tenant=test-hospital` | Unlink dependents who have reached customers.below_age_limit from their primary. Idempotent – safe to re-run. |
| `sail artisan monitoring:prune --dry-run` | Delete old tenant task runs and long-resolved tenant issues from the central monitoring tables. |
| `sail artisan notifications:backfill-translations --tenancy=test-hospital --dry-run` | Fill subject_en/my and content_en/my on customer notification logs written before both languages were stored. Idempotent. |
| `sail artisan notifications:points-expiry-reminder --tenant=test-hospital` | Send points expiry reminders to Primary customers with expiring earn transactions. |
| `sail artisan otp:prune --tenant=test-hospital` | Delete expired customer sign-in codes across tenants. Idempotent – safe to re-run. |
| `sail artisan points:expire --tenant=test-hospital` | Expire past-due earned points across tenants. Idempotent – safe to re-run. |
| `sail artisan tenants:run points:reconcile-balance --tenants=test-hospital` | Audit customers.points_balance against the FIFO ledger and transaction log. Dry-run by default. Runs in the current tenant context. |
| `sail artisan policies:expire --tenant=test-hospital` | Expire past-due active policies and terms across tenants. Idempotent – safe to re-run. |
| `sail artisan pos:prune-scan-tokens --tenant=test-hospital` | Delete stale (expired/consumed) POS scan tokens across tenants. Idempotent – safe to re-run. |
| `sail artisan reviewer:seed-demo --tenant=test-hospital` | Create or restore the app-store reviewer demo customers (REVIEWER_DEMO_ACCOUNTS) in one tenant |
| `sail artisan rewards:sync-status --tenant=test-hospital` | Sync reward statuses across tenants: expire past-due rewards and auto-publish pending rewards whose window has opened. Idempotent – safe to re-run. |
| `sail artisan settings:backfill-department-formula-is-active --tenancy=test-hospital --dry-run` | Add the missing `isActive` flag (defaulting to true) to every points.department_formulas row. Idempotent. |
| `sail artisan sms:prune --dry-run` | Delete old rows from the central outbound SMS log. |
| `sail artisan staff:backfill-roles --tenancy=test-hospital` | Sync each staff user's string `role` into the Spatie role pivot. Idempotent. |

The route-defined `sail artisan inspire` command prints a quote.

### Live API verification scripts

After Pest and Pint pass, the human runs reviewed scripts against a designated synthetic tenant in the persistent backend. Set `HOST` explicitly before HTTP
scripts. Use `POS_SLUG=lpms` for a tenant that retains the default slug and
provide its own `LPMS_TOKEN` for POS calls. Supply staff credentials when
checking staff flows because the full script can skip staff and POS sections.

| Script | Usage and effect |
| --- | --- |
| [`scripts/e2e-api-full.sh`](scripts/e2e-api-full.sh) | Run customer, POS and staff API smoke checks. Set `HOST`, `POS_SLUG`, `LPMS_TOKEN`, `STAFF_EMAIL` and `STAFF_PASSWORD` for all sections. `RESOLVE` can map a local tenant hostname to Sail. The script creates test records and writes a run log. |
| [`scripts/e2e-bill-cancel.sh`](scripts/e2e-bill-cancel.sh) | Exercise earning, redemption, cancellation and error cases. Set `HOST`, `POS_SLUG` and `LPMS_TOKEN`. Use a designated synthetic test tenant with the required point and reward fixtures. |
| [`scripts/get-bill-ids.sh`](scripts/get-bill-ids.sh) | Create POS earn and redeem fixtures and print their bill and redemption references. Set `HOST`, `POS_SLUG` and `LPMS_TOKEN`. |
| [`scripts/run-bill-cancel-api.sh`](scripts/run-bill-cancel-api.sh) | Cancel one test bill. Set `HOST`, `POS_SLUG`, `LPMS_TOKEN` and `BILL_ID`. Set `REDEMPTION_ID` to include the matching test redemption leg. |
| [`scripts/e2e-cleanup.sh`](scripts/e2e-cleanup.sh) | Preview cleanup by `--tenant=<id>` and `--prefix=<run-prefix>`. Add `--apply` only after confirming the matched test records. See the script for how to select the Artisan runtime. |

After the scripts pass, independently verify the changed flow with `curl`
or an equivalent client and record the result in [progress.md](progress.md).
For a basic local connectivity check, use `curl --fail-with-body http://loyalty.local/up`.

## Documentation

- [Implemented features and tenant flags](docs/features.md)
- [Architecture, tenancy, and service operations](docs/architecture.md)
- [API endpoint index](docs/api-contract/endpoints.md) and [OpenAPI snapshot](docs/api-documentation.yaml)
- [Runtime topology](docs/infrastructure-diagram.md) and [database layout](docs/er-diagram.md)
- [Verification checklist](docs/review-checklist.md)
- [Chronological project history](progress.md)

## API and operations

Open `/docs/api` on the relevant local domain for the current Scramble contract.
Use the central host for Central requests and the hospital host for Staff,
Customer, and LPMS. The LPMS path uses the hospital's configured POS slug and
its own integration token. For the route registry, run
`sail artisan route:list --path=api`.

SMSPoh credentials, sender configuration, and receipt settings are managed in
Central. Local SMS uses the log transport. Push delivery uses the tenant's
Firebase credential or a platform credential explicitly shared with that tenant.
Enable push with `FCM_PUSH_ENABLED` after configuring credentials and validating
a matching device token. See [architecture](docs/architecture.md) for details.

UAT and production deployment details are pending confirmation. The repository's
[Dokploy guide](docs/deployment/dokploy-production.md) is a deployment reference.

## License

See [composer.json](composer.json) for package metadata.


## Recording changes

Follow the [shared project history rules](AGENTS.md#shared-project-history). Update the relevant feature guide and append to [progress.md](progress.md) in the same task for every approved step, including documentation and test changes. Record what changed, why, verification and remaining limitations. Keep plans and approval decisions separate.
