# Authentication, next version: the plan

| | |
|---|---|
| Status | Draft |
| Created | 2027-01-01 |
| Platform | Website. The phone app keeps working and gets its own screens later |
| What to do | [TODO.md](TODO.md) |
| How it works now | [how-it-works/authentication/](../../../how-it-works/authentication/README.md) |

## Goal

Everyone can manage their own account on the website: create it, get back in after forgetting the password, and change their name and password. Until now, I had to do this with a command.

## Scope

**In:** create account, confirm the email, forgot password, profile page, app logins that end after 90 days

**Not now:** [Google login](../later/google-login.md), changing the email, deleting an account, profile picture, two-factor login, these screens in the phone app

## Decide first

| Question | This plan |
|---|---|
| Who can create an account? | **Anyone**, after confirming their email. This replaces "No public sign-up" in [decision 0004](https://github.com/basingh47/brainhub/blob/main/docs/decisions/0004-authentication-approach.md), so the hub needs a new decision |
| Who sends the emails on live? | [Resend](https://resend.com/docs/knowledge-base/what-is-resend-pricing), free for 100 emails a day |

**Other way for the first question:** ask for an invite code on the register page. It is one extra field and one environment variable, and keeps strangers out. Better if BrainHub stays for a few people.

## 1. Emails

Two emails: "confirm your email" and "new password". Laravel has both ready.

- **Live:** Resend needs DNS records for our domain in Cloudflare, the package `resend/resend-php`, and the variables `MAIL_MAILER`, `MAIL_FROM_ADDRESS` and `RESEND_API_KEY`. It works over HTTPS, so blocked mail ports on the host do not matter.
- **Local:** nothing to set up. `MAIL_MAILER=log` writes the email, with its link, to `storage/logs/laravel.log`.
- **No queue worker needed:** these emails are sent during the request.
- **Safe links:** allow only our own addresses with `trustHosts` in `bootstrap/app.php`. Otherwise someone can ask for a new password for me with a faked host name, and the link in my email goes to their site. [Laravel explains it here](https://laravel.com/docs/13.x/passwords).

## 2. Create account

| Login page, with two new links | Create account |
|---|---|
| ![Login page with the links Forgot password and Create account](new-ui/login.png) | ![Create account page](new-ui/register.png) |

| Check your email | On a phone, dark |
|---|---|
| ![Page that asks to check the email](new-ui/check-email.png) | <img src="new-ui/register-phone.png" alt="Create account on a phone" width="300"> |

```
Create account ─▶ logged in, but only sees "Check your email" ─click the link─▶ dashboard
```

- **Rules:** name, an email that has no account yet, password of at least 12 characters typed twice. The same rules as `user:create`.
- **Until the email is confirmed**, the website shows only "Check your email", and the app login says "Confirm your email first."
- **Limit:** a few new accounts and emails per minute for each visitor, because the free email plan is small.

> **Do not lock myself out:** accounts that exist now have an empty `email_verified_at`. The release needs a migration that marks them as confirmed, and `user:create` must do the same for new ones.

## 3. Forgot password

| Ask for a link | Choose a new password |
|---|---|
| ![Forgot password page](new-ui/forgot-password.png) | ![New password page](new-ui/new-password.png) |

- **The link** works once, for 60 minutes. Laravel saves only a hash of it, in the table `password_reset_tokens`, which exists already.
- **The same message for every email**, so nobody can find out here who has an account.
- **After saving, log out everywhere**, or someone with a stolen login stays in:

| Delete or change | Logs out |
|---|---|
| Tokens of this user | phones |
| Rows of this user in `sessions` | browsers |
| `remember_token` | "Remember me" cookies |

This also finishes the last open part of v1, a new password for an existing account.

## 4. Profile

![Profile page](new-ui/profile.png)

Opens with a click on my name in the top bar.

| Part | What it does |
|---|---|
| **About you** | change the name. The email is only shown: changing it needs a new confirmation |
| **Change password** | asks for the current one first. Logs out other browsers and all phones, not this browser |
| **Phones logged in** | the app logins, with the last use. "Log out" deletes the token of that phone |

## 5. App logins end after 90 days

- `expiration` in `config/sanctum.php`: 129600 minutes. It counts from the login, so it also works for tokens that exist now.
- **The app needs no change:** on a `401` it already goes back to the login page.
- **Old tokens:** delete this user's ended tokens at each app login. Sanctum's own cleanup command needs the scheduler, which is [not running on live](../../../setup/live/deployment.md).

## Routes

| Route | Page or action | Who |
|---|---|---|
| `GET`, `POST /register` | create account | logged out |
| `GET /email/verify`, `GET /email/verify/{id}/{hash}`, `POST /email/verification-notification` | check your email, the link, send again | logged in |
| `GET`, `POST /forgot-password` | ask for a link | logged out |
| `GET /reset-password/{token}`, `POST /reset-password` | choose a new password | logged out |
| `GET`, `PATCH /profile` | see the profile, change the name | logged in |
| `PUT /profile/password` | change the password | logged in |
| `DELETE /profile/phones/{id}` | log out one phone, only my own | logged in |

**Database:** no new tables or columns, only the migration that confirms existing accounts.

**API:** no new endpoints. Only `POST /api/login` gets one new error, a `422` that the app already shows.

**How to build it:** own controllers with Laravel's tools, like the login now. A starter kit or Fortify has all of this ready, but there is less to learn from it, and it would sit next to the login that exists.

## Risks

- **The free domain:** Resend may not accept a `dpdns.org` address, or the emails may land in spam. Test this before writing code.
- **Strangers can join:** everyone sees only their own data, but it uses the small free server. Add deleting an account before telling people about the site.
- **Limits per visitor** use the IP address. Check first that Laravel sees the real one on live: see "Known limitations" in the [feature doc](../../../how-it-works/authentication/README.md).

## Done when

- A new person creates an account on live, confirms the email and sees an empty dashboard
- I can set a new password from a link in my email, and my phone is logged out
- I can change my name and password, and log out one phone
- My account from before the release still works, on the website and in the app
