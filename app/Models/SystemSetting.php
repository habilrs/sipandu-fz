<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SystemSetting extends Model
{
    private const CACHE_KEY = 'sipandu.system-settings.v2';

    protected $fillable = [
        'app_name',
        'logo_path',
        'social_links',
        'office_location',
        'office_email',
        'office_phone',
        'office_hours',
    ];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
        ];
    }

    public static function current(): self
    {
        $attributes = Cache::remember(self::CACHE_KEY, now()->addMinutes(10), function (): array {
            return self::query()->first()?->toArray() ?? self::defaultAttributes();
        });

        return new self($attributes);
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget('sipandu.system-settings');
    }

    public function logoUrl(): string
    {
        return $this->logo_path
            ? asset('storage/'.$this->logo_path)
            : asset('images/logo-solok-selatan.png');
    }

    public function officePhoneHref(): ?string
    {
        $phone = preg_replace('/[^0-9+]/', '', (string) $this->office_phone);

        return $phone !== '' ? 'tel:'.$phone : null;
    }

    /**
     * @return array<string, mixed>
     */
    private static function defaultAttributes(): array
    {
        return [
            'app_name' => 'SIPANDU',
            'social_links' => [],
            'office_location' => 'Komplek Perkantoran Pemerintah Daerah Kab. Solok Selatan, Golden Arm - Padang Aro',
            'office_email' => 'dpmptsp@solselkab.go.id',
            'office_phone' => '(0755) 583142',
            'office_hours' => 'Senin - Jumat: 08.00 - 16.00 WIB',
        ];
    }
}
