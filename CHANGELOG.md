# BrainHub release notes

Newest release first. Versions are `0.x` until daily tasks, routine and countdown all work.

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
