<?php

declare(strict_types=1);

namespace App\Services;

final class CloudinaryService
{
    public function uploadOrFallback(?array $file, string $fallbackUrl = '/assets/img/placeholder.svg'): string
    {
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return $fallbackUrl;
        }

        $cloudName = (string) app_env('CLOUDINARY_CLOUD_NAME', '');
        $apiKey = (string) app_env('CLOUDINARY_API_KEY', '');
        $apiSecret = (string) app_env('CLOUDINARY_API_SECRET', '');

        if ($cloudName !== '' && $apiKey !== '' && $apiSecret !== '' && function_exists('curl_init')) {
            $timestamp = time();
            $signature = sha1("timestamp={$timestamp}{$apiSecret}");
            $cfile = new \CURLFile($file['tmp_name'], $file['type'] ?? 'image/jpeg', $file['name'] ?? 'upload.jpg');

            $ch = curl_init("https://api.cloudinary.com/v1_1/{$cloudName}/image/upload");
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POSTFIELDS => [
                    'file' => $cfile,
                    'api_key' => $apiKey,
                    'timestamp' => $timestamp,
                    'signature' => $signature,
                ],
                CURLOPT_TIMEOUT => 15,
            ]);
            $response = curl_exec($ch);
            curl_close($ch);

            $data = json_decode($response ?: '', true);
            if (!empty($data['secure_url'])) {
                return (string) $data['secure_url'];
            }
        }

        return $fallbackUrl;
    }
}