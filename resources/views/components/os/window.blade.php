{{--
    A tiled window: square, bordered, no title bar.
    Open the slot with an <x-os.prompt> or a file path that names what the window holds.
    Exactly one window per screen is `focused`; side windows are `sm`.
--}}
@props([
    'label',
    'focused' => false,
    'sm' => false,
])

<section {{ $attributes->class(['om-window', 'is-focused' => $focused, 'om-window-sm' => $sm]) }} aria-label="{{ $label }}">
    <div class="om-window-body">
        {{ $slot }}
    </div>
</section>
