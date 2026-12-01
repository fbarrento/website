{{-- The tiling area: a grid whose gaps show the bg desktop. Holds <x-os.window>s. --}}
<div {{ $attributes->class('om-tiles') }}>
    {{ $slot }}
</div>
