---
name: commit-message
description: Write a Conventional Commits message for the BrainHub web project. Use whenever creating a git commit, suggesting a commit message, rewording an old commit, or reviewing commit messages in this repo.
---

# Commit messages for BrainHub (Conventional Commits)

Every commit message in this repo follows **Conventional Commits**.

## Format

```
<type>(<optional scope>): <subject>

<optional body: WHY the change was made, wrapped at ~72 chars>

<optional footer: BREAKING CHANGE: ..., Refs #12>
```

## Rules for the subject line

- Lowercase type, then `: `, then the subject.
- Subject: imperative mood ("add", "fix", "remove"; not "added" / "adds"), lowercase start, no trailing period, at most 72 characters.
- Describe what the change **does**, not which files changed. The message must match the diff: a commit that changes behaviour must not be described as "comments" or "cleanup".
- One logical change per commit. If the staged diff mixes unrelated changes, suggest splitting it.

## Types

| Type | Use for |
|---|---|
| `feat` | a new feature for the user |
| `fix` | a bug fix |
| `refactor` | code change that neither fixes a bug nor adds a feature |
| `perf` | performance improvement |
| `style` | formatting only (Pint), no behaviour change |
| `test` | adding or fixing tests only |
| `docs` | documentation only (README, docs/, comments) |
| `build` | Dockerfile, .dockerignore, Composer/npm build setup |
| `ci` | GitHub Actions and other CI config |
| `chore` | tooling, dev dependencies, config, maintenance |
| `revert` | reverting an earlier commit |

## Scopes used in this project (optional)

`docker`, `deploy`, `setup`, `db`, `auth`, `ui`, `api`, `deps`, `ci`, `config`, `hooks`, `tasks`, `habits`, `day-count`, `planning`

Add a new scope only for a new area of the app (e.g. `health`, `finance` once those features exist).

## How to write the message

1. Run `git diff --staged` (or `git diff` if nothing is staged) and read the actual change.
2. Choose the single best type from the table.
3. Add a scope only if it makes the message clearer.
4. Write the subject. Add a body when the reason is not obvious from the subject (for example why a workaround was needed).
5. Never put secrets, keys, passwords or personal emails in a message.
6. Check the final message before giving it: the subject must start with a lowercase letter and must not end with a period or a quote. When suggesting a shell command, the closing `"` of `-m "..."` goes right after the last word, with nothing after it.

## Enforcement

The `commit-msg` hook ([`.githooks/commit-msg`](../../../.githooks/commit-msg)) blocks a commit whose subject breaks the format: unknown type, capital first letter, trailing period or quote, more than 72 characters. Git's own merge, revert and fixup messages are allowed. A subject that must start with a proper noun can be reworded (`feat: add BrainHub logo`, not `feat: BrainHub logo`).

## Examples from this project

```
chore: initial Laravel 13 setup
build(docker): add Dockerfile for Northflank deploy
fix: trust Northflank proxy so generated URLs use https
fix(docker): switch to FrankenPHP to fix s6 pid 1 crash on Northflank
chore: add Larastan (level 5) and pre-commit hook
docs: add deployment guide
chore(docker): add Laravel Sail with MySQL for local development
ci(deps): add dependabot for weekly dependency updates
feat(deploy): add sentry error tracking for live
docs(deploy): document free plan limits and when to fix them
```

With a body:

```
fix(docker): switch to FrankenPHP to fix s6 pid 1 crash on Northflank

Northflank wraps the container entrypoint, so the image's /init does
not run as PID 1 and s6-overlay exits with code 100. The FrankenPHP
variant runs as a single process without s6.
```

## Bad → good

| Bad | Why | Good |
|---|---|---|
| `Project Setup` | no type, vague | `chore: initial Laravel 13 setup` |
| `fixed bug` | past tense, vague | `fix: show error when email is already taken` |
| `Update app.php` | names a file, not the change | `fix: trust Northflank proxy so generated URLs use https` |
| `feat: Added login.` | past tense, capital, period | `feat: add login page` |
| `docs: add guide"` | stray quote copied from `-m "..."` | `docs: add guide` |
