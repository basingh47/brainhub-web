# Feature: daily tasks

| | |
|---|---|
| Status | Live: website, API, [dashboard card](../dashboard/README.md) and phone app |
| Next | [plan for the next version](../../planning/daily-tasks/next-version/README.md) |
| Last checked against the code | 2027-01-01 |

| Doc | Answers |
|---|---|
| [ui.md](ui.md) | What is on the screen, and what does each button do? |
| [logic.md](logic.md) | What are the rules, and what happens step by step? |
| [database.md](database.md) | Which table and columns does it use? |
| [api.md](api.md) | Which API endpoints does the phone app use? |

## What you can do

A simple to-do list at `/tasks`. Everyone sees only their own tasks. The list has open tasks, and tasks completed today.

| To | Do this |
|---|---|
| Add a task | type it at the top and click **Add** |
| Tick or untick | click the box. A ticked task moves to "Completed today" |
| Change the title | **Edit**, change it, **Save** |
| Delete | **Delete**, then confirm |

![Tasks page with open tasks and tasks completed today](images/page.png)

## Files

In the code the feature is called `Task` or `tasks`, not "daily tasks".

| File | Job |
|---|---|
| [`routes/web.php`](../../../routes/web.php) | website addresses, `tasks.*` |
| [`routes/api.php`](../../../routes/api.php) | API addresses, `api.tasks.*` |
| [`TaskController.php`](../../../app/Http/Controllers/TaskController.php) | the website: page, add, change, delete |
| [`Api/TaskController.php`](../../../app/Http/Controllers/Api/TaskController.php) | the same for the API, answers JSON |
| [`TaskRequest.php`](../../../app/Http/Requests/TaskRequest.php) | which data is allowed |
| [`TaskPolicy.php`](../../../app/Policies/TaskPolicy.php) | who may change or delete a task |
| [`Task.php`](../../../app/Models/Task.php) | the model: today's list (`scopeForToday`), and `completed_at` (`booted`) |
| [`User.php`](../../../app/Models/User.php) | `tasks()`: the tasks of one user |
| [`TaskResource.php`](../../../app/Http/Resources/TaskResource.php) | the fields the app gets |
| [`tasks/index.blade.php`](../../../resources/views/tasks/index.blade.php) | the page |
| [`tasks/form.blade.php`](../../../resources/views/tasks/form.blade.php) | the edit window |
| [`create_tasks_table.php`](../../../database/migrations/2026_12_24_055418_create_tasks_table.php), [`add_completed_at_to_tasks_table.php`](../../../database/migrations/2026_12_30_100000_add_completed_at_to_tasks_table.php) | migrations |
| [`TaskFactory.php`](../../../database/factories/TaskFactory.php) | sample tasks for tests: open, with a random title |

Shared view components are in [ui.md](ui.md#shared-parts).

## Connected to

| Feature | How |
|---|---|
| [Dashboard](../dashboard/README.md) | [`DashboardController.php`](../../../app/Http/Controllers/DashboardController.php) loads the same list with `$user->tasks()->forToday()->latest('id')`. The card [`dashboard/tasks.blade.php`](../../../resources/views/dashboard/tasks.blade.php) shows the counts, the progress bar and the 3 newest open tasks. It is only to read: a click opens `/tasks` |
| [Authentication](../authentication/README.md) | the website needs a login, the API needs a token |
| Phone app (`brainhub-app`) | uses the [API](api.md) |

## Tests

```bash
./vendor/bin/sail artisan test tests/Feature/Tasks
```

| Test | Checks |
|---|---|
| [`TaskPageTest.php`](../../../tests/Feature/Tasks/TaskPageTest.php) | the website: add, empty title, only my tasks, tick, edit, delete, another user's task (`403`), today's list, progress bar, midnight in India, logged out |
| [`TaskApiTest.php`](../../../tests/Feature/Tasks/TaskApiTest.php) | the API: add, empty title, only my tasks, tick, edit, a change without any field, delete, another user's task (`403`), today's list, no token (`401`) |
| [`TaskCompletedAtTest.php`](../../../tests/Feature/Tasks/TaskCompletedAtTest.php) | when `completed_at` changes, and when it stays |
| [`DashboardTest.php`](../../../tests/Feature/Dashboard/DashboardTest.php) | the card: 3 newest open tasks, counts, "All done", only my tasks |

## Known limitations

- No Undo after a delete on the website: it asks first. The phone app has Undo.
- Tasks completed on an earlier day are not shown anywhere.
- A task has only a title: no due date, no reminder, no own order.
- The list has no pages and no search: it loads all open tasks.
