# Authentication: database

| Table | Holds | Used today |
|---|---|---|
| [`users`](#table-users) | the accounts | yes |
| [`sessions`](#table-sessions) | open sessions of the website | yes |
| [`personal_access_tokens`](#table-personal_access_tokens) | tokens of the phone app | yes |
| [`password_reset_tokens`](#table-password_reset_tokens) | links to reset a password | **no**, always empty |

The wrong tries of the login limits are in the table `cache` of Laravel, not here. All times are in UTC.

## Table `users`

One row is one account.

| Column | Type | Empty allowed | Default | Meaning |
|---|---|---|---|---|
| `id` | bigint | no | automatic | number of the user |
| `name` | varchar(255) | no | | shown in the top bar and in the greeting |
| `email` | varchar(255) | no | | used to log in |
| `email_verified_at` | timestamp | yes | empty | when the email was confirmed. Comes with Laravel, and nothing uses it: `user:create` leaves it empty |
| `password` | varchar(255) | no | | hash of the password (bcrypt), never the password |
| `remember_token` | varchar(100) | yes | empty | random text for "Remember me", see [logic.md](logic.md#what-happens-with-remember-me) |
| `created_at`, `updated_at` | timestamp | yes | set by Laravel | when the row was made and last changed |

- **Has many:** tasks, day counts and habits (`User::tasks()`, `dayCounts()`, `habits()`), and tokens (`tokens()` from `HasApiTokens`).
- **Unique:** `email`.
- **On delete:** the app has no way to delete a user. Sessions and tokens have no foreign key, so the database would not delete them with the user.
- **Migration:** [`0001_01_01_000000_create_users_table.php`](../../../database/migrations/0001_01_01_000000_create_users_table.php). It also makes `sessions` and `password_reset_tokens`.

## Table `sessions`

One row is one browser. A visitor who is not logged in gets a row too. Laravel reads and writes this table itself: there is no model.

| Column | Type | Empty allowed | Default | Meaning |
|---|---|---|---|---|
| `id` | varchar(255), primary key | no | | the session ID. The cookie holds the same ID, encrypted |
| `user_id` | bigint | yes | empty | the user. Empty = not logged in |
| `ip_address` | varchar(45) | yes | empty | IP address of the last request |
| `user_agent` | text | yes | empty | browser and device |
| `payload` | longtext | no | | the data: who is logged in, CSRF token, messages for the next page |
| `last_activity` | int | no | | time of the last request, in seconds since 1970 |

- **Belongs to:** `user_id` is a user, but without a foreign key.
- **Indexes:** `user_id`, `last_activity`.
- **Cookie:** `brainhub-session` (made from `APP_NAME`). JavaScript cannot read it.
- **Cleaning:** a row is too old after 120 minutes without a request. About 2 of 100 requests delete all old rows, so no scheduler is needed.

## Table `personal_access_tokens`

One row is one login in the phone app. The same phone gets a new row at every login.

| Column | Type | Empty allowed | Default | Meaning |
|---|---|---|---|---|
| `id` | bigint | no | automatic | number of the token. It is also the part before the `\|` in the token |
| `tokenable_type` | varchar(255) | no | | the model of the owner, always `App\Models\User` |
| `tokenable_id` | bigint | no | | the `id` of the user |
| `name` | text | no | | the `device_name` that the app sent |
| `token` | varchar(64) | no | | SHA-256 hash of the part after the `\|` |
| `abilities` | text | yes | empty | what the token may do, as JSON. Always `["*"]`: everything |
| `last_used_at` | timestamp | yes | empty | the last request with this token |
| `expires_at` | timestamp | yes | empty | always empty: the token does not expire |
| `created_at`, `updated_at` | timestamp | yes | set by Laravel | when the row was made and last changed |

- **Belongs to:** a user, through `tokenable_type` and `tokenable_id`. No foreign key.
- **Unique:** `token`. **Indexes:** `tokenable_type` + `tokenable_id`, and `expires_at`.
- **Deleted** at log out in the app, only this row. Without internet at log out, the row stays.
- **Migration:** [`2026_12_24_092927_create_personal_access_tokens_table.php`](../../../database/migrations/2026_12_24_092927_create_personal_access_tokens_table.php)

## Table `password_reset_tokens`

It comes with the first migration of Laravel. It is made for a "forgot password" page: one row for each email that asked for a link. **Nothing in BrainHub uses it today.** [`config/auth.php`](../../../config/auth.php) names it, but there is no route, controller or command for it.

| Column | Type | Empty allowed | Default | Meaning |
|---|---|---|---|---|
| `email` | varchar(255), primary key | no | | who asked |
| `token` | varchar(255) | no | | hash of the secret in the link |
| `created_at` | timestamp | yes | empty | when it was asked |

## Example rows

All values are fake.

`users`

| id | name | email | email_verified_at | password | remember_token |
|---|---|---|---|---|---|
| 1 | Sam | user@example.com | | (bcrypt hash) | (random text) |
| 2 | Kim | kim@example.com | | (bcrypt hash) | |

Sam used "Remember me" at least once, Kim never did.

`sessions`

| id | user_id | ip_address | last_activity | Means |
|---|---|---|---|---|
| (random ID) | 1 | 203.0.113.5 | 1798790400 | Sam is logged in, last request on 2027-01-01 at 08:00 UTC |
| (random ID) | | 203.0.113.9 | 1798790460 | somebody has the login page open |

`personal_access_tokens`

| id | tokenable_type | tokenable_id | name | abilities | last_used_at | expires_at |
|---|---|---|---|---|---|---|
| 1 | App\Models\User | 1 | Pixel 9 | ["*"] | 2027-01-01 08:00:00 | |
| 2 | App\Models\User | 1 | iPad | ["*"] | | |

Sam is logged in on two devices. The iPad got a token but has not used it yet.
