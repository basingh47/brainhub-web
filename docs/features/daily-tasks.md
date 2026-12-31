# Feature: daily tasks

| | |
|---|---|
| Status | In progress: website page, API and [dashboard card](dashboard.md) done; phone app merged in `brainhub-app` |
| Plan | [design](../planning/daily-tasks/README.md); full plan in `docs/planning/daily-tasks/v1/plan.md` in the BrainHub hub repo |
| Last updated | 2026-12-31 |

## What it does

A simple to-do list. A user adds a task, ticks it off, unticks it, edits its title or deletes it. Newest tasks come first, ticked tasks move to "Completed today", and a progress bar shows how many are done today. Tasks completed on an earlier day are hidden. Each user only sees their own tasks. The API gives the phone app the same list.

## Screenshots

Sample data, taken on 2026-12-31.

### The page

Edit and Delete show on mouse-over, and always on a touch screen.

![Tasks page with open tasks and tasks completed today](images/daily-tasks/page.png)

### Edit

![Edit window filled in with the title of a task](images/daily-tasks/edit.png)

### Error message

The window stays open.

![Edit window with the message: The title field is required](images/daily-tasks/error.png)

### Delete

![Popup asking to confirm the delete](images/daily-tasks/delete.png)

### On a phone

<img src="images/daily-tasks/phone.png" alt="Tasks page on a phone" width="300">

## How it works

### Website (login needed)

| Route | Goes to |
|---|---|
| `GET /tasks` | `TaskController@index`: the page |
| `GET /tasks?edit={id}` | the same page with the edit window open |
| `POST /tasks` | `TaskController@store`: add (`title`, required, max 255) |
| `PATCH /tasks/{task}` | `TaskController@update`: tick or untick (`is_done`), or edit (`title`) |
| `DELETE /tasks/{task}` | `TaskController@destroy` |

### API (token needed)

Get a token first: see [authentication.md](authentication.md#api-login).

| Route | Body | Answer |
|---|---|---|
| `GET /api/tasks` | | `200`, open tasks and tasks completed today in `data`, newest first |
| `POST /api/tasks` | `title` | `201`, the task |
| `PATCH /api/tasks/{task}` | `title`, `is_done` or both | `200`, the task |
| `DELETE /api/tasks/{task}` | | `204`, empty |

Errors: `401` without a token, `403` for another user's task, `422` when a field is wrong.

- **Table:** `tasks` (`user_id`, `title`, `is_done`, `completed_at`, timestamps, `deleted_at`).
- **Today's progress:** done today ÷ (open + done today). The `Task` model sets `completed_at` when `is_done` changes: the time on a tick, empty on an untick. The day starts at midnight in `config('app.display_timezone')`, not UTC. `Task::forToday()` picks the list for the page and the API, so both show the same.
- **Edit window:** opened by the address (`?edit=5`), so it is still open after an error. No JavaScript.
- **Delete popup:** asks "Delete this task?" first, with the HTML `popover` attribute. No JavaScript.
- **Success message:** "Task added.", "Task saved." or "Task deleted.", shown once by the layout. No message after a tick: the task already moves to the other list.
- **Views:** `resources/views/tasks/`: `index` (page), `form` (the edit window). Shared with other features: `components/delete-popup` and `components/window`.
- **Rules:** `TaskRequest`, the same for the website and the API.
- **Delete:** a soft delete. The row stays in the database with a date in `deleted_at` and is hidden everywhere.
- **JSON:** `TaskResource` decides which fields the app gets: `id`, `title`, `is_done`, `created_at`.
- **Route names:** API routes are named `api.tasks.*`, so they do not clash with `tasks.*` on the website.

## Configuration

None.

## Permissions

Logged-in users only. `TaskPolicy` allows ticking, editing and deleting only by the owner; the lists only load the user's own tasks.

## Tests

In `tests/Feature/Tasks/`: `TaskPageTest` (website) and `TaskApiTest` (API). Both check add, empty title, only own tasks in the list, today's list, tick, edit title, delete, another user's task (403) and logged out. `TaskPageTest` also checks the progress bar, and `TaskCompletedAtTest` checks when `completed_at` changes.

Run them with `./vendor/bin/sail artisan test tests/Feature/Tasks`.

## Known limitations

- **No Undo:** the design has a "Task deleted · UNDO" message. The website asks before deleting instead. The phone app has Undo.
- Older completed tasks cannot be seen, unticked or edited; they stay in the database.
- A task has no due date.
