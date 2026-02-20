<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    public function send(array $params): array
    {
        $response = Http::withHeaders([
            'Authorization' => env('FONNTE_DEVICE_TOKEN'),
        ])
            ->asForm()
            ->post('https://api.fonnte.com/send', $params);

        $body = $response->json();

        Log::info('FONNTE RESPONSE', [
            'http_status' => $response->status(),
            'response' => $body,
        ]);

        if (!$response->successful() || ($body['status'] ?? false) === false) {
            return [
                'success' => false,
                'message' => $body['reason'] ?? 'Gagal mengirim WhatsApp',
                'raw' => $body,
            ];
        }

        return [
            'success' => true,
            'message' => 'WhatsApp berhasil dikirim',
            'raw' => $body,
        ];
    }
}
