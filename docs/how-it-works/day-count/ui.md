# Day count: UI

Pictures use sample data. Today is 31 December 2026 in them.

## Pages and windows

| Page or window | Address | View file |
|---|---|---|
| Day count page | `/day-count` | [`index.blade.php`](../../../resources/views/day-count/index.blade.php), each date: [`card.blade.php`](../../../resources/views/day-count/card.blade.php) |
| New date window | `/day-count?add=1` | [`form.blade.php`](../../../resources/views/day-count/form.blade.php) |
| Edit date window | `/day-count?edit=5` (5 = the id) | the same file |
| Delete popup | no address, opens on the page | [`delete-popup.blade.php`](../../../resources/views/components/delete-popup.blade.php) |
| Card "Coming up" | `/dashboard` | [`dashboard/day-count.blade.php`](../../../resources/views/dashboard/day-count.blade.php) |

The link "Day count" in the top bar opens the page.

## Day count page

![Day count page with the Today banner, coming dates and days since](images/page.png)

From top to bottom:

| Part | Shows | A click does |
|---|---|---|
| Header | today's date ("Thursday, 31 December") and the title "Day count" | |
| "+ New date" | orange button | opens the New date window |
| Today banner | one orange banner for each "Days left" date that is today: "Today 🎉", emoji, name, and "🔁 every year" if it repeats | "Edit" and "Delete", always visible |
| "Coming up" | "Days left" dates after today, nearest first. The title is always there | see the card below |
| "Days since" | "Days since" dates, newest first. Hidden when there are none | see the card below |
| "Passed (1)" | "Days left" dates that are over, latest first. The number is how many. Hidden when there are none | opens or closes the list. It is closed when the page loads |

Cards stand in 1 column on a phone, 2 from 640 px and 3 from 1024 px.

### One card

| Part | Shows | A click does |
|---|---|---|
| Emoji | your emoji, or 📅 when it is empty | |
| "Edit" | with a mouse: only when you point at the card or reach it with the keyboard. On a touch screen: always | opens the Edit date window |
| "Delete" | the same | opens the delete popup |
| Count | big numbers with the unit: "1 month 6 days". A passed date ends with "ago": "5 days ago" | |
| Name | the name | |
| Date | the date it counts to: "Sat, 6 Feb 2027". A yearly date shows the **next** time and "· 🔁 yearly" | |

A "Days since" date of today stands under "Days since" with "0 days", not in the banner.

## New date and Edit date window

![Edit date window filled in with a trip](images/edit.png)

Both are the same window. "New date" is empty, "Edit date" is filled in.

| Field | Details | When new |
|---|---|---|
| "Days left" / "Days since" | two buttons, one is chosen | "Days left" |
| "Name" | required, at most 255 characters. The cursor starts here | empty |
| "Emoji" | optional text field, at most 32 characters | empty, 🎂 as a grey example |
| "Date" | required, the date picker of the browser. Edit shows the first date you typed, not the next yearly one | empty |
| "Show as" | "Days", "Weeks and days", "Months and days" or "Years, months and days" | "Days" |
| "Repeat every year" | checkbox. Hidden when "Days since" is chosen | not ticked |
| "Cancel" | closes the window without saving: a link to `/day-count` | |
| "Save" | saves, closes the window and shows a message | |

The window closes only with "Cancel" or "Save". Escape or a click next to it does nothing.

## Delete popup

![Popup asking to confirm the delete](images/delete.png)

Shows "Delete this date?" with the emoji and name. "Delete" deletes the date. "Cancel", Escape or a click next to the popup closes it.

## Card "Coming up" on the dashboard

| Part | Shows | A click does |
|---|---|---|
| "See all →" | | opens `/day-count` |
| Up to 3 rows | emoji (or 📅), name, and "Today" or the days: "1 day", "35 days" | nothing, only to read |

It always shows days, also when "Show as" is weeks, months or years, because the card is small. Pictures: [dashboard](../dashboard/README.md).

## States

**Messages after an action**, at the top right, gone after 5 seconds (they wait while the mouse is on them):

| After | Message |
|---|---|
| Add | "Date added." |
| Edit | "Date saved." |
| Delete | "Date deleted." |

**Empty**

| Where | Text |
|---|---|
| Page, nothing coming up | `No dates coming up. Click "+ New date" to add one.` Also when you have other dates, but none after today |
| Dashboard card | "No dates coming up." and the link "Add a date", which opens the New date window |

**Error:** the window stays open and keeps what you typed. The text is red, under the field. Name, emoji, date and "Show as" can show an error. A "Days since" date in the future gives `"Days since" needs today or a past date.` The other errors have Laravel's standard text. The browser itself stops an empty name or date before sending.

<details>
<summary>Picture: error under the date</summary>

![New date window with an error under the date](images/error.png)

</details>

**Phone:** one column, and "Edit" and "Delete" in the banner stand under each other.

<details>
<summary>Picture: on a phone</summary>

<img src="images/phone.png" alt="Day count page on a phone" width="300">

</details>

**Dark theme:** page, cards and windows become dark. The Today banner and the orange buttons keep their colours.

## Shared parts

| Component | Used for |
|---|---|
| [`layout`](../../../resources/views/components/layout.blade.php) | top bar, theme and the message after an action |
| [`window`](../../../resources/views/components/window.blade.php) | the frame of the add and edit window |
| [`delete-popup`](../../../resources/views/components/delete-popup.blade.php) | the delete popup |

The orange is `brand-day-count` (`#f59e0b`) in [`app.css`](../../../resources/css/app.css).
