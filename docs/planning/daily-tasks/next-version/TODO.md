# Daily tasks, next version: to do

Why and how: [README.md](README.md). Each step is its own pull request.

## 1. Today and earlier days (website)

- [ ] `is_from_earlier` on the `Task` model, two sections on the page
- [ ] Completed tasks stay in place, crossed out. Remove "Completed today"
- [ ] Tests: created today, yesterday, 01:00 at night in India, completed today and yesterday, no empty section

## 2. Own order (website and API)

- [ ] Migration with `position`, existing tasks keep their order
- [ ] ↑ and ↓, `PUT /tasks/order` for the website and the API, dashboard card in the same order
- [ ] Tests: move up and down, new task at the bottom, wrong or missing ids, another user's task

## 3. Reminder time (website and API)

- [ ] Column `reminder_time`, in the add box and the edit window, 🔔 on the task
- [ ] Tests: wrong time, remove a reminder, a tick does not change the reminder, a request without the field

## 4. Release of the website

- [ ] Check that app v0.3.0 still works
- [ ] `how-it-works/daily-tasks/` and `how-it-works/dashboard/` with new screenshots, API list in the hub, `CHANGELOG.md`

## 5. Phone app

- [ ] Sections, crossed out in place, own order
- [ ] Try on a real phone first: does a reminder arrive with the app closed, and after a restart?
- [ ] Reminder: permission, every day until done, cancel after a tick, a delete and logging out

## 6. At the end

- [ ] Delete this folder: the feature doc now describes it
