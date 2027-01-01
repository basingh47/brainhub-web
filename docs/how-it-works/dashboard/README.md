# Feature: dashboard

| | |
|---|---|
| Status | Live on the website. The phone app has its own Today tab |
| Next | [plan for the next version](../../planning/dashboard/next-version/README.md) |
| Last checked against the code | 2027-01-01 |

| Doc | Answers |
|---|---|
| [ui.md](ui.md) | What is on the screen, and what does each click do? |
| [logic.md](logic.md) | Which data goes in each card, and how do I add a card? |

**No `database.md` and no `api.md`:** the dashboard has no table and no API endpoint of its own. It reads from other features:

| Card | Feature | Its tables | Its API |
|---|---|---|---|
| Today's tasks | [daily tasks](../daily-tasks/README.md) | [database](../daily-tasks/database.md) | [api](../daily-tasks/api.md) |
| Today's habits | [habits](../habits/README.md) | [database](../habits/database.md) | [api](../habits/api.md) |
| Coming up | [day count](../day-count/README.md) | [database](../day-count/database.md) | [api](../day-count/api.md) |

## What you can do

The first page after login, called "Today" in the menu. It shows what to do today and what is coming.

| To | Do this |
|---|---|
| See what is left today | open `/dashboard` |
| Set a habit to ✓ or ✗ | click the habit |
| Open a feature | "See all →" on its card |
| Add the first task, habit or date | the link in the empty card |

![Dashboard with the cards Today's tasks, Today's habits and Coming up](images/page.png)

## Files

| File | Job |
|---|---|
| [`routes/web.php`](../../../routes/web.php) | `GET /dashboard` (name `dashboard`), login needed. `/` redirects to it |
| [`DashboardController.php`](../../../app/Http/Controllers/DashboardController.php) | one method, `__invoke()`: collects the data of all cards |
| [`dashboard/index.blade.php`](../../../resources/views/dashboard/index.blade.php) | the page: date, greeting, and the 3 cards |
| [`dashboard/tasks.blade.php`](../../../resources/views/dashboard/tasks.blade.php) | card "Today's tasks" |
| [`dashboard/habits.blade.php`](../../../resources/views/dashboard/habits.blade.php) | card "Today's habits" |
| [`dashboard/day-count.blade.php`](../../../resources/views/dashboard/day-count.blade.php) | card "Coming up" |

## Connected to

| Feature | Through |
|---|---|
| [Daily tasks](../daily-tasks/README.md) | `Task::forToday()` in [`Task.php`](../../../app/Models/Task.php) |
| [Habits](../habits/README.md) | [`HabitSheet`](../../../app/Support/HabitSheet.php) and [`Week`](../../../app/Support/Week.php) to read. A click goes to [`HabitTickController`](../../../app/Http/Controllers/HabitTickController.php) |
| [Day count](../day-count/README.md) | the `days` of each [`DayCount`](../../../app/Models/DayCount.php) |
| Phone app, Today tab | shows the same 3 cards, but does not use `DashboardController`. It calls `GET /api/tasks`, `GET /api/habits/sheet` and `GET /api/day-counts`. There you can tick a task on the card |
| [Authentication](../authentication/README.md) | sends you here after login. The top bar is in its [shared layout](../authentication/ui.md#shared-layout) |

## Tests

```bash
./vendor/bin/sail artisan test tests/Feature/Dashboard
```

| Test | Checks |
|---|---|
| [`DashboardTest.php`](../../../tests/Feature/Dashboard/DashboardTest.php) | the 3 newest open tasks and the progress, the next 3 dates, only the habits of today, ticking a habit, a habit with ✗, no habit planned today, only my data, empty cards, all tasks done |
| [`LoginTest.php`](../../../tests/Feature/Auth/LoginTest.php) | the greeting and date in Indian time, login needed |

## Known limitations

- A task cannot be ticked here: a click opens the Tasks page.
- The cards and their order are the same for everybody.
- The page does not update by itself. Reload it to see a change from the phone.
