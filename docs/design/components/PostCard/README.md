# PostCard

A post in a grid: cover, date and title.

- Markup: `<a class="om-card">` containing a PostCover, `.om-card-date` (ISO date, `YYYY-MM-DD`) and `.om-card-title` (sentence case, the full title).
- The whole card is one link. Three across on desktop under `❯ ls -t ~/writing | head -3`; two across on the article page under `❯ ls ~/writing | grep -v <current-slug>`; one column on phones.
- No excerpt in grids; the cover does that job.
