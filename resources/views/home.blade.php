@php
    /** @var array $author */
    /** @var \Prezet\Prezet\Data\DocumentData|null $about */
    /** @var \Illuminate\Support\Collection<int, \App\Writing\PostSummary> $posts */
    /** @var int $postCount */
@endphp

<x-os.layout :workspace="1">
    @seo([
        'title' => $author['name'] ?? config('app.name', 'Laravel'),
        'description' => $about?->frontmatter->excerpt ?? 'Personal website and blog',
        'url' => route('home'),
        'image' => '/storage/images/francisco.webp',
    ])

    {{-- The desktop: one viewport tall under the bar. Dwindle: terminal left, writing and now.log right. --}}
    <x-os.tiles id="top" class="min-[901px]:min-h-[calc(100svh-var(--bar-height))] min-[901px]:grid-rows-[minmax(0,1.2fr)_minmax(0,1fr)]">
        <x-os.window label="Terminal" focused class="row-span-2 min-[901px]:[&>.om-window-body]:px-8">
            <x-os.prompt>whoami</x-os.prompt>
            <x-os.name tag="h1">Francisco<br />Barrento</x-os.name>
            <div class="flex flex-col gap-2 text-[15px]">
                <x-os.prompt>ls ~</x-os.prompt>
                <nav class="om-site flex flex-wrap gap-x-7 gap-y-1" aria-label="Site">
                    <a href="{{ route('prezet.index') }}" class="is-dir max-sm:flex max-sm:min-h-10 max-sm:items-center">writing/</a>
                    <a href="{{ route('projects') }}" class="is-dir max-sm:flex max-sm:min-h-10 max-sm:items-center">projects/</a>
                    <a href="#about" class="max-sm:flex max-sm:min-h-10 max-sm:items-center">about.txt</a>
                    <a href="{{ route('prezet.page', 'sponsor') }}" class="max-sm:flex max-sm:min-h-10 max-sm:items-center">sponsor.md</a>
                    <a href="#subscribe" class="is-exec max-sm:flex max-sm:min-h-10 max-sm:items-center">subscribe*</a>
                </nav>
            </div>
            <x-os.prompt class="mt-1.5">fastfetch</x-os.prompt>
            <x-os.fetch :facts="config('home.facts')" />
            <div id="about" class="flex scroll-mt-16 flex-col gap-2">
                <x-os.prompt>cat about.txt</x-os.prompt>
                <div class="om-text max-w-[80ch] gap-3 text-base leading-[1.65]">
                    @foreach (config('home.about') as $paragraph)
                        <p>{!! trim(Str::inlineMarkdown($paragraph, ['html_input' => 'escape'])) !!}</p>
                    @endforeach
                </div>
            </div>
            <div class="mt-auto flex flex-col gap-2 text-[14px]">
                <x-os.prompt>ls ~/elsewhere</x-os.prompt>
                <nav class="flex flex-wrap gap-x-7 gap-y-1" aria-label="Elsewhere">
                    @foreach (config('home.elsewhere') as $name => $href)
                        <a href="{{ $href }}" rel="me noopener" class="max-sm:flex max-sm:min-h-10 max-sm:items-center">{{ $name }}/ ↗</a>
                    @endforeach
                </nav>
            </div>
        </x-os.window>

        <x-os.window id="writing" label="Latest writing" sm class="scroll-mt-16 [&_.om-window-body]:gap-0 [&_.om-window-body]:p-0">
            <div class="om-muted text-meta flex justify-between px-5 pt-3.5 pb-1.5 max-sm:px-4 max-sm:text-small">
                <span>~/writing</span>
                <span>{{ $postCount }} {{ Str::plural('file', $postCount) }}</span>
            </div>
            @foreach ($posts as $post)
                <x-os.post-row
                    :href="$post->href"
                    :title="$post->shortTitle"
                    :full-title="$post->title"
                    :date="$post->date"
                    :code="$post->code"
                    :path="$post->path"
                    :tag="$post->tag"
                />
            @endforeach
            <x-os.status-line file="writing/" filetype="dir" class="mt-auto">
                <x-slot:end><a href="{{ route('prezet.index') }}">all posts →</a></x-slot:end>
            </x-os.status-line>
        </x-os.window>

        <x-os.window label="Now" sm>
            <x-os.now-log :lines="config('home.now')" />
            <x-os.prompt class="mt-auto">&#8203;<x-os.cursor /></x-os.prompt>
        </x-os.window>
    </x-os.tiles>

    {{-- Below the desktop: a second row of windows, the projects and the newsletter. --}}
    <x-os.tiles class="items-start pt-0 max-lg:grid-cols-1 lg:grid-cols-[minmax(0,1fr)_380px] max-sm:pt-0">
        <x-os.window id="projects" label="Projects" class="scroll-mt-16">
            <x-os.prompt>ls -la ~/projects</x-os.prompt>
            <x-os.project-list :projects="config('home.projects')" />
            <a href="{{ route('projects') }}" class="text-[14px]">ls ~/projects →</a>
        </x-os.window>

        <section id="subscribe" class="om-subscribe scroll-mt-16" aria-labelledby="subscribe-title">
            <x-os.prompt class="text-meta">subscribe --every=2w</x-os.prompt>
            <h2 id="subscribe-title" class="text-heading">What I built, what broke, what I learned.</h2>
            <livewire:newsletter.subscribe variant="os" />
        </section>
    </x-os.tiles>
</x-os.layout>
