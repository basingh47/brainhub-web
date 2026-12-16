# Code quality

Four layers check the code, from fastest to strictest:

| Layer | Runs | What it checks | Can be skipped? |
|---|---|---|---|
| Git hooks | on `git commit`, your machine | Pint (auto-fix), Larastan, commit message format | yes (`--no-verify`) |
| GitHub Actions CI | on push to `develop`, PR to `develop` or `main` | Pint, Larastan, Vite build, tests, security audit | no |
| SonarQube Cloud | on every PR and on `main` | security, maintainability, duplication | no |
| Branch protection | on merge to `main` | CI must pass | no |

## Pint (code style)

Laravel's code formatter. It only changes formatting, never behaviour.

```bash
./vendor/bin/pint --test     # check only, change nothing
./vendor/bin/pint            # fix the whole project
./vendor/bin/pint --dirty    # fix only files changed since the last commit
```

Uses the default Laravel preset (no `pint.json`).

Format on save in VS Code: install the **Laravel Pint** extension and add to settings:

```json
"[php]": {
    "editor.defaultFormatter": "open-southeners.laravel-pint",
    "editor.formatOnSave": true
}
```

## Larastan (static analysis)

PHPStan with Laravel support. Finds bugs without running the code: undefined methods, wrong types, missing returns.

```bash
./vendor/bin/phpstan analyse
```

Config: [`phpstan.neon`](../../phpstan.neon). Current **level: 5**. Scanned: `app/`, `bootstrap/app.php`, `config/`, `database/`, `routes/`.

| Level | Adds |
|---|---|
| 0–2 | undefined methods/classes, argument counts |
| 3–4 | return types, dead code |
| 5 | argument types (current) |
| 6 | typed functions required |
| 7–8 | possible `null` errors (target: 8) |
| 9–10 | very strict |

To raise the level: change `level` in `phpstan.neon`, run it, fix the errors, commit.

## Tests

```bash
php artisan test
```

PHPUnit with an in-memory SQLite database (`phpunit.xml`). Currently only Laravel's two example tests exist. Write a feature test for every new feature.

Coverage today is 33% (only empty classes are "covered"). Target 70–80% on real features. Measuring coverage needs the PCOV or Xdebug extension and is not set up in CI yet.

## Git hooks

Two hooks run on every `git commit`.

**[`.githooks/pre-commit`](../../.githooks/pre-commit)** checks the code:

1. **Pint** formats the staged PHP files and re-adds them to the commit (lists the files it fixed).
2. **Larastan** analyses the project. If it finds errors, the commit is blocked.

Tests are not in the hook, to keep commits fast.

**[`.githooks/commit-msg`](../../.githooks/commit-msg)** checks the message (rules in [git-workflow.md](git-workflow.md#commit-messages)). It blocks the commit if the subject has no valid type, starts with a capital letter, ends with a period or a quote, or is longer than 72 characters. Your staged changes are kept: fix the message and commit again.

Enable once per clone:

```bash
git config core.hooksPath .githooks
```

Output appears in the terminal. In VS Code's Source Control view, use **View → Output → Git**, or **Show Command Output** when it fails.

## GitHub Actions CI

[`.github/workflows/ci.yml`](../../.github/workflows/ci.yml), job **`checks`**:

1. checkout, PHP 8.3 (`shivammathur/setup-php`, pinned to a full commit SHA), Composer install
2. Node 24, `npm ci`, `npm run build`
3. `pint --test`
4. `phpstan analyse`
5. `.env` from `.env.example` + `key:generate`, then `php artisan test`
6. `composer audit` + `npm audit --audit-level=high`

Triggers: push to `develop` and pull requests into `develop` or `main`. While a PR from `develop` to `main` is open, one push runs the job twice (`checks (push)` and `checks (pull_request)`); this is expected.

When it fails: **Actions** tab → the run → the red step → read the last lines of its log.

Third-party actions are pinned to a full commit SHA (SonarQube rule; tags can be moved by the action owner). Dependabot updates the SHA and the version comment automatically (see [dependencies.md](dependencies.md)).

## SonarQube Cloud

Project `brainhub-web` in organization `Ankit_singh_Bhadauriya`, connected through the SonarQube Cloud GitHub App with **Automatic Analysis** (no token or CI step needed). New code definition: number of days.

- Comments on every PR with the Quality Gate result (gate: "Sonar way").
- **Accepted issues:** `docker:S6470` on `COPY . .` in the Dockerfile (see [docker.md](../setup/live/docker.md)).
- Coverage requires switching to CI-based analysis (turn off Automatic Analysis, add a `SONAR_TOKEN` secret and a scan step). Planned once real tests exist.
