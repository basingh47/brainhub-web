# Authentication, next version: to do

Why and how: [README.md](README.md). Each step is its own pull request.

## 1. Emails

- [ ] Decide: anyone, or only with an invite code. Write the new decision in the hub
- [ ] Resend account and DNS records. Does it accept our domain, and does a test email arrive, not in spam?
- [ ] `trustHosts` for our own addresses, including the health check `/up`

## 2. Forgot password

- [ ] Both pages, and the link on the login page
- [ ] Log out everywhere after a new password
- [ ] Tests: link works once, old link fails, same message for an unknown email, old password and old token fail, other users stay logged in

## 3. Create account

- [ ] Migration: confirm the accounts that exist. `user:create` makes confirmed accounts
- [ ] Register page, "Check your email" page, and the link on the login page
- [ ] App login refuses an email that is not confirmed
- [ ] Tests: every form rule, no dashboard before confirming, a wrong link fails, too many tries, accounts from before still work
- [ ] Change the old test that says there is no `/register` page

## 4. Profile

- [ ] Page with name, password and phones; my name in the top bar opens it
- [ ] Tests: wrong current password, other devices logged out, this browser stays logged in, another user's phone cannot be logged out

## 5. App logins end after 90 days

- [ ] Set the 90 days, clean up ended tokens at login
- [ ] Tests: works on day 89, `401` on day 91, cleaning up keeps tokens that still work

## 6. Release

- [ ] Email variables in Northflank **before** the deploy
- [ ] `how-it-works/authentication/` with new screenshots, a feature doc for the profile, `deployment.md`, `CHANGELOG.md`
- [ ] On live: create an account, forgot password, and my old account in the app
- [ ] Delete this folder: the feature docs now describe it
