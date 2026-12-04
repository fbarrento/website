<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    Storage::fake('prezet');
});

it('serves images whole, with a long-lived cache and the right content type', function (string $extension, string $contentType): void {
    // Random noise, so the encoded image holds byte sequences that are valid
    // multi-byte UTF-8: counted in characters (mb_strlen) it is shorter than
    // in bytes, which is what broke Content-Length in production.
    mt_srand(1);
    $image = imagecreatetruecolor(64, 64);
    for ($x = 0; $x < 64; $x++) {
        for ($y = 0; $y < 64; $y++) {
            imagesetpixel($image, $x, $y, mt_rand(0, 0xFFFFFF));
        }
    }

    ob_start();
    imagepng($image);
    Storage::disk('prezet')->put("images/noise.{$extension}", (string) ob_get_clean());

    $response = $this->get(route('prezet.image', ['path' => "noise.{$extension}"]));

    $response->assertOk()->assertHeader('Content-Type', $contentType);
    $body = (string) $response->getContent();
    $bytes = mb_strlen($body, '8bit');

    expect(mb_strlen($body))->toBeLessThan($bytes)
        ->and(getimagesizefromstring($body))->not->toBeFalse()
        ->and($response->headers->get('Content-Length'))->toBeIn([null, (string) $bytes])
        ->and($response->headers->get('Accept-Ranges'))->toBeNull()
        ->and($response->headers->get('Cache-Control'))->toContain('max-age=31536000');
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
