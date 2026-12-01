{{--
    The site's mark: the name in display type and accent, followed by the cursor. Fits its window.
    `tag` is h1 on the home page, where the name is the page heading.
--}}
@props([
    'tag' => 'span',
])

<{{ $tag }} {{ $attributes->class('om-name') }}>{{ $slot }}<x-os.cursor /></{{ $tag }}>
