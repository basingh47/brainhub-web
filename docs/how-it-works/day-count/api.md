# Day count: API

Token needed, see [API login](../authentication/api.md). Code: [`Api/DayCountController.php`](../../../app/Http/Controllers/Api/DayCountController.php).

| Endpoint | Body | Answer |
|---|---|---|
| `GET /api/day-counts` | | `200`, all your dates in `data`. **Not sorted and not grouped**: the app does that |
| `POST /api/day-counts` | the fields below | `201`, the new date in `data` |
| `PATCH /api/day-counts/{id}` | **all** fields, not only the changed one | `200`, the date in `data` |
| `DELETE /api/day-counts/{id}` | | `204`, empty |

`PUT` does the same as `PATCH`. There is no endpoint for one single date.

## Fields

Sent and answered. The rules are in [`DayCountRequest`](../../../app/Http/Requests/DayCountRequest.php):

| Field | Type | Required | Meaning |
|---|---|---|---|
| `name` | text, at most 255 | yes | what it is |
| `emoji` | text, at most 32, or `null` | no | picture on the card |
| `type` | `left` or `since` | yes | count down or up |
| `format` | `days`, `weeks`, `months` or `years` | yes | how to show the count |
| `date` | text like `2027-02-05` | yes | the chosen date. For `since`: today or earlier |
| `repeats_yearly` | `true` or `false` | no | every year. Always `false` for `since` |

Left out in a `PATCH`: `repeats_yearly` becomes `false`, `emoji` keeps its old value. Send `null` to remove the emoji.

Only answered, calculated by the server ([`DayCountResource`](../../../app/Http/Resources/DayCountResource.php)):

| Field | Type | Meaning |
|---|---|---|
| `id` | number | the id for `PATCH` and `DELETE` |
| `next_date` | text like `2027-02-05` | the date it counts to. Differs from `date` only when it repeats |
| `days` | whole number | days left or since, `0` = today, less than 0 = passed |
| `count_parts` | object | the count in the chosen `format`, without zeros and never negative. Units: `year`, `month`, `week`, `day` |

How these are counted: [logic.md](logic.md#how-the-counting-works).

## Example

`POST /api/day-counts` on 1 January 2027:

```json
{
  "name": "Goa trip",
  "emoji": "✈️",
  "type": "left",
  "format": "months",
  "date": "2027-02-05",
  "repeats_yearly": false
}
```

Answer `201`:

```json
{
  "data": {
    "id": 15,
    "name": "Goa trip",
    "emoji": "✈️",
    "date": "2027-02-05",
    "type": "left",
    "format": "months",
    "repeats_yearly": false,
    "next_date": "2027-02-05",
    "days": 35,
    "count_parts": { "month": 1, "day": 4 }
  }
}
```

## Errors

| Code | When |
|---|---|
| `401` | no token, or a wrong one |
| `403` | the date belongs to another user |
| `404` | the date does not exist or is deleted |
| `422` | a field is wrong. `errors` in the answer has the text for each field |

With wrong fields **and** another user's date, the answer is `422`: the fields are checked first.
