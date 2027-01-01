# Day count: database

## Table `day_counts`

One row is one date of one user. The count is not in the table, see [logic.md](logic.md#how-the-counting-works).

| Column | Type | Empty allowed | Default | Meaning |
|---|---|---|---|---|
| `id` | big integer | no | next number | the number in `/day-count?edit=5` |
| `user_id` | big integer | no | | the owner |
| `name` | string (255) | no | | what it is |
| `emoji` | string (32) | yes | empty | picture on the card |
| `date` | date | no | | the date you chose. For a yearly date the **first** one; it never changes by itself |
| `type` | string (255) | no | | `left` or `since` |
| `format` | string (10) | no | `days` | "Show as": `days`, `weeks`, `months` or `years` |
| `repeats_yearly` | boolean | no | false | comes back every year, only for `left` |
| `created_at`, `updated_at` | timestamp | yes | empty | set by Laravel, in UTC |
| `deleted_at` | timestamp | yes | empty | when it was deleted, empty if not |

- **Belongs to:** one user (`DayCount::user()`). A user has many dates (`User::dayCounts()`).
- **Unique:** nothing except `id`. Two dates can have the same name.
- **Indexes:** `id` and the foreign key `user_id`.
- **Delete a date:** soft delete. The row stays, `deleted_at` gets the time, and Laravel hides the row everywhere.
- **Delete a user:** the database really deletes all their dates (`cascadeOnDelete`).
- **Allowed values** of `type` and `format` are checked in [`DayCountRequest`](../../../app/Http/Requests/DayCountRequest.php), not by the database.
- **In PHP:** `date` becomes a Carbon date and `repeats_yearly` true or false (`DayCount::casts()`).
- **Migrations:**
  1. [`2026_12_29_065932_create_day_counts_table.php`](../../../database/migrations/2026_12_29_065932_create_day_counts_table.php)
  2. [`2026_12_29_111836_add_format_to_day_counts_table.php`](../../../database/migrations/2026_12_29_111836_add_format_to_day_counts_table.php): adds `format`

## Example rows

| id | user_id | name | emoji | date | type | format | repeats_yearly | deleted_at |
|---|---|---|---|---|---|---|---|---|
| 15 | 1 | Goa trip | ✈️ | 2027-02-05 | left | months | 0 | |
| 16 | 1 | New Year | 🎆 | 2026-01-01 | left | days | 1 | |
| 17 | 1 | Started the gym | 💪 | 2025-08-18 | since | years | 0 | |
| 18 | 1 | Dentist | | 2026-12-20 | left | days | 0 | 2026-12-28 09:30:00 |

Row 16 repeats every year. Row 18 has no emoji and is deleted, so nobody sees it.
