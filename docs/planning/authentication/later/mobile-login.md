# Mobile number and code login: idea for later

Not planned for a release yet. Possible after [the next version](../next-version/README.md) (create account, forgot password, profile). Prices checked on 2027-01-01: check them again before building.

## The idea

1. Log in with a mobile number and a code by SMS
2. Verify the email **and** the mobile number of a user

## Is it free?

| | Free? | Details |
|---|---|---|
| Email | Yes | [Resend](https://resend.com/docs/knowledge-base/what-is-resend-pricing): 100 emails a day. Verifying the email is already in the next version |
| SMS with Firebase | The first 10 SMS a day | then [$0.07 for each SMS to India](https://cloud.google.com/identity-platform/pricing). Needs a [billing account](https://firebase.google.com/pricing) |
| SMS with an Indian service | No | about ₹0.12 to ₹0.40 for each SMS (prices from sellers). Under our own name also [DLT registration](https://www.fast2sms.com/dlt-registration): about ₹5,900, meant for businesses |

## Suggested order

1. **Code by email:** log in with a 6-digit code instead of a password. Free, and uses the email setup of the next version.
2. **[Google login](google-login.md):** also free.
3. **Mobile number:** only when it is really needed, and only for accounts with a confirmed email.

To learn it without paying: build it locally and write the code to the log file instead of sending an SMS.

## Verified badge on the profile

A badge next to each field, not one for the whole profile, so I see what is missing:

```
Email     demo@example.com     ✓ Verified
Mobile    +91 98••• ••210      Not verified   [ Verify ]
```

| Field | Verified when | Column in `users` |
|---|---|---|
| Email | the link in the email was clicked | `email_verified_at` (exists) |
| Mobile | the code from the SMS was correct | `phone` (unique) and `phone_verified_at` (new) |

- **Save the date, not yes or no:** empty means not verified, and the date says since when.
- **A new email or number** is not verified: empty the date, and the badge goes away.
- **Only a verified number** can be used to log in.
- **Not in the next version:** there, everyone who can open the profile has a confirmed email, so the badge would always be the same.

## Rules for every code, by email or SMS

- Works once, and only for a few minutes
- Only a few wrong tries, then a new code is needed
- Save a hash of the code, not the code
- Limit how many codes one visitor, one email or number, and the whole site can ask for

## Risks of SMS

- **SMS pumping:** bots ask for thousands of codes and I pay for each one. A budget alert only warns, it does not stop the sending.
- **Numbers change owner:** a new owner of an old number could get into the account. Never use the number as the only way in.

## Decide before planning

- [ ] Is mobile login really needed, or is a code by email enough?
- [ ] Who pays for the SMS, and what is the most it may cost in a month?
