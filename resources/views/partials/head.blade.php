{{-- Shared <head> contents for every page layout. --}}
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
