# BrainHub release notes

Newest release first. Versions are `0.x` until daily tasks, routine and countdown all work.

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
- How tasks work: [docs/features/daily-tasks.md](docs/features/daily-tasks.md)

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
- How login works: [docs/features/authentication.md](docs/features/authentication.md)
