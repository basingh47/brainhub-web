# Planning

Plans for work that is not finished yet. Write one **before** starting any feature that takes more than a day or touches the database, auth, or deployment. Features for web **and** app are planned here too; the [BrainHub hub](https://github.com/basingh47/brainhub/tree/main/docs/planning) lists their versions. Only day count v2 still has its full plan there.

Start from [`_template.md`](_template.md).

Things to build or fix that belong to no feature: [must-do.md](must-do.md).

## Folders

Only the **future** is here. What works today is in [how-it-works/](../how-it-works/README.md), and what each release brought is in [CHANGELOG.md](../../CHANGELOG.md).

Every feature has a folder with two folders inside:

```
planning/daily-tasks/
├── next-version/     what we build next
│   ├── README.md     the plan and design
│   ├── TODO.md       the tasks
│   └── new-ui/       pictures of the screens we will build
└── later/
    └── README.md     ideas, not decided yet
```

- Pictures of the UI **now** are in `how-it-works/<feature-name>/images/`, never here.
- `later/` has only `.md` files with ideas: no pictures and no `TODO.md`. Those are made when the idea is chosen.
- An idea from `later/` moves to `next-version/` when it is chosen. A longer idea gets its own file there, like [Google login](authentication/later/google-login.md).
- Tick tasks in `TODO.md` in the same PR as the code.
- **No version number in the folder name.** The number is chosen at the release. The table below has the order, one feature for each release.
- **After the release:** update the feature doc, then delete `next-version/`. If the app has a part, wait for the app release: its plan links to this one. Git keeps the old plan.

## Plans

| Order | Next version | Status | Plan | To do | Later |
|---|---|---|---|---|---|
| 1 | Daily tasks: today first, own order, reminder | Draft | [plan](daily-tasks/next-version/README.md) | [TODO.md](daily-tasks/next-version/TODO.md) | [ideas](daily-tasks/later/README.md) |
| 2 | Dashboard: tick tasks | Draft | [plan](dashboard/next-version/README.md) | [TODO.md](dashboard/next-version/TODO.md) | [ideas](dashboard/later/README.md) |
| 3 | Habits: reminder | Draft | [plan](habits/next-version/README.md) | [TODO.md](habits/next-version/TODO.md) | [ideas](habits/later/README.md) |
| 4 | Day count: preview, colour, pin, reminder | Draft | [plan](day-count/next-version/README.md) | [TODO.md](day-count/next-version/TODO.md) | [ideas](day-count/later/README.md) |
| 5 | Authentication: create account, forgot password, profile | Draft | [plan](authentication/next-version/README.md) | [TODO.md](authentication/next-version/TODO.md) | [ideas](authentication/later/README.md) |

Status values: `Draft` → `Approved` → `In progress` → `Done` (or `Dropped`).
