<?php

namespace App\Livewire\Auth;

use App\Models\Role;
use App\Models\User;
use App\Support\Captcha;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('layouts.guest')]
#[Title('Daftar Akun SIPANDU - DPMPTSP Solok Selatan')]
class Register extends Component
{
    use WithFileUploads;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $nik = '';

    public string $tempat_lahir = '';

    public string $tanggal_lahir = '';

    public string $jenis_kelamin = '';

    public string $alamat = '';

    public ?TemporaryUploadedFile $foto = null;

    public string $password = '';

    public string $password_confirmation = '';

    public string $captcha = '';

    #[Locked]
    public string $captchaHash = '';

    public string $captchaSvg = '';

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9]+$/'],
            'nik' => ['required', 'string', 'digits:16', 'unique:users,nik'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'alamat' => ['required', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
            'password' => ['required', 'string', 'min:8', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/', 'confirmed'],
            'captcha' => ['required', 'string', 'size:5'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus berjumlah tepat 16 digit.',
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka.',
            'nik.unique' => 'NIK ini sudah terdaftar.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Masukkan tanggal lahir yang valid.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Pilih jenis kelamin yang tersedia.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'foto.extensions' => 'Ekstensi foto harus .jpg, .jpeg, .png, atau .webp.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.regex' => 'Kata sandi harus mengandung huruf besar, huruf kecil, dan angka.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
            'captcha.required' => 'Kode captcha wajib diisi.',
            'captcha.size' => 'Kode captcha harus berjumlah 5 huruf kapital.',
        ];
    }

    public function mount(): void
    {
        if (Auth::check()) {
            $this->redirectRoute(Auth::user()?->isPemohon() ? 'permohonan.index' : 'dashboard', navigate: true);
        }

        $this->refreshCaptcha();
    }

    public function refreshCaptcha(): void
    {
        $data = Captcha::generate(5);
        $this->captchaHash = $data['hash'];
        $this->captchaSvg = $data['svg'];
        $this->captcha = '';
        $this->resetValidation('captcha');
    }

    public function register(): void
    {
        $validated = $this->validate();

        if (! Captcha::verify($this->captcha, $this->captchaHash)) {
            $this->refreshCaptcha();

            throw ValidationException::withMessages([
                'captcha' => 'Kode captcha tidak sesuai. Silakan masukkan kode huruf kapital yang baru.',
            ]);
        }

        $throttleKey = 'register:'.request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Terlalu banyak pendaftaran dari jaringan ini. Silakan coba lagi nanti.',
            ]);
        }

        RateLimiter::hit($throttleKey, 3600);

        $pemohonRole = Role::where('name', 'Pemohon')->firstOrFail();
        $fotoPath = $this->foto?->store('foto-user', 'local');
        $user = User::create([
            'role_id' => $pemohonRole->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?: null,
            'nik' => $validated['nik'] ?: null,
            'tempat_lahir' => $validated['tempat_lahir'] ?: null,
            'tanggal_lahir' => $validated['tanggal_lahir'] ?: null,
            'jenis_kelamin' => $validated['jenis_kelamin'] ?: null,
            'alamat' => $validated['alamat'] ?: null,
            'foto' => $fotoPath,
            'password' => $validated['password'],
        ]);

        event(new Registered($user));
        Auth::login($user);
        request()->session()->regenerate();

        $this->redirectRoute('permohonan.index', navigate: true);
    }

    public function render(): View
    {
        return view('livewire.auth.register');
    }
}
