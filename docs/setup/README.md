# Setup

The app runs differently on a developer machine and on the live server.

| | Development (local) | Live (Northflank) |
|---|---|---|
| Docs | [development/](development/README.md) | [live/](live/README.md) |
| How it runs | PHP, Composer and Node on your machine (`composer run dev`) | Docker image built from the [`Dockerfile`](../../Dockerfile) |
| Web server | `php artisan serve` + Vite dev server (hot reload) | FrankenPHP on port 8080 |
| Database | SQLite file (`database/database.sqlite`) or local MySQL | MySQL 8.4 addon (`brainhub-db`) |
| Config | `.env` file (not committed) | Northflank runtime variables + secret group |
| `APP_ENV` / `APP_DEBUG` | `local` / `true` | `production` / `false` |
| Frontend assets | Vite dev server, rebuilt on save | built once in the Docker image (`npm run build`) |
| Dev tools (Pint, Larastan, PHPUnit) | installed | not installed (`composer install --no-dev`) |
| Migrations | `php artisan migrate` by hand | automatic on every container start |
| Logs | `storage/logs/laravel.log`, `php artisan pail` | Northflank Logs tab (`LOG_CHANNEL=stderr`) |
