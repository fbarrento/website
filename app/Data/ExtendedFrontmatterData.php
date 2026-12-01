<?php

declare(strict_types=1);

namespace App\Data;

use Prezet\Prezet\Data\FrontmatterData;
use WendellAdriel\ValidatedDTO\Attributes\Rules;

final class ExtendedFrontmatterData extends FrontmatterData
{
    #[Rules(['string', 'in:article,category,video,page,block,project'])]
    public string $contentType;

    #[Rules(['nullable', 'string', 'in:sdk,website,webapp'])]
    public ?string $type = null;

    #[Rules(['nullable', 'string', 'in:default,vibrant'])]
    public ?string $theme = null;

    /**
     * The post's signature line of code, shown as its cover. Quote it from the post;
     * start shell commands with "$ ". Without one, the cover shows `cat` of the file.
     */
    #[Rules(['nullable', 'string'])]
    public ?string $cover = null;
}
