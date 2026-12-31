# Feature: authentication (website and API login)

| | |
|---|---|
| Status | In progress: website and API login done, app login merged in `brainhub-app`; new password for an existing account to do |
| Plan | [design](../planning/authentication/README.md); full plan in `docs/planning/authentication/v1/plan.md` in the BrainHub hub repo |
| Last updated | 2026-12-31 |

## What it does

A user logs in with email and password and lands on the dashboard (the "Today" page). Every private page sends logged-out visitors to the login page. There is no sign-up page: accounts are created with a terminal command.

## Screenshots

Sample data, taken on 2026-12-31.

### Login page

![Login page with email, password and remember me](images/authentication/page.png)

### Wrong password

The email stays filled in, the password does not.

![Login page with the message: Email or password is wrong](images/authentication/error.png)

### On a phone

<img src="images/authentication/phone.png" alt="Login page on a phone" width="300">

## Progress of v1

| Part | Status |
|---|---|
| Login page, login check, logout, "remember me" | ✅ Done |
| Limit on wrong passwords | ✅ Done |
| `user:create` command | ✅ Done |
| Dashboard with top navigation, light/dark theme | ✅ Done (cards: [dashboard.md](dashboard.md)) |
| Tests for all of the above | ✅ Done |
| API login with Sanctum tokens | ✅ Done |
| Set a new password for an existing account (manual password reset) | ⬜ To do |
| App login (`brainhub-app`) | ✅ Merged, see `brainhub-app/docs/features/authentication.md` |

## How it works

| Route | Goes to | Who |
|---|---|---|
| `GET /` | redirects to `/dashboard`, which sends logged-out visitors to `/login` | everyone |
| `GET /login` | `LoginController@showLoginForm`: shows the form | logged out |
| `POST /login` | `LoginController@login`: checks the password | logged out |
| `GET /dashboard` | `DashboardController` | logged in |
| `POST /logout` | `LoginController@logout` | logged in |

- **Login:** `Auth::attempt()` compares the password with the stored hash. After a correct login the session ID is renewed.
- **Session:** stored in the `sessions` table. It ends after 120 minutes without activity.
- **Remember me:** a second cookie, checked against `users.remember_token`, starts a new session when the old one has ended. Logging out makes it invalid.
- **Wrong passwords:** after 5 wrong tries for the same email and IP address, login is blocked for up to a minute.
- **Error message:** the same for a wrong password and an unknown email, so nobody can find out which emails have an account.
- **Route names:** only the `GET` route is named `login`. Two routes with the same name make `route:cache` fail, and live runs it on every start.
- **Views:** `auth/login.blade.php`, `dashboard/index.blade.php`, and `components/layout.blade.php` (the frame of every page).

## API login

For the phone app: a token instead of a session.

| Route | Does | Token |
|---|---|---|
| `POST /api/login` | checks `email`, `password` and `device_name`, answers with `token` and `user` | no |
| `GET /api/user` | the logged-in user | yes |
| `POST /api/logout` | deletes this token | yes |

- The app sends the token with every request: `Authorization: Bearer <token>`.
- Tokens are stored hashed in `personal_access_tokens`, one per login. They do not expire; logging out deletes them.
- Login is limited to 5 requests per minute per IP address, correct logins included.

## Create an account

| Where | Command |
|---|---|
| Local | `./vendor/bin/sail artisan user:create` |
| Live (shell in the Northflank container) | `php artisan user:create` |

It asks for name, email and password (at least 12 characters, typed twice). Local and live have separate databases, so each needs its own account.

## Configuration

| Variable | Purpose | Default |
|---|---|---|
| `SESSION_DRIVER` | where sessions are stored | `database` |
| `SESSION_LIFETIME` | minutes without activity before the session ends | `120` |
| `APP_DISPLAY_TIMEZONE` | timezone for dates shown to the user; the database stays in UTC | `Asia/Kolkata` |

## Permissions

Logged-out visitors can only open the login page; the home page (`/`) sends them there. No roles: each user will only see their own data.

## Tests

`tests/Feature/Auth/LoginTest.php`:

| Group | Covers |
|---|---|
| Log in | first page leads to login, page opens, right password, wrong password, unknown email, empty fields |
| Remember me | cookie only when the box is ticked |
| Limit | 6th try blocked, works again after a minute |
| Dashboard and log out | private page needs login, logged-in user skips login, greeting and date in Indian time, logout |
| Accounts | no `/register` page, hashed password, bad input refused |

`tests/Feature/Auth/ApiLoginTest.php` (phone app): right password gives a working token, wrong password, wrong token, token stops after logout, 6th try blocked.

```bash
./vendor/bin/sail artisan test tests/Feature/Auth
./vendor/bin/sail artisan test --coverage
```

## Known limitations

- A forgotten password cannot be reset yet, not even with the command.
- The limit on wrong passwords uses the visitor's IP address. The app trusts every proxy (`trustProxies(at: '*')`), so a faked `X-Forwarded-For` header may get around it. Check this on Northflank before relying on it.
