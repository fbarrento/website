<?php

declare(strict_types=1);

namespace App\Http\Controllers\Prezet;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Prezet\Prezet\Prezet;

final class ImageController
{
    public function __invoke(Request $request, string $path): Response
    {
        $file = Prezet::getImage($path);

        // No Content-Length: the server derives it from the body. A hand-made
        // one broke every image: mb_strlen (which Pint's mb_str_functions rule
        // enforces) counts UTF-8 characters, not bytes, so the header promised
        // fewer bytes than the file and FrankenPHP cut the response off.
        return response($file, 200, [
            'Content-Type' => match (pathinfo($path, PATHINFO_EXTENSION)) {
                'jpg', 'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                default => 'image/webp'
            },
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }
}
