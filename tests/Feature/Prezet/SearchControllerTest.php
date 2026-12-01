<?php

declare(strict_types=1);

use Prezet\Prezet\Models\Document;
use Prezet\Prezet\Models\Heading;

it('requires a query', function (array $query): void {
    $this->getJson(route('prezet.search', $query))
        ->assertUnprocessable()
        ->assertJsonStructure(['errors' => ['q']]);
})->with([
    'missing' => [[]],
    'not a string' => [['q' => ['an', 'array']]],
    'too long' => [['q' => str_repeat('a', 256)]],
]);

it('finds headings of published documents', function (): void {
    publishPost('hello', '2025-01-01');
    publishPost('a-draft', '2025-01-02', attributes: ['draft' => true]);

    $documents = Document::query()->pluck('id', 'slug');
    Heading::query()->create(['document_id' => $documents['hello'], 'text' => 'Testing factories', 'level' => 2, 'section' => 1]);
    Heading::query()->create(['document_id' => $documents['a-draft'], 'text' => 'Testing drafts', 'level' => 2, 'section' => 1]);

    $this->getJson(route('prezet.search', ['q' => 'Testing']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.text', 'Testing factories');
});
