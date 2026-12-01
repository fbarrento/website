{{--
    Fastfetch: the dithered portrait as the logo, then user@host, key/value facts and the swatches.
    `facts` is an ordered [key => value] array: five to seven short, true lines. Values take
    inline markdown, so a fact can link: '[uScore](https://uscore.no)'.
    The portrait is a mask over `accent`, so it recolours with every theme. Never use the photo here.
--}}
@props([
    'facts' => [],
    'user' => 'francisco',
    'host' => 'barrento',
    'portraitLabel' => 'Francisco with Trevo the horse, dithered',
])

@php
    $mask = asset('images/portrait-mask.png');
    // Fixed order from the design: accent, accent-2, green, yellow, text, text-muted, border, bg.
    $swatches = ['accent', 'accent-2', 'green', 'yellow', 'text', 'text-muted', 'border', 'bg'];
@endphp

<div {{ $attributes->class('om-fetch') }}>
    <div
        class="om-portrait"
        role="img"
        aria-label="{{ $portraitLabel }}"
        style="-webkit-mask-image: url('{{ $mask }}'); mask-image: url('{{ $mask }}')"
    ></div>

    <div class="om-fetch-info">
        <span><b class="om-accent">{{ $user }}</b>@<b class="om-accent">{{ $host }}</b></span>
        <span class="om-muted" aria-hidden="true">{{ str_repeat('─', 18) }}</span>
        <dl>
            @foreach ($facts as $key => $value)
                <dt>{{ $key }}</dt>
                <dd>{!! trim(Str::inlineMarkdown($value, ['html_input' => 'escape'])) !!}</dd>
            @endforeach
        </dl>
        <div class="om-swatches" aria-hidden="true">
            @foreach ($swatches as $swatch)
                <span style="background: var(--{{ $swatch }})"></span>
            @endforeach
        </div>
    </div>
</div>
