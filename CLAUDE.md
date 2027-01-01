# BrainHub project rules

BrainHub is a personal app for daily tasks and habits, health and exercise, and personal finance. All data is stored as rows in MySQL. Stack: Laravel 13, PHP 8.3, Vite 8, Tailwind CSS 4.

## The three repos

This repo is one of three. Each has its own git, docs and releases.

| Repo | Folder | What it holds |
|---|---|---|
| Hub | `../` | docs for web **and** app: goal, roadmap, decisions, API list (`../docs/api/`), full feature plans (`../docs/planning/`) |
| Web | `./` (this repo) | website, API and database |
| App | `../brainhub-app/` | phone app (Expo). All its data comes from the API in this repo |

- **Feature for web and app:** the full plan goes in the hub, in `../docs/planning/<feature-name>/v1/`. `docs/planning/` in this repo only has the website design and `TODO.md`.
- **Order:** hub plan → web (database, API, pages) → app → hub roadmap. Web goes live before the app release that needs it.
- **When changing the API:** the released app must keep working. Check how `../brainhub-app/src/features/` uses it, and update `../docs/api/`.
- **Before saying what the app has**, look in `../brainhub-app/docs/features/` and its `CHANGELOG.md`.
- **Before changing files in another repo**, read its `CLAUDE.md` if it has one. Suggest separate commits for each repo.

## Skills

Use these project skills (in `.claude/skills/`) instead of improvising:

| Skill | Use whenever |
|---|---|
| `commit-message` | writing, suggesting, rewording or reviewing a commit message |
| `pull-request` | writing or suggesting a PR title or description, for `develop` or `main` |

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
  - When the user asks for a PR to `main`: first check that `CHANGELOG.md` on `origin/develop` has the new version and that `docs/features/` is up to date. If not, say so and fix it before giving the PR text.
  - When a PR to `main` is merged: show the remaining checklist items (deploy, live checks, tag and release, hub README) and remind the user until they are done. Check what git can show (`git ls-remote --tags origin`) instead of assuming.

## Documentation

Project docs live in `docs/`. Read `docs/README.md` first: it defines the structure and the rules.

| Folder | Use for |
|---|---|
| `docs/setup/development/` | local setup (Sail) |
| `docs/setup/live/` | Docker image, Northflank deployment and limits, monitoring |
| `docs/workflow/` | git workflow, code quality, git hooks, CI, Dependabot |
| `docs/features/` | how each feature works **now** (`<feature-name>.md`) |
| `docs/planning/` | plans written before building a feature, one folder per version (`<feature-name>/v1/`) |
| `CHANGELOG.md` | release notes, newest version first |

- **Before building a feature**, check `docs/planning/` and `docs/features/`, and the limits in `docs/setup/live/deployment.md` (queue worker, scheduler, file storage).
- **When asked to plan a feature**, write `docs/planning/<feature-name>/v1/README.md` (`v2` for the next big change) from `docs/planning/_template.md`. Pictures go in `ui-images/` next to it.
- **When work on a feature starts or is finished**, update `docs/planning/<feature-name>/TODO.md` (In progress, To do, Completed).
- **When a feature is added or changed**, update `docs/features/<feature-name>.md` in the same PR. Check the code first, replace old information instead of adding below it, and take new screenshots when the page changed. Only what works today: future ideas go in `docs/planning/`, history in `CHANGELOG.md`.
- **Before every release**, check the docs in `docs/features/` of every feature changed since the last tag against the code, and fix what is out of date. Do this before writing the `CHANGELOG.md` entry.
- **When changing the Dockerfile, `.dockerignore`, Northflank settings or environment variables**, update `docs/setup/live/`.
- **When changing tooling, hooks, CI or skills**, update `docs/workflow/` and this file.
- Add every new doc to the `README.md` index of its folder. File names: lowercase, hyphen-separated.

## Never

- Put secret values (APP_KEY, DSN, passwords, tokens) or personal emails in code, docs, commit messages or PRs.
- Commit `.env`.
