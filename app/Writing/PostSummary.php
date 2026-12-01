<?php

declare(strict_types=1);

namespace App\Writing;

use Carbon\CarbonInterface;

/**
 * A published post, shaped for the Barrento OS post cover, card and row components.
 */
final readonly class PostSummary
{
    public function __construct(
        public string $title,
        public string $shortTitle,
        public CarbonInterface $date,
        public string $href,
        public string $path,
        public string $code,
        public bool $shell,
        public int $number,
        public ?string $tag,
        public ?string $category = null,
        /** @var list<string> Lowercase front matter tags. */
        public array $tags = [],
        public ?string $excerpt = null,
    ) {}

    /** The cover tag line, e.g. "#003 · testing". */
    public function coverTag(): string
    {
        $number = sprintf('#%03d', $this->number);

        return $this->tag === null ? $number : "{$number} · {$this->tag}";
    }
}
