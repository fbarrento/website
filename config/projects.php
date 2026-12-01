<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Repositories
    |--------------------------------------------------------------------------
    |
    | Workspace 3, `ls -la ~/projects`: public repositories, grouped by owner
    | in this order. Only facts GitHub and Packagist show: leave `license`,
    | `version` or `package` out when a repository has none. `posts` are
    | writing slugs, linked under the project as "read:".
    |
    */

    'repositories' => [
        [
            'owner' => 'fbarrento',
            'name' => 'data-factory',
            'description' => 'Laravel-style factories for Data Objects, in any PHP project, not only Laravel.',
            'language' => 'php',
            'license' => 'mit',
            'version' => 'v1.1.0',
            'package' => 'fbarrento/data-factory',
            'dev' => true,
            'posts' => [
                ['slug' => 'testing/building-data-factory-package', 'title' => 'From Laravel Factories to Framework-Agnostic'],
                ['slug' => 'stop-writing-arrays-in-your-tests-laravel-factories-for-data-objects', 'title' => 'Stop Writing Arrays in Your Tests'],
            ],
        ],
        [
            'owner' => 'fbarrento',
            'name' => 'laravel-agent-kit',
            'description' => "Laravel conventions as agent skills: your team's rulebook, portable across Claude Code, Codex, Cursor and anything else that reads SKILL.md.",
        ],
        [
            'owner' => 'fbarrento',
            'name' => 'inertia-agent-kit',
            'description' => 'Conventions, feedback, a design-system contract and verification for Inertia apps, for AI coding agents.',
        ],
        [
            'owner' => 'phpdevkits',
            'name' => 'laravel-cloud-sdk',
            'description' => 'A modern, framework-agnostic PHP SDK for the Laravel Cloud API.',
            'language' => 'php',
            'license' => 'mit',
            'posts' => [
                ['slug' => 'build-a-fully-typed-laravel-cloud-sdk-a-learning-journey', 'title' => 'Building a Fully-Typed Laravel Cloud SDK'],
            ],
        ],
        [
            'owner' => 'phpdevkits',
            'name' => 'forge-sdk',
            'description' => 'A modern, type-safe PHP SDK for the Laravel Forge API, built on Saloon.',
            'language' => 'php',
            'license' => 'mit',
            'version' => 'v0.1.0',
            'package' => 'phpdevkits/forge-sdk',
        ],
        [
            'owner' => 'phpdevkits',
            'name' => 'ortto-sdk',
            'description' => 'A PHP SDK for the Ortto API.',
            'language' => 'php',
            'license' => 'mit',
        ],
    ],

];
