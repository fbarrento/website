{{--
    A post as a row in the home page's ~/writing window: small cover, title, then date · tag.
    Titles may be cut to their first clause here; the full title lives on the card and the article.
--}}
@props([
    'href',
    'title',
    'date',
    'code',
    'tag' => null,
])

@php
    $iso = $date instanceof \DateTimeInterface ? $date->format('Y-m-d') : $date;
@endphp

<a href="{{ $href }}" {{ $attributes->class('om-row') }}>
    <x-os.post-cover :$code sm />
    <span class="flex flex-col gap-1">
        <span class="om-row-title">{{ $title }}</span>
        <span class="om-muted text-small">
            <time datetime="{{ $iso }}">{{ $iso }}</time>@if ($tag) · {{ $tag }}@endif
        </span>
    </span>
</a>
