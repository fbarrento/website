# StatusLine

The Neovim status line at the foot of a buffer window.

- Markup: `.om-status` with `.mode` (always `NORMAL`, on `accent` with `on-accent`), the file or folder name, an optional `text-muted` filetype, and `.end` at the right.
- Only at the bottom of the ~/writing window and the article buffer. It is decoration plus one optional link (e.g. `all posts →` in `.end`).
