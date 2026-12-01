# Subscribe

The newsletter form as a command.

- Markup: `.om-subscribe` with a Prompt (`subscribe --every=2w`), a `heading` headline, a visible `<label>` written `email>`, an `.om-input` and an `.om-btn` reading `[ enter ]`.
- The headline is the promise: “What I built, what broke, what I learned.” On articles: “Liked this one? Get the next in your inbox.”
- One per page. The box takes the `accent` border; it is the only non-window element that does.
- Inputs use `text-muted` for their edge (3:1), never `border`.
