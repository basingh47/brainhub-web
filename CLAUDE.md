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

## Commit messages

All commits follow **Conventional Commits**: `<type>(<optional scope>): <subject>`.

- Types: `feat`, `fix`, `refactor`, `perf`, `style`, `test`, `docs`, `build`, `ci`, `chore`, `revert`.
- Subject: imperative ("add", not "added"), lowercase, no trailing period, at most 72 characters.
- The message must describe what the diff actually does.
- One logical change per commit.
- Full rules and examples: the `commit-message` skill (`.claude/skills/commit-message/SKILL.md`). Use it whenever writing or suggesting a commit message.

## Branches

- Work happens on `develop`. `main` only receives changes by merging `develop`.
- Never commit directly to `main`.

## Documentation

Project docs live in `docs/`. Read `docs/README.md` first: it defines the structure and the rules.

| Folder | Use for |
|---|---|
| `docs/setup/development/` | local setup |
| `docs/setup/live/` | Docker image (`docker.md`) and Northflank deployment (`deployment.md`) |
| `docs/workflow/` | git workflow, code quality tooling, CI |
| `docs/features/` | one doc per feature (`<feature-name>.md`) |
| `docs/planning/` | plans written before building a feature |

When working in this repo:

- **Before building a feature**, check `docs/planning/` and `docs/features/` for an existing plan or doc.
- **When asked to plan a feature**, write `docs/planning/<feature-name>.md` from `docs/planning/_template.md`.
- **When a feature is built or changed**, create or update `docs/features/<feature-name>.md` from `docs/features/_template.md` in the same change.
- **When changing the Dockerfile, `.dockerignore`, Northflank settings or environment variables**, update `docs/setup/live/`.
- **When changing tooling, hooks or CI**, update `docs/workflow/`.
- Add every new doc to the `README.md` index of its folder.
- File names: lowercase, hyphen-separated. Never write secret values or personal emails in docs.
