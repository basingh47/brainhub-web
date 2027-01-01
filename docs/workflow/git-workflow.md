# Git workflow

## Branches

| Branch | Purpose |
|---|---|
| `develop` | daily work and small fixes. Every push is checked by CI. Not deployed. |
| `feat/<name>` | one bigger feature, e.g. `feat/authentication`. Created from `develop`, merged back with a pull request, then deleted. |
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

## Feature branches

For a bigger feature, use a separate branch so `develop` stays clean:

```bash
git switch develop && git pull
git switch -c feat/authentication
git push -u origin feat/authentication
```

When it is finished, open a pull request with base `develop` ← compare `feat/authentication`, wait for CI to be green, and merge with **Create a merge commit**. GitHub then deletes its copy of the branch. Delete your local copy:

```bash
git switch develop && git pull
git branch -d feat/authentication   # refuses if the work is not merged
```

CI runs on the pull request, not on pushes to the feature branch before it is open.

## Releasing to `main` (going live)

Follow the [release checklist](#release-checklist) for every release. How to make the pull request:

1. On GitHub: **Pull requests → New pull request**, base `main` ← compare `develop`.
2. Write a title (Conventional Commits style). GitHub fills the description from [`.github/pull_request_template.md`](../../.github/pull_request_template.md): Summary, Changes, Before deploying, How to test, Checklist. Rules and an example: [`.claude/skills/pull-request/SKILL.md`](../../.claude/skills/pull-request/SKILL.md).
3. Wait for the checks: **CI / checks** (required) and **SonarCloud Code Analysis**.
4. Review the **Files changed** tab.
5. Merge with **Create a merge commit**. To go live, build and deploy `main` in Northflank (see [deployment.md](../setup/live/deployment.md#how-a-deploy-works)). Do not use "Squash and merge": squashing makes `main` and `develop` drift apart and the same commits reappear in the next PR.
6. Update your local `main`:

```bash
git switch main && git pull && git switch develop
```

### Release checklist

Copy this for every release and tick it off in order.

**Before the PR, on `develop`**

- [ ] Everything for this release is merged into `develop` and CI is green
- [ ] The docs in [`docs/how-it-works/`](../how-it-works/README.md) of every changed feature show how it works now
- [ ] Choose the version number (table below)
- [ ] Add the new version at the top of [`CHANGELOG.md`](../../CHANGELOG.md), commit and push. Check on GitHub that it is on `develop`

**The PR**

- [ ] Open the PR `develop` → `main`, wait for green CI, merge with **Create a merge commit**
- [ ] `develop` still exists after the merge

**Go live**

- [ ] Build and deploy the latest `main` commit in Northflank
- [ ] Do the steps from "Before deploying" in the PR and check the live site ([how](../setup/live/deployment.md#checking-a-deploy))

**Tag and release, after live works**

- [ ] GitHub → **Releases → Create a new release**: new tag `vX.Y.Z`, target **`main`**, title `vX.Y.Z: <main change>`, one or two sentences and a link to `CHANGELOG.md`. Label it **Pre-release** while the version is `0.x`
- [ ] Add one line to the **Releases** table in the README of the BrainHub hub repo, and update its roadmap, its `docs/planning/README.md` and the `README.md` of the feature there
- [ ] Delete `planning/<feature>/next-version/` (if the app has a part: only after the app release) and update the table in [planning/README.md](../planning/README.md)

### Version numbers

| Change | Example |
|---|---|
| Bug or security fix | `v0.1.0` → `v0.1.1` |
| New feature | `v0.1.1` → `v0.2.0` |
| The website is no longer in development (the owner decides) | `v1.0.0` |

A PR with only docs, tests or CI changes needs no version, tag or release. Never move or reuse a tag that is already published: make a new version instead.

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

## Branch protection on `develop`

GitHub ruleset `protect-develop`:

| Rule | Setting |
|---|---|
| Restrict deletions | on |

Everything else is off, so small fixes can still be pushed directly to `develop`.

## Automatic branch deletion

**Settings → General → Pull Requests → Automatically delete head branches** is on: GitHub deletes a pull request's source branch after the merge.

Releases merge `develop` into `main`, so `develop` is the source branch there. The `protect-develop` ruleset stops GitHub from deleting it. **Do not remove that ruleset while automatic deletion is on.**

If a branch is deleted by mistake, open its pull request and click **Restore branch**.

## Rules

- Do not rewrite history that is already pushed (`rebase` + `push --force`), except on `develop` while you are the only developer and with a backup branch.
- Never commit secrets: `.env` is git-ignored. Use Northflank variables for production values.
- One logical change per commit.
