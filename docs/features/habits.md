# Feature: habits

| | |
|---|---|
| Status | In progress: website pages, API, [dashboard card](dashboard.md) and phone app work; [improvements](../planning/habits/TODO.md) left |
| Plan | [design](../planning/habits/v1/README.md); PRD and full plan in `docs/planning/habits/v1/` in the BrainHub hub repo |
| Last updated | 2027-01-01 |

## What it does

A sheet for the week, Monday to Sunday, with a box for every habit and day. Click today for ✓, ✗ or empty. A planned day without a tick becomes a cross by itself. Yesterday can still be corrected, older days are locked. Every week starts empty with the same habits. **Old weeks never change**, also after a habit is edited or deleted. Each user only sees their own habits.

## Screenshots

Sample data, taken on 2026-12-31 and 2027-01-01.

### The sheet

![Habits sheet for this week](images/habits/page.png)

| Box | Meaning | Click |
|---|---|---|
| ✓ green | done | makes it ✗ |
| green border | today, no answer yet | makes it ✓ |
| ✗ red | not done | today: empty again. Yesterday: makes it ✓ |
| paler ✓ or ✗ | older than yesterday, locked | nothing |
| dashed border | still to come | nothing |
| – | not planned | nothing |

"7 of 10" and the result of each habit ("3/4") are done / planned until today.

### Everything done today

![Sheet with the message All done today](images/habits/all-done.png)

### An old week

Only to look at. On Monday, Sunday can still be changed here, because it is yesterday.

![Sheet of an old week](images/habits/old-week.png)

### No habits yet

![Empty page with a button to add a habit](images/habits/empty.png)

### Manage habits

↑ and ↓ move a habit one place. The sheet, the dashboard and the app use the same order.

![List of habits with the buttons up, down, Edit and Delete](images/habits/manage.png)

### Add and edit

![New habit window](images/habits/new.png)

![Edit habit window](images/habits/edit.png)

### Error messages

![New habit window with two errors](images/habits/error.png)

### Delete

![Popup asking to confirm the delete](images/habits/delete.png)

### Dark theme

![Sheet in the dark theme](images/habits/dark.png)

### On a phone

<img src="images/habits/phone.png" alt="Sheet on a phone" width="300"> <img src="images/habits/manage-phone.png" alt="Manage habits on a phone" width="300">

## How it works

### Tables

| Table | One row is | Columns |
|---|---|---|
| `habits` | a habit, or an older version of it | `user_id`, `name`, `days` (JSON, 1 = Monday to 7 = Sunday), `position` (1 = first), `days_from` and `days_before` (after an edit, see below), `starts_on`, `ends_on` (empty = active) |
| `habit_ticks` | the answer for one day | `habit_id`, `date` (unique together), `is_done` (true = ✓, false = a ✗ set by the user). No row = no answer |

The sheet is not saved. `App\Support\HabitSheet` makes it from these two tables each time, so nothing has to run on Monday.

### Why old weeks never change

| Action | What happens |
|---|---|
| **Edit** (`Habit::change()`) | the old row ends last Sunday, a new row starts this Monday, and the ticks of this week move to it. A habit that started this week is changed directly. New days count from today (`days_from`): the days of this week that are over keep their old plan (`days_before`), so a new day never gets a cross for the past |
| **Delete** (`Habit::stop()`) | the row ends last Sunday. It and its ticks stay in the database |

Never call `delete()` on a habit: its ticks go too, and old weeks lose it.

### Website (login needed)

| Route | Goes to |
|---|---|
| `GET /habits` | `HabitController@index`: this week |
| `GET /habits?week=2026-12-21` | the week of that date. A wrong or future date shows this week |
| `GET /habits/manage` | `HabitController@manage`: the list; `?add=1` and `?edit={id}` open the window |
| `POST /habits`, `PATCH /habits/{id}`, `DELETE /habits/{id}` | add, edit, delete |
| `PUT /habits/order` | the ↑ and ↓ buttons: `ids`, all active habits in the new order, like `3,1,2` |
| `PUT /habits/{id}/ticks/{date}`, `DELETE` the same | `HabitTickController`: ✓, or ✗ with `is_done=0`; `DELETE` makes it empty. Goes back to the page of the click |

### API (token needed)

Get a token first: see [authentication.md](authentication.md#api-login).

| Route | Body | Answer |
|---|---|---|
| `GET /api/habits` | | `200`, active habits in `data` |
| `GET /api/habits/sheet` | optional `?week=2026-12-21` | `200`, the sheet |
| `POST /api/habits` | `name`, `days` | `201`, the habit |
| `PATCH /api/habits/{id}` | `name` and `days`, both | `200`, the habit. **It can have a new `id`**: use that one from now on |
| `DELETE /api/habits/{id}` | | `204`, empty |
| `PUT /api/habits/order` | `ids`: all active habits in the new order, `[3, 1, 2]` | `204`. Safe to send twice. `422` when an id is missing or too much |
| `PUT /api/habits/{id}/ticks/{date}` | optional `is_done`: `false` sets a ✗ | `204`, ✓ or ✗ saved. Safe to send twice |
| `DELETE /api/habits/{id}/ticks/{date}` | | `204`, empty again. Safe to send twice |

A habit is `{ "id": 2, "name": "Gym", "days": [1, 3, 5] }`. The sheet, with only the first box:

```json
{
  "starts_on": "2026-12-28",
  "ends_on": "2027-01-03",
  "today": "2026-12-31",
  "is_current": true,
  "has_older_week": true,
  "done": 7,
  "planned": 10,
  "all_done_today": false,
  "habits": [
    {
      "id": 2,
      "name": "Gym",
      "done": 2,
      "planned": 2,
      "boxes": [{ "date": "2026-12-28", "state": "done", "can_change": false }]
    }
  ]
}
```

`state` is `done`, `open` (today, no answer), `missed` (also a ✗ set by the user), `future` or `off` (not planned). `can_change` is true for a box that can be clicked.

Errors: `401` without a token, `403` for another user's habit, `404` for a deleted habit or an old `id`, `422` when a field or the day is wrong.

### Rules

- **Changing a day:** only today and yesterday (`Week::isOpen()`), on a planned day (`HabitTickRequest`). Making it empty also works on a day that is not planned any more. On Monday, Sunday is locked when the habit was edited or deleted that Monday.
- **A ✗ today** counts as not done: no "All done today", and not "left" on the dashboard.
- **Name and days:** a name, and at least one day (`HabitRequest`). Two active habits cannot have the same name; "gym" and "Gym" are the same.
- **Week:** `App\Support\Week`. "Today" is the date in `config('app.display_timezone')`, not UTC.
- **Order:** by `position`. A new habit goes to the bottom, an edit keeps its place (`Habit::booted()`, `User::orderHabits()`). Old weeks use the new order too; their boxes do not change.
- **No JavaScript:** every box that can be clicked is a small form (`components/habit-click.blade.php`, also used by the dashboard).
- **Views:** `resources/views/habits/`: `index` (sheet), `box` (one box), `manage` (list), `form` (the window).

## Configuration

None.

## Permissions

Logged-in users only. `HabitPolicy` allows changing and ticking only by the owner, and only for an active habit.

## Tests

In `tests/Feature/Habits/`:

- `HabitTablesTest`: the rules in the database.
- `HabitSheetTest`: every kind of box, the counts, a new week, midnight in India, "All done today".
- `HabitHistoryTest`: old weeks stay the same after an edit and a delete, new days count from today.
- `HabitOrderTest`: the buttons, every page, new habit, edit, wrong lists, API.
- `HabitTickTest`: ✓, ✗, empty, the order of the clicks, and the days that are locked.
- `HabitPageTest` and `HabitApiTest`: pages, add, edit, delete, errors, other users, login.

Run them with `./vendor/bin/sail artisan test tests/Feature/Habits`.

## Known limitations

- The phone app (v0.2.0) cannot set a ✗ or change the order yet. Its Today card hides a habit that has a ✗ today.
