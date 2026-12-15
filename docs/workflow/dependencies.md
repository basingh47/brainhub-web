# Dependencies (Dependabot)

[Dependabot](https://docs.github.com/en/code-security/dependabot) is GitHub's built-in bot that keeps our packages up to date. It is free and runs on GitHub, not on your machine.

## What it watches

Config: [`.github/dependabot.yml`](../../.github/dependabot.yml)

| Ecosystem | Files | Updates |
|---|---|---|
| Composer | `composer.json`, `composer.lock` | all; minor + patch grouped into one PR |
| npm | `package.json`, `package-lock.json` | all; minor + patch grouped into one PR |
| GitHub Actions | `.github/workflows/*.yml` | all, in one PR (also updates SHA-pinned actions and their version comment) |
| Docker | root `Dockerfile` base images | minor + patch only; major versions (new PHP or Node) are upgraded by hand |

- **When:** every Monday.
- **Where:** PRs target `develop`, never `main`.
- **Commit messages:** Conventional Commits, e.g. `build(deps): bump laravel/framework from 13.17.0 to 13.18.1` or `ci: bump actions/checkout from 4 to 5`.
- **Limit:** at most 5 open PRs per ecosystem.

## Two parts

| Part | What it does | Where it is turned on |
|---|---|---|
| Version updates | weekly PRs to keep packages current | `.github/dependabot.yml` (this repo) |
| Security alerts + security updates | warns about known vulnerabilities and opens a fix PR straight away, not only on Mondays | GitHub repo → **Settings → Code security** → enable **Dependabot alerts** and **Dependabot security updates** |

## Handling a Dependabot PR

1. Wait for CI (Pint, Larastan, build, tests, audit) on the PR.
2. **Green:** read the title (patch/minor is usually safe), then merge into `develop`.
3. **Red:** the update breaks something. Fix it on the PR branch, or close the PR and comment `@dependabot ignore this version`.
4. After merging, pull `develop` and update your local packages:

```bash
git pull
./vendor/bin/sail composer install
./vendor/bin/sail npm install
```

Useful PR comments: `@dependabot rebase` (refresh the branch), `@dependabot recreate`, `@dependabot ignore this major version`.

Dependabot updates reach the live site like any other change: merged into `develop`, then released with a PR into `main`.
