# Habits: database

Two tables. The week, the sheet and the counts are never saved: [`HabitSheet`](../../../app/Support/HabitSheet.php) makes them from these rows.

## Table `habits`

One row is a habit, **or an older version of it**. Why an edit can make a new row: [logic.md](logic.md#what-happens-when-you-edit-a-habit).

| Column | Type | Empty allowed | Default | Meaning |
|---|---|---|---|---|
| `id` | bigint | no | automatic | an edit can give the habit a new id |
| `user_id` | bigint | no | | the owner |
| `name` | string (255) | no | | like `Gym` |
| `days` | json | no | | the planned days as a sorted list. 1 = Monday, 7 = Sunday: `[1, 3, 5]` is Monday, Wednesday, Friday |
| `days_from` | date | yes | empty | the day of the last edit. `days` counts from this day. Empty = this row was never edited |
| `days_before` | json | yes | empty | the planned days of that week before `days_from`. `[]` = none |
| `position` | unsigned int | no | 0 | the place in the list, 1 is first. The model fills it: a new habit gets the highest position of the user + 1. Equal positions: lowest `id` first |
| `starts_on` | date | no | | first day |
| `ends_on` | date | yes | empty | last day, always a Sunday. Empty = active |
| `created_at`, `updated_at` | timestamp | yes | automatic | in UTC |

- **Belongs to** a user, **has many** `habit_ticks`.
- **On delete:** when the user is removed, the habits go too. The website and API never delete a habit row, see [`stop()`](logic.md#what-happens-when-you-delete-a-habit).
- **Unique names** are not checked by the database, only by [`HabitRequest`](../../../app/Http/Requests/HabitRequest.php), because old versions have the same name.
- **`ends_on` before `starts_on`** is possible: the habit was added and deleted in the same week. It is on no sheet.
- **Migrations:**
  1. [create habits](../../../database/migrations/2026_12_31_100000_create_habits_table.php)
  2. [add position](../../../database/migrations/2027_01_01_100000_add_position_to_habits_table.php): existing habits got the order by name
  3. [add days_from and days_before](../../../database/migrations/2027_01_01_120000_add_days_before_to_habits_table.php)

## Table `habit_ticks`

One row is the answer for one habit on one day. **No row = no answer.**

| Column | Type | Empty allowed | Default | Meaning |
|---|---|---|---|---|
| `id` | bigint | no | automatic | |
| `habit_id` | bigint | no | | which habit |
| `date` | date | no | | which day, in India |
| `is_done` | boolean | no | true | true = ✓, false = a ✗ set by the user |
| `created_at`, `updated_at` | timestamp | yes | automatic | in UTC |

- **Belongs to** a habit.
- **Unique:** `habit_id` + `date`, so one answer for each day.
- **On delete:** when a habit row is removed, its ticks go too.
- **Migrations:**
  1. [create habit_ticks](../../../database/migrations/2026_12_31_100001_create_habit_ticks_table.php). Its comment "No row = not done" is from before `is_done`
  2. [add is_done](../../../database/migrations/2027_01_01_110000_add_is_done_to_habit_ticks_table.php): every older row is a ✓. Going back (`down`) deletes every ✗

## Example rows

Gym was Monday and Wednesday. On Thursday 2026-12-31 it was changed to Monday, Tuesday and Friday. Walk was never edited.

`habits`

| id | name | days | days_from | days_before | position | starts_on | ends_on |
|---|---|---|---|---|---|---|---|
| 1 | Walk | `[1,2,3,4,5,6,7]` | | | 1 | 2026-12-01 | |
| 2 | Gym | `[1,3]` | | | 2 | 2026-12-01 | 2026-12-27 |
| 4 | Gym | `[1,2,5]` | 2026-12-31 | `[1,3]` | 2 | 2026-12-28 | |

`habit_ticks`

| id | habit_id | date | is_done | Meaning |
|---|---|---|---|---|
| 1 | 4 | 2026-12-28 | 1 | Gym ✓ on Monday. It was on habit 2, the edit moved it to habit 4 |
| 2 | 2 | 2026-12-23 | 1 | Gym ✓ in the old week. It stays on habit 2 |
| 3 | 1 | 2026-12-31 | 0 | Walk ✗, set by the user |
