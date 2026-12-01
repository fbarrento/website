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

    // `cat about.txt` in the terminal window: first person, plain, specific.
    'about' => 'I lead engineering on uScore by day and write about Laravel, PHP and testing the rest of the time. From Portugal, usually with a horse nearby.',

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
    'elsewhere' => [
        'github' => 'https://github.com/fbarrento',
        'linkedin' => 'https://www.linkedin.com/in/francisco-barrento/',
        'x' => 'https://x.com/fbarrento',
        'pinkary' => 'https://pinkary.com/@fbarrento',
        'phpdevkits' => 'https://github.com/phpdevkits',
    ],

];
