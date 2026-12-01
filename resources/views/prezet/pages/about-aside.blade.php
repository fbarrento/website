{{-- Side column of the about page: fastfetch (portrait and facts) and now.log, from config/home.php. --}}
<x-os.window label="Fastfetch" sm>
    <x-os.prompt class="text-meta">fastfetch</x-os.prompt>
    <x-os.fetch :facts="config('home.facts')" class="flex-col [&_.om-fetch-info]:text-[14px] [&_.om-portrait]:w-full" />
</x-os.window>

<x-os.window label="Now" sm>
    <x-os.now-log :lines="config('home.now')" />
</x-os.window>
