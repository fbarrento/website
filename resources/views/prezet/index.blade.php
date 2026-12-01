@php
    /** @var \Illuminate\Support\Collection<string, \Illuminate\Support\Collection<int, \App\Writing\PostSummary>> $postsByYear */
    /** @var int $postCount */
    /** @var int $total */
    /** @var \Illuminate\Support\Collection<string, int> $categories */
    /** @var \Illuminate\Support\Collection<string, int> $tags */
    /** @var string|null $currentCategory */
    /** @var string|null $currentTag */

    $filtered = $currentCategory !== null || $currentTag !== null;
    $flags = collect(['category' => $currentCategory, 'tag' => $currentTag])->filter();
    $flagLine = $flags->map(fn (string $value, string $flag): string => "--{$flag}={$value}")->implode(' ');
@endphp

<x-os.layout :workspace="2">
    @seo([
        'title' => $filtered ? 'Writing · '.$flags->implode(' · ') : 'Writing',
        'description' => 'Posts by Francisco Barrento on Laravel, PHP and testing: what I built, what broke and what I learned.',
        'url' => route('prezet.index', $flags->all()),
    ])

    <x-os.tiles class="min-[901px]:min-h-[calc(100svh-var(--bar-height))] max-lg:grid-cols-1 lg:grid-cols-[minmax(0,1fr)_380px]">
        {{-- The listing: every post, newest first, grouped by year. --}}
        <x-os.window label="Writing" focused class="[&>.om-window-body]:gap-0 [&>.om-window-body]:p-0">
            <div class="flex flex-1 flex-col gap-stack p-pane max-sm:p-pane-sm min-[901px]:px-8">
                <div class="flex flex-col gap-2">
                    <x-os.prompt>
                        ls -t ~/writing @if ($filtered)<span class="om-accent">{{ $flagLine }}</span>@endif
                    </x-os.prompt>
                    <h1 class="text-title font-extrabold tracking-[-0.03em]">Writing</h1>
                    <p class="om-muted text-meta">
                        @if ($filtered)
                            {{ $postCount }} of {{ $total }} {{ Str::plural('post', $total) }}
                            · <a href="{{ route('prezet.index') }}" class="underline decoration-[var(--text-muted)] underline-offset-4">clear filter</a>
                        @else
                            {{ $total }} {{ Str::plural('post', $total) }} on laravel, php and testing. What I built, what broke, what I learned.
                        @endif
                    </p>
                </div>

                @forelse ($postsByYear as $year => $posts)
                    <section class="flex flex-col gap-5" aria-labelledby="year-{{ $year }}">
                        <h2 id="year-{{ $year }}" class="om-muted text-meta flex items-center gap-3">
                            <span>{{ $year }}</span>
                            <span class="h-px flex-1 bg-border" aria-hidden="true"></span>
                            <span>{{ $posts->count() }} {{ Str::plural('file', $posts->count()) }}</span>
                        </h2>
                        <div class="flex flex-col gap-9">
                            @foreach ($posts as $post)
                                <x-os.post-entry
                                    :href="$post->href"
                                    :title="$post->title"
                                    :date="$post->date"
                                    :code="$post->code"
                                    :path="$post->path"
                                    :tag="$post->tag"
                                    :cover-tag="$post->coverTag()"
                                    :shell="$post->shell"
                                    :excerpt="$post->excerpt"
                                />
                            @endforeach
                        </div>
                    </section>
                @empty
                    <p class="om-muted">
                        ls: no posts with {{ $flagLine }}.
                        <a href="{{ route('prezet.index') }}" class="om-accent">ls ~/writing →</a>
                    </p>
                @endforelse
            </div>

            <x-os.status-line file="writing/" filetype="dir">
                <x-slot:end>{{ $postCount }} {{ Str::plural('file', $postCount) }}</x-slot:end>
            </x-os.status-line>
        </x-os.window>

        <div class="flex min-w-0 flex-col gap-[inherit]">
            {{-- Categories as a directory tree. Each one filters the listing. --}}
            <x-os.window label="Categories" sm>
                <x-os.prompt>tree -d ~/writing</x-os.prompt>
                <nav aria-label="Categories" class="text-[14px] leading-[1.9]">
                    <a
                        href="{{ route('prezet.index') }}"
                        @class(['flex justify-between', 'text-accent font-bold' => ! $filtered])
                        @if (! $filtered) aria-current="page" @endif
                    >
                        <span>~/writing</span>
                        <span class="om-muted">{{ $total }}</span>
                    </a>
                    @foreach ($categories as $category => $count)
                        @php($active = $currentCategory === $category)
                        <a
                            href="{{ route('prezet.index', ['category' => $category]) }}"
                            @class(['flex justify-between', 'text-accent font-bold' => $active])
                            @if ($active) aria-current="page" @endif
                        >
                            <span><span class="om-muted font-normal">{{ $loop->last ? '└──' : '├──' }}</span> {{ $category }}/</span>
                            <span class="om-muted">{{ $count }}</span>
                        </a>
                    @endforeach
                </nav>
            </x-os.window>

            {{-- Tags, most used first. --}}
            <x-os.window label="Tags" sm>
                <x-os.prompt>ls ~/writing --tags</x-os.prompt>
                <nav aria-label="Tags" class="flex flex-wrap gap-x-4 gap-y-1 text-[14px]">
                    @foreach ($tags as $tag => $count)
                        @php($active = $currentTag === $tag)
                        <a
                            href="{{ route('prezet.index', ['tag' => $tag]) }}"
                            @class(['max-sm:flex max-sm:min-h-10 max-sm:items-center', 'text-accent font-bold' => $active])
                            @if ($active) aria-current="page" @endif
                        >
                            {{ $tag }}<span class="om-muted font-normal"> {{ $count }}</span>
                        </a>
                    @endforeach
                </nav>
            </x-os.window>

            <section class="om-subscribe" aria-labelledby="subscribe-title">
                <x-os.prompt class="text-meta">subscribe --every=2w</x-os.prompt>
                <h2 id="subscribe-title" class="text-heading">What I built, what broke, what I learned.</h2>
                <livewire:newsletter.subscribe variant="os" />
            </section>
        </div>
    </x-os.tiles>
</x-os.layout>
