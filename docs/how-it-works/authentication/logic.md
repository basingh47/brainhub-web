# Authentication: logic

Website and command are here. The API login is in [api.md](api.md).

## Rules

| Rule | Where in the code |
|---|---|
| Logged out, every private page sends you to `/login` | group `auth` in [`routes/web.php`](../../../routes/web.php) |
| Logged in, `/login` sends you to `/dashboard` | group `guest` in `routes/web.php` |
| After 5 wrong tries with the same email and IP address, login on the website is blocked for up to a minute, also with the right password | `LoginController::login()` |
| The error is the same for a wrong password and an unknown email, so nobody can read from it which emails have an account | `LoginController::login()` and `Api\AuthController::login()` |
| A password is saved only as a hash | `'password' => 'hashed'` in `User::casts()` |
| Password hash and `remember_token` are never in an answer | `#[Hidden]` on [`User`](../../../app/Models/User.php) |
| An account is made only with `user:create`, with a password of at least 12 characters | [`CreateUser`](../../../app/Console/Commands/CreateUser.php) |
| Every user sees and changes only their own data. There are no roles | the other features: they read through the user, and policies check each change |

## Website routes

| Route | Does | Who | Method |
|---|---|---|---|
| `GET /login` (name `login`) | shows the form | logged out | `LoginController::showLoginForm()` |
| `POST /login` (no name) | checks the password | logged out | `LoginController::login()` |
| `POST /logout` (name `logout`) | ends the session | logged in | `LoginController::logout()` |

## What happens when you log in

1. The form sends `POST /login` with `email`, `password`, a hidden CSRF token and, if ticked, `remember=1`.
2. `LoginController::login()` checks the fields: email is required and looks like an email, password is required. If not: back to the form with the message. This does not count as a wrong try.
3. It makes the key of the counter: `login:` + email in lowercase + `|` + IP address.
4. Already 5 wrong tries on this key? Back with "Too many tries", and the password is not checked.
5. `Auth::attempt()` finds the user by email and compares the password with the hash.
6. **Wrong:** the counter goes up by 1, and back with "Email or password is wrong."
7. **Right:** the counter is cleared, and the session gets a **new ID** (`session()->regenerate()`).
8. `redirect()->intended('/dashboard')` opens the private page you first asked for, or the dashboard.

On every next request, the browser sends the session cookie. The middleware `auth` finds the session in the database, and the user in it.

## What happens with "Remember me"

1. With the box ticked, step 5 also saves a random text in `users.remember_token` (if it is still empty) and sends a second cookie, `remember_web_...`. It is valid for 400 days.
2. When the session is over, Laravel reads this cookie, compares it with `remember_token` and starts a new session. You do not see the login page.
3. Without the box, this cookie is not sent, and you log in again after the session ends.

## What happens when you log out

1. The button sends `POST /logout` to `LoginController::logout()`.
2. `Auth::logout()` removes the user from the session, deletes the remember cookie and changes `remember_token`.
3. `invalidate()` deletes all data of the session and gives it a new ID. `regenerateToken()` makes a new CSRF token.
4. You go to `/login`.

Because `remember_token` changes, "Remember me" on **all** your browsers stops working. A session that is still open in another browser goes on until it ends by itself. Tokens of the phone app are not touched.

## What happens when you run `user:create`

1. It asks `Name`, `Email`, `Password (at least 12 characters)` and `Repeat password`. The password is not shown while you type.
2. It checks: name required (max. 255 characters), email valid and not used yet (max. 255), password at least 12 characters and the same twice.
3. **Something is wrong:** it prints every error and stops. Nothing is saved: run it again.
4. **All fine:** `User::create()` saves the user, with the password as a hash, and it prints `Account created for user@example.com.`

No email is sent. The account works at once, on the website and in the app.

## Special cases

| Case | What happens |
|---|---|
| The minute of the limit | it starts at the **first** wrong try, not at the last. After 5 wrong tries in 40 seconds, you wait 20 seconds |
| Same email in capitals | same counter. MySQL also finds the user, because it ignores capitals in `email` |
| Wrong tries on another email, or from another IP address | another counter |
| Wrong tries in the app | the API has its own limit, see [api.md](api.md#errors) |
| Login page open for more than 2 hours | the session and its CSRF token are over: error page 419 "Page Expired". Reload the page |
| Logged in, and you send `POST /login` again | the group `guest` sends you to the dashboard |
| A wrong address, like `/register` | 404 |

## Why it works this way

- **Session for the website, token for the app:** a browser sends cookies by itself, a phone app does not. So the app keeps a token and sends it itself.
- **A new session ID at login:** an ID that somebody knew before the login is then useless. This attack is called session fixation.
- **Counter per email and IP address:** with only the email, a stranger could lock you out. With only the IP address, one person's errors would block everybody on the same network.
- **Log out is `POST`, not a link:** otherwise another site could log you out with a hidden image or link.
- **No sign-up page:** BrainHub is a personal app, so the owner makes the accounts.

## Be careful

- **Only `GET /login` has the name `login`.** Two routes with the same name make `route:cache` fail, and live runs that on every start.
- **Do not rename the route `login` or `dashboard`.** The middleware `auth` looks for the first, and `guest` for the second.
- **Do not hash a password yourself.** The model does it when it saves.
- **The IP address comes from the load balancer.** `trustProxies(at: '*')` in [`bootstrap/app.php`](../../../bootstrap/app.php) trusts the server that calls the app, and uses the **last** address in `X-Forwarded-For`. A faked address in front of it is ignored, as long as the load balancer adds the real one. This is not tested on Northflank. With Cloudflare in front it changes: see [domain.md](../../setup/live/domain.md#turning-on-cloudflare-protection).
- **The counters are in the cache.** `cache:clear` sets all of them to 0.
- **New private pages** must be inside the group `auth`, new endpoints inside `auth:sanctum`.
