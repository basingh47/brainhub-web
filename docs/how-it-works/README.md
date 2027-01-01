# How it works: start here

For everybody who is new in this project, person or AI agent. This page explains the whole website. Each feature folder explains one feature as it works **now**.

## The features

| Folder | What it does | Page | Status |
|---|---|---|---|
| [authentication](authentication/README.md) | log in and out, on the website and in the app | `/login` | Live, a new password for an account is still to do |
| [dashboard](dashboard/README.md) | today's tasks, habits and next dates on one page | `/dashboard` | Live |
| [daily-tasks](daily-tasks/README.md) | a to-do list | `/tasks` | Live |
| [habits](habits/README.md) | a sheet for the week with ✓ and ✗ | `/habits` | Live |
| [day-count](day-count/README.md) | days until or since a date | `/day-count` | Live |

Start with daily-tasks, the simplest. Habits is the hardest.

## What is in a feature folder

| File | Answers |
|---|---|
| `README.md` | What can I do with it, and which files belong to it? |
| `ui.md` | What is on the screen, and what does each button do? |
| `logic.md` | What are the rules, and what happens step by step? |
| `database.md` | Which tables and columns does it use? |
| `api.md` | Which endpoints does the phone app use? |
| `images/` | How does it look now? |

The dashboard has no `database.md` and `api.md`: it only shows data of other features.

## How the project works

Laravel 13 and MySQL. Pages are Blade files with Tailwind CSS. There is almost no JavaScript: only the light and dark theme, and the clock on the login page. The phone app is another project (`brainhub-app`) and uses the API of this one.

```
Browser                          Phone app
   │ session cookie                 │ token
   ▼                                ▼
routes/web.php                   routes/api.php
   ▼                                ▼
Http/Controllers/                Http/Controllers/Api/
   │        both use the same:      │
   ├── Requests/   is the data right?
   ├── Policies/   is it your own row?
   ├── Models/     rules and database
   │                                │
   ▼                                ▼
views/  HTML page                Resources/  JSON
```

The rules are only in the shared part, so website and app always do the same.

## Project folders

| Folder | What is in it |
|---|---|
| [`routes/`](../../routes) | every address: `web.php` for pages, `api.php` for the app |
| [`app/Http/Controllers/`](../../app/Http/Controllers) | one controller for each feature; the same for the app in `Api/` |
| [`app/Http/Requests/`](../../app/Http/Requests) | which data a form or the app may send |
| [`app/Http/Resources/`](../../app/Http/Resources) | which fields the app gets |
| [`app/Policies/`](../../app/Policies) | who may change a row |
| [`app/Models/`](../../app/Models) | one class for each table, with its rules |
| [`app/Support/`](../../app/Support) | `Week` and `HabitSheet`, the calculations of habits |
| [`app/Console/Commands/`](../../app/Console/Commands) | `user:create`, makes an account |
| [`resources/views/`](../../resources/views) | the pages, one folder for each feature |
| [`resources/views/components/`](../../resources/views/components) | shared parts: layout, window, delete popup, theme switch, habit box |
| [`resources/css/app.css`](../../resources/css/app.css) | colours and fonts |
| [`database/migrations/`](../../database/migrations) | every change of the tables, oldest first |
| [`database/factories/`](../../database/factories) | sample rows for tests |
| [`tests/Feature/`](../../tests/Feature) | tests, one folder for each feature |
| [`config/`](../../config) | settings |
| [`docs/`](../README.md) | setup, workflow, how it works, planning |

Names are not always the same: the folder `daily-tasks` here is `Task` and `tasks` in the code.

## Database

MySQL. Tests use SQLite in memory.

```
users ─┬─< tasks
       ├─< day_counts
       ├─< habits ──< habit_ticks
       └─< personal_access_tokens
```

`─<` means "has many": one user has many tasks.

| Table | One row is | Details |
|---|---|---|
| `users` | an account | [authentication](authentication/database.md) |
| `sessions` | one browser that visits the website | [authentication](authentication/database.md) |
| `personal_access_tokens` | one login of the phone app | [authentication](authentication/database.md) |
| `password_reset_tokens` | not used yet | [authentication](authentication/database.md) |
| `tasks` | a task | [daily-tasks](daily-tasks/database.md) |
| `habits` | a habit, or an older version of it | [habits](habits/database.md) |
| `habit_ticks` | the answer for one habit on one day | [habits](habits/database.md) |
| `day_counts` | a date to count to or from | [day-count](day-count/database.md) |
| `cache`, `cache_locks` | Laravel's cache, also counts wrong logins | |
| `jobs`, `job_batches`, `failed_jobs` | Laravel's queue, not used yet | |
| `migrations` | which migrations have run | |

## Rules for every feature

- **Own data only:** lists load through the user (`$request->user()->tasks()`), and a policy stops changes to another user's row (`403`).
- **Today is the date in India** (`config('app.display_timezone')`). The database saves times in UTC.
- **Delete hides:** tasks and dates get a `deleted_at`, habits get an `ends_on`. The row stays.
- **Windows open by the address**, like `/tasks?edit=5`, so they are still open after an error.
- **The released app must keep working** when the API changes.

## Add a field to a feature

Example: a field `note` for a task.

1. A new **migration** for the column. Never change an old migration: it has already run on live.
2. The **model**: add it to `#[Fillable]`, and to `casts()` if it is not text.
3. The **request**: its rule. Optional, so the released app keeps working.
4. The **resource**: only if the app needs it.
5. The **view**: the form, and the place where it shows.
6. **Tests** for website and API.
7. **Docs:** `database.md`, `ui.md` and `api.md` of the feature, and the API list in the hub.
8. Then the app: [code rules, "Adding a field"](https://github.com/basingh47/brainhub-app/blob/main/docs/workflow/code-rules.md#adding-a-field).

For a habit, look at `Habit::change()` first: an edit can make a new row ([habits](habits/logic.md#what-happens-when-you-edit-a-habit)).

## Writing these docs

- Copy the folder [`_template/`](_template/README.md) for a new feature.
- Update the docs in the same PR as the code. Check the code first, and replace old text instead of adding below it.
- Pictures go in `<feature>/images/`: `page.png`, one for each window or state, and `phone.png` (390 px wide); the others are 1200 × 900. Use sample data only.
- Only what works today. Plans are in [planning/](../planning/README.md).
