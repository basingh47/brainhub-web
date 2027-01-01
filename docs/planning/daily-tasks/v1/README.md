# Daily tasks v1: design

| | |
|---|---|
| Status | Done, on the website since v0.2.0. What is done and what is next: [TODO.md](../TODO.md) |
| Full plan | [BrainHub hub: daily-tasks v1 plan](https://github.com/basingh47/brainhub/blob/main/docs/planning/daily-tasks/v1/plan.md) (goal, scope, data, steps) |

This folder holds the **design** for this repo. The plan and the decisions live in the hub; this copy shows what to build here.

## Website design

![Website design](ui-images/design-web.png)

- **`/tasks` page:** add box at the top (Enter adds), Delete button on mouse-over, ticked tasks in "Completed (n)", long titles wrap.
- **Dashboard card:** "Today's tasks" with the top 3 open tasks, tick them there, "See all →" opens `/tasks`; an "All done" state.
- Light and dark theme, like the login page.

**Built differently:** the page is as wide as the other pages, not narrow and centred; the dashboard card is only to read, tasks are ticked on `/tasks`; the website asks "Delete this task?" instead of showing Undo after a delete (decision 5). What works today: [features/daily-tasks.md](../../../features/daily-tasks.md).

## The other platform

For reference, so web and app stay alike:

![Other design](ui-images/design-app.png)

## Design decisions

| # | Question | Decision |
|---|---|---|
| 1 | Where tasks live | Web: own page `/tasks` + a "Today's tasks" card on the dashboard (top 3, "See all"). App: a **Tasks** tab |
| 2 | Add box | Web: at the **top**. App: at the **bottom**, near the thumb |
| 3 | How to add | Enter on web, the keyboard "Done" key in the app, or the Add / + button |
| 4 | Ticking a task | It moves to a collapsible **"Completed (n)"** section, crossed out |
| 5 | Deleting | Web: Delete button on mouse-over. App: **swipe left**. No "Are you sure?": a **"Task deleted · UNDO"** message for 5 seconds |
| 6 | Empty list | Friendly message: "Nothing to do yet. Add your first task below." |
| 7 | Order | Newest first |
| 8 | Long titles | Wrap onto more lines, never cut |

Look: brand colours (tasks = indigo `#4F46E5`), Space Grotesk for headings, light and dark theme. A progress bar shows "3 left · 2 done".

States to build: empty, normal, many tasks (scrolling), loading (app), error (empty title, save failed), light and dark.
