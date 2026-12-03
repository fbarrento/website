{{--
    Site footer, on every page: three short listings (elsewhere, the site, what it runs on),
    then a closing line with how the session ends and the active theme. Credits Omarchy
    (never its logo, never its name as ours). `exit` is "exit 0", or ":wq" under a buffer.
--}}
@props([
    'exit' => 'exit 0',
])

@php
    $site = [
        ['label' => 'writing/', 'href' => route('prezet.index'), 'class' => 'is-dir'],
        ['label' => 'projects/', 'href' => route('projects'), 'class' => 'is-dir'],
        ['label' => 'about.md', 'href' => route('prezet.page', 'about'), 'class' => null],
        ['label' => 'sponsor.md', 'href' => route('prezet.page', 'sponsor'), 'class' => null],
        ['label' => 'subscribe*', 'href' => route('prezet.page', 'subscribe'), 'class' => 'is-exec'],
    ];
@endphp

<footer {{ $attributes->class('om-footer mx-auto w-full max-w-[1312px] px-pane-sm pt-12 pb-10 sm:px-section') }}>
    <div class="grid gap-x-10 gap-y-8 border-t border-border pt-8 sm:grid-cols-2 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)_minmax(0,1fr)]">
        <div class="flex flex-col gap-3">
            <x-os.prompt class="text-meta">ls ~/elsewhere</x-os.prompt>
            <nav aria-label="Elsewhere" class="grid grid-cols-2 gap-x-6 gap-y-1 text-[14px] min-[420px]:grid-cols-3">
                @foreach (config('home.elsewhere') as $name => $href)
                    <a href="{{ $href }}" rel="me noopener" class="flex min-h-9 items-center max-sm:min-h-10">{{ $name }}/ ↗</a>
                @endforeach
            </nav>
        </div>

        <div class="flex flex-col gap-3">
            <x-os.prompt class="text-meta">ls ~</x-os.prompt>
            <nav aria-label="Site" class="om-site grid grid-cols-2 gap-x-6 gap-y-1 text-[14px]">
                @foreach ($site as $link)
                    <a href="{{ $link['href'] }}" @class(['flex min-h-9 items-center max-sm:min-h-10', $link['class']])>{{ $link['label'] }}</a>
                @endforeach
            </nav>
        </div>

        <div class="flex flex-col gap-3">
            <x-os.prompt class="text-meta">uname -a</x-os.prompt>
            <p class="om-muted text-[14px] leading-[1.9]">
                laravel · prezet · livewire<br />
                tailwind · alpine<br />
                inspired by <a href="https://omarchy.org" rel="noopener" class="underline decoration-border underline-offset-4">omarchy ↗</a>
            </p>
        </div>
    </div>

    <div class="om-muted text-meta mt-8 flex flex-wrap items-center justify-between gap-x-6 gap-y-2" x-data>
        <span><span class="om-accent">{{ $exit }}</span> · made in portugal</span>
        <span>theme: <span x-text="$store.os.theme">{{ config('barrento-os.themes')[0] }}</span></span>
    </div>
</footer>
