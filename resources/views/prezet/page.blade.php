@php
    /** @var \Prezet\Prezet\Data\DocumentData $page */

    $frontmatter = $page->frontmatter;
    $file = basename($page->filepath);
    $path = '~/'.$file;

    // A page can bring its own side column: resources/views/prezet/pages/{slug}-aside.blade.php.
    $aside = 'prezet.pages.'.$page->slug.'-aside';
    $hasAside = view()->exists($aside);
@endphp

{{-- A standalone page (contentType: page) as a Neovim buffer, like an article without the post furniture. --}}
<x-os.layout :workspace="null" :file="$path" exit=":wq">
    @seo([
        'title' => $frontmatter->title,
        'description' => $frontmatter->excerpt,
        'url' => route('prezet.page', ['slug' => $page->slug]),
        'image' => $frontmatter->image ? route('prezet.image', ['path' => $frontmatter->image]) : null,
    ])

    <div @class(['om-tiles items-start', 'max-lg:grid-cols-1 lg:grid-cols-[minmax(0,1fr)_380px]' => $hasAside, 'grid-cols-1' => ! $hasAside])>
        <article class="om-window is-focused om-article flex flex-col" aria-labelledby="page-title">
            <div class="om-tabs">
                <span class="is-active">{{ $file }}</span>
                <a href="{{ route('home') }}">~</a>
            </div>

            <header class="om-article-head">
                <h1 id="page-title" class="om-article-title">
                    <span class="om-muted" aria-hidden="true"># </span>{{ $frontmatter->title }}
                </h1>
                @if ($frontmatter->excerpt)
                    <p class="om-article-lede">{{ $frontmatter->excerpt }}</p>
                @endif
            </header>

            <div class="om-prose">
                {!! $page->content !!}
            </div>

            <x-os.status-line :file="$file" filetype="markdown" class="mt-auto">
                <x-slot:end>utf-8</x-slot:end>
            </x-os.status-line>
        </article>

        @if ($hasAside)
            <aside class="flex min-w-0 flex-col gap-[inherit] lg:sticky lg:top-[calc(var(--bar-height)+var(--gap-window))]">
                @include($aside)
            </aside>
        @endif
    </div>
</x-os.layout>
