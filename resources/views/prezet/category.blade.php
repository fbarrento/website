@php
    /** @var \Prezet\Prezet\Data\DocumentData $document */
    /** @var string $body */
    /** @var string $name */
    /** @var \Illuminate\Support\Collection<string, \Illuminate\Support\Collection<int, \App\Writing\PostSummary>> $postsByYear */
    /** @var int $postCount */
    /** @var int $total */
    /** @var \Illuminate\Support\Collection<string, int> $categories */
    /** @var \Illuminate\Support\Collection<string, int> $tags */
    /** @var array<string, string> $categoryLinks */
    /** @var string|null $currentCategory */

    $frontmatter = $document->frontmatter;
@endphp

{{-- A category page: the ~/writing listing, scoped to one directory, with its README on top. --}}
<x-os.layout :workspace="2">
    @seo([
        'title' => $frontmatter->title,
        'description' => $frontmatter->excerpt,
        'url' => route('prezet.show', ['slug' => $document->slug]),
        'image' => url($frontmatter->image),
    ])

    <x-os.writing-index
        :posts-by-year="$postsByYear"
        :post-count="$postCount"
        :total="$total"
        :categories="$categories"
        :tags="$tags"
        :category-links="$categoryLinks"
        :current-category="$currentCategory"
        :dir="'writing/'.$name.'/'"
    >
        <x-slot:header>
            <x-os.prompt>cd ~/writing/{{ $name }} <span class="om-accent">&amp;&amp; ls -t</span></x-os.prompt>
            <h1 class="text-title font-extrabold tracking-[-0.03em] text-balance">{{ $frontmatter->title }}</h1>
            <p class="om-muted text-meta">
                {{ $postCount }} {{ Str::plural('post', $postCount) }} in {{ $name }}/
                · <a href="{{ route('prezet.index') }}" class="underline decoration-[var(--text-muted)] underline-offset-4">ls ~/writing</a>
            </p>

            @if (trim(strip_tags($body)) !== '')
                <div class="mt-3 flex flex-col gap-2">
                    <x-os.prompt class="text-meta">cat README.md</x-os.prompt>
                    <div class="om-text om-category-readme">
                        {!! $body !!}
                    </div>
                </div>
            @endif
        </x-slot:header>
    </x-os.writing-index>
</x-os.layout>
