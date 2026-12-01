<?php

declare(strict_types=1);

namespace App\Writing;

use App\Data\ExtendedFrontmatterData;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Prezet\Prezet\Data\DocumentData;
use Prezet\Prezet\Models\Document;

/**
 * The ~/writing folder: published articles as PostSummary objects.
 */
final class Writing
{
    /**
     * The newest published posts, newest first. Numbers follow publication order (#001 is the first post).
     *
     * @return Collection<int, PostSummary>
     */
    public function latest(int $limit = 3): Collection
    {
        return app(Document::class)::query()
            ->where('content_type', 'article')
            ->where('draft', false)
            ->orderBy('created_at')
            ->get()
            ->values()
            ->map(fn (Document $doc, int $index): PostSummary => $this->summarise(
                app(DocumentData::class)::fromModel($doc),
                $index + 1,
            ))
            ->reverse()
            ->take($limit)
            ->values();
    }

    /** Total number of published posts. */
    public function count(): int
    {
        return app(Document::class)::query()
            ->where('content_type', 'article')
            ->where('draft', false)
            ->count();
    }

    private function summarise(DocumentData $post, int $number): PostSummary
    {
        $frontmatter = $post->frontmatter;
        $name = $this->fileName($post->filepath);

        $cover = $frontmatter instanceof ExtendedFrontmatterData ? $frontmatter->cover : null;
        $code = $cover ?? "\$ cat ~/writing/{$name}.md";
        $shell = str_starts_with($code, '$ ');

        $tag = $post->category ?: ($frontmatter->tags[0] ?? null);

        return new PostSummary(
            title: $frontmatter->title,
            shortTitle: mb_trim(Str::before($frontmatter->title, ':')),
            date: $post->createdAt,
            href: route('prezet.show', $post->slug),
            path: "~/writing/{$name}.md",
            code: $shell ? mb_substr($code, 2) : $code,
            shell: $shell,
            number: $number,
            tag: $tag === null ? null : Str::lower($tag),
        );
    }

    /**
     * "content/articles/packages/02-data-factory-package/index.md" → "data-factory-package".
     */
    private function fileName(string $filepath): string
    {
        $name = basename($filepath, '.md') === 'index'
            ? basename(dirname($filepath))
            : basename($filepath, '.md');

        return (string) preg_replace('/^\d+-/', '', $name);
    }
}
