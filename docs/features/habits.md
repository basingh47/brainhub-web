# Feature: habits

| | |
|---|---|
| Status | In progress: website pages, API, [dashboard card](dashboard.md) and phone app work; [improvements](../planning/habits/TODO.md) left |
| Plan | [design](../planning/habits/v1/README.md); PRD and full plan in `docs/planning/habits/v1/` in the BrainHub hub repo |
| Last updated | 2027-01-01 |

## What it does

A sheet for the week, Monday to Sunday, with a box for every habit and day. Tick what you did; a planned day without a tick becomes a cross by itself. Every week starts empty with the same habits. **Old weeks never change**, also after a habit is edited or deleted. Each user only sees their own habits.

## Screenshots

Sample data, taken on 2026-12-31.

### The sheet

![Habits sheet for this week](images/habits/page.png)

| Box | Meaning | Click |
|---|---|---|
| ✓ green | done | removes the tick |
| green border | today, not done yet | ticks it |
| ✗ red | planned, but missed | ticks it |
| dashed border | still to come | nothing |
| – | not planned | nothing |

"7 of 10" and the result of each habit ("3/4") are done / planned until today.

### Everything done today

![Sheet with the message All done today](images/habits/all-done.png)

### An old week

Only to look at.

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
| `habits` | a habit, or an older version of it | `user_id`, `name`, `days` (JSON, 1 = Monday to 7 = Sunday), `position` (1 = first), `starts_on`, `ends_on` (empty = active) |
| `habit_ticks` | one day on which it was done | `habit_id`, `date`, unique together |

The sheet is not saved. `App\Support\HabitSheet` makes it from these two tables each time, so nothing has to run on Monday.

### Why old weeks never change

| Action | What happens |
|---|---|
| **Edit** (`Habit::change()`) | the old row ends last Sunday, a new row starts this Monday, and the ticks of this week move to it. A habit that started this week is changed directly |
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
| `PUT /habits/{id}/ticks/{date}`, `DELETE` the same | `HabitTickController`: tick, untick |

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
| `PUT /api/habits/{id}/ticks/{date}` | | `204`, ticked. Safe to send twice |
| `DELETE /api/habits/{id}/ticks/{date}` | | `204`, unticked. Safe to send twice |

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
      "boxes": [{ "date": "2026-12-28", "state": "done" }]
    }
  ]
}
```

`state` is `done`, `open` (today), `missed`, `future` or `off` (not planned).

Errors: `401` without a token, `403` for another user's habit, `404` for a deleted habit or an old `id`, `422` when a field or the day is wrong.

### Rules

- **Ticking:** only this week, until today, on a planned day (`HabitTickRequest`). Unticking also works on a day that is not planned any more.
- **Name and days:** a name, and at least one day (`HabitRequest`). Two active habits cannot have the same name; "gym" and "Gym" are the same.
- **Week:** `App\Support\Week`. "Today" is the date in `config('app.display_timezone')`, not UTC.
- **Order:** by `position`. A new habit goes to the bottom, an edit keeps its place (`Habit::booted()`, `User::orderHabits()`). Old weeks use the new order too; their boxes do not change.
- **No JavaScript:** every box that can be clicked is a small form.
- **Views:** `resources/views/habits/`: `index` (sheet), `box` (one box), `manage` (list), `form` (the window).

## Configuration

None.

## Permissions

Logged-in users only. `HabitPolicy` allows changing and ticking only by the owner, and only for an active habit.

## Tests

In `tests/Feature/Habits/`:

- `HabitTablesTest`: the rules in the database.
- `HabitSheetTest`: every kind of box, the counts, a new week, midnight in India, "All done today".
- `HabitHistoryTest`: old weeks stay the same after an edit and a delete.
- `HabitOrderTest`: the buttons, every page, new habit, edit, wrong lists, API.
- `HabitTickTest`: tick, untick, and the days that are not allowed.
- `HabitPageTest` and `HabitApiTest`: pages, add, edit, delete, errors, other users, login.

Run them with `./vendor/bin/sail artisan test tests/Feature/Habits`.

## Known limitations

- After changing the days in the middle of a week, an earlier day of that week can show a cross. It can still be ticked.
