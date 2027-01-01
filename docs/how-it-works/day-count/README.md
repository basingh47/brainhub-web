# Feature: day count

| | |
|---|---|
| Status | Live: website, API, [dashboard card](../dashboard/README.md) and phone app |
| Next | [plan for the next version](../../planning/day-count/next-version/README.md) |
| Last checked against the code | 2027-01-01 |

| Doc | Answers |
|---|---|
| [ui.md](ui.md) | What is on the screen, and what does each button do? |
| [logic.md](logic.md) | What are the rules, and how are the days counted? |
| [database.md](database.md) | Which table and columns does it use? |
| [api.md](api.md) | Which API endpoints does the phone app use? |

## What you can do

Count the days to or from a date. Everyone sees only their own dates.

| Type | Counts | Example |
|---|---|---|
| **Days left** | down to something coming; can repeat every year | a trip, a birthday |
| **Days since** | up from something that happened | started the gym |

| To | Do this |
|---|---|
| Add a date | click "+ New date", fill in the window, click "Save" |
| Edit a date | click "Edit" on its card |
| Delete a date | click "Delete" on its card, then "Delete" in the popup |
| See weeks, months or years instead of days | choose it under "Show as" in the window |
| Count to the same day every year | choose "Days left" and tick "Repeat every year" |
| See dates that are over | click "Passed" at the bottom of the page |

![Day count page with the Today banner, coming dates and days since](images/page.png)

## Files

| File | Job |
|---|---|
| [`routes/web.php`](../../../routes/web.php) | addresses of the website, name `day-count.*`, login needed |
| [`routes/api.php`](../../../routes/api.php) | addresses of the API, name `api.day-counts.*`, token needed |
| [`DayCount.php`](../../../app/Models/DayCount.php) | the model: one date and **all the counting** |
| [`User.php`](../../../app/Models/User.php) | `dayCounts()`: the dates of one user |
| [`DayCountController.php`](../../../app/Http/Controllers/DayCountController.php) | the website: groups, order, add, edit, delete |
| [`Api/DayCountController.php`](../../../app/Http/Controllers/Api/DayCountController.php) | the same for the API, answers JSON |
| [`DayCountRequest.php`](../../../app/Http/Requests/DayCountRequest.php) | which data is allowed, the same for add and edit, website and API |
| [`DayCountPolicy.php`](../../../app/Policies/DayCountPolicy.php) | only the owner may edit or delete |
| [`DayCountResource.php`](../../../app/Http/Resources/DayCountResource.php) | the fields the app gets |
| [`day-count/index.blade.php`](../../../resources/views/day-count/index.blade.php) | the page |
| [`day-count/card.blade.php`](../../../resources/views/day-count/card.blade.php) | one date |
| [`day-count/form.blade.php`](../../../resources/views/day-count/form.blade.php) | the add and edit window |
| [`dashboard/day-count.blade.php`](../../../resources/views/dashboard/day-count.blade.php) | the card "Coming up" on the dashboard |
| [`create_day_counts_table`](../../../database/migrations/2026_12_29_065932_create_day_counts_table.php), [`add_format_to_day_counts_table`](../../../database/migrations/2026_12_29_111836_add_format_to_day_counts_table.php) | make the table |
| [`DayCountFactory.php`](../../../database/factories/DayCountFactory.php) | sample dates for tests |

## Connected to

| Feature | How |
|---|---|
| [Dashboard](../dashboard/README.md) | [`DashboardController`](../../../app/Http/Controllers/DashboardController.php) reads the next 3 dates through `User::dayCounts()` and `DayCount::days`. See [logic.md](logic.md#what-happens-when-you-open-the-dashboard) |
| [Authentication](../authentication/README.md) | the website needs a login, the API a token |
| Phone app (`brainhub-app`) | uses the [API](api.md) for its Day count tab and the "Coming up" card on its Today tab |

## Tests

```bash
./vendor/bin/sail artisan test tests/Feature/DayCount
```

| Test | Checks |
|---|---|
| [`DayCountCountingTest.php`](../../../tests/Feature/DayCount/DayCountCountingTest.php) | the counting: left, since, today, passed, yearly, 29 February, each format, no zeros, the date in India |
| [`DayCountPageTest.php`](../../../tests/Feature/DayCount/DayCountPageTest.php) | the website: groups and order, add, edit, delete, required fields, "Days since" not in the future, only "Days left" repeats |
| [`DayCountApiTest.php`](../../../tests/Feature/DayCount/DayCountApiTest.php) | the API: list, add, edit, delete, required fields |
| [`DashboardTest.php`](../../../tests/Feature/Dashboard/DashboardTest.php) | the card "Coming up": the next 3 dates, only my own, empty |

The page and API tests also check another user's date (`403`) and no login. All these tests set "today" to 30 December 2026 with `travelTo()`, so they give the same result on any day.

## Known limitations

- A deleted date cannot be brought back on the website: there is no undo or trash.
- The website has no search and no pages: all your dates load at once.
- An open page does not change at midnight. Load it again to see the new count.
