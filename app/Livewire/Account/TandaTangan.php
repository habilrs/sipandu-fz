<?php

namespace App\Livewire\Account;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Tanda Tangan (TTD) - SIPANDU')]
class TandaTangan extends Component
{
    use WithFileUploads;

    /** @var mixed */
    public $file_ttd = null;

    public string $signature_data = '';

    public function mount(): void
    {
        Gate::authorize('manage-signature');
    }

    public function boot(): void
    {
        Gate::authorize('manage-signature');
    }

    public function getTargetUserProperty(): ?User
    {
        return Auth::user();
    }

    public function uploadSignature(): void
    {
        $this->authorizeKadis();
        $this->validate([
            'file_ttd' => ['required', 'image', 'mimes:png', 'extensions:png', 'max:2048'],
        ], [
            'file_ttd.required' => 'Pilih file gambar tanda tangan terlebih dahulu.',
            'file_ttd.image' => 'File harus berupa gambar.',
            'file_ttd.mimes' => 'Format file tanda tangan wajib berupa PNG (disarankan PNG transparan tanpa background).',
            'file_ttd.extensions' => 'Ekstensi file tanda tangan harus .png.',
            'file_ttd.max' => 'Ukuran file tanda tangan maksimal 2 MB.',
        ]);

        $targetUser = $this->targetUser;
        $path = $this->file_ttd->store('signatures', 'local');
        if (! $path) {
            $this->addError('file_ttd', 'File tanda tangan gagal disimpan. Silakan coba lagi.');

            return;
        }

        $this->replaceSignature($targetUser, $path);

        $this->reset('file_ttd');

        $this->dispatch('swal:alert', [
            'type' => 'success',
            'title' => 'Tanda Tangan Tersimpan',
            'message' => 'File tanda tangan PNG berhasil diunggah dan disimpan untuk dokumen surat izin.',
        ]);
    }

    public function saveCanvasSignature(?string $signatureData = null): void
    {
        $this->authorizeKadis();
        $signatureData ??= $this->signature_data;

        if (strlen($signatureData) > 3_000_000 || ! preg_match('/\Adata:image\/png;base64,([A-Za-z0-9+\/=]+)\z/', $signatureData, $matches)) {
            $this->dispatch('swal:alert', [
                'type' => 'error',
                'title' => 'Goresan Kosong',
                'message' => 'Silakan buat goresan tanda tangan pada kanvas terlebih dahulu.',
            ]);

            return;
        }

        $decoded = base64_decode($matches[1], true);
        if ($decoded === false || strlen($decoded) > 2_097_152 || ! str_starts_with($decoded, "\x89PNG\r\n\x1a\n") || @getimagesizefromstring($decoded) === false) {
            $this->dispatch('swal:alert', [
                'type' => 'error',
                'title' => 'Gagal Memproses Gambar',
                'message' => 'Format gambar tanda tangan tidak valid.',
            ]);

            return;
        }

        $targetUser = Auth::user();
        $path = 'signatures/'.Str::uuid().'.png';
        if (! Storage::disk('local')->put($path, $decoded)) {
            $this->addError('signature_data', 'Tanda tangan gagal disimpan. Silakan coba lagi.');

            return;
        }

        $this->replaceSignature($targetUser, $path);

        $this->signature_data = '';

        $this->dispatch('swal:alert', [
            'type' => 'success',
            'title' => 'Tanda Tangan Dibuat',
            'message' => 'Gambar tanda tangan hasil goresan berhasil disimpan sebagai PNG transparan.',
        ]);
    }

    public function deleteSignature(): void
    {
        $this->authorizeKadis();
        $targetUser = $this->targetUser;
        if ($targetUser && $targetUser->tanda_tangan) {
            Storage::disk('local')->delete($targetUser->tanda_tangan);
            Storage::disk('public')->delete($targetUser->tanda_tangan);
            $targetUser->update(['tanda_tangan' => null]);
        }

        $this->dispatch('swal:alert', [
            'type' => 'success',
            'title' => 'Tanda Tangan Dihapus',
            'message' => 'Tanda tangan berhasil dihapus dari sistem.',
        ]);
    }

    public function render(): View
    {
        $targetUser = $this->targetUser;
        $signatureDataUri = null;

        if ($targetUser?->tanda_tangan) {
            $diskName = Storage::disk('local')->exists($targetUser->tanda_tangan) ? 'local' : 'public';
            $disk = Storage::disk($diskName);
            if ($disk->exists($targetUser->tanda_tangan)) {
                $contents = $disk->get($targetUser->tanda_tangan);
                if (str_starts_with($contents, "\x89PNG\r\n\x1a\n")) {
                    $signatureDataUri = 'data:image/png;base64,'.base64_encode($contents);
                }
            }
        }

        return view('livewire.account.tanda-tangan', [
            'targetUser' => $targetUser,
            'signatureDataUri' => $signatureDataUri,
        ]);
    }

    private function authorizeKadis(): void
    {
        Gate::authorize('manage-signature');
    }

    private function replaceSignature(User $targetUser, string $path): void
    {
        Gate::authorize('update', $targetUser);
        $oldPath = $targetUser->tanda_tangan;
        $targetUser->update(['tanda_tangan' => $path]);

        if ($oldPath) {
            Storage::disk('local')->delete($oldPath);
            Storage::disk('public')->delete($oldPath);
        }
    }
}
