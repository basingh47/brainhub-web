# Daily tasks: UI

## Pages and windows

| Page or window | Address | View file |
|---|---|---|
| Tasks page | `/tasks` | [`tasks/index.blade.php`](../../../resources/views/tasks/index.blade.php) |
| Edit window | `/tasks?edit=5` (5 is the id of the task) | [`tasks/form.blade.php`](../../../resources/views/tasks/form.blade.php) |
| Delete popup | no own address, opens on the Tasks page | [`components/delete-popup.blade.php`](../../../resources/views/components/delete-popup.blade.php) |

The card on the dashboard is explained in [dashboard](../dashboard/README.md).

## Tasks page

![Tasks page with open tasks and tasks completed today](images/page.png)

From top to bottom. The top bar is the same on every page, and "Tasks" is marked in it.

| Part | Shows | A click does |
|---|---|---|
| Date | today in India, like "Thursday, 31 December" | |
| Title | "My tasks" | |
| Counts, on the right | "4 left · 2 done" | |
| Progress bar | how much is done today ([rule](logic.md#rules)) | |
| Text box | "Add a task…", at most 255 characters | |
| **Add** | purple button | saves the task. Enter does the same. Message: "Task added." |
| Open tasks | one row for each task, newest first | |
| "Completed today (2)" | the number of tasks completed today. Open when the page loads | closes or opens the list below it |
| Completed tasks | same rows, but grey with a line through the title | |

Each row:

| Part | Shows | A click does |
|---|---|---|
| Box | empty, or purple with ✓ | ticks or unticks. The task moves to the other list, without a message |
| Title | the full text, on more lines when it is long | nothing |
| **Edit** | grey button | opens the edit window |
| **Delete** | red button | opens the delete popup |

With a mouse, **Edit** and **Delete** are hidden until you point at the row or reach it with the Tab key. On a touch screen they always show.

## Edit window

<details>
<summary>Picture: edit a task</summary>

![Edit window filled in with the title of a task](images/edit.png)

</details>

| Part | Shows | A click does |
|---|---|---|
| Heading | "Edit task" | |
| Title | the title now. The cursor is already in it | |
| **Cancel** | | goes back to `/tasks`, saves nothing |
| **Save** | purple button | saves and closes the window. Message: "Task saved." |

It lies over the page, which is dark behind it. A click outside or Escape does not close it. Open and completed tasks can both be edited.

## Delete popup

<details>
<summary>Picture: delete a task</summary>

![Popup asking to confirm the delete](images/delete.png)

</details>

| Part | Shows | A click does |
|---|---|---|
| Heading | "Delete this task?" | |
| Text | the title of the task | |
| **Cancel** | | closes the popup. Escape or a click outside does the same |
| **Delete** | red button | deletes the task. Message: "Task deleted." |

## States

| State | What changes |
|---|---|
| No open tasks, none completed today | "Nothing to do yet", and below it "Add a task above. Small steps make a big day." "Completed today (0)" still shows, with nothing in it |
| All tasks done | the list of open tasks is gone, the counts say "0 left" and the bar is full. No special message here (the dashboard card says "All done 🎉") |
| Success message | small dark label at the top right with a green ✓. It goes away after 5 seconds, and waits while the mouse is on it |
| Error while adding | red text below the text box. What you typed stays |
| Error while editing | the window stays open, with red text below the field (picture below) |
| Dark theme | dark background, lighter purple and red. Chosen with the theme switch in the top bar |
| Phone | the menu moves below the logo, your name is hidden, and **Edit** is above **Delete** (picture below) |

Error texts:

| Text | When |
|---|---|
| "The title field is required." | the title is empty |
| "The title field must not be greater than 255 characters." | the title is too long |

Normally the browser stops both before the form is sent (`required` and `maxlength`). An empty field then gets a message of the browser. A title with only spaces passes the browser, so it gets the red text.

<details>
<summary>Picture: the title is empty</summary>

![Edit window with the message: The title field is required](images/error.png)

</details>

<details>
<summary>Picture: on a phone</summary>

<img src="images/phone.png" alt="Tasks page on a phone" width="300">

</details>

The pictures use sample data of 2026-12-31.

## Shared parts

From [`resources/views/components/`](../../../resources/views/components):

| Component | Used for |
|---|---|
| [`<x-layout>`](../../../resources/views/components/layout.blade.php) | top bar, page width, success message |
| [`<x-window>`](../../../resources/views/components/window.blade.php) | the frame of the edit window |
| [`<x-delete-popup>`](../../../resources/views/components/delete-popup.blade.php) | the delete popup, one for each task |
| [`<x-theme-switch>`](../../../resources/views/components/theme-switch.blade.php) | light, dark or the same as the device; inside the layout |

For screen readers, the box, **Edit** and **Delete** have a label with the title, like "Mark as done: Buy milk".
