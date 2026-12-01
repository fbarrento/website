barrento.dev is Francisco Barrento's personal site, built as his Omarchy desktop: a Hyprland-style tiling layout, a Waybar on top, a Walker launcher for search, Neovim for reading, and six switchable themes that recolour everything, the portrait included. It is all JetBrains Mono, square, on dark grounds. Tech is the look; the soul is the content: real code, real projects, and his daughters, Kika the dog and Trevo the horse. Build every page from the components here and the tokens in `tokens.json`; add no colour, radius or font outside them.

## Content fundamentals

- **Everything is a command and its output.** Each window and section opens with a Prompt that honestly names what follows: `❯ ls -t ~/writing | head -3`, `❯ tail -f now.log`, `❯ finger francisco`, `❯ subscribe --every=2w`. Commands are real-looking and lowercase.
- **First person, plain, specific.** “I lead engineering on uScore by day and write about Laravel, PHP and testing the rest of the time. From Portugal, usually with a horse nearby.” Say what was built, what broke and what was learned. No hype.
- **Lowercase for machine text, sentence case for human text.** Prompts, fastfetch values, now.log lines, project descriptions and tags are lowercase. Post titles, headlines and article prose use sentence case; proper nouns keep theirs (Laravel, Pest, PhpMCP, uScore).
- **Only true facts.** Fastfetch lines, now.log entries and covers must be real and current. Never invent stats, uptimes, star counts or code.
- **Dates are ISO** (`2025-11-12`). Post numbers are `#001`. Links out end in `↗`.
- **No emoji.** Glyphs only: `❯ ⌕ ◐ ↗ → ✓ ─`.
- **Credit the inspiration.** The footer says the site is inspired by Omarchy. Never use Omarchy's logo or name it as the site's own.

## Visual foundations

### The desktop

- The first screen of the home page is one viewport tall: a Waybar (`bar-height`) and a tiling area below it. Dwindle layout: the focused terminal window on the left spans the full height (about 58% of the width); `~/writing` and `now.log` windows stack on the right. Gaps are `gap-window` and show the `bg` desktop.
- Below the desktop the page scrolls into ordinary sections (writing grid, projects, subscribe, footer), each opening with a Prompt, at `pad-section` side padding on `bg`.
- The article page keeps the bar (workspace 2 active) and puts the post in a Neovim buffer window, with an outline, `finger francisco` and subscribe windows in a 380px right column.
- Phones: the bar becomes `bar-height-mobile`, the windows stack in one column with `gap-window-mobile`, and every tap target is at least `touch-target`.

### Colour

- Six themes, each a full palette of the same ten tokens: `tokyo-night` (the default), `catppuccin`, `gruvbox`, `everforest`, `rose-pine`, `kanagawa`. Set the theme with `data-theme` on `<html>`; never hard-code a hex.
- `bg` is the desktop, `window` every window and the bar. `text` on either for copy; `text-muted` for prompts, paths, dates and input edges (4.5:1 or better on both grounds in every theme).
- `accent` is the theme's voice and the only loud colour: the focused window border, the name, the active workspace, primary buttons, the Subscribe box, hover on links, the portrait. Text on an `accent` fill is `on-accent`.
- `accent-2` marks keys (fastfetch, frontmatter, launcher kinds, code keywords). `green` and `yellow` are for tags and code only, always with a word.
- `border` (inactive window edges, row hairlines) is decorative and below 3:1: never make it the only edge of a control.

### Type

- One family: **JetBrains Mono** (`--font-mono`), loaded from Google Fonts at 400, 500, 700, 800 and 400 italic. No second face.
- `display` (72px/800) for the name, `title` (56px/800) for post titles, `heading` (24px/800) for h2s with a `text-muted` `## `. `prose` (17px/1.8, max `measure-prose`) for articles, `body` (15px) in windows, `code` (14px), `meta` (13px) for prompts and the bar, `small` (12px) for status lines and captions.
- Big type is tight (-0.05em and below); text sizes keep normal tracking.

### Shape, depth and motion

- `radius-none` everywhere. Windows have `border-window` borders and no shadow; only the Launcher and ThemePicker float, with `shadow-overlay`.
- Hover turns a link or title `accent`, or brightens a border to `accent`. Nothing slides or scales on page content.
- One animation: the blinking block cursor (`.om-cursor`), at most twice per screen, off under reduced motion.
- Focus is a solid 2px `accent` outline, offset 2px (at least 3:1 on `window` and `bg` in every theme).

### Imagery

- **The portrait** is the only photograph, and it appears only as a 1-bit dither: the `portrait-mask.png` asset used as a CSS mask over `accent` (Fastfetch, the article's author window). It recolours with the theme. Never show it as a plain photo, never filter it.
- **Post thumbnails are code.** Every post gets a PostCover showing its signature command or line of code. No stock images, screenshots or illustrations.
- No decorative shapes, gradients or wallpapers: the tiling and the type are the decoration.

## Iconography

- No icon set. The interface uses text glyphs in the current colour: `❯` prompt, `⌕` search, `◐` theme, `↗` external link, `→` more, `✓` pass, `─` rules.
- No emoji, no brand or social logos: social links are words in the shape of paths (`github/ ↗`, `linkedin/ ↗`).
- There is no drawn logo. The site's mark is the name set in `display`, in `accent`, followed by a cursor.

## Interaction

- **Search** opens the Launcher (bar button; Ctrl/Cmd+K on the real site). It filters posts, headings in the current post, projects, pages and commands as you type.
- **Theme** opens the ThemePicker; the choice is saved in `localStorage` and applies to every page.
- **Workspaces** in the bar are links to sections (1 home, 2 writing, 3 projects, 4 subscribe, 5 about); the article page marks 2.
