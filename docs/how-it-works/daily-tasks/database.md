# Daily tasks: database

## Table `tasks`

One row is one task of one user.

| Column | Type | Empty allowed | Default | Meaning |
|---|---|---|---|---|
| `id` | big integer | no | next number | also gives the order: the highest is the newest |
| `user_id` | big integer | no | | the owner, a row in `users` |
| `title` | string, 255 | no | | the text |
| `is_done` | boolean | no | `false` | ticked or not |
| `completed_at` | timestamp | yes | empty | when it was ticked (UTC). Empty for an open task |
| `created_at` | timestamp | yes | empty, Laravel fills it | when it was added (UTC) |
| `updated_at` | timestamp | yes | empty, Laravel fills it | the last change (UTC) |
| `deleted_at` | timestamp | yes | empty | when it was deleted (UTC). Empty if it is not deleted |

- **Belongs to:** one user, `Task::user()`. A user has many tasks, `User::tasks()`.
- **Indexes:** the primary key `id`, and in MySQL the foreign key `user_id`. No other index.
- **Unique:** nothing. Two tasks can have the same title.
- **On delete:** deleting a task only fills `deleted_at` (soft delete). Nothing removes these rows later. Deleting a user row in the database really removes all tasks of that user (`cascadeOnDelete`).
- **Model:** [`Task.php`](../../../app/Models/Task.php) turns `is_done` into true or false, and `completed_at` into a date. When `completed_at` changes: see [logic.md](logic.md#rules).

**Migrations**, oldest first:

1. [`2026_12_24_055418_create_tasks_table.php`](../../../database/migrations/2026_12_24_055418_create_tasks_table.php): the table.
2. [`2026_12_30_100000_add_completed_at_to_tasks_table.php`](../../../database/migrations/2026_12_30_100000_add_completed_at_to_tasks_table.php): adds `completed_at`. Tasks that were already done got the time of their last change (`updated_at`), the best guess.

## Example rows

It is 31 December 2026 in India. That day started at `2026-12-30 18:30:00` UTC. `updated_at` is left out here.

| id | user_id | title | is_done | completed_at | created_at | deleted_at | In the list? |
|---|---|---|---|---|---|---|---|
| 1 | 1 | Pay electricity bill | 0 | | 2026-12-29 05:00:00 | | yes, open tasks always stay |
| 2 | 1 | Morning walk | 1 | 2026-12-31 02:10:00 | 2026-12-30 15:00:00 | | yes, completed today |
| 3 | 1 | Call the bank | 1 | 2026-12-30 18:29:00 | 2026-12-30 08:00:00 | | no, completed at 23:59 on 30 December in India |
| 4 | 1 | Buy batteries | 0 | | 2026-12-31 04:00:00 | 2026-12-31 04:05:00 | no, deleted |
