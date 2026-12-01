# Images

- `portrait-mask.png` — Francisco with Trevo, dithered to 1 bit (white on transparent, 600×560). Use it ONLY as a CSS mask over `accent` (`mask-image:url(<asset url>); mask-size:100% 100%` on a `div` with `background:var(--accent)`, `role="img"` and an `aria-label`), so it takes each theme's colour. Never show it as an `<img>`; never stretch it off its 600:560 ratio.
