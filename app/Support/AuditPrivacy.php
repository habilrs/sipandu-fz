<?php

namespace App\Support;

class AuditPrivacy
{
    public function maskEmails(mixed $value): mixed
    {
        if (is_array($value)) {
            foreach ($value as $key => $nestedValue) {
                $value[$key] = $this->maskEmails($nestedValue);
            }

            return $value;
        }

        if (! is_string($value)) {
            return $value;
        }

        return preg_replace_callback(
            '/(?<![\w.+-])[\w.!#$%&\'*+\/=?^_`{|}~-]+@[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?(?:\.[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?)+/',
            static function (array $matches): string {
                [$localPart, $domain] = explode('@', $matches[0], 2);
                $visiblePrefix = mb_substr($localPart, 0, 1);

                return $visiblePrefix.'***@'.$domain;
            },
            $value,
        ) ?? '';
    }

    public function hashIp(?string $ipAddress): ?string
    {
        if ($ipAddress === null || trim($ipAddress) === '') {
            return null;
        }

        // Tangani header reverse proxy / WAF multi-IP ("client, proxy1, proxy2")
        $firstIp = trim(explode(',', $ipAddress)[0]);

        // Bersihkan port jika ada (format 127.0.0.1:8000)
        if (preg_match('/^\d{1,3}(?:\.\d{1,3}){3}:\d+$/', $firstIp)) {
            $firstIp = explode(':', $firstIp)[0];
        }

        if (! filter_var($firstIp, FILTER_VALIDATE_IP)) {
            return null;
        }

        $packedAddress = @inet_pton($firstIp);
        if ($packedAddress === false) {
            return null;
        }

        $pepper = (string) (config('audit.ip_pepper') ?: config('app.key'));
        if ($pepper === '') {
            return null;
        }

        return hash_hmac('sha256', $packedAddress, $pepper);
    }
}
