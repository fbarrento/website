{{-- Side column of the sponsor page: where to sponsor, and what it pays for. --}}
<section class="om-subscribe" aria-labelledby="sponsor-title">
    <x-os.prompt class="text-meta">open github.com/sponsors/fbarrento</x-os.prompt>
    <h2 id="sponsor-title" class="text-heading">Sponsor my open-source work.</h2>
    <p class="om-muted text-meta">Through GitHub Sponsors.</p>
    <a href="{{ config('home.sponsor.github') }}" rel="noopener" class="om-btn flex items-center justify-center text-on-accent hover:text-on-accent">[ sponsor on github ↗ ]</a>
    <p class="text-meta">
        Your team uses PhpDevKits?
        <a href="{{ config('home.sponsor.phpdevkits') }}" rel="noopener" class="underline decoration-[var(--text-muted)] underline-offset-4">sponsor phpdevkits ↗</a>
    </p>
</section>

<x-os.window label="Projects" sm>
    <x-os.prompt class="text-meta">ls -la ~/projects</x-os.prompt>
    <x-os.project-list :projects="config('home.projects')" class="[&_a]:grid-cols-1 [&_a]:gap-0 [&_.perm]:hidden" />
</x-os.window>
