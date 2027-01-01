# BrainHub Web documentation

## Structure

```
docs/
├── README.md               this file: map + rules
├── setup/                  how the app runs
│   ├── README.md           development vs live, side by side
│   ├── development/        local machine
│   └── live/               Northflank + Docker
├── workflow/               how we work
│   ├── git-workflow.md     branches, commits, PRs, branch protection
│   ├── code-quality.md     Pint, Larastan, tests, git hooks, CI, SonarQube
│   └── dependencies.md     Dependabot: automatic package updates
├── features/               one doc per feature (what it does, how it works)
└── planning/               plans for upcoming work: <feature>/v1/, v2/, ...
```

| Folder | Answers | Add a doc when |
|---|---|---|
| `setup/` | "How do I run it?" | the way the app is installed, built or deployed changes |
| `workflow/` | "How do we work?" | a team process or tool changes |
| `features/` | "What does feature X do and how does it work?" | a feature is built (or changed) |
| `planning/` | "What are we going to build and how?" | before starting a non-trivial feature |

## Rules

1. **Docs change with the code.** A PR that changes behaviour, setup or config updates the matching doc in the same PR.
2. **Use the templates.** Copy `_template.md` from the folder, never start from a blank page.
3. **File names:** lowercase, words separated by hyphens (`user-registration.md`).
4. **Keep the folder index current.** Every folder has a `README.md` listing its docs; add a row when you add a file.
5. **No secrets.** Variable names only, never values. No personal emails.
6. **Link, don't copy.** If something is already explained in another doc, link to it.

## Lifecycle of a feature

```
planning/<feature>/v1/    plan: goal, scope, approach, tasks         (status: Draft → Approved)
        │ build it on develop
        ▼
features/<feature>.md     how it works now: behaviour, routes, data  (written when the PR is merged)
```

When the feature is done, set the plan's status to `Done` and link it to the feature doc.
