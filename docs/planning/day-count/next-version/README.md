# Day count, next version: the design

| | |
|---|---|
| Status | Draft, nothing built yet. What to do: [TODO.md](TODO.md) |
| How it works now | [how-it-works/day-count/](../../../how-it-works/day-count/README.md) |
| Decisions and colours | [BrainHub hub: day count v2 design](https://github.com/basingh47/brainhub/blob/main/docs/planning/day-count/v2/design.md) |
| Tables, API and steps | [BrainHub hub: day count v2 plan](https://github.com/basingh47/brainhub/blob/main/docs/planning/day-count/v2/plan.md) |

This folder holds the **design** for this repo. The decisions live in the hub; this copy shows what to build here.

## Website design

![Website design](new-ui/web.png)

| Part | What is new |
|---|---|
| **`/day-count` page** | Up to 3 pinned dates at the top, larger and with a coloured border. They are not repeated in the sections below |
| **Cards** | The number has the colour of the date. 📌 = pinned, 🔔 = has a reminder |
| **Add and edit window** | Live preview at the top, 8 colours, "Pin to top (up to 3)" |
| **Reminder** | Only shown in the edit window. It is set in the phone app, because the phone sends it |
| **Dashboard card** | The same next 3 dates as now, the number in its colour |

States to build: nothing pinned, 1 to 3 pinned, 4th pin (error), preview loading, with and without a reminder, light and dark, small screen.

## The other platform

For reference, so web and app stay alike:

![App design](new-ui/app.png)
