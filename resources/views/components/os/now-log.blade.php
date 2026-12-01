{{--
    now.log: what Francisco is doing now, as tagged lines under `tail -f now.log`.
    `lines` is a list of [tag, text] pairs. Tags build (green), lead (yellow) and home (accent-2)
    are coloured; the tag word always carries the meaning. Three to five lowercase, true lines.
--}}
@props([
    'lines' => [],
])

@php
    // Pad every tag to the widest one so the text lines up.
    $width = collect($lines)->map(fn (array $line): int => mb_strlen($line[0]))->max() ?? 0;
@endphp

<div {{ $attributes->class('om-log') }}>
    <x-os.prompt>tail -f now.log</x-os.prompt>
    @foreach ($lines as [$tag, $text])
        <span><span class="t-{{ $tag }}">[{{ $tag }}]{!! str_repeat('&nbsp;', $width - mb_strlen($tag)) !!}</span> {{ $text }}</span>
    @endforeach
</div>
