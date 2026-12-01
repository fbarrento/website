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

    // `fastfetch`: five to seven short key => value lines.
    'facts' => [
        'os' => 'Portugal · Europe/Lisbon',
        'host' => 'AxoGroup · uScore',
        'role' => 'Staff Software Engineer',
        'writes' => 'laravel, php, testing',
        'building' => 'PhpDevKits, PhpMCP',
        'family' => '2 daughters · Kika · Trevo',
    ],

    // `tail -f now.log`: [tag, text] pairs. Tags: build, lead, home. Keep at least one home line.
    'now' => [
        ['lead', 'tech lead on uscore at axogroup'],
        ['build', 'sdks and mcp servers: phpdevkits, phpmcp'],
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

    // Footer links, written as paths: "github/ ↗".
    'socials' => [
        'github' => 'https://github.com/fbarrento',
        'linkedin' => 'https://www.linkedin.com/in/francisco-barrento/',
        'x' => 'https://x.com/fbarrento',
        'pinkary' => 'https://pinkary.com/@fbarrento',
    ],

];
