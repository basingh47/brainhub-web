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
│   ├── README.md           list of the docs
│   ├── git-workflow.md     branches, commits, PRs, branch protection
│   ├── code-quality.md     Pint, Larastan, tests, git hooks, CI, SonarQube
│   └── dependencies.md     Dependabot: automatic package updates
├── how-it-works/           the project and each feature, as they work now
│   ├── README.md           start here: project folders, all tables, list of features
│   ├── _template/          copy this folder for a new feature
│   └── <feature>/
│       ├── README.md       what you can do, files, tests
│       ├── ui.md           what is on the screen, what each button does
│       ├── logic.md        rules, and what happens step by step
│       ├── database.md     tables and columns
│       ├── api.md          endpoints for the phone app
│       └── images/         screenshots of the UI now
└── planning/               only the future
    ├── README.md           rules, and the order of the next versions
    ├── _template.md        copy this for a new plan
    ├── must-do.md          technical work that belongs to no feature
    └── <feature>/
        ├── next-version/   README.md (plan), TODO.md (tasks), new-ui/ (pictures)
        └── later/          ideas, only .md files
```

| Folder | Answers | Add a doc when |
|---|---|---|
| `setup/` | "How do I run it?" | the way the app is installed, built or deployed changes |
| `workflow/` | "How do we work?" | a team process or tool changes |
| `how-it-works/` | "How does the project work? What does feature X do?" | a feature or a table is added or changed |
| `planning/` | "What are we going to build and how?" | before starting a non-trivial feature |

## Rules

1. **Docs change with the code.** A PR that changes behaviour, setup or config updates the matching doc in the same PR.
2. **Use the templates.** Copy `_template.md` (planning) or `_template/` (how-it-works), never start from a blank page.
3. **File names:** lowercase, words separated by hyphens (`user-registration.md`).
4. **Keep the folder index current.** Every folder has a `README.md` listing its docs; add a row when you add a file.
5. **No secrets.** Variable names only, never values. No personal emails.
6. **Link, don't copy.** If something is already explained in another doc, link to it.

## Lifecycle of a feature

```
planning/<feature>/later/          an idea, not decided yet
        │ choose it
        ▼
planning/<feature>/next-version/   plan, tasks, pictures of the new UI (status: Draft → Approved)
        │ build it on develop
        ▼
how-it-works/<feature>/            how it works now, with new screenshots (in the same PR as the code)
```

After the release (of the app too, if it has a part), delete `next-version/`: the feature doc replaces it, and git keeps the old plan. Full rules: [planning/README.md](planning/README.md).
