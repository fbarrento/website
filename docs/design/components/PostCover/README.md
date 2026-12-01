# PostCover

A post thumbnail drawn from the post itself: its signature command or line of code on a window ground.

- Every post has one. Markup: `<span class="om-cover">` with `.om-cover-path` (`~/writing/<slug>.md`), `.om-cover-code` and `.om-cover-tag` (`#00N · <tag>`).
- The code line is the post's real centre: the install command, the clone, or the one line the post argues for (`PersonData::factory()->count(54)->make();`). Shell commands start with a `text-muted` `$`. Never invent code the post does not contain; never use a stock image or screenshot.
- `.is-sm` is the 150×84 version for the ~/writing window rows: code only, on `bg`.
- Aspect 16:10 by default; the article page uses a wide two-column before/after version (see CodeBlock).
- On hover inside a PostCard the border turns `accent`.
