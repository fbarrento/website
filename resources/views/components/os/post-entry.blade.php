{{--
    A post in the ~/writing index: cover on the left, then date, tag, title and excerpt. One link.
    Stacks on phones. Hover lights the title and the cover border, like a post card.
--}}
@props([
    'href',
    'title',
    'date',
    'code',
    'path' => null,
    'tag' => null,
    'coverTag' => null,
    'shell' => false,
    'excerpt' => null,
])

@php
    $iso = $date instanceof \DateTimeInterface ? $date->format('Y-m-d') : $date;
@endphp

<a href="{{ $href }}" {{ $attributes->class('om-card grid items-start gap-5 [&>.om-cover]:aspect-[16/7] @min-[640px]:grid-cols-[minmax(0,260px)_minmax(0,1fr)] @min-[640px]:[&>.om-cover]:aspect-[16/10]') }}>
    <x-os.post-cover :$code :$path :tag="$coverTag" :$shell />
    <span class="flex min-w-0 flex-col gap-2.5">
        <span class="om-card-date">
            <time datetime="{{ $iso }}">{{ $iso }}</time>@if ($tag) · {{ $tag }}@endif
        </span>
        <span class="om-card-title">{{ $title }}</span>
        @if ($excerpt)
            <span class="om-muted line-clamp-3 text-[14px] leading-[1.65]">{{ $excerpt }}</span>
        @endif
    </span>
</a>
