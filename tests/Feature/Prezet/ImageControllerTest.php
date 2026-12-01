<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    Storage::fake('prezet');
});

it('serves images with a long-lived cache and the right content type', function (string $extension, string $contentType): void {
    $image = imagecreatetruecolor(4, 4);
    ob_start();
    imagepng($image);
    Storage::disk('prezet')->put("images/pixel.{$extension}", (string) ob_get_clean());

    $response = $this->get(route('prezet.image', ['path' => "pixel.{$extension}"]));

    $response->assertOk()
        ->assertHeader('Content-Type', $contentType)
        ->assertHeader('Content-Length', (string) mb_strlen((string) $response->getContent()))
        ->assertHeader('Accept-Ranges', 'bytes');

    expect($response->headers->get('Cache-Control'))->toContain('max-age=31536000');
})->with([
    'png' => ['png', 'image/png'],
    'jpg' => ['jpg', 'image/jpeg'],
    'jpeg' => ['jpeg', 'image/jpeg'],
    'webp' => ['webp', 'image/webp'],
]);

it('returns not found for a missing image', function (): void {
    $this->get(route('prezet.image', ['path' => 'missing.png']))->assertNotFound();
});

it('rejects unsupported extensions', function (): void {
    $this->get(route('prezet.image', ['path' => 'script.php']))->assertNotFound();
});
