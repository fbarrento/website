{{--
    Site footer, also the "about" workspace target. Names the active theme and credits Omarchy
    (never its logo, never its name as ours). `exit` is how the session ends: "exit 0", or ":wq" under an article.
--}}
@props([
    'exit' => 'exit 0',
])
<footer id="about" {{ $attributes->class('text-meta om-muted mx-auto w-full max-w-[1312px] scroll-mt-16 px-pane-sm pb-12 sm:px-section') }}>
    <div class="flex flex-col gap-2 border-t border-border pt-[22px] sm:flex-row sm:justify-between">
        <span x-data>
            {{ $exit }} · made in portugal · theme: <span x-text="$store.os.theme">{{ config('barrento-os.themes')[0] }}</span>
        </span>
        <span>
            built with laravel + prezet · inspired by
            <a href="https://omarchy.org" rel="noopener" class="underline decoration-border underline-offset-4">omarchy ↗</a>
        </span>
    </div>
</footer>
