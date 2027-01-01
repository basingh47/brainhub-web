# Authentication v1: design

| | |
|---|---|
| Status | In progress: a new password for an existing account is missing. What is done and what is next: [TODO.md](../TODO.md) |
| Full plan | [BrainHub hub: authentication v1 plan](https://github.com/basingh47/brainhub/blob/main/docs/planning/authentication/v1/plan.md) (goal, scope, data, steps) |
| How it works now | [features/authentication.md](../../../features/authentication.md) |

The plan lives in the hub; this copy shows the design for this repo. The mockups were drawn from the screens that are already built.

## Website design

![Website design](ui-images/design-web.png)

- **`/login` page:** on a computer, the brand with an example preview on the left and the form on the right. On a small screen, only the form.
- **Form:** email, password, "Remember me", "Log in". No sign-up link.
- **Wrong password:** a red message under the email; the email stays, the password is emptied.
- Light and dark theme.

## The other platform

For reference, so web and app stay alike:

![Other design](ui-images/design-app.png)
