<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    public static function getBaseUrl(): string
    {
        return rtrim((string) config('services.whatsapp.url', 'http://119.82.242.147:3001'), '/');
    }

    public static function getApiKey(?string $override = null): string
    {
        $key = trim((string) ($override ?: config('services.whatsapp.api_key', '')));
        return $key;
    }

    public static function normalizePhone(?string $phone): ?string
    {
        if (!$phone) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone);
        if (!$digits || strlen($digits) < 9) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    public static function sendSingle(string $to, string $message, string $priority = 'otp', ?string $apiKeyOverride = null): array
    {
        $apiKey = self::getApiKey($apiKeyOverride);
        if ($apiKey === '') {
            return [
                'success' => false,
                'status'  => 422,
                'message' => 'WA API Key belum dikonfigurasi. Isi WA_API_KEY di .env atau masukkan API Key pada form.',
            ];
        }

        $normalized = self::normalizePhone($to);
        if (!$normalized) {
            return [
                'success' => false,
                'status'  => 422,
                'message' => 'Nomor WhatsApp tidak valid.',
            ];
        }

        $endpoint = self::getBaseUrl() . '/api/v1/messages/send';

        $response = Http::timeout(15)
            ->withHeaders([
                'x-api-key' => $apiKey,
                'Accept'    => 'application/json',
            ])
            ->post($endpoint, [
                'to'       => $normalized,
                'message'  => $message,
                'priority' => $priority === 'bulk' ? 'bulk' : 'otp',
            ]);

        $body = $response->json() ?? [];

        return [
            'success' => $response->successful() && !empty($body['success']),
            'status'  => $response->status(),
            'message' => $body['message'] ?? ($response->successful() ? 'Pesan ditambahkan ke antrean.' : 'Gagal menghubungi WA API.'),
            'data'    => $body['data'] ?? null,
        ];
    }

    /**
     * Kirim pesan massal melalui endpoint POST /api/v1/messages/bulk (maks. 1000 per batch).
     *
     * @param  array<int, array{to: string, message: string, priority?: string}>  $messages
     */
    public static function sendBulk(array $messages, string $priority = 'bulk', ?string $apiKeyOverride = null): array
    {
        $apiKey = self::getApiKey($apiKeyOverride);
        if ($apiKey === '') {
            return [
                'success' => false,
                'status'  => 422,
                'message' => 'WA API Key belum dikonfigurasi. Isi WA_API_KEY di .env atau masukkan API Key pada form.',
            ];
        }

        if (empty($messages)) {
            return [
                'success' => false,
                'status'  => 422,
                'message' => 'Tidak ada pesan valid untuk dikirim.',
            ];
        }

        $endpoint = self::getBaseUrl() . '/api/v1/messages/bulk';
        $totalQueued = 0;
        $lastMessage = '';

        foreach (array_chunk($messages, 1000) as $chunk) {
            $response = Http::timeout(25)
                ->withHeaders([
                    'x-api-key' => $apiKey,
                    'Accept'    => 'application/json',
                ])
                ->post($endpoint, [
                    'messages' => $chunk,
                    'priority' => $priority === 'otp' ? 'otp' : 'bulk',
                ]);

            $body = $response->json() ?? [];
            if (!$response->successful() || empty($body['success'])) {
                return [
                    'success'      => false,
                    'status'       => $response->status(),
                    'message'      => $body['message'] ?? 'Gagal mengirim pesan bulk ke WA API.',
                    'queued_count' => $totalQueued,
                ];
            }

            $totalQueued += (int) ($body['data']['queued_count'] ?? count($chunk));
            $lastMessage = $body['message'] ?? '';
        }

        return [
            'success'      => true,
            'status'       => 202,
            'message'      => $lastMessage ?: "{$totalQueued} pesan berhasil ditambahkan ke antrean WhatsApp.",
            'queued_count' => $totalQueued,
        ];
    }
}
