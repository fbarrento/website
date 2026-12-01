<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Writing\Writing;
use Illuminate\Support\HtmlString;
use Illuminate\View\View;
use Prezet\Prezet\Models\Document;
use Prezet\Prezet\Prezet;

final class HomeController extends Controller
{
    public function __invoke(Writing $writing): View
    {
        $about = app(Document::class)::query()
            ->where('content_type', 'block')
            ->where('slug', 'blocks/about')
            ->where('draft', false)
            ->first();

        return view('home', [
            'author' => config('prezet.authors.francisco'),
            'about' => $about ? Prezet::getDocumentDataFromFile($about->filepath) : null,
            'aboutHtml' => $about ? $this->aboutBody($about->filepath) : null,
            'posts' => $writing->latest(3),
            'postCount' => $writing->count(),
        ]);
    }

    /**
     * The about block without its title lines: the terminal window already says who this is.
     */
    private function aboutBody(string $filepath): HtmlString
    {
        $markdown = Prezet::getMarkdown($filepath);

        // Drop front matter, then everything up to and including the first "# " heading.
        $markdown = (string) preg_replace('/\A---\R.*?\R---\R/s', '', $markdown);
        $markdown = (string) preg_replace('/\A.*?^# .*?$\R/ms', '', $markdown);

        return new HtmlString(Prezet::parseMarkdown($markdown)->getContent());
    }
}
