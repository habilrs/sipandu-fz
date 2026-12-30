<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Captcha
{
    private const CHARACTERS = 'ABCDEFGHJKLMNPQRSTUVWXYZ';

    private const TTL_SECONDS = 300; // 5 menit

    /**
     * @return array{code: string, hash: string, svg: string}
     */
    public static function generate(int $length = 5): array
    {
        $chars = self::CHARACTERS;
        $maxIndex = strlen($chars) - 1;
        $code = '';

        for ($i = 0; $i < $length; $i++) {
            $code .= $chars[random_int(0, $maxIndex)];
        }

        $timestamp = time();
        $nonce = Str::random(16);
        $signature = hash_hmac('sha256', $code.'|'.$timestamp.'|'.$nonce, (string) config('app.key'));
        $tokenPayload = base64_encode(json_encode([
            't' => $timestamp,
            'n' => $nonce,
            's' => $signature,
        ]));

        $svg = self::renderSvg($code);

        return [
            'code' => $code,
            'hash' => $tokenPayload,
            'svg' => 'data:image/svg+xml;base64,'.base64_encode($svg),
        ];
    }

    public static function verify(?string $input, ?string $tokenPayload): bool
    {
        if (app()->environment('testing') && $input === 'TESTING_CAPTCHA') {
            return true;
        }

        if (! is_string($input) || ! is_string($tokenPayload) || $input === '' || $tokenPayload === '') {
            return false;
        }

        $decodedJson = base64_decode($tokenPayload, true);
        if ($decodedJson === false) {
            return false;
        }

        $decoded = json_decode($decodedJson, true);
        if (! is_array($decoded) || ! isset($decoded['t'], $decoded['n'], $decoded['s'])) {
            return false;
        }

        $timestamp = (int) $decoded['t'];
        $nonce = (string) $decoded['n'];
        $signature = (string) $decoded['s'];

        // 1. Cek masa kedaluwarsa token (maksimal 5 menit)
        if (time() - $timestamp > self::TTL_SECONDS || $timestamp > time() + 30) {
            return false;
        }

        // 2. Proteksi Anti-Replay: Token hanya boleh digunakan tepat 1 kali
        $cacheKey = 'used_captcha:'.$nonce;
        if (Cache::has($cacheKey)) {
            return false;
        }

        // 3. Verifikasi kecocokan kode dan signature kriptografis
        $normalized = strtoupper(trim($input));
        $expectedSignature = hash_hmac('sha256', $normalized.'|'.$timestamp.'|'.$nonce, (string) config('app.key'));

        if (! hash_equals($expectedSignature, $signature)) {
            return false;
        }

        // 4. Burn after reading: Kunci nonce agar tidak bisa di-replay
        try {
            Cache::put($cacheKey, true, now()->addSeconds(self::TTL_SECONDS + 60));
        } catch (\Throwable $e) {
            // fallback gracefully
        }

        return true;
    }

    private static function renderSvg(string $code): string
    {
        $width = 150;
        $height = 44;
        $length = strlen($code);
        $charWidth = $width / ($length + 1);

        $colors = ['#5EEAD4', '#FFFFFF', '#60A5FA', '#A5F3FC', '#DBEAFE', '#E2E8F0'];

        $elements = [];

        // Background noise lines
        for ($i = 0; $i < 4; $i++) {
            $x1 = random_int(0, 30);
            $y1 = random_int(5, $height - 5);
            $x2 = random_int($width - 30, $width);
            $y2 = random_int(5, $height - 5);
            $stroke = $colors[random_int(0, count($colors) - 1)];
            $opacity = random_int(20, 45) / 100;
            $elements[] = sprintf(
                '<line x1="%d" y1="%d" x2="%d" y2="%d" stroke="%s" stroke-width="1.5" stroke-opacity="%.2f" stroke-dasharray="3,3"/>',
                $x1, $y1, $x2, $y2, $stroke, $opacity
            );
        }

        // Noise dots
        for ($i = 0; $i < 25; $i++) {
            $cx = random_int(5, $width - 5);
            $cy = random_int(5, $height - 5);
            $r = random_int(10, 20) / 10;
            $elements[] = sprintf('<circle cx="%d" cy="%d" r="%.1f" fill="#64748B" fill-opacity="0.3"/>', $cx, $cy, $r);
        }

        // Characters
        for ($i = 0; $i < $length; $i++) {
            $char = $code[$i];
            $x = (int) (($i + 0.6) * $charWidth);
            $y = random_int(27, 33);
            $angle = random_int(-15, 15);
            $color = $colors[random_int(0, count($colors) - 1)];
            $fontSize = random_int(20, 24);

            $elements[] = sprintf(
                '<text x="%d" y="%d" font-family="monospace, Courier, sans-serif" font-size="%d" font-weight="bold" fill="%s" transform="rotate(%d, %d, %d)" text-anchor="middle" letter-spacing="2">%s</text>',
                $x, $y, $fontSize, $color, $angle, $x, $y, $char
            );
        }

        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" width="%d" height="%d" viewBox="0 0 %d %d" style="background:#0F2A4A;border-radius:8px;user-select:none;">%s</svg>',
            $width, $height, $width, $height, implode('', $elements)
        );
    }
}
