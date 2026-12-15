# Git workflow

## Branches

| Branch | Purpose |
|---|---|
| `develop` | daily work. Every push is checked by CI. Not deployed. |
| `main` | live code. Only changes through a pull request from `develop`; deployed by hand in Northflank. |

Never commit directly to `main`. Branch protection blocks it anyway.

## Daily flow

```bash
git switch develop
# ...write code...
git add .
git commit -m "feat: add profile page"   # hooks run Pint + Larastan, then check the message
git push                                 # CI runs (nothing is deployed yet)
```

## Releasing to `main` (going live)

1. On GitHub: **Pull requests → New pull request**, base `main` ← compare `develop`.
2. Write a title (Conventional Commits style). GitHub fills the description from [`.github/pull_request_template.md`](../../.github/pull_request_template.md): Summary, Changes, Before deploying, How to test, Checklist. Rules and an example: [`.claude/skills/pull-request/SKILL.md`](../../.claude/skills/pull-request/SKILL.md).
3. Wait for the checks: **CI / checks** (required) and **SonarCloud Code Analysis**.
4. Review the **Files changed** tab.
5. Merge with **Create a merge commit**. To go live, build and deploy `main` in Northflank (see [deployment.md](../setup/live/deployment.md#how-a-deploy-works)). Do not use "Squash and merge": squashing makes `main` and `develop` drift apart and the same commits reappear in the next PR.
6. Update your local `main`:

```bash
git switch main && git pull && git switch develop
```

## Commit messages

All commits follow [Conventional Commits](https://www.conventionalcommits.org/): `<type>(<optional scope>): <subject>`.

| Type | Use for |
|---|---|
| `feat` | a new feature |
| `fix` | a bug fix |
| `refactor` | code change with the same behaviour |
| `perf` | performance |
| `style` | formatting only |
| `test` | tests only |
| `docs` | documentation only |
| `build` | Dockerfile, build setup |
| `ci` | GitHub Actions |
| `chore` | tooling, dependencies, config |
| `revert` | reverting a commit |

Rules: imperative mood ("add", not "added"), lowercase, no trailing period, at most 72 characters, and the message must describe what the diff actually does.

Full rules and examples: [`.claude/skills/commit-message/SKILL.md`](../../.claude/skills/commit-message/SKILL.md).

The [`commit-msg` hook](../../.githooks/commit-msg) blocks a commit whose message breaks these rules (see [code-quality.md](code-quality.md#git-hooks)).

## Branch protection on `main`

GitHub ruleset `protect-main`:

| Rule | Setting |
|---|---|
| Restrict deletions | on |
| Block force pushes | on |
| Require a pull request before merging | on, 0 required approvals (a solo developer cannot approve their own PR; raise this when the team grows) |
| Require status checks to pass | `checks` (from CI) |

## Rules

- Do not rewrite history that is already pushed (`rebase` + `push --force`), except on `develop` while you are the only developer and with a backup branch.
- Never commit secrets: `.env` is git-ignored. Use Northflank variables for production values.
- One logical change per commit.
