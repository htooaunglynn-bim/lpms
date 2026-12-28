# Production deployment on AWS with Dokploy

> Deployment reference. Confirm actual UAT and production settings with the project owner before applying it. Use the current [environment template](../../.env.example) and [architecture](../architecture.md) for application configuration.

This guide deploys **bim-lpms** to one AWS EC2 server running Dokploy, as **four separate Dokploy services**:

| # | Dokploy service | Type in Dokploy | What runs inside |
|---|---|---|---|
| 1 | `lpms-db` | Database → MySQL | MySQL 8.0, with scheduled backups to S3 |
| 2 | `lpms-redis` | Database → Redis | Redis 7 (cache, sessions, queues) |
| 3 | `lpms-seaweedfs` | Compose | SeaweedFS (S3-compatible file storage) |
| 4 | `lpms-backend` | Application (Dockerfile) | nginx + php-fpm + Horizon + scheduler |

Follow the parts in order. Each part ends with a **Check** step. Don't continue until it passes.

> **Tested locally (2026-11-30)** with the same four services on one Docker network:
> the image built, migrations ran on start, `/up` returned 200, the container became `healthy`,
> Horizon processed a queued job, the scheduler listed its tasks, a file was written to and read from
> SeaweedFS through Laravel's `s3` disk, and a MySQL dump was uploaded to an S3 bucket, downloaded
> and restored (45 tables).

---

## Part 0: Before you start

### 0.1 What you need

- An AWS account.
- A domain whose DNS you control. This guide uses `lpms.bimats.com` and `pinlon-lpms.bimats.com`.
- Access to the GitLab repo `gitlab.bimats.com/web-dev/bim-lpms/backend`.
- Your production values from `.env.prod`. **Never commit this file.**
- Firebase service-account credentials for the hospital apps that will send push notifications. Configure them through Central.

### 0.2 Generate the secrets now

Run these on your Mac and save the results in your password manager:

```bash
openssl rand -base64 24   # MySQL root password
```

```bash
openssl rand -base64 24   # MySQL app user password
```

```bash
openssl rand -hex 24      # Redis password (hex: no special characters)
```

```bash
openssl rand -hex 16      # SeaweedFS access key
```

```bash
openssl rand -hex 32      # SeaweedFS secret key
```

Reuse the existing `APP_KEY` from `.env.prod`. **Don't generate a new one.** If it changes, the app can't read data it encrypted earlier.

---

## Part 1: AWS server

### 1.1 Launch the EC2 instance

1. In the AWS Console, open **EC2 → Launch instance**.
2. **Name:** `lpms-prod`
3. **AMI:** Ubuntu Server 24.04 LTS (64-bit x86).
4. **Instance type:** `t3.large` (2 vCPU, 8 GB) at minimum. Running MySQL, Redis, SeaweedFS and the app on one machine needs that much memory.
5. **Key pair:** create one or pick an existing one. Keep the `.pem` file safe.
6. **Network settings → Create security group** `lpms-prod-sg` with these inbound rules:

   | Type | Port | Source | Why |
   |---|---|---|---|
   | SSH | 22 | **My IP** | Server access |
   | HTTP | 80 | 0.0.0.0/0 | Website, Let's Encrypt |
   | HTTPS | 443 | 0.0.0.0/0 | Website |
   | Custom TCP | 3000 | **My IP** | Dokploy panel (only until a domain is set for it) |

   **Don't open** 3306 (MySQL), 6379 (Redis) or 8333 (SeaweedFS). These services must stay internal.
7. **Storage:** 30 GB gp3 for the root disk.
8. Click **Launch instance**.

### 1.2 Give the server a fixed IP

1. Open **EC2 → Elastic IPs → Allocate Elastic IP address → Allocate**.
2. Select the new IP, then **Actions → Associate** with `lpms-prod`.

### 1.3 Add a data disk

All data (MySQL, Redis, SeaweedFS) lives in Docker volumes. Put them on a separate EBS volume so you can snapshot it and resize it on its own.

1. Open **EC2 → Volumes → Create volume**: gp3, **100 GB**, in the **same Availability Zone** as the instance.
2. **Actions → Attach volume** to `lpms-prod`.
3. SSH into the server:

   ```bash
   ssh -i lpms.pem ubuntu@<ELASTIC_IP>
   ```

4. Find the new disk. It's usually `nvme1n1` and has no mountpoint:

   ```bash
   lsblk
   ```

5. Format the disk and mount it as Docker's data folder. **Do this before installing Dokploy.**

   ```bash
   sudo mkfs.ext4 /dev/nvme1n1
   ```

   ```bash
   sudo mkdir -p /var/lib/docker
   ```

   ```bash
   echo "UUID=$(sudo blkid -s UUID -o value /dev/nvme1n1) /var/lib/docker ext4 defaults,nofail 0 2" | sudo tee -a /etc/fstab
   ```

   ```bash
   sudo mount -a && df -h /var/lib/docker
   ```

### 1.4 Turn on daily EBS snapshots

This is a second safety net in addition to the database backups.

1. Open **EC2 → Lifecycle Manager → Create lifecycle policy → EBS snapshot policy**.
2. **Target:** volumes tagged `Backup = daily`. Add that tag to the data volume.
3. **Schedule:** every 24 hours. **Retain:** 7.

**Check:** `df -h /var/lib/docker` shows the 100 GB disk.

---

## Part 2: Install Dokploy

1. On the server, run:

   ```bash
   curl -sSL https://dokploy.com/install.sh | sudo sh
   ```

2. Open `http://<ELASTIC_IP>:3000` and create the admin account.
3. Optional but recommended: give the panel its own domain.
   1. Add a DNS **A record** `dokploy.bimats.com` → `<ELASTIC_IP>`.
   2. In Dokploy, go to **Settings → Web Server → Domain**, enter `dokploy.bimats.com` and turn on HTTPS with Let's Encrypt.
   3. Remove the port 3000 rule from the security group.

### 2.1 Point the app domains at the server

In your DNS provider, add these records:

| Type | Name | Value |
|---|---|---|
| A | `lpms` | `<ELASTIC_IP>` |
| A | `pinlon-lpms` | `<ELASTIC_IP>` |

Add one more A record for each new tenant (`<tenant>-lpms`).

### 2.2 Create a project

1. Open **Projects → Create Project**.
2. **Name:** `bim-lpms`. Use the **production** environment.

All four services below go inside this project. They then share Dokploy's internal network (`dokploy-network`) and reach each other by **App Name**.

**Check:** you can log in to Dokploy and the `bim-lpms` project exists.

---

## Part 3: S3 destinations (for backups)

Dokploy stores backups in an **S3 Destination**. You set it up once and every database backup uses it.

> **Why backups go to AWS S3 and not to SeaweedFS:**
> SeaweedFS runs on the same server as MySQL. If the server or its disk is lost, backups stored on
> it are lost too. Backups must go **off the server**, so use a real AWS S3 bucket.

### 3.1 Create the backup bucket

1. Open **AWS Console → S3 → Create bucket**.
2. **Bucket name:** `bim-lpms-backups-prod`. Names must be globally unique, so add a suffix if it's taken.
3. **Region:** pick a **different region** from the EC2 server, for example server in `ap-southeast-1` and backups in `ap-northeast-1`. A whole-region outage then can't take both out.
4. **Block all public access:** leave **ON**.
5. **Bucket Versioning:** **Enable**. A deleted or overwritten backup can then be recovered.
6. **Default encryption:** SSE-S3. This is the default.
7. Click **Create bucket**.

### 3.2 Delete old backups automatically

1. Open the bucket's **Management** tab, then **Create lifecycle rule**.
2. **Name:** `expire-old-backups`. **Apply to all objects.**
3. Tick **Expire current versions of objects** and set it to **30 days**.
4. Tick **Permanently delete noncurrent versions of objects** and set it to **7 days**.
5. Click **Create rule**.

### 3.3 Create an IAM user that can only reach this bucket

1. Open **IAM → Policies → Create policy → JSON** and paste this, replacing the bucket name if yours differs:

   ```json
   {
     "Version": "2012-10-17",
     "Statement": [
       {
         "Effect": "Allow",
         "Action": ["s3:ListBucket", "s3:GetBucketLocation"],
         "Resource": "arn:aws:s3:::bim-lpms-backups-prod"
       },
       {
         "Effect": "Allow",
         "Action": ["s3:PutObject", "s3:GetObject", "s3:DeleteObject"],
         "Resource": "arn:aws:s3:::bim-lpms-backups-prod/*"
       }
     ]
   }
   ```

   **Name:** `lpms-backup-s3` → **Create policy**.
2. Open **IAM → Users → Create user**. **Name:** `dokploy-backup`. **Don't** give it console access.
3. On the permissions page, choose **Attach policies directly** and select `lpms-backup-s3`. Then **Create user**.
4. Open the user, then **Security credentials → Create access key**. Choose **Application running outside AWS** and click **Create**.
5. Copy the **Access key ID** and **Secret access key** now. AWS shows the secret only once.

### 3.4 Add the destination in Dokploy

1. In Dokploy, open **Settings → S3 Destinations → Add Destination**.
2. Fill in:

   | Field | Value |
   |---|---|
   | Name | `aws-backups` |
   | Provider | `AWS` (or `S3 compatible`) |
   | Access Key Id | from step 3.3 |
   | Secret Access Key | from step 3.3 |
   | Region | the bucket's region, e.g. `ap-northeast-1` |
   | Endpoint | `https://s3.ap-northeast-1.amazonaws.com` (match the region) |
   | Bucket | `bim-lpms-backups-prod` |

3. Click **Test Connection**. It must say the connection works.
4. Click **Create**.

**Check:** `aws-backups` appears in the S3 Destinations list, and the connection test passed.

---

## Part 4: Database service (`lpms-db`)

### 4.1 Create MySQL

1. Open **Project `bim-lpms` → Create Service → Database → MySQL**.
2. Fill in:

   | Field | Value |
   |---|---|
   | Name | `lpms-db` |
   | App Name | `lpms-db`. **Write down the final App Name** (Dokploy may add a suffix such as `lpms-db-x1y2z3`). This is `DB_HOST`. |
   | Database Name | `bim_lpms_central` |
   | Database User | `lpms` |
   | Database Password | the app user password from 0.2 |
   | Root Password | the root password from 0.2 |
   | Docker Image | `mysql:8.0` |

3. Click **Create**, then **Deploy**.
4. Leave **External Port empty**, so MySQL is never exposed to the internet.

### 4.2 Use the project's MySQL settings

Your repo has `docker/mysql/my.cnf`. Copy its settings into Dokploy:

1. Open `lpms-db`, then **Advanced → Mounts → Add Mount**.
2. **Type:** File mount. **Mount path:** `/etc/mysql/conf.d/my.cnf`. **Content:** paste the contents of `docker/mysql/my.cnf`.
3. **Save**, then **Redeploy**.

### 4.3 Grant tenant database privileges

Tenancy derives the tenant connection from the central connection. The application database user needs access to the central schema and the privileges required to provision and migrate databases for the configured tenant prefix. Use a separate privileged operator account to grant those rights.

### 4.4 Schedule backups

**Important:** a Dokploy backup job backs up **one database**. This app has the **central** database plus **one database per tenant**, so each one needs its own backup job.

1. Open `lpms-db` → **Backups → Create Backup**.
2. Fill in for the **central** database:

   | Field | Value |
   |---|---|
   | Destination | `aws-backups` |
   | Database | `bim_lpms_central` |
   | Schedule (cron) | `0 19 * * *`: every day at 19:00 UTC = 01:30 Myanmar time |
   | Prefix | `mysql/central/` |
   | Keep latest | `14` |
   | Enabled | ON |

3. Click **Create**, then click **Run Manual Backup** (the play button) once.
4. After the tenants exist (Part 7), repeat this for **each tenant database**:
   - Database: `lpms_<tenant>`, e.g. `lpms_pinlon`
   - Prefix: `mysql/tenant-<tenant>/`
   - Schedule: same cron, or stagger it by a few minutes (`5 19 * * *`, `10 19 * * *`, …)

> **Rule:** whenever you onboard a new tenant, add a backup job for its database the same day.
> To list all tenant databases, open `lpms-db` → **Terminal** and run
> `mysql -uroot -p -e "SHOW DATABASES LIKE 'lpms\_%'"`.

5. **Optional, whole-volume backup:** if your Dokploy version has **Volume Backups**, add one for the MySQL data volume to `aws-backups`, weekly. It covers every database at once, including tenants you forgot to add.

### 4.5 Practise a restore

Do this once now, so you know restoring works before you need it.

1. In the AWS S3 console, open `bim-lpms-backups-prod/mysql/central/` and download the newest `.sql.gz` file.
2. On the server, restore it into a **test** database. Never restore over production to practise.

   ```bash
   docker ps --filter name=lpms-db --format '{{.Names}}'
   ```

   ```bash
   gunzip -c central.sql.gz | sed 's/bim_lpms_central/restore_test/g' | docker exec -i <db-container-name> mysql -uroot -p'<ROOT_PASSWORD>'
   ```

   ```bash
   docker exec <db-container-name> mysql -uroot -p'<ROOT_PASSWORD>' -e "SHOW TABLES FROM restore_test"
   ```

3. Remove the test database:

   ```bash
   docker exec <db-container-name> mysql -uroot -p'<ROOT_PASSWORD>' -e "DROP DATABASE restore_test"
   ```

Dokploy's **Backups** tab also has a **Restore** button that restores a chosen backup file into the service.

**Check:** a `.sql.gz` file appears under `mysql/central/` in the S3 bucket.

---

## Part 5: Redis service (`lpms-redis`)

1. Open **Project `bim-lpms` → Create Service → Database → Redis**.
2. Fill in:

   | Field | Value |
   |---|---|
   | Name | `lpms-redis` |
   | App Name | `lpms-redis`. **Write down the final App Name**. This is `REDIS_HOST`. |
   | Password | the Redis password from 0.2 |
   | Docker Image | `redis:7-alpine` |

3. Click **Create**, but **don't deploy yet**.
4. Turn on persistence and a memory limit. Open **Advanced → Command / Args** and set:

   ```text
   redis-server --requirepass <REDIS_PASSWORD> --appendonly yes --maxmemory 512mb --maxmemory-policy noeviction
   ```

   - `--appendonly yes` saves queued jobs to disk, so jobs survive a restart.
   - `noeviction` stops Redis from silently deleting queued jobs when memory is full. Your old compose used `allkeys-lru`, which can delete jobs.
5. Click **Deploy**. Leave **External Port empty**.

**Check:** open `lpms-redis` → **Terminal**, run `redis-cli -a <REDIS_PASSWORD> ping` and get `PONG`.

---

## Part 6: SeaweedFS service (`lpms-seaweedfs`)

SeaweedFS stores the app's uploaded files: images, QR codes, exports. Laravel talks to it as an S3 server.

### 6.1 Create the compose service

1. Open **Project `bim-lpms` → Create Service → Compose**.
2. **Name:** `lpms-seaweedfs`. **Source:** Raw (paste the compose below).
3. Paste:

   ```yaml
   services:
     seaweedfs:
       # Replace <VERSION> with an exact tag from https://hub.docker.com/r/chrislusf/seaweedfs/tags
       # and only change it on purpose. Never deploy "latest" in production.
       image: chrislusf/seaweedfs:<VERSION>
       restart: unless-stopped
       environment:
         S3_ACCESS_KEY: ${SEAWEEDFS_ACCESS_KEY}
         S3_SECRET_KEY: ${SEAWEEDFS_SECRET_KEY}
       entrypoint: ["/bin/sh", "-c"]
       command:
         - |
           mkdir -p /etc/seaweedfs
           echo "{\"identities\":[{\"name\":\"laravel\",\"credentials\":[{\"accessKey\":\"$$S3_ACCESS_KEY\",\"secretKey\":\"$$S3_SECRET_KEY\"}],\"actions\":[\"Admin\",\"Read\",\"Write\",\"List\",\"Tagging\"]}]}" > /etc/seaweedfs/s3.json
           exec weed server -dir=/data -s3 -s3.port=8333 -s3.config=/etc/seaweedfs/s3.json
       volumes:
         - seaweeddata:/data
       networks:
         dokploy-network:
           aliases:
             - lpms-seaweedfs

   volumes:
     seaweeddata:

   networks:
     dokploy-network:
       external: true
   ```

4. Open the **Environment** tab and add:

   ```env
   SEAWEEDFS_ACCESS_KEY=<from 0.2>
   SEAWEEDFS_SECRET_KEY=<from 0.2>
   ```

5. Click **Deploy**. **Don't add a domain or open any ports.** The `lpms-seaweedfs` alias lets the backend reach it at `http://lpms-seaweedfs:8333`.

### 6.2 Create the bucket

1. Open `lpms-seaweedfs` → **Terminal** (or SSH in and `docker exec -it <seaweedfs-container> sh`).
2. Run:

   ```bash
   echo "s3.bucket.create -name lpms" | weed shell
   ```

   Expected output: `created bucket lpms`.

### 6.3 Back up SeaweedFS too

Uploaded files aren't in the MySQL backups. Protect them in one of two ways:

- **Volume Backups** (if your Dokploy version has them): back up the `seaweeddata` volume to `aws-backups`, daily, prefix `seaweedfs/`.
- **Otherwise:** the daily EBS snapshot from Part 1.4 covers it.

> **Long-term option:** you can store app files directly in AWS S3 instead of SeaweedFS. That means
> nothing to back up and nothing to maintain. You'd only change the `AWS_*` env vars on the backend
> and stop the SeaweedFS service, with no code changes.

**Check:** `weed shell` printed `created bucket lpms`.

---

## Part 7: Backend service (`lpms-backend`)

### 7.1 Connect GitLab

1. In Dokploy, open **Settings → Git → GitLab → Add**.
2. Follow Dokploy's steps to create a GitLab application. Because GitLab is self-hosted, set the **GitLab URL** to `https://gitlab.bimats.com`.
3. Authorize it and make sure `web-dev/bim-lpms/backend` shows up.

   If OAuth isn't possible on your GitLab, use **Git (SSH)** as the source instead: add Dokploy's **deploy key** (Settings → SSH Keys) to the repo as a read-only deploy key, and use the URL `ssh://git@gitlab.bimats.com:2224/web-dev/bim-lpms/backend.git`.

### 7.2 Create the application

1. Open **Project `bim-lpms` → Create Service → Application**.
2. **Name:** `lpms-backend`.
3. **General → Provider:** GitLab → repository `web-dev/bim-lpms/backend` → **Branch:** your production branch (e.g. `main`).
4. **Build Type:** `Dockerfile`. **Dockerfile path:** `Dockerfile`. **Context:** `.`
5. Click **Save**.

### 7.3 Environment variables

Open the **Environment** tab and paste your `.env.prod` with these values changed:

```env
APP_ENV=production
APP_DEBUG=false
APP_KEY=<existing key from .env.prod>
APP_URL=https://lpms.bimats.com

DB_CONNECTION=mysql
DB_HOST=<App Name of lpms-db, e.g. lpms-db-x1y2z3>
DB_PORT=3306
DB_DATABASE=bim_lpms_central
DB_USERNAME=lpms
DB_PASSWORD=<MySQL app user password>

TENANT_DB_PREFIX=lpms_
CENTRAL_DOMAIN=<central dashboard API hostname>
APP_DOMAIN=<base host for tenant CORS rules>

CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
SMS_DRIVER=smspoh
FCM_PUSH_ENABLED=false

REDIS_CLIENT=predis
REDIS_HOST=<App Name of lpms-redis>
REDIS_PORT=6379
REDIS_PASSWORD=<Redis password>

FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=<SEAWEEDFS_ACCESS_KEY>
AWS_SECRET_ACCESS_KEY=<SEAWEEDFS_SECRET_KEY>
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=lpms
AWS_ENDPOINT=http://lpms-seaweedfs:8333
AWS_USE_PATH_STYLE_ENDPOINT=true

LOG_CHANNEL=stderr
LOG_LEVEL=error
```

Notes:
- `LOG_CHANNEL=stderr` sends Laravel logs to Dokploy's **Logs** tab instead of a file inside the container.
- Leave out `DB_ROOT_PASSWORD`, `SEAWEEDFS_*` and `SEAWEEDFS_BUCKET`. The backend doesn't use them.
- The image already sets OPcache, the `AUTORUN_*` steps and the PHP limits. Add them here only to override.

### 7.4 Firebase and SMS delivery

Apply central migrations. Upload a tenant service-account credential in
Central, or upload the platform credential and allow sharing for that tenant.
Validate the saved credential with a matching mobile device token before
enabling `FCM_PUSH_ENABLED`. Restart long-running workers after changing
application configuration. Configure SMSPoh credentials, sender settings, and
the receipt callback in Central.

### 7.5 Domains and HTTPS

There's no CloudFront or load balancer in front of the server. Traefik, which Dokploy installs, receives traffic on ports 80/443 and gets free HTTPS certificates from Let's Encrypt.

> **Don't add Traefik labels.** The `traefik.*` labels in the old `docker-compose.prod.yml` are not
> used. Dokploy writes the routing for you from the **Domains** tab. Adding your own labels creates
> conflicting routers.

1. **Check DNS first.** The A records from Part 2.1 must already point at the Elastic IP, otherwise Let's Encrypt fails. Run this on your Mac; it must print your Elastic IP:

   ```bash
   dig +short lpms.bimats.com
   ```

   ```bash
   dig +short pinlon-lpms.bimats.com
   ```

2. Open `lpms-backend` → **Domains** → **Add Domain**:

   | Field | Value |
   |---|---|
   | Host | `lpms.bimats.com` |
   | Path | `/` |
   | Container Port | `8080` |
   | HTTPS | ON |
   | Certificate Provider | Let's Encrypt |

3. Click **Create**, then add a second domain the same way for `pinlon-lpms.bimats.com`.
4. Later, add one domain for each new tenant (`<tenant>-lpms.bimats.com`). Each tenant needs its own entry, because Dokploy's normal Let's Encrypt setup can't issue a wildcard (`*.bimats.com`) certificate.

Requests to `http://` are redirected to `https://` automatically. The certificate is issued on the first request after deploy and renews by itself. You test it in 7.7.

### 7.6 Deploy

1. Click **Deploy** and watch the **Deployments** log. The first build takes about 3–5 minutes.
2. When it finishes, open the **Logs** tab. You should see, in this order:

   ```text
   🔐 Running storage link ...
   🚀 Running migrations for default database
     ... DONE
      INFO  Caching framework bootstrap, configuration, and metadata.
   ```

3. Run the one-time setup steps. Open **Terminal** on `lpms-backend` and run each command:

   ```bash
   php artisan tenants:migrate --force
   ```

   ```bash
   php artisan tenants:seed --class=PermissionsSeeder --force
   ```

   ```bash
   php artisan tenants:seed --class=NotificationRegistrySeeder --force
   ```

### 7.7 Check that the backend works

Run these in the `lpms-backend` **Terminal**:

1. All four processes are running:

   ```bash
   ps -eo user,args | grep -E "artisan|php-fpm: master|nginx: master" | grep -v grep
   ```

   You should see `php-fpm`, `nginx`, `php artisan horizon` (plus its workers) and `php artisan schedule:work`.

2. Horizon is up:

   ```bash
   php artisan horizon:status
   ```

   Expected: `Horizon is running.`

3. The scheduler has its tasks:

   ```bash
   php artisan schedule:list
   ```

4. File storage works:

   ```bash
   php artisan tinker --execute='Storage::put("smoke.txt","ok"); echo Storage::get("smoke.txt");'
   ```

   Expected: `ok`.

5. From your Mac, the site is up:

   ```bash
   curl -I https://lpms.bimats.com/up
   ```

   Expected: `HTTP/2 200`.

6. In Dokploy, the container status shows **healthy**.

**Check:** all six steps above pass.

### 7.8 Auto-deploy on push (optional)

1. Open `lpms-backend` → **Deployments** and turn on **Auto Deploy** (or copy the **Webhook URL**).
2. In GitLab, open **Settings → Webhooks**, add the URL and choose the **Push events** trigger for the production branch.

---

## Part 8: Every deploy, every new tenant

### On each deploy

Dokploy rebuilds the image. On start, the container runs storage link, central migrations and all caches **before** web, Horizon and scheduler start. You only need to run tenant migrations yourself:

```bash
php artisan tenants:migrate --force
```

The old container keeps serving until the new one is healthy, but there's still a short gap during a restart.

### On each new tenant

1. Add a DNS A record: `<tenant>-lpms` → `<ELASTIC_IP>`.
2. Add the domain to `lpms-backend` → **Domains** (port 8080, HTTPS on).
3. Create the tenant in the central admin.
4. Add a **backup job** for `lpms_<tenant>` on `lpms-db` (Part 4.4, step 4).
5. Add the domain to `SANCTUM_STATEFUL_DOMAINS` if the tenant uses the web dashboard, then redeploy.

---

## Part 9: Rules that keep production safe

1. **Run `lpms-backend` as exactly one replica.** Every copy runs its own scheduler and migrations, so two copies would run scheduled jobs twice. If you need more web capacity later, split Horizon and the scheduler into their own Applications first.
2. **Never expose** MySQL, Redis or SeaweedFS ports. Leave External Port empty on all three.
3. **Pin image versions** (`mysql:8.0`, `redis:7-alpine`, an exact SeaweedFS tag). Upgrade on purpose, never by accident.
4. **Test a restore every month** (Part 4.5). A backup you've never restored isn't a backup.
5. **Telescope:** it runs in production now (its queue job appeared during testing). Decide whether you want it in production. If not, set `TELESCOPE_ENABLED=false` in the backend env.
6. **Keep `.env.prod` out of git and images.** The `.dockerignore` already keeps all `.env*` files out of the Docker image.

---

## Troubleshooting

| Problem | Where to look | Usual cause |
|---|---|---|
| Deploy builds but site shows 502 | `lpms-backend` → Logs | Migration failed (DB host or password wrong). The web server waits for migrations. |
| `SQLSTATE[HY000] [2002]` | backend env | `DB_HOST` isn't the exact App Name of `lpms-db`. |
| `NOAUTH Authentication required` | backend env | `REDIS_PASSWORD` doesn't match the Redis service. |
| Jobs not running | `php artisan horizon:status` | Redis down or wrong password. s6 restarts Horizon automatically once Redis is reachable. |
| File upload fails / `NoSuchBucket` | SeaweedFS | Bucket `lpms` wasn't created (Part 6.2). |
| `Could not resolve host: lpms-seaweedfs` | SeaweedFS compose | The `dokploy-network` alias block is missing. |
| Backup job fails | `lpms-db` → Backups | Re-run **Test Connection** on the `aws-backups` destination, and check the IAM policy's bucket name. |
| Browser says certificate is invalid ("TRAEFIK DEFAULT CERT") | DNS, security group | DNS didn't point at the Elastic IP yet, or port 80 is closed. Let's Encrypt checks over port 80. Fix it, then redeploy. |
| `ERR_TOO_MANY_REDIRECTS` | Domains tab | Two domain entries for the same host, or Traefik labels added by hand. Keep one entry per host and no labels. |
| Code change not live after deploy | — | OPcache doesn't re-check files. A redeploy (container restart) is required, which Dokploy does. |
