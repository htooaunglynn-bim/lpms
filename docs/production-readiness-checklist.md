# Production Readiness Checklist — Central & Pinlon

Actionable go-live runbook for a fresh **AWS EC2 + Dokploy** production deployment of `lpms-backend` serving **Central** (`lpms.bimats.com`) and **Pinlon** (`pinlon-lpms.bimats.com`), with live **SMSPoh Verify v3**, **Firebase FCM push**, **Pinlon POS/LPMS (`pos`)**, web dashboards, and **iOS + Android** customer mobile apps.

Follow each phase in order. Do not advance past a phase until its **Pass Gate** is checked off.

**Related references:**
- [Dokploy deployment guide](deployment/dokploy-production.md)
- [Architecture reference](architecture.md)
- [Implemented features](features.md)
- [Credential security](credential-security.md)
- [Monitoring cleanup & proxy policy](monitoring-cleanup.md)
- [Verification checklist](review-checklist.md)
- [API contract](api-contract/README.md) · [Endpoint index](api-contract/endpoints.md)

---

## Phase 1 — Release & Code Quality Gate (Pre-Deploy)

Run all local checks against a disposable Docker/Sail stack before tagging the release commit.

- [ ] **Freeze release commit** on the production branch (`main`) and verify `composer.lock` is committed with no uncommitted changes (`git status`).
- [ ] **Run full isolated Pest suite** (verify zero failures):
  ```bash
  ./scripts/pest-isolated.sh
  ```
- [ ] **Run OpenAPI grouping check** and confirm [api-documentation.yaml](api-documentation.yaml) and [endpoints.md](api-contract/endpoints.md) match live routes:
  ```bash
  ./vendor/bin/sail pest tests/Feature/OpenApi/ApiDocsGroupingTest.php
  ```
- [ ] **Run Pint style check**:
  ```bash
  ./vendor/bin/sail pint --test
  ```
- [ ] **Run disposable E2E verification scripts** against a local/disposable Pinlon test tenant:
  ```bash
  REDEEM=1 KEEP_DATA=0 PID=PRODCHK01 bash scripts/e2e-api-full.sh
  PID=PRODCHK02 bash scripts/e2e-bill-cancel.sh
  ```
- [ ] **Verify Pinlon tier upgrade matrix** on a disposable test tenant using `scripts/e2e-tier-upgrade.py` (confirms Silver → Gold/Platinum/Diamond with points + distinct services).
- [ ] **Review known open items** (from [progress.md](../progress.md)) and record an explicit go/no-go decision:
  - 7 pre-existing Pint style findings in untouched files (fix or waive before tag).
  - Missing tenant storage asset returning HTTP 500 instead of 404 (fix or accept for launch).

**Pass Gate:** Release SHA is tagged, automated tests and E2E scripts pass, and open items are resolved or signed off.

---

## Phase 2 — AWS Infrastructure, Networking & Off-Server Backups

Follow Parts 1–3 of [dokploy-production.md](deployment/dokploy-production.md).

- [ ] **EC2 instance provisioned**: Ubuntu 24.04 LTS, `t3.large` (2 vCPU, 8 GB RAM) minimum, 30 GB gp3 root volume, SSH key pair stored safely.
- [ ] **Elastic IP** allocated and associated with `lpms-prod`.
- [ ] **Dedicated data disk**: 100 GB gp3 EBS volume attached, formatted `ext4`, mounted at `/var/lib/docker` via `/etc/fstab` **before** installing Dokploy:
  ```bash
  df -h /var/lib/docker
  ```
- [ ] **Daily EBS snapshots** enabled via AWS Data Lifecycle Manager (tag `Backup=daily`, every 24h, retain 7).
- [ ] **Security group (`lpms-prod-sg`)** locked down:
  - Port `22` (SSH): Admin IP only.
  - Port `80` (HTTP) and `443` (HTTPS): `0.0.0.0/0`.
  - Port `3000` (Dokploy): Admin IP only (remove once Dokploy has an HTTPS domain).
  - Ports `3306` (MySQL), `6379` (Redis), `8333` (SeaweedFS): **NOT open**.
- [ ] **Dokploy installed**, admin account created, `bim-lpms` project created in `production` environment.
- [ ] **DNS A records** point to the Elastic IP and resolve cleanly:
  ```bash
  dig +short lpms.bimats.com
  dig +short pinlon-lpms.bimats.com
  ```
- [ ] **Off-server AWS S3 backup bucket** (`bim-lpms-backups-prod`) created in a **different AWS region** from EC2:
  - Block all public access: **ON**.
  - Bucket Versioning: **Enabled**.
  - Default encryption: **SSE-S3**.
  - Lifecycle rule: expire current versions after 30 days, permanently delete noncurrent versions after 7 days.
- [ ] **Least-privilege IAM user** (`dokploy-backup`) scoped only to the backup bucket; added in Dokploy under **Settings → S3 Destinations** (`aws-backups`) with **Test Connection** passing.

**Pass Gate:** `/var/lib/docker` is on the 100 GB EBS volume, internal ports are closed, DNS resolves to the Elastic IP, and Dokploy `aws-backups` test passes.

---

## Phase 3 — Core Services (MySQL, Redis, SeaweedFS)

Follow Parts 4–6 of [dokploy-production.md](deployment/dokploy-production.md).

### 3.1 MySQL (`lpms-db`)
- [ ] Service created with pinned `mysql:8.0`, database `bim_lpms_central`, app user `lpms`, **External Port empty**.
- [ ] Exact Dokploy App Name recorded for `DB_HOST`.
- [ ] `docker/mysql/my.cnf` mounted at `/etc/mysql/conf.d/my.cnf` and service redeployed.
- [ ] Tenant database provisioning privileges granted to the configured DB account (access to `bim_lpms_central` plus `lpms_*` tenant DB creation/migration).
- [ ] **Central backup job** scheduled to `aws-backups` (`0 19 * * *` UTC = 01:30 Myanmar time, prefix `mysql/central/`, keep latest 14) and **manual backup run** verified in S3.
- [ ] **Restore drill completed** into a temporary `restore_test` database and dropped afterward (confirm `.sql.gz` is valid and readable).

### 3.2 Redis (`lpms-redis`)
- [ ] Service created with pinned `redis:7-alpine`, strong hex password, **External Port empty**.
- [ ] Exact Dokploy App Name recorded for `REDIS_HOST`.
- [ ] Persistence and safe eviction policy configured in **Advanced → Command / Args**:
  ```text
  redis-server --requirepass <REDIS_PASSWORD> --appendonly yes --maxmemory 512mb --maxmemory-policy noeviction
  ```
- [ ] Connectivity verified inside `lpms-redis` terminal:
  ```bash
  redis-cli -a <REDIS_PASSWORD> ping
  # Expected: PONG
  ```

### 3.3 SeaweedFS (`lpms-seaweedfs`)
- [ ] Compose service deployed with a **pinned** `chrislusf/seaweedfs:<VERSION>` tag (never `latest`), `dokploy-network` alias `lpms-seaweedfs`, **no domain and no exposed ports**.
- [ ] `lpms` bucket created:
  ```bash
  echo "s3.bucket.create -name lpms" | weed shell
  # Expected: created bucket lpms
  ```
- [ ] `seaweeddata` volume covered by Dokploy Volume Backup to `aws-backups` (or confirmed covered by the daily EBS snapshot).

**Pass Gate:** MySQL restore drill succeeds, Redis returns `PONG` with `noeviction` + AOF, and SeaweedFS bucket `lpms` exists.

---

## Phase 4 — Secrets, Environment & Security Hardening

- [ ] **All secrets generated fresh** and stored in the team password manager (MySQL root, MySQL app user, Redis password, SeaweedFS access/secret keys).
- [ ] **`APP_KEY` backed up separately** from database backups in access-controlled secret storage. Never run `key:generate` once production data exists.
- [ ] **No `.env*` files** in Git or Docker image (`.dockerignore` verified).
- [ ] **No obsolete `VIGILANCE_*` env vars** present in Dokploy.
- [ ] **Production environment variables verified** on `lpms-backend`:
  ```env
  APP_ENV=production
  APP_DEBUG=false
  APP_KEY=<preserved key>
  APP_URL=https://lpms.bimats.com
  APP_TIMEZONE=Asia/Yangon

  CENTRAL_DOMAIN=lpms.bimats.com
  APP_DOMAIN=bimats.com
  TENANT_DB_PREFIX=lpms_

  DB_CONNECTION=mysql
  DB_HOST=<lpms-db App Name>
  DB_PORT=3306
  DB_DATABASE=bim_lpms_central
  DB_USERNAME=lpms
  DB_PASSWORD=<MySQL app password>

  CACHE_STORE=redis
  SESSION_DRIVER=redis
  QUEUE_CONNECTION=redis
  REDIS_CLIENT=predis
  REDIS_HOST=<lpms-redis App Name>
  REDIS_PORT=6379
  REDIS_PASSWORD=<Redis password>

  SANCTUM_STATEFUL_DOMAINS=<exact Central and Pinlon web dashboard hosts>

  FILESYSTEM_DISK=s3
  AWS_ACCESS_KEY_ID=<SEAWEEDFS_ACCESS_KEY>
  AWS_SECRET_ACCESS_KEY=<SEAWEEDFS_SECRET_KEY>
  AWS_DEFAULT_REGION=us-east-1
  AWS_BUCKET=lpms
  AWS_ENDPOINT=http://lpms-seaweedfs:8333
  AWS_USE_PATH_STYLE_ENDPOINT=true

  SMS_ENABLED=true
  SMS_DRIVER=smspoh
  SMSPOH_BASE_URL=https://v3.smspoh.com/api
  SMS_LOW_BALANCE=10000

  FCM_PUSH_ENABLED=true
  TELESCOPE_ENABLED=false

  REVIEWER_DEMO_ACCOUNTS=<+95xxxxxxxxx:xxxxxx,+95yyyyyyyyy:yyyyyy>

  LOG_CHANNEL=stderr
  LOG_LEVEL=error
  ```
- [ ] **SMTP mail settings** (`MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`) configured and tested for central/hospital admin notifications.
- [ ] **Proxy-trust policy acknowledged**: Per [monitoring-cleanup.md](monitoring-cleanup.md), `APP_ENV=production` does **not** trust forwarded proxy headers. Confirm rate-limiting (`RATE_LIMIT_*`) and logged client IPs behind Traefik are acceptable before opening public traffic.

**Pass Gate:** Every required env var is set, `APP_DEBUG=false`, `TELESCOPE_ENABLED=false`, and `APP_KEY` is backed up off-server.

---

## Phase 5 — Backend Deployment & Runtime Health

Follow Part 7 of [dokploy-production.md](deployment/dokploy-production.md).

- [ ] **Single replica enforced**: `lpms-backend` runs as **exactly 1 replica** (multiple replicas would duplicate scheduled jobs).
- [ ] **Domains configured in Dokploy** (port `8080`, HTTPS ON, Let's Encrypt, **zero** manual Traefik labels):
  - `lpms.bimats.com`
  - `pinlon-lpms.bimats.com`
- [ ] **Initial deploy succeeded**; Dokploy Logs show storage link, central migrations, and framework caching completed without errors.
- [ ] **One-time tenant migration and seeders executed** in `lpms-backend` Terminal:
  ```bash
  php artisan tenants:migrate --force
  php artisan tenants:seed --class=PermissionsSeeder --force
  php artisan tenants:seed --class=NotificationRegistrySeeder --force
  ```
- [ ] **Credential encryption check** passes cleanly:
  ```bash
  php artisan credentials:encrypt --dry-run
  # Expected: plaintext=0, errors=0, conflicts=0
  ```
- [ ] **All 4 core processes running**:
  ```bash
  ps -eo user,args | grep -E "artisan|php-fpm: master|nginx: master" | grep -v grep
  ```
- [ ] **Horizon is active**:
  ```bash
  php artisan horizon:status
  # Expected: Horizon is running.
  ```
- [ ] **All 13 scheduled tasks registered** (`points:expire`, `wallet:expire`, `notifications:points-expiry-reminder`, `announcements:expire`, `policies:expire`, `customers:unlink-over-age`, `rewards:sync-status`, `pos:prune-scan-tokens`, `otp:prune`, `audit:prune`, `monitoring:prune`, `sms:prune`, `alerts:scan`):
  ```bash
  php artisan schedule:list
  ```
- [ ] **SeaweedFS read/write smoke test** passes (and removes test file):
  ```bash
  php artisan tinker --execute='Storage::put("smoke.txt","ok"); echo Storage::get("smoke.txt"); Storage::delete("smoke.txt");'
  # Expected: ok
  ```
- [ ] **HTTPS health check** from outside the server:
  ```bash
  curl -I https://lpms.bimats.com/up
  curl -I https://pinlon-lpms.bimats.com/up
  # Expected: HTTP/2 200 on both with valid Let's Encrypt certificate
  ```
- [ ] **Dokploy container status** shows `healthy`.

**Pass Gate:** Health endpoints return `HTTP/2 200` over valid TLS, Horizon + scheduler + SeaweedFS checks pass, and `credentials:encrypt --dry-run` is clean.

---

## Phase 6 — Pinlon Tenant Provisioning & Configuration

- [ ] **Central super-admin account** created (via `php artisan` / Central setup) with strong password and MFA/access controls.
- [ ] **Pinlon tenant provisioned** with domain `pinlon-lpms.bimats.com` and status `active`.
- [ ] **Pinlon tenant database backup job added** in Dokploy `lpms-db → Backups` **the same day**:
  - Database: `lpms_pinlon` (verify exact name with `SHOW DATABASES LIKE 'lpms\_%'`).
  - Destination: `aws-backups`, prefix `mysql/tenant-pinlon/`, cron `5 19 * * *`, keep latest `14`.
  - Run one manual backup and confirm `.sql.gz` lands in S3.
- [ ] **Pinlon feature flags verified** (per `config/tenant-features.php`):
  - **ON:** `invoice_qr_earn`, `pos_integration`, `point_payment_qr`, `rewards_catalog`, `family_accounts`, `announcements`, `chat_support`.
  - **OFF:** `wallet`, `identity_verification`, `staff_settings`, `point_types` (unless explicitly approved).
- [ ] **Pinlon tier upgrade policy verified** in Central:
  - Mode: points + lifetime distinct services.
  - Thresholds: Silver (starting tier), Gold (2 services), Platinum (3 services), Diamond (4 services) plus configured point minimums.
  - `points.department_formulas` configured with active departments and stable `service_id` values.
- [ ] **Pinlon POS/LPMS configuration verified**:
  - POS slug set to `pos` (serves `/api/v1/public/pos/*`).
  - Tenant-scoped LPMS bearer token (`lpms_…`) generated in Central and delivered securely to Pinlon POS team.
- [ ] **Pinlon staff accounts & notifications**:
  - Initial Pinlon hospital admin account created; staff roles and permissions verified.
  - Hospital admin notification recipients configured for Central change alerts.
  - Content seeded/published (tiers, tier icons/cards, login screen, policies/terms, FAQs, support contacts, emergency hotlines).

**Pass Gate:** `lpms_pinlon` is backed up to S3, feature flags/tier rules/POS slug match Pinlon's launch spec, and staff admin can sign in.

---

## Phase 7 — External Integrations (SMSPoh, Firebase FCM, Pinlon POS)

### 7.1 SMSPoh Verify v3 & Delivery Receipts
- [ ] **SMSPoh credentials & sender ID** uploaded in Central (masked in API response, encrypted in `sms_gateway_configs`).
- [ ] **Pinlon OTP Verify template** saved in Central (with audit reason).
- [ ] **Account balance** confirmed comfortably above `SMS_LOW_BALANCE` (`10000` MMK).
- [ ] **Delivery receipt webhook** configured in the SMSPoh portal to:
  ```text
  https://lpms.bimats.com/webhook/smspoh-v3-delivery-receipt
  ```
- [ ] **Live Myanmar SMS OTP test** passed: request OTP for a real Myanmar phone number, receive SMS, verify code, confirm Central SMS log records provider acceptance.

### 7.2 Firebase FCM Push Notifications
- [ ] **Firebase service-account JSON** uploaded in Central (Pinlon tenant credential, or platform credential with sharing enabled for Pinlon).
- [ ] **Credential validated** in Central against a real mobile device token.
- [ ] **`FCM_PUSH_ENABLED=true`** active and **Horizon restarted** after final credential/env confirmation.
- [ ] **Test push notification** dispatched and received on a physical device; Central/tenant logs show zero credential or auth errors.

### 7.3 Pinlon POS / LPMS Integration
- [ ] **Health check** passes with Pinlon's bearer token:
  ```bash
  curl -fsS -H "Authorization: Bearer <PINLON_LPMS_TOKEN>" \
    https://pinlon-lpms.bimats.com/api/v1/public/pos/health
  ```
- [ ] **Live POS handshake** verified with Pinlon POS team on a test customer:
  - Customer lookup returns expected `distinct_services_used` and `services_used`.
  - Earn and redeem succeed and are idempotent on duplicate reference replay.
  - Same-day bill cancellation reverses points cleanly.
- [ ] **Test POS records cleaned up** (or isolated to a designated QA customer account).

**Pass Gate:** Real SMS OTP delivers, real FCM push delivers, and Pinlon POS health + earn/redeem/cancel succeed.

---

## Phase 8 — Mobile App (iOS & Android) & Store Readiness

- [ ] **Production API base URL** in both iOS and Android release builds points to `https://pinlon-lpms.bimats.com` (no local/UAT URLs).
- [ ] **TLS / ATS check**: iOS (App Transport Security) and Android accept the Let's Encrypt certificate chain with no pinning or mixed-content errors.
- [ ] **App Store & Play Store reviewer demo accounts** seeded in Pinlon (so Apple/Google reviewers can sign in without Myanmar SMS):
  ```bash
  php artisan reviewer:seed-demo --tenant=<pinlon_tenant_id>
  ```
  - Verify each phone/code pair in `REVIEWER_DEMO_ACCOUNTS` logs in cleanly on both iOS and Android without triggering SMSPoh.
- [ ] **Push notifications on both platforms**:
  - **iOS**: APNs key/certificate configured in Firebase Console, device registers token via Customer API, push received in foreground and background.
  - **Android**: `google-services.json` matches Firebase project, device registers token, push received in foreground and background.
- [ ] **End-to-end customer smoke test on both iOS and Android**:
  - [ ] OTP registration & login (real Myanmar SIM).
  - [ ] Profile view, personal QR display, and onboarding QR.
  - [ ] Invoice QR scan to earn points; balance & transaction history update.
  - [ ] Tier progress displays `distinct_services_used` and `services_used`.
  - [ ] Rewards catalog browsing & voucher redemption.
  - [ ] Family account linking & announcements feed.
  - [ ] Support chat send/receive and unread count.
  - [ ] Logout revokes token.
  - [ ] **Mobile account deletion** flow works end-to-end (required for Apple App Store & Google Play approval).

**Pass Gate:** Both iOS and Android release candidates pass all core flows, push delivery, reviewer login, and account deletion against production.

---

## Phase 9 — Client Handshake & Tenant Isolation Checks

- [ ] **Central web dashboard**:
  - Admin login works against `https://lpms.bimats.com`.
  - Fleet metrics, system health, alerts, and Pinlon tenant settings load with zero 4xx/5xx errors.
  - Tenant write requires trimmed `reason` (3–500 chars); **Notify hospital admins** starts unchecked and sends only when opted in.
- [ ] **Pinlon staff web dashboard**:
  - Staff login works against `https://pinlon-lpms.bimats.com` (confirms `SANCTUM_STATEFUL_DOMAINS` and CORS).
  - Dashboard, Customers (including `distinct_services_used`), Tier Management, Point Rules, Rewards, Chat, and Reports load cleanly with no browser console errors.
- [ ] **Tenant & host boundary checks**:
  - Central API route called on `https://pinlon-lpms.bimats.com` is rejected.
  - Pinlon staff/customer token called on `https://lpms.bimats.com` is rejected with `401`.
  - Unauthenticated requests to protected Staff, Customer, and POS routes return `401`.
- [ ] **API documentation policy**:
  - Confirm `/docs/api` on `pinlon-lpms.bimats.com` shows the `POS` section (not `LPMS`), or confirm if public docs access is intentionally restricted/enabled.

**Pass Gate:** Central and Pinlon web dashboards operate cleanly and cross-host/unauthenticated access is blocked.

---

## Phase 10 — Go-Live Monitoring, Rollback Plan & Sign-Off

### Post-Launch Monitoring (First 24–72 Hours)
- [ ] Watch Dokploy `lpms-backend` **Logs** for 5xx errors or uncaught exceptions.
- [ ] Check Horizon queue throughput and failed jobs (`php artisan horizon:status` / failed jobs table).
- [ ] Monitor Central **Alerts** (`alerts:scan`) and `tenant_issues` / `tenant_task_runs`.
- [ ] Confirm first automated nightly backups (01:30 Myanmar time) appear in S3 for both `mysql/central/` and `mysql/tenant-pinlon/`.
- [ ] Check disk usage on `/var/lib/docker` (`df -h /var/lib/docker`).

### Emergency Kill Switches & Rollback
- **Stop outbound SMS immediately:** set `SMS_ENABLED=false` in Dokploy env and redeploy.
- **Stop outbound FCM push immediately:** set `FCM_PUSH_ENABLED=false` in Dokploy env and redeploy.
- **Application rollback:** redeploy the previous known-good Git commit/tag in Dokploy; keep `APP_KEY` unchanged.
- **Database rollback:** restore the latest verified `.sql.gz` from `aws-backups` into MySQL (never regenerate `APP_KEY`, or encrypted SMS/FCM credentials become unreadable).

### Go-Live Sign-Off

| Role | Name | Verification Scope | Date | Sign-Off |
| --- | --- | --- | --- | --- |
| Backend / DevOps Lead | | Phases 1–5, 10 (Infra, Dokploy, Backups, Runtime) | | [ ] |
| Central / Pinlon Ops | | Phases 6–7 (Pinlon config, SMSPoh, FCM, POS) | | [ ] |
| Mobile Lead (iOS/Android) | | Phase 8 (Store builds, Reviewer accounts, Push, Flows) | | [ ] |
| QA / Product Owner | | Phase 9 & Final Go-Live Approval | | [ ] |
