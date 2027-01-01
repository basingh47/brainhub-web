# Feature: dashboard

| | |
|---|---|
| Status | Done: website page; the phone app shows the same cards on its Today tab |
| Plan | none; the cards come from the designs of [daily tasks](../planning/daily-tasks/v1/README.md) [day count](../planning/day-count/v1/README.md) and [habits](../planning/habits/v1/README.md) |
| Last updated | 2027-01-01 |

## What it does

The "Today" page, the first page after login. It shows what to do today and what is coming. Habits can be ticked here; everything else happens on the feature pages.

| Card | Shows | "See all" opens |
|---|---|---|
| Today's tasks | how many are left and done today, progress bar, the 3 newest open tasks; a click on one opens the Tasks page | `/tasks` |
| Today's habits | the habits planned today, how many are left and done, progress bar. A click changes one: empty → ✓ → ✗ → empty | `/habits` |
| Coming up | the next 3 dates with the days left, nearest first; "Today" when it is today | `/day-count` |

An empty card has a link to add the first item. When every task or habit of today is done, its card says "All done 🎉".

## Screenshots

Sample data, taken on 2026-12-31.

### The page

![Dashboard with the cards Today's tasks, Today's habits and Coming up](images/dashboard/page.png)

### Nothing added yet

![Dashboard with empty cards and links to add a task, a habit or a date](images/dashboard/empty.png)

### Dark theme

![Dashboard in the dark theme](images/dashboard/dark.png)

### On a phone

<img src="images/dashboard/phone.png" alt="Dashboard on a phone" width="300">

## How it works

- **Route:** `GET /dashboard` → `DashboardController`. `/` redirects here.
- **Data:** the controller collects a little data from each feature. The rules stay in the feature: `Task::forToday()` picks the tasks, `DayCount` calculates `days`, `HabitSheet::todayRows()` picks the habits.
- **Views:** `resources/views/dashboard/`: `index` (greeting and grid), and one file per card, named after its feature: `tasks`, `habits`, `day-count` (the "Coming up" card).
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

`tests/Feature/Dashboard/DashboardTest.php`: the 3 newest open tasks, the next 3 dates, the habits of today and ticking them, only own data, empty cards, all done. Greeting, date and login are checked in `tests/Feature/Auth/LoginTest.php`.

## Known limitations

None.
