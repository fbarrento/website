{{--
    Barrento OS page layout: full-width desktop on the bg ground, Waybar on top.
    `workspace` marks the active bar workspace (1 home … 5 about).
--}}
@props([
    'workspace' => 1,
    'file' => null,
    'exit' => 'exit 0',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ config('barrento-os.themes')[0] }}">
    <head>
        @include('partials.head')
    </head>
    <body class="om min-h-screen overscroll-none">
        @include('partials.body-start')

        <x-prezet.alpine>
            <x-os.waybar :current="$workspace" :$file class="sticky top-0 z-30" />

            <main {{ $attributes }}>
                {{ $slot }}
            </main>

            <x-os.footer :$exit />
        </x-prezet.alpine>

        <x-os.overlays />

        @include('partials.body-end')
    </body>
</html>
