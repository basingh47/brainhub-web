# Day count: logic

All counting is in [`app/Models/DayCount.php`](../../../app/Models/DayCount.php). The database holds only the date you chose, never the count.

## Rules

| Rule | Where in the code |
|---|---|
| "Today" is the date in India, not UTC | `DayCount::today()`, setting `display_timezone` in [`config/app.php`](../../../config/app.php) |
| A yearly date moves to the next time it comes, but never before its first date | `DayCount::nextDate()` |
| A yearly 29 February becomes 28 February in years without one | `DayCount::nextDate()` |
| Less than 0 days means passed. A yearly date never passes | `DayCount::days()` |
| Months and years are real calendar months, not 30 days | `DayCount::countParts()` |
| Zeros are left out: "5 weeks", not "5 weeks 0 days" | `DayCount::countParts()` |
| "Days since" needs today or a past date. "Days left" may be any date | [`DayCountRequest::rules()`](../../../app/Http/Requests/DayCountRequest.php) |
| "Days since" never repeats: the tick is changed to "no" | `DayCountRequest::prepareForValidation()` |
| You see only your own dates | `User::dayCounts()` in both controllers |
| Only the owner can edit or delete | [`DayCountPolicy`](../../../app/Policies/DayCountPolicy.php), called with `Gate::authorize()` |

The limits of each field are in [api.md](api.md#fields): website and API use the same request class.

## How the counting works

In all examples today is **1 January 2027**, if nothing else is written.

### 1. `next_date`: the date we count to

Not yearly: always the date itself. Yearly:

1. Is the first date today or later? Then use it.
2. If not, move the date to this year.
3. Is that already over? Then take next year.

| Date | Yearly | Today | `next_date` | Why |
|---|---|---|---|---|
| 5 Feb 2027 | no | 1 Jan 2027 | 5 Feb 2027 | the date itself |
| 10 Jan 2000 | yes | 1 Jan 2027 | 10 Jan 2027 | still to come this year |
| 10 Jan 2000 | yes | 10 Jan 2027 | 10 Jan 2027 | today counts as "not over" |
| 10 Jan 2000 | yes | 11 Jan 2027 | 10 Jan 2028 | over this year |
| 1 May 2028 | yes | 1 Jan 2027 | 1 May 2028 | a wedding in 2028 does not start in 2027 |

**29 February**, yearly, first date 29 Feb 2024:

| Today | `next_date` |
|---|---|
| 1 Jan 2027 | 28 Feb 2027 |
| 28 Feb 2027 | 28 Feb 2027, so it is in the Today banner |
| 1 Mar 2027 | 29 Feb 2028, because 2028 has this day |

`addYearsNoOverflow()` does this. Plain `addYears()` would give 1 March.

### 2. `days`: one number

| Type | Counts | Example | `days` |
|---|---|---|---|
| `left` | from today to `next_date` | 5 Feb 2027 | 35 |
| `left` | the same | 1 Jan 2027 | 0 = today |
| `left` | the same | 25 Dec 2026 | -7 = passed |
| `since` | from the date to today | 18 Aug 2025 | 501 |

### 3. `countParts()`: the count in the chosen format

It gives a list of units and numbers, like `['month' => 1, 'day' => 4]`. The card adds the "s" for more than one.

| `format` | How | 5 Feb 2028 (400 days) |
|---|---|---|
| `days` | all days | 400 days |
| `weeks` | days divided by 7, and the rest | 57 weeks 1 day |
| `months` | whole calendar months, and the days left over | 13 months 4 days |
| `years` | whole years, months and days | 1 year 1 month 4 days |

More examples:

| Date | Format | Shows | Why |
|---|---|---|---|
| 5 Feb 2027 | `weeks` | 5 weeks | 35 days, the 0 days are left out |
| 5 Feb 2027 | `years` | 1 month 4 days | the 0 years are left out |
| 1 Feb 2027 | `months` | 1 month | January has 31 days, still one month |
| 18 Aug 2025, `since` | `years` | 1 year 4 months 14 days | |
| 1 Jan 2027 | any | 0 days | everything is zero, so one zero stays |

**Passed dates:** `countParts()` has no minus. It uses the number without the sign and always counts from the earlier to the later date. 25 December 2026 has `days` = -7 and `countParts()` = `['day' => 7]`. The card sees that `days` is less than 0 and adds "ago": "7 days ago".

## What happens when you open the page

1. `GET /day-count` goes to [`DayCountController::index()`](../../../app/Http/Controllers/DayCountController.php). Without login you go to `/login`.
2. It loads all your dates with one query.
3. It reads `days` of each date and makes the groups:

| Group | Which dates | Order |
|---|---|---|
| Today | `left`, `days` = 0 | as the database gives them |
| Coming up | `left`, `days` more than 0 | nearest first |
| Days since | `since` | fewest days first |
| Passed | `left`, `days` less than 0 | latest first |

4. With `?add` it shows the empty window, with `?edit=5` the window of date 5.
5. The cards call `countParts()` to show the count.

## What happens when you open the dashboard

[`DashboardController`](../../../app/Http/Controllers/DashboardController.php) uses dates only for the card "Coming up":

1. It loads your `left` dates.
2. It keeps those with `days` 0 or more, so today is included.
3. It sorts by `days` and takes the first 3.

It filters in PHP, not in SQL, because `days` is not a column. "Days since" and passed dates are never on the dashboard. The card shows `days`, not `countParts()`.

## What happens when you save a date

1. "Save" sends `POST /day-count` (new) or `PATCH /day-count/5` (edit).
2. `DayCountRequest::prepareForValidation()` sets `repeats_yearly` to true or false.
3. `DayCountRequest::rules()` checks the fields. When something is wrong, you go back to the same address, so the window is still open. `old()` fills in what you typed.
4. Edit only: the policy checks that the date is yours. If not: `403`.
5. The controller saves the row, goes to `/day-count` and shows "Date added." or "Date saved."

## What happens when you delete a date

1. "Delete" on the card opens the popup. Nothing is sent yet.
2. "Delete" in the popup sends `DELETE /day-count/5`.
3. The policy checks that the date is yours. If not: `403`.
4. `DayCountController::destroy()` does a soft delete, goes to `/day-count` and shows "Date deleted." What soft delete means: [database.md](database.md).

The API does the same steps and answers JSON, see [api.md](api.md).

## Special cases

| Case | What happens |
|---|---|
| Midnight in India | the next time a page loads, all counts are one day further. Nothing runs at night |
| Evening in UTC | 20:00 UTC on 30 December is already 31 December in India, so 31 December is "today" |
| "Days left" with a past date, not yearly | allowed, goes directly to "Passed" |
| "Days since" with "Repeat every year" still ticked | saved as not repeating, no error |
| Double click on "Save" of a new date | can save it twice: names do not have to be unique |
| `?edit=` with another user's id, or an id that does not exist | the page opens without the window |
| Edit or delete another user's date | `403` |
| Edit or delete a date that is already deleted | `404` |

## Why it works this way

- **The count is never saved.** It is calculated each time, so it is right every morning and no night job is needed.
- **Groups are made in PHP.** The database does not know `days`. This is fine for the few dates of one person.
- **No JavaScript in this feature.** The address opens the window, so it is still open after an error. The popup uses the HTML `popover` attribute. CSS hides the repeat checkbox and the message.
- **The card of a yearly date shows `next_date`,** but the database keeps the first date. Edit shows the first date again.

## Be careful

- Use `DayCount::today()` for counting, not `now()` or `today()` of Laravel: those are UTC and wrong between 00:00 and 05:30 in India.
- `next_date` has `withoutObjectCaching()`. Without it, Laravel keeps the first answer of the object, also when "today" changes. The tests with `travelTo()` need this.
- `countParts()` uses `next_date` for both types. This is right for `since` only because `since` never repeats. Code that saves rows without `DayCountRequest` must keep that rule.
- The groups need `days` to be a whole number, so keep the `(int)`: Carbon gives a decimal number.
- The app groups by `days` and shows `count_parts`. Do not rename them in `DayCountResource`.
