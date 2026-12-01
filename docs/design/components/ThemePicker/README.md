# ThemePicker

The theme switcher: six cards, each painted in its own theme; choosing one recolours the whole site.

- Opens from the bar's `◐ <theme>` button or the Launcher's `switch theme`. Markup: `.om-picker` with a header (`❯ omarchy-theme-set`) and `.om-picker-grid` of `.om-theme` buttons.
- Each card sets `data-theme="<id>"` on itself, so `tokens.css` paints it in that theme with no extra CSS. The active card has `aria-pressed="true"` and an `accent` border.
- Choosing a card sets `data-theme` on `<html>`, stores the id in `localStorage` (`theme`), and updates the bar button label. Default is `tokyo-night`; with no stored choice, follow it rather than the OS.
- Three columns on desktop, two on phones.
