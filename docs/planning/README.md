# Planning

Plans for work that is not finished yet. Write one **before** starting any feature that takes more than a day or touches the database, auth, or deployment. Full plans for features that touch web **and** app live in the [BrainHub hub](https://github.com/basingh47/brainhub/tree/main/docs/planning).

Start from [`_template.md`](_template.md).

Things to build or fix that belong to no feature: [must-do.md](must-do.md).

## Folders

Every feature has a folder, with one folder inside for each version of its plan:

```
planning/habits/
├── TODO.md           in progress, to do and completed, for all versions
├── v1/
│   ├── README.md     the plan or design
│   └── ui-images/    pictures of the screens
└── v2/               the next big change, made when you plan it
```

- `v1`, `v2` count the versions of **one feature**. `v0.4.0` is a release of the **whole app** ([CHANGELOG.md](../../CHANGELOG.md)). The table shows which release has which plan.
- Update `TODO.md` in the same PR as the code: move a finished item to "Completed", with its release.
- Keep an old version as it is. A new plan goes in a new folder.
- Use the same version number as the hub.

## Plans

| Plan | Release | Status | Doc | To do |
|---|---|---|---|---|
| Authentication v1 (design) | v0.1.0 | In progress | [authentication/v1/](authentication/v1/README.md) | [TODO.md](authentication/TODO.md) |
| Daily tasks v1 (design) | v0.2.0 | Done | [daily-tasks/v1/](daily-tasks/v1/README.md) | [TODO.md](daily-tasks/TODO.md) |
| Day count v1 (design) | v0.3.0 | Done | [day-count/v1/](day-count/v1/README.md) | [TODO.md](day-count/TODO.md) |
| Day count v2 (design) | – | Draft | [day-count/v2/](day-count/v2/README.md) | [TODO.md](day-count/TODO.md) |
| Habits v1 (design) | v0.4.0, v0.5.0 | Done | [habits/v1/](habits/v1/README.md) | [TODO.md](habits/TODO.md) |

Status values: `Draft` → `Approved` → `In progress` → `Done` (or `Dropped`).
