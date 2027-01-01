# Habits v1: website design

| | |
|---|---|
| Status | In progress: on the website since v0.4.0, improvements left. How it works now: [features/habits.md](../../../features/habits.md). What is done and what is next: [TODO.md](../TODO.md) |
| What and why | [PRD in the BrainHub hub](https://github.com/basingh47/brainhub/blob/main/docs/planning/habits/v1/prd.md) |
| How it is built | [Technical plan in the hub](https://github.com/basingh47/brainhub/blob/main/docs/planning/habits/v1/plan.md): tables, logic, routes, API, tests |
| Last updated | 2026-12-31 |

What to build in **this repo**. The rules live in the hub; the app has its own design in `brainhub-app/docs/planning/habits/`. Sample data, for Thursday 31 December 2026.

## 1. Sheet: `/habits`

Only for ticking and looking.

![Sheet for this week](ui-images/sheet.png)

| Section | What it shows |
|---|---|
| **Header** | today's date, title, "Manage habits" |
| **Week bar** | `‹ ›`, "7 of 10 done", progress bar. `›` is off in the current week |
| **Day row** | Mon to Sun with the date, today is green |
| **Habit rows** | one row for each habit, sorted by name. At the end its result: "3/4" is done / planned until today |
| **Legend** | what the signs mean |

| Box | Meaning | Click |
|---|---|---|
| ✓ green | done | removes the tick |
| green border | today, not done yet | ticks it |
| ✗ red | planned, but missed | ticks it |
| dashed border | future day | nothing |
| – | not planned | nothing |

**All done today:** shows when all of today's habits are ticked.

![Sheet with everything done today](ui-images/all-done.png)

**Old week** (`/habits?week=2026-12-21`): only to look, nothing can be clicked.

![Sheet for an old week](ui-images/old-week.png)

**No habits yet:**

![Sheet without habits](ui-images/empty.png)

**Dark:**

![Sheet in dark mode](ui-images/dark.png)

## 2. Manage habits: `/habits/manage`

New, edit and delete.

![Manage habits page](ui-images/manage.png)

**New habit:** all days are on at the start.

![New habit window](ui-images/new.png)

**Edit habit:**

![Edit habit window](ui-images/edit.png)

**Errors:** the window stays open, each error is below its field.

![New habit window with errors](ui-images/error.png)

**Same name:** two active habits cannot have the same name.

![New habit window with a name that is already used](ui-images/same-name.png)

**Delete:** asks first.

![Delete window](ui-images/delete.png)

## 3. Dashboard card

Today's habits, only to read. Everything ticked: "All done 🎉". The three cards get the same width.

![Dashboard with the habits card](ui-images/dashboard.png)

## 4. On a phone

| Sheet | Manage habits | Edit habit |
|---|---|---|
| ![Sheet on a phone](ui-images/sheet-phone.png) | ![Manage habits on a phone](ui-images/manage-phone.png) | ![Edit habit on a phone](ui-images/edit-phone.png) |
