# Authentication: API

How to get a token and send it. All other features need this token too.

The base address is `/api`: local `http://localhost:8000/api`, in the app `http://<computer-ip>:8000/api`.

| Endpoint | Token | Body | Answer |
|---|---|---|---|
| `POST /api/login` | no | `email`, `password`, `device_name` | `200` with `token` and `user` |
| `GET /api/user` | yes | none | `200` with the logged-in user |
| `POST /api/logout` | yes | none | `204`, empty. Deletes this token |

Code: [`Api/AuthController.php`](../../../app/Http/Controllers/Api/AuthController.php), methods `login()`, `user()` and `logout()`.

## Get a token

```
POST /api/login
Accept: application/json
Content-Type: application/json
```

```json
{
  "email": "user@example.com",
  "password": "your-password",
  "device_name": "Pixel 9"
}
```

Answer `200`:

```json
{
  "token": "1|FAKE-TOKEN-ONLY-AN-EXAMPLE",
  "user": { "id": 1, "name": "Sam", "email": "user@example.com" }
}
```

What the server does:

1. It counts the request for the limit, and checks the fields.
2. It finds the user by email and compares the password with the hash (`Hash::check()`).
3. `createToken()` makes a random token, and saves only its hash in [`personal_access_tokens`](database.md#table-personal_access_tokens).
4. It answers with the token. This is the **only time** it can be read, so the app must save it.

## Send the token

Send these headers with every other request. Use the whole token, with the number and the `|`:

```
GET /api/user
Accept: application/json
Authorization: Bearer 1|FAKE-TOKEN-ONLY-AN-EXAMPLE
```

Answer `200`:

```json
{ "id": 1, "name": "Sam", "email": "user@example.com" }
```

The middleware `auth:sanctum` finds the token by its number, compares the hash, and sets the user. Then `$request->user()` in a controller is the owner of the token. The session cookie of the website does not work here.

With curl:

```bash
curl http://localhost:8000/api/user \
  -H "Accept: application/json" \
  -H "Authorization: Bearer 1|FAKE-TOKEN-ONLY-AN-EXAMPLE"
```

## Log out

`POST /api/logout` deletes only the token that you sent. Other phones stay logged in, and so does the website. The next request with the old token gets `401`.

## Fields

| Field | Type | Required | Meaning |
|---|---|---|---|
| `email` | text, a valid email | yes | the email of the account |
| `password` | text | yes | the password |
| `device_name` | text, max. 255 characters | yes | a name for this login. The app sends the model of the phone |
| `token` | text | answer | send it as `Bearer`. It does not expire |
| `user.id` | number | answer | number of the user |
| `user.name` | text | answer | name of the user |
| `user.email` | text | answer | email of the user |

These answers are not wrapped in `data`.

## Errors

| Code | When | `message` |
|---|---|---|
| `401` | no token, a wrong token, or a token that was logged out | `Unauthenticated.` |
| `422` | wrong password or unknown email | `Email or password is wrong.` |
| `422` | a field is missing or wrong | for example `The device name field is required.` |
| `429` | more than 5 logins in a minute from one IP address. **Right ones count too**, for all emails together | `Too Many Attempts.` |

- With `422`, `errors` holds the messages for each field:

  ```json
  {
    "message": "Email or password is wrong.",
    "errors": { "email": ["Email or password is wrong."] }
  }
  ```

- With `429`, the header `Retry-After` says how many seconds to wait. Only `/api/login` has this limit (`throttle:5,1` in [`routes/api.php`](../../../routes/api.php)). It is separate from the limit on the website.
- Errors are always JSON under `/api`, set in [`bootstrap/app.php`](../../../bootstrap/app.php).

## What the phone app does with it

- It keeps the token and the user in the secure storage of the phone.
- At start it calls `GET /api/user`. Only `401` logs you out. No internet or a server error does not.
- At log out it first forgets the token on the phone, then calls `POST /api/logout`. Without internet, the phone is logged out, but the token still exists on the server.
