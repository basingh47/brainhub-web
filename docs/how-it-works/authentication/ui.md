# Authentication: UI

## Pages and windows

| Page or window | Address | View file |
|---|---|---|
| Login page | `/login` | [`auth/login.blade.php`](../../../resources/views/auth/login.blade.php) |
| Shared layout (every page) | all | [`components/layout.blade.php`](../../../resources/views/components/layout.blade.php) |

`/` is not a page: it goes to `/dashboard`, and logged out you then land on `/login`.

## Login page

![Login page: an example preview on the left, the form on the right](images/page.png)

**Left half: only decoration.** All values are examples, not your data. Hidden on screens under 1024 px.

| Part | Shows | A click does |
|---|---|---|
| Logo "BrainHub" | the brand | opens `/`, so the login page again |
| Title | "Your day, in one place." and "Plan your tasks, keep your habits and see what is coming next." | nothing |
| Daily tasks | 3 example tasks with times. The ticks draw themselves again and again | nothing |
| Habits | a ring and "3 of 5 habits done" | nothing |
| Left today | hours, minutes and seconds until midnight, on the clock of the device. `app.js` updates it every second. Without JavaScript: `--:--:--` | nothing |

The animations stop when the device asks for less motion.

**Right half: the form.**

| Part | Shows | A click does |
|---|---|---|
| Theme switch | top right, 3 buttons | changes the colours, see [theme switch](#theme-switch) |
| Title | "Welcome back" and "Log in to continue to your day." | nothing |
| Email | empty, and the cursor is already in it. After an error it keeps what you typed | |
| Password | always empty when the page opens | |
| Remember me | a box, not ticked. After an error it is empty again | keeps you logged in, see [logic.md](logic.md#what-happens-with-remember-me) |
| **Log in** | the button | sends the form: `POST /login` |

Email and password have `autocomplete`, so a password manager can fill them in. There is no link for a forgotten password or a new account.

## States

Errors are red text under the field.

| State | Message | Under |
|---|---|---|
| Wrong password or unknown email | `Email or password is wrong.` | Email |
| Too many wrong tries | `Too many tries. Wait 42 seconds.` (the real number of seconds) | Email |
| Email is empty | `The email field is required.` | Email |
| Not an email | `The email field must be a valid email address.` | Email |
| Password is empty | `The password field is required.` | Password |

For the last three, the browser usually stops you first with its own message, because the fields are `required` and `type="email"`.

<details>
<summary>Error: wrong password</summary>

The email stays filled in, the password does not.

![Login page with the red message: Email or password is wrong](images/error.png)

</details>

<details>
<summary>On a phone</summary>

Only the form, with the logo above it.

<img src="images/phone.png" alt="Login page on a phone: logo, form and theme switch" width="300">

</details>

**Dark theme:** the right half gets a dark background. The left half is always dark.

## Shared layout

Every page is written inside `<x-layout title="...">`. It makes the HTML head, the top bar, the success message and the page width. Pages do not set their own width (max. 1152 px).

| Setting | Meaning |
|---|---|
| `title` | the text in the browser tab: `Log in · BrainHub` |
| `:nav="false"` | no top bar, no success message and no page width. Used by the login page, and by `welcome.blade.php`, an old page that no route opens |

### Top bar

You can see it in the [dashboard pictures](../dashboard/ui.md). From left to right:

| Part | Shows | A click does |
|---|---|---|
| Logo "BrainHub" | the brand | opens the dashboard |
| Menu | Today, Tasks, Habits, Day count. The page you are on is coloured, also on pages below it, like Manage habits | opens that page |
| Theme switch | 3 buttons | changes the colours |
| Name | your name, cut off when it is long. Hidden under 640 px | nothing |
| **Log out** | the button | logs you out at once, without asking, and opens the login page |

- **On a phone and tablet** (under 1024 px) the menu moves to a second line. It scrolls sideways when it does not fit.
- **The menu items** are the list `$links` in `layout.blade.php`. An item with `'route' => null` shows as "Soon" and cannot be clicked. No item uses that now.

### Theme switch

[`components/theme-switch.blade.php`](../../../resources/views/components/theme-switch.blade.php), on the login page and in the top bar.

| Button | Name for screen readers and tooltip | Result |
|---|---|---|
| sun | Light | always light |
| moon | Dark | always dark |
| screen | Same as my device | follows the device, also when it changes while the page is open. This is the default |

- **Saved** in the browser (`localStorage`, key `theme`: `light`, `dark` or `auto`), not in the database. Each browser has its own choice, and it stays after log out.
- **How:** a small script in the `<head>` of the layout sets `data-theme` on `<html>` before the page is drawn, so there is no flash of the wrong colour. `app.js` handles the clicks. The `dark:` classes in [`app.css`](../../../resources/css/app.css) follow `data-theme`.

### Success message

A small dark label with a green ✓ at the top right, for example "Task added." It slides in, stays about 5 seconds and goes away by itself, with CSS only. It waits while the mouse is on it. It stays on the screen when you scroll, and the page does not move.

A controller sends it with the redirect, and the layout shows it once:

```php
return redirect()->route('tasks.index')->with('success', 'Task added.');
```

Log in and log out do not show one.

## Shared parts

All in `resources/views/components/`:

| Component | What it is | Used by |
|---|---|---|
| `<x-layout>` | the frame of a page | every page |
| `<x-theme-switch>` | light, dark, same as my device | layout, login page |
| `<x-window title="...">` | a window over the page with a title, for a form | [tasks](../daily-tasks/ui.md) (edit), [day count](../day-count/ui.md) and [habits](../habits/ui.md) (add and edit) |
| `<x-delete-popup>` | the question before a delete, with **Cancel** and **Delete**. Uses the `popover` of the browser, no JavaScript | tasks, day count, habits |
| `<x-habit-click>` | a button that changes one day of a habit | habits, [dashboard](../dashboard/ui.md) |
