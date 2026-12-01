{{--
    The top bar: workspaces, the clock in Portugal time, search and theme.
    `current` is the active workspace number (1 home … 5 about). Left out, it follows
    the route: 1 on the home page, 2 on blog pages, 3 on projects, 4 on the sponsor page, 5 on the about page, none elsewhere.
    Each workspace is a link showing its number and, from 1000px up, its name.
    ⌕ search opens the Launcher and ◐ the ThemePicker (<x-os.overlays>, via Alpine.store('os')).
    `file` (e.g. "~/writing/post.md") replaces the workspace labels with "nvim <file>", as on the article page.
--}}
@props([
    'current' => null,
    'file' => null,
])

@php
    $current ??= match (true) {
        request()->routeIs('home') => 1,
        request()->routeIs('prezet.index', 'prezet.show') => 2,
        request()->routeIs('projects') => 3,
        request()->routeIs('prezet.page') && request()->route('slug') === 'sponsor' => 4,
        request()->routeIs('prezet.page') && request()->route('slug') === 'about' => 5,
        default => null,
    };

    $workspaces = config('barrento-os.workspaces');
    $timezone = config('barrento-os.timezone');
    $themes = config('barrento-os.themes');
@endphp

<header {{ $attributes->class('om-bar') }}>
    <nav class="om-ws" aria-label="Workspaces">
        @foreach ($workspaces as $number => $workspace)
            <a
                href="{{ $workspace['href'] }}"
                aria-label="{{ $number }} {{ $workspace['label'] }}"
                @if ($number === $current) aria-current="page" @endif
            ><span>{{ $number }}</span><span class="om-ws-label" aria-hidden="true">{{ $workspace['label'] }}</span></a>
        @endforeach
    </nav>

    @if ($file)
        <span class="om-muted om-bar-hint om-bar-file truncate">nvim {{ $file }}</span>
    @endif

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

    <button
        type="button"
        class="om-bar-btn"
        aria-label="Search"
        aria-haspopup="dialog"
        x-data
        x-on:click="$store.os.openLauncher($el)"
    >
        <span class="om-bar-icon" aria-hidden="true">⌕</span> <span class="om-bar-hint">search</span> <span class="om-muted om-bar-hint">ctrl+k</span>
    </button>

    <button
        type="button"
        class="om-bar-btn"
        aria-haspopup="dialog"
        x-data
        x-on:click="$store.os.openPicker($el)"
        x-bind:aria-label="'Theme: ' + $store.os.theme + '. Choose a theme'"
        aria-label="Choose a theme"
    >
        <span class="om-bar-icon" aria-hidden="true">◐</span> <span class="om-bar-hint" x-text="$store.os.theme">{{ $themes[0] }}</span>
    </button>
</header>
