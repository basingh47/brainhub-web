# Habits: UI

There is no JavaScript in this feature: every click is a link or a form, and the page loads again. What happens after a click is in [logic.md](logic.md).

## Pages and windows

| Page or window | Address | View file |
|---|---|---|
| Habits (the sheet) | `/habits` | [`index.blade.php`](../../../resources/views/habits/index.blade.php), each box: [`box.blade.php`](../../../resources/views/habits/box.blade.php) |
| The sheet of an old week | `/habits?week=2026-12-21`, any date of that week | the same |
| Manage habits | `/habits/manage` | [`manage.blade.php`](../../../resources/views/habits/manage.blade.php) |
| New habit window | `/habits/manage?add=1` | [`form.blade.php`](../../../resources/views/habits/form.blade.php) |
| Edit habit window | `/habits/manage?edit=2` (the id) | the same |
| Delete popup | no own address, opens on Manage habits | [`delete-popup.blade.php`](../../../resources/views/components/delete-popup.blade.php) |
| Card "Today's habits" | `/dashboard` | [`dashboard/habits.blade.php`](../../../resources/views/dashboard/habits.blade.php) |

## Habits (the sheet)

![Habits sheet for this week](images/page.png)

| Part | Shows | A click does |
|---|---|---|
| Date and title | today, like "Friday, 1 January", and "Habits" | |
| **Manage habits** | button | opens Manage habits |
| ‹ | grey when there is no older week with a habit | goes to the week before |
| Week | "28 Dec – 3 Jan", or "21 – 27 Dec" when both days are in the same month | |
| › | grey in the current week | goes to the next week |
| **This week** | only in an old week | goes to the current week |
| "8 of 13 done" and the green bar | done / planned until today, for all habits together | |
| Day row | Mon to Sun with the day number. Today is green | |
| Habit row | the name, 7 boxes, and "4/5" under **Result**: done / planned until today. "–" when nothing was planned until today | a box: see below |
| Legend | "✓ done", "✗ missed", "– not planned". In the current week also "Click today or yesterday to change it. Older days are locked." | |

### The boxes

"State" is the name in the code. [How a box gets its state](logic.md#how-a-box-gets-its-state).

| Box | State | Meaning | Can be clicked |
|---|---|---|---|
| ✓ on green | `done` | done | today and yesterday |
| green border, empty | `open` | today, no answer yet | yes |
| ✗ on red | `missed` | not done | today and yesterday |
| dashed border, empty | `future` | still to come | no |
| – | `off` | not planned | no |

- **Paler** = a day before today that cannot be clicked. That is every day before yesterday, and also a "–" of yesterday.
- **Order of the clicks.** Today: empty → ✓ → ✗ → empty. Yesterday: ✓ ↔ ✗, because yesterday without an answer is already ✗.
- **For screen readers** each box has a text, like "Gym, Monday 28 December: done". The last word is "done", "not done yet", "missed" ("not done" when it is today), "still to come" or "not planned".

## Manage habits

![List of habits with the buttons up, down, Edit and Delete](images/manage.png)

| Part | Shows | A click does |
|---|---|---|
| ‹ Back to sheet | link | opens the sheet of this week |
| **+ New habit** | button | opens the New habit window |
| Habit | the name, and "Every day" or the days like "Mon, Wed, Fri" | |
| ↑ ↓ | grey for the first ↑ and the last ↓ | moves the habit one place |
| **Edit** | button | opens the Edit habit window |
| **Delete** | red button | opens the delete popup |

Only active habits are in the list. After saving, a small message shows at the top right and goes away by itself: "Habit added.", "Habit saved." or "Habit deleted." There is no message after ↑, ↓ or a click on a box.

## New habit and Edit habit

![Edit habit window](images/edit.png)

| Part | Shows | A click does |
|---|---|---|
| Name | empty with the example "Morning walk", or the name now. At most 255 characters | |
| Days | 7 buttons, green = chosen. New habit: all 7. Edit: the days now | switches the day on or off |
| "New days count from today. Days that are over stay the same." | only in Edit | |
| **Cancel** | | closes the window, saves nothing |
| **Save** | | saves and goes back to the list |

<details>
<summary>Picture: new habit</summary>

This picture is from before the ↑ and ↓ buttons, so they are missing in the list behind the window.

![New habit window](images/new.png)

</details>

## Delete popup

Title "Delete this habit?", text "Gym leaves this week's sheet. Old weeks keep it." **Cancel** closes it, **Delete** deletes the habit.

<details>
<summary>Picture: delete a habit</summary>

Also from before the ↑ and ↓ buttons.

![Popup asking to confirm the delete](images/delete.png)

</details>

## Card on the dashboard

A picture of the whole page is in the [dashboard docs](../dashboard/README.md).

| Part | Shows | A click does |
|---|---|---|
| "Today's habits" and **See all →** | title and link | the link opens the sheet |
| "1 left · 2 done" and the green bar | left = no answer yet. A ✗ is not "left" and not "done" | |
| One line for each habit | a small box (✓, ✗ or empty) and the name. A done habit has a line through its name | changes today: empty → ✓ → ✗ → empty |

The card shows the habits that are planned today, and a habit that is already ✓ today but not planned any more after an edit.

## States

| State | Message or change |
|---|---|
| No habits this week, Habits page | "No habits yet", "Add the things you want to do every week, then tick them here." and the button **Add a habit**. A new user does not see the week bar. Somebody who deleted all habits sees the same text, but can go back with ‹ |
| No habits, Manage habits | 'No habits yet. Click "+ New habit" to add one.' |
| No habits, dashboard | "No habits yet." and the link **Add a habit** |
| Nothing planned today, dashboard | "No habits planned today." |
| Old week without habits | "No habits in this week." |
| Old week | "🔒 This week is over. You can look at it, but not change it." |
| Last week, seen on a Monday | "🔒 This week is over. Only Sunday can still be changed, until tonight." |
| Every habit of today is ✓ | "All done today 🎉" on the sheet, "All done 🎉" on the dashboard |
| Name already used | "You already have a habit with this name." under the name |
| No day chosen | "Choose at least one day." under the days |
| Box clicked on a page that is too old | "This day is over." or "This day is not planned." in red above the sheet, or on the card |
| ↑ or ↓ on a page that is too old | "Your habits have changed. Please try again." above the list |

After an error in the window, it opens again with what you typed and chose.

<details>
<summary>Picture: everything done today</summary>

![Sheet with the message All done today](images/all-done.png)

</details>

<details>
<summary>Picture: an old week</summary>

![Sheet of an old week](images/old-week.png)

</details>

<details>
<summary>Picture: no habits yet</summary>

![Empty page with a button to add a habit](images/empty.png)

</details>

<details>
<summary>Picture: errors in the window</summary>

![New habit window with two errors](images/error.png)

</details>

<details>
<summary>Picture: dark theme</summary>

Same parts, dark colours.

![Sheet in the dark theme](images/dark.png)

</details>

<details>
<summary>Picture: on a phone</summary>

The name and the result stand above the 7 boxes, and there is no Result column. On Manage habits the buttons stand under the name.

<img src="images/phone.png" alt="Sheet on a phone" width="300"> <img src="images/manage-phone.png" alt="Manage habits on a phone" width="300">

</details>

The pictures use sample data from 2026-12-31 and 2027-01-01.

## Shared parts

| Component | Used for |
|---|---|
| [`layout`](../../../resources/views/components/layout.blade.php) | the frame: top bar, theme, the message after saving |
| [`window`](../../../resources/views/components/window.blade.php) | the add and edit window |
| [`delete-popup`](../../../resources/views/components/delete-popup.blade.php) | the delete popup |
| [`habit-click`](../../../resources/views/components/habit-click.blade.php) | a box that can be clicked, on the sheet and on the dashboard |
