{{--
    Projects as an `ls -la` listing. Projects on this site are directories ("name/");
    external ones are symlinks ("name ↗", "-> description"). Under 600px the permissions hide.
    `projects`: list of ['name', 'href', 'description', 'external' => bool, 'wip' => bool].
--}}
@props([
    'projects' => [],
])

<div {{ $attributes->class('om-ls') }}>
    @foreach ($projects as $project)
        @php($external = $project['external'] ?? false)
        <a href="{{ $project['href'] }}" @if ($external) rel="noopener" @endif>
            <span class="perm">{{ $external ? 'lrwxr-xr-x' : 'drwxr-xr-x' }}</span>
            <span class="name">{{ $project['name'] }}{{ $external ? ' ↗' : '/' }}</span>
            <span>
                {{ $external ? '-> ' : '' }}{{ $project['description'] }}
                @if ($project['wip'] ?? false)
                    <span class="text-yellow">[wip]</span>
                @endif
            </span>
        </a>
    @endforeach
</div>
