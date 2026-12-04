{{-- Side column of the subscribe page: the form, then the latest posts as a sample of what arrives. --}}
@php($latest = resolve(\App\Writing\Writing::class)->latest(3))

<section class="om-subscribe" aria-labelledby="subscribe-title">
    <x-os.prompt class="text-meta">subscribe --every=2w</x-os.prompt>
    <h2 id="subscribe-title" class="text-heading">What I built, what broke, what I learned.</h2>
    <livewire:newsletter.subscribe variant="os" />
</section>

@if ($latest->isNotEmpty())
    <x-os.window label="Latest writing" sm class="[&_.om-window-body]:gap-0 [&_.om-window-body]:p-0">
        <div class="om-muted text-meta flex justify-between px-5 pt-3.5 pb-1.5 max-sm:px-4">
            <x-os.prompt>ls -t ~/writing | head -{{ $latest->count() }}</x-os.prompt>
        </div>
        @foreach ($latest as $post)
            <x-os.post-row
                :href="$post->href"
                :title="$post->shortTitle"
                :full-title="$post->title"
                :date="$post->date"
                :code="$post->code"
                :path="$post->path"
                :tag="$post->tag"
                class="grid-cols-1 [&>.om-cover]:hidden"
            />
        @endforeach
    </x-os.window>
@endif
