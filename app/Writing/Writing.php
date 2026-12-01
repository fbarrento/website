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
     * Every published post, newest first. Numbers follow publication order (#001 is the first post).
     *
     * @return Collection<int, PostSummary>
     */
    public function all(): Collection
    {
        return resolve(Document::class)::query()
            ->where('content_type', 'article')
            ->where('draft', false)->oldest()
            ->get()
            ->values()
            ->map(fn (Document $doc, int $index): PostSummary => $this->summarise(
                resolve(DocumentData::class)::fromModel($doc),
                $index + 1,
            ))
            ->reverse()
            ->values();
    }

    /**
     * Published category pages (markdown with `contentType: category`), keyed by lowercase category.
     *
     * @return array<string, string> category => page URL
     */
    public function categoryLinks(): array
    {
        return resolve(Document::class)::query()
            ->where('content_type', 'category')
            ->where('draft', false)
            ->whereNotNull('category')
            ->get()
            ->mapWithKeys(fn (Document $doc): array => [
                Str::lower((string) $doc->category) => route('prezet.show', $doc->slug),
            ])
            ->all();
    }

    /** The published post at this slug, or null for drafts and unknown slugs. */
    public function find(string $slug): ?PostSummary
    {
        $href = route('prezet.show', $slug);

        return $this->all()->first(fn (PostSummary $post): bool => $post->href === $href);
    }

    /**
     * Other published posts, newest first, for the "more writing" list under an article.
     *
     * @return Collection<int, PostSummary>
     */
    public function others(PostSummary $post, int $limit = 2): Collection
    {
        return $this->all()
            ->reject(fn (PostSummary $other): bool => $other->href === $post->href)
            ->take($limit)
            ->values();
    }

    /**
     * The newest published posts, newest first.
     *
     * @return Collection<int, PostSummary>
     */
    public function latest(int $limit = 3): Collection
    {
        return $this->all()->take($limit)->values();
    }

    /**
     * Published posts in a category and/or with a tag, newest first. Matching ignores case.
     *
     * @return Collection<int, PostSummary>
     */
    public function filter(?string $category = null, ?string $tag = null): Collection
    {
        $category = $category === null || $category === '' ? null : Str::lower($category);
        $tag = $tag === null || $tag === '' ? null : Str::lower($tag);

        return $this->all()
            ->when($category, fn (Collection $posts) => $posts->filter(fn (PostSummary $post): bool => $post->category === $category))
            ->when($tag, fn (Collection $posts) => $posts->filter(fn (PostSummary $post): bool => in_array($tag, $post->tags, true)))
            ->values();
    }

    /**
     * Categories with their post counts, most posts first, then by name.
     *
     * @return Collection<string, int>
     */
    public function categories(): Collection
    {
        return $this->countBy(fn (PostSummary $post): array => $post->category === null ? [] : [$post->category]);
    }

    /**
     * Tags with their post counts, most posts first, then by name.
     *
     * @return Collection<string, int>
     */
    public function tags(): Collection
    {
        return $this->countBy(fn (PostSummary $post): array => $post->tags);
    }

    /** Total number of published posts. */
    public function count(): int
    {
        return resolve(Document::class)::query()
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

        $category = $post->category ? Str::lower($post->category) : null;
        $tags = array_values(array_unique(array_map(
            fn (string $tag): string => Str::lower(mb_trim($tag)),
            $frontmatter->tags ?? [],
        )));
        $tag = $category ?? ($tags[0] ?? null);

        return new PostSummary(
            title: $frontmatter->title,
            shortTitle: mb_trim(Str::before($frontmatter->title, ':')),
            date: $post->createdAt,
            href: route('prezet.show', $post->slug),
            path: "~/writing/{$name}.md",
            code: $shell ? mb_substr($code, 2) : $code,
            shell: $shell,
            number: $number,
            tag: $tag,
            category: $category,
            tags: $tags,
            excerpt: $frontmatter->excerpt ?: null,
        );
    }

    /**
     * @param  callable(PostSummary): list<string>  $keys
     * @return Collection<string, int>
     */
    private function countBy(callable $keys): Collection
    {
        return $this->all()
            ->flatMap($keys)
            ->countBy()
            ->sortKeys()
            ->sortDesc(); // stable: ties stay in name order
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
