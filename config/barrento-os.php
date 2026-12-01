<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Themes
    |--------------------------------------------------------------------------
    |
    | Each id matches a [data-theme] palette in resources/css/tokens.css.
    | The first one is the default.
    |
    */

    'themes' => ['tokyo-night', 'catppuccin', 'gruvbox', 'everforest', 'rose-pine', 'kanagawa'],

    // localStorage key that remembers the visitor's theme (the design's ThemePicker spec).
    'storage_key' => 'theme',

    /*
    |--------------------------------------------------------------------------
    | Workspaces
    |--------------------------------------------------------------------------
    |
    | The Waybar's numbered links, 1–5, in order.
    |
    */

    'workspaces' => [
        1 => ['label' => 'home', 'href' => '/'],
        2 => ['label' => 'writing', 'href' => '/blog'],
        3 => ['label' => 'projects', 'href' => '/projects'],
        4 => ['label' => 'sponsor', 'href' => '/sponsor'],
        5 => ['label' => 'about', 'href' => '/#about'], // cat about.txt, in the home terminal
    ],

    // The Waybar clock's time zone.
    'timezone' => 'Europe/Lisbon',

];
