# BrainHub web

The website, API and database of BrainHub, my personal app for organising life. The phone app ([`brainhub-app`](https://github.com/basingh47/brainhub-app)) uses the same data through the API.

**Stack:** Laravel 13 (PHP 8.3), MySQL 8.4, Tailwind CSS 4, Vite. Runs locally with Laravel Sail (Docker), live on Northflank.

## What works

| Feature | Website | API |
|---|---|---|
| [Authentication](docs/how-it-works/authentication/README.md) | ✅ | ✅ |
| [Daily tasks](docs/how-it-works/daily-tasks/README.md) | ✅ | ✅ |
| [Habits](docs/how-it-works/habits/README.md) | ✅ | ✅ |
| [Day count](docs/how-it-works/day-count/README.md) | ✅ | ✅ |

Release notes: [CHANGELOG.md](CHANGELOG.md). What comes next: [roadmap](https://github.com/basingh47/brainhub/blob/main/docs/roadmap.md).

## Quick start

First time on this computer? Do the [first-time setup](docs/setup/development/README.md#first-time-setup). After that, every day:

```bash
./vendor/bin/sail up -d              # start the app and MySQL
./vendor/bin/sail artisan migrate    # run new migrations (if any)
./vendor/bin/sail npm run dev        # page styles, keep this terminal open
```

Open http://localhost:8000. There is no sign-up page: create your account once with `./vendor/bin/sail artisan user:create`.

Run the tests with `./vendor/bin/sail test`.

## Docs

| Doc | Answers |
|---|---|
| [Local setup](docs/setup/development/README.md) | How do I run it on my computer? |
| [Live setup](docs/setup/live/README.md) | How does the live site run and deploy? |
| [Git workflow](docs/workflow/git-workflow.md) | Branches, commits, pull requests, releases |
| [Code quality](docs/workflow/code-quality.md) | Code checks, tests, git hooks, CI |
| [How it works](docs/how-it-works/README.md) | How does the project work: folders, tables, every feature? |
| [Planning](docs/planning/README.md) | What is being designed or built? |
| [API endpoints](https://github.com/basingh47/brainhub/blob/main/docs/api/README.md) | Which endpoints can the app call? |

All docs and their rules: [docs/README.md](docs/README.md).
