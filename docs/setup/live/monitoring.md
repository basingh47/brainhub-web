# Monitoring

| Tool | Answers | Alert |
|---|---|---|
| [UptimeRobot](#uptimerobot-uptime) | is the site up? | email when `/up` stops answering |
| [Sentry](#sentry-error-tracking) | is the live site throwing errors? | email on every new error |
| Northflank health checks | should this container get traffic? | none, see [deployment.md](deployment.md#health-checks) |

## Sentry (error tracking)

[Sentry](https://sentry.io) catches every unhandled error on the live site and emails you the file, line, stack trace and request.

| | |
|---|---|
| Plan | Developer (free): 1 user, 5,000 errors / month |
| Organization / project | `brainhub` / `brainhub-web` |
| Data region | EU (`ingest.de.sentry.io`) |
| Package | [`sentry/sentry-laravel`](https://docs.sentry.io/platforms/php/guides/laravel/) |
| Alerts | email on every new issue |

### How it is wired

- `bootstrap/app.php` calls `Integration::handles($exceptions)`, so every unhandled exception is reported.
- The SDK only sends anything when **`SENTRY_LARAVEL_DSN`** is set. It is set **only on Northflank** (runtime variables), so local and CI errors are never sent.
- No `config/sentry.php` is published; the package defaults are used. To change options (sample rates, PII), run `php artisan sentry:publish` or set `SENTRY_*` env variables.
- User details (ID, email, IP) are **not** sent (`send_default_pii` is off by default).

### Sending a test event

From your machine, without putting the DSN in `.env`:

```bash
./vendor/bin/sail exec -e SENTRY_LARAVEL_DSN='<dsn>' laravel.test php artisan sentry:test
```

The event appears in Sentry → Issues within a few seconds. If it says `Resolving timed out`, run it again (the first DNS lookup can be slow).

### Handling an issue

1. Open the issue from the email: it shows the exception, file, line and request.
2. Fix it on `develop` and deploy.
3. Mark the issue **Resolved** in Sentry. If the error comes back, Sentry reopens it.

## UptimeRobot (uptime)

[UptimeRobot](https://uptimerobot.com) (free plan) requests the live `/up` URL every 5 minutes from outside Northflank and emails you when it fails, and again when it is back.

| | |
|---|---|
| Monitor type | HTTP(s) |
| URL | the public URL from [deployment.md](deployment.md) + `/up` |
| Interval | 5 minutes |
| Alert | email |
| Plan | free (50 monitors, 5-minute checks); only **1 monitor** is used |
| Status page | none (the public status page offered during sign-up is not used) |

It catches what the app cannot report itself: the container is down, Northflank has an outage, or the domain does not respond. Its requests show up in the logs as `GET /up 200` every 5 minutes.
