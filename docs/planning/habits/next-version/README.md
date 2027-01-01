# Habits, next version: the plan

| | |
|---|---|
| Status | Draft |
| Created | 2027-01-01 |
| Platform | Website and API first, then the phone app. The phone sends the reminders |
| What to do | [TODO.md](TODO.md) |
| How it works now | [how-it-works/habits/](../../../how-it-works/habits/README.md) |

## Goal

Give a habit a time, and let my phone remind me: Gym at 18:00 on Monday, Wednesday and Friday.

**Not now:** more than one reminder for a habit, subtasks, "3 times a week" without fixed days.

## Design

![Manage habits with the reminder times](new-ui/manage.png)

| Edit | Phone app, with the notification |
|---|---|
| ![Edit window with a reminder](new-ui/edit.png) | <img src="new-ui/app.png" alt="Edit a habit in the app, and a notification for Gym" width="300"> |

## How it works

- **The time is optional**, in the add and edit window. 🔔 shows it on the Manage page, not on the sheet, which stays small.
- **The phone reminds me once**, at that time, only on the planned days, and not when today is already ticked ✓ or ✗.
- **The website cannot remind:** it only saves the time. The server has no scheduler.
- **Same code as the reminder for [daily tasks](../../daily-tasks/next-version/README.md).** That part is built first, with daily tasks.

### In the app

A repeating notification cannot skip one day, so it would also remind me of a habit that is already ticked. Instead, the app plans single notifications for the **next 14 days**, each time it loads the habits, and after a tick or an edit.

- **If I do not open the app for 14 days**, the reminders stop until I open it again.
- **When I tick on the website**, the phone hears it only when the app loads again. Until then it can still remind me.
- **Logging out** cancels all reminders.

## Database and API

One new column on `habits`: `reminder_time`, `string` (5), nullable, like `18:00`. Empty = no reminder.

| Endpoint | Change |
|---|---|
| `GET /api/habits` | each habit also has `reminder_time` |
| `POST`, `PATCH /api/habits` | optional `reminder_time`; `null` removes it. A missing field is not changed, so app v0.3.0 keeps working |

> **Be careful with editing:** `Habit::change()` starts a new row, so that old weeks never change. A reminder has nothing to do with old weeks, so changing **only** the reminder must update the row directly: same `id`, same `days_from`. When the name or days change too, the new row keeps the reminder.

## Risks

- **The reminder needs an app release.** Until then, say next to the field that the phone app sends it.
- **Scheduled notifications** are not tested yet with the app closed and after a restart. Daily tasks tries this first.

## Done when

- My phone reminds me of Gym at 18:00 on Friday, and not on Saturday
- No reminder when Gym is already ticked in the app
- Old weeks look the same after changing a reminder
