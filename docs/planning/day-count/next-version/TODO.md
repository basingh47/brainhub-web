# Day count, next version: to do

Design: [README.md](README.md). Each step is its own pull request. The website goes live before the app.

## 1. Database and API

- [ ] Migration: colour, pin and reminder columns. Existing dates become amber, not pinned, no reminder
- [ ] The new fields in the API, all optional, so app v0.3.0 keeps working
- [ ] "Up to 3 pins" rule
- [ ] Preview endpoint
- [ ] Tests: an old request changes none of the new fields, wrong colour, 4th pin, pins of another user do not count, reminder without a time

## 2. Website

- [ ] Form: live preview, 8 colours, "Pin to top"
- [ ] Page: pinned dates at the top, coloured numbers, 🔔 for a reminder
- [ ] Dashboard card: coloured numbers
- [ ] Tests: pin and unpin, a pinned date shows once, saving keeps the reminder

## 3. Release of the website

- [ ] `how-it-works/day-count/` and `how-it-works/dashboard/` with new screenshots, API list in the hub, `CHANGELOG.md`

## 4. Phone app

- [ ] The list is in `docs/planning/day-count/next-version/TODO.md` of `brainhub-app`

## 5. At the end

- [ ] Delete this folder: the feature doc now describes it
