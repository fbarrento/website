# Window

A tiled window: square, bordered, no title bar. Focused windows take the accent border.

- Markup: `<section class="om-window" aria-label="…">` with a `.om-window-body` inside. Add `.is-focused` to exactly one window per screen (the main one); add `.om-window-sm` for side windows.
- Windows sit in `.om-tiles`, a grid with `gap-window` (10px) gaps that show the `bg` desktop. Desktop layout is dwindle: one large window left spanning two rows, two stacked on the right. Under 600px the grid becomes one column with `gap-window-mobile` (6px).
- There are no title bars, close buttons or traffic lights. A window says what it is with its first line: a Prompt (`❯ tail -f now.log`) or a file path.
- Corners are `radius-none`. Never round, never add a shadow (only overlays float).
- Border is `border-window` (2px): `accent` when focused, `border` otherwise. `border` is decorative; never rely on it to show a control.
