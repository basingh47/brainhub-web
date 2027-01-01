# Habits: API

Token needed, see [API login](../authentication/api.md). The rules are the same as on the website, see [logic.md](logic.md). Code: [`Api/HabitController.php`](../../../app/Http/Controllers/Api/HabitController.php) and [`Api/HabitTickController.php`](../../../app/Http/Controllers/Api/HabitTickController.php).

| Endpoint | Body | Answer |
|---|---|---|
| `GET /api/habits` | | `200`, a list of the active habits, in the user's order |
| `GET /api/habits/sheet` | optional in the address: `?week=2026-12-21`, any date of the week | `200`, the sheet. Without `week`, or with a wrong or future date: this week |
| `POST /api/habits` | `name`, `days` | `201`, the habit |
| `PATCH /api/habits/{id}` | `name` and `days`, always both | `200`, the habit. **It can have a new `id`**: use that one from now on |
| `DELETE /api/habits/{id}` | | `204`, empty. A second time: `404` |
| `PUT /api/habits/order` | `ids` | `204`, empty. Safe to send twice |
| `PUT /api/habits/{id}/ticks/{date}` | optional `is_done` | `204`, empty. ✓ or ✗ is saved. Safe to send twice |
| `DELETE /api/habits/{id}/ticks/{date}` | | `204`, empty. The answer is removed. Safe to send twice |

Every answer with JSON has the result inside `data`.

## Fields

**Sent**

| Field | Type | Required | Meaning |
|---|---|---|---|
| `name` | string, at most 255 | yes | no other active habit of the user has it. "gym" and "Gym" are the same |
| `days` | list of numbers 1 to 7 | yes, at least one, each once | 1 = Monday, 7 = Sunday. Saved sorted |
| `ids` | list of ids | yes | all active habits, each once, in the new order: `[3, 1, 2]` |
| `is_done` | boolean | no | `true` or not sent = ✓, `false` = ✗ |
| `{date}` in the address | `YYYY-MM-DD` | yes | today or yesterday in India. For `PUT` also a planned day |

**Habit in the answer:** `id`, `name`, `days`.

**Sheet in the answer**

| Field | Type | Meaning |
|---|---|---|
| `starts_on`, `ends_on` | date | Monday and Sunday of the week |
| `today` | date | today in India |
| `is_current` | boolean | is it this week? |
| `has_older_week` | boolean | is there an older week with a habit? If not, there is no way back |
| `done`, `planned` | number | all habits together, planned until today |
| `all_done_today` | boolean | every habit of today is ✓. Always false in an old week, or when nothing is planned today |
| `habits` | list | one item for each habit, in the user's order |
| `habits[].id`, `name`, `done`, `planned` | | the habit and its own counts |
| `habits[].boxes` | list of 7 | Monday to Sunday |
| `boxes[].date` | date | the day |
| `boxes[].state` | string | `done`, `open`, `missed`, `future` or `off`, see [logic.md](logic.md#how-a-box-gets-its-state) |
| `boxes[].can_change` | boolean | true = this box can be tapped |

## Example

`PATCH /api/habits/2`, on a habit that is older than this week:

```json
{ "name": "Gym", "days": [5, 1, 2] }
```

Answer `200`, with a new id:

```json
{ "data": { "id": 4, "name": "Gym", "days": [1, 2, 5] } }
```

`GET /api/habits/sheet` on Thursday 2026-12-31. Here with one habit, and only the first and fourth of its 7 boxes:

```json
{
  "data": {
    "starts_on": "2026-12-28",
    "ends_on": "2027-01-03",
    "today": "2026-12-31",
    "is_current": true,
    "has_older_week": true,
    "done": 1,
    "planned": 4,
    "all_done_today": false,
    "habits": [
      {
        "id": 1,
        "name": "Walk",
        "done": 1,
        "planned": 4,
        "boxes": [
          { "date": "2026-12-28", "state": "done", "can_change": false },
          { "date": "2026-12-31", "state": "open", "can_change": true }
        ]
      }
    ]
  }
}
```

## Errors

| Code | When |
|---|---|
| `401` | no token, or a wrong one |
| `403` | another user's habit |
| `404` | the habit was deleted, the `id` is old (replaced by an edit), or it never existed |
| `422` | a field or the day is wrong |

A `422` names the field:

```json
{
  "message": "This day is over.",
  "errors": { "date": ["This day is over."] }
}
```

| Field | Messages |
|---|---|
| `name` | "The name field is required.", "You already have a habit with this name." |
| `days` | "Choose at least one day." |
| `days.0` (the place in the list) | "The days.0 field must be between 1 and 7.", "The days.0 field has a duplicate value." |
| `date` | "This day is over.", "This day is still to come.", "This day is not planned.", "The date field must match the format Y-m-d." |
| `is_done` | "The is done field must be true or false." |
| `ids` | "The ids field is required.", "Your habits have changed. Please try again." (an id is missing, double, or not an active habit of this user) |
