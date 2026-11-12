<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class UserPhotoController extends Controller
{
    public function __invoke(User $user): BinaryFileResponse
    {
        Gate::authorize('viewPhoto', $user);
        abort_unless(is_string($user->foto) && ! str_contains($user->foto, '..'), 404);

        $diskName = Storage::disk('local')->exists($user->foto) ? 'local' : 'public';
        $disk = Storage::disk($diskName);
        abort_unless($disk->exists($user->foto), 404);

        $realPath = realpath($disk->path($user->foto));
        $realRoot = realpath($disk->path(''));
        abort_unless($realPath && $realRoot && str_starts_with($realPath, $realRoot.DIRECTORY_SEPARATOR), 404);

        $mimeType = (new \finfo(FILEINFO_MIME_TYPE))->file($realPath);
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        abort_unless(isset($extensions[$mimeType]), 415);
        $fileName = 'profile-'.$user->id.'.'.$extensions[$mimeType];

        return response()->file($realPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="'.$fileName.'"',
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; sandbox",
        ]);
    }
}
