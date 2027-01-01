# Daily tasks, next version: the plan

| | |
|---|---|
| Status | Draft |
| Created | 2027-01-01 |
| Platform | Website and API first, then the phone app. The phone sends the reminders |
| What to do | [TODO.md](TODO.md) |
| How it works now | [how-it-works/daily-tasks/](../../../how-it-works/daily-tasks/README.md) |

## Goal

Open the page and see what to do **today**, in my own order, with a reminder for what I must not forget. What I did not finish stays visible.

## What changes

| | Now | Next version |
|---|---|---|
| Open tasks | one list, all days mixed | **Today**, and below it **From earlier days** |
| A completed task | moves down to "Completed today" | stays in its place, ~~crossed out~~. Tomorrow it is gone |
| Order | newest first | my own order with ↑ and ↓ |
| Reminder | none | an optional time for each task |

**Not now:** tasks for a later day, repeating tasks (that is what habits are for), a list of old completed tasks.

## Design

Sample data for Friday 1 January 2027.

![Tasks page with the sections Today and From earlier days](new-ui/page.png)

| Edit | Phone app |
|---|---|
| ![Edit window with title and reminder](new-ui/edit.png) | <img src="new-ui/app.png" alt="Tasks in the phone app" width="300"> |

## 1. Today and earlier days

| Task | Shows |
|---|---|
| Created today | in **Today** |
| Created before today, still open | in **From earlier days**, with its day: "From Wed, 30 Dec" |
| Completed today | crossed out, in the same section and place |
| Completed before today | not any more |

- **Nothing has to move at midnight.** The day comes from `created_at`, which every task has already. So no new column, no job at night, and it also works for the tasks that exist now.
- **"Today"** is the date in `config('app.display_timezone')` (India), not UTC, as everywhere.
- **No open or completed tasks from earlier days:** the section is not shown.
- **"4 left · 2 done"** and the bar count both sections.

**Other way:** a `date` column that is changed every night. Needed only when I want to plan a task for a later day.

## 2. Own order

- New column `position`, like habits have. ↑ and ↓ move a task inside its section.
- A new task goes to the **bottom** of Today.
- The migration gives existing tasks a position that keeps the order of now, newest first.
- The order is saved with all visible tasks at once, so sending it twice is safe.

## 3. Reminder

- New column `reminder_time`: text like `18:00`, empty = no reminder. Set it when adding or editing, on the website or in the app.
- **The phone reminds me every day at that time until the task is done.** So a task from yesterday reminds me again today.
- **The website cannot remind:** it only saves the time. The server has no scheduler.
- **In the app:** the same local notifications as in [day count v2](https://github.com/basingh47/brainhub/blob/main/docs/planning/day-count/v2/plan.md). Build that part once, for both. Ticking, deleting or logging out cancels the reminder.

> **Good to know:** when I tick a task on the website, the phone hears it only when the app loads the list again. Until then it can still remind me once more.

## Database and API

One migration on `tasks`:

| Column | Type | Default |
|---|---|---|
| `position` | `unsignedInteger` | the order of now |
| `reminder_time` | `string` (5), nullable | empty |

| Endpoint | Change |
|---|---|
| `GET /api/tasks` | sorted by my order; each task also has `reminder_time` and `is_from_earlier` |
| `POST /api/tasks` | optional `reminder_time` |
| `PATCH /api/tasks/{id}` | optional `reminder_time`; `null` removes it. A missing field is not changed. The rule for `is_done` in `TaskRequest` must change too, or a request with only `reminder_time` gives `422` |
| `PUT /api/tasks/order` | new: `ids`, all visible tasks in the new order → `204` |

**App v0.3.0 keeps working:** it ignores the new fields, and still shows its "Completed today" list.

**Dashboard:** "Today's tasks" shows the first 3 open tasks in my order, today's first. Ticking them there is the [next version of the dashboard](../../dashboard/next-version/README.md).

## Risks

- **The reminder needs an app release.** Until then the website saves a time, but nothing reminds me. Show the reminder on the website only when the app can send it, or say so next to the field.
- **The notification part is used again** by [habits](../../habits/next-version/README.md) and [day count](../../day-count/next-version/README.md). Build it so that they can share it.

## Done when

- I open the page and see today's tasks first, and unfinished ones from earlier days below
- A ticked task stays in its place, crossed out, and is gone the next day
- My order is the same on the website and in the app
- My phone reminds me of an open task, and not of a completed one
