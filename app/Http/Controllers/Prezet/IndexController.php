<?php

declare(strict_types=1);

namespace App\Http\Controllers\Prezet;

use App\Writing\PostSummary;
use App\Writing\Writing;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * The ~/writing index: every post grouped by year, filterable by category or tag.
 */
final class IndexController
{
    public function __invoke(Request $request, Writing $writing): View
    {
        $category = $this->filterValue($request->query('category'));
        $tag = $this->filterValue($request->query('tag'));

        $posts = $writing->filter($category, $tag);

        return view('prezet.index', [
            'postsByYear' => $posts->groupBy(fn (PostSummary $post): string => $post->date->format('Y')),
            'postCount' => $posts->count(),
            'total' => $writing->count(),
            'categories' => $writing->categories(),
            'tags' => $writing->tags(),
            'currentCategory' => $category,
            'currentTag' => $tag,
        ]);
    }

    private function filterValue(mixed $value): ?string
    {
        return is_string($value) && $value !== '' ? Str::lower($value) : null;
    }
}
