# Feature: habits

| | |
|---|---|
| Status | Live: website, API, [dashboard card](../dashboard/README.md) and phone app |
| Next | [plan for the next version](../../planning/habits/next-version/README.md): a reminder for each habit |
| Last checked against the code | 2027-01-01 |

| Doc | Answers |
|---|---|
| [ui.md](ui.md) | What is on the screen, and what does each button do? |
| [logic.md](logic.md) | What are the rules, and what happens step by step? |
| [database.md](database.md) | Which tables and columns does it use? |
| [api.md](api.md) | Which API endpoints does the phone app use? |

## What you can do

A sheet for the week, Monday to Sunday, with one box for every habit and day. Every week starts empty with the same habits. Everyone sees only their own habits.

| To | Do this |
|---|---|
| Answer today | click the box: empty → ✓ → ✗ → empty |
| Correct yesterday | click the box: ✓ ↔ ✗ |
| See an old week | the arrows above the sheet |
| Add, edit, delete or move a habit | **Manage habits** |
| Answer today without the sheet | click the habit on the [dashboard](../dashboard/README.md) |

![Habits sheet for this week](images/page.png)

**Words used in these docs**

| Word | Meaning |
|---|---|
| planned day | a weekday you chose for the habit, like Monday for Gym |
| tick | one saved answer, ✓ or ✗: one row in `habit_ticks` |
| sheet | all boxes of one week. It is calculated, never saved |
| active habit | not deleted, and not replaced by an edit: `ends_on` is empty |
| locked day | a day you can no longer change |

## Files

**The logic**

| File | Job |
|---|---|
| [`Habit.php`](../../../app/Models/Habit.php) | the habit: edit (`change()`), delete (`stop()`), is it planned on this day (`isPlannedOn()`) |
| [`HabitTick.php`](../../../app/Models/HabitTick.php) | the answer for one day |
| [`User.php`](../../../app/Models/User.php) | `habits()`: my habits. `orderHabits()`: save a new order |
| [`Week.php`](../../../app/Support/Week.php) | one week, what "today" is, and which days can be changed |
| [`HabitSheet.php`](../../../app/Support/HabitSheet.php) | the sheet: every box and the counts |

**Requests from the browser and the app**

| File | Job |
|---|---|
| [`web.php`](../../../routes/web.php), [`api.php`](../../../routes/api.php) | the routes |
| [`HabitController.php`](../../../app/Http/Controllers/HabitController.php) | the website: sheet, list, add, edit, delete, order |
| [`HabitTickController.php`](../../../app/Http/Controllers/HabitTickController.php) | the website: a click on a box |
| [`Api/HabitController.php`](../../../app/Http/Controllers/Api/HabitController.php), [`Api/HabitTickController.php`](../../../app/Http/Controllers/Api/HabitTickController.php) | the same for the app, with JSON answers |
| [`HabitRequest.php`](../../../app/Http/Requests/HabitRequest.php) | checks name and days, for add and edit |
| [`HabitOrderRequest.php`](../../../app/Http/Requests/HabitOrderRequest.php) | checks the ids of a new order |
| [`HabitTickRequest.php`](../../../app/Http/Requests/HabitTickRequest.php) | checks the day of a click |
| [`HabitPolicy.php`](../../../app/Policies/HabitPolicy.php) | only the owner, and only an active habit |
| [`HabitResource.php`](../../../app/Http/Resources/HabitResource.php), [`HabitSheetResource.php`](../../../app/Http/Resources/HabitSheetResource.php) | the JSON of a habit and of the sheet |

**The pages**

| File | Job |
|---|---|
| [`habits/index.blade.php`](../../../resources/views/habits/index.blade.php) | the sheet |
| [`habits/box.blade.php`](../../../resources/views/habits/box.blade.php) | one box of the sheet |
| [`habits/manage.blade.php`](../../../resources/views/habits/manage.blade.php) | the list of habits |
| [`habits/form.blade.php`](../../../resources/views/habits/form.blade.php) | the add and edit window |
| [`components/habit-click.blade.php`](../../../resources/views/components/habit-click.blade.php) | the small form behind a box, also used by the dashboard |
| [`dashboard/habits.blade.php`](../../../resources/views/dashboard/habits.blade.php) | the card "Today's habits" |

**Database**

| File | Job |
|---|---|
| [`database/migrations/`](../../../database/migrations) | the tables, listed in [database.md](database.md) |
| [`HabitFactory.php`](../../../database/factories/HabitFactory.php) | a habit for tests: every day, since 2026-12-01 |
| [`HabitTickFactory.php`](../../../database/factories/HabitTickFactory.php) | a tick for tests: ✓ on 2026-12-28 |

## Connected to

| Feature | How |
|---|---|
| [Dashboard](../dashboard/README.md) | [`DashboardController`](../../../app/Http/Controllers/DashboardController.php) makes `new HabitSheet($user, new Week)` and gives it to the view as `habitSheet`. The card uses `todayRows()`, `doneTodayCount()` and `allDoneToday()`, see [logic.md](logic.md#the-dashboard-card) |
| [Authentication](../authentication/README.md) | every habits page needs a login, every endpoint needs a token |
| Phone app | uses the endpoints in [api.md](api.md) |

## Tests

```bash
./vendor/bin/sail artisan test tests/Feature/Habits
```

| Test | Checks |
|---|---|
| [`HabitTablesTest.php`](../../../tests/Feature/Habits/HabitTablesTest.php) | the rules in the database |
| [`HabitSheetTest.php`](../../../tests/Feature/Habits/HabitSheetTest.php) | every kind of box, the counts, a new week, midnight in India, "All done today" |
| [`HabitHistoryTest.php`](../../../tests/Feature/Habits/HabitHistoryTest.php) | old weeks stay the same after an edit or delete |
| [`HabitOrderTest.php`](../../../tests/Feature/Habits/HabitOrderTest.php) | the order, on every page and in the API |
| [`HabitTickTest.php`](../../../tests/Feature/Habits/HabitTickTest.php) | ✓, ✗, empty, and locked days |
| [`HabitPageTest.php`](../../../tests/Feature/Habits/HabitPageTest.php) | pages, add, edit, delete, errors, other users, login |
| [`HabitApiTest.php`](../../../tests/Feature/Habits/HabitApiTest.php) | the endpoints, errors, other users, token |
| [`DashboardTest.php`](../../../tests/Feature/Dashboard/DashboardTest.php) | the card: only habits of today, a click, a ✗, no habit planned |

## Known limitations

- When a habit is edited or deleted on a Monday, its Sunday is locked at once. [Why](logic.md#special-cases)
- A deleted habit cannot be brought back. Its answers of this week are no longer on any sheet.
- App v0.2.0 cannot set a ✗ or change the order, and hides a habit with a ✗ on its Today card. Update the app to v0.3.0.
