@php
    /** @var \Illuminate\Support\Collection<string, \Illuminate\Support\Collection<int, array<string, mixed>>> $byOwner */
    $repositories = collect(config('projects.repositories'));
    $byOwner = $repositories->groupBy('owner');
    $total = $repositories->count();
@endphp

<x-os.layout :workspace="3">
    @seo([
        'title' => 'Projects',
        'description' => 'Open-source work by Francisco Barrento: Data Factory, SDKs for Laravel Cloud, Forge and Ortto, and agent kits for Laravel and Inertia.',
        'url' => route('projects'),
    ])

    <x-os.tiles class="min-[901px]:min-h-[calc(100svh-var(--bar-height))] items-start max-lg:grid-cols-1 lg:grid-cols-[minmax(0,1fr)_380px]">
        {{-- The listing: every repository, grouped by owner. --}}
        <x-os.window label="Projects" focused class="self-stretch [&>.om-window-body]:gap-0 [&>.om-window-body]:p-0">
            <div class="flex flex-1 flex-col gap-stack p-pane max-sm:p-pane-sm min-[901px]:px-8">
                <div class="flex flex-col gap-2">
                    <x-os.prompt>ls -la ~/projects</x-os.prompt>
                    <h1 class="text-title font-extrabold tracking-[-0.03em]">Projects</h1>
                    <p class="om-muted text-meta">
                        {{ $total }} public {{ Str::plural('repository', $total) }} on github. Packages and sdks for php, and agent kits for laravel and inertia.
                    </p>
                </div>

                @foreach ($byOwner as $owner => $repos)
                    <section class="flex flex-col gap-5" aria-labelledby="owner-{{ $owner }}">
                        <h2 id="owner-{{ $owner }}" class="om-muted text-meta flex items-center gap-3">
                            <a href="https://github.com/{{ $owner }}" rel="noopener">{{ $owner }}/ ↗</a>
                            <span class="h-px flex-1 bg-border" aria-hidden="true"></span>
                            <span>{{ $repos->count() }} {{ Str::plural('repo', $repos->count()) }}</span>
                        </h2>

                        <div class="flex flex-col gap-9">
                            @foreach ($repos as $repo)
                                @php
                                    $facts = collect([$repo['language'] ?? null, $repo['license'] ?? null, $repo['version'] ?? 'no release yet'])->filter();
                                @endphp
                                <article id="{{ $repo['name'] }}" class="flex scroll-mt-16 flex-col gap-2.5" aria-labelledby="repo-{{ $repo['name'] }}">
                                    <h3 id="repo-{{ $repo['name'] }}" class="text-card-title font-extrabold">
                                        <a href="https://github.com/{{ $owner }}/{{ $repo['name'] }}" rel="noopener" class="text-accent hover:underline hover:underline-offset-4">{{ $repo['name'] }} ↗</a>
                                    </h3>
                                    <p class="max-w-[72ch] text-[15px] leading-[1.65]">{{ $repo['description'] }}</p>
                                    <p class="om-muted text-meta">{{ $facts->implode(' · ') }}</p>

                                    @isset($repo['package'])
                                        <figure class="om-code max-w-[640px]" x-data="omYank">
                                            <div class="om-code-head">
                                                <span>install</span>
                                                <button type="button" x-on:click="yank" x-text="label" aria-label="Copy the install command">yank</button>
                                            </div>
                                            <pre class="px-3.5 py-3 text-[14px] break-all whitespace-pre-wrap"><span class="om-muted" aria-hidden="true">$ </span><code>composer require {{ $repo['package'] }}{{ ($repo['dev'] ?? false) ? ' --dev' : '' }}</code></pre>
                                        </figure>
                                    @endisset

                                    @if (! empty($repo['posts']))
                                        <div class="text-meta flex flex-col items-start gap-1">
                                            <span class="om-muted">read:</span>
                                            @foreach ($repo['posts'] as $post)
                                                <a href="{{ route('prezet.show', ['slug' => $post['slug']]) }}" class="underline decoration-[var(--text-muted)] underline-offset-4">{{ $post['title'] }}</a>
                                            @endforeach
                                        </div>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>

            <x-os.status-line file="projects/" filetype="dir" class="mt-auto">
                <x-slot:end>{{ $total }} {{ Str::plural('repo', $total) }}</x-slot:end>
            </x-os.status-line>
        </x-os.window>

        <div class="flex min-w-0 flex-col gap-[inherit] lg:sticky lg:top-[calc(var(--bar-height)+var(--gap-window))]">
            {{-- The repositories as a tree. Each one jumps to its entry. --}}
            <x-os.window label="Tree" sm>
                <x-os.prompt>tree ~/projects</x-os.prompt>
                <nav aria-label="Repositories" class="text-[14px] leading-[1.9]">
                    @foreach ($byOwner as $owner => $repos)
                        @php($lastOwner = $loop->last)
                        <span class="om-muted flex">{{ $lastOwner ? '└──' : '├──' }} {{ $owner }}/</span>
                        @foreach ($repos as $repo)
                            <a href="#{{ $repo['name'] }}" class="flex max-sm:min-h-10 max-sm:items-center">
                                <span class="om-muted whitespace-pre">{{ $lastOwner ? '    ' : '│   ' }}{{ $loop->last ? '└── ' : '├── ' }}</span>{{ $repo['name'] }}
                            </a>
                        @endforeach
                    @endforeach
                </nav>
            </x-os.window>

            <section class="om-subscribe" aria-labelledby="sponsor-title">
                <x-os.prompt class="text-meta">open ~/sponsor.md</x-os.prompt>
                <h2 id="sponsor-title" class="text-heading">Use one of these? Sponsor the work.</h2>
                <a href="{{ route('prezet.page', 'sponsor') }}" class="om-btn flex items-center justify-center text-on-accent hover:text-on-accent">[ sponsor ]</a>
            </section>
        </div>
    </x-os.tiles>
</x-os.layout>
