<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class PermohonanSkDownloadController extends Controller
{
    public function __invoke(Permohonan $permohonan): Response
    {
        $user = Auth::user();

        $isOwnerPemohon = $user?->isPemohon() && (int) $permohonan->user_id === (int) $user->id;
        $isAuthorizedStaff = $user?->isSuperAdmin() || $user?->isAdmin() || $user?->isKadis() || $user?->isKabid();

        abort_unless(
            $isOwnerPemohon || $isAuthorizedStaff,
            403,
            'Unduhan SK hanya tersedia bagi pemohon yang mengajukan izin atau pejabat terkait.'
        );
        Gate::authorize('view', $permohonan);

        $permohonan->loadMissing([
            'user',
            'jenisIzin.opd',
            'izinTerbit',
            'rekomendasiTeknis',
        ]);

        $izinTerbit = $permohonan->izinTerbit;
        abort_unless($izinTerbit?->hasSignature(), 404, 'Surat Keputusan belum tersedia.');

        abort_unless($izinTerbit->isi_surat_terbit, 404, 'Salinan Surat Keputusan belum tersedia.');

        $logoContents = file_get_contents(public_path('images/logo-solok-selatan.png'));
        abort_if($logoContents === false, 500, 'Logo surat tidak dapat dibaca.');
        $kopContents = file_get_contents(public_path('images/kop-surat-solsel.png'));
        abort_if($kopContents === false, 500, 'Kop surat tidak dapat dibaca.');

        $options = new Options;
        $options->set('isRemoteEnabled', false);

        $pdf = new Dompdf($options);
        $pdf->loadHtml(view('exports.surat-keputusan-pdf', [
            'content' => $izinTerbit->isi_surat_terbit,
            'logoDataUri' => 'data:image/png;base64,'.base64_encode($logoContents),
            'kopDataUri' => 'data:image/png;base64,'.base64_encode($kopContents),
        ])->render(), 'UTF-8');
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        $namaUsaha = str_replace('-', '', Str::slug($permohonan->nama_usaha));
        $fileName = 'surat-izin-'.($namaUsaha ?: 'permohonan-'.$permohonan->id).'.pdf';

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$fileName.'"',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
