# Daily tasks: API

Token needed, see [API login](../authentication/api.md). Code: [`Api/TaskController.php`](../../../app/Http/Controllers/Api/TaskController.php). The rules are the same as on the website, see [logic.md](logic.md#rules).

| Endpoint | Body | Answer |
|---|---|---|
| `GET /api/tasks` | | `200`, open tasks and tasks completed today, newest first |
| `POST /api/tasks` | `title` | `201`, the new task |
| `PATCH /api/tasks/{id}` | `title`, `is_done` or both | `200`, the changed task |
| `DELETE /api/tasks/{id}` | | `204`, empty |

- Everything is inside `data`: a list for `GET`, one task for `POST` and `PATCH`.
- Open and completed tasks are in one list. The app splits them by `is_done`.
- There is no endpoint for one task, and the list has no pages.
- `PUT` works the same as `PATCH`. The app uses `PATCH`.

## Fields

Sent:

| Field | Type | Required | Meaning |
|---|---|---|---|
| `title` | text, at most 255 characters | in `POST`; in `PATCH` when `is_done` is not sent | the text. Spaces at the start and end are removed |
| `is_done` | boolean (`true`, `false`, `1`, `0`) | in `PATCH` when `title` is not sent | tick or untick. `POST` ignores it: a new task is always open |

Answered, from [`TaskResource.php`](../../../app/Http/Resources/TaskResource.php):

| Field | Type | Meaning |
|---|---|---|
| `id` | number | the task |
| `title` | text | the text |
| `is_done` | boolean | ticked or not |
| `created_at` | date and time in UTC | when it was added |

`completed_at` is not answered.

## Example

Tick a task: `PATCH /api/tasks/5`

```json
{ "is_done": true }
```

Answer, `200`:

```json
{
  "data": {
    "id": 5,
    "title": "Buy milk",
    "is_done": true,
    "created_at": "2026-12-31T06:30:00.000000Z"
  }
}
```

## Errors

| Code | When |
|---|---|
| `401` | no token, or a wrong one |
| `403` | the task belongs to another user |
| `404` | the task does not exist or is deleted |
| `422` | a field is wrong or missing |

They are checked in this order: `401`, `404`, `422`, `403`.

A `422` has a message, and the errors for each field. `PATCH` with `{}` answers:

```json
{
  "message": "The is done field is required when title is not present.",
  "errors": {
    "is_done": ["The is done field is required when title is not present."]
  }
}
```

`PATCH` with an empty `title` and no `is_done` gives two errors, one for `title` and one for `is_done`: an empty title counts as "not present".

## In the phone app

The calls are in `src/features/tasks/tasks-api.ts` in the repo `brainhub-app`. Released app versions use these fields, so do not remove or rename one.
