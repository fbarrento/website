@php
    /** @var string $body */
    /** @var array $headings */
    /** @var string $linkedData */
    /** @var \Prezet\Prezet\Data\DocumentData $document */
    /** @var array|null $author */
    /** @var \App\Writing\PostSummary|null $post */
    /** @var \Illuminate\Support\Collection<int, \App\Writing\PostSummary> $others */
    /** @var int $readMinutes */
    /** @var string $sourceUrl */

    $frontmatter = $document->frontmatter;
    $path = $post?->path ?? '~/writing/'.basename($document->slug).'.md';
    $file = basename($path);
    $name = basename($path, '.md');

    // "Stop writing arrays: Laravel factories for Data Objects" → the part after the colon in accent.
    [$titleHead, $titleTail] = str_contains($frontmatter->title, ':')
        ? [Str::before($frontmatter->title, ':').':', mb_ltrim(Str::after($frontmatter->title, ':'))]
        : [$frontmatter->title, null];
@endphp

<x-os.layout :workspace="2" :file="$path" exit=":wq">
    @seo([
        'title' => $frontmatter->title,
        'description' => $frontmatter->excerpt,
        'url' => route('prezet.show', ['slug' => $document->slug]),
        'image' => url($frontmatter->image),
    ])

    @push('jsonld')
        <script type="application/ld+json">
            {!! $linkedData !!}
        </script>
    @endpush

    <div id="top" class="om-tiles items-start max-lg:grid-cols-1 lg:grid-cols-[minmax(0,1fr)_380px]">
        {{-- The buffer: the post open in Neovim. --}}
        <article class="om-window is-focused om-article flex flex-col" aria-labelledby="post-title">
            <div class="om-tabs">
                <span class="is-active">{{ $file }}</span>
                <a href="{{ route('prezet.index') }}">~/writing</a>
            </div>

            <header class="om-article-head">
                <div class="om-frontmatter max-w-[760px]">
                    <div>---</div>
                    <div><b>date:</b> <time datetime="{{ $document->createdAt->format('Y-m-d') }}">{{ $document->createdAt->format('Y-m-d') }}</time></div>
                    @if ($author)
                        <div><b>author:</b> {{ Str::lower($author['name']) }}</div>
                    @endif
                    @if ($document->category)
                        <div><b>category:</b> <a href="{{ route('prezet.index', ['category' => Str::lower($document->category)]) }}">{{ Str::lower($document->category) }}</a></div>
                    @endif
                    @if ($frontmatter->tags)
                        <div>
                            <b>tags:</b> [@foreach ($frontmatter->tags as $tag)<a href="{{ route('prezet.index', ['tag' => Str::lower($tag)]) }}">{{ Str::lower($tag) }}</a>@if (! $loop->last), @endif@endforeach]
                        </div>
                    @endif
                    <div><b>read:</b> {{ $readMinutes }} min</div>
                    <div>---</div>
                </div>

                <h1 id="post-title" class="om-article-title">
                    <span class="om-muted" aria-hidden="true"># </span>{{ $titleHead }}
                    @if ($titleTail)
                        <span class="om-accent">{{ $titleTail }}</span>
                    @endif
                </h1>

                @if ($frontmatter->excerpt)
                    <p class="om-article-lede">{{ $frontmatter->excerpt }}</p>
                @endif
            </header>

            {{-- The post's cover line: its signature command or line of code. --}}
            @if ($post)
                <figure class="om-code om-article-cover" aria-label="Cover">
                    <div class="om-code-head">{{ $post->path }}</div>
                    <div class="om-article-cover-code">
                        @if ($post->shell)
                            <span class="om-muted">$</span>
                        @endif
                        {{ $post->code }}
                    </div>
                </figure>
            @endif

            <div class="om-prose">
                {!! $body !!}
            </div>

            {{-- Neovim's status line. The last segment tracks the scroll: Top, NN% or Bot. --}}
            <div
                class="om-status mt-auto"
                x-data="omScrollPosition"
                x-on:scroll.window.passive="update"
                x-on:resize.window.passive="update"
            >
                <span class="mode">NORMAL</span>
                <span class="truncate">{{ $file }}</span>
                <span class="om-muted">markdown</span>
                <span class="end">utf-8</span>
                <span class="om-status-pos" x-text="position">Top</span>
            </div>
        </article>

        <aside class="flex min-w-0 flex-col gap-[inherit] lg:sticky lg:top-[calc(var(--bar-height)+var(--gap-window))]">
            {{-- Outline: the h2s and h3s; the one being read lights up. --}}
            @if ($headings)
                <x-os.window label="Outline" sm class="max-lg:hidden">
                    <x-os.prompt class="text-meta">outline</x-os.prompt>
                    <nav aria-label="On this page" class="om-outline">
                        <a href="#top" class="is-title">
                            <span>#</span>
                            <span>{{ $titleHead === $frontmatter->title ? $frontmatter->title : mb_rtrim($titleHead, ':') }}</span>
                        </a>
                        @foreach ($headings as $heading)
                            <a
                                href="#{{ $heading['id'] }}"
                                x-bind:class="{ 'is-active': activeHeading === @js($heading['id']) }"
                            >
                                <span class="om-muted">##</span>
                                <span>{{ $heading['title'] }}</span>
                            </a>
                            @foreach ($heading['children'] ?? [] as $child)
                                <a
                                    href="#{{ $child['id'] }}"
                                    class="is-sub"
                                    x-bind:class="{ 'is-active': activeHeading === @js($child['id']) }"
                                >
                                    <span class="om-muted">###</span>
                                    <span>{{ $child['title'] }}</span>
                                </a>
                            @endforeach
                        @endforeach
                    </nav>
                </x-os.window>
            @endif

            {{-- finger francisco: who wrote it. --}}
            <x-os.window label="Author" sm>
                <x-os.prompt class="text-meta">finger francisco</x-os.prompt>
                <div class="flex items-center gap-3.5">
                    <span
                        class="om-finger-portrait"
                        role="img"
                        aria-label="Francisco with Trevo the horse, dithered"
                        style="-webkit-mask-image: url('{{ asset('images/portrait-mask.png') }}'); mask-image: url('{{ asset('images/portrait-mask.png') }}')"
                    ></span>
                    <span class="text-meta leading-[1.6]">
                        <a href="{{ route('home') }}" class="om-accent font-bold">Francisco Barrento</a><br />
                        staff software engineer at <a href="https://axogroup.com" rel="noopener" class="underline decoration-[var(--text-muted)] underline-offset-4">AxoGroup</a>, writing from Portugal
                    </span>
                </div>
                <span class="om-muted text-meta">plan: sdks and mcp servers: phpdevkits, phpmcp</span>
                <span class="text-meta">
                    <a href="{{ $sourceUrl }}" rel="noopener" class="underline decoration-[var(--text-muted)] underline-offset-4">edit on github ↗</a>
                    · <a href="{{ config('home.elsewhere.phpdevkits') }}" rel="noopener" class="underline decoration-[var(--text-muted)] underline-offset-4">phpdevkits ↗</a>
                </span>
            </x-os.window>

            <section class="om-subscribe om-subscribe-quiet" aria-labelledby="subscribe-title">
                <x-os.prompt class="text-meta">subscribe --every=2w</x-os.prompt>
                <h2 id="subscribe-title" class="text-card-title">Liked this one? Get the next in your inbox.</h2>
                <livewire:newsletter.subscribe variant="os" />
            </section>
        </aside>
    </div>

    {{-- More writing: the other posts. --}}
    @if ($others->isNotEmpty())
        <div class="mx-auto w-full max-w-[1312px] px-pane-sm sm:px-section">
            <section class="flex flex-col gap-6 pt-16 pb-16 sm:pt-[70px]" aria-labelledby="more-writing">
                <h2 id="more-writing" class="text-body font-medium">
                    <x-os.prompt>ls ~/writing <span class="om-accent">| grep -v {{ $name }}</span></x-os.prompt>
                </h2>
                <div class="grid gap-6 sm:grid-cols-2">
                    @foreach ($others as $other)
                        <x-os.post-card
                            class="[&_.om-cover]:aspect-[16/6]"
                            :href="$other->href"
                            :title="$other->title"
                            :date="$other->date"
                            :code="$other->code"
                            :path="$other->path"
                            :tag="$other->coverTag()"
                            :shell="$other->shell"
                        />
                    @endforeach
                </div>
            </section>
        </div>
    @endif
</x-os.layout>
