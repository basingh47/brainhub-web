# Dashboard: UI

## Pages and windows

| Page or window | Address | View file |
|---|---|---|
| Dashboard ("Today" in the menu) | `/dashboard` | [`dashboard/index.blade.php`](../../../resources/views/dashboard/index.blade.php) |

It has no windows or popups. The top bar is the same on every page: see [shared layout](../authentication/ui.md#shared-layout).

## Dashboard

![Dashboard with the cards Today's tasks, Today's habits and Coming up](images/page.png)

| Part | Shows | A click does |
|---|---|---|
| Date | today, like "Thursday, 31 December" | nothing |
| Title | the greeting and your name: "Good morning, Demo" | nothing |
| 3 cards | side by side, each as high as its content | see below |

Each card has a coloured dot, a title and the link "See all →".

### Card "Today's tasks" (blue)

| Part | Shows | A click does |
|---|---|---|
| See all → | | opens the Tasks page |
| Count | "4 left · 2 done" | nothing |
| Bar | how much of today is done | nothing |
| List | the 3 newest open tasks, with the full text. Done tasks are not in the list | opens the Tasks page. The box is only a picture: it does **not** tick the task |

"4 left" counts all open tasks, also the ones that are not in the list.

### Card "Today's habits" (green)

| Part | Shows | A click does |
|---|---|---|
| See all → | | opens the Habits page |
| Count | "1 left · 1 done". A habit with ✗ is in neither number | nothing |
| Bar | habits done, out of all habits of today | nothing |
| List | **all** habits of today, in your own order | changes the habit, and the page opens again |

| Box | Means | After a click |
|---|---|---|
| empty | not done yet | ✓ |
| ✓ on green, name crossed out | done | ✗ |
| ✗ on red | not done, you set it yourself | empty |

One exception: a habit that is done, but no longer planned today after an edit, becomes empty and not ✗. It then leaves the card.

### Card "Coming up" (orange)

| Part | Shows | A click does |
|---|---|---|
| See all → | | opens the Day count page |
| List | the next 3 dates, nearest first: emoji (📅 if it has none), name, and the days left | nothing |

The days left are "Today" in a label, "1 day" or "10 days". It is always days, also when the date is set to weeks, months or years, because the card is small.

## States

| Card | When | Text |
|---|---|---|
| Today's tasks | no open task, and none done today | "Nothing to do yet. **Add a task**": opens the Tasks page |
| Today's tasks | all done | count and full bar, then "All done 🎉" in place of the list |
| Today's habits | no habits | "No habits yet. **Add a habit**": opens Manage habits with the form open |
| Today's habits | habits, but none for today | "No habits planned today." |
| Today's habits | all ✓ | "All done 🎉" **above** the list. The list stays, so you can correct a wrong click |
| Today's habits | the click was refused | a red message above the list, like "This day is over." See [logic.md](logic.md#special-cases) |
| Coming up | no date today or later | "No dates coming up. **Add a date**": opens the Day count page with the form open |

<details>
<summary>Nothing added yet</summary>

![Dashboard with 3 empty cards and the links Add a task, Add a habit and Add a date](images/empty.png)

</details>

<details>
<summary>Dark theme</summary>

![Dashboard in the dark theme](images/dark.png)

</details>

<details>
<summary>On a phone</summary>

Under 1024 px the cards are below each other: tasks, habits, coming up.

<img src="images/phone.png" alt="Dashboard on a phone, with the cards below each other" width="300">

</details>

## Shared parts

| Component | Used for |
|---|---|
| `<x-layout title="Today">` | the frame, see [authentication](../authentication/ui.md#shared-layout) |
| `<x-habit-click>` | the button around each habit. The Habits page uses the same one |
