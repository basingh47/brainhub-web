# Feature: dashboard

| | |
|---|---|
| Status | Done, not live yet |
| Plan | none; the cards come from the designs of [daily tasks](../planning/daily-tasks/README.md) and [day count](../planning/day-count/README.md) |
| Last updated | 2026-12-30 |

## What it does

The "Today" page, the first page after login. It shows what to do today and what is coming, **only to read**. Adding, ticking and editing happen on the feature pages.

| Card | Shows | "See all" opens |
|---|---|---|
| Today's tasks | how many are left and done today, progress bar, the 3 newest open tasks; a click on one opens the Tasks page | `/tasks` |
| Coming up | the next 3 dates with the days left, nearest first; "Today" when it is today | `/day-count` |

An empty card has a link to add the first item. When every task is done, the card says "All done 🎉".

## Screenshots

Sample data, taken on 2026-12-30.

### The page

![Dashboard with the cards Today's tasks and Coming up](images/dashboard/page.png)

### Nothing added yet

![Dashboard with empty cards and links to add a task or a date](images/dashboard/empty.png)

### Dark theme

![Dashboard in the dark theme](images/dashboard/dark.png)

### On a phone

<img src="images/dashboard/phone.png" alt="Dashboard on a phone" width="300">

## How it works

- **Route:** `GET /dashboard` → `DashboardController`. `/` redirects here.
- **Data:** the controller collects a little data from each feature. The rules stay in the feature: `Task::forToday()` picks the tasks, `DayCount` calculates `days`.
- **Views:** `resources/views/dashboard/`: `index` (greeting and grid), and one file per card, named after its feature: `tasks`, `day-count` (the "Coming up" card).
- **Days:** "Coming up" always shows days and ignores the "Show as" format, because the card is small.

### Add a card for a new feature

1. Add its data in `DashboardController`.
2. Create `resources/views/dashboard/<feature>.blade.php`.
3. Add an `@include` in `index.blade.php`.
4. Add a test in `tests/Feature/Dashboard/DashboardTest.php`.

## Configuration

None.

## Permissions

Logged-in users only. Every card loads only the user's own data.

## Tests

`tests/Feature/Dashboard/DashboardTest.php`: the 3 newest open tasks, the next 3 dates, only own data, empty cards, all done. Greeting, date and login are checked in `tests/Feature/Auth/LoginTest.php`.

## Known limitations

- No Routine card until that feature is built.
- The phone app's Today tab does not show this data yet.
