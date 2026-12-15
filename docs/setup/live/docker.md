# Docker

The [`Dockerfile`](../../../Dockerfile) builds the **production image** that runs on Northflank. It is not used for local development (see [setup.md](../development/README.md)).

## Overview

The build has two stages:

```
Stage 1: assets (node:24-alpine)
  npm ci → npm run build        → public/build (CSS/JS from Vite + Tailwind)
                │
                ▼ copied into stage 2
Stage 2: app (serversideup/php:8.3-frankenphp)
  install-php-extensions intl bcmath gd
  composer install --no-dev
  COPY app code + public/build
  composer dump-autoload --optimize
  → serves Laravel on port 8080
```

Only stage 2 ends up in the final image. Node, `node_modules` and the build tools are thrown away, which keeps the image small.

## Stage 1: frontend assets

| Step | Why |
|---|---|
| `COPY package.json package-lock.json .npmrc` first | Docker caches the `npm ci` layer until these files change, so rebuilds are fast |
| `npm ci` | installs the exact versions from `package-lock.json` (fails if the lock file is missing) |
| `COPY vite.config.js resources public` | only what Vite needs |
| `npm run build` | writes the compiled files to `public/build` |

## Stage 2: the PHP app

**Base image:** [`serversideup/php:8.3-frankenphp`](https://serversideup.net/open-source/docker-php/). It is a production-ready image for Laravel with PHP 8.3, FrankenPHP (web server and PHP in one process), and common extensions (`pdo_mysql`, `pdo_pgsql`, `zip`, `opcache`, `redis`). It runs as the non-root user `www-data` and listens on **port 8080**.

**Why FrankenPHP and not `fpm-nginx`:** the `fpm-nginx` variant uses the s6-overlay process supervisor, which only works when it runs as PID 1. Northflank starts its own process first (to inject secrets), so s6 crashed with `s6-overlay-suexec: fatal: can only run as pid 1`. FrankenPHP runs as a single process and does not need to be PID 1.

| Step | Why |
|---|---|
| `USER root` → `install-php-extensions intl bcmath gd` → `USER www-data` | extra extensions need root to install; the app then runs as a normal user |
| `ENV PHP_OPCACHE_ENABLE=1` | caches compiled PHP for speed (code changes need a container restart) |
| `ENV AUTORUN_ENABLED=true` | on every container start: `storage:link`, `migrate --force`, `optimize` |
| `COPY composer.json composer.lock` + `composer install --no-dev --no-scripts --no-autoloader` | dependencies are cached until the lock file changes; dev tools (Pint, Larastan, PHPUnit) are **not** installed |
| `COPY . .` | app code (filtered by `.dockerignore`, see below) |
| `COPY --from=assets /app/public/build` | the built CSS/JS from stage 1 |
| `composer dump-autoload --optimize --no-dev` | optimized class loading and Laravel package discovery |
| `EXPOSE 8080` | documents the port the app listens on |

## What happens when the container starts

Because `AUTORUN_ENABLED=true`, the image runs these before serving traffic:

1. `php artisan storage:link`
2. checks the database connection, then `php artisan migrate --force`
3. `php artisan optimize` (caches config, routes, events, views)
4. starts FrankenPHP on port 8080

New migrations therefore run automatically on every deploy. If the database is unreachable, the container exits and Northflank restarts it.

## `.dockerignore`

[`.dockerignore`](../../../.dockerignore) keeps files out of the build context:

| Excluded | Reason |
|---|---|
| `.env`, `.env.*` (except `.env.example`) | **secrets**: production values come from Northflank |
| `.git`, `.github`, `.idea`, `.vscode` | not needed at runtime |
| `vendor`, `node_modules` | reinstalled cleanly inside the image |
| `public/build`, `public/hot`, `public/storage` | rebuilt or recreated in the image |
| `storage/logs/*.log`, cached sessions/views, `storage/pail` | local runtime data |
| `database/database.sqlite` | local database |
| `tests`, `.phpunit.*` | not needed in production |

> **Security note (SonarQube rule docker:S6470).** `COPY . .` copies everything that `.dockerignore` does not exclude. SonarQube flags this, and the issue was **accepted** because `.dockerignore` covers all secrets today. **If you add any secret file to the project (for example `auth.json` or a credentials file), add it to `.dockerignore` at the same time**, otherwise it will end up in the image.

## Building and running locally

Build:

```bash
docker build -t brainhub-web .
```

Run with SQLite (quick smoke test, no MySQL needed):

```bash
docker run --rm --init -p 8099:8080 \
  -e APP_KEY="$(php artisan key:generate --show)" \
  -e APP_ENV=production -e APP_DEBUG=false \
  -e DB_CONNECTION=sqlite -e DB_DATABASE=/tmp/test.sqlite \
  -e LOG_CHANNEL=stderr \
  brainhub-web
```

Open http://127.0.0.1:8099 and http://127.0.0.1:8099/up.

`--init` makes Docker run a small init process as PID 1, the same way Northflank does. Always test with it, so PID 1 problems show up locally.

## Changing the image

| You want to | Change |
|---|---|
| add a PHP extension | add it to the `install-php-extensions` line |
| change the PHP version | the `FROM serversideup/php:8.3-frankenphp` tag (and `composer.json`, CI) |
| change the Node version | `FROM node:24-alpine` (and `ci.yml`) |
| stop auto-migrations | remove `AUTORUN_ENABLED=true` and run migrations as a Northflank job |

After any Dockerfile change, build and run it locally with `--init` before pushing: Northflank deploys every push to `develop`.
