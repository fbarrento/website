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
            <x-os.prompt class="mt-1.5">fastfetch</x-os.prompt>
            <x-os.fetch :facts="config('home.facts')" />
            <div class="flex flex-col gap-2">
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

        <x-os.window label="Latest writing" sm class="[&_.om-window-body]:gap-0 [&_.om-window-body]:p-0">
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
            <x-os.status-line file="writing/" class="mt-auto">
                <x-slot:end>utf-8 · md</x-slot:end>
            </x-os.status-line>
        </x-os.window>

        <x-os.window label="Now" sm>
            <x-os.now-log :lines="config('home.now')" />
            <x-os.prompt class="mt-auto">&#8203;<x-os.cursor /></x-os.prompt>
        </x-os.window>
    </x-os.tiles>

    {{-- Below the desktop: ordinary sections, each opening with a prompt. --}}
    <div class="mx-auto w-full max-w-[1312px] px-pane-sm sm:px-section">
        <section id="writing" class="flex scroll-mt-16 flex-col gap-7 pt-24 pb-20 max-sm:pt-16 max-sm:pb-14">
            <div class="flex items-baseline gap-4">
                <h2 class="text-body font-medium"><x-os.prompt>ls -t ~/writing <span class="om-accent">| head -{{ $posts->count() }}</span></x-os.prompt></h2>
                <a href="{{ route('prezet.index') }}" class="ml-auto text-[14px]">ls ~/writing →</a>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-os.post-card
                        :href="$post->href"
                        :title="$post->title"
                        :date="$post->date"
                        :code="$post->code"
                        :path="$post->path"
                        :tag="$post->coverTag()"
                        :shell="$post->shell"
                    />
                @endforeach
            </div>
        </section>

        <div class="grid gap-x-6 gap-y-8 pb-20 lg:grid-cols-12">
            <section id="projects" class="flex scroll-mt-16 flex-col lg:col-span-7">
                <h2 class="text-body mb-[18px] font-medium"><x-os.prompt>ls -la ~/projects</x-os.prompt></h2>
                <x-os.project-list :projects="config('home.projects')" />
            </section>

            <section id="subscribe" class="scroll-mt-16 self-start lg:col-span-4 lg:col-start-9" aria-labelledby="subscribe-title">
                <div class="om-subscribe">
                    <x-os.prompt class="text-meta">subscribe --every=2w</x-os.prompt>
                    <h2 id="subscribe-title" class="text-heading">What I built, what broke, what I learned.</h2>
                    <livewire:newsletter.subscribe variant="os" />
                </div>
            </section>
        </div>
    </div>
</x-os.layout>
