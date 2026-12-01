/**
 * Barrento OS: shared state for the bar, the Launcher and the ThemePicker.
 *
 * Config comes from <script type="application/json" id="om-config">, rendered by
 * resources/views/components/os/overlays.blade.php.
 */

function config() {
    const el = document.getElementById('om-config');
    return el ? JSON.parse(el.textContent) : { themes: ['tokyo-night'], storageKey: 'theme', searchUrl: null, index: [] };
}

// The last kind of input. Focus handed back after a mouse or touch close shouldn't draw a ring.
let pointerLast = false;
window.addEventListener('pointerdown', () => (pointerLast = true), true);
window.addEventListener('keydown', () => (pointerLast = false), true);

function quietFocus(el) {
    el.dataset.quietFocus = '';
    const clear = () => {
        delete el.dataset.quietFocus;
        el.removeEventListener('blur', clear);
        el.removeEventListener('keydown', clear);
    };
    el.addEventListener('blur', clear);
    el.addEventListener('keydown', clear);
    el.focus();
}

document.addEventListener('alpine:init', () => {
    const { themes, storageKey } = config();

    window.Alpine.store('os', {
        theme: document.documentElement.dataset.theme || themes[0],
        launcher: false,
        picker: false,
        opener: null,

        setTheme(id) {
            if (!themes.includes(id)) return;
            this.theme = id;
            document.documentElement.dataset.theme = id;
            try {
                localStorage.setItem(storageKey, id);
            } catch (e) {}
        },

        openLauncher(opener = null) {
            this.opener = opener ?? this.opener ?? document.activeElement;
            this.picker = false;
            this.launcher = true;
        },

        openPicker(opener = null) {
            this.opener = opener ?? this.opener ?? document.activeElement;
            this.launcher = false;
            this.picker = true;
        },

        // Close every overlay and give focus back to whatever opened the first one.
        close() {
            this.launcher = false;
            this.picker = false;
            const opener = this.opener;
            this.opener = null;
            if (opener && document.contains(opener)) {
                requestAnimationFrame(() => (pointerLast ? quietFocus(opener) : opener.focus()));
            }
        },
    });

    // The theme carousel. `index` is the card in the middle; it only becomes the theme on Enter or a click.
    window.Alpine.data('omPicker', () => ({
        index: 0,
        themes,
        labels: config().labels ?? themes,

        init() {
            this.$watch('$store.os.picker', (open) => {
                if (!open) return;
                this.index = Math.max(0, themes.indexOf(this.$store.os.theme));
                this.focusCurrent();
            });
            this.$watch('index', () => this.focusCurrent());
        },

        focusCurrent() {
            this.$nextTick(() => this.$root.querySelector('.om-slide.is-current')?.focus({ preventScroll: true }));
        },

        move(step) {
            const n = themes.length;
            this.index = (this.index + step + n) % n;
        },

        // Signed distance from the middle card, wrapped so the carousel loops.
        offset(i) {
            const n = themes.length;
            let o = (((i - this.index) % n) + n) % n;
            if (o > n / 2) o -= n;
            return o;
        },

        // Cards shrink to 62% off-centre. --x is in card widths, --g in gaps, so CSS can size the card.
        slide(i) {
            const o = this.offset(i);
            const d = Math.abs(o);
            const x = d === 0 ? 0 : Math.sign(o) * (0.81 + (d - 1) * 0.62);
            const g = d === 0 ? 0 : Math.sign(o) * d;
            return `--x:${x};--g:${g};--s:${d === 0 ? 1 : 0.62};--o:${d >= 3 ? 0 : 1};--b:${d === 0 ? 1 : 0.6};z-index:${10 - d}`;
        },

        // Swipe (or drag) sideways to move between themes. The cards follow the finger, then settle.
        drag: 0,
        dragging: false,
        swiped: false,
        pointer: null,

        dragStart(event) {
            if (event.button > 0) return;
            this.pointer = { id: event.pointerId, x: event.clientX, y: event.clientY, t: event.timeStamp };
        },

        dragMove(event) {
            const p = this.pointer;
            if (!p || event.pointerId !== p.id) return;
            const dx = event.clientX - p.x;

            if (!this.dragging) {
                // Wait for a clear sideways move, so taps and vertical scrolls stay what they are.
                if (Math.abs(dx) < 8 || Math.abs(dx) < Math.abs(event.clientY - p.y)) return;
                this.dragging = true;
                event.currentTarget.setPointerCapture(event.pointerId);
            }
            this.drag = dx;
        },

        dragEnd(event) {
            const p = this.pointer;
            this.pointer = null;
            if (!p || !this.dragging) return;

            const dx = event.clientX - p.x;
            const fast = Math.abs(dx) / Math.max(1, event.timeStamp - p.t) > 0.5;
            const card = this.$root.querySelector('.om-slide.is-current')?.offsetWidth ?? 300;
            // Far enough or fast enough: one card per ~60% of a card width dragged.
            const steps = Math.abs(dx) > 40 || fast ? Math.max(1, Math.round(Math.abs(dx) / (card * 0.6))) : 0;

            this.dragging = false;
            this.drag = 0;
            if (steps) this.move(dx < 0 ? steps : -steps);

            // The click that ends a drag is not a tap.
            this.swiped = true;
            setTimeout(() => (this.swiped = false), 0);
        },

        // Wheel and trackpad: horizontal scroll (or a plain vertical wheel) moves one card per ~60px.
        wheelSum: 0,
        wheelTimer: null,

        wheel(event) {
            const scale = event.deltaMode === 1 ? 40 : event.deltaMode === 2 ? 800 : 1;
            const dx = event.deltaX * scale;
            const dy = event.deltaY * scale;
            const delta = Math.abs(dx) >= Math.abs(dy) ? dx : dy;
            if (!delta) return;

            event.preventDefault();
            clearTimeout(this.wheelTimer);
            this.wheelTimer = setTimeout(() => (this.wheelSum = 0), 160);

            this.wheelSum += delta;
            if (Math.abs(this.wheelSum) < 60) return;
            this.move(this.wheelSum > 0 ? 1 : -1);
            this.wheelSum = 0;
        },

        pick(i) {
            if (this.swiped) return;
            if (i !== this.index) {
                this.index = i;
                return;
            }
            this.$store.os.setTheme(themes[i]);
            this.$store.os.close();
        },
    }));

    // A code block's "yank" button: copies the code without Phiki's line numbers.
    window.Alpine.data('omYank', () => ({
        label: 'yank',
        timer: null,

        async yank() {
            const code = this.$root.querySelector('code').cloneNode(true);
            code.querySelectorAll('.line-number').forEach((n) => n.remove());
            const text = code.textContent.replace(/\s+$/, '');

            try {
                await navigator.clipboard.writeText(text);
                this.label = 'yanked ✓';
            } catch (e) {
                this.label = 'copy failed';
            }
            clearTimeout(this.timer);
            this.timer = setTimeout(() => (this.label = 'yank'), 1600);
        },
    }));

    // Neovim's scroll position for the article buffer: Top, NN% or Bot.
    window.Alpine.data('omScrollPosition', () => ({
        position: 'Top',

        init() {
            this.$nextTick(() => this.update());
        },

        update() {
            const article = this.$root.closest('article');
            if (!article) return;
            const rect = article.getBoundingClientRect();
            const travel = rect.height - window.innerHeight;
            if (travel <= 0) {
                this.position = 'All';
                return;
            }
            const p = -rect.top / travel;

            this.position = p <= 0.01 ? 'Top' : p >= 0.99 ? 'Bot' : `${Math.round(p * 100)}%`;
        },
    }));

    window.Alpine.data('omLauncher', () => ({
        q: '',
        selected: 0,
        headings: [],
        index: [],
        searchUrl: null,
        timer: null,
        request: 0,

        init() {
            const { index, searchUrl } = config();
            this.index = index;
            this.searchUrl = searchUrl;

            this.$watch('$store.os.launcher', (open) => {
                if (!open) return;
                this.q = '';
                this.headings = [];
                this.selected = 0;
                this.$nextTick(() => this.$refs.input.focus());
            });

            this.$watch('q', () => {
                this.selected = 0;
                this.fetchHeadings();
            });
        },

        // Every word of the query must appear in the hit's kind, title or meta.
        get results() {
            const words = this.q.toLowerCase().split(/\s+/).filter(Boolean);
            const matches = (hit) => {
                const text = `${hit.kind} ${hit.title} ${hit.meta}`.toLowerCase();
                return words.every((w) => text.includes(w));
            };

            return [...this.index.filter(matches), ...this.headings];
        },

        fetchHeadings() {
            clearTimeout(this.timer);
            const q = this.q.trim();
            if (q.length < 2 || !this.searchUrl) {
                this.headings = [];
                return;
            }

            this.timer = setTimeout(async () => {
                const request = ++this.request;
                try {
                    const response = await fetch(`${this.searchUrl}?q=${encodeURIComponent(q)}`, {
                        headers: { Accept: 'application/json' },
                    });
                    if (!response.ok || request !== this.request) return;
                    const found = await response.json();
                    const titles = Object.fromEntries(
                        this.index.filter((hit) => hit.kind === 'post').map((hit) => [new URL(hit.href, location.origin).pathname, hit.title]),
                    );

                    // Level 1 headings are post titles, already listed as posts.
                    this.headings = found
                        .filter((h) => h.level > 1)
                        .slice(0, 6)
                        .map((h) => {
                            const path = new URL(h.url, location.origin).pathname;
                            return {
                                kind: 'heading',
                                title: h.text,
                                meta: path === location.pathname ? 'in this post' : `in ${titles[path] ?? h.slug}`,
                                href: h.url,
                            };
                        });
                } catch (e) {
                    this.headings = [];
                }
            }, 150);
        },

        move(step) {
            const count = this.results.length;
            if (count === 0) return;
            this.selected = (this.selected + step + count) % count;
            this.$nextTick(() => document.getElementById(`om-hit-${this.selected}`)?.scrollIntoView({ block: 'nearest' }));
        },

        go(hit) {
            if (!hit) return;
            if (hit.action === 'theme') {
                this.$store.os.openPicker();
                return;
            }

            const url = new URL(hit.href, location.origin);
            const samePage = url.pathname === location.pathname && url.hash;
            this.$store.os.launcher = false;
            this.$store.os.opener = null;
            if (samePage) {
                location.hash = url.hash;
            } else {
                window.location.href = url.href;
            }
        },
    }));
});
