{{-- Local-only component preview for the Barrento OS design system (route: /_design). --}}
<x-prezet.template>
    <div class="om flex flex-col gap-tile py-tile">
        <x-os.waybar :current="1" />

        <x-os.tiles class="p-0!">
            <x-os.window label="Terminal" focused class="row-span-2">
                <x-os.prompt>whoami</x-os.prompt>
                <span class="text-display max-sm:text-display-mobile text-accent">Francisco<x-os.cursor /></span>
                <x-os.prompt>cat about.txt</x-os.prompt>
                <p>
                    I'm a Staff Software Engineer and Tech Lead at AxoGroup, where I work on uScore, a personal
                    finance platform for people across the Nordics.
                </p>
            </x-os.window>

            <x-os.window label="Writing" sm>
                <x-os.prompt>ls -t ~/writing <span class="om-accent">| head -2</span></x-os.prompt>
                <a href="/blog" class="flex flex-col">
                    <span class="om-muted text-meta">2025-11-12</span>
                    <span class="font-bold">From Laravel factories to framework-agnostic</span>
                </a>
                <a href="/blog" class="flex flex-col">
                    <span class="om-muted text-meta">2025-11-08</span>
                    <span class="font-bold">Building a fully-typed Laravel Cloud SDK</span>
                </a>
                <x-os.status-line file="~/writing" filetype="dir">
                    <x-slot:end><a href="/blog">all posts →</a></x-slot:end>
                </x-os.status-line>
            </x-os.window>

            <x-os.window label="Prompt states" sm>
                <x-os.prompt>echo $SHELL</x-os.prompt>
                <span>Side windows keep the quiet border.</span>
                <x-os.prompt>_<x-os.cursor /></x-os.prompt>
            </x-os.window>
        </x-os.tiles>
    </div>
</x-prezet.template>
