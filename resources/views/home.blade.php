@php
    /** @var array $author */
    /** @var \Prezet\Prezet\Data\DocumentData|null $about */
    /** @var \Illuminate\Support\HtmlString|null $aboutHtml */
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

    <h1 class="sr-only">{{ $author['name'] ?? 'Francisco Barrento' }}</h1>

    {{-- The desktop: one viewport tall under the bar. Dwindle: terminal left, writing and now.log right. --}}
    <x-os.tiles class="min-[901px]:min-h-[calc(100svh-var(--bar-height))] min-[901px]:grid-rows-[auto_1fr]">
        <x-os.window label="Terminal" focused class="row-span-2">
            <x-os.prompt>whoami</x-os.prompt>
            <x-os.name aria-hidden="true">Francisco</x-os.name>
            <x-os.prompt>fastfetch</x-os.prompt>
            <x-os.fetch :facts="config('home.facts')" />
        </x-os.window>

        <x-os.window label="Writing" sm class="[&_.om-window-body]:gap-0 [&_.om-window-body]:p-0">
            <div class="om-muted text-meta flex justify-between px-5 pt-3.5 pb-1.5">
                <span>~/writing</span>
                <span>{{ $postCount }} {{ Str::plural('file', $postCount) }}</span>
            </div>
            @foreach ($posts as $post)
                <x-os.post-row
                    :href="$post->href"
                    :title="$post->shortTitle"
                    :date="$post->date"
                    :code="$post->code"
                    :tag="$post->tag"
                />
            @endforeach
            <x-os.status-line file="~/writing" filetype="dir" class="mt-auto">
                <x-slot:end><a href="{{ route('prezet.index') }}">all posts →</a></x-slot:end>
            </x-os.status-line>
        </x-os.window>

        <x-os.window label="Now" sm>
            <x-os.now-log :lines="config('home.now')" />
            <x-os.prompt>_<x-os.cursor /></x-os.prompt>
        </x-os.window>
    </x-os.tiles>

    {{-- Below the desktop: ordinary sections, each opening with a prompt. --}}
    <div class="px-pane-sm sm:px-section flex flex-col gap-section py-section">
        <section id="writing" class="flex scroll-mt-16 flex-col gap-stack" aria-labelledby="writing-title">
            <h2 id="writing-title" class="sr-only">Latest writing</h2>
            <x-os.prompt>ls -t ~/writing <span class="om-accent">| head -{{ $posts->count() }}</span></x-os.prompt>
            <div class="grid gap-pane sm:grid-cols-2 lg:grid-cols-3">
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
            <a href="{{ route('prezet.index') }}" class="om-muted text-meta self-start">all posts →</a>
        </section>

        <section id="projects" class="flex scroll-mt-16 flex-col gap-stack" aria-labelledby="projects-title">
            <h2 id="projects-title" class="sr-only">Projects</h2>
            <x-os.prompt>ls -la ~/projects</x-os.prompt>
            <x-os.project-list :projects="config('home.projects')" />
        </section>

        <div class="grid gap-section lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)]">
            <section id="about" class="flex scroll-mt-16 flex-col gap-stack" aria-labelledby="about-title">
                <h2 id="about-title" class="sr-only">About</h2>
                <x-os.prompt>cat about.txt</x-os.prompt>
                @if ($aboutHtml)
                    <div class="om-text">{{ $aboutHtml }}</div>
                @endif
            </section>

            <section id="subscribe" class="scroll-mt-16 self-start" aria-labelledby="subscribe-title">
                <div class="om-subscribe">
                    <x-os.prompt class="text-meta">subscribe --every=2w</x-os.prompt>
                    <h2 id="subscribe-title" class="text-heading">
                        <span class="om-muted" aria-hidden="true">## </span>What I built, what broke, what I learned.
                    </h2>
                    <livewire:newsletter.subscribe variant="os" />
                </div>
            </section>
        </div>
    </div>
</x-os.layout>
