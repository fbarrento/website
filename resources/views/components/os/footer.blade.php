{{-- Site footer: social links as paths and the credit to Omarchy (never its logo or name as ours). --}}
<footer {{ $attributes->class('px-pane-sm sm:px-section text-meta flex flex-col gap-3 border-t border-border py-pane sm:flex-row sm:items-center sm:justify-between') }}>
    <nav class="flex flex-wrap gap-x-5 gap-y-2" aria-label="Elsewhere">
        @foreach (config('home.socials') as $name => $href)
            <a href="{{ $href }}" rel="me noopener">{{ $name }}/ ↗</a>
        @endforeach
    </nav>
    <p class="om-muted">
        © {{ now()->year }} francisco barrento · inspired by
        <a href="https://omarchy.org" rel="noopener" class="underline decoration-border underline-offset-4">omarchy ↗</a>
    </p>
</footer>
