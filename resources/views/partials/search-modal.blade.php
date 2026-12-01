{{-- Must sit inside <x-prezet.alpine>: it reads searchOpen and closeCommandPalette(). --}}
{{-- Search Modal - positioned at root level for full viewport overlay --}}
<div
    x-cloak
    x-show="searchOpen"
    x-trap.inert.noscroll="searchOpen"
    x-transition:enter="transition duration-300 ease-out"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition duration-200 ease-in"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    x-bind:aria-hidden="!searchOpen"
    x-on:keydown.esc.prevent.stop="closeCommandPalette()"
    class="fixed inset-0 z-90 overflow-x-hidden overflow-y-auto bg-zinc-900/75 p-4 backdrop-blur-xs will-change-auto md:py-8 lg:px-8 lg:py-16"
    tabindex="-1"
    role="dialog"
    aria-modal="true"
>
    <x-prezet.search-modal-dialog />
</div>
{{-- END Search Modal --}}
