<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PermohonanRekomendasiPreviewController extends Controller
{
    public function __invoke(Permohonan $permohonan): BinaryFileResponse
    {
        $user = Auth::user();

        abort_unless($user, 403);
        Gate::authorize('viewTechnicalRecommendation', $permohonan);

        $rekomendasi = $permohonan->rekomendasiTeknis()->latest()->first();
        abort_unless(
            $rekomendasi?->file_rekomendasi
            && is_string($rekomendasi->file_rekomendasi)
            && ! str_contains($rekomendasi->file_rekomendasi, '..')
            && Storage::disk('local')->exists($rekomendasi->file_rekomendasi),
            404
        );

        $disk = Storage::disk('local');
        $path = $disk->path($rekomendasi->file_rekomendasi);
        $realPath = realpath($path);
        $realRoot = realpath($disk->path(''));
        abort_unless($realPath && $realRoot && str_starts_with($realPath, $realRoot.DIRECTORY_SEPARATOR), 404);

        $mimeType = (new \finfo(FILEINFO_MIME_TYPE))->file($realPath);
        abort_unless($mimeType === 'application/pdf', 415);

        $fileName = Str::slug('rekomendasi-'.$rekomendasi->nomor_rekomendasi).'.pdf';

        return response()->file($realPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$fileName.'"',
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; sandbox",
        ]);
    }
}
