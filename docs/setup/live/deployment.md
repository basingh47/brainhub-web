# Deployment (Northflank)

## Overview

```
GitHub (basingh47/brainhub-web, branch main)
        │ manual build + deploy in Northflank
        ▼
Northflank project "BrainHub" (Northflank Cloud, Europe-West / London, free Developer Sandbox)
├── Service  brainhub-web   combined service: builds the Dockerfile, deploys it
├── Addon    brainhub-db    MySQL 8.4, private networking only
└── Secrets  brainhub-db-link  passes the database connection to the service
```

Public URL: https://app.brainhub.dpdns.org (set up in [domain.md](domain.md))

Backup URL from Northflank: https://p01--brainhub-web--tmhr9998r6n8.code.run

## Limits and plan

The project runs on Northflank's free **Developer Sandbox**. Northflank says it should not be used for production. Check this section before building a feature that needs a new process, file storage or more resources.

### Resources

| Resource | Limit | Used | Effect |
|---|---|---|---|
| Services | 2 | 1 (`brainhub-web`) | one left, e.g. for a queue worker |
| Jobs (cron / one-off) | 2 | 0 | needed for the scheduler |
| Addons | 1 | 1 (MySQL) | **no Redis**: sessions, cache and queue use the `database` driver |
| App container | 0.2 vCPU, 512 MB | | fine for a few users, slow under real traffic |
| Database | 0.2 vCPU, 512 MB, 6 GB storage | | plenty for row data (tasks, expenses, health logs) |
| Free credit | about $20 / month | | app + database must stay under it |

### Processes

| Process | Status | Needed for |
|---|---|---|
| Web server (FrankenPHP) | running | the site |
| Migrations | run on every container start | schema changes |
| Queue worker (`queue:work`) | **not running** | emails, background jobs (queued jobs wait forever without it) |
| Scheduler (`schedule:run` every minute) | **not running** | daily or monthly summaries. Not for reminders: the phone app shows those itself |

### Storage

| What | Status |
|---|---|
| Container disk | **temporary**: wiped on every deploy and restart |
| Uploaded files (`storage/app`) | **lost on deploy**: uploads must go to external storage |
| Database backups | **none yet** |

### When to fix what

| Trigger | Fix | Uses |
|---|---|---|
| Before real data | enable a **backup schedule** on `brainhub-db` (addon → Backups) | none |
| First scheduled task (for example a monthly summary) | Northflank **cron job** every minute: `php artisan schedule:run` | 1 job |
| First queued job or email | second service with `php artisan queue:work`, or `queue:work --stop-when-empty` from the scheduler | 1 service or none |
| First file upload | external storage (Cloudflare R2 or S3) with the `s3` filesystem disk | none |
| Real users / slow responses | paid Northflank plan or another host | |

Update the **Used** and **Status** columns when one of these is set up.

## Service: `brainhub-web`

| Setting | Value |
|---|---|
| Type | Combined service (build + deploy) |
| Repository / branch | `basingh47/brainhub-web` / **`main`** |
| Build | Dockerfile, path `/Dockerfile`, context `/` |
| CI / CD | both **off**: nothing deploys automatically. Deploys are started by hand (see [How a deploy works](#how-a-deploy-works)) |
| Port | `8080`, HTTP, public (only this port) |
| Compute | `nf-compute-20` (0.2 vCPU, 512 MB) |
| Health checks | Readiness + Liveness on `/up`, see [Health checks](#health-checks) |

Do **not** expose port 9000 or 8443. They are internal to the image.

## Health checks

Northflank calls Laravel's built-in health route `/up` (returns 200 when the app boots). Set under **service → More → Health checks**.

| | Readiness | Liveness |
|---|---|---|
| Purpose | send traffic only to a container that is ready | restart a container that stops responding |
| Protocol / port / path | HTTP / 8080 / `/up` | HTTP / 8080 / `/up` |
| Initial delay | 15 s (migrations run first) | 60 s |
| Interval | 10 s | 30 s |
| Timeout | 5 s | 5 s |
| Failure threshold | 3 | 3 |

- A new deploy only receives traffic once its readiness check passes. If it never passes, the **old container keeps serving**, so a broken build cannot take the site down.
- `GET /up 200` lines repeating in the logs are these checks, not users.
- `/up` checks that the app boots, **not** the database. A wrong DB password would still pass.

## Database: `brainhub-db`

| Setting | Value |
|---|---|
| Type / version | MySQL 8.4 |
| Accessibility | Private (only reachable inside the project) |
| Compute / storage | 0.2 vCPU, 512 MB / 6 GB |
| Backups | none yet (see [Limits and plan](#limits-and-plan)) |

## Environment variables

Runtime variables on the service (names only; **never commit real values**):

| Variable | Value / note |
|---|---|
| `APP_NAME` | `BrainHub` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | generate with `php artisan key:generate --show`; never change it once live (logs everyone out, breaks encrypted data) |
| `APP_URL` | the public URL above |
| `LOG_CHANNEL` | `stderr` (logs appear in Northflank's Logs tab) |
| `LOG_LEVEL` | `info` |
| `DB_CONNECTION` | `mysql` |
| `SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION` | `database` |
| `SENTRY_LARAVEL_DSN` | Sentry project DSN (Sentry → Settings → Projects → brainhub-web → Client Keys). See [monitoring.md](monitoring.md) |

Secret group **`brainhub-db-link`** (scope: Runtime) links the `brainhub-db` addon and maps its values to Laravel's names:

| Addon value | Alias |
|---|---|
| `HOST` | `DB_HOST` |
| `PORT` | `DB_PORT` |
| `DATABASE` | `DB_DATABASE` |
| `USERNAME` | `DB_USERNAME` |
| `PASSWORD` | `DB_PASSWORD` |

After changing variables or secret groups, **restart** the service so the container picks them up.

If the database ever requires TLS, add `MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt`.

## HTTPS behind Northflank

Northflank terminates HTTPS and forwards plain HTTP to the container. [`bootstrap/app.php`](../../../bootstrap/app.php) trusts the proxy headers:

```php
$middleware->trustProxies(at: '*');
```

Without this, Laravel generates `http://` asset URLs and browsers block the CSS/JS on the `https://` page.

## How a deploy works

1. Merge a PR from `develop` into `main` (CI must pass first: branch protection).
2. In Northflank, start a build of the latest `main` commit: service → **Builds** (or **Commits**) → pick the commit → **Build**. When it finishes, deploy it (with CD off this is a manual step).
3. Northflank builds the Dockerfile (build machine `nf-compute-400-16`).
4. The new container starts: storage link, migrations, optimize, then FrankenPHP (see [docker.md](docker.md)).
5. Once the readiness check on `/up` passes, traffic switches to the new container and the old one stops. If it fails, the old container stays live.

Deploying only from `main` means only code that passed CI (required by branch protection) goes live. To deploy automatically on every merge instead, turn **CI** and **CD** on (top of the service page).

## Checking a deploy

- **Logs:** look for `Database connection successful`, the migration output, then the server start with no `fatal`.
- **Metrics:** use **Now**, not **1h avg**. The hourly average includes build machines and old containers.
- **Health:** service → **Health** shows the probes passing and restarts at 0.
- **Site:** open `/up` (should say the application is up) and `/`.
- **Errors:** new errors on the live site are emailed by Sentry (see [monitoring.md](monitoring.md)).
