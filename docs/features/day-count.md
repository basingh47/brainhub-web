# Feature: day count

| | |
|---|---|
| Status | In progress: website page, API and [dashboard card](dashboard.md) work; app screen to do |
| Plan | [design](../planning/day-count/README.md); full plan in `docs/planning/day-count/v1/plan.md` in the BrainHub hub repo |
| Last updated | 2026-12-30 |

## What it does

Counts the days to or from a date. **Days left** counts down to something coming (a trip, a birthday) and can repeat every year. **Days since** counts up from something that happened (started the gym). The nearest dates come first, and dates that are over move to "Passed". Each user only sees their own dates.

## Screenshots

Sample data, taken on 2026-12-30.

### The page

![Day count page with the Today banner, coming dates and days since](images/day-count/page.png)

### Add and edit

The same window for both. Edit opens it filled in.

![Edit window filled in with the Goa trip](images/day-count/edit.png)

### Error message

The window stays open and keeps what was typed.

![New date window with an error under the date](images/day-count/error.png)

### Delete

![Popup asking to confirm the delete](images/day-count/delete.png)

### On a phone

<img src="images/day-count/phone.png" alt="Day count page on a phone" width="300">

## How it works

### Website (login needed)

| Route | Goes to |
|---|---|
| `GET /day-count` | `DayCountController@index`: the page |
| `GET /day-count?add=1` | the same page with an empty window |
| `GET /day-count?edit={id}` | the same page with the window filled in |
| `POST /day-count` | `DayCountController@store`: add |
| `PATCH /day-count/{id}` | `DayCountController@update`: edit |
| `DELETE /day-count/{id}` | `DayCountController@destroy` |

### API (token needed)

Get a token first: see [authentication.md](authentication.md#api-login).

| Route | Body | Answer |
|---|---|---|
| `GET /api/day-counts` | | `200`, list of dates in `data`, not sorted by days |
| `POST /api/day-counts` | all fields | `201`, the date |
| `PATCH /api/day-counts/{id}` | all fields, not only the changed one | `200`, the date |
| `DELETE /api/day-counts/{id}` | | `204`, empty |

**Fields to send:** `name`, `type` (`left` or `since`), `format` (`days`, `weeks`, `months` or `years`), `date` (`2027-02-05`), and optional `emoji` and `repeats_yearly`.

One date in the answer (`DayCountResource`):

```json
{
  "id": 15,
  "name": "Goa trip",
  "emoji": "✈️",
  "date": "2027-02-05",
  "type": "left",
  "format": "months",
  "repeats_yearly": false,
  "next_date": "2027-02-05",
  "days": 37,
  "count_parts": { "month": 1, "day": 6 }
}
```

Errors: `401` without a token, `403` for another user's date, `422` when a field is wrong.

### Both

- **Table:** `day_counts` (`user_id`, `name`, `emoji`, `date`, `type`, `format`, `repeats_yearly`, timestamps, `deleted_at`).
- **Counting:** `next_date` and `days` are calculated in the `DayCount` model and not stored. "Today" is the date in `config('app.display_timezone')`, not UTC.
- **Show as:** `format` is `days` (default), `weeks`, `months` or `years`. `DayCount::countParts()` turns the count into parts, like 1 month 7 days, with real calendar months and without zeros.
- **Yearly dates:** move to the next time they come, but never before their first date. 29 February becomes 28 February in other years.
- **Rules:** `DayCountRequest`, the same for add and edit. "Days since" needs today or a past date, and never repeats.
- **Add and edit window:** opened by the address, so it is still open after an error. No JavaScript.
- **Delete popup:** the HTML `popover` attribute, one per card and per Today banner. No JavaScript.
- **Success message:** "Date added.", "Date saved." or "Date deleted.", sent with `->with('success', ...)` and shown once by the layout at the top right, just below the menu, so any page can use it. It goes away after 5 seconds, with CSS only.
- **Delete:** a soft delete. The row stays in the database with a date in `deleted_at` and is hidden everywhere.
- **Views:** `resources/views/day-count/`: `index` (page), `card` (one date), `form` (the window). Shared with other features: `components/delete-popup` and `components/window`.

## Configuration

None.

## Permissions

Logged-in users only. `DayCountPolicy` allows editing and deleting only by the owner; the page only loads the user's own dates.

## Tests

In `tests/Feature/DayCount/`:

- `DayCountCountingTest`: days left and since, today, passed, yearly, 29 February, each format, today's date in India.
- `DayCountPageTest` (website) and `DayCountApiTest` (API): add, required fields, only own dates in the list, edit, delete, another user's date (403) and logged out. The page test also checks the groups and their order, no future date for "Days since", and that only "Days left" repeats.

The tests set "today" to 30 December 2026 with `travelTo()`, so they give the same result on any day. Run them with `./vendor/bin/sail artisan test tests/Feature/DayCount`.

## Known limitations

- No app screen yet.
