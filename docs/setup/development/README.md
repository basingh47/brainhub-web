# Development setup (local)

## Requirements

| Tool | Version | Check |
|---|---|---|
| PHP | 8.3+ with `mbstring`, `xml`, `curl`, `zip`, `pdo_sqlite`, `pdo_mysql`, `bcmath`, `intl`, `gd` | `php -v`, `php -m` |
| Composer | 2.x | `composer -V` |
| Node / npm | Node 24 | `node -v` |
| Git | any recent | `git --version` |
| Docker (optional) | any recent | only needed to build/test the production image |

## First-time setup

```bash
git clone git@github.com:basingh47/brainhub-web.git
cd brainhub-web
composer run setup
git config core.hooksPath .githooks
```

`composer run setup` does the following:

1. `composer install` (including dev tools: Pint, Larastan, PHPUnit)
2. copies `.env.example` to `.env` if `.env` does not exist
3. `php artisan key:generate`
4. `php artisan migrate --force` (SQLite by default, file `database/database.sqlite`)
5. `npm install` and `npm run build`

`git config core.hooksPath .githooks` turns on the pre-commit hook. It is a local git setting, so run it once in every new clone.

## Running the app

```bash
composer run dev
```

This runs `php artisan dev`, which starts the Laravel server and the Vite dev server together. Open http://localhost:8000.

## Database

Local development uses **SQLite** by default (no setup needed). To use MySQL locally, create a database and change `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=brainhub
DB_USERNAME=your_user
DB_PASSWORD=your_password
```

Then run `php artisan migrate`.

Production uses MySQL 8.4 on Northflank (see [deployment.md](../live/deployment.md)).

## Tests

```bash
php artisan test
```

Tests use an in-memory SQLite database (set in `phpunit.xml`), so they never touch your local or production data.

## Multiple GitHub accounts on one machine

If your machine's default SSH key belongs to a different GitHub account, `git clone git@github.com:...` fails with "Repository not found" (for private repos) or pushes as the wrong user. Add a host alias to `~/.ssh/config`:

```
Host github-personal
    HostName github.com
    User git
    IdentityFile ~/.ssh/id_ed25519_personal
    IdentitiesOnly yes
```

Then clone with `git clone git@github-personal:basingh47/brainhub-web.git` and set the commit identity for this repo only:

```bash
git config user.name  "Your Name"
git config user.email "you@example.com"
```

Check with `ssh -T git@github-personal`, which should greet the right account.
