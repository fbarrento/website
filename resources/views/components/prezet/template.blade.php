<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ config('barrento-os.themes')[0] }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        {{-- Barrento OS theme: apply the saved choice before first paint. Themes live in config/barrento-os.php. --}}
        <script>
            (function () {
                const themes = @js(config('barrento-os.themes'));
                try {
                    const saved = localStorage.getItem(@js(config('barrento-os.storage_key')));
                    if (themes.includes(saved)) {
                        document.documentElement.dataset.theme = saved;
                    }
                } catch (e) {}
            })();
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link
            href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,400;0,500;0,700;0,800;1,400&display=swap"
            rel="stylesheet"
        />
        <link rel="preconnect" href="https://cdn.jsdelivr.net" />

        <x-prezet.meta />

        <link rel="icon" href="/storage/images/francisco.webp" type="image/webp" />
        <link rel="alternate" type="application/atom+xml" title="News" href="/feed" />

        <!-- Scripts -->
        @env('production')
            <!-- Google Tag Manager -->
            <script>
                (function (w, d, s, l, i) {
                    w[l] = w[l] || [];
                    w[l].push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
                    var f = d.getElementsByTagName(s)[0],
                        j = d.createElement(s),
                        dl = l != 'dataLayer' ? '&l=' + l : '';
                    j.async = true;
                    j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
                    f.parentNode.insertBefore(j, f);
                })(window, document, 'script', 'dataLayer', 'GTM-TQGPB9FN');
            </script>
            <!-- End Google Tag Manager -->
        @endenv

        <!-- Zoomable Plugin (example version) -->
        <script defer src="https://cdn.jsdelivr.net/npm/lite-youtube-embed@0.3.2/src/lite-yt-embed.min.js"></script>
        <script defer src="https://unpkg.com/@alpinejs/ui@3.14.8/dist/cdn.min.js"></script>
        @vite(['resources/css/prezet.css', 'resources/js/app.js'])
        @stack('jsonld')
        @livewireStyles

        <script>
            (function () {
                const stored = localStorage.getItem('theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                const useDark = stored === 'dark' || (stored === null && prefersDark);

                if (useDark) {
                    document.documentElement.classList.add('dark');
                }
            })();
        </script>
        <title></title>
    </head>
    <body class="dark:bg-background-dark overscroll-none font-sans antialiased">
        @env('production')
            <!-- Google Tag Manager (noscript) -->
            <noscript>
                <iframe
                    src="https://www.googletagmanager.com/ns.html?id=GTM-TQGPB9FN"
                    height="0"
                    width="0"
                    style="display: none; visibility: hidden"
                ></iframe>
            </noscript>
            <!-- End Google Tag Manager (noscript) -->
        @endenv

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

                        {{-- Search Modal - positioned at root level for full viewport overlay --}}
                        <div
                            x-cloak
                            x-show="searchOpen"
                            x-trap.inert.noscroll="searchOpen"
                            x-transition:enter="transition duration-300 ease-out"
                            x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100"
                            x-transition:leave="transition duration-200 ease-in"
                            x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                            x-bind:aria-hidden="!searchOpen"
                            x-on:keydown.esc.prevent.stop="closeCommandPalette()"
                            class="fixed inset-0 z-90 overflow-x-hidden overflow-y-auto bg-zinc-900/75 p-4 backdrop-blur-xs will-change-auto md:py-8 lg:px-8 lg:py-16"
                            tabindex="-1"
                            role="dialog"
                            aria-modal="true"
                        >
                            <x-prezet.search-modal-dialog />
                        </div>
                        {{-- END Search Modal --}}
                    </x-prezet.alpine>
                </div>
            </x-prezet.alpine>
        </div>
        @livewireScripts
        <script>
            document.addEventListener('livewire:initialized', () => {
                Livewire.on('newsletter-subscribed', (event) => {
                    if (event.track && typeof gtag !== 'undefined') {
                        gtag('event', 'newsletter_signup', {
                            event_category: 'engagement',
                            event_label: event.source,
                        });
                    }

                    @env('local')
                        console.log('Newsletter subscription:', event);
                    @endenv
                });
            });
        </script>
    </body>
</html>
