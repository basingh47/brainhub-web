# Development setup (local)

Local development runs in Docker with **[Laravel Sail](https://laravel.com/docs/sail)**. You need **Docker** and **Git** on your machine. The git hooks (step 6) also need **PHP 8.3 or newer** there, because they run Pint and Larastan outside Docker.

Sail is for local only. Live uses the root [`Dockerfile`](../../../Dockerfile) on Northflank (see [live/](../live/README.md)); Sail never touches it.

All commands below are run from the `brainhub-web` folder.

## Services and ports

| Service | Container | Open on your machine | Inside Docker |
|---|---|---|---|
| App (PHP 8.3) | `laravel.test` | http://localhost:8000 | port `80` |
| Vite (hot reload) | `laravel.test` | http://localhost:5174 | port `5174` |
| MySQL 8.4 | `mysql` | `127.0.0.1:3307` | host `mysql`, port `3306` |

- Ports come from `.env`: `APP_PORT=8000`, `VITE_PORT=5174`, `FORWARD_DB_PORT=3307`. They avoid 80, 5173 and 3306, which are often already in use. Change them in `.env` if they clash.
- Database login (local only): database `brainhub`, user `sail`, password `password`. In a GUI client (TablePlus, DBeaver) use host `127.0.0.1`, port `3307`.
- Laravel itself connects with `DB_HOST=mysql`, `DB_PORT=3306` (the address inside Docker).

## First-time setup

```bash
# 1. Get the code and the env file
git clone git@github.com:basingh47/brainhub-web.git
cd brainhub-web
cp .env.example .env

# 2. Put your user and group ID in .env (see "User ID and file ownership")
echo "WWWUSER=$(id -u)" >> .env
echo "WWWGROUP=$(id -g)" >> .env

# 3. Install PHP packages (no PHP needed on your machine)
docker run --rm -u "$(id -u):$(id -g)" -v "$(pwd):/var/www/html" -w /var/www/html \
    laravelsail/php83-composer:latest composer install --ignore-platform-reqs

# 4. Start Sail (the first run builds the image: 10-15 minutes, ~2 GB, only once)
./vendor/bin/sail up -d

# 5. Finish the setup
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan user:create    # your account: there is no sign-up page
./vendor/bin/sail npm install

# 6. Turn on the git hooks: code checks + commit message (once per clone)
git config core.hooksPath .githooks
```

## Daily use

```bash
./vendor/bin/sail up -d              # start app + MySQL in the background
./vendor/bin/sail artisan migrate    # run new migrations (if any)
./vendor/bin/sail npm run dev        # Vite with hot reload (keep this terminal open)
# open http://localhost:8000
./vendor/bin/sail down               # stop (database data is kept)
```

## Command reference

| Task | Command |
|---|---|
| Status of the containers | `./vendor/bin/sail ps` |
| Logs | `./vendor/bin/sail logs -f` |
| Artisan | `./vendor/bin/sail artisan <command>` |
| Make a file (model, controller, …) | `./vendor/bin/sail artisan make:model Task -m` |
| Composer | `./vendor/bin/sail composer require vendor/package` |
| npm | `./vendor/bin/sail npm install`, `./vendor/bin/sail npm run build` |
| Tests | `./vendor/bin/sail test` |
| Code style | `./vendor/bin/sail bin pint --dirty` |
| Static analysis | `./vendor/bin/sail bin phpstan analyse` |
| MySQL shell | `./vendor/bin/sail mysql` |
| Reset the database | `./vendor/bin/sail artisan migrate:fresh` |
| Delete containers **and** database data | `./vendor/bin/sail down -v` |

## Which Composer to use

Always run Composer through Sail:

```bash
./vendor/bin/sail composer <command>   # yes
composer <command>                     # no: this is your machine's own Composer
```

They are two separate programs. The one on your machine can be a different version and use a different PHP. Each Composer version writes `composer.lock` slightly differently, so mixing them adds unrelated changes to the diff.

| Task | Command (after `./vendor/bin/sail`) | Changes package versions? |
|---|---|---|
| Install what the lock file says (after `git pull`) | `composer install` | no |
| Add a package | `composer require vendor/package` | adds the new one |
| Refresh the lock file after editing `composer.json` settings | `composer update --lock` | no |
| Upgrade every package | `composer update` | **yes, all of them**: only on purpose |

Before committing, run `git diff --stat`. Commit `composer.json` and `composer.lock` together.

## Working inside the container

```bash
./vendor/bin/sail shell        # bash inside the app container, as your user (use this)
./vendor/bin/sail root-shell   # as root: only for system-level fixes
exit                           # leave the container
```

The project folder is shared: `/var/www/html` inside the container is the same folder as `brainhub-web` on your machine. A file you create or edit on either side shows up on the other immediately.

## User ID and file ownership

Inside the container the app runs as user `sail`. Sail gives `sail` **your** user and group ID (from `WWWUSER` / `WWWGROUP` in `.env`), so every file created inside Docker (by `artisan make:*`, `composer`, `npm`, logs, cache) belongs to you on your machine, and you can edit it without `sudo`.

Check it:

```bash
id -u                                         # your ID on the machine
./vendor/bin/sail exec laravel.test id sail   # must show the same uid and gid
```

- If they differ, fix `WWWUSER` / `WWWGROUP` in `.env`, then `./vendor/bin/sail down` and `./vendor/bin/sail up -d`.
- Files created from `root-shell` belong to root. Avoid that, or fix them with `sudo chown -R $(id -u):$(id -g) <path>`.
- Very large IDs (company domain accounts) work, because Sail sets the ID when the container starts.

## Tests

Tests use an **in-memory SQLite** database (set in `phpunit.xml`), not MySQL. They are fast, never touch your local data, and run the same way in GitHub Actions CI.

## Troubleshooting

| Problem | Fix |
|---|---|
| `Command 'sail' not found` | Type the full path `./vendor/bin/sail`, or add the optional alias below |
| `port is already allocated` | Another program uses the port. Change `APP_PORT`, `VITE_PORT` or `FORWARD_DB_PORT` in `.env`, then `down` / `up -d` |
| Page loads without styles | Run `./vendor/bin/sail npm run dev` (or `npm run build` once) |
| `Permission denied` on a file | Check "User ID and file ownership" above |
| Composer: `curl error 28` / `Failed to connect to repo.packagist.org` | Usually a temporary network problem. Wait a minute and run the same command again. Still failing: `down`, then `up -d` |
| Composer: `lock file is not up to date` | `composer.json` changed without the lock file. Run `./vendor/bin/sail composer update --lock` |
| Database connection refused | Wait until `./vendor/bin/sail ps` shows mysql as `healthy` |

Optional alias, to type `sail` instead of `./vendor/bin/sail`. It goes in your own `~/.bashrc`, not in the repo:

```bash
echo "alias sail='sh \$([ -f sail ] && echo sail || echo vendor/bin/sail)'" >> ~/.bashrc
source ~/.bashrc
```

## Multiple GitHub accounts on one machine

If your default SSH key belongs to another GitHub account, cloning fails with "Repository not found" or pushes as the wrong user. Add a host alias to `~/.ssh/config`:

```
Host github-personal
    HostName github.com
    User git
    IdentityFile ~/.ssh/id_ed25519_personal
    IdentitiesOnly yes
```

Clone with `git clone git@github-personal:basingh47/brainhub-web.git`, then set the identity for this repo only with `git config user.name` and `git config user.email`. Check with `ssh -T git@github-personal`.
