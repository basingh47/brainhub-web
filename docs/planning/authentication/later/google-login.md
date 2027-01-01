# Google login: idea for later

Not planned for a release yet. First comes [the next version](../next-version/README.md): create account, forgot password and profile.

Written when only invited people could join. With a register page, decide again what happens with a Google account we do not know: refuse it, or create an account.

## How it works

```
Login page ─click─▶ Google: choose account ─▶ /auth/google/callback ─▶ invited? ─yes─▶ dashboard
                                                                          └──no──▶ login page + message
```

Inviting someone = creating their account with `user:create`, with the password left empty. No extra table is needed.

| Google sends | What happens |
|---|---|
| A Google ID we know | log in |
| A new Google ID, and a checked email that has an account without a Google ID | save the Google ID, log in |
| Anything else | no login, no new account: "This Google account has no access to BrainHub." |
| Cancelled at Google | back to the login page with a message |

**Table `users`:**

| Column | Change | Why |
|---|---|---|
| `google_id` | new, `string`, nullable, unique | recognises the same person, also when their email changes |
| `password` | becomes nullable | an invited person has no password. Laravel already refuses a password login without one |

**Routes**, only for logged-out visitors. The API does not change:

| Route | Does |
|---|---|
| `GET /auth/google` | sends the visitor to Google |
| `GET /auth/google/callback` | Google sends the visitor back here |

**Package:** [Laravel Socialite](https://laravel.com/docs/13.x/socialite), made by Laravel.

**Settings:** `GOOGLE_CLIENT_ID` and `GOOGLE_CLIENT_SECRET`. Names in `.env.example`, values only in `.env` and Northflank. Return addresses in the Google Cloud console, exactly the same letters:

| Where | Address |
|---|---|
| Local | `http://localhost:8000/auth/google/callback` |
| Live | `https://app.brainhub.dpdns.org/auth/google/callback` |

## Security rules

- **Recognise someone by `google_id`, not by email.** [Google says](https://developers.google.com/identity/openid-connect/openid-connect) the ID is never reused; an email can change.
- **Connect by email only once**, and only when Google says the email is checked (`email_verified`).
- **Keep Socialite's state check** (never `stateless()` here). It stops someone from sending me into a login that they started.
- **New session after login**, like the password login does.
- **Do not save Google's tokens.** They are not needed after the login.

## Risks

- **The free domain:** Google may not accept a `dpdns.org` address. Check this before writing code.
- **Backup address:** Google login does not work on the `code.run` address. Email and password do.
- **No app without a password:** someone who only uses Google cannot log in to the phone app yet. Give them a password if they need it.
- **Google is down, or I lose my Google account:** keep my own password.
