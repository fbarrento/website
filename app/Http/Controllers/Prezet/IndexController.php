<?php

declare(strict_types=1);

namespace App\Http\Controllers\Prezet;

use App\Writing\WritingListing;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * The ~/writing index: every post grouped by year, filterable by category or tag.
 */
final class IndexController
{
    public function __invoke(Request $request, WritingListing $listing): View
    {
        $category = $this->filterValue($request->query('category'));
        $tag = $this->filterValue($request->query('tag'));

        return view('prezet.index', $listing->data($category, $tag));
    }

    private function filterValue(mixed $value): ?string
    {
        return is_string($value) && $value !== '' ? Str::lower($value) : null;
    }
}
