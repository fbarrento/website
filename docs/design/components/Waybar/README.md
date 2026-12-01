# Waybar

The top bar: workspaces, the clock in Portugal time, search and the theme picker.

- Markup: `<header class="om-bar">` holding `.om-ws` (workspace links), `.om-bar-clock`, and two `.om-bar-btn` buttons.
- Workspaces are real links to page sections, numbered 1–5 (home, writing, projects, subscribe, about). Mark the current one with `aria-current="page"`: it fills with `accent` and `on-accent`.
- The clock shows weekday, day, month and `HH:MM` in `Europe/Lisbon`, then “· Portugal” in `text-muted`. It is the only live element; refresh it every 30 s.
- `⌕ search` opens the Launcher; `◐ <theme-id>` opens the ThemePicker and always names the active theme.
- Height is `bar-height` (34px), `bar-height-mobile` (44px) under 600px, where `.om-bar-hint` text hides and the buttons become `touch-target` squares showing only ⌕ and ◐ (give them `aria-label`).
- Never add a logo, icons or a second row.
