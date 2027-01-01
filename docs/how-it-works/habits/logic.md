# Habits: logic

All examples use the same week: **Monday 2026-12-28 to Sunday 2027-01-03, and today is Thursday 2026-12-31**, unless another day is named.

## Rules

| Rule | Where in the code |
|---|---|
| "Today" is the date in India, not UTC. The setting is `display_timezone` in [`config/app.php`](../../../config/app.php) | `Week::__construct()` |
| A week is Monday to Sunday | `Week::__construct()` |
| Only today and yesterday can be changed | `Week::isOpen()`, `HabitTickRequest::rules()` |
| No answer becomes ✗ when the day is over | `HabitSheet::box()` |
| Old weeks never change after an edit or a delete | `Habit::change()`, `Habit::stop()` |
| New days count from the day of the edit | `Habit::change()`, `Habit::isPlannedOn()` |
| A habit has a name and at least one day | `HabitRequest::rules()` |
| Two active habits of one user cannot have the same name. "gym" and "Gym" are the same. The name of a deleted habit is free again | `HabitRequest::newName()` |
| A new habit starts today and goes to the bottom | `HabitController::store()`, `Habit::booted()` |
| The sheet, Manage habits, the dashboard and the app use the same order | `Habit::scopeInOrder()` |
| Only the owner can change a habit, and only while it is active | `HabitPolicy` |

## Which days are locked

[`Week`](../../../app/Support/Week.php) is one week. `new Week` is this week, `new Week('2026-12-23')` the week of that date. A wrong date or a future week gives this week.

`isOpen($day)` is true for today and yesterday only:

| Today | Can be changed | Locked |
|---|---|---|
| Thursday 31 Dec | Wed 30, Thu 31 | Mon 28, Tue 29, and all older weeks |
| Monday 4 Jan | Sun 3 Jan (on the sheet of the week before), Mon 4 | Sat 2 Jan and older |

**Midnight:** 2027-01-03 at 19:00 UTC is already Monday 4 January, 00:30, in India. So the new week has started.

`HabitSheet::canChange()` decides if a box can be clicked. All three must be true:

1. the habit is active (`ends_on` is empty)
2. the day is open (`Week::isOpen()`)
3. the state is `done`, `open` or `missed`

This only decides what the page shows. The server checks again in [`HabitTickRequest`](../../../app/Http/Requests/HabitTickRequest.php).

## How a box gets its state

[`HabitSheet`](../../../app/Support/HabitSheet.php) loads the habits of the week (`Habit::scopeActiveIn()`) with their ticks of that week. Then `box()` asks these questions for each day. **The first "yes" wins:**

| | Question | State |
|---|---|---|
| 1 | Is there a ✓ for this day? | `done` |
| 2 | Is the day **not** planned? | `off` |
| 3 | Is there a ✗ set by the user? | `missed` |
| 4 | Is the day after today? | `future` |
| 5 | Is the day today? | `open` |
| 6 | Else: a planned day is over, without an answer | `missed` |

**Example:** habit with Monday, Tuesday, Thursday and Friday. It has one tick: ✓ on Monday 28.

| Day | Mon 28 | Tue 29 | Wed 30 | Thu 31 (today) | Fri 1 | Sat 2 | Sun 3 |
|---|---|---|---|---|---|---|---|
| Planned | yes | yes | no | yes | yes | no | no |
| Tick | ✓ | | | | | | |
| State | `done` | `missed` | `off` | `open` | `future` | `off` | `off` |
| Question | 1 | 6 | 2 | 5 | 4 | 2 | 2 |

**The counts:** done = the `done` boxes. Planned = `done` + `open` + `missed`, so never the future. Here: 1/3.

"Planned" comes from `Habit::isPlannedOn($day)`:

1. Is the day before `starts_on`? Then no. So a habit added on Thursday has no ✗ for Monday to Wednesday.
2. Is `days_from` filled in, and is the day before it? Then look in `days_before`.
3. Else look in `days`.

## What happens when you click a box

Example: Gym has id 2. Today, 2026-12-31, is empty.

1. The box is a small form, [`habit-click.blade.php`](../../../resources/views/components/habit-click.blade.php). It knows the next step:

   | Box now | Sends | After that |
   |---|---|---|
   | empty (today) | `PUT /habits/2/ticks/2026-12-31`, `is_done=1` | ✓ |
   | ✓ | `PUT`, `is_done=0` | ✗ |
   | ✗ today | `DELETE` | empty |
   | ✗ yesterday | `PUT`, `is_done=1` | ✓ |
   | ✓ on a day that is not planned any more | `DELETE` | – |

2. `HabitTickRequest::authorize()` asks [`HabitPolicy`](../../../app/Policies/HabitPolicy.php): is the habit mine and active? Another user's habit gives 403, an ended habit 404.
3. `HabitTickRequest::rules()` checks the day: a real date, today or yesterday, and for `PUT` also planned.
4. [`HabitTickController`](../../../app/Http/Controllers/HabitTickController.php): `store()` adds or updates the one row of this day (`updateOrCreate`). `destroy()` deletes the row.
5. `back()` sends the browser to the page of the click: the sheet, an old week or the dashboard.
6. That page makes a new `HabitSheet` from the habits and ticks.

## What happens when you add a habit

1. **Save** sends `POST /habits` with `name` and `days[]`.
2. [`HabitRequest`](../../../app/Http/Requests/HabitRequest.php) changes `"3"`, `"1"` to `[1, 3]`, then checks the name and the days.
3. `HabitController::store()` makes the row with `starts_on` = today. `Habit::booted()` sets `position` to the highest one + 1.
4. The browser goes to Manage habits with "Habit added."

## What happens when you edit a habit

The problem: every sheet is made from the `habits` rows. If an edit changed the row, all old weeks would change too. So the old row ends, and a new row starts.

**Example:** Gym is Monday and Wednesday since 1 December. It has a ✓ on Wed 23 Dec and on Mon 28 Dec. On Thursday 31 Dec you change the days to Monday, Tuesday and Friday.

`PATCH /habits/2` goes through `HabitRequest` (policy, name, days) to `HabitController::update()`, which calls [`Habit::change()`](../../../app/Models/Habit.php):

1. **Remember the old plan of this week.** Which days before today were planned? Monday and Wednesday: `days_before = [1, 3]`.
2. **Nothing changed?** Stop here, save nothing.
3. **Set `days_from`** = today, 2026-12-31.
4. **Did this row start this week?** Then no old week uses it: save the same row, and stop here. In the example it started on 1 December, so go on.
5. **In one transaction** (all steps or none):
   - the old row ends last Sunday (`stop()`)
   - a new row starts this Monday, as a copy with the same `position`
   - the ticks since Monday move to the new row

| Row | Days | `starts_on` | `ends_on` | `days_from` | `days_before` | Ticks |
|---|---|---|---|---|---|---|
| old, id 2 | `[1,3]` | 2026-12-01 | **2026-12-27** | | | Wed 23 |
| new, id 4 | `[1,2,5]` | **2026-12-28** | | **2026-12-31** | **`[1,3]`** | Mon 28 |

The sheets after the edit:

| Week | Row | Mon | Tue | Wed | Thu | Fri | Sat | Sun |
|---|---|---|---|---|---|---|---|---|
| 21 – 27 Dec | old | ✗ | – | ✓ | – | – | – | – |
| 28 Dec – 3 Jan | new | ✓ | – | ✗ | – | to come | – | – |

- **The old week** is the same as before the edit.
- **Tuesday 29** is a new day, but it was over at the edit. It is before `days_from`, so `days_before` counts: not planned, no ✗.
- **Wednesday 30** is not in the new days, but it was missed before the edit. Its ✗ stays.
- **From next week** only `[1,2,5]` counts.

**A second edit in the same week** changes row 4 directly (step 4). `days_before` is calculated again with `isPlannedOn()`, so each day keeps the plan it had when it ended. Example, for a Gym that was `[1,3,5]`: on Tuesday 29 change it to `[2]`, on Thursday 31 to `[3,4,5]`. Then Monday follows the first plan, Tuesday and Wednesday the second, and from Thursday the third. `days_before` is now `[1,2]`.

**Only a new name** works the same way: old weeks keep the old name, this whole week shows the new one.

## What happens when you delete a habit

1. **Delete** in the popup sends `DELETE /habits/2`.
2. `HabitController::destroy()` asks `HabitPolicy`, then calls `Habit::stop()`.
3. `stop()` sets `ends_on` to last Sunday, and only when it is still empty. When it was not empty any more, for example after a double click, the answer is 404.
4. The browser goes to Manage habits with "Habit deleted."

The row and all ticks stay in the database.

| Deleted on Thu 31 Dec | `starts_on` | `ends_on` | On which sheets |
|---|---|---|---|
| an older habit | 2026-12-01 | 2026-12-27 | all weeks until 21 – 27 Dec, not this week |
| a habit added on Tue 29 Dec | 2026-12-29 | 2026-12-27 | none: it ended before it started |

## What happens when you move a habit

1. Each ↑ and ↓ already holds all ids in the new order, like `3,1,2`. It sends `PUT /habits/order` with `ids`.
2. [`HabitOrderRequest`](../../../app/Http/Requests/HabitOrderRequest.php) checks that these are exactly my active habits, each once.
3. `User::orderHabits()` gives them position 1, 2, 3 in one transaction.

Ended rows keep their old position. So an old week uses the new positions for habits that are still the same row, and the old positions for habits that were deleted or replaced. Its order can differ from this week.

## The dashboard card

1. [`DashboardController`](../../../app/Http/Controllers/DashboardController.php) makes the sheet of this week: `new HabitSheet($user, new Week)`.
2. [`dashboard/habits.blade.php`](../../../resources/views/dashboard/habits.blade.php) uses:

| Method | Gives |
|---|---|
| `todayRows()` | the habits whose box of today is `done`, `open` or `missed` |
| `doneTodayCount()` | how many of them are ✓ |
| `allDoneToday()` | true when there is at least one and all are ✓. A ✗ makes it false |

"Left" is the number of `open` boxes. A `missed` box of today is always a ✗ set by the user, because a day without an answer is `open` until midnight. A click works as on the sheet, and goes back to the dashboard.

## Website routes

All need a login, else the browser goes to `/login`. The API routes are in [api.md](api.md).

| Route | Goes to |
|---|---|
| `GET /habits`, optional `?week=` | `HabitController@index` |
| `GET /habits/manage`, optional `?add=1` or `?edit={id}` | `HabitController@manage` |
| `POST /habits` | `HabitController@store` |
| `PATCH /habits/{id}` | `HabitController@update` |
| `DELETE /habits/{id}` | `HabitController@destroy` |
| `PUT /habits/order` | `HabitController@order` |
| `PUT /habits/{id}/ticks/{date}` | `HabitTickController@store` |
| `DELETE /habits/{id}/ticks/{date}` | `HabitTickController@destroy` |

## Special cases

| Case | What happens |
|---|---|
| The site was not opened for a week | all planned boxes of that week are ✗. Nothing had to run for that |
| Edit or delete on a Monday | the old row ends on Sunday, so yesterday is locked at once: `canChange()` and the policy refuse an ended row. The sheet still says "Only Sunday can still be changed" |
| Today is ✓, then an edit removes this weekday | the ✓ stays and can be clicked away. After that the box is – and cannot be clicked |
| Today is ✗, then an edit removes this weekday | the box shows –. The row stays in the table |
| The same click twice | `PUT` and `DELETE` of a tick give the same result again |
| Page open since yesterday, then a click | the form has yesterday's date, so it changes yesterday. Two days later: "This day is over." |
| Edit in one tab, old list in another tab | the old id gives 404. ↑ and ↓ give "Your habits have changed. Please try again." |
| `?edit=` with a wrong, old or another user's id | the list opens without a window |
| Another user's habit | 403 for edit, delete and tick |

## Why it works this way

- **The sheet is not saved,** so no job has to run on Monday to start a week, and no sheet can be out of date.
- **A new row for an edit,** not a copy of every old week: one extra row keeps the whole history right.
- **The new row starts on Monday,** not on the day of the edit, so a habit has one line in each sheet. `days_from` and `days_before` keep the days that were over right.
- **A missed day is not saved.** Only what the user clicked is in `habit_ticks`. The ✗ of a missed day is calculated.
- **Yesterday is open** to correct a forgotten tick. Older days are locked, so the history stays honest.
- **Policy before rules:** an old or another user's habit gives 404 or 403, not a message about the name.

## Be careful

- **Never call `delete()` on a habit.** Its ticks go too, and old weeks lose it. Use `stop()`.
- **Never change `name` or `days` with `update()`.** Old weeks would change. Use `change()`, and use the habit it returns: it can have a new id.
- **Asking for "my habits"** needs `->active()`. Without it you also get deleted habits and old versions.
- **Compare dates with `whereDate()`.** The tests use SQLite, which saves a date with `00:00:00` behind it, so a plain `<=` can give another answer than MySQL.
- **Use `(new Week)->today`,** not `today()` or `now()`: those are UTC, and wrong in India between 00:00 and 05:30.
- **The open days are in two places:** `Week::isOpen()` and `HabitTickRequest::rules()`. Change both.
- **The order of the questions in `box()` matters.** ✓ comes before "not planned", so a ✓ never disappears after an edit.
- **A new column on `habits`** is copied to the new row by `change()` (`replicate()`). Changing it through `change()` also makes a new row and sets `days_from`.
- **`/habits/order` must stay above the resource route** in both route files, or "order" is read as an id.
