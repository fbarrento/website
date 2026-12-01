<?php

declare(strict_types=1);

use Prezet\Prezet\Data\FrontmatterData;
use Prezet\Prezet\Models\Document;

it('renders the og image template for a published document', function (): void {
    publishPost('hello', '2025-01-01', ['title' => 'Hello og image']);

    $this->get(route('prezet.ogimage', ['slug' => 'hello']))
        ->assertOk()
        ->assertViewIs('prezet.ogimage')
        ->assertViewHas('fm', fn (FrontmatterData $frontmatter): bool => $frontmatter->title === 'Hello og image');
});

it('hides drafts outside the local environment', function (): void {
    publishPost('a-draft', '2025-01-01', attributes: ['draft' => true]);

    $this->get(route('prezet.ogimage', ['slug' => 'a-draft']))->assertNotFound();
});

it('shows drafts in the local environment', function (): void {
    config()->set('app.env', 'local');
    publishPost('a-draft', '2025-01-01', attributes: ['draft' => true]);

    $this->get(route('prezet.ogimage', ['slug' => 'a-draft']))->assertOk();

    expect(Document::query()->where('slug', 'a-draft')->value('draft'))->toBeTrue();
});
