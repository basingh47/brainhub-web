# Setup

The app runs differently on a developer machine and on the live server.

| | Development (local) | Live (Northflank) |
|---|---|---|
| Docs | [development/](development/README.md) | [live/](live/README.md) |
| How it runs | Docker with Laravel Sail (`compose.yaml`) | Docker image built from the [`Dockerfile`](../../Dockerfile) |
| Web server | Sail app container on http://localhost:8000 + Vite on port 5174 (hot reload) | FrankenPHP on port 8080 |
| Database | MySQL 8.4 container (`mysql`, port 3307 on your machine) | MySQL 8.4 addon (`brainhub-db`) |
| Config | `.env` file (not committed) | Northflank runtime variables + secret group |
| `APP_ENV` / `APP_DEBUG` | `local` / `true` | `production` / `false` |
| Frontend assets | Vite dev server, rebuilt on save | built once in the Docker image (`npm run build`) |
| Dev tools (Pint, Larastan, PHPUnit) | installed | not installed (`composer install --no-dev`) |
| Migrations | `./vendor/bin/sail artisan migrate` by hand | automatic on every container start |
| Logs | `storage/logs/laravel.log`, `./vendor/bin/sail logs -f` | Northflank Logs tab (`LOG_CHANNEL=stderr`) |
| Error tracking | errors on screen only | Sentry emails on every new error |
| Branch | `develop` | `main` (deployed by hand in Northflank) |
| Health checks | none | readiness + liveness on `/up` |
