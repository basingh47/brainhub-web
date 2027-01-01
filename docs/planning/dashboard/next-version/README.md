# Dashboard, next version: the plan

| | |
|---|---|
| Status | Draft |
| Created | 2027-01-01 |
| Platform | Website |
| Needs first | [Daily tasks, next version](../../daily-tasks/next-version/README.md): own order, earlier days and reminder time |
| What to do | [TODO.md](TODO.md) |
| How it works now | [how-it-works/dashboard/](../../../how-it-works/dashboard/README.md) |

## Goal

Tick a task on the dashboard, without opening the Tasks page. Habits can do this already; a task is only a link now.

## Design

![Dashboard with tasks that can be ticked](new-ui/dashboard.png)

| | Now | Next version |
|---|---|---|
| Click on a task | opens the Tasks page | ticks it; click again to untick |
| Completed task | not shown | stays, ~~crossed out~~, when there is space |
| Order | newest first | my own order, today's tasks before earlier days |
| Extra | nothing | 🔔 the reminder time, or "From 30 Dec" for an earlier day |
| How many | 3 open tasks | 4 tasks |

**Which 4 tasks?** Open tasks come first, so a completed task never hides an open one. Completed tasks fill the free places. The 4 are then shown in my order.

Habits and "Coming up" stay the same. The colours for "Coming up" come with [day count](../../day-count/next-version/README.md).

## How

- **Back to the same page:** `TaskController@update` always goes to `/tasks` now. After a tick on the dashboard it must go back to the dashboard, like `HabitTickController` does.
- **No JavaScript:** every box is a small form, like the habits card.
- **Database and API:** no change.

## Done when

- I tick a task on the dashboard and stay on the dashboard
- The task is crossed out, and "left" and "done" change
- Ticking on the Tasks page still goes back to the Tasks page
