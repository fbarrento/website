<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Home page content
|--------------------------------------------------------------------------
|
| The hand-written parts of the Barrento OS home page. The design's rule:
| only true, current facts. Lowercase for machine text (now.log, project
| descriptions); proper nouns keep their case.
|
*/

return [

    // `cat about.txt` in the terminal window: first person, plain, specific. One paragraph per
    // item, inline markdown (links, **bold**). Facts from prezet/content/blocks/about.md.
    'about' => [
        "I'm a Staff Software Engineer and Tech Lead at [AxoGroup](https://axogroup.com), where I lead engineering on [uScore](https://uscore.no), a personal finance platform helping people across the Nordics make smarter financial decisions.",
        'I build with Laravel, Inertia (Vue and React), Filament and Pest, and write about Laravel, PHP and testing. On the side I make open-source SDKs and MCP servers through [PhpDevKits](https://github.com/phpdevkits) and [PhpMCP](https://github.com/phpmcp), for services that deserve better developer support.',
        "I live in Portugal with my daughters, Catarina (18, studying tourism at university) and Beatriz (13, the horse-crazy one). We also have Kika, our 12-year-old dog, and Trevo, a 2-year-old horse who's still learning the ropes.",
    ],

    // `fastfetch`: five to seven short key => value lines. Values take inline markdown (links).
    'facts' => [
        'os' => 'Portugal · Europe/Lisbon',
        'host' => '[AxoGroup](https://axogroup.com) · [uScore](https://uscore.no)',
        'role' => 'Staff Software Engineer',
        'writes' => 'laravel, php, testing',
        'building' => 'PhpDevKits, PhpMCP',
        'family' => '2 daughters · Kika · Trevo',
    ],

    // `tail -f now.log`: [tag, text] pairs. Tags: build, lead, home. Keep at least one home line.
    'now' => [
        ['lead', 'tech lead on uscore at axogroup'],
        ['build', 'sdks and mcp servers: phpdevkits, phpmcp'],
        ['home', 'catarina at uni, beatriz horse-crazy'],
        ['home', 'kika is 12, trevo is 2'],
    ],

    // `ls -la ~/projects`. `external` projects leave the site (a symlink: "name ↗", "-> description").
    // Mark unfinished work with 'wip' => true.
    'projects' => [
        [
            'name' => 'data-factory',
            'href' => 'https://github.com/fbarrento/data-factory',
            'description' => 'factories for data objects, any php',
            'external' => true,
        ],
        [
            'name' => 'laravel-cloud-sdk',
            'href' => 'https://github.com/phpdevkits/laravel-cloud-sdk',
            'description' => 'a framework-agnostic php sdk for the laravel cloud api',
            'external' => true,
        ],
        [
            'name' => 'phpdevkits',
            'href' => 'https://github.com/phpdevkits',
            'description' => 'where my sdks live',
            'external' => true,
        ],
    ],

    // `ls ~/elsewhere` at the foot of the terminal window, written as paths: "github/ ↗".
    // GitHub Sponsors listings: mine, and PhpDevKits' for teams that use its packages.
    'sponsor' => [
        'github' => 'https://github.com/sponsors/fbarrento',
        'phpdevkits' => 'https://github.com/sponsors/phpdevkits',
    ],

    'elsewhere' => [
        'github' => 'https://github.com/fbarrento',
        'linkedin' => 'https://www.linkedin.com/in/francisco-barrento/',
        'x' => 'https://x.com/fbarrento',
        'pinkary' => 'https://pinkary.com/@fbarrento',
        'phpdevkits' => 'https://github.com/phpdevkits',
    ],

];
