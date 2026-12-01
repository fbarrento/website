# Fastfetch

The about block: the dithered portrait as the logo, then key/value lines and the colour swatches.

- Markup: `.om-fetch` with `.om-portrait` (a `div`, `role="img"` and an `aria-label`) and `.om-fetch-info` holding the `user@host` line, a rule of `─`, a `<dl>` of facts and `.om-swatches`.
- The portrait is the `portrait-mask.png` asset applied as a CSS mask over `accent`, so it recolours with every theme: `mask-image:url(<asset url>)`. Never use the photo itself here, never tint it with a filter.
- Keys are short lowercase words in `accent-2` (os, host, role, writes, building, family); values are plain facts. Keep five to seven lines and only true ones.
- The swatch row shows the eight theme colours in fixed order: accent, accent-2, green, yellow, text, text-muted, border, bg. It is decoration (`aria-hidden`).
- Under 600px the portrait goes full width above the facts.
