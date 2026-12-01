<?php

declare(strict_types=1);

namespace App\Writing;

use Illuminate\Support\Collection;

/**
 * The view data for an <x-os.writing-index> listing: the blog index and category pages.
 */
final readonly class WritingListing
{
    public function __construct(private Writing $writing) {}

    /**
     * @return array{
     *     postsByYear: Collection<string, Collection<int, PostSummary>>,
     *     postCount: int,
     *     total: int,
     *     categories: Collection<string, int>,
     *     tags: Collection<string, int>,
     *     categoryLinks: array<string, string>,
     *     currentCategory: string|null,
     *     currentTag: string|null,
     * }
     */
    public function data(?string $category = null, ?string $tag = null): array
    {
        $posts = $this->writing->filter($category, $tag);

        return [
            'postsByYear' => $posts->groupBy(fn (PostSummary $post): string => $post->date->format('Y')),
            'postCount' => $posts->count(),
            'total' => $this->writing->count(),
            'categories' => $this->writing->categories(),
            'tags' => $this->writing->tags(),
            'categoryLinks' => $this->writing->categoryLinks(),
            'currentCategory' => $category,
            'currentTag' => $tag,
        ];
    }
}
