# Deployment (Northflank)

## Overview

```
GitHub (basingh47/brainhub-web, branch develop)
        │ push
        ▼
Northflank project "BrainHub" (Northflank Cloud, Europe-West / London, free Developer Sandbox)
├── Service  brainhub-web   combined service: builds the Dockerfile, deploys it
├── Addon    brainhub-db    MySQL 8.4, private networking only
└── Secrets  brainhub-db-link  passes the database connection to the service
```

Public URL: https://p01--brainhub-web--tmhr9998r6n8.code.run

## Free plan limits

The Developer Sandbox allows up to **2 services, 2 jobs and 1 addon**, with about $20/month of free resources. Northflank says it should not be used for production. Currently used: 1 service, 0 jobs, 1 addon.

Because there is only one addon, there is **no Redis**: sessions, cache and queues use the database driver.

## Service: `brainhub-web`

| Setting | Value |
|---|---|
| Type | Combined service (build + deploy) |
| Repository / branch | `basingh47/brainhub-web` / `develop` |
| Build | Dockerfile, path `/Dockerfile`, context `/` |
| CI / CD | both on: every push to `develop` is built and deployed |
| Port | `8080`, HTTP, public (only this port) |
| Compute | `nf-compute-20` (0.2 vCPU, 512 MB) |
| Health check | **not configured yet**. Planned: Readiness, HTTP, port 8080, path `/up` (Laravel's built-in health route), initial delay 20 s |

Do **not** expose port 9000 or 8443. They are internal to the image.

## Database: `brainhub-db`

| Setting | Value |
|---|---|
| Type / version | MySQL 8.4 |
| Accessibility | Private (only reachable inside the project) |
| Compute / storage | 0.2 vCPU, 512 MB / 6 GB |
| Backups | none yet (add a schedule once there is real data) |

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

1. Push to `develop`.
2. Northflank builds the Dockerfile (build machine `nf-compute-400-16`) and reports the result to GitHub as a commit check.
3. The new container starts: storage link, migrations, optimize, then FrankenPHP (see [docker.md](docker.md)).
4. Once `/up` returns 200, traffic switches to the new container.

Northflank does **not** wait for GitHub Actions. Code that fails CI is still deployed from `develop`. To deploy only checked code, switch the service's branch to `main` (after merging `develop` into `main`) under **Build options**.

## Checking a deploy

- **Logs:** look for `Database connection successful`, the migration output, then the server start with no `fatal`.
- **Metrics:** use **Now**, not **1h avg**. The hourly average includes build machines and old containers.
- **Site:** open `/up` (should say the application is up) and `/`.
