# Feature: authentication

| | |
|---|---|
| Status | Live: login on the website, in the API and in the phone app |
| Next | [plan for the next version](../../planning/authentication/next-version/README.md) |
| Last checked against the code | 2027-01-01 |

| Doc | Answers |
|---|---|
| [ui.md](ui.md) | What is on the login page? How do the top bar, theme switch and success message work on every page? |
| [logic.md](logic.md) | What are the rules, and what happens step by step at log in, log out and `user:create`? |
| [database.md](database.md) | Which tables hold users, sessions and tokens? |
| [api.md](api.md) | How does the phone app get a token and send it? |

## What you can do

Log in with email and password. After that you see only your own data.

| To | Do this |
|---|---|
| Log in | open `/login`, type email and password. You land on the page you wanted, or on the [dashboard](../dashboard/README.md) |
| Stay logged in on the website | tick "Remember me" |
| Log out | **Log out** at the top right |
| Get an account | there is no sign-up page. Run the command below |

![Login page: an example preview on the left, the form with email, password and Remember me on the right](images/page.png)

### Create an account

| Where | Command |
|---|---|
| Local | `./vendor/bin/sail artisan user:create` |
| Live (shell in the Northflank container) | `php artisan user:create` |

It asks for name, email and password. Local and live have separate databases, so each needs its own account. Steps and rules: [logic.md](logic.md#what-happens-when-you-run-usercreate).

## Website and app: two ways to stay logged in

| | Website | Phone app |
|---|---|---|
| Uses | a **session** | a **token** (Laravel Sanctum) |
| Kept on the device | in a cookie | in the secure storage of the phone |
| Kept on the server | table `sessions` | table `personal_access_tokens`, as a hash |
| Ends | at log out, or after 120 minutes without a request. "Remember me" then starts a new one | only at log out |
| Code | `LoginController` | `Api\AuthController` |

## Files

| File | Job |
|---|---|
| [`routes/web.php`](../../../routes/web.php) | website addresses. Group `guest`: the login page. Group `auth`: all private pages |
| [`routes/api.php`](../../../routes/api.php) | API addresses. Group `auth:sanctum`: a token is needed |
| [`LoginController.php`](../../../app/Http/Controllers/Auth/LoginController.php) | website: show the form, log in with the limit, log out |
| [`Api/AuthController.php`](../../../app/Http/Controllers/Api/AuthController.php) | API: log in, who am I, log out |
| [`CreateUser.php`](../../../app/Console/Commands/CreateUser.php) | the command `user:create` |
| [`User.php`](../../../app/Models/User.php) | the user: hashes the password, hides secret fields, has the links to tasks, dates and habits |
| [`auth/login.blade.php`](../../../resources/views/auth/login.blade.php) | the login page |
| [`components/layout.blade.php`](../../../resources/views/components/layout.blade.php) | the frame of every page: top bar, menu, log out, success message |
| [`components/theme-switch.blade.php`](../../../resources/views/components/theme-switch.blade.php) | the buttons light, dark, same as my device |
| [`app.js`](../../../resources/js/app.js) | theme switch, and the clock "Left today" on the login page |
| [`app.css`](../../../resources/css/app.css) | brand colours, dark theme, animations |
| [`config/auth.php`](../../../config/auth.php), [`session.php`](../../../config/session.php), [`sanctum.php`](../../../config/sanctum.php) | settings for login, session and tokens |
| [`bootstrap/app.php`](../../../bootstrap/app.php) | trusts the load balancer (for the visitor's IP address and `https`), sends API errors as JSON |
| [`create_users_table`](../../../database/migrations/0001_01_01_000000_create_users_table.php), [`create_personal_access_tokens_table`](../../../database/migrations/2026_12_24_092927_create_personal_access_tokens_table.php) | the tables |
| [`UserFactory.php`](../../../database/factories/UserFactory.php) | fake users for tests |
| [`DatabaseSeeder.php`](../../../database/seeders/DatabaseSeeder.php) | `db:seed` makes one test user, `test@example.com`. Only for local |

There is no Form Request and no policy for login: the rules are inside the controllers.

## Settings

| Variable | Purpose | Default |
|---|---|---|
| `SESSION_DRIVER` | where sessions are stored | `database` |
| `SESSION_LIFETIME` | minutes without a request before the session ends | `120` |
| `CACHE_STORE` | where the login limits count | `database` (table `cache`) |
| `BCRYPT_ROUNDS` | how slow the password hash is. Tests use `4` to be fast | `12` |
| `APP_DISPLAY_TIMEZONE` | timezone for "today" and the greeting in all features. The database stays in UTC | `Asia/Kolkata` |

Live values: [environment variables](../../setup/live/deployment.md#environment-variables).

## Connected to

| Feature | How |
|---|---|
| [Daily tasks](../daily-tasks/README.md), [habits](../habits/README.md), [day count](../day-count/README.md) | their pages need `auth`, their endpoints `auth:sanctum`. They read through `User::tasks()`, `User::habits()` and `User::dayCounts()`, so each user gets only their own rows |
| [Dashboard](../dashboard/README.md) | the first page after login |
| Phone app | uses the three endpoints in [api.md](api.md) |
| All pages | use the shared layout in [ui.md](ui.md#shared-layout) |

## Tests

```bash
./vendor/bin/sail artisan test tests/Feature/Auth
```

| Test | Checks |
|---|---|
| [`LoginTest.php`](../../../tests/Feature/Auth/LoginTest.php) | log in, same error for wrong password and unknown email, required fields, "Remember me" cookie, the limit and waiting a minute, private pages, log out, `user:create` with good and bad input, no `/register` page. Also the greeting and date of the dashboard |
| [`ApiLoginTest.php`](../../../tests/Feature/Auth/ApiLoginTest.php) | right and wrong password, wrong token, log out stops only this token, the limit |

## Known limitations

- No sign-up page.
- A forgotten password cannot be reset, and a password cannot be changed, not even with the command.
- No email is ever confirmed: `email_verified_at` is not used.
- App tokens never expire, and there is no list of logged-in devices.
- There are no roles: every user has the same rights.
