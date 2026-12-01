{{--
    A post as a row in the home page's ~/writing window: small cover, title, then date · tag.
    `title` may be cut to its first clause; pass `fullTitle` and `path` for phones, where rows become
    stacked cards with a wide cover and the whole title.
--}}
@props([
    'href',
    'title',
    'date',
    'code',
    'tag' => null,
    'fullTitle' => null,
    'path' => null,
])

@php
    $iso = $date instanceof \DateTimeInterface ? $date->format('Y-m-d') : $date;
@endphp

<a href="{{ $href }}" {{ $attributes->class('om-row') }}>
    <x-os.post-cover :$code :$path sm />
    <span class="flex flex-col gap-1">
        <span class="om-row-title">
            @if ($fullTitle)
                <span class="om-row-short">{{ $title }}</span>
                <span class="om-row-full">{{ $fullTitle }}</span>
            @else
                {{ $title }}
            @endif
        </span>
        <span class="om-muted text-small">
            <time datetime="{{ $iso }}">{{ $iso }}</time>@if ($tag) · {{ $tag }}@endif
        </span>
    </span>
</a>
