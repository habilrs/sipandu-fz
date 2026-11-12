<?php

namespace App\Http\Controllers;

use App\Models\DokumenPermohonan;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DokumenPermohonanPreviewController extends Controller
{
    public function __invoke(DokumenPermohonan $dokumen): BinaryFileResponse
    {
        $dokumen->loadMissing('permohonan.jenisIzin');
        Gate::authorize('viewDocuments', $dokumen->permohonan);

        abort_unless(is_string($dokumen->file_path) && ! str_contains($dokumen->file_path, '..'), 404);

        $diskName = Storage::disk('local')->exists($dokumen->file_path) ? 'local' : 'public';
        $disk = Storage::disk($diskName);
        abort_unless($disk->exists($dokumen->file_path), 404);

        $path = $disk->path($dokumen->file_path);
        $realPath = realpath($path);
        $realRoot = realpath($disk->path(''));
        abort_unless($realPath && $realRoot && str_starts_with($realPath, $realRoot.DIRECTORY_SEPARATOR), 404);

        $mimeType = (new \finfo(FILEINFO_MIME_TYPE))->file($realPath);
        $contentTypes = [
            'application/pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
        ];
        abort_unless(is_string($mimeType) && isset($contentTypes[$mimeType]), 415);

        $download = request()->boolean('download');
        $disposition = $download ? 'attachment' : 'inline';
        $fileName = 'dokumen-'.$dokumen->id.'.'.$contentTypes[$mimeType];

        return response()->file($realPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => $disposition.'; filename="'.$fileName.'"',
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; sandbox",
        ]);
    }
}
