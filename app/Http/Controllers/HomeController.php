<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Writing\Writing;
use Illuminate\View\View;
use Prezet\Prezet\Models\Document;
use Prezet\Prezet\Prezet;

final class HomeController
{
    public function __invoke(Writing $writing): View
    {
        $about = resolve(Document::class)::query()
            ->where('content_type', 'block')
            ->where('slug', 'blocks/about')
            ->where('draft', false)
            ->first();

        // The about block now only feeds the page description; its words live in config/home.php.
        return view('home', [
            'author' => config('prezet.authors.francisco'),
            'about' => $about ? Prezet::getDocumentDataFromFile($about->filepath) : null,
            'posts' => $writing->latest(3),
            'postCount' => $writing->count(),
        ]);
    }
}
