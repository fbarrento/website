<?php

declare(strict_types=1);

namespace App\Http\Controllers\Prezet;

use App\Writing\ArticleHtml;
use App\Writing\PostSummary;
use App\Writing\Writing;
use App\Writing\WritingListing;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Prezet\Prezet\Prezet;

final class ShowController
{
    public function __invoke(Request $request, Writing $writing, WritingListing $listing, string $slug): View
    {
        $doc = Prezet::getDocumentModelFromSlug($slug);
        $md = Prezet::getMarkdown($doc->filepath);
        $html = Prezet::parseMarkdown($md)->getContent();
        $docData = Prezet::getDocumentDataFromFile($doc->filepath);

        if ($docData->contentType === 'category') {
            $category = Str::lower((string) $doc->category);

            return view('prezet.category', [
                ...$listing->data($category),
                'document' => $docData,
                'body' => ArticleHtml::decorate($html),
                'name' => $category,
            ]);
        }

        $post = $writing->find($docData->slug);

        return view('prezet.show', [
            'document' => $docData,
            'linkedData' => json_encode(Prezet::getLinkedData($docData), JSON_UNESCAPED_SLASHES),
            'headings' => Prezet::getHeadings($html),
            'body' => ArticleHtml::decorate($html),
            'author' => config('prezet.authors.'.$docData->frontmatter->author),
            'post' => $post,
            'others' => $post instanceof PostSummary ? $writing->others($post) : collect(),
            'readMinutes' => ArticleHtml::readMinutes($md),
            'sourceUrl' => 'https://github.com/fbarrento/website/blob/main/prezet/'.$doc->filepath,
        ]);
    }
}
