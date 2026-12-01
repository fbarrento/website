{{--
    A post in a grid: cover, ISO date and the full title. The whole card is one link. No excerpt.
    `date` takes a date object or a YYYY-MM-DD string.
--}}
@props([
    'href',
    'title',
    'date',
    'code',
    'path' => null,
    'tag' => null,
    'shell' => false,
])

@php
    $iso = $date instanceof \DateTimeInterface ? $date->format('Y-m-d') : $date;
@endphp

<a href="{{ $href }}" {{ $attributes->class('om-card') }}>
    <x-os.post-cover :$code :$path :$tag :$shell />
    <time class="om-card-date" datetime="{{ $iso }}">{{ $iso }}</time>
    <span class="om-card-title">{{ $title }}</span>
</a>
