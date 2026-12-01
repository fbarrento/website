<!DOCTYPE html>
{{-- `dark` is permanent: Barrento OS themes are all dark, and old pages keep their dark: styles until rebuilt. --}}
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ config('barrento-os.themes')[0] }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="dark:bg-background-dark overscroll-none font-sans antialiased">
        @include('partials.body-start')

        <div class="min-h-screen">
            <x-prezet.alpine>
                <div class="relative text-gray-800 antialiased dark:text-gray-400">
                    <x-prezet.alpine>
                        {{-- Alpine.js only. No layout markup added by this component --}}

                        {{-- Inside this scope so ⌕ search reaches the palette below. --}}
                        <x-os.waybar class="om sticky top-0 z-30" />

                        <main class="relative mx-auto max-w-6xl px-6 pt-6 lg:px-4 xl:px-4">
                            {{ $slot }}
                        </main>

                        @include('partials.search-modal')
                    </x-prezet.alpine>
                </div>
            </x-prezet.alpine>
        </div>
        @include('partials.body-end')
    </body>
</html>
