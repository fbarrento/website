<?php

declare(strict_types=1);

it('lists every repository grouped by owner on workspace 3', function (): void {
    $this->get(route('projects'))
        ->assertOk()
        ->assertSeeInOrder(['aria-label="3 projects"', 'aria-current="page"'], false)
        ->assertSee('ls -la ~/projects')
        ->assertSee('6 public repositories on github.')
        ->assertSeeInOrder([
            'fbarrento/ ↗', 'data-factory ↗', 'laravel-agent-kit ↗', 'inertia-agent-kit ↗',
            'phpdevkits/ ↗', 'laravel-cloud-sdk ↗', 'forge-sdk ↗', 'ortto-sdk ↗',
        ])
        ->assertSee('href="https://github.com/phpdevkits/forge-sdk"', false)
        ->assertSee('6 repos');
});

it('shows only the facts a repository has', function (): void {
    config()->set('projects.repositories', [
        ['owner' => 'someone', 'name' => 'released', 'description' => 'Has it all.', 'language' => 'php', 'license' => 'mit', 'version' => 'v2.0.0', 'package' => 'someone/released', 'dev' => true, 'posts' => [['slug' => 'a-post', 'title' => 'A post about it']]],
        ['owner' => 'someone', 'name' => 'bare', 'description' => 'Has nothing yet.'],
    ]);

    $this->get(route('projects'))
        ->assertSee('php · mit · v2.0.0')
        ->assertSee('<code>composer require someone/released --dev</code>', false)
        ->assertSeeInOrder(['read:', 'href="'.route('prezet.show', ['slug' => 'a-post']).'"', 'A post about it'], false)
        ->assertSeeInOrder(['bare ↗', 'Has nothing yet.', 'no release yet'])
        ->assertSee('2 public repositories on github.');
});

it('lists the repositories as a tree and links to the sponsor page', function (): void {
    $this->get(route('projects'))
        ->assertSeeInOrder(['tree ~/projects', '├── fbarrento/', 'href="#data-factory"', '└── phpdevkits/', 'href="#ortto-sdk"'], false)
        ->assertSee('href="'.route('prezet.page', 'sponsor').'"', false);
});
