# Launcher

Site search as a Walker-style launcher: posts, headings, projects and commands, filtered as you type.

- Opens from the bar's `⌕ search` button (and Ctrl/Cmd+K on the real site). Markup: `.om-launcher` (`role="dialog"`) with `.om-launcher-q` (a `❯` label, the input, an `esc` button) and a list of `.om-hit` links.
- Each hit shows a `kind` (post, heading, project, page, command) in `accent-2`, a bold title and a `text-muted` meta line. The highlighted hit takes `aria-selected="true"`.
- Include the command `switch theme`, which opens the ThemePicker.
- Esc and the esc button close it and return focus to the button that opened it. Floats with `shadow-overlay`; 640px wide, full width minus 12px on phones.
- Empty state: `no matches for “<query>”` in `text-muted`.
