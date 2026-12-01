@php
    /** @var \Illuminate\Support\Collection<string, \Illuminate\Support\Collection<int, \App\Writing\PostSummary>> $postsByYear */
    /** @var int $postCount */
    /** @var int $total */
    /** @var \Illuminate\Support\Collection<string, int> $categories */
    /** @var \Illuminate\Support\Collection<string, int> $tags */
    /** @var array<string, string> $categoryLinks */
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

    <x-os.writing-index
        :posts-by-year="$postsByYear"
        :post-count="$postCount"
        :total="$total"
        :categories="$categories"
        :tags="$tags"
        :category-links="$categoryLinks"
        :current-category="$currentCategory"
        :current-tag="$currentTag"
    >
        <x-slot:header>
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
        </x-slot:header>
    </x-os.writing-index>
</x-os.layout>
