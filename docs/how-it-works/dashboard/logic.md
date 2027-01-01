# Dashboard: logic

## Rules

| Rule | Where in the code |
|---|---|
| Login needed | group `auth` in [`routes/web.php`](../../../routes/web.php) |
| Only your own data | every query in [`DashboardController`](../../../app/Http/Controllers/DashboardController.php) starts at `$request->user()` |
| The controller only reads. It never changes data | `DashboardController::__invoke()` |
| "Good morning" before 12:00, "Good afternoon" before 17:00, then "Good evening". Also "Good morning" just after midnight | `match` in `__invoke()` |
| The time and date are those of India, not UTC | `now(config('app.display_timezone'))` |
| Tasks: open tasks, and tasks completed today. The 3 newest open ones are in the list | `Task::forToday()`, `latest('id')`, and `take(3)` in `tasks.blade.php` |
| Habits: planned today, or done today | `HabitSheet::todayRows()` |
| Coming up: only dates of the type "left", from today on, the nearest 3. A yearly date counts to its next time | `DayCount::days`, then filter and sort in `__invoke()` |

The rules themselves belong to their features: [tasks](../daily-tasks/logic.md), [habits](../habits/logic.md), [day count](../day-count/logic.md).

## What happens when you open it

1. `GET /dashboard` goes to `DashboardController`. `/` redirects here too. Logged out, you go to `/login`.
2. The controller takes the time in India, and picks the greeting.
3. **Tasks:** it loads the tasks of today, newest first, and counts the done ones. Progress = done ÷ all, as a round percentage. No tasks = 0.
4. **Dates:** it loads all your dates of the type "left". Then it keeps those with `days` of 0 or more, sorts by `days` and takes 3.
5. **Habits:** it makes a `HabitSheet` of this week, the same class as the Habits page.
6. `dashboard/index.blade.php` shows date and greeting, and includes one file for each card.

What the view gets:

| Variable | Holds | Used in |
|---|---|---|
| `greeting`, `today` | text | `index` |
| `openTasks` | all open tasks | `tasks` |
| `doneCount` | number of tasks done today | `tasks` |
| `progress` | 0 to 100 | `tasks` |
| `habitSheet` | the week of habits. The card calls `todayRows()`, `doneTodayCount()` and `allDoneToday()` | `habits` |
| `comingUp` | at most 3 dates | `day-count` |

## What happens when you click a habit

1. The habit is a small form, made by [`<x-habit-click>`](../../../resources/views/components/habit-click.blade.php). It chooses the next state:

   | Now | Sends |
   |---|---|
   | empty | `PUT /habits/{habit}/ticks/{date}` with `is_done=1` |
   | ✓ | the same with `is_done=0` |
   | ✗ | `DELETE /habits/{habit}/ticks/{date}` |

2. [`HabitTickRequest`](../../../app/Http/Requests/HabitTickRequest.php) checks that it is your habit, and that the day can be changed.
3. [`HabitTickController`](../../../app/Http/Controllers/HabitTickController.php) saves it in the habits feature.
4. `back()` opens the page of the click again: here the dashboard, with the new state.

## Special cases

| Case | What happens |
|---|---|
| Page open since yesterday, then a click on a habit | the form still has the date of yesterday. Yesterday can be changed, so it is saved **for yesterday** |
| Page open for two days or more | refused: "This day is over." Shown only when the card has habits for today |
| A double click on a habit | both clicks send the same form. The second changes nothing |
| A habit of another user | 403 |
| A task ticked today, after midnight | it is no longer "done today", and leaves the count |
| A date that is over | not shown. A yearly date shows again with the days to next year |

## Add a card for a new feature

1. Add its data in `DashboardController`. Ask the feature for it, with a scope or a class of that feature.
2. Create `resources/views/dashboard/<feature>.blade.php`. Start with a comment that says which variables it needs, like the other cards.
3. Add an `@include` in `index.blade.php`.
4. Add a test in `tests/Feature/Dashboard/DashboardTest.php`: the data, the empty card, and only my own data.
5. Update these docs.

## Why it works this way

- **No rules of its own:** a rule like "which tasks are for today" is only in its feature. So the dashboard and the feature page always agree.
- **Dates are filtered in PHP, not in SQL:** `days` is not a column. It is calculated from the date, today and "every year". A person has few dates, so loading them all is fine.
- **One file for each card:** a new feature adds a file and does not change the other cards.

## Be careful

- **Do not copy a rule into the dashboard.** Change it in the feature, and check both pages.
- **Use the time of India** for everything about "today". The server runs in UTC, 5½ hours behind, so just after midnight its date is still yesterday.
- **Keep the name `dashboard` for the route.** Login, logo and menu use it.
- **`progress` is for tasks only.** The habits card calculates its own bar.
