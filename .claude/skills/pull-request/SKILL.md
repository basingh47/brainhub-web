---
name: pull-request
description: Write the title and description of a pull request for the BrainHub web project. Use whenever creating a PR, suggesting PR text, or reviewing a PR description in this repo (normally develop → main).
---

# Pull requests for BrainHub

## When a PR is made

- Only **`develop` → `main`**. `main` is live: merging a PR is the step before a deploy.
- Dependabot opens its own PRs into `develop`; leave their text as it is.
- Merge with **Create a merge commit**, never squash (squashing makes `main` and `develop` drift apart).

## How to write it

1. Read what the PR contains, not what you remember:
   ```bash
   git fetch origin
   git log --oneline origin/main..origin/develop
   git diff --stat origin/main..origin/develop
   ```
2. Check that everything is pushed (`git status`, `git log origin/develop..develop`). If not, say so first.
3. Write the **title** (rules below).
4. Write the **description** with the sections of `.github/pull_request_template.md`, in that order.
5. Give the title and the description as two separate copy-paste blocks.

## Title

Same format as a commit subject (see the `commit-message` skill): `<type>(<optional scope>): <subject>`, imperative, lowercase, no period, at most 72 characters.

- One topic: use that commit's type and scope (`feat(auth): add login and registration`).
- Several topics: use the most important type and list the main topics (`feat: add logo, Sail, Sentry and docs`). If it gets longer than 72 characters, name the top 3.

## Description sections

| Section | Content |
|---|---|
| **Summary** | 1-2 sentences: what changes for the user or the project, and why |
| **Changes** | one bullet per area, bold label first (`**UI:**`, `**Auth:**`, `**Local dev:**`, `**Monitoring:**`, `**Docs:**`). Describe behaviour, not file names |
| **Before deploying** | Northflank variables to add (names only), migrations, manual steps, as `- [ ]` items. "Nothing" if none |
| **How to test** | numbered steps someone can follow: local command, URL, what they should see; and what to check on live after deploy |
| **Checklist** | keep the template's three items and tick the ones that are true |

## Rules

- Every bullet must match a real commit in `origin/main..origin/develop`. Do not mention work that is not in the PR.
- Mention when the live `Dockerfile`, environment variables or database change: these need attention at deploy time.
- Never put secret values (DSN, APP_KEY, passwords), personal emails or tokens in the title or description.
- Keep it short: a reviewer should understand it in one minute.

## Example

Title:
```
feat(deploy): add sentry error tracking for live
```

Description:
```markdown
## Summary
Report unhandled exceptions on the live site to Sentry so errors are emailed instead of only logged.

## Changes
- **Monitoring:** `sentry/sentry-laravel` hooked into Laravel's exception handler; active only when `SENTRY_LARAVEL_DSN` is set
- **Docs:** `docs/setup/live/monitoring.md`, DSN variable in `deployment.md`

## Before deploying
- [ ] Add `SENTRY_LARAVEL_DSN` to Northflank runtime variables

## How to test
1. After deploy, open a URL that errors (or run `php artisan sentry:test` in the Northflank shell)
2. The error appears in Sentry → Issues and an email arrives

## Checklist
- [x] Commit messages follow Conventional Commits
- [x] Docs updated (`docs/`) if setup, deploy, workflow or a feature changed
- [x] No secrets, keys or personal emails in code, docs or this description
```
