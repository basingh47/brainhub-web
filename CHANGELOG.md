# BrainHub release notes

Newest release first. Versions are `0.x` while the website is still in development.

## v0.5.0: better habits (2027-01-01)

Put your habits in your own order, set a cross yourself, and tick habits on the dashboard.

### New

- **Your own order:** move a habit up or down with ↑ and ↓ on the Manage habits page. The sheet and the dashboard use the same order
- **Set a cross:** click today for ✓, click again for ✗, and once more to make it empty
- **Dashboard:** click a habit in "Today's habits" to change it, without opening the Habits page
- **API for the phone app:** change the order, set a cross, and see which days can still be changed

### Changed

- **Locked days:** only today and yesterday can be changed. Before, every day of this week could be changed. On Monday you can still correct Sunday in the week before
- Locked days have a paler colour
- Habits are no longer sorted by name. They start in that order, and a new habit goes to the bottom

### Fixed

- A day added to a habit in the middle of the week no longer shows a cross for a day that was already over. New days count from today

### Not included yet

- Setting a cross and changing the order in the phone app: this needs an app update. Until then, app v0.2.0 hides a habit with a cross on its Today tab, and shows an error when you tap a locked day
- Reminders and subtasks for habits
- Resetting a forgotten password

### For developers

- Database: new columns `position`, `days_from` and `days_before` on `habits`, and `is_done` on `habit_ticks`. The migrations run when the container starts. Existing habits and ticks are kept
- No new environment variables are required
- 22 new tests, 161 in total
- How it works: [habits](docs/how-it-works/habits/README.md)

## v0.4.0: habits (2026-12-31)

Tick the things you do every week, and see what you missed. "Routine" is now called "Habits".

### New

- **Habits page:** a sheet for this week, Monday to Sunday. Click a box to tick it, click again to untick
- **Missed days:** a planned day without a tick becomes a cross by itself. You can still tick a day you forgot, until the week is over
- **Results:** "3/4" for each habit, a total for the week, and "All done today 🎉"
- **Old weeks:** look back at every week. They never change, also after you edit or delete a habit
- **Manage habits:** add, edit and delete habits, and choose their days
- **Dashboard:** a card with today's habits
- **API for the phone app:** habits, the weekly sheet, tick and untick

### Changed

- "Routine" is now "Habits" in the menu and on the login page
- The three cards on the dashboard have the same width

### Security

- Everyone only sees and changes their own habits

### Not included yet

- Habits in the phone app
- Subtasks, streaks and reminders for habits
- Resetting a forgotten password

### For developers

- Database: new tables `habits` and `habit_ticks`. The migrations run when the container starts
- No new environment variables are required
- 57 new tests, 139 in total
- How it works: [habits](docs/how-it-works/habits/README.md)

## v0.3.0: day count and dashboard (2026-12-30)

Count the days to a trip or a birthday, or since something started. The dashboard now shows your tasks and your next dates.

### New

- **Day count page:** add, edit and delete dates. "Days left" counts down to a date, "Days since" counts up from one
- **Every year:** birthdays and anniversaries move to the next year by themselves
- **Show as:** days, weeks, months or years
- **Today banner:** a date that is today stands at the top of the page
- **Dashboard:** your 3 newest open tasks and your next 3 dates
- **Edit a task:** fix a typo without adding the task again
- **Messages:** a short message after you add, save or delete something
- **API for the phone app:** day count, and editing the title of a task

### Changed

- The progress bar and "Completed today" only count tasks completed today. Older completed tasks are hidden, not deleted, on the website and in the API
- Deleting a task asks first
- Every page has the same width and header
- The empty Routine card is gone from the dashboard until that feature exists

### Security

- Everyone only sees and changes their own dates
- CommonMark and email-validator updated to fix known security problems

### Not included yet

- Day count, dashboard data and editing a task in the phone app
- Routine
- Resetting a forgotten password

### For developers

- Database: new table `day_counts`, new column `completed_at` on `tasks`. The migrations run when the container starts. Tasks that are already done get the time of their last change
- No new environment variables are required
- 66 new tests: tasks, day count, dashboard and API login
- How it works: [day count](docs/how-it-works/day-count/README.md), [dashboard](docs/how-it-works/dashboard/README.md), [daily tasks](docs/how-it-works/daily-tasks/README.md)

## v0.2.0: daily tasks (2026-12-28)

Your to-do list is here. Add tasks on the website and tick them off. The phone app can use the same tasks in a later app version.

### New

- **Tasks page:** add a task, tick it off, untick it or delete it. Newest tasks come first
- **Completed:** ticked tasks move to their own section, which you can open and close
- **Progress:** see how many tasks are left and done, with a progress bar
- **API for the phone app:** log in with a token and use the same tasks

### Changed

- The home page now opens your dashboard, or the login page when you are logged out

### Security

- Everyone only sees and changes their own tasks
- API login is limited to 5 requests per minute
- Carbon updated to 3.17.0, which fixes the security problems announced on 2026-12-26

### Not included yet

- Tasks on the dashboard card
- Undo after deleting a task: delete works straight away, without asking
- Dates and editing a task
- Login and tasks in the phone app
- Resetting a forgotten password

### For developers

- Two new tables, `tasks` and `personal_access_tokens`: the migrations run when the container starts
- No new environment variables are required
- New package: Laravel Sanctum
- How tasks work: [feature doc](docs/how-it-works/daily-tasks/README.md)

## v0.1.0: login and dashboard (2026-12-16)

The first release of the BrainHub website. You can log in and open your own dashboard. Daily tasks come next.

### New

- **Login** with email and password, with "Remember me" to stay logged in on your own device
- **Dashboard:** a greeting, today's date, and a place for your tasks, routine and upcoming dates. These cards are still empty
- **Light and dark theme:** choose light, dark or the same as your device. Your choice is remembered in the browser
- **Works on phone and computer:** every page fits small and large screens

### Security

- Passwords are stored as hashes, never as readable text
- Login pauses for up to a minute after 5 wrong passwords
- No public sign-up: accounts are created by the owner
- Symfony updated to 7.4.27, which fixes the security problems announced on 2026-12-16

### Not included yet

- Daily tasks, routine and countdown
- Login in the phone app
- Resetting a forgotten password
- A login link on the home page: open `/login` directly

### For developers

- Create an account: `php artisan user:create`
- No new environment variables are required
- Built with Laravel 13, PHP 8.3, MySQL and Tailwind CSS 4
- Every pull request runs code style, static analysis, tests and a security audit
- Errors on the live site are reported to Sentry
- How login works: [feature doc](docs/how-it-works/authentication/README.md)
