# Feature: daily tasks

| | |
|---|---|
| Status | In progress: website page and API done, phone app merged in `brainhub-app`; dashboard card to do |
| Plan | [design](../planning/daily-tasks/README.md); full plan in `docs/planning/daily-tasks/v1/plan.md` in the BrainHub hub repo |
| Last updated | 2026-12-30 |

## What it does

A simple to-do list. A user adds a task, ticks it off, unticks it or deletes it. Newest tasks come first, ticked tasks move to "Completed", and a progress bar shows how many are done. Each user only sees their own tasks. The API gives the phone app the same tasks.

## How it works

### Website (login needed)

| Route | Goes to |
|---|---|
| `GET /tasks` | `TaskController@index`: the page |
| `POST /tasks` | `TaskController@store`: add (`title`, required, max 255) |
| `PATCH /tasks/{task}` | `TaskController@update`: tick or untick (`is_done`) |
| `DELETE /tasks/{task}` | `TaskController@destroy` |

### API (token needed)

Get a token first: see [authentication.md](authentication.md#api-login).

| Route | Body | Answer |
|---|---|---|
| `GET /api/tasks` | | `200`, list of tasks in `data` |
| `POST /api/tasks` | `title` | `201`, the task |
| `PATCH /api/tasks/{task}` | `is_done` | `200`, the task |
| `DELETE /api/tasks/{task}` | | `204`, empty |

Errors: `401` without a token, `403` for another user's task, `422` when a field is wrong.

- **Table:** `tasks` (`user_id`, `title`, `is_done`, timestamps, `deleted_at`).
- **Delete popup:** asks "Delete this task?" first, with the HTML `popover` attribute. No JavaScript.
- **Success message:** "Task added." or "Task deleted.", shown once by the layout. No message after a tick: the task already moves to the other list.
- **Views:** `resources/views/tasks/`: `index` (page), `delete` (the delete popup).
- **Delete:** a soft delete. The row stays in the database with a date in `deleted_at` and is hidden everywhere.
- **JSON:** `TaskResource` decides which fields the app gets: `id`, `title`, `is_done`, `created_at`.
- **Route names:** API routes are named `api.tasks.*`, so they do not clash with `tasks.*` on the website.

## Configuration

None.

## Permissions

Logged-in users only. `TaskPolicy` allows ticking and deleting only by the owner; the lists only load the user's own tasks.

## Tests

In `tests/Feature/Tasks/`: `TaskPageTest` (website) and `TaskApiTest` (API). Both check add, empty title, only own tasks in the list, tick, delete, another user's task (403) and logged out.

Run them with `./vendor/bin/sail artisan test tests/Feature/Tasks`.

## Known limitations

- **No Undo:** the design has a "Task deleted · UNDO" message. The website asks before deleting instead. The phone app has Undo.
- The dashboard card "Today's tasks" links to the Tasks page but does not list tasks yet.
- No dates yet, so the progress bar counts every task ever completed.
- A title cannot be edited.
