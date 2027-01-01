# Daily tasks: logic

## Website routes

Login needed (`auth`). All are in [`routes/web.php`](../../../routes/web.php) and go to [`TaskController.php`](../../../app/Http/Controllers/TaskController.php). The phone app has [its own routes](api.md).

| Route | Name | Method | Does |
|---|---|---|---|
| `GET /tasks` | `tasks.index` | `index` | the page; with `?edit=5` the edit window is open |
| `POST /tasks` | `tasks.store` | `store` | add |
| `PATCH /tasks/5` | `tasks.update` | `update` | tick, untick or edit |
| `DELETE /tasks/5` | `tasks.destroy` | `destroy` | delete |

## Rules

| Rule | Where |
|---|---|
| The list has open tasks, and tasks completed **today** | `scopeForToday()` in [`Task.php`](../../../app/Models/Task.php) |
| "Today" starts at midnight in India (`config('app.display_timezone')`). The code changes that moment to UTC, because the database saves UTC | `scopeForToday()` |
| An open task stays in the list until you tick or delete it, also on the next days | `scopeForToday()` |
| Newest first, by `id`. This is also the order of completed tasks: the time of the tick does not count | `index()` in both controllers |
| Progress: done today ÷ (open + done today), rounded. 2 of 5 is 40%. No tasks is 0% | `index()` in [`TaskController.php`](../../../app/Http/Controllers/TaskController.php) |
| A title is required and has at most 255 characters. Spaces at the start and end are removed (Laravel does this for every form) | `rules()` in [`TaskRequest.php`](../../../app/Http/Requests/TaskRequest.php) |
| Add takes only a title. A new task is always open | `rules()` |
| A change needs `title`, `is_done` or both | `rules()` |
| A tick saves the time in `completed_at`, an untick makes it empty. Other changes keep it | `booted()` in [`Task.php`](../../../app/Models/Task.php) |
| You see only your own tasks | `$request->user()->tasks()` in the controllers |
| Only the owner can change or delete a task | [`TaskPolicy.php`](../../../app/Policies/TaskPolicy.php) |

Request, policy and model are the same for website and API, so the rules are the same everywhere.

## What happens when you open the page

1. `GET /tasks` goes to `TaskController::index()`.
2. It loads the list with one query: `$request->user()->tasks()->forToday()->latest('id')->get()`.
3. It splits the list in PHP: `$openTasks` and `$doneTasks`. Then it calculates `$progress` and the date.
4. With `?edit=5` it looks for task 5 **in this list** and puts it in `$editing`. Not found: no window, and no error.
5. `tasks/index.blade.php` draws the page. If there is an `$editing`, it includes `tasks/form.blade.php`.

## What happens when you add a task

1. The form sends `POST /tasks` with `title`.
2. `TaskRequest` checks the title. If it is wrong, the browser goes back to the page with the error and the old text.
3. `TaskController::store()` creates the task through `$request->user()->tasks()`, so `user_id` is always the logged-in user.
4. The browser goes to `/tasks` with the message "Task added."

## What happens when you tick a task

1. The box is a small form. It sends `PATCH /tasks/5` with `is_done=1` (`0` for an untick). HTML forms only know GET and POST, so `@method('PATCH')` adds a hidden field and Laravel reads it.
2. Laravel loads task 5 from the database. If it does not exist or is deleted: `404`.
3. `TaskRequest` checks the data.
4. `TaskController::update()` asks `TaskPolicy::update()` if the task is yours. If not: `403`.
5. `$task->update()` starts the save. Just before it, the `saving` event in `Task::booted()` sees that `is_done` changed, and sets `completed_at` to now. An untick makes it empty.
6. The browser goes to `/tasks` and the list loads again. The task is now under "Completed today".

## What happens when you edit a title

1. **Edit** is a link to `/tasks?edit=5`. The page loads with the window open.
2. **Save** sends `PATCH /tasks/5` with only `title`. Steps 2 to 4 are the same as for a tick.
3. `is_done` did not change, so `completed_at` stays the same.
4. The browser goes to `/tasks` with the message "Task saved." `update()` shows it only when `title` was sent.

If the title is wrong, the browser goes back to `/tasks?edit=5`, so the window is open again and shows the error.

## What happens when you delete a task

1. **Delete** opens the popup in the browser. Nothing is sent yet.
2. **Delete** in the popup sends `DELETE /tasks/5`.
3. `TaskController::destroy()` asks `TaskPolicy::delete()` if the task is yours. If not: `403`.
4. `$task->delete()` fills `deleted_at`. The row stays in the database, but Laravel hides it in every query.
5. The browser goes to `/tasks` with the message "Task deleted."

## Special cases

| Case | What happens |
|---|---|
| Midnight in India | completed tasks leave the list the next time it loads. They stay in the database |
| Page still open after midnight | the old rows still work: you can untick a task completed yesterday, and it is back in the list |
| Double click on **Add** | can make two tasks: nothing stops the same title twice |
| Ticking a ticked task again | nothing changes, `completed_at` keeps the first time |
| Untick, then tick again | `completed_at` gets the new time |
| Delete twice | the second time is `404` |
| Another user's task | change or delete: `403`. `?edit=` with its id: the page opens without a window |
| Title error in the edit window of a task completed yesterday, after midnight | the task is not in the list any more, so the window does not open. The error shows below the add box |
| Not logged in | the website sends you to `/login` |

## Why it works this way

- **`completed_at` and not only `is_done`:** the list must know *when* a task was ticked. `updated_at` is not enough, because an edit changes it too.
- **`completed_at` is set in the model:** then website and API cannot forget it.
- **Soft delete:** a deleted row is not lost.
- **No JavaScript:** the edit window is opened by the address, so it is still open after an error. The delete popup uses the HTML `popover` attribute.
- **No message after a tick:** you already see the task move.
- **Route names:** API routes are named `api.tasks.*`, so they do not clash with `tasks.*` of the website.

## Be careful

- **`Task::query()->update([...])` skips the `saving` event.** Change `is_done` on a loaded task, or `completed_at` will be wrong and the task disappears from the list.
- **`completed_at` is not in `#[Fillable]`** in `Task.php`. In `create()` or `update()` it gives an error locally and in tests, and is ignored on live.
- **Keep the brackets in `scopeForToday()`** (the `where(fn ...)` around the two conditions). Without them, the `or` also lets in tasks of other users.
- **`scopeForToday()` is used in three places:** the Tasks page, the API and the dashboard. A change changes all three, and the phone app.
- **The progress is calculated twice:** in `TaskController::index()` and in [`DashboardController.php`](../../../app/Http/Controllers/DashboardController.php). Change both.
- **The add form and the edit window both use the field name `title`.** `$editing` decides where the error and the old text show.
