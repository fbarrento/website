{{--
    The top bar: workspaces, the clock in Portugal time, search and theme.
    `current` is the active workspace number (1 home … 5 about). Left out, it follows
    the route: 1 on the home page, 2 on blog pages, none elsewhere.
    Must sit inside <x-prezet.alpine> so ⌕ search can open the command palette.
--}}
@props([
    'current' => null,
])

@php
    $current ??= match (true) {
        request()->routeIs('home') => 1,
        request()->routeIs('prezet.index', 'prezet.show') => 2,
        default => null,
    };

    $workspaces = config('barrento-os.workspaces');
    $timezone = config('barrento-os.timezone');
    $themes = config('barrento-os.themes');
    $storageKey = config('barrento-os.storage_key');
@endphp

<header {{ $attributes->class('om-bar') }}>
    <nav class="om-ws" aria-label="Workspaces">
        @foreach ($workspaces as $number => $workspace)
            <a
                href="{{ $workspace['href'] }}"
                aria-label="{{ $number }} {{ $workspace['label'] }}"
                @if ($number === $current) aria-current="page" @endif
            >{{ $number }}</a>
        @endforeach
    </nav>

    <span class="om-muted om-bar-hint">{{ collect($workspaces)->pluck('label')->join(' · ') }}</span>

    <span
        class="om-bar-clock"
        x-data="{
            day: '',
            time: '',
            tick() {
                const d = new Date();
                this.day = new Intl.DateTimeFormat('en-GB', { timeZone: @js($timezone), weekday: 'short', day: 'numeric', month: 'short' }).format(d).replace(',', '');
                this.time = new Intl.DateTimeFormat('en-GB', { timeZone: @js($timezone), hour: '2-digit', minute: '2-digit', hour12: false }).format(d);
            },
        }"
        x-init="tick(); setInterval(() => tick(), 30000)"
    >
        <span class="om-bar-date" x-text="day">{{ now($timezone)->format('D j M') }}</span>
        <span x-text="time">{{ now($timezone)->format('H:i') }}</span>
        <span class="om-muted om-bar-tz">· Portugal</span>
    </span>

    <button type="button" class="om-bar-btn" aria-label="Search" x-on:click="openCommandPalette()">
        ⌕ <span class="om-bar-hint">search</span> <span class="om-muted om-bar-hint">ctrl+k</span>
    </button>

    {{-- Cycles themes until the ThemePicker overlay is built. --}}
    <button
        type="button"
        class="om-bar-btn"
        x-data="{
            themes: @js($themes),
            theme: document.documentElement.dataset.theme || @js($themes[0]),
            next() {
                this.theme = this.themes[(this.themes.indexOf(this.theme) + 1) % this.themes.length];
                document.documentElement.dataset.theme = this.theme;
                window.dispatchEvent(new CustomEvent('om-theme-changed', { detail: this.theme }));
                try { localStorage.setItem(@js($storageKey), this.theme); } catch (e) {}
            },
        }"
        x-on:click="next()"
        x-bind:aria-label="'Theme: ' + theme + '. Switch theme'"
        aria-label="Switch theme"
    >
        ◐ <span class="om-bar-hint" x-text="theme">{{ $themes[0] }}</span>
    </button>
</header>
