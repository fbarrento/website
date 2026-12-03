{{--
    The floating windows: the Launcher (site search) and the ThemePicker. One per page, in every layout.
    State lives in Alpine.store('os') (resources/js/barrento-os.js); this renders their markup and config.
--}}
@php
    $themes = config('barrento-os.themes');

    $index = collect(app(\App\Writing\Writing::class)->latest(100))
        ->map(fn (\App\Writing\PostSummary $post): array => [
            'kind' => 'post',
            'title' => $post->shortTitle,
            'meta' => $post->date->format('Y-m-d').($post->tag ? ' · '.$post->tag : ''),
            'href' => $post->href,
        ])
        ->concat(collect(config('home.projects'))->map(fn (array $project): array => [
            'kind' => 'project',
            'title' => $project['name'],
            'meta' => $project['description'],
            'href' => $project['href'],
        ]))
        ->concat([
            ['kind' => 'page', 'title' => 'home', 'meta' => '~', 'href' => route('home')],
            ['kind' => 'page', 'title' => 'writing', 'meta' => 'all posts', 'href' => route('prezet.index')],
            ['kind' => 'page', 'title' => 'projects', 'meta' => 'ls -la ~/projects', 'href' => route('projects')],
            ['kind' => 'page', 'title' => 'subscribe', 'meta' => 'the newsletter', 'href' => route('prezet.page', 'subscribe')],
            ['kind' => 'page', 'title' => 'about', 'meta' => 'cat ~/about.md', 'href' => route('prezet.page', 'about')],
            ['kind' => 'page', 'title' => 'sponsor', 'meta' => 'github sponsors', 'href' => route('prezet.page', 'sponsor')],
            ['kind' => 'command', 'title' => 'switch theme', 'meta' => 'omarchy-theme-set', 'href' => null, 'action' => 'theme'],
        ])
        ->values();
@endphp

<script type="application/json" id="om-config">
    {!! json_encode([
        'themes' => $themes,
        'labels' => array_map(Str::headline(...), $themes),
        'storageKey' => config('barrento-os.storage_key'),
        'searchUrl' => route('prezet.search'),
        'index' => $index,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR) !!}
</script>

{{-- Launcher (Walker): ⌕ search in the bar, or Ctrl/Cmd+K anywhere. --}}
<div
    x-data="omLauncher"
    x-cloak
    x-show="$store.os.launcher"
    x-on:keydown.window.ctrl.k.prevent="$store.os.launcher ? $store.os.close() : $store.os.openLauncher()"
    x-on:keydown.window.meta.k.prevent="$store.os.launcher ? $store.os.close() : $store.os.openLauncher()"
    x-on:keydown.escape.prevent.stop="$store.os.close()"
    class="om fixed inset-0 z-90 bg-transparent"
>
    <div class="absolute inset-0" x-on:click="$store.os.close()" aria-hidden="true"></div>

    <div class="relative mx-auto mt-[150px] max-w-[640px] px-1.5 max-sm:mt-[50px] sm:px-0">
        <div
            class="om-launcher w-full!"
            role="dialog"
            aria-modal="true"
            aria-label="Search"
            x-trap.inert.noscroll="$store.os.launcher"
        >
            <div class="om-launcher-q">
                <label for="om-launcher-q" class="sr-only">Search</label>
                <input
                    id="om-launcher-q"
                    x-ref="input"
                    type="text"
                    x-model="q"
                    placeholder="Search posts, projects, themes…"
                    autocomplete="off"
                    spellcheck="false"
                    role="combobox"
                    aria-expanded="true"
                    aria-controls="om-launcher-hits"
                    aria-autocomplete="list"
                    x-bind:aria-activedescendant="results.length ? 'om-hit-' + selected : null"
                    x-on:keydown.down.prevent="move(1)"
                    x-on:keydown.up.prevent="move(-1)"
                    x-on:keydown.enter.prevent="go(results[selected])"
                />
            </div>

            <div id="om-launcher-hits" role="listbox" aria-label="Results" class="max-h-[420px] overflow-auto">
                <template x-for="(hit, i) in results" x-bind:key="hit.kind + (hit.href ?? '') + hit.title">
                    <a
                        x-bind:id="'om-hit-' + i"
                        x-bind:href="hit.href ?? '#'"
                        class="om-hit"
                        role="option"
                        tabindex="-1"
                        x-bind:aria-selected="i === selected ? 'true' : 'false'"
                        x-on:mousemove="selected = i"
                        x-on:click.prevent="go(hit)"
                    >
                        <span class="kind" x-text="hit.kind"></span>
                        <span>
                            <b x-text="hit.title"></b>
                            <span class="meta" x-text="hit.meta"></span>
                        </span>
                    </a>
                </template>
                <p x-show="q.trim() && results.length === 0" class="om-muted px-4 py-3.5">
                    no matches for “<span x-text="q.trim()"></span>”
                </p>
            </div>
        </div>
    </div>
</div>

{{--
    ThemePicker: ◐ in the bar, or the Launcher's "switch theme". A carousel like Omarchy's own theme switcher:
    each card is a small desktop painted in its own theme. ← → choose, Enter applies, Esc closes.
--}}
<div
    x-data="omPicker"
    x-cloak
    x-show="$store.os.picker"
    x-on:wheel="wheel($event)"
    x-on:keydown.escape.prevent.stop="$store.os.close()"
    class="om fixed inset-0 z-90 bg-transparent"
>
    <div class="om-carousel-scrim absolute inset-0" x-on:click="$store.os.close()" aria-hidden="true"></div>

    <div
        class="om-carousel"
        role="dialog"
        aria-modal="true"
        aria-labelledby="om-picker-title"
        aria-describedby="om-picker-help"
        x-trap.inert.noscroll="$store.os.picker"
        x-on:keydown.left.prevent="move(-1)"
        x-on:keydown.right.prevent="move(1)"
        x-on:keydown.home.prevent="index = 0"
        x-on:keydown.end.prevent="index = themes.length - 1"
    >
        <h2 id="om-picker-title" class="sr-only">Choose a theme</h2>

        <div
            class="om-carousel-track"
            x-bind:class="{ 'is-dragging': dragging }"
            x-bind:style="'--drag: ' + drag + 'px'"
            x-on:pointerdown="dragStart($event)"
            x-on:pointermove="dragMove($event)"
            x-on:pointerup="dragEnd($event)"
            x-on:pointercancel="dragEnd($event)"
        >
            @foreach ($themes as $i => $theme)
                <button
                    type="button"
                    class="om-slide"
                    data-theme="{{ $theme }}"
                    x-bind:style="slide({{ $i }})"
                    x-bind:class="{ 'is-current': index === {{ $i }} }"
                    x-bind:tabindex="index === {{ $i }} ? 0 : -1"
                    x-bind:aria-pressed="$store.os.theme === @js($theme) ? 'true' : 'false'"
                    x-bind:aria-hidden="index === {{ $i }} ? 'false' : 'true'"
                    x-on:click="pick({{ $i }})"
                    aria-label="{{ Str::headline($theme) }}"
                >
                    {{-- A tiny Barrento OS desktop: the bar, the terminal, writing and now.log. --}}
                    <span class="om-mini" aria-hidden="true">
                        <span class="om-mini-bar">
                            <i class="is-on"></i><i></i><i></i><i></i>
                            <span class="om-mini-clock"></span>
                        </span>
                        <span class="om-mini-tiles">
                            <span class="om-mini-win is-focused">
                                <span class="om-mini-line w-[30%]"></span>
                                <b>Barrento_</b>
                                <span class="om-mini-line w-[80%]"></span>
                                <span class="om-mini-line w-[65%]"></span>
                                <span class="om-mini-line w-[72%]"></span>
                            </span>
                            <span class="om-mini-win">
                                <span class="om-mini-line is-accent w-[70%]"></span>
                                <span class="om-mini-line w-[90%]"></span>
                                <span class="om-mini-line is-accent w-[60%]"></span>
                                <span class="om-mini-line w-[85%]"></span>
                            </span>
                            <span class="om-mini-win">
                                <span class="om-mini-line is-green w-[75%]"></span>
                                <span class="om-mini-line is-yellow w-[60%]"></span>
                                <span class="om-mini-line is-accent-2 w-[70%]"></span>
                            </span>
                        </span>
                    </span>
                </button>
            @endforeach
        </div>

        <div class="om-carousel-caption">
            <span class="om-carousel-name" x-text="labels[index]" aria-live="polite">{{ Str::headline($themes[0]) }}</span>
            <span class="om-carousel-help" id="om-picker-help">
                <span x-show="$store.os.theme === themes[index]">✓ active ·</span>
                <span class="pointer-coarse:hidden">← → choose · enter apply · esc close</span>
                <span class="hidden pointer-coarse:inline">swipe to choose · tap to apply</span>
            </span>
        </div>
    </div>
</div>
