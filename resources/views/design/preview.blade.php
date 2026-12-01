{{--
    Local-only component preview for the Barrento OS design system (route: /_design).
    Every fact and code line here is real: from the current home page and the posts themselves.
--}}
@php
    $facts = [
        'os' => 'Portugal · Europe/Lisbon',
        'host' => 'AxoGroup · uScore',
        'role' => 'Staff Software Engineer',
        'writes' => 'laravel, php, testing',
        'building' => 'PhpDevKits, PhpMCP',
        'family' => '2 daughters · Kika · Trevo',
    ];

    $now = [
        ['lead', 'tech lead on uscore at axogroup'],
        ['build', 'sdks and mcp servers: phpdevkits, phpmcp'],
        ['home', 'kika is 12, trevo is 2'],
    ];

    // Newest first. Numbers follow publication order; code lines are quoted from each post.
    $posts = [
        [
            'title' => 'From Laravel factories to framework-agnostic: building the Data Factory package',
            'short' => 'From Laravel factories to framework-agnostic',
            'date' => '2025-11-12',
            'href' => '/blog/testing/building-data-factory-package',
            'path' => '~/writing/data-factory-package.md',
            'code' => 'composer require fbarrento/data-factory --dev',
            'shell' => true,
            'tag' => '#003 · testing',
            'rowTag' => 'testing',
        ],
        [
            'title' => 'Building a fully-typed Laravel Cloud SDK: a learning journey',
            'short' => 'Building a fully-typed Laravel Cloud SDK',
            'date' => '2025-11-08',
            'href' => '/blog/build-a-fully-typed-laravel-cloud-sdk-a-learning-journey',
            'path' => '~/writing/laravel-cloud-sdk.md',
            'code' => 'gh repo clone phpdevkits/laravel-cloud-sdk',
            'shell' => true,
            'tag' => '#002 · laravel-cloud',
            'rowTag' => 'laravel-cloud',
        ],
        [
            'title' => 'Stop writing arrays in your tests: Laravel factories for data objects',
            'short' => 'Stop writing arrays in your tests',
            'date' => '2025-11-02',
            'href' => '/blog/stop-writing-arrays-in-your-tests-laravel-factories-for-data-objects',
            'path' => '~/writing/stop-writing-arrays.md',
            'code' => '$people = PersonData::factory()->count(54)->make();',
            'shell' => false,
            'tag' => '#001 · testing',
            'rowTag' => 'testing',
        ],
    ];
@endphp

<x-os.layout :workspace="1">
    {{-- The desktop: one viewport tall under the bar. --}}
    <x-os.tiles class="min-[901px]:min-h-[calc(100svh-var(--bar-height))] min-[901px]:grid-rows-[auto_1fr]">
        <x-os.window label="Terminal" focused class="row-span-2">
            <x-os.prompt>whoami</x-os.prompt>
            <x-os.name>Francisco</x-os.name>
            <x-os.prompt>fastfetch</x-os.prompt>
            <x-os.fetch :facts="$facts" />
            <x-os.prompt>_<x-os.cursor /></x-os.prompt>
        </x-os.window>

        <x-os.window label="Writing" sm class="[&_.om-window-body]:p-0 [&_.om-window-body]:gap-0">
            <div class="om-muted text-meta flex justify-between px-5 pt-3.5 pb-1.5">
                <span>~/writing</span>
                <span>{{ count($posts) }} files</span>
            </div>
            @foreach ($posts as $post)
                <x-os.post-row
                    :href="$post['href']"
                    :title="$post['short']"
                    :date="$post['date']"
                    :code="$post['code']"
                    :tag="$post['rowTag']"
                />
            @endforeach
            <x-os.status-line file="~/writing" filetype="dir" class="mt-auto">
                <x-slot:end><a href="/blog">all posts →</a></x-slot:end>
            </x-os.status-line>
        </x-os.window>

        <x-os.window label="Now" sm>
            <x-os.now-log :lines="$now" />
        </x-os.window>
    </x-os.tiles>

    {{-- Below the desktop: ordinary sections, each opening with a prompt. --}}
    <section id="writing" class="px-pane-sm sm:px-section flex flex-col gap-stack py-section" aria-label="Latest writing">
        <x-os.prompt>ls -t ~/writing <span class="om-accent">| head -3</span></x-os.prompt>
        <div class="grid gap-pane sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts as $post)
                <x-os.post-card
                    :href="$post['href']"
                    :title="$post['title']"
                    :date="$post['date']"
                    :code="$post['code']"
                    :path="$post['path']"
                    :tag="$post['tag']"
                    :shell="$post['shell']"
                />
            @endforeach
        </div>
    </section>
</x-os.layout>
