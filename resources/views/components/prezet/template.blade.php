<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ config('barrento-os.themes')[0] }}">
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

                        {{-- Sticky header: takes up its own space (not fixed), and aligns with main container --}}
                        <header
                            class="bg-background-light/95 dark:bg-background-dark/95 supports-[backdrop-filter]:bg-background-light/75 dark:supports-[backdrop-filter]:bg-background-dark/75 sticky top-0 z-30 backdrop-blur"
                        >
                            <div class="mx-auto max-w-6xl px-6 lg:px-4 xl:px-4">
                                <x-prezet.header :document="[]" />
                            </div>
                        </header>

                        <main class="relative mx-auto max-w-6xl px-6 lg:px-4 xl:px-4">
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
