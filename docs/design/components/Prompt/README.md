# Prompt

A shell command line followed by its output; the backbone of every window and section.

- Markup: `<span class="om-prompt">whoami</span>`. The ❯ is drawn by CSS; do not type it.
- Every window and every section below the desktop opens with one. The command names what follows, honestly: `ls -t ~/writing | head -3` above the three latest posts, `tail -f now.log` above now items, `subscribe --every=2w` above the form.
- Commands are lowercase and real-looking (ls, cat, tail, finger, fastfetch, nvim, git, composer). A pipe or flag may be tinted `accent`.
- `.om-cursor` (a blinking block) appears at most twice per screen: after the name and at an idle prompt. It stops under reduced motion.
