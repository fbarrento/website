{{--
    The Neovim status line at the foot of the ~/writing window and the article buffer.
    Put an optional link (e.g. "all posts →") in the `end` slot.
--}}
@props([
    'file',
    'filetype' => null,
    'mode' => 'NORMAL',
])

<div {{ $attributes->class('om-status') }}>
    <span class="mode">{{ $mode }}</span>
    <span>{{ $file }}</span>
    @if ($filetype)
        <span class="om-muted">{{ $filetype }}</span>
    @endif
    @if (isset($end) && $end->isNotEmpty())
        <span class="end">{{ $end }}</span>
    @endif
</div>
