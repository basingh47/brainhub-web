<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>

# BrainHub project rules

BrainHub is a personal app for daily tasks and routines, health and exercise, and personal finance. All data is stored as rows in MySQL. Stack: Laravel 13, PHP 8.3, Vite 8, Tailwind CSS 4.

## Skills

Use these project skills (in `.claude/skills/`) instead of improvising:

| Skill | Use whenever |
|---|---|
| `commit-message` | writing, suggesting, rewording or reviewing a commit message |
| `pull-request` | writing or suggesting a PR title or description |

## Environment

- **Local:** Laravel Sail (Docker): app http://localhost:8000, Vite 5174, MySQL 3307. Run commands through `./vendor/bin/sail` (e.g. `./vendor/bin/sail artisan migrate`). Details: `docs/setup/development/`.
- **Live:** Northflank, built from the root `Dockerfile`. Do **not** change the `Dockerfile` without asking: it is the live image. Details: `docs/setup/live/`.
- **Tests** use in-memory SQLite (`phpunit.xml`), locally and in CI.

## Git

- **Branches:** small fixes on `develop`; bigger features on `feat/<name>`, created from `develop` and merged back with a PR. `main` only receives changes through a PR from `develop`. Never commit directly to `main`.
- **Deploys:** live deploys only from `main`, started by hand in Northflank (CI/CD off). Pushing to `develop` never deploys.
- **Commits:** Conventional Commits, `<type>(<optional scope>): <subject>`: imperative, lowercase, no trailing period or quote, at most 72 characters, describes what the diff does, one logical change per commit. Rules: `commit-message` skill.
- **Pull requests:** title in commit-subject format; description with the sections of `.github/pull_request_template.md`; merge with **Create a merge commit**, never squash. Rules: `pull-request` skill.
- **Hooks** (`.githooks/`, enabled with `git config core.hooksPath .githooks`): `pre-commit` runs Pint (auto-fix) and Larastan; `commit-msg` blocks messages that break the format.
- The user commits and pushes; suggest the commands instead of running them.
- **Releases:** every `develop` → `main` PR that changes the app needs a version, a `CHANGELOG.md` entry, a tag and a GitHub release. Steps: "Release checklist" in `docs/workflow/git-workflow.md`.
  - When the user asks for a PR to `main`: first check that `CHANGELOG.md` on `origin/develop` has the new version. If not, say so and write it before giving the PR text.
  - When a PR to `main` is merged: show the remaining checklist items (deploy, live checks, tag and release, hub README) and remind the user until they are done. Check what git can show (`git ls-remote --tags origin`) instead of assuming.

## Documentation

Project docs live in `docs/`. Read `docs/README.md` first: it defines the structure and the rules.

| Folder | Use for |
|---|---|
| `docs/setup/development/` | local setup (Sail) |
| `docs/setup/live/` | Docker image, Northflank deployment and limits, monitoring |
| `docs/workflow/` | git workflow, code quality, git hooks, CI, Dependabot |
| `docs/features/` | one doc per feature (`<feature-name>.md`) |
| `docs/planning/` | plans written before building a feature |
| `CHANGELOG.md` | release notes, newest version first |

- **Before building a feature**, check `docs/planning/` and `docs/features/`, and the limits in `docs/setup/live/deployment.md` (queue worker, scheduler, file storage).
- **When asked to plan a feature**, write `docs/planning/<feature-name>.md` from `docs/planning/_template.md`.
- **When changing the Dockerfile, `.dockerignore`, Northflank settings or environment variables**, update `docs/setup/live/`.
- **When changing tooling, hooks, CI or skills**, update `docs/workflow/` and this file.
- Add every new doc to the `README.md` index of its folder. File names: lowercase, hyphen-separated.

## Never

- Put secret values (APP_KEY, DSN, passwords, tokens) or personal emails in code, docs, commit messages or PRs.
- Commit `.env`.
