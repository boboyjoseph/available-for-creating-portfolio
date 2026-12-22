<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PortfolioAssetController extends Controller
{
    public function show(string $path): StreamedResponse
    {
        abort_unless(
            (str_starts_with($path, 'avatars/') || str_starts_with($path, 'project-thumbnails/'))
            && ! str_contains($path, '..'),
            404
        );

        $disk = Storage::disk('public');
        abort_unless($disk->exists($path), 404);
        $stream = $disk->readStream($path);
        abort_unless(is_resource($stream), 404);

        return response()->stream(function () use ($stream): void {
            fpassthru($stream);
            fclose($stream);
        }, 200, [
            'Content-Type' => mime_content_type($disk->path($path)) ?: 'application/octet-stream',
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
