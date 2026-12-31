# Must do

Things to build or fix later. Tick an item when it is done and merged.

- [ ] **Send only slow requests to Sentry**

## Send only slow requests to Sentry

Added on 2026-12-31.

- **Why:** see which website and API requests are slow on live. Sentry can record every request, but with more visitors that uses up the free limit (5 million spans a month). A lower sample rate does not help: it picks requests at random, not the slow ones.
- **Goal:** requests of 0.5 seconds or more are sent, faster ones are thrown away. Errors are always sent, as now.

Steps:

1. Add a small class, for example `app/Monitoring/KeepSlowRequests.php`. It gets each recorded request and returns it (send) or `null` (throw away).
2. Add `config/sentry.php` with only `'before_send_transaction' => [KeepSlowRequests::class, 'check']`. Use a class, not a function in the config: live runs `config:cache`, and that fails with a function.
3. Add a test: a slow request is sent, a fast one is not.
4. Update `docs/setup/live/monitoring.md` and `deployment.md`.
5. Deploy first. Then set `SENTRY_TRACES_SAMPLE_RATE` to `1.0` in the Northflank runtime variables and restart. In the other order, every request is sent until the deploy.
