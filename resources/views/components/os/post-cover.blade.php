{{--
    A post thumbnail drawn from the post itself: its signature command or line of code.
    Never invent code the post doesn't contain. `shell` prefixes a muted "$".
    `sm` is the small, code-only version for ~/writing rows (its path shows only on phones).
--}}
@props([
    'code',
    'path' => null,
    'tag' => null,
    'shell' => false,
    'sm' => false,
])

<span {{ $attributes->class(['om-cover', 'is-sm' => $sm]) }}>
    @if ($path)
        <span class="om-cover-path">{{ $sm ? basename($path) : $path }}</span>
    @endif
    <span class="om-cover-code">@if ($shell)<span class="om-muted">$</span> @endif{{ $code }}</span>
    @if ($tag && ! $sm)
        <span class="om-cover-tag">{{ $tag }}</span>
    @endif
</span>
